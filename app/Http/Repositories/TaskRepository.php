<?php

namespace App\Http\Repositories;

use App\Exceptions\HasAssignedTasksException;
use App\Http\Gateway\TaskRepositoryInterface;
use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TaskRepository implements TaskRepositoryInterface
{

    protected Task $model;
    private const DEFAULT_PER_PAGE = 10;

    public function __construct()
    {
        $this->model = new Task();
    }

    public function paginate(int $perPage = null): LengthAwarePaginator
    {
        return $this->model
            ->latest()
            ->paginate($perPage ?? self::DEFAULT_PER_PAGE)
            ->withQueryString();
    }
    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function findById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create($data)
    {
        return $this->model->create($data);
    }

    public function update($id, $data):bool
    {
        $task = $this->model->findOrFail($id);
        return $task->update($data);
    }

    public function delete($id):bool
    {
        $data = $this->model->findOrfail($id);
        if($data->user_id !== null){
            throw new HasAssignedTasksException();
        }
        return $data?$data->delete():false;
    }

    public function restore($id):bool
    {
        $data = $this->model->onlyTrashed()->findOrFail($id);
        return $data->restore();
    }

    public function getFilteredTasks(array $filters): LengthAwarePaginator
    {
        return $this->model->query()
            ->when(
                array_key_exists('completed', $filters),
                fn ($q) => $filters['completed']
                    ? $q->completed()
                    : $q->notCompleted()
            )
            ->when(
                $filters['priority'] ?? null,
                fn ($q, $priority) => $q->priority($priority)
            )
            ->when(
                $filters['status'] ?? null,
                fn ($q, $status) => $q->status($status)
            )
            ->when(
                $filters['search'] ?? null,
                fn ($q, $search) => $q->search($search)
            )
            ->when(
                $filters['due_date'] ?? null,
                fn ($q, $date) => $q->dueDate($date)
            )
            ->paginate($filters['per_page'] ?? 10);
    }
}
