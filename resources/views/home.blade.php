<h1>
    Welcome, {{ $name }}!
</h1>
<ul>
    @foreach($habits as $habit)
        <li>{{ $habit }}</li>
    @endforeach
</ul>

@auth
    <p>You are logged in as {{ auth()->user()->name }}.</p>
@endauth
