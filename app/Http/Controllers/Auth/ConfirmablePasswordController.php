<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class ConfirmablePasswordController extends Controller
{
 public function show() { return view('auth.confirm-password'); }
 public function store(Request $request) {
  $request->validate(['password' => ['required','string']]);
  if (!Auth::guard('web')->validate(['email' => $request->user()->email, 'password' => $request->password])) throw ValidationException::withMessages(['password' => __('auth.password')]);
  $request->session()->passwordConfirmed(); return redirect()->intended(route('tasks.index', absolute: false));
 }
}
