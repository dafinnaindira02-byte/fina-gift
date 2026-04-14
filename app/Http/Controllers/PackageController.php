<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Menampilkan daftar semua package.
     */
    public function index()
    {
        $packages = Package::all();
        return view('home', compact('packages'));
    }

    /**
     * Menampilkan halaman form tambah package.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Menyimpan data package baru ke database.
     */
    public function store(Request $request)
    {
        // Opsional: Tambahkan validasi agar tidak error saat input kosong
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('packages', 'public');
        }

        Package::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imagePath
        ]);

        return redirect('/admin')->with('success', 'Package berhasil ditambahkan!');
    }
}