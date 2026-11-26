@extends('layouts.app')
@section('title','Edit task')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Tasks for Today</div><h1>Edit task</h1><p>A small update keeps everything moving.</p></div>
<form class="form-card" method="POST" action="{{ route('tasks.update',$task) }}">@csrf @method('PATCH')
@include('tasks.partials.form')
<div class="actions"><a class="button secondary" href="{{ route('tasks.index') }}">Cancel</a><button type="submit">Save changes</button></div></form></div>
@endsection
