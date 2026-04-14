<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Menampilkan daftar semua pesanan (orders) dengan relasi package.
     */
    public function orders()
    {
        // Mengambil semua data order beserta data package terkait
        $orders = Order::with('package')->get();
        
        return view('admin.orders', compact('orders'));
    }
}