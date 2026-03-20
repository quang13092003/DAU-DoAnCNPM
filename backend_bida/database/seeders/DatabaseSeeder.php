<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin; // Thêm dòng này nếu bạn có bảng admins
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản trong bảng users
        User::create([
            'name' => 'Hoang Admin',
            'email' => 'hoang@gmail.com',
            'password' => Hash::make('1234'), // Mật khẩu là 1234
        ]);

        // Nếu dự án của bạn dùng bảng 'admins' riêng, hãy tạo thêm ở đây:
        // Admin::create([
        //    'username' => 'hoang',
        //    'password' => Hash::make('1234'), 
        // ]);
    }
}
