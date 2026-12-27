<?php

namespace App\Enums;

/**
 * Tahapan pipeline lead.
 *
 * Catatan: class Tailwind di file ini ikut di-scan oleh tailwind.config.js
 * (content: './app/Enums/**\/*.php') agar tidak terbuang saat build.
 */
enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Qualified = 'qualified';
    case ProposalSent = 'proposal_sent';
    case Negotiation = 'negotiation';
    case Won = 'won';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Contacted => 'Dihubungi',
            self::Qualified => 'Qualified',
            self::ProposalSent => 'Proposal Terkirim',
            self::Negotiation => 'Negosiasi',
            self::Won => 'Won',
            self::Lost => 'Lost',
        };
    }

    /** Class badge (background, teks, ring). */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::Contacted => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            self::Qualified => 'bg-violet-50 text-violet-700 ring-violet-600/20',
            self::ProposalSent => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Negotiation => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            self::Won => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Lost => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        };
    }

    /** Warna bar pada grafik pipeline di dashboard. */
    public function barClass(): string
    {
        return match ($this) {
            self::New => 'bg-sky-500',
            self::Contacted => 'bg-indigo-500',
            self::Qualified => 'bg-violet-500',
            self::ProposalSent => 'bg-amber-500',
            self::Negotiation => 'bg-orange-500',
            self::Won => 'bg-emerald-500',
            self::Lost => 'bg-rose-500',
        };
    }

    public function isClosed(): bool
    {
        return in_array($this, [self::Won, self::Lost], true);
    }

    /** @return list<string> Nilai status yang masih berjalan (bukan won/lost). */
    public static function activeValues(): array
    {
        return array_values(array_map(
            fn (self $status) => $status->value,
            array_filter(self::cases(), fn (self $status) => ! $status->isClosed()),
        ));
    }

    /** @return array<string, string> Map value => class badge, dipakai oleh Alpine. */
    public static function badgeMap(): array
    {
        $map = [];
        foreach (self::cases() as $status) {
            $map[$status->value] = $status->badgeClasses();
        }

        return $map;
    }
}
