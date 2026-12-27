<?php

namespace App\Observers;

use App\Enums\ActivityType;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;

class LeadObserver
{
    public function created(Lead $lead): void
    {
        $lead->activities()->create([
            'user_id' => auth()->id() ?? $lead->user_id,
            'activity_type' => ActivityType::Note,
            'description' => "Lead dibuat dengan status {$lead->status->label()}.",
        ]);
    }

    public function updated(Lead $lead): void
    {
        $actorId = auth()->id() ?? $lead->user_id;

        if ($lead->wasChanged('status')) {
            $oldRaw = $lead->getOriginal('status');
            $oldStatus = $oldRaw instanceof LeadStatus ? $oldRaw : LeadStatus::tryFrom((string) $oldRaw);
            $oldLabel = $oldStatus?->label() ?? (string) $oldRaw;
            $newLabel = $lead->status->label();

            $lead->activities()->create([
                'user_id' => $actorId,
                'activity_type' => ActivityType::Note,
                'description' => "Status berubah dari {$oldLabel} ke {$newLabel}.",
            ]);
        }

        if ($lead->wasChanged('user_id')) {
            $newPic = User::find($lead->user_id)?->name ?? "#{$lead->user_id}";

            $lead->activities()->create([
                'user_id' => $actorId,
                'activity_type' => ActivityType::Note,
                'description' => "PIC sales dipindahkan ke {$newPic}.",
            ]);
        }
    }
}
