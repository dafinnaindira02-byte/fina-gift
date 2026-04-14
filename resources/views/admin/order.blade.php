@extends('layouts.admin')

@section('content')

<h2>Data Pesanan 💖</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Penerima</th>
    <th>Paket</th>
    <th>Total</th>
</tr>

@foreach($orders as $o)
<tr>
    <td>{{ $o->receiver_name }}</td>
    <td>{{ $o->package->name }}</td>
    <td>Rp {{ $o->total_price }}</td>
</tr>
@endforeach

</table>

@endsection