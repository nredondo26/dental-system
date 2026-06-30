<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $clinic = Clinic::factory()->create();
        $this->user = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->user->assignRole('admin');
    }

    public function test_can_view_reports_dashboard()
    {
        $response = $this->actingAs($this->user)->get(route('reports.index'));
        $response->assertOk();
    }

    public function test_can_view_account_statement()
    {
        $response = $this->actingAs($this->user)->get(route('reports.account-statement'));
        $response->assertOk();
    }

    public function test_can_view_aging_report()
    {
        $response = $this->actingAs($this->user)->get(route('reports.aging'));
        $response->assertOk();
    }

    public function test_can_view_doctor_productivity()
    {
        $response = $this->actingAs($this->user)->get(route('reports.doctor-productivity'));
        $response->assertOk();
    }

    public function test_can_view_inventory_valuation()
    {
        $response = $this->actingAs($this->user)->get(route('reports.inventory-valuation'));
        $response->assertOk();
    }

    public function test_can_export_income_report()
    {
        $response = $this->actingAs($this->user)->get(route('reports.export-income'));
        $response->assertOk();
        $this->assertStringContainsString('spreadsheet', $response->headers->get('Content-Type') ?? '');
    }
}
