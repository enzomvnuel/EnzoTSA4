<article class="task-card">
 <div class="task-top"><span class="badge {{ $task->status }}">{{ str_replace('_',' ',ucfirst($task->status)) }}</span><span class="priority {{ $task->priority }}">{{ $task->priority }} priority</span></div>
 <h2><a href="{{ route('tasks.show',$task) }}">{{ $task->title }}</a></h2>
 <p>{{ \Illuminate\Support\Str::limit($task->description ?: 'No additional details.',120) }}</p>
 <div class="task-bottom"><div class="task-date {{ $task->status !== 'done' && $task->due_date->isBefore(today()) ? 'overdue' : '' }}">Due {{ $task->due_date->format('M j, Y') }}</div>
  <div class="task-buttons"><a class="button secondary" href="{{ route('tasks.show',$task) }}">View task</a>@auth<a class="button" href="{{ route('tasks.edit',$task) }}">Edit</a><form method="POST" action="{{ route('tasks.destroy',$task) }}" data-confirm="Archive this task? Its record will be kept and can be restored.">@csrf @method('DELETE')<button class="danger" type="submit">Archive</button></form>@endauth</div>
 </div>
</article>
