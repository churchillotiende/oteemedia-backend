<?php

namespace Tests\Feature\Http\Controllers\Payroll;

use Tests\TestCase;

class ExportSalaryPayslipTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $this->markTestIncomplete();

        return;

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
