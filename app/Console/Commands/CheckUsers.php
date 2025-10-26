<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUsers extends Command
{
    protected $signature = 'check:users';
    protected $description = 'Check users in database';

    public function handle()
    {
        $users = User::all();
        
        $this->info('Users in database:');
        foreach ($users as $user) {
            $this->line("ID: {$user->id} | Name: {$user->fio} | Email: {$user->email} | Role: " . ($user->role ?? 'null'));
        }
        
        return 0;
    }
}