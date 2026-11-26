@extends('layouts.app')
@section('title','Add User')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">User accounts</div><h1>Add a user.</h1></div><form class="form-card" method="POST" action="{{ route('users.store') }}">@csrf
@include('partials.user-form')<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="255" value="{{ old('email') }}"></div>
@include('partials.password-fields')<div class="actions"><a class="button secondary" href="{{ route('users') }}">Cancel</a><button type="submit">Create user</button></div></form></div>
@endsection
