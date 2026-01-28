<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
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
        $courierId = $this->route('courier');

        return [
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('couriers', 'code')->ignore($courierId),
            ],
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'photo' => 'nullable|string|max:255',

            // Operasional
            'level' => 'required|number|max:5|min:1',
            'courier_type' => [
                'sometimes',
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
                'sometimes',
                Rule::in(['active', 'inactive']),
            ],
            'availability_status' => [
                'sometimes',
                Rule::in(['available', 'on_delivery', 'off']),
            ],
            'is_online' => 'boolean',

            'notes' => 'nullable|string',
        ];
    }
}
