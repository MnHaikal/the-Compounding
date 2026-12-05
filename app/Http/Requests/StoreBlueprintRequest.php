<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlueprintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'blueprint_label' => ['required', 'string', 'min:3', 'max:100'],
            'profile_age' => ['required', 'integer', 'min:17', 'max:65'],
            'burden_category' => ['required', 'integer', 'in:0,1,2'],
            'monthly_budget' => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'target_future_value' => ['required', 'numeric', 'min:1000000', 'max:1000000000000'],
            'target_horizon_years' => ['required', 'integer', 'min:1', 'max:50'],
            'behavioral_contract_signed' => ['required', 'boolean'],
            'contract_signer_name' => ['nullable', 'required_if:behavioral_contract_signed,true', 'string', 'min:2', 'max:120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'blueprint_label' => trim((string) $this->input('blueprint_label', 'Blueprint Finansial Utama')),
            'behavioral_contract_signed' => filter_var($this->input('behavioral_contract_signed', false), FILTER_VALIDATE_BOOLEAN),
            'contract_signer_name' => $this->filled('contract_signer_name')
                ? trim((string) $this->input('contract_signer_name'))
                : null,
        ]);
    }
}
