<form method="POST" action="/order">
@csrf
<input type="hidden" name="package_id" value="{{ $package->id }}">

<input type="text" name="receiver_name" placeholder="Nama"><br>
<textarea name="message"></textarea><br>
<input type="number" name="quantity"><br>

<button type="submit">Pesan</button>
</form>