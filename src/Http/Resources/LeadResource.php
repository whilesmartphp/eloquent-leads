<?php

namespace Whilesmart\Leads\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'owner_type' => $this->owner_type,
            'owner_id' => $this->owner_id,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'name' => $this->name,
            'handle' => $this->handle,
            'channel' => $this->channel,
            'source' => $this->source,
            'source_url' => $this->source_url,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'contact_handle' => $this->contact_handle,
            'why' => $this->why,
            'how' => $this->how,
            'score' => (int) $this->score,
            'status' => $this->status?->value,
            'dedupe_hash' => $this->dedupe_hash,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}
