@extends('layouts.app')
@section('title','Confirm Password')
@section('content')
<div class="form-shell"><div class="page-head"><h1>Confirm your password.</h1></div><form class="form-card" method="POST" action="{{ route('password.confirm') }}">@csrf<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div><div class="actions"><button type="submit">Confirm</button></div></form></div>
@endsection
