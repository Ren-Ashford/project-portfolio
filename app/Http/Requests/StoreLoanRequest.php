<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'return_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Barang harus dipilih.',
            'item_id.exists' => 'Barang tidak ditemukan.',
            'quantity.required' => 'Jumlah peminjaman harus diisi.',
            'quantity.min' => 'Jumlah peminjaman minimal 1.',
            'return_date.required' => 'Tanggal pengembalian harus diisi.',
        ];
    }
}
