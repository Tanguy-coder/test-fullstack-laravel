<?php

namespace App\Http\Controllers\Web;

use App\Http\Resources\CategoryResource;
use App\Http\Services\CategoryService;

class CategoryWebController extends BaseWebController
{
    public $service;
    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {
            $categories = $this->service->paginate();

            return $this->successResponse(
                'All Categories retrieved successfully.',
                null,
                ['tasks' => $categories],
                'Tasks/Index'
            );

        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error loadind tasks'
            );
        }
    }

}
