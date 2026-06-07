<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest 
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $input = $this->all();
        array_walk($input, function (&$val) {
            if (is_string($val)) {
                $val = trim(strip_tags($val));
            }
        });
        $this->merge($input);
    }

    public function rules(): array
    {
        // Mengambil ID kategori dari parameter route agar rule 'unique' mengabaikan ID kategori ini sendiri saat update
        $categoryId = $this->route('category');

        return [
            "name" => "required|string|max:255|unique:categories,name," . $categoryId,
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Nama kategori wajib diisi untuk diperbarui.",
            "name.unique"   => "Nama kategori sudah digunakan oleh kategori lain.",
        ];
    }
}