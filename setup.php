<?php
// One-time setup for a fresh, dedicated InfinityFree MySQL database.
// The key lives in storage/app/installer.key; root .htaccess blocks that directory.
declare(strict_types=1);
ini_set('display_errors', '0');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
$root = __DIR__;
if (is_file($root.'/storage/app/installed.lock')) { http_response_code(403); exit('Setup is locked. Open the website home page.'); }
session_name('enzotsa4_setup');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict', 'use_strict_mode' => true]);
$_SESSION['setup_csrf'] ??= bin2hex(random_bytes(24));
function esc($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function envQuote(string $value): string { return str_replace('$', chr(92).'$' , json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)); }
$checks = [
 'PHP 8.2 or newer' => version_compare(PHP_VERSION, '8.2.0', '>='),
 'Composer dependencies included' => is_file($root.'/vendor/autoload.php'),
 'Private installer key exists' => is_file($root.'/storage/app/installer.key'),
];
foreach (['pdo_mysql','mbstring','openssl','fileinfo','ctype','dom','tokenizer','xml'] as $ext) $checks['PHP extension: '.$ext] = extension_loaded($ext);
foreach (['storage','storage/logs','storage/app','storage/framework/sessions','storage/framework/views','storage/framework/cache/data','bootstrap/cache','public/uploads'] as $dir) {
 if (!is_dir($root.'/'.$dir)) @mkdir($root.'/'.$dir, 0755, true);
 $checks['Writable: '.$dir] = is_writable($root.'/'.$dir);
}
$checks['Project directory is writable'] = is_writable($root);
$ready = !in_array(false, $checks, true);
$error = '';
$done = false;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
 try {
  if (!$ready) throw new RuntimeException('Resolve the checks below before installing.');
  if (!hash_equals($_SESSION['setup_csrf'], (string) ($_POST['_token'] ?? ''))) throw new RuntimeException('The setup session expired. Refresh this page and try again.');
  $storedKey = trim((string) file_get_contents($root.'/storage/app/installer.key'));
  if ($storedKey === '' || !hash_equals($storedKey, trim((string) ($_POST['installer_key'] ?? '')))) throw new RuntimeException('The installer key is incorrect. Copy it from storage/app/installer.key in your File Manager.');
  $values = [];
  foreach (['app_url','db_host','db_database','db_username','db_password','recipient'] as $field) {
   $values[$field] = (string) ($_POST[$field] ?? '');
   if ($field !== 'db_password') $values[$field] = trim($values[$field]);
   if (strlen($values[$field]) > 500 || preg_match('/[\r\n\x00]/', $values[$field])) throw new RuntimeException('One of the configuration fields is invalid.');
  }
  $url = parse_url($values['app_url']);
  if (!$url || !in_array($url['scheme'] ?? '', ['http','https'], true) || empty($url['host']) || !in_array($url['path'] ?? '', ['', '/'], true) || isset($url['user']) || isset($url['pass']) || isset($url['query']) || isset($url['fragment'])) throw new RuntimeException('Enter your full site URL, for example https://your-domain.example, without a folder path.');
  foreach (['db_host','db_database','db_username','db_password'] as $field) if ($values[$field] === '') throw new RuntimeException('All MySQL fields are required. Use the database details from your hosting control panel.');
  if (!preg_match('/^[a-zA-Z0-9.-]+$/', $values['db_host'])) throw new RuntimeException('The MySQL hostname is invalid.');
  if (!preg_match('/^[a-zA-Z0-9_]+$/', $values['db_database'])) throw new RuntimeException('The MySQL database name is invalid.');
  if (!filter_var($values['recipient'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid notification recipient email address.');
  try {
   $pdo = new PDO('mysql:host='.$values['db_host'].';port=3306;dbname='.$values['db_database'].';charset=utf8mb4', $values['db_username'], $values['db_password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
   if (!is_file($root.'/.env') && $pdo->query('SHOW TABLES')->fetchColumn() !== false) throw new RuntimeException('This database already contains tables. Use a new, empty database for EnzoTSA4.');
  } catch (PDOException $e) { throw new RuntimeException('MySQL connection failed. Recheck the hostname, database name, username, and database password.'); }
  $env = [
   'APP_NAME' => 'EnzoTSA4', 'APP_ENV' => 'production', 'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
   'APP_DEBUG' => 'false', 'APP_URL' => rtrim($values['app_url'],'/'), 'APP_TIMEZONE' => 'Asia/Manila', 'ASSET_PREFIX' => 'public',
   'DB_CONNECTION' => 'mysql', 'DB_HOST' => $values['db_host'], 'DB_PORT' => '3306', 'DB_DATABASE' => $values['db_database'],
   'DB_USERNAME' => $values['db_username'], 'DB_PASSWORD' => $values['db_password'], 'SESSION_DRIVER' => 'file',
   'SESSION_SECURE_COOKIE' => ($url['scheme'] === 'https' ? 'true' : 'false'), 'SESSION_LIFETIME' => '120',
   'CACHE_STORE' => 'file', 'QUEUE_CONNECTION' => 'sync', 'LOG_CHANNEL' => 'single', 'LOG_LEVEL' => 'info',
   'MAIL_MAILER' => 'log', 'MAIL_LOG_CHANNEL' => 'mail', 'MAIL_FROM_ADDRESS' => 'no-reply@enzotsa4.example',
   'MAIL_FROM_NAME' => 'EnzoTSA4', 'TASK_NOTIFICATION_RECIPIENT' => $values['recipient'],
  ];
  $text = '';
  foreach ($env as $key => $value) $text .= $key.'='.(in_array($key, ['APP_DEBUG','SESSION_SECURE_COOKIE'], true) ? $value : envQuote($value))."\n";
  if (file_put_contents($root.'/.env.setup', $text, LOCK_EX) === false || !rename($root.'/.env.setup', $root.'/.env')) throw new RuntimeException('Unable to save the configuration. Check directory permissions.');
  @chmod($root.'/.env', 0600);
  require $root.'/vendor/autoload.php';
  $app = require $root.'/bootstrap/app.php';
  $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
  $kernel->bootstrap();
  if (Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]) !== 0) throw new RuntimeException('Database setup did not finish. Check storage/logs/laravel.log, fix the issue, and retry.');
  if (Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]) !== 0) throw new RuntimeException('Sample records could not be created. Check storage/logs/laravel.log and retry.');
  if (file_put_contents($root.'/storage/app/installed.lock', date(DATE_ATOM), LOCK_EX) === false) throw new RuntimeException('Unable to lock setup. Check storage/app permissions.');
  @unlink($root.'/storage/app/installer.key');
  $_SESSION = []; session_destroy(); $done = true;
 } catch (Throwable $e) {
  // Do not expose a stack trace or database credentials to a public response.
  $error = $e instanceof RuntimeException && !($e instanceof PDOException) ? $e->getMessage() : 'Setup could not finish. Check storage/logs/laravel.log and your configuration, then retry.';
 }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Set up EnzoTSA4</title>
<style>body{margin:0;background:#f4f8fc;color:#14263d;font-family:system-ui,sans-serif}main{max-width:660px;margin:40px auto;padding:28px;background:white;border:1px solid #dce6ed;border-radius:20px}h1{letter-spacing:-.04em}p,li{line-height:1.7;color:#56677b}label{display:block;font-weight:650;margin:18px 0 7px}input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #bfcdd8;border-radius:9px;font:inherit}button,.button{display:inline-block;margin-top:20px;background:#087f8c;color:white;padding:13px 20px;border:0;border-radius:10px;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}.error{padding:14px;background:#fff0ee;color:#ad3025;border-radius:10px}.ok{color:#146244}.no{color:#ad3025}small{color:#56677b}details{margin-top:24px}@media(max-width:720px){main{margin:18px;padding:22px}}</style></head><body><main>
<div style="color:#087f8c;font-weight:800">EnzoTSA4</div>
<?php if ($done): ?><h1>Your workspace is ready.</h1><p>Setup is now locked. Create your own login account to manage tasks. Sample user accounts do not have shared passwords.</p><a class="button" href="/register">Create my account</a>
<?php else: ?><h1>Set up your workspace.</h1><p>Use a new, empty MySQL database. Your existing website files and databases are not imported or overwritten by this installer.</p>
<?php if ($error): ?><p class="error" role="alert"><?= esc($error) ?></p><?php endif ?>
<?php if (!$checks['Composer dependencies included']): ?><p class="error">This is the source package. Run the included GitHub build workflow and upload the contents of EnzoTSA4-InfinityFree.zip. See START-HERE.txt.</p><?php endif ?>
<?php if ($ready): ?><form method="POST" autocomplete="off"><input type="hidden" name="_token" value="<?= esc($_SESSION['setup_csrf']) ?>">
<label for="installer_key">Private installer key</label><input id="installer_key" name="installer_key" type="password" required><small>Copy the key from storage/app/installer.key using File Manager.</small>
<label for="app_url">Full website URL</label><input id="app_url" name="app_url" type="url" placeholder="https://your-domain.example" value="<?= esc($_POST['app_url'] ?? '') ?>" required>
<label for="db_host">MySQL hostname</label><input id="db_host" name="db_host" placeholder="Use the hostname from your hosting control panel" value="<?= esc($_POST['db_host'] ?? '') ?>" required>
<label for="db_database">MySQL database name</label><input id="db_database" name="db_database" value="<?= esc($_POST['db_database'] ?? '') ?>" required>
<label for="db_username">MySQL username</label><input id="db_username" name="db_username" value="<?= esc($_POST['db_username'] ?? '') ?>" required>
<label for="db_password">MySQL password</label><input id="db_password" name="db_password" type="password" required>
<label for="recipient">Task completion recipient</label><input id="recipient" name="recipient" type="email" value="<?= esc($_POST['recipient'] ?? '') ?>" placeholder="assessor@example.com" required><small>Emails are generated in the private mail log; no inbox or SMTP credentials are needed.</small><br><button type="submit">Create my workspace</button></form><?php endif ?>
<details <?= !$ready ? 'open' : '' ?>><summary>Server readiness checks</summary><ul><?php foreach ($checks as $label => $ok): ?><li class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? 'Ready' : 'Needs attention' ?> — <?= esc($label) ?></li><?php endforeach ?></ul></details>
<?php endif ?></main></body></html>
