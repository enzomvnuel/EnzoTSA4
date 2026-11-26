# Authentication scaffold

Laravel Breeze 2 is declared in require-dev and installed by the build workflow.
The app includes a Blade Breeze-style generated scaffold adapted to its existing
layout: AuthenticatedSessionController, RegisteredUserController,
PasswordResetLinkController, NewPasswordController, ConfirmablePasswordController,
PasswordController, ProfileController, LoginRequest, routes/auth.php and auth
Blade views. Laravel's native guard, password broker, events, validation and
hashing perform the authentication; there is no custom PHP login/session engine.

Customizations: username registration, public /profile separated from private
/settings, redirects to the task board, shared CSS/vanilla JS instead of Tailwind
and Vite, and neutral password-reset responses. Email verification is optional
and is not a requirement in the brief; no verified middleware blocks management.

The preparation workspace did not execute breeze:install or composer install.
The scaffold is supplied as source; the workflow installs the package and runs
its behavior tests. Do not claim those commands or tests ran locally.

Upstream reference and MIT license:
https://github.com/laravel/breeze/tree/2.x/stubs/default
https://github.com/laravel/breeze/blob/2.x/LICENSE.md
Laravel copyright Taylor Otwell. Adaptations in this educational project retain
the upstream license notice in THIRD-PARTY-NOTICES.txt.
