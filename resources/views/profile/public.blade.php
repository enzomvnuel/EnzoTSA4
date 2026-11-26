@extends('layouts.app')
@section('title','Profile')
@section('content')
<div class="page-head"><div class="eyebrow">Student profile</div><h1>The person behind the project.</h1></div>
<section class="content-card"><div class="profile-initial" aria-hidden="true">ER</div><h2>Enzo Manuel Reyes</h2><p>Cybersecurity student</p><p>This IT0049 project brings together database-backed task management, validated forms, authentication, and automatic completion notifications.</p><p class="small">This profile is public. Account settings and task-management actions require login.</p>@auth<a class="button" href="{{ route('profile.edit') }}">Manage my account</a>@else<a class="button" href="{{ route('login') }}">Log in to manage tasks</a>@endauth</section>
@endsection
