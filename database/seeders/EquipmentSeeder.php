<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\Office;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = EquipmentCategory::all();
        $offices = Office::all();

        // Получаем ID категорий по названию
        $measuringId = $categories->where('name', 'Измерительные приборы')->first()->id;
        $labId = $categories->where('name', 'Лабораторное оборудование')->first()->id;
        $computerId = $categories->where('name', 'Компьютерная техника')->first()->id;
        $networkId = $categories->where('name', 'Сетевое оборудование')->first()->id;
        $officeId = $categories->where('name', 'Оргтехника')->first()->id;

        // Получаем ID офисов
        $directorOffice = $offices->where('number', '301')->first()->id;
        $accountingOffice = $offices->where('number', '205')->first()->id;
        $itOffice = $offices->where('number', '410')->first()->id;
        $lab1 = $offices->where('number', '101')->first()->id;
        $lab2 = $offices->where('number', '102')->first()->id;
        $serverRoom = $offices->where('number', 'B01')->first()->id;

        $equipment = [
            // Компьютерная техника
            [
                'inventory_number' => 'PC-001',
                'name' => 'Рабочая станция HP Z4 G5',
                'category_id' => $computerId,
                'office_id' => $directorOffice,
                'model' => 'Z4 G5 Workstation',
                'serial_number' => 'HP98765432',
                'manufacturer' => 'HP Inc.',
                'purchase_date' => '2024-06-01',
                'price' => 189000.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Intel Xeon W-2400, 32GB RAM, 1TB SSD, RTX A4000',
                'warranty_months' => 36,
            ],
            [
                'inventory_number' => 'PC-002',
                'name' => 'Ноутбук Lenovo ThinkPad X1 Carbon',
                'category_id' => $computerId,
                'office_id' => $itOffice,
                'model' => 'X1 Carbon Gen 11',
                'serial_number' => 'LV12345678',
                'manufacturer' => 'Lenovo',
                'purchase_date' => '2024-08-15',
                'price' => 129000.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Intel Core i7-1365U, 16GB RAM, 512GB SSD',
                'warranty_months' => 36,
            ],
            [
                'inventory_number' => 'PC-003',
                'name' => 'Моноблок Apple iMac 24"',
                'category_id' => $computerId,
                'office_id' => $accountingOffice,
                'model' => 'iMac M3',
                'serial_number' => 'AP09876543',
                'manufacturer' => 'Apple Inc.',
                'purchase_date' => '2024-09-01',
                'price' => 189000.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Apple M3, 16GB RAM, 512GB SSD',
                'warranty_months' => 12,
            ],

            // Измерительные приборы
            [
                'inventory_number' => 'IMP-001',
                'name' => 'Цифровой осциллограф Rigol DS1054Z',
                'category_id' => $measuringId,
                'office_id' => $lab1,
                'model' => 'DS1054Z',
                'serial_number' => 'DS1T191234567',
                'manufacturer' => 'Rigol Technologies',
                'purchase_date' => '2023-03-15',
                'price' => 45990.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => '4-канальный цифровой осциллограф 50 МГц',
                'warranty_months' => 36,
            ],
            [
                'inventory_number' => 'IMP-002',
                'name' => 'Мультиметр Fluke 87V',
                'category_id' => $measuringId,
                'office_id' => $lab2,
                'model' => '87V',
                'serial_number' => 'FL87654321',
                'manufacturer' => 'Fluke Corporation',
                'purchase_date' => '2023-06-20',
                'price' => 52990.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Промышленный мультиметр True RMS',
                'warranty_months' => 12,
            ],

            // Лабораторное оборудование
            [
                'inventory_number' => 'LAB-001',
                'name' => 'Центрифуга Eppendorf 5424 R',
                'category_id' => $labId,
                'office_id' => $lab1,
                'model' => '5424 R',
                'serial_number' => 'EP12345678',
                'manufacturer' => 'Eppendorf AG',
                'purchase_date' => '2023-09-01',
                'price' => 189000.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Микроцентрифуга с охлаждением',
                'warranty_months' => 24,
            ],

            // Сетевое оборудование
            [
                'inventory_number' => 'NET-001',
                'name' => 'Маршрутизатор Cisco ISR 1100',
                'category_id' => $networkId,
                'office_id' => $serverRoom,
                'model' => 'ISR 1100-6G',
                'serial_number' => 'CS12345678',
                'manufacturer' => 'Cisco Systems',
                'purchase_date' => '2023-05-20',
                'price' => 75900.00,
                'status' => 'active',
                'condition' => 'needs_repair',
                'description' => 'Маршрутизатор с 6 портами GE',
                'warranty_months' => 12,
            ],

            // Оргтехника
            [
                'inventory_number' => 'OFC-001',
                'name' => 'МФУ Canon imageRUNNER ADVANCE DX C3830i',
                'category_id' => $officeId,
                'office_id' => $accountingOffice,
                'model' => 'C3830i',
                'serial_number' => 'CN56789012',
                'manufacturer' => 'Canon Inc.',
                'purchase_date' => '2024-02-01',
                'price' => 245000.00,
                'status' => 'active',
                'condition' => 'working',
                'description' => 'Цветное МФУ A3, 30 стр/мин',
                'warranty_months' => 24,
            ],
        ];

        foreach ($equipment as $item) {
            Equipment::create($item);
        }

        $this->command->info('Создано единиц оборудования: ' . count($equipment));
        $this->command->info('Статистика:');
        $this->command->info('- Всего: ' . Equipment::count());
        $this->command->info('- Рабочих: ' . Equipment::where('condition', 'working')->count());
        $this->command->info('- Требуют ремонта: ' . Equipment::where('condition', 'needs_repair')->count());
    }
}
