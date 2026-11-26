@extends('layouts.app')
@section('title','Edit My User Account')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">My user account</div><h1>Make it yours.</h1></div><form class="form-card" method="POST" action="{{ route('users.update',$user) }}" enctype="multipart/form-data">@csrf @method('PATCH')
@include('partials.user-form')<div class="field"><label for="avatar">Profile photo <span class="small">(optional)</span></label><input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png" data-preview="avatar-preview"><p class="small">JPG or PNG, up to 2MB; maximum dimensions 6000 × 6000.</p><img id="avatar-preview" class="avatar" alt="Profile photo preview" @if($user->avatar) src="{{ asset(trim(config('app.asset_prefix').'/uploads/'.$user->avatar,'/')) }}" @else hidden @endif></div><div class="actions"><a class="button secondary" href="{{ route('users') }}">Cancel</a><button type="submit">Save changes</button></div></form></div>
@endsection
