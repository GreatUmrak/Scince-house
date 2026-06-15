<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            OfficeSeeder::class,
            EquipmentCategorySeeder::class,
            EquipmentSeeder::class,
        ]);
        
        $this->command->info('База данных успешно заполнена!');
        $this->command->info('Данные для входа:');
        $this->command->info('Email: admin@science-house.ru');
        $this->command->info('Пароль: password123');
    }
}