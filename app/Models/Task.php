<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['title','description','user_id','category_id','status','priority','due_date','completed_at'];

    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCompleted($query): Builder
    {
        return $query->whereNotNull('completed_at')
            ;
    }

    public function scopeNotCompleted($query): Builder
    {
        return $query->whereNull('completed_at');
    }
    public function scopePriority($query, $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    public function scopeStatus($query, $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search): Builder
    {
        return $query->where('title', 'like', "%{$search}%");
    }

    public function scopeDueDate($query, $date): Builder
    {
        return $query->whereDate('due_date', $date);
    }
}
