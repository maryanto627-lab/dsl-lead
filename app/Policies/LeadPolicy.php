<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LeadPolicy
{
    /** User nonaktif ditolak di semua aksi sebelum pengecekan lain berjalan. */
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Mengembalikan 404 (bukan 403) saat sales mengakses lead milik sales lain
     * agar keberadaan ID lead tidak bocor (anti-IDOR).
     */
    public function view(User $user, Lead $lead): Response
    {
        return $user->isAdmin() || $lead->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Lead $lead): Response
    {
        return $user->isAdmin() || $lead->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function delete(User $user, Lead $lead): Response
    {
        return $user->isAdmin() || $lead->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function assignUser(User $user): bool
    {
        return $user->isAdmin();
    }
}
