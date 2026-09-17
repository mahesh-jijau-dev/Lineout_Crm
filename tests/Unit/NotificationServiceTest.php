<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_pending_amount_template_when_balance_remains(): void
    {
        $lead = Lead::create([
            'name' => 'Jane Doe',
            'mobile_number' => '919175513973',
        ]);

        Http::fake([
            '*' => Http::response(['success' => true], 200),
        ]);

        $response = NotificationService::sendTicketClosureWhatsapp($lead->id, 'Jane Doe', 'T-100', 1500.50, 250.50);

        Http::assertSent(function ($request) use ($lead): bool {
            $this->assertSame('POST', $request->method());
            $this->assertSame(config('services.whatsapp.url'), $request->url());
            $this->assertSame('Bearer ' . config('services.whatsapp.token'), $request->header('Authorization')[0]);

            $payload = $request->data();

            $this->assertSame('whatsapp', $payload['messaging_product']);
            $this->assertSame('individual', $payload['recipient_type']);
            $this->assertSame($lead->mobile_number, $payload['to']);
            $this->assertSame('template', $payload['type']);
            $this->assertSame('notification_amt', $payload['template']['name']);
            $this->assertSame([['type' => 'body', 'parameters' => [
                ['type' => 'text', 'text' => 'Jane Doe'],
                ['type' => 'text', 'text' => 'T-100'],
                ['type' => 'text', 'text' => '₹1,500.50'],
                ['type' => 'text', 'text' => '₹250.50'],
            ]]], $payload['template']['components']);

            return true;
        });

        $this->assertNotNull($response);
        $this->assertSame(true, data_get($response, 'success'));
    }
}
