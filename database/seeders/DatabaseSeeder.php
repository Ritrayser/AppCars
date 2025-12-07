<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\ComfortCategory;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user1 = User::factory()->create([
            'name' => 'Tom',
            'email' => 'Tom@bk.ru',
            'password' => Hash::make('123456789')
        ]);

        $user2 = User::factory()->create([
            'name' => 'Bob',
            'email' => 'Bob@bk.ru',
            'password' => Hash::make('123456789')
        ]);

        $user3 = User::factory()->create([
            'name' => 'Jack',
            'email' => 'Jack@bk.ru',
            'password' => Hash::make('123456789')
        ]);

        $comfort1 = ComfortCategory::query()->create(
            [
                'name' => 'Первая'
            ]
        );

        $comfort2 = ComfortCategory::query()->create(
            [
                'name' => 'Вторая'
            ]
        );
        
        $comfort3 = ComfortCategory::query()->create(
            [
                'name' => 'Третья'
            ]
        );

        $carModel1 = CarModel::create([
            'name' => 'X5',
            'comfort_category_id' => $comfort1->id,
        ]);

        $carModel2 = CarModel::create([
            'name' => 'Camry',
            'comfort_category_id' => $comfort2->id,
        ]);

        $carModel3 = CarModel::create([
            'name' => 'k3',
            'comfort_category_id' => $comfort3->id,
        ]);

        $car1 = Car::query()->create([
            'name' => 'BMW',
            'car_model_id' => $carModel1->id,
        ]);

        $car2 = Car::query()->create([
            'name' => 'Toyota',
            'car_model_id' => $carModel2->id,
        ]);

        $car3 = Car::query()->create([
            'name' => 'Kia',
            'car_model_id' => $carModel3->id,

        ]);

        $position1 = Position::query()->create([
            'name' => 'Директор'
        ]);

        $position2 = Position::query()->create([
            'name' => 'Начальник Отдела'
        ]);

        $position3 = Position::query()->create([
            'name' => 'Сотрудник'
        ]);




        $user1->position()->associate($position1);

        $user1->save();

        $user2->position()->associate($position2);

        $user2->save();

        $user3->position()->associate($position3);

        $user3->save();

        $car1->carModel()->associate($carModel1);

        $car1->save();

        $car2->carModel()->associate($carModel2);

        $car2->save();

        $car3->carModel()->associate($carModel3);

        $car3->save();

        $position1->categories()->saveMany([$comfort1, $comfort2]);

        $position2->categories()->saveMany([$comfort2, $comfort3]);

        $position3->categories()->save($comfort3);
    }
}
