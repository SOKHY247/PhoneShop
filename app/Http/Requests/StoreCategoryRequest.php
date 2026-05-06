<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // $categoryId = $this->route('category');
        
        return [
             'name'=>'required|max:120|unique:categories,name,' ,
             'description'=>'string|nullable|max:255',
             'quantity'=>'integer|nullable',
             'price'=>'numeric|nullable',
             
        ];
    }
}
