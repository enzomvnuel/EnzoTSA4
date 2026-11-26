@extends('layouts.app')
@section('title',$task->title)
@section('content')
<div class="page-head"><div class="eyebrow">Task #{{ $task->id }}</div><h1>{{ $task->title }}</h1></div>
<article class="content-card"><div class="detail-meta"><span class="badge {{ $task->status }}">{{ str_replace('_',' ',ucfirst($task->status)) }}</span><span class="priority {{ $task->priority }}">{{ $task->priority }} priority</span><span class="small">Due {{ $task->due_date->format('F j, Y') }}</span></div><p class="prose">{{ $task->description ?: 'No additional details.' }}</p><p class="small">Created {{ $task->created_at->format('M j, Y') }}@if($task->creator) by {{ $task->creator->name }}@endif</p><div class="task-buttons"><a class="button secondary" href="{{ route('tasks.index') }}">Back to tasks</a>@auth<a class="button" href="{{ route('tasks.edit',$task) }}">Edit task</a>@endauth</div></article>
@endsection
