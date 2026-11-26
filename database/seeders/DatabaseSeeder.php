<?php
namespace Database\Seeders;
use App\Models\Customer;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
 public function run(): void {
  foreach ([['enzo.reyes','Enzo Reyes'],['mia.santos','Mia Santos'],['noah.cruz','Noah Cruz']] as [$username,$name]) {
   User::firstOrCreate(['username' => $username], ['name' => $name, 'email' => $username.'@example.com', 'password' => Str::random(64)]);
  }
  foreach ([['Philline Perez','philline.perez@example.com','0917 555 0101'],['Alexa Gallardo','alexa.gallardo@example.com','0917 555 0102'],['Eunice Castenares','eunice.castenares@example.com','0917 555 0103']] as [$name,$email,$phone]) {
   Customer::firstOrCreate(['email' => $email], ['full_name' => $name, 'phone' => $phone]);
  }
  foreach ([['Plan today\'s priorities','Choose the most important tasks for the day.','high'],['Review project requirements','Check the activity requirements before submitting.','normal'],['Organize project files','Keep the source code and documentation together.','low']] as [$title,$description,$priority]) {
   Task::firstOrCreate(['title' => $title], ['description' => $description, 'due_date' => today()->toDateString(), 'priority' => $priority, 'status' => 'pending']);
  }
 }
}
