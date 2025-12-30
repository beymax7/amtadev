<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$admins = \Illuminate\Support\Facades\DB::table('usuario_rols')
    ->join('roles', 'roles.id', '=', 'usuario_rols.roles_id')
    ->where('roles.nombre', 'ADMINISTRADOR')
    ->select('usuario_rols.id','usuario_rols.usuario','usuario_rols.estado','usuario_rols.usuarios_id','usuario_rols.cargo','usuario_rols.registro')
    ->get();

$total = $admins->count();
$active = $admins->where('estado', 1)->count();

echo "Total (todos): $total\n";
echo "Activos: $active\n\n";

if ($total) {
    foreach ($admins as $a) {
        printf("id:%d | usuario:%s | usuarios_id:%s | cargo:%s | estado:%s | registro:%s\n",
            $a->id,
            $a->usuario ?? '',
            $a->usuarios_id ?? '',
            $a->cargo ?? '',
            ($a->estado ? 'activo' : 'inactivo'),
            $a->registro ?? ''
        );
    }
}
