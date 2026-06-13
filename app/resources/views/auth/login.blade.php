@extends('layouts.app')

@section('content')
<h1>Login</h1>
<form method="post" action="{{ url('/login') }}">
    @csrf
    <div>
        <label>Email / Nickname / Phone</label>
        <input name="identifier" value="{{ old('identifier') }}" required />
    </div>
    <div>
        <label>Password</label>
        <input name="password" type="password" required />
    </div>
    <button>Login</button>
</form>
@endsection
