# EnzoTSA4 — Tasks for Today

IT0049 Technical Summative Assessment 4. A real Laravel 12 MVC application
with Laravel Breeze 2 Blade authentication scaffolding, Eloquent CRUD,
is_archived soft deletion, and task-completed mail using Laravel's Mail facade.
The interface and customer/user features are carried forward from the updated
EnzoTFA7 supplied in this conversation. The plain-PHP fallback is removed.

## Before deploying

This source archive does **not** contain vendor dependencies or a fabricated
composer.lock. The preparation workspace could not install PHP or download
Composer packages. Application tests have been supplied but not executed there.
The GitHub workflow resolves dependencies, validates PHP, compiles Blade, runs
the tests, and then creates the complete production ZIP. A successful workflow
run is required before deployment. See START-HERE.txt for the full click-by-click
instructions. No hosted deployment or GitHub submission was performed for you.

The original TSA3 task source was not attached. Task fields therefore use the
requirements in the attached TSA4 brief: title, description, due date, priority,
status, and is_archived. Existing EnzoTFA7 account features are retained. This is
a fresh application/database; no existing hosted database is modified or imported.

## Pages and access

| URL | Access | Purpose |
| --- | --- | --- |
| / | Public | Welcome and workspace totals |
| /tasks | Public | Active tasks, search, filters, pagination |
| /tasks/{id} | Public for active tasks | Task details |
| /profile | Public | Student/project profile |
| /about | Public | Project overview |
| /customers, /users | Public | Previous activity's account lists |
| /login, /register | Guests | Breeze sign-in and registration |
| /tasks/create | Authenticated | Create a pending task |
| /tasks/{id}/edit | Authenticated | Edit task details/status |
| /tasks/archived | Authenticated | Archived tasks and restore action |
| /notifications | Authenticated | Generated completion email history |
| /settings | Authenticated | Personal profile/password/account settings |
| /customers/create, /customers/{id}/edit | Authenticated | Customer create/edit |
| /users/create | Authenticated | Add a user without changing current login |
| /users/{id}/edit | Authenticated account owner | Name, username, avatar |

All authenticated accounts manage the shared task board. Ownership is not a
separate task permission in this classroom application. An account owner alone
may modify their user profile/credentials. Public lists omit password hashes,
reset tokens, private email history, and user email addresses.

## Local setup

Requirements: PHP 8.2+ (8.3 recommended), Composer 2, and PHP extensions ctype,
curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer,
xml; use pdo_sqlite locally, pdo_mysql for the hosting deployment.

```sh
composer update --prefer-dist
cp .env.example .env
php artisan key:generate
```

Create an empty database/database.sqlite file, then:

```sh
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 and register your account. Sample users have randomly
created unknown passwords and cannot be used as default logins. The seed records
preserve Enzo, Mia, Noah, Philline, Alexa, and Eunice from the earlier project.
The seeder is idempotent for these named sample records.

Breeze's controllers, LoginRequest, session regeneration, login throttling,
password resets, password confirmation, and password updates are already
scaffolded into the source and adapted to this layout. composer update installs
the laravel/breeze package. Do not rerun breeze:install over the customized
views/routes; that installer is for generating an initial scaffold. CSS and JS
are plain public assets, so this project requires no Node/Vite/Tailwind build.
See docs/AUTH-SCAFFOLD.md for provenance and details.

For MySQL local development, set DB_CONNECTION=mysql, DB_HOST, DB_PORT,
DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env, then migrate and seed.

## InfinityFree build and installation

1. Create a new, empty EnzoTSA4 GitHub repository and upload these raw files, including
   .github/workflows/build.yml, with composer.json at the repository root.
2. Run Actions → Test and build InfinityFree ZIP. Download the successful
   EnzoTSA4-InfinityFree artifact and extract its wrapper to obtain the inner ZIP.
3. Create a new hosting site/directory and an empty MySQL database. Back up the
   previous application rather than overwriting its files or database.
4. Extract the inner EnzoTSA4-InfinityFree.zip into htdocs. The ZIP includes
   production vendor dependencies and an unguessable private installer key.
5. Read htdocs/storage/app/installer.key in File Manager. Visit /setup.php,
   enter the key, site URL, MySQL details, and completion recipient.
6. Setup checks extensions/permissions, creates .env and a fresh APP_KEY, runs
   migrations and seeders, and creates storage/app/installed.lock. It never runs
   migrate:fresh. It rejects an existing nonempty database on a fresh install.
7. Register an account and complete the verification flow below. Preserve
   installed.lock. The private installer key is removed after success.
8. Add the resolved composer.lock artifact back to your GitHub repository.

The root index.php boots real Laravel through public/index.php. Root .htaccess
blocks app, bootstrap, config, database, resources, routes, storage, vendor,
dotfiles, and other private files from HTTP access. Upload it with the project;
it is essential when the full project lives inside htdocs. Source files remain
readable by PHP itself. On a conventional server, prefer public/ as document
root and use public/.htaccess instead. Local artisan serve uses public/.

The installer sets ASSET_PREFIX=public because assets and avatar uploads are
under htdocs/public on this hosting layout. Local artisan serve uses the empty
ASSET_PREFIX in .env.example. There is no public storage symlink requirement.
Application errors go to storage/logs/laravel.log; APP_DEBUG stays false.

## Mail configuration and verification

The activity permits log mail. Default configuration:

```dotenv
MAIL_MAILER=log
MAIL_LOG_CHANNEL=mail
MAIL_FROM_ADDRESS=no-reply@enzotsa4.example
MAIL_FROM_NAME=EnzoTSA4
TASK_NOTIFICATION_RECIPIENT=assessor@example.com
```

Replace the recipient with the configured assessment/test address. The actual
MIME email, including HTML and plain-text bodies, is written privately to
storage/logs/mail.log. It is not delivered to an inbox. The authenticated Emails
page shows a history record made after Mail::to(...)->send(...) succeeds.
Password reset links also use the configured mailer; in log mode their links
are in the private mail log, accessible to the site owner through File Manager.
Do not publish that log or include reset links in public screenshots.

Optional safe test SMTP example (use credentials from your test service):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=your-test-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-test-username
MAIL_PASSWORD=your-test-password
MAIL_SCHEME=smtp
MAIL_FROM_ADDRESS=your-verified-test-sender@example.com
```

