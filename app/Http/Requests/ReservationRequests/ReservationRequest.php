<?php

namespace App\Http\Requests\ReservationRequests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        if ($this->routeIs('admin.reservation.update')) {
            return;
        }

        $start = $this->generateDateStr(
            $this->input('start_day'),
            $this->input('start_hour'),
        );

        $end = $this->generateDateStr(
            $this->input('end_day'),
            $this->input('end_hour'),
        );

        $this->merge([
            'start' => $start,
            'end' => $end,
            'is_maintenance' => $this->boolean('is_maintenance'),
            'run_time_hour' => $this->input('run_time_hour') ?? null,
            'run_time_minute' => $this->input('run_time_minute') ?? null,
        ]);

        if ($this->boolean('is_maintenance')) {
            $this->merge([
                'run_time_hour' => 0,
                'run_time_minute' => 0,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:30'],
            'start' => ['required'],
            'end' => [
                'required',
                Rule::date()->after('start'),
                Rule::date()->afterOrEqual(now()->format('Y-m-d H:i')),
            ],
            'is_maintenance' => ['boolean'],
            'run_time_hour' => ['required', 'integer', 'gte:0'],
            'run_time_minute' => ['required', 'integer', 'gte:0', 'lte:59'],
            'comment' => ['max:250'],
        ];

        // 以下はアクションに応じて追加のバリデーションルールを定義
        if ($this->routeIs('admin.reservation.update')) {
            $rules = [
                'start' => ['required'],
                'end' => ['required'],
                'status' => [
                    'required',
                    Rule::in(['approved', 'rejected']),
                ],
            ];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.max' => '30字以内で入力してください',
            'start.required' => '予約開始時刻は必須です',
            'end.after_or_equal' => '現在時刻より過去の予約はできません',
            'end.required' => '予約終了時刻は必須です',
            'end.after' => '開始日時以降の値を入力してください',
            'is_maintenance.boolean' => '入力値が不正です',
            'run_time_hour.required' => '稼働時間は必須です',
            'run_time_hour.integer' => '入力値を確認ください',
            'run_time_hour.gte' => '入力値を確認ください',
            'run_time_minute.required' => '稼働時間は必須です',
            'run_time_minute.integer' => '入力値を確認ください',
            'run_time_minute.gte' => '入力値を確認ください',
            'run_time_minute.lte' => '入力値を確認ください',
            'comment' => '備考欄は250字以内で入力してください',

            'status.required' => '承認状態は必須です',
            'status.in' => '承認ステータスの値が不正です',
        ];
    }

    private function generateDateStr(?string $day, ?int $hour): ?Carbon
    {
        if (is_null($day) || is_null($hour)) {
            return null;
        }

        $hour = sprintf('%02d', $hour);
        $date = Carbon::createFromFormat(
            $this->dateFormat,
            "{$day} {$hour}:00"
        );

        return $date;
    }
}
