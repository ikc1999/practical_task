<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

/**
 * Controller managing Task CRUD operations.
 */
class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * Create a new TaskController instance and authorize resource actions.
     */
    public function __construct()
    {
        $this->authorizeResource(Task::class, 'task');
    }

    /**
     * Display a listing of all tasks.
     *
     * @return \Illuminate\Http\JsonResponse List of task records.
     */
    public function index()
    {
        return response()->json(Task::all());
    }

    /**
     * Store a newly created task in storage.
     *
     * @param Request $request Incoming HTTP request with task payload.
     * @return \Illuminate\Http\JsonResponse Created task resource.
     */
    public function store(StoreTaskRequest $request)
    {
        $validated = $request->validated();

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    /**
     * Display the specified task.
     *
     * @param Task $task The target task model instance.
     * @return \Illuminate\Http\JsonResponse The task resource.
     */
    public function show(Task $task)
    {
        return response()->json($task);
    }

    /**
     * Update the specified task in storage.
     *
     * @param Request $request Incoming HTTP request with updated fields.
     * @param Task $task The target task model instance to update.
     * @return \Illuminate\Http\JsonResponse The updated task resource.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $validated = $request->validated();

        $task->update($validated);
        return response()->json($task);
    }

    /**
     * Remove the specified task from storage.
     *
     * @param Task $task The target task model instance to delete.
     * @return \Illuminate\Http\JsonResponse Empty response with 204 No Content status.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
