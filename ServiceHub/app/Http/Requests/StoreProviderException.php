<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProviderException extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "exception_date" => "required|date",
            "start_time" => "nullable|required_with:end_time|date_format:H:i",
            "end_time" => "nullable|required_with:start_time|date_format:H:i|after:start_time",
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                $existingException = $this->user()
                    ->provider
                    ->providerExceptions()
                    ->where("exception_date", $this->input("exception_date"))
                    ->get();

                if($this->input("start_time") === null && $this->input("end_time") === null){
                    if($existingException->isNotEmpty()) {
                        $validator->errors()->add(
                            "exception_date",
                            "The provider is already unavailable for the selected date!"
                        );

                        return;
                    }
                }

                foreach ($existingException as $exception) {
                    if($exception->start_time === null && $exception->end_time === null){
                        $validator->errors()->add(
                            "exception_date",
                            "A full-day exception already exists for this date!"
                        );

                        return;
                    }

                    if($this->input("start_time") < $exception->end_time
                        && $this->input("end_time") > $exception->start_time){
                        $validator->errors()->add(
                            "start_time",
                            "The selected time interval overlaps with an existing exception."
                        );
                    }
                }
            }
        ];
    }

    public function authorize(): bool
    {
        if($this->user()->provider){
            return true;
        }

        return false;
    }
}
