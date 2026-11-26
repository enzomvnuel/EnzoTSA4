<?php
namespace App\Http\Controllers;
use App\Http\Requests\TaskRequest;
use App\Mail\TaskCompleted;
use App\Models\{Task, TaskCompletion};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Mail};
class TaskController extends Controller
{
 public function index(Request $request) {
  $filters = $request->validate(['q' => ['nullable','string','max:120'], 'status' => ['nullable','in:pending,in_progress,done'], 'priority' => ['nullable','in:low,normal,high']]);
  $tasks = Task::active()->with('creator')
   ->when($filters['q'] ?? null, fn ($q,$term) => $q->where('title','like','%'.$term.'%'))
   ->when($filters['status'] ?? null, fn ($q,$status) => $q->where('status',$status))
   ->when($filters['priority'] ?? null, fn ($q,$priority) => $q->where('priority',$priority))
   ->orderByRaw("CASE WHEN status = 'done' THEN 1 ELSE 0 END")
   ->orderBy('due_date')->orderByDesc('id')->paginate(9)->withQueryString();
  $counts = ['all' => Task::active()->count(), 'pending' => Task::active()->where('status','pending')->count(), 'in_progress' => Task::active()->where('status','in_progress')->count(), 'done' => Task::active()->where('status','done')->count()];
  return view('tasks.index', compact('tasks','counts'));
 }
 public function create() { return view('tasks.create'); }
 public function store(TaskRequest $request) {
  $task = new Task($request->validated()); $task->status = 'pending'; $task->created_by = $request->user()->id; $task->save();
  return redirect()->route('tasks.index')->with('success', 'Task created. You can update its status at any time.');
 }
 public function show(Task $task) { abort_if($task->is_archived, 404); return view('tasks.show', compact('task')); }
 public function edit(Task $task) { abort_if($task->is_archived, 404); return view('tasks.edit', compact('task')); }
 public function update(TaskRequest $request, Task $task) {
  abort_if($task->is_archived, 404);
  try {
   $completed = DB::transaction(function () use ($request,$task) {
    // Read the current database state while holding a row lock (MySQL).
    $record = Task::active()->whereKey($task->id)->lockForUpdate()->firstOrFail();
    $wasDone = $record->status === 'done';
    $record->fill($request->validated())->save();
    $completed = !$wasDone && $record->status === 'done';
    if ($completed) {
     $recipient = config('tasks.notification_recipient');
     if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) throw new \RuntimeException('Configure a valid task notification recipient.');
     $at = now();
     // Synchronous log/test mail: failure rolls back the status change.
     Mail::to($recipient)->send(new TaskCompleted($record->title, $at->toIso8601String(), route('tasks.show',$record)));
     TaskCompletion::create(['task_id' => $record->id, 'task_title' => $record->title, 'recipient' => $recipient, 'completed_at' => $at]);
    }
    return $completed;
   });
  } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
   abort(404);
  } catch (\Throwable $e) {
   report($e);
   return back()->withInput()->withErrors(['notification' => 'The update could not be completed. Check the mail configuration and storage permissions, then try again.']);
  }
  return redirect()->route('tasks.index')->with('success', $completed ? 'Task completed. Its notification email was generated.' : 'Task updated.');
 }
 public function destroy(Task $task) {
  $count = Task::active()->whereKey($task->id)->update(['is_archived' => true, 'updated_at' => now()]);
  abort_unless($count, 404);
  return redirect()->route('tasks.index')->with('success', 'Task archived. Its record has been kept.');
 }
 public function archived() { return view('tasks.archived', ['tasks' => Task::where('is_archived',true)->latest('updated_at')->paginate(9)]); }
 public function restore(Task $task) {
  abort_unless($task->is_archived, 404); $task->is_archived = false; $task->save();
  return redirect()->route('tasks.index')->with('success', 'Task restored.');
 }
 public function notifications() { return view('notifications.index', ['notices' => TaskCompletion::latest('id')->paginate(12)]); }
}
