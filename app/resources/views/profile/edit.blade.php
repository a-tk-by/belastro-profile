@extends('layouts.app')

@section('content')
<h1>Edit Profile</h1>
<form method="post" action="{{ route('profile.update') }}">
    @csrf
    <div>
        <label>Email</label>
        <input name="email" value="{{ old('email', $user->email) }}" required />
    </div>
    <div>
        <label>Nickname</label>
        <input name="nickname" value="{{ old('nickname', $user->nickname) }}" />
    </div>
    <div>
        <label>Phone</label>
        <input name="phone" value="{{ old('phone', $user->phone) }}" />
    </div>
    <div>
        <label>Real name</label>
        <input name="real_name" value="{{ old('real_name', $user->real_name) }}" />
    </div>
    <div>
        <label>Bio</label>
        <textarea name="bio">{{ old('bio', $user->bio) }}</textarea>
    </div>
    <div>
        <label>Contact</label>
        <input name="contact" value="{{ old('contact', $user->contact) }}" />
    </div>
    <div>
        <label>Note</label>
        <textarea name="note">{{ old('note', $user->note) }}</textarea>
    </div>
    <div>
        <label>New password (leave empty to keep)</label>
        <input name="password" type="password" />
    </div>
    <div>
        <label>Confirm</label>
        <input name="password_confirmation" type="password" />
    </div>
    <button>Save</button>
</form>
@endsection
