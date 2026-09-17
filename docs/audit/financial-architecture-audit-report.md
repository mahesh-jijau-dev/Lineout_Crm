# Land Survey ERP Financial Architecture Audit Report

Date: 2026-07-30
Project: Land Survey CRM / ERP
Scope: Controllers, Models, Migrations, Policies, Services, Notifications, WhatsApp, Dashboard, Blade Views, Relationships, Collections, Accounts, Tickets, Invoice Module

## 1. Executive Summary

The current implementation is still centered on a lead-level account ledger, while the business process is ticket-based. This creates a high risk of incorrect financial state because ticket-level survey amounts, payments, remaining balances, and statuses are not treated as the primary source of truth.

The system currently mixes:
- lead-level account balances,
- ticket-level quotation/collection amounts,
- invoice-level financial amounts,
- and collection records.

That creates the risk of duplicated calculations, incorrect totals, overwritten values, and inaccurate dashboards/reports.

## 2. Audit Scope and Inventory

### Controllers Reviewed
- [app/Http/Controllers/AccountController.php](../../app/Http/Controllers/AccountController.php)
- [app/Http/Controllers/TicketController.php](../../app/Http/Controllers/TicketController.php)
- [app/Http/Controllers/InvoiceController.php](../../app/Http/Controllers/InvoiceController.php)
- [app/Http/Controllers/DashboardController.php](../../app/Http/Controllers/DashboardController.php)
- [app/Http/Controllers/ReportController.php](../../app/Http/Controllers/ReportController.php)
- [app/Http/Controllers/StatsController.php](../../app/Http/Controllers/StatsController.php)
- [app/Http/Controllers/LeadController.php](../../app/Http/Controllers/LeadController.php)
- [app/Http/Controllers/SurveyDocumentController.php](../../app/Http/Controllers/SurveyDocumentController.php)

### Models Reviewed
- [app/Models/Account.php](../../app/Models/Account.php)
- [app/Models/Collection.php](../../app/Models/Collection.php)
- [app/Models/Ticket.php](../../app/Models/Ticket.php)
- [app/Models/Lead.php](../../app/Models/Lead.php)
- [app/Models/Invoice.php](../../app/Models/Invoice.php)
- [app/Models/TicketClosingForm.php](../../app/Models/TicketClosingForm.php)
- [app/Models/SurveyDocument.php](../../app/Models/SurveyDocument.php)

### Migrations Reviewed
- [database/migrations/2025_01_01_000011_create_accounts_table.php](../../database/migrations/2025_01_01_000011_create_accounts_table.php)
- [database/migrations/2025_01_01_000012_create_collections_table.php](../../database/migrations/2025_01_01_000012_create_collections_table.php)
- [database/migrations/2026_07_03_000000_create_invoices_table.php](../../database/migrations/2026_07_03_000000_create_invoices_table.php)
- [database/migrations/2026_07_04_000002_add_collection_fields_to_tickets.php](../../database/migrations/2026_07_04_000002_add_collection_fields_to_tickets.php)
- [database/migrations/2026_07_04_000003_add_collected_amount_to_ticket_closing_forms.php](../../database/migrations/2026_07_04_000003_add_collected_amount_to_ticket_closing_forms.php)
- [database/migrations/2026_06_05_000006_improve_accounts_table_calculations.php](../../database/migrations/2026_06_05_000006_improve_accounts_table_calculations.php)

### Policies Reviewed
- [app/Policies/AccountPolicy.php](../../app/Policies/AccountPolicy.php)
- [app/Policies/TicketPolicy.php](../../app/Policies/TicketPolicy.php)
- [app/Policies/InvoicePolicy.php](../../app/Policies/InvoicePolicy.php)

### Services / Jobs Reviewed
- [app/Services/NotificationService.php](../../app/Services/NotificationService.php)
- [app/Jobs/SendPendingPaymentWhatsappReminder.php](../../app/Jobs/SendPendingPaymentWhatsappReminder.php)
- [app/Console/Commands/ProcessPendingWhatsappReminders.php](../../app/Console/Commands/ProcessPendingWhatsappReminders.php)
- [app/Console/Commands/ReconcileAccountCollections.php](../../app/Console/Commands/ReconcileAccountCollections.php)

## 3. Current Financial Architecture Summary

The codebase currently supports two overlapping financial models:

1. Legacy lead/account model
   - Account records are linked to a lead.
   - Survey amount, paid amount, remaining amount, and payment status are stored on the account.
   - Collections belong to an account.

2. Newer ticket model
   - Tickets carry collection_amount and collection_amount_paid.
   - Closing forms carry collected_amount and final_amount.
   - Invoices are ticket-based, but their financial values often derive from account values instead of ticket state.

This causes the business logic to be split between different layers, and the system does not have a single source of truth for ticket-level financial state.

## 4. Findings by Area

