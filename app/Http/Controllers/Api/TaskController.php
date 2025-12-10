<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['project_id', 'status', 'tag_ids']);
        $tasks = $this->taskRepository->getAllForUser($request->user()->id, $filters);
        return response()->json($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        
        $task = $this->taskRepository->create($data);
        return response()->json($task, 201);
    }

    public function show($id)
    {
        // Add authorization check if needed
        $task = $this->taskRepository->findById($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function update(UpdateTaskRequest $request, $id)
    {
        // Add authorization check
        $task = $this->taskRepository->update($id, $request->validated());
        return response()->json($task);
    }

    public function destroy($id)
    {
        // Add authorization check
        $this->taskRepository->delete($id);
        return response()->json(null, 204);
    }
}
