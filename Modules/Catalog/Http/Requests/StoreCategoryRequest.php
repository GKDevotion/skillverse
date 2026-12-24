<?php
namespace Modules\Catalog\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreCategoryRequest extends FormRequest {
 public function authorize(): bool { return $this->user()?->can('manage categories')??false; }
 public function rules(): array { return [
  'name'=>['required','string','max:120'],'slug'=>['nullable','string','max:191'],
  'short_description'=>['nullable','string','max:255'],'description'=>['nullable','string','max:10000'],
  'icon'=>['nullable','string','max:80'],'sort_order'=>['nullable','integer','min:0','max:100000'],'is_active'=>['nullable','boolean']
 ]; }
}
