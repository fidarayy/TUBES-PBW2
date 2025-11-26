<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); // Mendapatkan ID pengguna yang sedang login

        $balance = Auth::user()->balance ?? 0; // Pastikan kolom `balance` ada di tabel `users`

        // Kirim data ke view
        return view('user.dashboard', compact('activeOrders', 'completedOrders', 'balance', 'orders'));
    }
}
