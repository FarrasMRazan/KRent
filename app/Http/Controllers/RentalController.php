<?php

namespace App\Http\Controllers;

use App\Models\Clothe;
use App\Models\Rental;
use App\Models\Cart;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class RentalController extends Controller
{
    public function __construct()
    {
        // Gunakan properti CamelCase untuk Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function checkout(Request $request)
    {
        try {
            $cartItems = Cart::with('clothe')->where('user_id', Auth::id())->get();

            if ($cartItems->isEmpty()) {
                return response()->json(['error' => 'Keranjang kosong'], 400);
            }

            // Hitung total harga berdasarkan selisih hari
            $totalPrice = $cartItems->sum(function($item) {
                $days = max(1, Carbon::parse($item->start_date)->diffInDays(Carbon::parse($item->end_date)));
                return $item->clothe->price_per_day * $days;
            });

            $orderId = 'KRENT-' . time() . Auth::id();

            return DB::transaction(function () use ($cartItems, $orderId, $totalPrice) {
                foreach ($cartItems as $item) {
                    $start = Carbon::parse($item->start_date);
                    $end = Carbon::parse($item->end_date);
                    $duration = max(1, $start->diffInDays($end));

                    Rental::create([
                        'user_id' => Auth::id(),
                        'clothe_id' => $item->clothe_id,
                        'order_id' => $orderId,
                        'size' => $item->size,
                        'start_date' => $item->start_date,
                        'end_date' => $item->end_date,
                        'duration' => $duration,
                        'total_price' => $totalPrice,
                        'status_payment' => 'pending',
                        'status_barang' => 'waiting',
                    ]);
                }

                // Hapus isi keranjang
                Cart::where('user_id', Auth::id())->delete();

                // Setup parameter Midtrans
                $params = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => (int)$totalPrice,
                    ],
                    'customer_details' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                    'item_details' => $cartItems->map(function($item) {
                        return [
                            'id' => $item->clothe_id,
                            'price' => (int)$item->clothe->price_per_day,
                            'quantity' => 1,
                            'name' => substr($item->clothe->character_name, 0, 50),
                        ];
                    })->toArray(),
                ];

                $snapToken = Snap::getSnapToken($params);
                return response()->json(['snap_token' => $snapToken]);
            });
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function notification(Request $request)
    {
        $notification = json_decode($request->getContent());

        // Verifikasi Signature Key
        $validSignatureKey = hash("sha512", 
            $notification->order_id . 
            $notification->status_code . 
            $notification->gross_amount . 
            config('services.midtrans.server_key')
        );

        if ($notification->signature_key !== $validSignatureKey) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = $notification->transaction_status;
        $orderId = $notification->order_id;
        $rentals = Rental::where('order_id', $orderId)->get();

        if ($transaction == 'settlement' || $transaction == 'capture') {
            foreach ($rentals as $rental) {
                if ($rental->status_payment !== 'settlement') {
                    $rental->update(['status_payment' => 'settlement']);
                    
                    $clothe = Clothe::find($rental->clothe_id);
                    if ($clothe) {
                        $column = 'stok_' . strtolower($rental->size);
                        if (Schema::hasColumn('clothes', $column)) {
                            $clothe->decrement($column);
                        }
                    }
                }
            }
        } elseif (in_array($transaction, ['expire', 'cancel', 'deny'])) {
            Rental::where('order_id', $orderId)->update(['status_payment' => 'cancel']);
        }

        return response()->json(['message' => 'OK']);
    }

    public function updateStatus(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $status = $request->status_barang;
        $message = 'Status berhasil diperbarui';

        if ($status === 'picked_up') {
            $rental->update(['status_barang' => 'picked_up']);
            $message = 'Baju berhasil diambil!';
        } 
        
        if ($status === 'returned') {
            $rental->update(['status_barang' => 'returned']);
            
            // KEMBALIKAN STOK KE KOLOM YANG SESUAI
            $clothe = Clothe::find($rental->clothe_id);
            if ($clothe) {
                $column = 'stok_' . strtolower($rental->size);
                $clothe->increment($column);
            }
            $message = 'Baju kembali, stok bertambah!';
        }

        return back()->with('success', $message);
    }
}