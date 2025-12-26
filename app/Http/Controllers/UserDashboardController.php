<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); // Mendapatkan ID pengguna yang sedang login

        // Data untuk dashboard
        $activeOrders = Transaction::where('user_id', $userId)
            ->whereNotIn('status', ['selesai', 'diambil'])
            ->count();

        $completedOrders = Transaction::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        // Kirim data ke view
        return view('user.dashboard', compact('activeOrders', 'completedOrders', 'balance', 'orders'));
    }
}
