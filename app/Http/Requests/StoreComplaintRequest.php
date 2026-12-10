<?php

namespace App\Http\Requests;

use App\Enums\ComplaintPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'location' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'priority' => ['required', Rule::in(array_column(ComplaintPriority::cases(), 'value'))],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }
}
