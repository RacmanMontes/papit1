<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LoginLog;
use App\Models\User;
use Carbon\Carbon;

class LoginLogsSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please seed users first.');
            return;
        }
        
        $this->command->info('Creating login logs...');
        
        foreach ($users as $user) {
            // Create 3-10 login logs per user
            $logCount = rand(3, 10);
            
            for ($i = 0; $i < $logCount; $i++) {
                $loginDate = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23));
                
                LoginLog::create([
                    'user_id' => $user->id,
                    'ip_address' => $this->generateIp(),
                    'user_agent' => $this->generateUserAgent(),
                    'logged_in_at' => $loginDate,
                    'logged_out_at' => rand(0, 1) ? $loginDate->copy()->addHours(rand(1, 8)) : null,
                ]);
            }
        }
        
        $this->command->info("Created " . LoginLog::count() . " login logs!");
    }
    
    private function generateIp(): string
    {
        return rand(1, 255) . '.' . rand(0, 255) . '.' . rand(0, 255) . '.' . rand(0, 255);
    }
    
    private function generateUserAgent(): string
    {
        $browsers = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36 Edg/91.0.864.59',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        ];
        
        return $browsers[array_rand($browsers)];
    }
}