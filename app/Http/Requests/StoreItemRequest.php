<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest 
{
    public function authorize() 
    {
        return true;
    }

    protected function prepareForValidation() 
    {
        $input = $this->all();
        array_walk($input, function (&$val) {
            if (is_string($val)) {
                $val = trim(strip_tags($val));
            }
        });
        $this->merge($input);
    }

    public function rules() 
    {
        return [
            'name' => 'required|string',
            'qty' => 'required|integer', // Ubah menjadi 'qty' agar sinkron dengan database
            'price' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function messages() 
    {
        return [
            "name.required" => "Nama item wajib diisi.",
        ];
    }
}