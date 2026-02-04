<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class BaseWebController extends Controller
{
    public function successResponse(?string $message = null, ?string $redirectRoute = null, array $data = [], ?string $view = null){
        if ($view) {
            return Inertia::render($view, array_merge($data, [
                'message' => $message,
            ]));
        }
        if ($redirectRoute) {
            return redirect()->route($redirectRoute)
                ->with('success', $message)
                ->with($data);
        }

        return redirect()->back()->with('success', $message ?? 'Success')->with($data);
    }

    public function errorResponse(?string $message = null, ?string $redirectRoute = null, array $data = [], ?string $view = null){
        if ($view) {
            return Inertia::render($view, array_merge($data, [
                'message' => $message,
            ]));
        }
        if ($redirectRoute) {
            return redirect()->route($redirectRoute)
                ->with('error', $message);
        }
        return redirect()->back()->with('error', $message ?? 'Error');
    }
}
