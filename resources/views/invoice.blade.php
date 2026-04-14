<h2>STRUK</h2>

<p>{{ auth()->user()->name }}</p>
<p>{{ $order->receiver_name }}</p>
<p>{{ $order->package->name }}</p>
<p>{{ $order->quantity }}</p>
<p>{{ $order->total_price }}</p>

<button onclick="window.print()">Cetak</button>