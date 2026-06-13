@extends('layouts.app')

@section('content')
<h1>Users</h1>
<table>
    <thead><tr><th>ID</th><th>Nickname</th><th>Email</th><th>Role</th><th>Banned</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->id }}</td>
            <td>{{ $u->nickname }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->role }}</td>
            <td>{{ $u->banned ? 'yes' : 'no' }}</td>
            <td>
                <form method="post" action="/admin/users/{{ $u->id }}/promote">@csrf<button>Promote</button></form>
                <form method="post" action="/admin/users/{{ $u->id }}/demote">@csrf<button>Demote</button></form>
                <form method="post" action="/admin/users/{{ $u->id }}/ban">@csrf<button>Ban</button></form>
                <form method="post" action="/admin/users/{{ $u->id }}/unban">@csrf<button>Unban</button></form>
                <form method="post" action="/admin/users/{{ $u->id }}/reset-password">@csrf
                    <input name="password" placeholder="new password" />
                    <button>Reset</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
