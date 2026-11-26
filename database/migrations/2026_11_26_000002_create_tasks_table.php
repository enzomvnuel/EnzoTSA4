<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('tasks', function (Blueprint $t) {
   $t->id(); $t->string('title', 120); $t->text('description')->nullable(); $t->date('due_date');
   $t->string('priority', 10)->default('normal'); $t->string('status', 20)->default('pending');
   $t->boolean('is_archived')->default(false)->index();
   $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps();
   $t->index(['status', 'due_date']);
  });
  Schema::create('task_completions', function (Blueprint $t) {
   $t->id(); $t->foreignId('task_id')->constrained()->cascadeOnDelete();
   $t->string('task_title', 120); $t->string('recipient'); $t->timestamp('completed_at');
  });
 }
 public function down(): void { Schema::dropIfExists('task_completions'); Schema::dropIfExists('tasks'); }
};
