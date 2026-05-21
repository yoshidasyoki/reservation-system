<?php

namespace App\Http\Requests\ReservationRequests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FetchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $start = $this->query('start') ?? null;
        $end = $this->query('end') ?? null;

        $this->merge([
            'start' => $this->toDatabasTime($start),
            'end' => $this->toDatabasTime($end),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'start' => ['required', 'date'],
            'end' => ['required', 'date', Rule::date()->after('start')],
        ];
    }

    private function toDatabasTime(string $strIso8601): Carbon
    {
        return Carbon::parse($strIso8601)
            ->setTimezone('Asia/Tokyo');
    }
}
