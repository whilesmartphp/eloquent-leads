<?php

namespace Whilesmart\Leads\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Whilesmart\Leads\Models\Lead;

trait HasLeads
{
    public function leads(): MorphMany
    {
        return $this->morphMany(Lead::class, 'owner');
    }
}