Port 587 uses the transport's STARTTLS support; use smtps with the service's
implicit-TLS port when required. Keep the default log mailer if the hosting
network does not allow your SMTP service. Never commit credentials to GitHub.
Use php artisan config:clear after changing cached config locally. Production
packaging leaves configuration uncached so File Manager .env edits take effect.

TaskController::update locks and reloads the active task in a database
transaction, compares its previous status, then sends TaskCompleted only on a
transition from a non-done status to done. Saving done → done sends nothing.
Reopening and subsequently completing a task is a new completion and sends once.
Mail failure rolls the update/history back and displays an error. MySQL tables
use InnoDB for row locks. As with any synchronous SMTP transaction, an external
SMTP delivery followed by a database commit failure cannot provide a strict
exactly-once delivery guarantee; the assessment's normal duplicate-save case is
explicitly guarded and tested. Log mode needs no queue worker or real inbox.

## Validation and security

- Task title required, at most 120 characters, no line breaks; description at
  most 3000; due date required in YYYY-MM-DD format; priority low/normal/high;
  update status pending/in_progress/done. New tasks always start pending.
- Management routes use Laravel auth middleware, request validation, CSRF
  tokens, and HTTP method spoofing. Mutation data is explicitly allowlisted.
- Passwords use Laravel hashing; login is rate limited and sessions regenerate
  after successful login/registration. Logout invalidates the session/token.
- Customers require a name and valid unique email; update ignores their own ID.
- Usernames/emails are unique. Account mutation is limited to the account owner.
- Avatars must be real JPG/PNG images, at most 2048 KB and 6000 by 6000 pixels,
  and receive generated storage names. Image uploads are not executable scripts.
  They are displayed with object-fit and are not resized on the server.
- Blade escapes user text. Eloquent/query-builder values use bound parameters.
- Task deletion changes is_archived to true; it never hard-deletes the task.

## Tests

```sh
php artisan test
```

The workflow runs the feature suite against a separate in-memory SQLite database,
checks PHP syntax, and compiles all Blade views before creating the hosting ZIP.
The tests cover public access, protected routes, login/registration/password
reset, validation, CRUD/archive/restore, escaping, avatar validation, completion
email content, the actual log mailer, no duplicate email on done → done, and mail
failure rollback. Local static checks are described in docs/TESTING.md; they are
not a substitute for the PHP suite or a live hosting check.

## Required submission

- GitHub repository URL: add your actual repository link after uploading raw files.
- Hosted website URL: add your actual live URL after installation and verification.
- Migrations and database/seeders/DatabaseSeeder.php are included, satisfying the
  migration-and-seeder alternative to a database export.
- Capture evidence of pending → done, the generated email, a repeated done save
  with no extra email, guest login redirect, and an archived database record.

See docs/REQUIREMENTS.md and docs/UPGRADE-NOTES.md for the exact requirement map.
