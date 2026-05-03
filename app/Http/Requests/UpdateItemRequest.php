<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'item_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'item_code')->ignore($this->item->id),
            ],
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'brand' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|string',
            'condition' => 'required|in:baik,rusak ringan,rusak berat,hilang',
            'quantity' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'item_code.required' => 'Kode barang harus diisi.',
            'item_code.unique' => 'Kode barang sudah ada di sistem.',
            'name.required' => 'Nama barang harus diisi.',
            'category_id.required' => 'Kategori harus dipilih.',
            'quantity.required' => 'Jumlah barang harus diisi.',
        ];
    }
}
