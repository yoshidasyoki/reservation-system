<?php

namespace App\Http\Requests\ReservationRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Exception;

class FetchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    // ToDo: 時刻型の変換処理はヘルパーメソッドを用いて記載すべき？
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'start' => ['required', 'date'],
            'end' => ['required', 'date', Rule::date()->after('start')],
        ];
    }

    private function toDatabasTime(?string $strIso8601): ?string
    {
        if (is_null($strIso8601)) return null;
        return Carbon::parse($strIso8601)
            ->setTimezone('Asia/Tokyo')
            ->format('Y-m-d H:i');
    }
}
