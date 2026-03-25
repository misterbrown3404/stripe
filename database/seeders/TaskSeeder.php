<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            ['title' => 'Build a landing page', 'category' => 'Coding', 'is_ai_generated' => false],
            ['title' => 'Analyse your finances', 'category' => 'Finance', 'is_ai_generated' => false],
            ['title' => 'Write LinkedIn post', 'category' => 'Network', 'is_ai_generated' => false],
            ['title' => 'Design one component', 'category' => 'Design', 'is_ai_generated' => false],
            ['title' => 'Cold email one person', 'category' => 'Network', 'is_ai_generated' => false],
            ['title' => 'Read one chapter', 'category' => 'Learning', 'is_ai_generated' => false],
            ['title' => 'Complete React module', 'category' => 'Coding', 'is_ai_generated' => false],
            ['title' => 'Draft business plan', 'category' => 'Business', 'is_ai_generated' => false],
            ['title' => 'Update portfolio', 'category' => 'Design', 'is_ai_generated' => false],
            ['title' => 'Fix three bugs', 'category' => 'Coding', 'is_ai_generated' => false],
            ['title' => 'Call potential client', 'category' => 'Business', 'is_ai_generated' => false],
            ['title' => 'Review weekly budget', 'category' => 'Finance', 'is_ai_generated' => false],
            ['title' => 'Watch tutorial video', 'category' => 'Learning', 'is_ai_generated' => false],
            ['title' => 'Optimize SQL query', 'category' => 'Coding', 'is_ai_generated' => false],
            ['title' => 'Sketch app wireframe', 'category' => 'Design', 'is_ai_generated' => false],
        ];

        foreach ($tasks as $task) {
            \App\Models\Task::create($task);
        }
    }
}
