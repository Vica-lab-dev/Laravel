<?php

namespace App\Http\Requests;

use App\Enums\Working_Hours\WorkingDay;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkingHourRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "day" => ["required", new Enum(WorkingDay::class)],
            "start_time" => "required|date_format:H:i",
            "end_time" => "required|date_format:H:i|after:start_time",
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                $existingHours = $this->user()
                    ->provider
                    ->workingHours()
                    ->where("day", $this->input("day"))
                    ->get();

                foreach ($existingHours as $hour) {
                    if ($this->input("start_time") < $hour->end_time && $this->input("end_time") > $hour->start_time) {
                        $validator->errors()->add(
                            "start_time",
                            "The selected time interval overlaps with an existing working hour."
                        );
                    }
                }
            }
        ];
    }
}
