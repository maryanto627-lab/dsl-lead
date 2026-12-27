<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = $this->upsertUser('Admin CRM', 'admin@crm.test', UserRole::Admin, 'Jakarta', $password);
        $budi = $this->upsertUser('Budi Santoso', 'budi@crm.test', UserRole::Sales, 'Jakarta', $password);
        $siti = $this->upsertUser('Siti Rahma', 'siti@crm.test', UserRole::Sales, 'Surabaya', $password);
        $andi = $this->upsertUser('Andi Wijaya', 'andi@crm.test', UserRole::Sales, 'Bandung', $password);

        foreach ([$budi, $siti, $andi] as $sales) {
            $leads = Lead::factory(6)->create([
                'user_id' => $sales->id,
                'city' => $sales->city_branch,
            ]);

            // Pastikan ada jadwal follow-up hari ini agar dashboard langsung terisi.
            $todayLead = $leads->first();
            $todayLead->update([
                'status' => LeadStatus::ProposalSent,
                'next_follow_up' => now()->setTime(14, 30),
            ]);

            $todayLead->activities()->create([
                'user_id' => $sales->id,
                'activity_type' => ActivityType::Whatsapp,
                'description' => 'Mengirimkan proposal penawaran dan menjadwalkan follow-up.',
            ]);
        }

        // Satu lead tambahan yang dibuat oleh admin.
        Lead::factory()->create([
            'user_id' => $admin->id,
            'city' => 'Jakarta',
            'status' => LeadStatus::Negotiation,
            'next_follow_up' => now()->setTime(16, 0),
        ]);
    }

    private function upsertUser(
        string $name,
        string $email,
        UserRole $role,
        string $branch,
        string $passwordHash,
    ): User {
        $user = User::firstOrNew(['email' => $email]);
        $user->fill([
            'name' => $name,
            'password' => $passwordHash,
            'city_branch' => $branch,
        ]);
        $user->forceFill([
            'role' => $role,
            'is_active' => true,
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }
}
