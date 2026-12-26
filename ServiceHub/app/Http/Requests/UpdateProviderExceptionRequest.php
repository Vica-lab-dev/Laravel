<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProviderExceptionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "exception_date" => "sometimes|date_format:Y-m-d|after_or_equal:today",
            "start_time" => "sometimes|nullable|date_format:H:i",
            "end_time" => "sometimes|nullable|date_format:H:i",
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                $hasStart = $this->exists("start_time");
                $hasEnd = $this->exists("end_time");

                if ($hasStart !== $hasEnd) {
                    $validator->errors()->add(
                        $hasStart ? "end_time" : "start_time",
                        "Both start_time and end_time must be provided together."
                    );

                    return;
                }

                if (!$hasStart) {
                    return;
                }

                $start = $this->input("start_time");
                $end = $this->input("end_time");

                if ($start === null && $end === null) {
                    return;
                }

                if ($start === null || $end === null) {
                    $validator->errors()->add(
                        "start_time",
                        "Both times must be null or both must have a value."
                    );

                    return;
                }

                if ($end <= $start) {
                    $validator->errors()->add(
                        "end_time",
                        "The end time must be after the start time."
                    );
                }
            }
        ];
    }
}
