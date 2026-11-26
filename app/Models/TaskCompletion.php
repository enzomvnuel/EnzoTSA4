<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TaskCompletion extends Model
{
    public $timestamps = false;
    protected $fillable = ['task_id', 'task_title', 'recipient', 'completed_at'];
    protected function casts(): array { return ['completed_at' => 'datetime']; }
    public function task() { return $this->belongsTo(Task::class); }
}
