<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
use Illuminate\Queue\SerializesModels;
class TaskCompleted extends Mailable
{
 use Queueable, SerializesModels;
 public function __construct(public string $taskTitle, public string $completedAt, public string $taskUrl) {}
 public function envelope(): Envelope { return new Envelope(subject: 'Task completed: '.$this->taskTitle); }
 public function content(): Content { return new Content(view: 'emails.task-completed', text: 'emails.task-completed-text'); }
 public function attachments(): array { return []; }
}
