<?php

namespace App\Http\Requests;

use App\Enums\EmotionalState;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDisciplineLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'log_date' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:2000-01-01'],
            'nominal_invested' => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'target_asset_class' => ['required', 'string', Rule::in(['RDPU', 'SBN', 'GOLD', 'INDEX_STOCK'])],
            'disciplined_status' => ['required', 'boolean'],
            'emotional_state' => ['required', 'string', Rule::in(EmotionalState::values())],
            'reflection_note' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'disciplined_status' => filter_var($this->input('disciplined_status', true), FILTER_VALIDATE_BOOLEAN),
            'reflection_note' => $this->filled('reflection_note')
                ? trim((string) $this->input('reflection_note'))
                : null,
        ]);
    }
}
