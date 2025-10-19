<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Wash Cloths',
            'description' => 'wash my previous cloths',
            'status' => 'pending',
            'due_date' => '2025-10-18 10:30:00',
            'user_id' => '1',
        ]);
    }
}
