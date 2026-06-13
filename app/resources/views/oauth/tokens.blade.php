@extends('layouts.app')

@section('content')
<h1>OAuth Tokens</h1>
@if(empty($tokens) || count($tokens)===0)
    <div>No active tokens.</div>
@else
    <ul>
    @foreach($tokens as $t)
        <li>
            {{ $t->name }} ({{ $t->created_at }})
            <form method="post" action="{{ route('tokens.revoke') }}">@csrf
                <input type="hidden" name="token_id" value="{{ $t->id }}" />
                <button>Revoke</button>
            </form>
        </li>
    @endforeach
    </ul>
@endif
@endsection
