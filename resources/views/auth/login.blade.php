@extends('layouts.app')
@section('title','Log In')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Welcome back</div><h1>Pick up where you left off.</h1><p>Log in to create, edit, and archive tasks.</p></div><form class="form-card" method="POST" action="{{ route('login') }}">@csrf
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required autofocus autocomplete="username" value="{{ old('email') }}"></div>
<div class="field"><label for="password">Password</label><div class="password-wrap"><input id="password" name="password" type="password" required autocomplete="current-password"><button class="secondary" type="button" data-password-toggle="password" aria-pressed="false" aria-label="Show or hide password">Show</button></div></div>
<label class="checkline"><input name="remember" type="checkbox" value="1" @checked(old('remember'))>Remember me</label>
<div class="actions"><a class="table-link" href="{{ route('password.request') }}">Forgot password?</a><button type="submit">Log in</button></div></form><p class="auth-footer">New here? <a href="{{ route('register') }}">Create an account</a></p></div>
@endsection
