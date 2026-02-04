<?php

namespace App\Livewire\Tasks;

use App\Http\Services\TaskService;
use App\Http\Services\CategoryService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuickTaskForm extends Component
{
    public $title;
    public $description;
    public $category_id;
    public $priority = 'low';
    public $due_date;

    protected TaskService $taskService;
    protected CategoryService $categoryService;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'nullable|exists:categories,id',
        'priority' => 'required|in:low,medium,high',
        'due_date' => 'nullable|date',
    ];

    public function boot(TaskService $taskService, CategoryService $categoryService)
    {
        $this->taskService = $taskService;
        $this->categoryService = $categoryService;
    }

    public function submit()
    {
        $data = $this->validate();
        $data['user_id'] = Auth::id() ?? 1; // Fallback pour le dev si pas d'auth
        $data['status'] = 'pending';

        $this->taskService->create($data);

        $this->reset(['title', 'description', 'category_id', 'priority', 'due_date']);
        $this->dispatch('taskAdded');
    }

    public function render()
    {
        return view('livewire.quick-task-form', [
            'categories' => $this->categoryService->getAll()
        ]);
    }
}
