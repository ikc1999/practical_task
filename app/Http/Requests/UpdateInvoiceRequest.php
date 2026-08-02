<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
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
        $invoiceId = $this->route('invoice')->id;

        return [
            'contact_id' => 'sometimes|exists:contacts,id',
            'invoice_number' => 'sometimes|string|max:50|unique:invoices,invoice_number,' . $invoiceId,
            'amount' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|string|size:3',
            'issue_date' => 'sometimes|date',
            'due_date' => 'nullable|date',
            'invoice_status_id' => 'sometimes|exists:invoice_statuses,id',
            'paid_at' => 'nullable|date',
        ];
    }
}
