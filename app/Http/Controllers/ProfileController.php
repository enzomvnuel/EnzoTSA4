<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class ProfileController extends Controller
{
 public function edit(Request $request) { return view('profile.edit', ['user' => $request->user()]); }
 public function update(Request $request) {
  $user = $request->user();
  $data = $request->validate(['name' => ['required','string','max:120'], 'email' => ['required','email','lowercase','max:255',Rule::unique('users')->ignore($user->id)]]);
  if ($user->email !== $data['email']) $user->email_verified_at = null;
  $user->fill($data)->save(); return back()->with('success', 'Your profile was updated.');
 }
 public function destroy(Request $request) {
  $request->validate(['password' => ['required','current_password']]);
  $user = $request->user(); Auth::logout(); $user->delete();
  $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/');
 }
}
