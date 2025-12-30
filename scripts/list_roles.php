<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$roles = \Illuminate\Support\Facades\DB::table('roles')->select('id','nombre','descripcion','estado','registro','created_at','updated_at')->get();

if ($roles->isEmpty()) {
    echo "No se encontraron roles\n";
    exit;
}

foreach ($roles as $r) {
    printf("id: %d | nombre: %s | descripcion: %s | estado: %s | registro: %s | created_at: %s\n", $r->id, $r->nombre ?? '', $r->descripcion ?? '', ($r->estado ? 'activo' : 'inactivo'), $r->registro ?? '', $r->created_at ?? '');
}
