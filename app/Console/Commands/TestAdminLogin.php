<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TestAdminLogin extends Command
{
    protected $signature = 'test:admin-login';
    protected $description = 'Test admin login functionality';

    public function handle()
    {
        $admin = User::where('email', 'admin@rostel.ru')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return 1;
        }
        
        $this->info("Admin user found: {$admin->fio} ({$admin->email})");
        $this->info("Role: " . ($admin->role ?? 'null'));
        $this->info("Is Admin: " . ($admin->isAdmin() ? 'Yes' : 'No'));
        $this->info("Is Blocked: " . ($admin->isBlocked() ? 'Yes' : 'No'));
        $this->info("Is Pending: " . ($admin->isPending() ? 'Yes' : 'No'));
        
        return 0;
    }
}