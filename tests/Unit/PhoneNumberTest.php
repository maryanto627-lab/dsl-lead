<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_normalizes_indonesian_numbers_to_whatsapp_format(): void
    {
        $this->assertSame('6281234567890', PhoneNumber::toWhatsApp('0812-3456-7890'));
        $this->assertSame('6281234567890', PhoneNumber::toWhatsApp('+62 812 3456 7890'));
        $this->assertSame('6281234567890', PhoneNumber::toWhatsApp('81234567890'));
        $this->assertSame('6281234567890', PhoneNumber::toWhatsApp('0062 812 3456 7890'));
        $this->assertSame('6281234567890', PhoneNumber::toWhatsApp('6281234567890'));
    }

    public function test_returns_null_for_invalid_numbers(): void
    {
        $this->assertNull(PhoneNumber::toWhatsApp(''));
        $this->assertNull(PhoneNumber::toWhatsApp(null));
        $this->assertNull(PhoneNumber::toWhatsApp('12345'));
    }

    public function test_clean_removes_formatting_characters(): void
    {
        $this->assertSame('081234567890', PhoneNumber::clean('0812-3456 7890'));
        $this->assertSame('+6281234567890', PhoneNumber::clean('+62 812 3456 7890'));
    }

    public function test_search_core_strips_leading_country_or_zero_prefix(): void
    {
        $this->assertSame('8123456', PhoneNumber::searchCore('08123456'));
        $this->assertSame('8123456', PhoneNumber::searchCore('+628123456'));
        $this->assertNull(PhoneNumber::searchCore('PT Maju'));
    }
}
