<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('app:installer-key', function () {
 $path = storage_path('app/installer.key');
 if (!is_file($path)) file_put_contents($path, bin2hex(random_bytes(24)), LOCK_EX);
 $this->info('Installer key: '.trim(file_get_contents($path)));
})->purpose('Create or display the private one-time web installer key.');
