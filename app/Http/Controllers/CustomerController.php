<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CustomerController extends Controller
{
 public function index() { return view('customers', ['customers' => Customer::orderBy('full_name')->paginate(12)]); }
 public function create() { return view('customers.create'); }
 public function store(Request $request) { Customer::create($this->validated($request)); return redirect()->route('customers')->with('success','Customer created.'); }
 public function edit(Customer $customer) { return view('customers.edit',compact('customer')); }
 public function update(Request $request, Customer $customer) { $customer->update($this->validated($request,$customer)); return redirect()->route('customers')->with('success','Customer updated.'); }
 private function validated(Request $request, ?Customer $customer = null): array {
  return $request->validate(['full_name' => ['required','string','max:120'], 'email' => ['required','email','max:255',Rule::unique('customers')->ignore($customer?->id)], 'phone' => ['nullable','string','max:30','regex:/^[0-9+() .-]+$/']]);
 }
}
