<?php

namespace App\Services;

class FinancialService
{
    public function calculateTicketFinancials(float $surveyAmount, float $paidAmount): array
    {
        $surveyAmount = round((float) $surveyAmount, 2);
        $paidAmount = round((float) $paidAmount, 2);
        $remainingAmount = round(max(0, $surveyAmount - $paidAmount), 2);

        return [
            'survey_amount' => $surveyAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'payment_status' => $this->resolvePaymentStatus($paidAmount, $surveyAmount),
        ];
    }

    public function summarizeLeadFinancials($tickets): array
    {
        $ticketCollection = collect($tickets);

        $totalSurveyAmount = round($ticketCollection->sum('survey_amount'), 2);
        $totalPaidAmount = round($ticketCollection->sum('paid_amount'), 2);
        $totalOutstandingAmount = round(max(0, $totalSurveyAmount - $totalPaidAmount), 2);
        $collectionPercentage = $totalSurveyAmount > 0
            ? round(($totalPaidAmount / $totalSurveyAmount) * 100, 2)
            : 0.0;

        return [
            'total_tickets' => $ticketCollection->count(),
            'total_survey_amount' => $totalSurveyAmount,
            'total_paid_amount' => $totalPaidAmount,
            'total_outstanding_amount' => $totalOutstandingAmount,
            'collection_percentage' => $collectionPercentage,
        ];
    }

    public function resolvePaymentStatus(float $paidAmount, float $surveyAmount): string
    {
        if ($surveyAmount <= 0) {
            return 'pending';
        }

        if ($paidAmount >= $surveyAmount) {
            return 'completed';
        }

        if ($paidAmount > 0) {
            return 'partial';
        }

        return 'pending';
    }
}
