<h1>Dashboard Kasir</h1>
<p>Selamat datang di Kedai Kopi Senja.</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