### A. Account / Lead Financial State Is the Wrong Source of Truth

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Lead-level account is treated as the main ledger | The application updates account paid/remaining balances during ticket closure and collection entry | Multiple tickets can distort a lead’s financial state if amounts are aggregated incorrectly | Make ticket the primary financial entity and derive lead summaries from ticket aggregates |
| Account payment status is updated from ticket closure and collection entry | Account values are mutated from multiple places | Overwritten or duplicated values are possible, especially when more than one ticket exists | Move updates to ticket-level fields and calculate account/lead summaries dynamically |
| Account model still provides calculated accessors | The model tries to derive values from collections and stored fields | Old values may still be read even when the ticket-based model should be authoritative | Replace with ticket-based calculations and remove dependency on the old model for ticket workflows |

### B. Ticket Financials Are Not Fully Modeled

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Tickets do not have independent survey amount, paid amount, remaining amount, and payment status fields | The ticket table only has collection_amount and collection_amount_paid | Tickets cannot independently track their own financial lifecycle | Add ticket-level financial columns and update them on every payment/closure action |
| Ticket closing form and ticket fields are separate | The ticket close flow updates ticket collection_amount_paid but does not update a ticket-level ledger consistently | Ticket financial state is fragmented | Introduce a single ticket financial state object or columns that are updated together |
| Ticket collection_amount is used as a quotation/expected amount, not a full financial ledger | The field is treated as expected amount only | Payment status and remaining balance cannot be calculated cleanly | Split expected amount from paid/remaining/payment status to avoid confusion |

### C. Collections Are Not Ticket-Aware

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Collections table only references account_id | Payments are linked to the lead account, not to a ticket | Payments from one ticket can be mixed with another ticket’s balance | Add ticket_id and lead_id to collections and make ticket_id mandatory for ticket-based payments |
| The collection model has no ticket relationship | The data model cannot enforce ticket-level payment ownership | Financial data can be misattributed | Create a proper relationship from collections to tickets and leads |
| Collection ownership is ambiguous | A payment may be recorded for a ticket but stored against a lead account only | Reporting and invoice reconciliation will be inaccurate | Enforce one payment = one ticket and one lead |

### D. Invoice Module Uses the Wrong Financial Source

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Invoice creation uses account values from the lead account | [app/Http/Controllers/InvoiceController.php](../../app/Http/Controllers/InvoiceController.php) builds invoice totals from the account model | Ticket-specific invoices can be wrong when the lead has multiple tickets | Generate invoice totals from the ticket’s own financial state |
| Invoice paid/remaining amounts are derived from stale account values | The invoice controller uses account paid and remaining values even when ticket collection amounts differ | Outstanding amounts can be mismatched | Use ticket payment ledger for invoice status and balance |
| Invoices are ticket-based but financial data is still account-based | The invoice table contains ticket_id and account_id, but the calculations are still based on the account | The invoice module does not properly support one ticket = one invoice | Recompute invoice status from ticket payment records only |

### E. Dashboard and Report Totals Are Inaccurate

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Dashboard collections combine collection records and fallback paid_amount from accounts | [app/Http/Controllers/DashboardController.php](../../app/Http/Controllers/DashboardController.php) | Totals may be double-counted or under-counted | Use a single ticket-based revenue calculation path |
| Reports rely on account values and not ticket-level balances | [app/Http/Controllers/ReportController.php](../../app/Http/Controllers/ReportController.php) and [app/Http/Controllers/StatsController.php](../../app/Http/Controllers/StatsController.php) | Revenue, outstanding, partial, pending, and completion metrics can be wrong | Update reporting queries to aggregate from ticket payments and invoice states |
| Collection percentage and outstanding calculations are not based on a unified ledger | Current logic is spread across controllers and models | Performance and board-level metrics will drift | Introduce a shared financial summary service and reuse it in dashboard/reports |

### F. WhatsApp Reminder Logic Is Tied to the Wrong Ledger

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| WhatsApp reminders use account remaining_amount | [app/Jobs/SendPendingPaymentWhatsappReminder.php](../../app/Jobs/SendPendingPaymentWhatsappReminder.php) and [app/Console/Commands/ProcessPendingWhatsappReminders.php](../../app/Console/Commands/ProcessPendingWhatsappReminders.php) | A reminder for one ticket may use another ticket’s account balance | Switch reminders to ticket-specific outstanding balance |
| Reminder payloads do not include invoice number, payment status, or due date shape expected by the business requirement | [app/Services/NotificationService.php](../../app/Services/NotificationService.php) | The reminder flow does not fully match the business requirements | Extend payloads to include ticket number, customer name, remaining amount, payment status, and invoice number |
| Survey completion thank-you and pending payment reminders are separate flows | The system sends reminders from different entry points | Notification schedule management is inconsistent | Consolidate reminder jobs into a ticket-based reminder workflow |

