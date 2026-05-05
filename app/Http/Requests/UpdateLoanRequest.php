<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->id() === $this->loan->user_id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'returned_at' => 'nullable|date',
            'status' => 'required|in:borrowed,returned,overdue',
            'notes' => 'nullable|string|max:500',
            'return_condition' => 'nullable|required_if:status,returned|in:qty_good,qty_minor_damage,qty_severe_damage,qty_lost',
        ];
    }

    public function messages(): array
    {
        return [
            'return_date.after' => 'Tanggal pengembalian harus setelah tanggal peminjaman.',
        ];
    }
}
