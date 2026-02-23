<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'settings' => ['required', 'array', 'min:1'],

            'settings.*.id' => [
                'required',
                'exists:settings,id',
            ],

            'settings.*.name' => [
                'required',
                'string',
            ],

            'settings.*.value' => [
                'required',
                'string',
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            foreach ($this->settings as $index => $item) {

                $exists = \App\Models\Setting::where('name', $item['name'])
                    ->where('id', '!=', $item['id'])
                    ->exists();

                if ($exists) {
                    $validator->errors()->add(
                        "settings.$index.name",
                        "The name has already been taken."
                    );
                }
            }
        });
    
    }
}
