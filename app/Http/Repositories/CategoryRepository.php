<?php

namespace App\Http\Repositories;

use App\Exceptions\CategoryHasTasksException;
use App\Http\Gateway\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    protected Category $model;

    public function __construct()
    {
        $this->model = new Category();
    }
    public function getAll()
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

    public function update($id, $data)
    {
        $data =$this->model->findOrFail($id);

        return $data?$data->update($data):false;
    }

    public function delete($id)
    {
        $data = $this->model->findOrfail($id);
        if($data->tasks->count()>0){
            throw new CategoryHasTasksException();
        }
        return $data?$data->delete():false;
    }

    public function restore($id)
    {
        $data = $this->model->onlyTrashed()->findOrFail($id);
        return $data->restore();
    }
}
