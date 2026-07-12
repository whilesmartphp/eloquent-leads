<?php

namespace Whilesmart\Leads\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Whilesmart\Leads\Enums\LeadStatus;
use Whilesmart\OwnerAccess\Concerns\AuthorizesOwnerRequest;

class StoreLeadRequest extends FormRequest
{
    use AuthorizesOwnerRequest;

    public function authorize(): bool
    {
        return $this->authorizeOwnerInRequest();
    }

    public function rules(): array
    {
        return [
            'owner_type' => ['required', 'string'],
            'owner_id' => ['required'],
            'subject_type' => ['nullable', 'string', 'required_with:subject_id'],
            'subject_id' => ['nullable', 'required_with:subject_type'],
            'name' => ['nullable', 'string', 'max:200'],
            'handle' => ['nullable', 'string', 'max:200'],
            'channel' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'string', 'max:200'],
            'source_url' => ['nullable', 'string', 'max:1024'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_handle' => ['nullable', 'string', 'max:200'],
            'why' => ['nullable', 'string'],
            'how' => ['nullable', 'string'],
            'score' => ['nullable', 'integer', 'min:0', 'max:255'],
            'status' => ['nullable', Rule::in(LeadStatus::values())],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
