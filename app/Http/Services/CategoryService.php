<?php

namespace App\Http\Services;

use App\Http\Gateway\CategoryRepositoryInterface;

class CategoryService
{
    public $service;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->service = $categoryRepository;
    }

    public function getAll()
    {
        return $this->service->getAll();
    }

    public function findById($id)
    {
        return $this->service->findById($id);
    }

    public function create($data)
    {
        return $this->service->create($data);
    }

    public function update($id, $data)
    {
        return $this->service->update($id, $data);
    }

    public function delete($id)
    {
        return $this->service->delete($id);
    }

    public function restore($id)
    {
        return $this->service->restore($id);
    }


}
