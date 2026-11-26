# TSA4 requirement map

Source: the TSA4 activity document attached in this conversation.

| Requirement | Implementation | Verification |
| --- | --- | --- |
| Laravel MVC and Eloquent | routes/web.php; app/Models; app/Http/Controllers; resources/views | Composer install, route requests, feature suite |
| Create Task and edit/update | TaskController; TaskRequest; tasks/create and tasks/edit views | create, validation and update tests |
| Soft delete with is_archived | tasks migration; TaskController::destroy; active scope; archived view | archive persists row and hides active record |
| Welcome public | /; PageController::home | required_pages_are_public |
| Task List public | /tasks; TaskController::index | required_pages_are_public |
| Profile public | /profile; PageController::profile | profile access test; separate /settings |
| About public | /about; PageController::about | required_pages_are_public |
| Breeze authentication | composer.json laravel/breeze; routes/auth.php; Auth controllers; LoginRequest | registration, login, logout, throttle, reset tests |
| Management requires login | auth route group, TaskRequest::authorize | guest mutation/page tests |
| Mailable and Blade email | app/Mail/TaskCompleted.php; emails/task-completed views | mailable subject/body assertions |
| Email in update on status entering done | TaskController::update; Mail facade; transaction/lock | pending_to_done_generates_one_completion_email |
| Configured recipient and log/test driver | config/tasks.php; config/mail.php; .env.example; installer | log mail test; storage/logs/mail.log |
| Already-done save sends nothing | previous persisted status check | saving_an_already_done_task_does_not_resend_email |
| Migrations and seed records | database/migrations; database/seeders | migrate --seed in workflow |
| README with mail setup | README.md; START-HERE.txt | included in source and hosting package |
| Raw GitHub project and hosted link | source ZIP, workflow and hosting installer | owner must upload/build/deploy and provide real links |

The attached TSA4 brief does not specify all earlier TSA3 fields or provide the
TSA3 source. This implementation uses title, optional description, due date,
priority and status. It preserves the updated EnzoTFA7 customer/user interface.
No claim is made that unseen TSA3-specific fields were recovered.
