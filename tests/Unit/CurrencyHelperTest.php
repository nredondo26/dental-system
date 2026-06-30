<?php

namespace Tests\Unit;

use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrencyHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_clinic_currency_mxn(): void
    {
        $clinic = Clinic::factory()->create(['currency' => 'MXN']);
        app()->instance('clinic', $clinic);

        $this->assertStringContainsString('$', currency_format(100));
    }

    public function test_specific_currency_usd(): void
    {
        $result = currency_format(99.99, 'USD');
        $this->assertStringContainsString('$', $result);
        $this->assertStringContainsString('99', $result);
    }

    public function test_specific_currency_eur(): void
    {
        $result = currency_format(50, 'EUR');
        $this->assertStringContainsString('€', $result);
    }

    public function test_specific_currency_cop_zero_decimals(): void
    {
        $result = currency_format(12345.67, 'COP');
        $parts = explode('.', $result);
        $this->assertCount(1, $parts);
    }

    public function test_specific_currency_gbp(): void
    {
        $result = currency_format(75, 'GBP');
        $this->assertStringContainsString('£', $result);
    }

    public function test_specific_currency_brl(): void
    {
        $result = currency_format(200.50, 'BRL');
        $this->assertStringContainsString('R$', $result);
    }

    public function test_fallback_when_clinic_not_set(): void
    {
        $result = currency_format(100);
        $this->assertStringContainsString('$', $result);
    }

    public function test_zero_amount(): void
    {
        $result = currency_format(0, 'MXN');
        $this->assertStringContainsString('0', $result);
    }

    public function test_large_numbers(): void
    {
        $result = currency_format(9999999.99, 'MXN');
        $this->assertStringContainsString('9', $result);
    }

    public function test_currency_symbol_default(): void
    {
        $clinic = Clinic::factory()->create(['currency' => 'MXN']);
        app()->instance('clinic', $clinic);

        $this->assertEquals('$', currency_symbol());
    }

    public function test_currency_symbol_eur(): void
    {
        $this->assertEquals('€', currency_symbol('EUR'));
    }

    public function test_currency_symbol_gbp(): void
    {
        $this->assertEquals('£', currency_symbol('GBP'));
    }

    public function test_currency_symbol_brl(): void
    {
        $this->assertEquals('R$', currency_symbol('BRL'));
    }

    public function test_currency_symbol_fallback(): void
    {
        $this->assertEquals('$', currency_symbol());
    }

    public function test_currency_symbol_cop(): void
    {
        $this->assertEquals('$', currency_symbol('COP'));
    }
}
