<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ReservationRequest extends FormRequest
{
    private string $dateFormat = 'Y-m-d H:i';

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

        $runTimeHour =
            $this->input('run_time_hour') !== null ? (float)$this->input('run_time_hour') : null;
        $runTimeMinute =
            $this->input('run_time_minute') !== null ? (float)$this->input('run_time_minute') : null;

        $this->merge([
            'start_datetime' => $start,
            'end_datetime' => $end,
            'run_time_hour' => $runTimeHour,
            'run_time_minute' => $runTimeMinute,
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
            'start_datetime' => ['required',  Rule::date()->afterOrEqual(now()->format('Y-m-d H:i'))],
            'end_datetime' => ['required',  Rule::date()->after('start_datetime')],
            'run_time_hour' => ['required', 'integer', 'gte:0'],
            'run_time_minute' => ['required', 'integer', 'gte:0', 'lte:59'],
            'comment' => ['max:250'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.max' => '30字以内で入力してください',
            'start_datetime.required' => '予約開始時刻は必須です',
            'start_datetime.after_or_equal' => '現在時刻より過去の予約はできません',
            'end_datetime.required' => '予約終了時刻は必須です',
            'end_datetime.after' => '開始日時以降の値を入力してください',
            'run_time_hour.required' => '稼働時間は必須です',
            'run_time_hour.integer' => '入力値を確認ください',
            'run_time_hour.gte' => '入力値を確認ください',
            'run_time_minute.required' => '稼働時間は必須です',
            'run_time_minute.integer' => '入力値を確認ください',
            'run_time_minute.gte' => '入力値を確認ください',
            'run_time_minute.lte' => '入力値を確認ください',
            'comment' => '備考欄は250字以内で入力してください',
        ];
    }

    private function generateDateStr(?string $day, ?int $hour, ?int $minute)
    {
        if (is_null($day) || is_null($hour) || is_null($minute)) {
            return null;
        }

        $hour = sprintf('%02d', $hour);
        $minute = sprintf('%02d', $minute);
        return Carbon::createFromFormat(
            $this->dateFormat,
            "{$day} {$hour}:{$minute}"
        )->format($this->dateFormat);
    }
}
