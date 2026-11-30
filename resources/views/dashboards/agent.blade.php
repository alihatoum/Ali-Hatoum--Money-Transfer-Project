<h1>Agent / Partner Store Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }} (Agent)</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
