<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@12345'),
                'role'=>'admin',
            ]
        );
        $user->syncRoles(['admin']);
            
        
        $user->syncRoles(['admin']);

        $user = User::firstOrCreate(
            ['email' => 'teacher@gmail.com'],
            [
                'name' => 'Teacher',
                'password' => Hash::make('Teacher@12345'),
                'role'=>'teacher',
                'role' => 'teacher',
            ]
        );
        $user->syncRoles(['teacher']);

        $user = User::firstOrCreate(
            ['email' => 'student@gmail.com'],
            [
                'name' => 'Student',
                'password' => Hash::make('Student@12345'),
                'role'=>'student',
            ]
        );
        $user->syncRoles(['student']);

        $user->assignRole('admin');
         $user->assignRole('teacher');
          $user->assignRole('student');

        $user->syncRoles(['student']);
    }
}
