@extends('layouts.app')
@section('title','User Accounts')
@section('content')
<div class="toolbar"><div class="page-head"><div class="eyebrow">Account management</div><h1>User accounts.</h1><p>The people in your workspace.</p></div>@auth<a class="button" href="{{ route('users.create') }}">+ Add user</a>@else<a class="button" href="{{ route('register') }}">Create my account</a>@endauth</div>
<div class="table-wrap"><table class="data"><thead><tr><th scope="col">ID</th><th scope="col">Avatar</th><th scope="col">Username</th><th scope="col">Full name</th><th scope="col">Action</th></tr></thead><tbody>@forelse($users as $user)<tr><td class="id">USR-{{ str_pad($user->id,3,'0',STR_PAD_LEFT) }}</td><td>@if($user->avatar)<img class="avatar" src="{{ asset(trim(config('app.asset_prefix').'/uploads/'.$user->avatar,'/')) }}" alt="{{ $user->name }}'s profile photo" loading="lazy">@else<span class="avatar" aria-hidden="true">{{ mb_substr($user->name,0,1) }}</span>@endif</td><td>{{ $user->username }}</td><td>{{ $user->name }}</td><td>@if(auth()->id() === $user->id)<a class="table-link" href="{{ route('users.edit',$user) }}">Edit my account</a>@else<span class="small">—</span>@endif</td></tr>@empty<tr><td colspan="5">No user accounts yet.</td></tr>@endforelse</tbody></table></div>
@include('partials.pagination',['items'=>$users])
@endsection
