<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
class Task extends Model
{
    protected $fillable = ['title', 'description', 'due_date', 'priority', 'status'];
    protected function casts(): array { return ['due_date' => 'date', 'is_archived' => 'boolean']; }
    public function scopeActive(Builder $query): void { $query->where('is_archived', false); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function completions() { return $this->hasMany(TaskCompletion::class); }
}
