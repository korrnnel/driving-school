<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $lesson = $this->route('lesson');
        return $lesson
            && $lesson->instructor_id === Auth::id()
            && $lesson->status !== 'cancelled'
            && $lesson->enrollment->status !== 'completed';
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('status') !== 'completed') {
            $this->merge([
                'tasks_planned_count' => 0,
                'tasks_completed_count' => 0,
                'interventions_count' => 0,
                'critical_mistakes_count' => 0,
                'minor_mistakes_count' => 0,
                'instructor_notes' => null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'tasks_planned_count' => ['required', 'integer', 'min:0'],
            'tasks_completed_count' => ['required', 'integer', 'min:0', 'lte:tasks_planned_count'],
            'interventions_count' => ['required', 'integer', 'min:0'],
            'critical_mistakes_count' => ['required', 'integer', 'min:0'],
            'minor_mistakes_count' => ['required', 'integer', 'min:0'],
            'instructor_notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:completed,no_show'],
        ];
    }

    public function messages(): array
    {
        return [
            'tasks_completed_count.lte' => 'Liczba zrealizowanych zadań nie może być większa niż zaplanowanych.',
        ];
    }
}
