<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\InteractionType;

class StoreInteractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create_interactions');
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'type' => ['required', 'in:' . implode(',', InteractionType::values())],
            'subject' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
            'metadata' => ['nullable', 'array'],
            'interaction_date' => ['nullable', 'date'],
            'send_notification' => ['nullable', 'boolean']
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'مشتری',
            'type' => 'نوع تعامل',
            'subject' => 'موضوع',
            'content' => 'محتوا',
            'interaction_date' => 'تاریخ تعامل'
        ];
    }
}
