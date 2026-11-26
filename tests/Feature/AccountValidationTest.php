<?php
namespace Tests\Feature;
use App\Models\{Customer, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class AccountValidationTest extends TestCase
{
 use RefreshDatabase;
 public function test_customer_validation_and_unique_email_on_update(): void {
  $user=User::factory()->create(); $this->actingAs($user);
  $this->post('/customers',['full_name'=>'','email'=>'bad','phone'=>'<bad>'])->assertSessionHasErrors(['full_name','email','phone']);
  $c=Customer::create(['full_name'=>'Customer One','email'=>'one@example.com','phone'=>'0917 555 0101']);
  $this->patch('/customers/'.$c->id,['full_name'=>'Customer One Updated','email'=>'one@example.com','phone'=>'0917 555 0101'])->assertRedirect('/customers');
  $this->post('/customers',['full_name'=>'Duplicate','email'=>'one@example.com'])->assertSessionHasErrors('email');
 }
 public function test_user_create_keeps_the_current_session(): void {
  $user=User::factory()->create();
  $this->actingAs($user)->post('/users',['name'=>'New Member','username'=>'new_member','email'=>'new@example.com','password'=>'StrongPass123!','password_confirmation'=>'StrongPass123!'])->assertRedirect('/users');
  $this->assertAuthenticatedAs($user); $this->assertDatabaseHas('users',['email'=>'new@example.com']);
 }
 public function test_non_image_upload_is_rejected(): void {
  Storage::fake('avatars'); $user=User::factory()->create();
  $this->actingAs($user)->patch('/users/'.$user->id,['name'=>$user->name,'username'=>'valid_user','avatar'=>UploadedFile::fake()->create('attack.php',1,'application/x-php')])->assertSessionHasErrors('avatar');
  $this->assertNull($user->fresh()->avatar);
 }
 public function test_valid_png_is_stored_under_a_generated_filename(): void {
  Storage::fake('avatars'); $user=User::factory()->create();
  $png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAFklEQVR4nGNkaGhgYGBgYmBgYGBgAAALqgEE5z0TngAAAABJRU5ErkJggg==');
  $file=UploadedFile::fake()->createWithContent('original.png',$png);
  $this->actingAs($user)->patch('/users/'.$user->id,['name'=>$user->name,'username'=>'valid_user','avatar'=>$file])->assertRedirect('/users');
  $path=$user->fresh()->avatar; $this->assertNotNull($path); $this->assertNotEquals('avatars/original.png',$path); Storage::disk('avatars')->assertExists($path);
 }
 public function test_oversized_upload_is_rejected(): void {
  Storage::fake('avatars'); $user=User::factory()->create();
  $file=UploadedFile::fake()->create('too-large.png',2049,'image/png');
  $this->actingAs($user)->patch('/users/'.$user->id,['name'=>$user->name,'username'=>'valid_user','avatar'=>$file])->assertSessionHasErrors('avatar');
 }
}
