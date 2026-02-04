<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\TaskFilterRequest;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Http\Services\TaskService;
use Illuminate\Http\Request;

class TaskApiController extends BaseApiController
{
    public $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {
//            dd($this->service->paginate()->items());
            $tasks = TaskResource::collection($this->service->paginate());
            return $this->successResponse($tasks, 'Tasks retrieved successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function show($id)
    {
        try {
            $task = TaskResource::make($this->service->findById($id));
            return $this->successResponse($task, 'Task retrieved successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function store(TaskRequest $request)
    {
        try {
            $data = $request->validated();
            $task = TaskResource::make($this->service->create($data));
            return $this->createdResourceResponse($task, 'Task created successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function update(TaskRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $task = TaskResource::make($this->service->update($id, $data));
            return $this->updatedResourceResponse($task, 'Task updated successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return $this->deletedResourceResponse('Task deleted successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            return $this->service->restore($id);
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function getTasksByFilter(TaskFilterRequest $request)
    {
        return $this->service->getFilteredTasks($request->validated());
    }


}
