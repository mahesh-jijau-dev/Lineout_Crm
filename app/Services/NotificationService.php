<?php

namespace App\Services;

use App\Models\CrmNotification;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Throwable;

class NotificationService
{
    public static function notify(User $user, string $type, string $title, string $message, ?string $relatedModel = null, ?int $relatedId = null, ?string $actionUrl = null): CrmNotification
    {
        return CrmNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_model' => $relatedModel,
            'related_id' => $relatedId,
            'action_url' => $actionUrl,
        ]);
    }

    public static function notifyMultiple(array $userIds, string $type, string $title, string $message, ?string $relatedModel = null, ?int $relatedId = null, ?string $actionUrl = null): void
    {
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                self::notify($user, $type, $title, $message, $relatedModel, $relatedId, $actionUrl);
            }
        }
    }

    public static function notifyBranch(int $branchId, string $type, string $title, string $message, ?string $relatedModel = null, ?int $relatedId = null, ?string $actionUrl = null): void
    {
        $branchAdmins = User::where('branch_id', $branchId)
            ->where('role', 'branch_admin')
            ->pluck('id')
            ->toArray();

        self::notifyMultiple($branchAdmins, $type, $title, $message, $relatedModel, $relatedId, $actionUrl);
    }

    public static function notifyAll(string $type, string $title, string $message, ?string $relatedModel = null, ?int $relatedId = null, ?string $actionUrl = null): void
    {
        $allUsers = User::pluck('id')->toArray();
        self::notifyMultiple($allUsers, $type, $title, $message, $relatedModel, $relatedId, $actionUrl);
    }

    /**
     * Send the survey completion thank-you message immediately after ticket closure.
     * Always sends the notification_records template.
     *
     * @param int $leadId
     * @param string $customerName
     * @param string $ticketNumber
     * @return array|null
     */
    public static function sendSurveyCompletionWhatsapp(int $leadId, string $customerName, string $ticketNumber): ?array
    {
        $lead = Lead::find($leadId);

        if (!$lead) {
            logger()->warning('[WHATSAPP] Lead not found for notification', ['lead_id' => $leadId]);

            return null;
        }

        $phone = self::normalizePhone($lead->mobile_number);

        if (empty($phone)) {
            logger()->warning('[WHATSAPP] Missing mobile number', ['lead_id' => $leadId]);

            return null;
        }

        $templateName = 'notification_records';
        $payload = self::buildSurveyCompletionPayload($phone, $customerName, $ticketNumber);

        $userId = $lead->created_by ?? User::first()?->id ?? 1;
        $notificationMessage = "Survey completion thank-you sent to {$phone}.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.whatsapp.token'),
                'Content-Type' => 'application/json',
            ])->post(config('services.whatsapp.url'), $payload);

            $responseBody = $response->json();

            logger()->info('[WHATSAPP] Survey completion message sent', [
                'lead_id' => $leadId,
                'template' => $templateName,
                'phone' => $phone,
                'response' => $responseBody,
            ]);

            CrmNotification::create([
                'user_id' => $userId,
                'type' => 'ticket_closed',
                'title' => 'Survey Completion WhatsApp Sent',
                'message' => $notificationMessage,
                'related_model' => 'Lead',
                'related_id' => $leadId,
                'action_url' => null,
            ]);

            return $responseBody;
        } catch (Throwable $e) {
            logger()->error('[WHATSAPP] Failed to send survey completion message', [
                'lead_id' => $leadId,
                'template' => $templateName,
                'phone' => $phone,
                'exception' => $e->getMessage(),
            ]);

            CrmNotification::create([
                'user_id' => $userId,
                'type' => 'ticket_closed',
                'title' => 'Survey Completion WhatsApp Failed',
                'message' => "Unable to send {$templateName} to {$phone}: {$e->getMessage()}",
                'related_model' => 'Lead',
                'related_id' => $leadId,
                'action_url' => null,
            ]);

            return null;
        }
    }

    /**
     * Send the pending payment reminder message (scheduled for 7 days after ticket closure).
     * Always sends the notification_amt template with payment details.
     *
     * @param int $leadId
     * @param string $customerName
     * @param string $ticketNumber
     * @param float $paidAmount
     * @param float $pendingAmount
     * @return array|null
     */
    public static function sendPendingPaymentWhatsapp(int $leadId, string $customerName, string $ticketNumber, float $paidAmount, float $pendingAmount, ?string $paymentStatus = null, ?string $invoiceNumber = null): ?array
    {
        $lead = Lead::find($leadId);

        if (!$lead) {
            logger()->warning('[WHATSAPP] Lead not found for notification', ['lead_id' => $leadId]);

            return null;
        }

        $phone = self::normalizePhone($lead->mobile_number);

        if (empty($phone)) {
            logger()->warning('[WHATSAPP] Missing mobile number', ['lead_id' => $leadId]);

            return null;
        }

        if ($pendingAmount <= 0) {
            logger()->info('[WHATSAPP] No pending amount to remind', [
                'lead_id' => $leadId,
                'pending_amount' => $pendingAmount,
            ]);

            return null;
        }

        $templateName = 'notification_amt';
        $payload = self::buildPendingPaymentPayload($phone, $customerName, $ticketNumber, $pendingAmount, $paymentStatus ?? 'pending', $invoiceNumber);

        $userId = $lead->created_by ?? User::first()?->id ?? 1;
        $notificationMessage = "Pending payment reminder sent to {$phone}. Amount: ₹" . number_format($pendingAmount, 2);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.whatsapp.token'),
                'Content-Type' => 'application/json',
            ])->post(config('services.whatsapp.url'), $payload);

            $responseBody = $response->json();

            logger()->info('[WHATSAPP] Pending payment reminder sent', [
                'lead_id' => $leadId,
                'template' => $templateName,
                'phone' => $phone,
                'pending_amount' => $pendingAmount,
                'response' => $responseBody,
            ]);

            CrmNotification::create([
                'user_id' => $userId,
                'type' => 'ticket_closed',
                'title' => 'Pending Payment Reminder WhatsApp Sent',
                'message' => $notificationMessage,
                'related_model' => 'Lead',
                'related_id' => $leadId,
                'action_url' => null,
            ]);

            return $responseBody;
        } catch (Throwable $e) {
            logger()->error('[WHATSAPP] Failed to send pending payment reminder', [
                'lead_id' => $leadId,
                'template' => $templateName,
                'phone' => $phone,
                'pending_amount' => $pendingAmount,
                'exception' => $e->getMessage(),
            ]);

            CrmNotification::create([
                'user_id' => $userId,
                'type' => 'ticket_closed',
                'title' => 'Pending Payment Reminder WhatsApp Failed',
                'message' => "Unable to send {$templateName} to {$phone}: {$e->getMessage()}",
                'related_model' => 'Lead',
                'related_id' => $leadId,
                'action_url' => null,
            ]);

            return null;
        }
    }

    /**
     * Build the payload for the survey completion thank-you template.
     */
    protected static function buildSurveyCompletionPayload(string $phone, string $customerName, string $ticketNumber): array
    {
        $parameters = [
            ['type' => 'text', 'text' => $customerName],
            ['type' => 'text', 'text' => $ticketNumber],
        ];

        return [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'template',
            'template' => [
                'name' => 'notification_records',
                'language' => ['code' => 'en'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => $parameters,
                    ],
                ],
            ],
            'biz_opaque_callback_data' => '{{BizOpaqueCallbackData}}',
        ];
    }

    /**
     * Build the payload for the pending payment reminder template.
     */
    protected static function buildPendingPaymentPayload(string $phone, string $customerName, string $ticketNumber, float $pendingAmount, ?string $paymentStatus = null, ?string $invoiceNumber = null): array
    {
        $statusValue = $paymentStatus ?: 'pending';
        $invoiceValue = $invoiceNumber ?: 'N/A';
        $parameters = [
            ['type' => 'text', 'text' => $customerName],
            ['type' => 'text', 'text' => $ticketNumber],
            ['type' => 'text', 'text' => self::formatCurrency($pendingAmount)],
            ['type' => 'text', 'text' => $statusValue . ' | ' . $invoiceValue],
        ];

        return [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'template',
            'template' => [
                'name' => 'notification_amt',
                'language' => ['code' => 'en'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => $parameters,
                    ],
                ],
            ],
            'biz_opaque_callback_data' => '{{BizOpaqueCallbackData}}',
        ];
    }

    /**
     * Normalize phone numbers to the format expected by WhatsApp.
     */
    protected static function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (empty($phone)) {
            return null;
        }

        if (strlen($phone) > 10 && str_starts_with($phone, '91')) {
            return $phone;
        }

        if (strlen($phone) === 10) {
            return '91' . $phone;
        }

        return $phone;
    }

    /**
     * Format currency values for WhatsApp template parameters.
     */
    protected static function formatCurrency(float $amount): string
    {
        return '₹' . number_format($amount, 2);
    }
}
