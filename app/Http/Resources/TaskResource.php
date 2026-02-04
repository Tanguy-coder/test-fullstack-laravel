<?php

namespace App\Http\Resources;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' =>$this->id,
            'title'=>$this->title,
            'description'=>$this->description,
            'category'    => $this->category?->name,
            'user'        => $this->user?->name,
            'status'=>$this->status,
            'priority'=>$this->priority,
            'due_date'      => $this->due_date ? Carbon::parse($this->due_date)->isoFormat('LL') : null,
            'completed_at'  => $this->completed_at ? Carbon::parse($this->completed_at)->isoFormat('LL') : null,
        ];
    }
}
