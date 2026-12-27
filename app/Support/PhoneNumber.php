<?php

namespace App\Support;

/**
 * Helper nomor telepon Indonesia.
 *
 *  clean()        "0812-3456 7890"   => "081234567890"   (disimpan di DB)
 *  toWhatsApp()   "081234567890"     => "6281234567890"  (untuk https://wa.me/...)
 *                 "+62 812 3456 7890"=> "6281234567890"
 *                 "812 3456 7890"    => "6281234567890"
 *                 "0062 812..."      => "62812..."
 */
final class PhoneNumber
{
    /** Buang spasi, strip, titik, dan kurung. Pertahankan tanda + di depan. */
    public static function clean(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $phone = trim($phone);
        $hasPlus = str_starts_with($phone, '+');
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        return $hasPlus ? '+'.$digits : $digits;
    }

    /** Format internasional tanpa "+", siap dipakai di wa.me. Null jika tidak valid. */
    public static function toWhatsApp(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00')) {          // 0062812... (prefix internasional)
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {     // 0812...  -> 62812...
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {     // 812...   -> 62812...
            $digits = '62'.$digits;
        }
        // Nomor yang sudah diawali 62 / kode negara lain dibiarkan apa adanya.

        $length = strlen($digits);

        return ($length >= 10 && $length <= 15) ? $digits : null;
    }

    /**
     * "Inti" nomor untuk pencarian: tanpa prefix 0 / 62 / +62.
     * Jadi mencari "0812345" juga menemukan data yang tersimpan sebagai "+62812345...".
     */
    public static function searchCore(string $term): ?string
    {
        $term = trim($term);

        if (! preg_match('/^\+?[\d\s\-\.\(\)]{4,}$/', $term)) {
            return null; // bukan pencarian nomor telepon
        }

        $digits = preg_replace('/\D+/', '', $term) ?? '';
        $core = preg_replace('/^(0062|62|0)/', '', $digits) ?? '';

        return strlen($core) >= 3 ? $core : null;
    }
}
