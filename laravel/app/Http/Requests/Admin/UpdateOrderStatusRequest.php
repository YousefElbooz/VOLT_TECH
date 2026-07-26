<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'status' => 'required|string',
            'refunded_amount' => 'nullable|numeric|min:0',
        ];
    }
}
