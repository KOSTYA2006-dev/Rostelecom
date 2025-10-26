<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TestAuth extends Command
{
    protected $signature = 'test:auth';
    protected $description = 'Test authentication';

    public function handle()
    {
        $admin = User::where('email', 'admin@rostel.ru')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return 1;
        }
        
        $this->info("Testing login with admin@rostel.ru...");
        
        // Проверяем пароль
        if (Hash::check('admin123', $admin->password)) {
            $this->info("Password is correct!");
        } else {
            $this->error("Password is incorrect!");
        }
        
        // Проверяем все методы
        $this->info("isAdmin(): " . ($admin->isAdmin() ? 'Yes' : 'No'));
        $this->info("isBlocked(): " . ($admin->isBlocked() ? 'Yes' : 'No'));
        $this->info("isPending(): " . ($admin->isPending() ? 'Yes' : 'No'));
        $this->info("hasAccess('admin'): " . ($admin->hasAccess('admin') ? 'Yes' : 'No'));
        
        return 0;
    }
}