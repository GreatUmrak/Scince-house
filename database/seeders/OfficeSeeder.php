<?php

namespace Database\Seeders;

use App\Models\Office;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $offices = [
            [
                'name' => 'Кабинет директора',
                'number' => '301',
                'floor' => '3',
                'building' => 'Главный корпус',
                'type' => 'office',
                'area' => 25,
                'description' => 'Кабинет технического директора',
            ],
            [
                'name' => 'Бухгалтерия',
                'number' => '205',
                'floor' => '2',
                'building' => 'Главный корпус',
                'type' => 'office',
                'area' => 30,
                'description' => 'Финансовый отдел',
            ],
            [
                'name' => 'IT-отдел',
                'number' => '410',
                'floor' => '4',
                'building' => 'Главный корпус',
                'type' => 'office',
                'area' => 40,
                'description' => 'Отдел информационных технологий',
            ],
            [
                'name' => 'Лаборатория №1',
                'number' => '101',
                'floor' => '1',
                'building' => 'Лабораторный корпус',
                'type' => 'laboratory',
                'area' => 60,
                'description' => 'Основная исследовательская лаборатория',
            ],
            [
                'name' => 'Лаборатория №2',
                'number' => '102',
                'floor' => '1',
                'building' => 'Лабораторный корпус',
                'type' => 'laboratory',
                'area' => 45,
                'description' => 'Лаборатория испытаний',
            ],
            [
                'name' => 'Серверная',
                'number' => 'B01',
                'floor' => 'Цоколь',
                'building' => 'Главный корпус',
                'type' => 'server_room',
                'area' => 20,
                'description' => 'Серверное помещение',
            ],
            [
                'name' => 'Склад оборудования',
                'number' => 'S01',
                'floor' => 'Цоколь',
                'building' => 'Главный корпус',
                'type' => 'warehouse',
                'area' => 80,
                'description' => 'Склад для хранения оборудования',
            ],
        ];

        foreach ($offices as $office) {
            Office::create($office);
        }

        $this->command->info('Создано офисов: ' . count($offices));
    }
}
