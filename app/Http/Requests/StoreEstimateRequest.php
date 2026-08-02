<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEstimateRequest extends FormRequest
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
        return [
            'contact_id' => 'required|exists:contacts,id',
            'estimate_number' => 'required|string|max:50|unique:estimates,estimate_number',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'valid_until' => 'nullable|date',
            'estimate_status_id' => 'required|exists:estimate_statuses,id',
        ];
    }
}
