@extends('layouts.app')
@section('title','Create a task')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Tasks for Today</div><h1>Create a task</h1><p>Give your next step a name.</p></div>
<form class="form-card" method="POST" action="{{ route('tasks.store') }}">@csrf 
@include('tasks.partials.form')
<div class="actions"><a class="button secondary" href="{{ route('tasks.index') }}">Cancel</a><button type="submit">Create task</button></div></form></div>
@endsection
