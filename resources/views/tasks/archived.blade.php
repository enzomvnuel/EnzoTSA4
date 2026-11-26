@extends('layouts.app')
@section('title','Archived Tasks')
@section('content')
<div class="toolbar"><div class="page-head"><div class="eyebrow">Kept, not deleted</div><h1>Archived tasks.</h1><p>Restore a task whenever you need it again.</p></div><a class="button secondary" href="{{ route('tasks.index') }}">Back to active tasks</a></div>
@if($tasks->isEmpty())<div class="empty"><h2>No archived tasks.</h2><p>Tasks you archive will appear here.</p></div>@else<div class="task-grid">@foreach($tasks as $task)<article class="task-card"><span class="badge">Archived</span><h2>{{ $task->title }}</h2><p>{{ \Illuminate\Support\Str::limit($task->description ?? '',120) }}</p><div class="task-bottom"><p class="small">Last updated {{ $task->updated_at->format('M j, Y') }}</p><form method="POST" action="{{ route('tasks.restore',$task) }}">@csrf @method('PATCH')<button type="submit">Restore task</button></form></div></article>@endforeach</div>@endif
@include('partials.pagination',['items'=>$tasks])
@endsection
