@extends('layouts.app')

@section('content')
<h1>Register</h1>
<form method="post" action="{{ url('/register') }}">
    @csrf
    <div>
        <label>Email</label>
        <input name="email" value="{{ old('email') }}" required />
    </div>
    <div>
        <label>Nickname</label>
        <input name="nickname" value="{{ old('nickname') }}" />
    </div>
    <div>
        <label>Phone</label>
        <input name="phone" value="{{ old('phone') }}" />
    </div>
    <div>
        <label>Password</label>
        <input name="password" type="password" required />
    </div>
    <div>
        <label>Confirm</label>
        <input name="password_confirmation" type="password" required />
    </div>
    <button>Register</button>
</form>
@endsection
