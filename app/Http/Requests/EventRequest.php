<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['published' => $this->boolean('published')]);
    }

    public function rules(): array
    {
        $event = $this->route('event');
        // Při úpravě nelze snížit kapacitu pod počet existujících registrací.
        $minCapacity = max(1, $event ? $event->registrations()->count() : 1);

        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:' . $minCapacity],
            'published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Název je povinný.',
            'location.required' => 'Místo konání je povinné.',
            'starts_at.required' => 'Datum a čas začátku jsou povinné.',
            'starts_at.date' => 'Datum a čas nejsou platné.',
            'capacity.required' => 'Kapacita je povinná.',
            'capacity.integer' => 'Kapacita musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být nejméně :min (a ne méně než počet stávajících registrací).',
        ];
    }
}
