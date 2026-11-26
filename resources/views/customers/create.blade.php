@extends('layouts.app')
@section('title','Add customer')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Customer accounts</div><h1>Add customer</h1></div><form class="form-card" method="POST" action="{{ route('customers.store') }}">@csrf 
@include('partials.customer-form')<div class="actions"><a class="button secondary" href="{{ route('customers') }}">Cancel</a><button type="submit">Save customer</button></div></form></div>
@endsection
