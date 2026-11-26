<?php
return ['default' => 'local', 'disks' => [
 'local' => ['driver' => 'local', 'root' => storage_path('app/private'), 'throw' => true],
 'avatars' => ['driver' => 'local', 'root' => public_path('uploads'), 'visibility' => 'public', 'throw' => true],
], 'links' => []];
