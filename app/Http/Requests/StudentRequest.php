<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $studentId=$this->route('student')->id ?? null;
        return [
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:students,email,'.$studentId,
            'roll'=>'required|integer|unique:students,roll,'.$studentId,
            'age'=>'required|integer|min:1|max:130',
            'course'=>'required|string|max:255',
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
}
