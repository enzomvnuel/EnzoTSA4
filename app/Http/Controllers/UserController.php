<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\{Rule, Rules};
class UserController extends Controller
{
 public function index() { return view('users', ['users' => User::orderBy('name')->paginate(12)]); }
 public function create() { return view('users.create'); }
 public function store(Request $request) {
  $data = $request->validate(['name' => ['required','string','max:120'], 'username' => ['required','string','max:40','alpha_dash:ascii','unique:users,username'], 'email' => ['required','email','lowercase','max:255','unique:users,email'], 'password' => ['required','confirmed',Rules\Password::defaults()]]);
  User::create($data); return redirect()->route('users')->with('success','User account created.');
 }
 public function edit(Request $request, User $user) {
  // Only the account owner may alter credentials or upload their profile photo.
  abort_unless($request->user()->is($user), 403); return view('users.edit',compact('user'));
 }
 public function update(Request $request, User $user) {
  abort_unless($request->user()->is($user), 403);
  $data = $request->validate(['name' => ['required','string','max:120'], 'username' => ['required','string','max:40','alpha_dash:ascii',Rule::unique('users')->ignore($user->id)], 'avatar' => ['nullable','image','mimes:jpg,jpeg,png','max:2048','dimensions:max_width=6000,max_height=6000']]);
  unset($data['avatar']); $old = $user->avatar;
  if ($request->hasFile('avatar')) $data['avatar'] = $request->file('avatar')->store('avatars','avatars');
  try { $user->update($data); }
  catch (\Throwable $e) { if (isset($data['avatar'])) Storage::disk('avatars')->delete($data['avatar']); throw $e; }
  if (isset($data['avatar']) && $old) Storage::disk('avatars')->delete($old);
  return redirect()->route('users')->with('success','Your user account was updated.');
 }
}
