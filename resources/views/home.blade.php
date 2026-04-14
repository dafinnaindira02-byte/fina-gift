<h1>🎁 Fina Gift Shop 💖</h1>

@foreach($packages as $p)
<div>
    <img src="{{ asset('storage/'.$p->image) }}" width="150">
    <h3>{{ $p->name }}</h3>
    <p>{{ $p->description }}</p>
    <p>Rp {{ $p->price }}</p>
    <a href="/order/{{ $p->id }}">Pesan</a>
</div>
@endforeach