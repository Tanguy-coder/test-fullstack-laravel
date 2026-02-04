<?php

namespace App\Livewire\Tasks;

use App\Http\Services\TaskService;
use Livewire\Component;

class TasksList extends Component
{
    public $tasks = [];
    public $pagination = [];
    protected TaskService $service;

    protected $listeners = ['taskAdded' => 'refresh'];


    public function boot(TaskService $service)
    {
        $this->service = $service;
    }

    public function mount()
    {
        $this->refresh();
    }

    public function refresh()
    {
        $paginator = $this->service->paginate();
        $this->tasks = $paginator->items();
        $this->pagination = [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];

        dd($this->tasks);
    }

    public function deleteTask($id)
    {
        $this->service->delete($id);
        $this->refresh();
    }

    public function render()
    {
        return view('livewire.tasks-list', [
            'tasks' => $this->tasks,
            'pagination' => $this->pagination
        ]);
    }
}
