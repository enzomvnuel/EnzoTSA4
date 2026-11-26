@extends('layouts.app')
@section('title','Customer Accounts')
@section('content')
<div class="toolbar"><div class="page-head"><div class="eyebrow">Account management</div><h1>Customer accounts.</h1><p>A clearer view of every customer.</p></div>@auth<a class="button" href="{{ route('customers.create') }}">+ Add customer</a>@endauth</div>
<div class="table-wrap"><table class="data"><thead><tr><th scope="col">ID</th><th scope="col">Full name</th><th scope="col">Email</th><th scope="col">Phone</th>@auth<th scope="col">Action</th>@endauth</tr></thead><tbody>@forelse($customers as $customer)<tr><td class="id">CUS-{{ str_pad($customer->id,3,'0',STR_PAD_LEFT) }}</td><td>{{ $customer->full_name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone ?: '—' }}</td>@auth<td><a class="table-link" href="{{ route('customers.edit',$customer) }}">Edit</a></td>@endauth</tr>@empty<tr><td colspan="5">No customer accounts yet.</td></tr>@endforelse</tbody></table></div>
@include('partials.pagination',['items'=>$customers])
@endsection
