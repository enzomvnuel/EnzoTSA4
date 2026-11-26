<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
class PasswordResetLinkController extends Controller
{
 public function create() { return view('auth.forgot-password'); }
 public function store(Request $request) {
  $request->validate(['email' => ['required','email']]);
  // Keep responses neutral so this public form does not reveal registered emails.
  Password::sendResetLink($request->only('email'));
  return back()->with('status', 'If this address has an account, a password reset link has been generated.');
 }
}
