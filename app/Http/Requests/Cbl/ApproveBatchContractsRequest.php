<?php

namespace App\Http\Requests\Cbl;

use Illuminate\Foundation\Http\FormRequest;

class ApproveBatchContractsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCblAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'contract_ids' => ['required', 'array', 'min:1'],
            'contract_ids.*' => ['required', 'integer', 'exists:daily_contracts,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'contract_ids.required' => __('يجب اختيار عقود للموافقة.'),
        ];
    }
}
