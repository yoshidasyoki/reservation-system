<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class ReservationRequest extends FormRequest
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
        $start = $this->generateDateStr(
            $this->input('start_day'),
            $this->input('start_hour'),
            $this->input('start_minute'),
        );

        $end = $this->generateDateStr(
            $this->input('end_day'),
            $this->input('end_hour'),
            $this->input('end_minute'),
        );

        $this->merge([
            'start' => $start,
            'end' => $end,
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
            'title' => ['required', 'string', 'max:30'],
            'start' => ['required'],
            'end' => ['required'],
            'comment' => ['max:250'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.max' => '30字以内で入力してください',
            'start' => '予約開始時刻は必須です',
            'end' => '予約終了時刻は必須です',
            'comment' => '備考欄は250字以内で入力してください',
        ];
    }

    private function generateDateStr(?string $day, ?string $hour, ?string $minute, string $format = 'Y-m-d H:i')
    {
        if (is_null($day) || is_null($hour) || is_null($minute)) {
            return null;
        }

        return Carbon::createFromFormat(
            $format,
            "{$day} {$hour}:{$minute}"
        )->format($format);
    }
}
