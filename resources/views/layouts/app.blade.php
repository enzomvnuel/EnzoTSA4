<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <meta name="theme-color" content="#087f8c">
 <title>@yield('title', 'Tasks for Today') | EnzoTSA4</title>
 <link rel="stylesheet" href="{{ asset(trim(config('app.asset_prefix').'/assets/app.css', '/')) }}">
 <script defer src="{{ asset(trim(config('app.asset_prefix').'/assets/app.js', '/')) }}"></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<nav aria-label="Main navigation">
 <a class="brand" href="{{ route('home') }}">Enzo<span>TSA4</span></a>
 <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-links">Menu</button>
 <div class="links" id="site-links">
  @foreach(['home'=>'Home','tasks.index'=>'Tasks','customers'=>'Customers','users'=>'Users','profile'=>'Profile','about'=>'About'] as $name => $label)
   <a href="{{ route($name) }}" class="{{ ($name === 'tasks.index' ? request()->routeIs('tasks.*') : request()->routeIs($name)) ? 'active' : '' }}" @if(request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
  @endforeach
  @auth
   <a href="{{ route('notifications') }}" class="{{ request()->routeIs('notifications') ? 'active' : '' }}">Emails</a>
   <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">Settings</a>
   <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-logout" type="submit">Log out</button></form>
  @else
   <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Log in</a>
  @endauth
 </div>
</nav>
<main id="main">
 @if(session('success'))<div class="alert success" role="status">{{ session('success') }}</div>@endif
 @if(session('status'))<div class="alert success" role="status">{{ session('status') }}</div>@endif
 @include('partials.form-errors')
 @yield('content')
</main>
<footer>IT0049 Web System Technologies &middot; EnzoTSA4 &middot; Tasks for Today</footer>
<dialog id="confirm-dialog" aria-labelledby="confirm-title">
 <h2 id="confirm-title">Confirm action</h2>
 <p data-confirm-text></p>
 <div class="actions"><button class="button secondary" type="button" data-confirm-cancel>Cancel</button><button class="button danger" type="button" data-confirm-accept>Confirm</button></div>
</dialog>
</body>
</html>
