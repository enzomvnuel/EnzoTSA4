<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class TaskRequest extends FormRequest
{
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array {
  return [
   'title' => ['required','string','max:120', 'not_regex:/[\r\n]/'],
   'description' => ['nullable','string','max:3000'],
   'due_date' => ['required','date_format:Y-m-d'],
   'priority' => ['required',Rule::in(['low','normal','high'])],
   'status' => $this->isMethod('post') ? ['prohibited'] : ['required',Rule::in(['pending','in_progress','done'])],
  ];
 }
}
