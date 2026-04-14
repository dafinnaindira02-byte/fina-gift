<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan form order berdasarkan ID package.
     */
    public function create($id)
    {
        $package = Package::findOrFail($id);
        return view('order', compact('package'));
    }

    /**
     * Menyimpan data order baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input agar data yang masuk aman
        $request->validate([
            'package_id'    => 'required|exists:packages,id',
            'receiver_name' => 'required|string|max:255',
            'quantity'      => 'required|integer|min:1',
            'message'       => 'nullable|string'
        ]);

        $package = Package::findOrFail($request->package_id);

        // Kalkulasi total harga
        $total = $package->price * $request->quantity;

        // Simpan ke database
        $order = Order::create([
            'user_id'       => auth()->id(), // Pastikan user sudah login
            'receiver_name' => $request->receiver_name,
            'message'       => $request->message,
            'package_id'    => $package->id,
            'quantity'      => $request->quantity,
            'total_price'   => $total
        ]);

        return redirect('/invoice/' . $order->id);
    }

    /**
     * Menampilkan halaman invoice/detail pesanan.
     */
    public function invoice($id)
    {
        // Menggunakan eager loading 'package' agar data paket ikut terambil
        $order = Order::with('package')->findOrFail($id);
        return view('invoice', compact('order'));
    }
}