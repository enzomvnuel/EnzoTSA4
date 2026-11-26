@extends('layouts.app')
@section('title','Create Account')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Your next chapter</div><h1>Let's get organized.</h1><p>Create your account to start managing tasks.</p></div><form class="form-card" method="POST" action="{{ route('register') }}">@csrf
@include('partials.user-form')
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email') }}"></div>
@include('partials.password-fields')<div class="actions"><button type="submit">Create account</button></div></form><p class="auth-footer">Already have an account? <a href="{{ route('login') }}">Log in</a></p></div>
@endsection
