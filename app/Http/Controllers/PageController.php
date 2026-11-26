<?php
namespace App\Http\Controllers;
use App\Models\{Customer, Task, User};
class PageController extends Controller
{
 public function home() { return view('home', ['taskCount' => Task::active()->count(), 'doneCount' => Task::active()->where('status','done')->count(), 'customerCount' => Customer::count(), 'userCount' => User::count()]); }
 public function about() { return view('about'); }
 public function profile() { return view('profile.public'); }
}
