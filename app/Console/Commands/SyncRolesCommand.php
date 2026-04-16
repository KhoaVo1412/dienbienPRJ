<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Roless;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class SyncRolesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roles:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize legacy roless data to Spatie permission system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting role synchronization...');

        // 1. Get all legacy roles from the 'roless' table using raw DB to be safe
        $legacyRoles = DB::table('roless')->get();

        foreach ($legacyRoles as $legacyRole) {
            $roleName = $legacyRole->name;
            
            // 2. Ensure the role exists in Spatie's 'roles' table
            $spatieRole = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web'
            ]);

            $this->info("Mapping legacy role: {$roleName}");
            
            // 3. Get all users linked to this legacy role via 'role_user' pivot
            $userIds = DB::table('role_user')
                ->where('role_id', $legacyRole->id)
                ->pluck('user_id');
            
            foreach ($userIds as $userId) {
                $user = User::find($userId);
                if ($user) {
                    // 4. Assign the role using Spatie's assignRole
                    $user->assignRole($spatieRole);
                    $this->line(" - Assigned {$roleName} to user: {$user->email}");
                }
            }
        }

        $this->info('Role synchronization completed successfully.');
    }
}
