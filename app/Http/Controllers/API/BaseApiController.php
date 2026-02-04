<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class BaseApiController extends Controller
{

    public function successResponse($data, $message, $code = 200)
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message
        ],$code);
    }

    public function createdResourceResponse($data, $message)
    {
        return $this->successResponse($data, $message,Response::HTTP_CREATED);
    }

    public function updatedResourceResponse($data, $message)
    {
        return $this->successResponse($data, $message,Response::HTTP_OK);
    }

    public function deletedResourceResponse($message)
    {
        return $this->noContentResponse($message,Response::HTTP_NO_CONTENT);
    }

    public function noContentResponse($message,$code = 204)
    {
        return response()->json([
            'success' => true,
            'message' => $message
        ],$code);
    }

    public function errorResponse($message, $code = Response::HTTP_BAD_REQUEST)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }

    public function forbiddenResponse($message = 'Forbidden')
    {
        return $this->errorResponse($message, Response::HTTP_FORBIDDEN);
    }

    public function unauthorizedResponse($message = 'Unauthorized')
    {
        return $this->errorResponse($message, Response::HTTP_UNAUTHORIZED);
    }

    public function notFoundResponse($message = 'Resource not found')
    {
        return $this->errorResponse($message, Response::HTTP_NOT_FOUND);
    }

}
