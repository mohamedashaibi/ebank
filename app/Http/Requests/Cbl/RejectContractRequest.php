<?php

namespace App\Http\Requests\Cbl;

use Illuminate\Foundation\Http\FormRequest;

class RejectContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCblAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'contract_id' => ['required', 'exists:daily_contracts,id'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'contract_id.required' => __('معرف العقد مطلوب.'),
            'contract_id.exists' => __('العقد غير موجود.'),
            'reason.required' => __('سبب الرفض مطلوب.'),
        ];
    }
}
