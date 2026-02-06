<?php

$user = \App\Models\User::where('email', 'ramy@pura.com')->first();

if ($user) {
    $userId = $user->id;
    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    $tables = ['bookings', 'brunches', 'buffet_services', 'custom_links', 'event_checklists', 'event_services', 'events', 'settings', 'model_has_roles', 'model_has_permissions', 'role_has_permissions', 'roles', 'permissions', 'whatsapp_instances', 'whatsapp_messages', 'whatsapp_webhooks', 'cache', 'jobs', 'sessions', 'password_reset_tokens'];
    foreach ($tables as $table) {
        \Illuminate\Support\Facades\DB::table($table)->truncate();
    }
    \App\Models\User::where('id', '!=', $userId)->delete();
    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    // Recreate role
    $role = \BezhanSalleh\FilamentShield\Support\Utils::createRole();
    $role->syncPermissions(\Spatie\Permission\Models\Permission::pluck('id'));
    $user->assignRole($role);
    echo "Database cleared except super admin, role recreated.\n";
} else {
    echo "Super admin not found.\n";
}
