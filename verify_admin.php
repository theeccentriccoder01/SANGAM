<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
// Bootstrap Laravel
$kernel->bootstrap();
use App\Models\User;
$admin = User::where('email','admin@sangam.edu')->first(['id','name','email','is_admin','onboarding_completed']);
if(!$admin){
    echo json_encode(['exists'=>false]);
    exit(1);
}
echo json_encode(['exists'=>true,'data'=>$admin->toArray()], JSON_PRETTY_PRINT);
