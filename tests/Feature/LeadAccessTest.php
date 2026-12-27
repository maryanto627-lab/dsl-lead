<?php

namespace Tests\Feature;

use App\Enums\ActivityType;
use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(UserRole $role = UserRole::Sales, bool $active = true): User
    {
        $user = User::factory()->create(['city_branch' => 'Jakarta']);
        $user->forceFill([
            'role' => $role,
            'is_active' => $active,
        ])->save();

        return $user;
    }

    public function test_sales_can_only_view_own_leads_and_gets_404_for_others(): void
    {
        $salesA = $this->makeUser(UserRole::Sales);
        $salesB = $this->makeUser(UserRole::Sales);

        $leadA = Lead::factory()->create(['user_id' => $salesA->id]);
        $leadB = Lead::factory()->create(['user_id' => $salesB->id]);

        $this->actingAs($salesA)
            ->get(route('leads.show', $leadA))
            ->assertOk();

        // Anti-IDOR: harus 404, bukan 403 atau 200.
        $this->actingAs($salesA)
            ->get(route('leads.show', $leadB))
            ->assertNotFound();

        $this->actingAs($salesA)
            ->patch(route('leads.status', $leadB), ['status' => LeadStatus::Won->value])
            ->assertNotFound();

        $this->actingAs($salesA)
            ->post(route('leads.activities.store', $leadB), [
                'activity_type' => ActivityType::Call->value,
                'description' => 'Coba akses lead orang lain',
            ])
            ->assertNotFound();

        $this->actingAs($salesA)
            ->delete(route('leads.destroy', $leadB))
            ->assertNotFound();
    }

    public function test_admin_can_view_any_lead(): void
    {
        $admin = $this->makeUser(UserRole::Admin);
        $sales = $this->makeUser(UserRole::Sales);
        $lead = Lead::factory()->create(['user_id' => $sales->id]);

        $this->actingAs($admin)
            ->get(route('leads.show', $lead))
            ->assertOk();
    }

    public function test_sales_cannot_reassign_lead_via_mass_assignment(): void
    {
        $salesA = $this->makeUser(UserRole::Sales);
        $salesB = $this->makeUser(UserRole::Sales);

        $this->actingAs($salesA)
            ->post(route('leads.store'), [
                'user_id' => $salesB->id,
                'company_name' => 'PT Nusantara',
                'contact_person' => 'Rudi',
                'phone' => '081234567890',
                'city' => 'Jakarta',
                'source' => LeadSource::Website->value,
                'status' => LeadStatus::New->value,
                'estimated_value' => 15000000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'company_name' => 'PT Nusantara',
            'user_id' => $salesA->id,
        ]);
    }

    public function test_status_update_automatically_logs_activity(): void
    {
        $sales = $this->makeUser(UserRole::Sales);
        $lead = Lead::factory()->create([
            'user_id' => $sales->id,
            'status' => LeadStatus::New,
        ]);

        $this->actingAs($sales)
            ->patchJson(route('leads.status', $lead), ['status' => LeadStatus::Qualified->value])
            ->assertOk()
            ->assertJsonPath('status', LeadStatus::Qualified->value);

        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'description' => 'Status berubah dari Baru ke Qualified.',
        ]);
    }

    public function test_inactive_user_is_logged_out_by_middleware(): void
    {
        $inactive = $this->makeUser(UserRole::Sales, active: false);

        $this->actingAs($inactive)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_export_csv_escapes_formula_injection(): void
    {
        $sales = $this->makeUser(UserRole::Sales);
        Lead::factory()->create([
            'user_id' => $sales->id,
            'company_name' => '=CMD("calc")',
        ]);

        $response = $this->actingAs($sales)->get(route('leads.export'));

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString("'=CMD", $content);
    }
}
