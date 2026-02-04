<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Services\CategoryService;

class CategoryApiController extends BaseApiController
{
    public $service;
    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }
    public function index()
    {
        try {
            $categories = CategoryResource::collection($this->service->getAll());
            return $this->successResponse($categories, 'Categories retrieved successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function show($id)
    {
        try {
            $category = CategoryResource::make($this->service->findById($id));
            return $this->successResponse($category, 'Category retrieved successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function store(CategoryRequest $request)
    {
        try {
            $data = $request->validated();
            $category = CategoryResource::make($this->service->create($data));
            return $this->createdResourceResponse($category, 'Category created successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function update(CategoryRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $category = CategoryResource::make($this->service->update($id, $data));
            return $this->updatedResourceResponse($category, 'Category updated successfully.');
        }catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage());
        }

    }

    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return $this->deletedResourceResponse('Category deleted successfully.');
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

}
