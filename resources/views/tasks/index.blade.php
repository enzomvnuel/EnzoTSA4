@extends('layouts.app')
@section('title','Task List')
@section('content')
<div class="toolbar"><div class="page-head"><div class="eyebrow">Tasks for Today</div><h1>A good day starts here.</h1><p>Plan your priorities and keep every next step in view.</p></div><div class="task-buttons">@auth<a class="button secondary" href="{{ route('tasks.archived') }}">Archived tasks</a>@endauth<a class="button" href="{{ route('tasks.create') }}">+ Create task</a></div></div>
<div class="stats" aria-label="Task totals">
 @foreach(['all'=>'All active tasks','pending'=>'Pending','in_progress'=>'In progress','done'=>'Done'] as $key=>$label)<div class="stat"><strong>{{ $counts[$key] }}</strong><span>{{ $label }}</span></div>@endforeach
</div>
<form class="filters" method="GET" action="{{ route('tasks.index') }}">
 <div class="field"><label for="search">Find a task</label><input id="search" type="search" name="q" value="{{ request('q') }}" placeholder="Search by title" maxlength="120"></div>
 <div class="field"><label for="filter-status">Status</label><select id="filter-status" name="status"><option value="">All statuses</option>@foreach(['pending'=>'Pending','in_progress'=>'In progress','done'=>'Done'] as $value=>$label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
 <div class="field"><label for="filter-priority">Priority</label><select id="filter-priority" name="priority"><option value="">All priorities</option>@foreach(['high','normal','low'] as $value)<option value="{{ $value }}" @selected(request('priority') === $value)>{{ ucfirst($value) }}</option>@endforeach</select></div>
 <button type="submit">Apply</button><a class="button secondary" href="{{ route('tasks.index') }}">Reset</a>
</form>
@guest<div class="toast-note">You're viewing the public task board. <a class="table-link" href="{{ route('login') }}">Log in</a> or <a class="table-link" href="{{ route('register') }}">create an account</a> to manage tasks.</div>@endguest
@if($tasks->isEmpty())<div class="empty"><h2>No tasks found.</h2><p>Try another search or create a task to get started.</p><a class="button" href="{{ route('tasks.create') }}">Create a task</a></div>
@else<div class="task-grid">@foreach($tasks as $task)@include('tasks.partials.card')@endforeach</div>@endif
@include('partials.pagination',['items'=>$tasks])
@endsection
