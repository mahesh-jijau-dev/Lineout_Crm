<?php

namespace Tests\Unit;

use App\Services\FinancialService;
use Tests\TestCase;

class FinancialServiceTest extends TestCase
{
    public function test_it_calculates_ticket_payment_status_and_balance(): void
    {
        $service = new FinancialService();

        $result = $service->calculateTicketFinancials(10000, 6000);

        $this->assertSame(10000.0, $result['survey_amount']);
        $this->assertSame(6000.0, $result['paid_amount']);
        $this->assertSame(4000.0, $result['remaining_amount']);
        $this->assertSame('partial', $result['payment_status']);
    }

    public function test_it_summarizes_lead_financials_from_tickets(): void
    {
        $service = new FinancialService();

        $tickets = collect([
            ['survey_amount' => 5000, 'paid_amount' => 5000],
            ['survey_amount' => 8000, 'paid_amount' => 3000],
            ['survey_amount' => 6000, 'paid_amount' => 6000],
            ['survey_amount' => 9000, 'paid_amount' => 4000],
            ['survey_amount' => 4000, 'paid_amount' => 2000],
        ]);

        $summary = $service->summarizeLeadFinancials($tickets);

        $this->assertSame(32000.0, $summary['total_survey_amount']);
        $this->assertSame(20000.0, $summary['total_paid_amount']);
        $this->assertSame(12000.0, $summary['total_outstanding_amount']);
        $this->assertSame(62.5, $summary['collection_percentage']);
    }
}
