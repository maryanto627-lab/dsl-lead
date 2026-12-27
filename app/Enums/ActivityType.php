<?php

namespace App\Enums;

enum ActivityType: string
{
    case Call = 'call';
    case Whatsapp = 'whatsapp';
    case Email = 'email';
    case Meeting = 'meeting';
    case Note = 'note';

    public function label(): string
    {
        return match ($this) {
            self::Call => 'Telepon',
            self::Whatsapp => 'WhatsApp',
            self::Email => 'Email',
            self::Meeting => 'Meeting',
            self::Note => 'Catatan',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Call => '📞',
            self::Whatsapp => '💬',
            self::Email => '✉️',
            self::Meeting => '🤝',
            self::Note => '📝',
        };
    }
}
