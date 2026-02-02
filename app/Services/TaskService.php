<?php

namespace App\Services;

use App\Models\Task;
use App\DTOs\CreateTaskDTO;
use App\DTOs\UpdateTaskDTO;

class TaskService
{
    public function create(CreateTaskDTO $dto): Task
    {
        return Task::create([
            'name'        => $dto->name,
            'description' => $dto->description,
            'priority'    => $dto->priority,
        ]);
    }

    public function update(Task $task, UpdateTaskDTO $dto): Task
    {
        $task->update(array_filter([
            'name'        => $dto->name,
            'description' => $dto->description,
            'priority'    => $dto->priority,
        ], function ($value) {
            return $value !== null;
        }));

        return $task;
    }

    public function all()
    {
        return Task::latest()->get();
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
