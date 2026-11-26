<?php
namespace Tests\Feature;
use App\Mail\TaskCompleted;
use App\Models\{Task, TaskCompletion, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Log, Mail};
use Illuminate\Support\Str;
use Tests\TestCase;
class TaskManagementTest extends TestCase
{
 use RefreshDatabase;
 private function task(array $overrides = []): Task {
  return Task::create(array_merge(['title' => 'Review the requirements', 'description' => 'Check the rubric.', 'due_date' => '2026-12-10', 'priority' => 'normal', 'status' => 'pending'], $overrides));
 }
 private function payload(Task $task, array $overrides = []): array {
  return array_merge(['title' => $task->title, 'description' => $task->description, 'due_date' => $task->due_date->format('Y-m-d'), 'priority' => $task->priority, 'status' => $task->status],$overrides);
 }
 public function test_required_pages_are_public(): void {
  foreach (['/','/tasks','/profile','/about','/customers','/users'] as $url) $this->get($url)->assertOk();
  $this->get('/')->assertSee('View customer accounts')->assertSee('View users');
 }
 public function test_guests_cannot_access_management_pages_or_mutate_tasks(): void {
  $task = $this->task();
  foreach (['/tasks/create',"/tasks/{$task->id}/edit",'/tasks/archived','/notifications','/settings','/customers/create','/users/create'] as $url) $this->get($url)->assertRedirect('/login');
  $this->post('/tasks',[])->assertRedirect('/login');
  $this->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'done']))->assertRedirect('/login');
  $this->delete('/tasks/'.$task->id)->assertRedirect('/login');
  $this->patch('/tasks/'.$task->id.'/restore')->assertRedirect('/login');
  $this->assertDatabaseHas('tasks',['id'=>$task->id,'status'=>'pending','is_archived'=>false]);
 }
 public function test_logged_in_user_can_create_a_pending_task(): void {
  $this->actingAs(User::factory()->create())->post('/tasks',['title'=>'Finish the report','description'=>'Final review','due_date'=>'2026-12-12','priority'=>'high'])->assertRedirect('/tasks');
  $this->assertDatabaseHas('tasks',['title'=>'Finish the report','status'=>'pending','is_archived'=>false,'created_by'=>auth()->id()]);
 }
 public function test_task_input_is_validated_and_old_input_is_preserved(): void {
  $this->actingAs(User::factory()->create())->from('/tasks/create')->post('/tasks',['title'=>'','description'=>str_repeat('x',3001),'due_date'=>'not-a-date','priority'=>'urgent'])->assertRedirect('/tasks/create')->assertSessionHasErrors(['title','description','due_date','priority'])->assertSessionHasInput('priority','urgent');
  $this->assertDatabaseCount('tasks',0);
 }
 public function test_new_tasks_cannot_bypass_pending_status_or_set_archive_flag(): void {
  $this->actingAs(User::factory()->create())->post('/tasks',['title'=>'Hidden task','due_date'=>'2026-12-12','priority'=>'low','status'=>'done','is_archived'=>true])->assertSessionHasErrors('status');
  $this->assertDatabaseCount('tasks',0);
 }
 public function test_user_can_update_task_details(): void {
  Mail::fake(); $task=$this->task();
  $this->actingAs(User::factory()->create())->patch('/tasks/'.$task->id,$this->payload($task,['title'=>'Updated title','status'=>'in_progress']))->assertRedirect('/tasks');
  $this->assertDatabaseHas('tasks',['id'=>$task->id,'title'=>'Updated title','status'=>'in_progress']); Mail::assertNothingSent();
 }
 public function test_invalid_status_is_rejected(): void {
  $task=$this->task(); $this->actingAs(User::factory()->create())->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'finished']))->assertSessionHasErrors('status');
  $this->assertSame('pending',$task->fresh()->status);
 }
 public function test_pending_to_done_generates_one_completion_email(): void {
  Mail::fake(); $task=$this->task();
  $this->actingAs(User::factory()->create())->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'done']))->assertRedirect('/tasks');
  Mail::assertSent(TaskCompleted::class,fn ($mail) => $mail->hasTo('assessor@example.com') && $mail->taskTitle === $task->title);
  Mail::assertSentCount(1); $this->assertDatabaseCount('task_completions',1);
  $this->assertSame('done',$task->fresh()->status);
 }
 public function test_saving_an_already_done_task_does_not_resend_email(): void {
  Mail::fake(); $task=$this->task(); $this->actingAs(User::factory()->create());
  $this->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'done']))->assertRedirect('/tasks');
  $this->patch('/tasks/'.$task->id,$this->payload($task,['title'=>'Renamed completed task','status'=>'done']))->assertRedirect('/tasks');
  Mail::assertSentCount(1); $this->assertDatabaseCount('task_completions',1);
 }
 public function test_existing_done_task_sends_nothing_on_ordinary_update(): void {
  Mail::fake(); $task=$this->task(['status'=>'done']);
  $this->actingAs(User::factory()->create())->patch('/tasks/'.$task->id,$this->payload($task,['description'=>'More information']))->assertRedirect('/tasks');
  Mail::assertNothingSent(); $this->assertDatabaseCount('task_completions',0);
 }
 public function test_reopening_then_completing_is_a_new_transition(): void {
  Mail::fake(); $task=$this->task(); $this->actingAs(User::factory()->create());
  foreach (['done','pending','done'] as $status) $this->patch('/tasks/'.$task->id,$this->payload($task,['status'=>$status]))->assertRedirect('/tasks');
  Mail::assertSentCount(2); $this->assertDatabaseCount('task_completions',2);
 }
 public function test_mail_failure_rolls_back_status_and_history(): void {
  $task=$this->task();
  Mail::shouldReceive('to')->once()->with('assessor@example.com')->andReturnSelf();
  Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('Test mail failure'));
  $this->actingAs(User::factory()->create())->from('/tasks/'.$task->id.'/edit')->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'done']))->assertSessionHasErrors('notification');
  $this->assertSame('pending',$task->fresh()->status); $this->assertDatabaseCount('task_completions',0);
 }
 public function test_archive_keeps_the_database_record_and_hides_it_from_public_pages(): void {
  $task=$this->task(['title'=>'Archive me']); $this->actingAs(User::factory()->create())->delete('/tasks/'.$task->id)->assertRedirect('/tasks');
  $this->assertDatabaseHas('tasks',['id'=>$task->id,'is_archived'=>true]);
  $this->get('/tasks')->assertDontSee('Archive me'); $this->get('/tasks/'.$task->id)->assertNotFound();
  $this->get('/tasks/archived')->assertSee('Archive me');
 }
 public function test_archived_tasks_cannot_be_edited_until_restored(): void {
  $task=$this->task(); $task->is_archived=true; $task->save(); $this->actingAs(User::factory()->create());
  $this->get('/tasks/'.$task->id.'/edit')->assertNotFound();
  $this->patch('/tasks/'.$task->id,$this->payload($task))->assertNotFound();
  $this->patch('/tasks/'.$task->id.'/restore')->assertRedirect('/tasks');
  $this->assertFalse($task->fresh()->is_archived);
 }
 public function test_search_and_filters_return_matching_tasks(): void {
  $this->task(['title'=>'Alpha report','priority'=>'high']); $this->task(['title'=>'Beta report','status'=>'done']);
  $this->get('/tasks?q=Alpha&priority=high&status=pending')->assertOk()->assertSee('Alpha report')->assertDontSee('Beta report');
 }
 public function test_task_content_is_html_escaped(): void {
  $this->task(['title'=>'<script>alert(1)</script>']);
  $this->get('/tasks')->assertOk()->assertSee('&lt;script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);
 }
 public function test_mailable_contains_the_task_and_its_link(): void {
  $mail=new TaskCompleted('Complete the project','2026-11-27T10:00:00+08:00','https://example.com/tasks/1');
  $mail->assertHasSubject('Task completed: Complete the project');
  $mail->assertSeeInHtml('Complete the project'); $mail->assertSeeInHtml('https://example.com/tasks/1');
 }
 public function test_log_mailer_writes_actual_email_content(): void {
  $file=storage_path('logs/test-mail-'.Str::uuid().'.log');
  config(['mail.default'=>'log','mail.mailers.log.channel'=>'mail','logging.channels.mail.path'=>$file]);
  Log::forgetChannel('mail'); Mail::purge('log');
  try {
   $task=$this->task(['title'=>'Unique completion proof']); $this->actingAs(User::factory()->create());
   $this->patch('/tasks/'.$task->id,$this->payload($task,['status'=>'done']))->assertRedirect('/tasks');
   $this->assertFileExists($file); $this->assertStringContainsString('Unique completion proof',file_get_contents($file));
   $this->assertStringContainsString('assessor@example.com',file_get_contents($file));
  } finally { Log::forgetChannel('mail'); if(is_file($file)) unlink($file); }
 }
}
