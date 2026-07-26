<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'stock' => 'required|integer|min:0',
        ];
    }
}
