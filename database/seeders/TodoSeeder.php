<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    /**
     * Isi 2.000 catatan buatan untuk uji performa halaman /todos.
     * Seed faker dikunci supaya isi datanya sama setiap kali diulang.
     */
    public function run(): void
    {
        fake()->seed(13);

        Todo::query()->delete();

        foreach (range(1, 4) as $batch) {
            Todo::insert(
                Todo::factory()->count(500)->raw()
            );
        }
    }
}
