<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Cek jika input 'id' berisi string "undefined" atau "null"
        if ($this->input('id') === 'undefined' || $this->input('id') === 'null') {
            $this->merge([
                'id' => null,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $news = [
            'title' => 'required',
            'slug'  => [
                'nullable',
                \Illuminate\Validation\Rule::unique('news', 'slug')->ignore($this->id)
            ],
            'body' => 'required',
            // Validasi categories harus berupa array dan isinya harus ada di tabel categories
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'img' => 'image|mimes:jpeg,png,jpg|max:2048',
            'topics'      => 'nullable|string'
        ];
        return $news;
    }
}
