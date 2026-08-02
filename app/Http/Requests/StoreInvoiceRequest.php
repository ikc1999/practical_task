<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'invoice_number' => 'required|string|max:50|unique:invoices,invoice_number',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'invoice_status_id' => 'required|exists:invoice_statuses,id',
            'paid_at' => 'nullable|date',
        ];
    }
}
