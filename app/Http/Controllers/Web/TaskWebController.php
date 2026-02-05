<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Http\Services\TaskService;
use Illuminate\Http\Request;

class TaskWebController extends BaseWebController
{
    public $service;
    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {
            $tasks = $this->service->paginate();
            return $this->successResponse(
                'Tasks retrieved successfully.',
                null,
                ['tasks' => $tasks],
            'Tasks/Index')
                ;
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error loading tasks'
            );
        }
    }

    public function show($id)
    {
        try {
            $task = $this->service->findById($id);

            if (! $task) {
                return $this->errorResponse(
                    'Can not find task with id: ' . $id,
                    'tasks.index'
                );
            }

            return $this->successResponse(
                null,
                null,
                ['task' => $task],
                'Tasks/Show'
            );

        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Task not found with id: ' . $id . '.'
            );
        }
    }

    public function store(TaskRequest $request)
    {
        try {
            $this->service->create($request->validated());

            return $this->successResponse(
                'Task created successfully.',
                'tasks.index'
            );

        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error creating task.'
            );
        }
    }

    public function update(TaskRequest $request, $id)
    {
        try {
            $updated = $this->service->update($id, $request->validated());

            if (! $updated) {
                return $this->errorResponse(
                    'Task not found with id: ' . $id . '.'
                );
            }

            return $this->successResponse(
                'Task updated successfully.',
                'tasks.index'
            );

        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error updating task with id: ' . $id . '.'
            );
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->destroy($id);

            return $this->successResponse(
                'Task deleted successfully.',
                'tasks.index'
            );

        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error deleting task with id: ' . $id . '.'
            );
        }
    }
}
