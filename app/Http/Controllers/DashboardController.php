<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Clothe;
use App\Models\Rental;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. LOGIC UNTUK ADMIN
        if ($user->role === 'admin') {
            $recent_rentals = Rental::with(['user', 'clothe'])->latest()->paginate(10);

            // Cek jika request berasal dari AJAX
            if ($request->ajax()) {
                return view('dashboard.admin', compact('recent_rentals'))->render();
            }

            return view('dashboard.admin', [
                'total_pendapatan' => Rental::where('status_payment', 'settlement')->sum('total_price'),
                'total_transaksi' => Rental::count(),
                'total_client' => Rental::distinct('user_id')->count('user_id'),
                'total_baju' => Clothe::count(),
                'recent_rentals' => $recent_rentals
            ]);
        }

        // 2. LOGIC UNTUK STAFF
        if ($user->role === 'staff') {
            return view('dashboard.staff', [
                'pickups' => Rental::with(['user', 'clothe'])
                                ->where('status_barang', 'waiting')
                                ->whereIn('status_payment', ['pending', 'settlement'])
                                ->orderByRaw("FIELD(status_payment, 'settlement', 'pending')")
                                ->get(),
                'returns' => Rental::with(['user', 'clothe'])
                                ->where('status_barang', 'picked_up')
                                ->latest()
                                ->get()
            ]);
        }

        // 3. LOGIC UNTUK CLIENT
        if ($user->role === 'client') {
            $categories = Category::all();
            $all_clothes = Clothe::with(['category'])->latest()->paginate(8);
            return view('dashboard.client', compact('all_clothes', 'categories'));
        }

        abort(403);
    }

    public function updateStatus(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $status = $request->status_barang;

        if ($status === 'picked_up') {
            if ($rental->status_payment !== 'settlement') {
                return back()->with('error', 'Gagal! Belum lunas.');
            }
            $rental->update(['status_barang' => 'picked_up']);
        } elseif ($status === 'returned') {
            $rental->update(['status_barang' => 'returned']);
            $clothe = $rental->clothe;
            if ($clothe) {
                $column = 'stok_' . strtolower($rental->size);
                if (Schema::hasColumn('clothes', $column)) { $clothe->increment($column); }
            }
        }
        return back()->with('success', 'Status diperbarui!');
    }

    public function myRentals()
    {
        $rentals = Rental::with(['clothe'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard.my-rentals', compact('rentals'));
    }

    
}