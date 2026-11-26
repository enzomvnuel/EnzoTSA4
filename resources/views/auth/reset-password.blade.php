@extends('layouts.app')
@section('title','Choose New Password')
@section('content')
<div class="form-shell"><div class="page-head"><h1>Choose a new password.</h1></div><form class="form-card" method="POST" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token" value="{{ $request->route('token') }}"><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required value="{{ old('email',$request->email) }}"></div>@include('partials.password-fields')<div class="actions"><button type="submit">Reset password</button></div></form></div>
@endsection
