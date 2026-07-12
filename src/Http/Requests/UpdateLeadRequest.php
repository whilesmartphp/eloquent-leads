<?php

namespace Whilesmart\Leads\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Whilesmart\Leads\Enums\LeadStatus;
use Whilesmart\OwnerAccess\Concerns\AuthorizesOwnerRequest;

class UpdateLeadRequest extends FormRequest
{
    use AuthorizesOwnerRequest;

    public function authorize(): bool
    {
        return $this->authorizeOwnerOfBoundModel('lead');
    }

    public function rules(): array
    {
        return [
            'subject_type' => ['nullable', 'string', 'required_with:subject_id'],
            'subject_id' => ['nullable', 'required_with:subject_type'],
            'name' => ['sometimes', 'nullable', 'string', 'max:200'],
            'handle' => ['sometimes', 'nullable', 'string', 'max:200'],
            'channel' => ['sometimes', 'nullable', 'string', 'max:100'],
            'source' => ['sometimes', 'nullable', 'string', 'max:200'],
            'source_url' => ['sometimes', 'nullable', 'string', 'max:1024'],
            'contact_email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'contact_phone' => ['sometimes', 'nullable', 'string', 'max:60'],
            'contact_handle' => ['sometimes', 'nullable', 'string', 'max:200'],
            'why' => ['sometimes', 'nullable', 'string'],
            'how' => ['sometimes', 'nullable', 'string'],
            'score' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:255'],
            'status' => ['sometimes', Rule::in(LeadStatus::values())],
            'metadata' => ['sometimes', 'nullable', 'array'],
        ];
    }
}
