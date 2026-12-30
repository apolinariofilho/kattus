<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = getenv('ADMIN_EMAIL') ?: 'admin@admin.com';
$password = getenv('ADMIN_PASSWORD');

if (! is_string($password) || $password === '') {
    fwrite(STDERR, "ADMIN_PASSWORD precisa ser configurada no ambiente.\n");
    exit(1);
}

$users = Illuminate\Support\Facades\DB::table('users');
$admin = (clone $users)->where('email', $email)->first();

if (! $admin) {
    $users->insert([
        'name' => 'Admin',
        'email' => $email,
        'password' => Illuminate\Support\Facades\Hash::make($password),
        'status' => 1,
        'role_id' => 1,
        'view_permission' => 'global',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Administrador do deploy criado.\n";
} elseif (! Illuminate\Support\Facades\Hash::check($password, $admin->password)) {
    (clone $users)->where('id', $admin->id)->update([
        'password' => Illuminate\Support\Facades\Hash::make($password),
        'updated_at' => now(),
    ]);
    echo "Senha do administrador sincronizada com o segredo do deploy.\n";
}