### G. Security Is Present in Controllers but Not Centralized

| Issue | Reason | Impact | Recommended Fix |
|---|---|---|---|
| Close and finalize operations are manually authorized in controllers | [app/Http/Controllers/TicketController.php](../../app/Http/Controllers/TicketController.php) and [app/Http/Controllers/SurveyDocumentController.php](../../app/Http/Controllers/SurveyDocumentController.php) | Authorization logic is duplicated and can drift | Introduce policy-based authorization for closure and document finalization while keeping controller-level checks |
| Employees are blocked from closing tickets in controller logic | The current code already prevents this | Good from a security perspective, but should be standardized | Keep the controller guard and add policy enforcement for consistency |

## 5. Every Place Where Financial Calculations Are Happening

The following locations perform or influence financial calculations:

1. [app/Models/Account.php](../../app/Models/Account.php)
   - Calculates paid amount and remaining amount from collections and stored fields.

2. [app/Http/Controllers/AccountController.php](../../app/Http/Controllers/AccountController.php)
   - Updates account paid/remaining/payment status on collection creation.
   - Calculates dashboard summary totals from account and collection data.

3. [app/Http/Controllers/TicketController.php](../../app/Http/Controllers/TicketController.php)
   - Updates account values when ticket collection_amount changes.
   - Updates account values when ticket is closed.
   - Calculates pending amount and updates ticket collection_amount_paid.

4. [app/Http/Controllers/InvoiceController.php](../../app/Http/Controllers/InvoiceController.php)
   - Calculates invoice subtotal, total, remaining, and status.
   - Uses account values as the primary financial input.

5. [app/Http/Controllers/DashboardController.php](../../app/Http/Controllers/DashboardController.php)
   - Computes total collection and profit values from accounts/collections.

6. [app/Http/Controllers/ReportController.php](../../app/Http/Controllers/ReportController.php)
   - Reports account and collection totals based on legacy account values.

7. [app/Http/Controllers/StatsController.php](../../app/Http/Controllers/StatsController.php)
   - Computes collection totals by branch and month.

8. [app/Jobs/SendPendingPaymentWhatsappReminder.php](../../app/Jobs/SendPendingPaymentWhatsappReminder.php)
   - Uses account remaining balance to decide whether to send reminders.

9. [app/Console/Commands/ReconcileAccountCollections.php](../../app/Console/Commands/ReconcileAccountCollections.php)
   - Reconciles account paid/remaining amounts from collection totals.

10. [app/Services/NotificationService.php](../../app/Services/NotificationService.php)
   - Builds WhatsApp reminder payloads around payment amounts.

## 6. Duplicate Calculations and Risk Patterns

- The same financial values are being calculated in multiple locations.
- Ticket-based values and account-based values are both being updated, which creates divergence risk.
- The lead summary is derived from the old account model rather than from ticket aggregates.
- Invoices are tied to tickets but their amounts are still resolved from lead accounts.
- Dashboard and reports mix direct collection totals with account fallback values, which can lead to double counting or missing values.
- Reminder jobs use account balances from the lead instead of the target ticket’s balance.

## 7. Recommended Architecture Direction

The recommended architecture should be:

1. Make Ticket the primary financial entity.
2. Add ticket-level financial columns:
   - survey_amount
   - paid_amount
   - remaining_amount
   - payment_status
3. Make Collections ticket-aware:
   - ticket_id
   - lead_id
   - amount
   - payment_method
   - payment_date
   - collected_by
   - transaction_id
   - notes
4. Derive lead-level summaries dynamically from tickets.
5. Derive dashboard and report metrics from the same shared summary service.
6. Generate invoices from ticket financial state, not from the lead account.
7. Use ticket-based WhatsApp reminders with ticket-specific remaining balance and invoice/payment status.

## 8. Implementation Plan (Prepared but Not Executed)

### Phase 1: Schema and Data Model
- Add ticket financial columns.
- Update collections to include ticket linkage.
- Preserve existing data for backfill.

### Phase 2: Business Logic
- Update ticket close/payment flows to write ticket financial state.
- Ensure invoice generation uses ticket financial state.
- Recompute lead summaries dynamically.

### Phase 3: Reports and Dashboards
- Rebuild dashboard, reports, and stats queries around ticket-based aggregates.

### Phase 4: WhatsApp and Notifications
- Add ticket-based reminder scheduling.
- Include required template parameters: customer name, ticket number, remaining amount, payment status, invoice number.

## 9. Conclusion

The current system is not yet aligned with the business requirement of one lead having many tickets, each with independent financials. The main flaw is that the financial lifecycle is still anchored to the lead account instead of the ticket. The system should be refactored so that tickets become the authoritative financial unit, while lead-level summaries and dashboards are derived from those ticket-level values.

No implementation changes were made during this audit phase. The next step is to implement the architecture changes above in a controlled, tested manner.
