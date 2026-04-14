@extends('layouts.admin')

@section('content')

<h2>Tambah Hampers 🎁</h2>

<form method="POST" action="/admin/store" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="Nama Hampers"><br><br>

<textarea name="description" placeholder="Deskripsi"></textarea><br><br>

<input type="number" name="price" placeholder="Harga"><br><br>

<input type="file" name="image"><br><br>

<button type="submit">Simpan 💖</button>

</form>

@endsection