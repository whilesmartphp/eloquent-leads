<?php

namespace Whilesmart\Leads\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Qualified = 'qualified';
    case Contacted = 'contacted';
    case Won = 'won';
    case Lost = 'lost';
    case Dismissed = 'dismissed';

    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}
