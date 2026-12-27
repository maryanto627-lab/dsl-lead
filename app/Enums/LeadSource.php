<?php

namespace App\Enums;

enum LeadSource: string
{
    case Tiktok = 'tiktok';
    case Youtube = 'youtube';
    case Website = 'website';
    case Referral = 'referral';
    case ColdCall = 'cold_call';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Tiktok => 'TikTok',
            self::Youtube => 'YouTube',
            self::Website => 'Website',
            self::Referral => 'Referral',
            self::ColdCall => 'Cold Call',
            self::Other => 'Lainnya',
        };
    }
}
