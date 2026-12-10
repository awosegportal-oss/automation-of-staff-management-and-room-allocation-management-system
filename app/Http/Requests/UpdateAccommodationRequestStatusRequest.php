<?php

namespace App\Http\Requests;

use App\Enums\AccommodationRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccommodationRequestStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_column(AccommodationRequestStatus::cases(), 'value'))],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
            'rejection_reason' => ['required_if:status,rejected', 'string', 'max:500'],
        ];
    }
}
