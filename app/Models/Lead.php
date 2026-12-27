<?php

namespace App\Models;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Observers\LeadObserver;
use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([LeadObserver::class])]
class Lead extends Model
{
    use HasFactory;

    /**
     * `user_id` tidak masuk $fillable agar sales tidak bisa memindahkan kepemilikan
     * lead lewat form request; di-assign eksplisit di controller.
     */
    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
        'email',
        'city',
        'source',
        'status',
        'estimated_value',
        'next_follow_up',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'source' => LeadSource::class,
            'status' => LeadStatus::class,
            'estimated_value' => 'decimal:2',
            'next_follow_up' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest();
    }

    /** Nomor HP terformat 628... untuk link WhatsApp. */
    protected function whatsappNumber(): Attribute
    {
        return Attribute::get(fn (): ?string => PhoneNumber::toWhatsApp($this->phone));
    }

    /** URL siap klik https://wa.me/628... dengan pesan pembuka singkat. */
    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $number = $this->whatsapp_number;
            if (! $number) {
                return null;
            }

            $text = rawurlencode("Halo {$this->contact_person} dari {$this->company_name}, ");

            return "https://wa.me/{$number}?text={$text}";
        });
    }

    protected function isOverdue(): Attribute
    {
        return Attribute::get(function (): bool {
            if (! $this->next_follow_up || $this->status->isClosed()) {
                return false;
            }

            return $this->next_follow_up->isPast();
        });
    }

    /** Batasi query sesuai hak akses user (anti-IDOR di level query). */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    public function scopeActivePipeline(Builder $query): Builder
    {
        return $query->whereIn('status', LeadStatus::activeValues());
    }

    public function scopeFollowUpToday(Builder $query): Builder
    {
        return $query
            ->activePipeline()
            ->whereDate('next_follow_up', today());
    }

    public function scopeOverdueFollowUp(Builder $query): Builder
    {
        return $query
            ->activePipeline()
            ->whereNotNull('next_follow_up')
            ->where('next_follow_up', '<', now()->startOfDay());
    }

    /** Filter dinamis untuk index, dashboard, dan export CSV. */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['search'] ?? null, function (Builder $q, string $search) {
            $escaped = addcslashes(trim($search), '%_');
            $phoneCore = PhoneNumber::searchCore($search);

            $q->where(function (Builder $sub) use ($escaped, $phoneCore) {
                $sub->where('company_name', 'like', "%{$escaped}%")
                    ->orWhere('contact_person', 'like', "%{$escaped}%")
                    ->orWhere('phone', 'like', "%{$escaped}%");

                if ($phoneCore !== null) {
                    $sub->orWhere('phone', 'like', "%{$phoneCore}%");
                }
            });
        });

        $query->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
        $query->when($filters['source'] ?? null, fn (Builder $q, string $source) => $q->where('source', $source));
        $query->when($filters['city'] ?? null, fn (Builder $q, string $city) => $q->where('city', $city));
        $query->when($filters['user_id'] ?? null, fn (Builder $q, int|string $userId) => $q->where('user_id', $userId));

        return $query;
    }
}
