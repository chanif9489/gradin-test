<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:couriers,code',
            ],
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'photo' => 'nullable|string|max:255',

            // Operasional
            'level' => 'required|number|max:5|min:1',
            'courier_type' => [
                'required',
                Rule::in(['internal', 'partner']),
            ],
            'vehicle_type' => [
                'nullable',
                Rule::in(['motor', 'car', 'truck']),
            ],
            'vehicle_plate' => 'nullable|string|max:20',
            'operational_area' => 'nullable|string|max:255',
            'joined_at' => 'nullable|date',

            // Status
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
            'availability_status' => [
                'required',
                Rule::in(['available', 'on_delivery', 'off']),
            ],
            'is_online' => 'boolean',

            'notes' => 'nullable|string',
        ];
    }
}
