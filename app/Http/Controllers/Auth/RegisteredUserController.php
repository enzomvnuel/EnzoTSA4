<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
class RegisteredUserController extends Controller
{
 public function create() { return view('auth.register'); }
 public function store(Request $request) {
  $data = $request->validate([
   'name' => ['required','string','max:120'],
   'username' => ['required','string','max:40','alpha_dash:ascii','unique:users,username'],
   'email' => ['required','string','lowercase','email','max:255','unique:users,email'],
   'password' => ['required','confirmed',Rules\Password::defaults()],
  ]);
  $user = User::create($data); event(new Registered($user)); Auth::login($user); $request->session()->regenerate();
  return redirect()->route('tasks.index')->with('success', 'Your account is ready. Welcome!');
 }
}
