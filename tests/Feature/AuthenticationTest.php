<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Hash, RateLimiter, Notification};
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;
class AuthenticationTest extends TestCase
{
 use RefreshDatabase;
 public function test_registration_creates_a_hashed_account_and_authenticates(): void {
  $this->post('/register',['name'=>'Test Student','username'=>'test_student','email'=>'student@example.com','password'=>'StrongPass123!','password_confirmation'=>'StrongPass123!'])->assertRedirect('/tasks');
  $this->assertAuthenticated(); $user=User::where('email','student@example.com')->firstOrFail();
  $this->assertTrue(Hash::check('StrongPass123!',$user->password)); $this->assertNotEquals('StrongPass123!',$user->password);
 }
 public function test_duplicate_email_and_username_are_rejected(): void {
  $user=User::factory()->create();
  $this->post('/register',['name'=>'Duplicate','username'=>$user->username,'email'=>$user->email,'password'=>'StrongPass123!','password_confirmation'=>'StrongPass123!'])->assertSessionHasErrors(['email','username']);
 }
 public function test_login_and_logout_work(): void {
  $user=User::factory()->create();
  $this->post('/login',['email'=>$user->email,'password'=>'password'])->assertRedirect('/tasks'); $this->assertAuthenticatedAs($user);
  $this->post('/logout')->assertRedirect('/'); $this->assertGuest();
 }
 public function test_wrong_password_is_rejected(): void {
  $user=User::factory()->create();
  $this->post('/login',['email'=>$user->email,'password'=>'incorrect'])->assertSessionHasErrors('email'); $this->assertGuest();
 }
 public function test_login_is_rate_limited_after_five_failed_attempts(): void {
  for($i=0;$i<5;$i++) $this->post('/login',['email'=>'missing@example.com','password'=>'incorrect']);
  $this->post('/login',['email'=>'missing@example.com','password'=>'incorrect'])->assertSessionHasErrors('email');
  $this->assertTrue(RateLimiter::tooManyAttempts('missing@example.com|127.0.0.1',5));
 }
 public function test_reset_link_is_generated_through_breeze_flow(): void {
  Notification::fake(); $user=User::factory()->create();
  $this->post('/forgot-password',['email'=>$user->email])->assertSessionHas('status');
  Notification::assertSentTo($user,ResetPassword::class);
 }
 public function test_public_profile_is_distinct_from_private_settings(): void {
  $this->get('/profile')->assertOk(); $this->get('/settings')->assertRedirect('/login');
  $this->actingAs(User::factory()->create())->get('/settings')->assertOk();
 }
 public function test_user_cannot_edit_another_users_login_details(): void {
  $owner=User::factory()->create(); $other=User::factory()->create();
  $this->actingAs($other)->get('/users/'.$owner->id.'/edit')->assertForbidden();
  $this->patch('/users/'.$owner->id,['name'=>'Changed','username'=>'changed'])->assertForbidden();
 }
}
