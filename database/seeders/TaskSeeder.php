<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Buy groceries',
            'status' => 'pending',
            'is_archived' => false,
        ]);

        Task::create([
            'title' => 'Submit report',
            'status' => 'pending',
            'is_archived' => false,
        ]);

        Task::create([
            'title' => 'Fix login bug',
            'status' => 'done',
            'is_archived' => false,
        ]);
    }
}