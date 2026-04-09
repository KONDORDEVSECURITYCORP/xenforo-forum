<?php
/**
 * Script para actualizar la contraseña del Super Admin
 * Usuario: KONDORDEVSECURITYCORPcorp@proton.me
 * Nueva contraseña: a*@{B,@5myQi9s`JHq
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\UserAuthenticate;
use Illuminate\Support\Facades\Hash;

$email = 'admin@forum.com';
$newPassword = 'new-password';

echo "===========================================\n";
echo "ACTUALIZAR CONTRASEÑA SUPER ADMIN\n";
echo "===========================================\n\n";

// Buscar el usuario
$user = User::where('email', $email)->first();

if (!$user) {
    echo "ERROR: Usuario con email {$email} no encontrado.\n";
    exit(1);
}

echo "Usuario encontrado:\n";
echo "  - ID: {$user->user_id}\n";
echo "  - Username: {$user->username}\n";
echo "  - Email: {$user->email}\n";
echo "  - Admin: " . ($user->is_admin ? 'Sí' : 'No') . "\n\n";

// Actualizar contraseña
$auth = UserAuthenticate::find($user->user_id);

if (!$auth) {
    // Crear registro de autenticación si no existe
    $auth = new UserAuthenticate();
    $auth->user_id = $user->user_id;
}

$auth->setPassword($newPassword);
$auth->save();

echo "✓ Contraseña actualizada correctamente!\n\n";
echo "Nuevas credenciales:\n";
echo "  - Email: {$email}\n";
echo "  - Contraseña: {$newPassword}\n";
echo "===========================================\n";
