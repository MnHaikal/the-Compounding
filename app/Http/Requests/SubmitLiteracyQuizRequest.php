<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitLiteracyQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stage' => ['required', 'string', Rule::in(['PRE_TEST', 'POST_TEST'])],
            'answers' => ['required', 'array', 'size:5'],
            'answers.q1' => ['required', 'string', Rule::in(['a', 'b', 'c', 'd'])],
            'answers.q2' => ['required', 'string', Rule::in(['a', 'b', 'c', 'd'])],
            'answers.q3' => ['required', 'string', Rule::in(['a', 'b', 'c', 'd'])],
            'answers.q4' => ['required', 'string', Rule::in(['a', 'b', 'c', 'd'])],
            'answers.q5' => ['required', 'string', Rule::in(['a', 'b', 'c', 'd'])],
        ];
    }
}
