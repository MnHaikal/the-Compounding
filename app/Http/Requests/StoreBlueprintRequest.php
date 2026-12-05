<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'purpose_goal' => ['required', 'string', Rule::in(['pensiun', 'bebas_finansial', 'pendidikan', 'rumah'])],
            'has_high_interest_debt' => ['required', 'boolean'],
            'has_starter_emergency' => ['required', 'boolean'],
            'monthly_budget' => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'target_future_value' => ['required', 'numeric', 'min:1000000', 'max:1000000000000'],
            'target_horizon_years' => ['required', 'integer', 'min:1', 'max:50'],
            'step_up_rate_pct' => ['required', 'numeric', 'min:0', 'max:15'],
            'expected_return_pct' => ['required', 'numeric', 'min:1', 'max:30'],
            'behavioral_contract_signed' => ['required', 'boolean'],
            'contract_signer_name' => ['nullable', 'required_if:behavioral_contract_signed,true', 'string', 'min:2', 'max:120'],
            'contract_signature_data' => ['nullable', 'string', 'max:150000', 'regex:/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'blueprint_label' => trim((string) $this->input('blueprint_label', 'Blueprint Finansial Utama')),
            'purpose_goal' => (string) $this->input('purpose_goal', 'pensiun'),
            'has_high_interest_debt' => filter_var($this->input('has_high_interest_debt', false), FILTER_VALIDATE_BOOLEAN),
            'has_starter_emergency' => filter_var($this->input('has_starter_emergency', true), FILTER_VALIDATE_BOOLEAN),
            'step_up_rate_pct' => (float) $this->input('step_up_rate_pct', 0),
            'expected_return_pct' => (float) $this->input('expected_return_pct', 10),
            'behavioral_contract_signed' => filter_var($this->input('behavioral_contract_signed', false), FILTER_VALIDATE_BOOLEAN),
            'contract_signer_name' => $this->filled('contract_signer_name')
                ? trim((string) $this->input('contract_signer_name'))
                : null,
            'contract_signature_data' => $this->filled('contract_signature_data')
                ? trim((string) $this->input('contract_signature_data'))
                : null,
        ]);
    }
}
