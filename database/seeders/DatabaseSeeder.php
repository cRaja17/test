<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Chạy các seeder để tạo dữ liệu mẫu cho database
     * Gọi các seeder class khác theo thứ tự cần thiết
     */
    public function run(): void
    {
        // Gọi OrderSeeder để tạo dữ liệu orders
        $this->call(OrderSeeder::class);
    }
}
