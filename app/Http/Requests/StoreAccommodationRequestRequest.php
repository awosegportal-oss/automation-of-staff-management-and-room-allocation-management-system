<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccommodationRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'accommodation_category_id' => ['required', 'exists:accommodation_categories,id'],
            'preferred_location' => ['required', 'string', 'max:255'],
            'number_of_days' => ['required', 'integer', 'min:1'],
            'purpose_of_visit' => ['required', 'string', 'max:500'],
            'check_in_date' => ['required', 'date', 'after:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_id' => ['nullable', 'exists:rooms,id'],
        ];
    }
}
