<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'color' => $this->color,
            'user' => User::find($this->user_id)->name,
            'icon' => $this->icon,
            'cree_le' =>$this->created_at,
            'mis_a_j' =>$this->updated_at,
        ];
    }
}
