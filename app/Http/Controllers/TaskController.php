<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use App\DTOs\CreateTaskDTO;
use App\DTOs\UpdateTaskDTO;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function store(Request $request)
    {
        $dto = CreateTaskDTO::fromArray($request->all());

        return response()->json(
            $this->taskService->create($dto),
            201
        );
    }

    public function update(Request $request, $task)
    {
        $taskModel = Task::where('task_id', $task)->firstOrFail();
        $dto = UpdateTaskDTO::fromArray($request->all());
        $updated = $this->taskService->update($taskModel, $dto);
        
        return response()->json($updated);
    }

    public function index()
    {
        return response()->json(
            $this->taskService->all()
        );
    }

    public function destroy($task)
    {
        $taskModel = Task::where('task_id', $task)->firstOrFail();
        $this->taskService->delete($taskModel);
        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
}
