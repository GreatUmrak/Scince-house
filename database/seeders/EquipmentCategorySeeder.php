<?php

namespace Database\Seeders;

use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Измерительные приборы',
                'description' => 'Осциллографы, мультиметры, анализаторы спектра',
            ],
            [
                'name' => 'Лабораторное оборудование',
                'description' => 'Центрифуги, микроскопы, термостаты',
            ],
            [
                'name' => 'Компьютерная техника',
                'description' => 'ПК, ноутбуки, серверы, мониторы',
            ],
            [
                'name' => 'Сетевое оборудование',
                'description' => 'Маршрутизаторы, коммутаторы, точки доступа',
            ],
            [
                'name' => 'Оргтехника',
                'description' => 'Принтеры, сканеры, проекторы',
            ],
            [
                'name' => 'Климатическое оборудование',
                'description' => 'Кондиционеры, осушители, вентиляция',
            ],
            [
                'name' => 'Мебель',
                'description' => 'Столы, стулья, шкафы для оборудования',
            ],
        ];

        foreach ($categories as $category) {
            EquipmentCategory::create($category);
        }

        $this->command->info('Создано категорий: ' . count($categories));
    }
}
