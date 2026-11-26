@extends('layouts.app')
@section('title','Welcome')
@section('content')
<section class="hero">
 <div>
  <div class="eyebrow">Your daily workspace</div>
  <h1>A clear plan.<br><em>A productive day.</em></h1>
  <p>Keep tasks moving, organize your accounts, and celebrate every completed item. Everything you need, together.</p>
  <div class="hero-actions"><a class="button" href="{{ route('tasks.index') }}">View today's tasks &rarr;</a><a class="button secondary" href="{{ route('tasks.create') }}">+ Create a task</a></div>
  <div class="hero-actions"><a class="button secondary" href="{{ route('customers') }}">View customer accounts &rarr;</a><a class="button secondary" href="{{ route('users') }}">View users &rarr;</a></div>
  @guest<p class="small">Everyone can explore. Log in to create, edit, or archive tasks.</p>@endguest
 </div>
 <aside class="hero-panel" aria-label="Workspace overview">
  <div class="eyebrow">Workspace overview</div><h2>Small steps. Real progress.</h2>
  <div class="panel-metrics"><div><strong>{{ $taskCount }}</strong><span>Active tasks</span></div><div><strong>{{ $doneCount }}</strong><span>Completed tasks</span></div><div><strong>{{ $customerCount }}</strong><span>Customers</span></div><div><strong>{{ $userCount }}</strong><span>User accounts</span></div></div>
  <a class="quick-link" href="{{ route('tasks.index') }}">Open the task board <span aria-hidden="true">&rarr;</span></a>
 </aside>
</section>
<div class="section-head"><h2>A little more organized.</h2><a href="{{ route('about') }}">About this project &rarr;</a></div>
<section class="grid" aria-label="Features">
 <article class="card"><span class="card-label">01 / Plan</span><h3>Make room for priorities</h3><p>Add a due date, choose a priority, and capture the details that matter.</p></article>
 <article class="card"><span class="card-label">02 / Track</span><h3>See the next step</h3><p>Move work from pending to in progress to done. Find tasks with search and filters.</p></article>
 <article class="card"><span class="card-label">03 / Complete</span><h3>Close the loop</h3><p>A completion email is generated when a task changes to done. Keep old work safely archived.</p></article>
</section>
@endsection
