@extends('layouts.app')
@section('title','Completion Emails')
@section('content')
<div class="page-head"><div class="eyebrow">Completion history</div><h1>Every finish, acknowledged.</h1><p>These records are created after Laravel generates each completion email.</p></div>
@if(config('mail.default') === 'log')<div class="toast-note">Test mode is active. Emails are written to the private mail log instead of delivered to a real inbox.</div>@endif
@if($notices->isEmpty())<div class="empty"><h2>No completion emails yet.</h2><p>Edit a pending task, change its status to done, and save.</p><a class="button" href="{{ route('tasks.index') }}">Open tasks</a></div>@else
@foreach($notices as $notice)<article class="content-card notice-card"><span class="card-label">Task completed</span><h2>{{ $notice->task_title }}</h2><p><strong>To:</strong> {{ $notice->recipient }}</p><p class="small">Generated {{ $notice->completed_at->format('M j, Y \a\t g:i A') }} &middot; {{ config('app.timezone') }}</p><p>Your task “{{ $notice->task_title }}” has been marked as done.</p></article>@endforeach
@endif
@include('partials.pagination',['items'=>$notices])
@endsection
