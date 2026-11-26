@extends('layouts.app')
@section('title','Edit customer')
@section('content')
<div class="form-shell"><div class="page-head"><div class="eyebrow">Customer accounts</div><h1>Edit customer</h1></div><form class="form-card" method="POST" action="{{ route('customers.update',$customer) }}">@csrf @method('PATCH')
@include('partials.customer-form')<div class="actions"><a class="button secondary" href="{{ route('customers') }}">Cancel</a><button type="submit">Save customer</button></div></form></div>
@endsection
