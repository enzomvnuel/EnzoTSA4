@extends('layouts.app')
@section('title','Reset Password')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Account recovery</div><h1>Forgot your password?</h1><p>Enter your account email to generate a reset link.</p></div><form class="form-card" method="POST" action="{{ route('password.email') }}">@csrf<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required value="{{ old('email') }}" autocomplete="email"></div><div class="actions"><a class="button secondary" href="{{ route('login') }}">Back to login</a><button type="submit">Generate reset link</button></div></form></div>
@endsection
