# Land Survey CRM - Comprehensive Project Summary

**Document Created**: 2026-06-22  
**Project Type**: Laravel 12 Web Application  
**Status**: Active Development (Beta)

---

## 1. PROJECT OVERVIEW

### 1.1 Purpose
Land Survey CRM is a Customer Relationship Management system specifically designed for land survey operations. It manages the complete lifecycle of survey projects, leads, tickets, tasks, confirmations, expenses, and accounts across multiple branch locations.

### 1.2 Technology Stack
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates with Tailwind CSS 4.0, Vite build tool
- **Database**: MySQL/MariaDB (multi-table relational structure)
- **Additional Libraries**:
  - Laravel DomPDF (PDF generation for reports/documents)
  - Doctrine DBAL (database abstraction)
  - Laravel Pail (logging)
  - Laravel Tinker (REPL)
  - PHPUnit (testing framework)

### 1.3 Key Features
1. **Lead Management** - Create, track, and manage survey leads with follow-ups
2. **Ticket System** - Kanban-style ticket management with status tracking
3. **Task Management** - Assign and track employee tasks
4. **Confirmations** - Confirmation workflow with PDF generation
5. **Survey Documents** - Upload and manage survey-related files
6. **Financial Management** - Expense tracking and collection management
7. **Account Management** - Customer account records with collections
8. **Target & Incentive Management** - Employee performance targets and incentives
9. **Multi-Branch Support** - Separate data isolation per branch
10. **Activity Logging** - Audit trail for all operations
11. **Notifications** - Real-time CRM notifications
12. **Reports** - Comprehensive reporting across multiple metrics

---

## 2. PROJECT STRUCTURE

### 2.1 Directory Layout
```
├── app/
│   ├── Console/
│   │   ├── Kernel.php
│   │   └── Commands/
│   ├── Http/
│   │   ├── Controllers/          [16 main controllers]
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/                   [20+ Eloquent models]
│   ├── Policies/                 [10 authorization policies]
│   ├── Providers/
│   │   ├── AppServiceProvider
│   │   └── AuthServiceProvider
│   └── Services/                 [4 business logic services]
├── database/
│   ├── migrations/               [45+ migration files]
│   ├── factories/
│   └── seeders/
├── routes/
│   ├── web.php                   [Main application routes]
│   ├── auth.php                  [Authentication routes]
│   └── console.php
├── resources/
│   ├── views/                    [Blade templates]
│   ├── css/                      [Tailwind CSS]
│   └── js/
├── config/                       [Configuration files]
├── storage/                      [Logs, uploads, cache]
├── tests/                        [PHPUnit test suites]
└── public/                       [Web root]
```

### 2.2 Key Directories

#### Controllers (app/Http/Controllers/)
- **DashboardController** - Main dashboard/home page
- **BranchController** - Branch management (Super Admin only)
- **EmployeeController** - User/employee management (Branch Admin only)
- **LeadController** - Lead CRUD operations
- **LeadController** - Lead CRUD operations
- **FollowupController** - Follow-up management for leads
- **ConfirmationController** - Confirmation workflow
- **TicketController** - Ticket management with Kanban view
- **TaskController** - Task management
- **ExpenseController** - Expense tracking
- **AccountController** - Account records and collections
- **SurveyDocumentController** - Document upload/download
- **TargetController** - Performance targets and incentives
- **NotificationController** - Notification management
- **ReportController** - Business reports generation
- **AuthController** - Authentication handling

#### Models (app/Models/)
**Core Entities:**
- User - Application users (roles: super_admin, branch_admin, employee)
- Branch - Branch locations
- Lead - Customer survey leads
- Ticket - Support/work tickets
- Task - Employee tasks
- Confirmation - Confirmation records
- Followup - Lead follow-ups
- Account - Customer accounts
- Collection - Payment collections
- Expense - Financial expenses
- Target - Performance targets
- Incentive - Employee incentives
- SurveyDocument - Related documents
- TicketClosingForm - Ticket completion form
- ActivityLog - Audit trail
- CrmNotification - System notifications
- LeadTimeline - Lead activity history
- TicketStatusLog - Ticket status history

#### Services (app/Services/)
- **ActivityLogService** - Records and retrieves activity logs
- **LeadTimelineService** - Manages lead activity timeline
- **NotificationService** - Handles notification creation and delivery
- **TicketStatusLogService** - Logs ticket status changes

#### Policies (app/Policies/)
Authorization policies for each resource:
- LeadPolicy ✅ (Well-implemented)
- BranchPolicy ✅ (Well-implemented)
- EmployeePolicy ✅ (Well-implemented)
- TaskPolicy (Needs fixes)
- TicketPolicy (Needs fixes)
- FollowupPolicy (Needs fixes)
- ConfirmationPolicy (Needs fixes)
- ExpensePolicy (CRITICAL: Overly permissive)
- TargetPolicy (Needs fixes)
- AccountPolicy (CRITICAL: Overly permissive)

---

## 3. ROLE-BASED ACCESS CONTROL (RBAC)

### 3.1 User Roles
```
SUPER_ADMIN
├─ Full system access
├─ Can create/manage branches
├─ Can create users for any branch
├─ Can view all reports
└─ Unrestricted data access

BRANCH_ADMIN
├─ Branch-level access only
├─ Can create/manage employees in their branch
├─ Can view branch-specific reports
├─ Can manage branch leads, tickets, tasks
└─ Limited to branch_id = user.branch_id

EMPLOYEE
├─ Can view own assignments
├─ Can create leads/tickets/tasks
├─ Can view branch-wide leads/tickets
├─ Can manage assigned items
└─ Cannot access other branches
```

### 3.2 Route Middleware Protection
```php
'super_admin'    - Only Super Admin
'branch_admin'   - Super Admin or Branch Admin
'employee'       - Super Admin, Branch Admin, or Employee
```

---

## 4. DATABASE SCHEMA OVERVIEW

### 4.1 Core Tables & Relationships

#### users
```
┌─ id (PK)
├─ name, email, password
├─ role (enum: super_admin, branch_admin, employee)
├─ branch_id (FK → branches) [NULL for super_admin]
├─ status (active/inactive)
├─ employee_code, mobile, designation, joining_date
└─ timestamps
```

#### branches
```
┌─ id (PK)
├─ branch_code, name
├─ address, city, state, pincode
├─ contact_number, email
├─ branch_admin_id (FK → users where role='branch_admin')
├─ status
└─ timestamps
```

#### leads
```
┌─ id (PK)
├─ lead_number (unique)
├─ name, mobile_number, email, address
├─ referral_source, priority, notes
├─ branch_id (FK → branches) ⭐ Multi-tenant isolation
├─ assigned_employee_id (FK → users where role='employee')
├─ created_by (FK → users)
├─ status (active/converted/closed)
└─ timestamps
```

#### tickets
```
┌─ id (PK)
├─ ticket_number (unique)
├─ title, description, status
├─ lead_id (FK → leads)
├─ branch_id (FK → branches) ⭐
├─ assigned_employee_id (FK → users)
├─ priority, budget, completion_date
└─ timestamps
```

#### tasks
```
┌─ id (PK)
├─ title, description
├─ assigned_employee_id (FK → users)
├─ created_by (FK → users)
├─ branch_id (FK → branches) ⭐
├─ status, priority, due_date
└─ timestamps
```

#### followups
```
┌─ id (PK)
├─ lead_id (FK → leads)
├─ branch_id (FK → branches) ⭐
├─ followup_date, notes
├─ status (pending/completed/rescheduled)
└─ timestamps
```

#### confirmations
```
┌─ id (PK)
├─ confirmation_number
├─ lead_id (FK → leads)
├─ assigned_employee_id (FK → users)
├─ branch_id (FK → branches) ⭐
├─ status, notes
└─ timestamps
```

#### accounts
```
┌─ id (PK)
├─ account_number
├─ lead_id (FK → leads)
├─ branch_id (FK → branches) ⭐
├─ customer_name, email, phone
├─ total_amount, collected_amount, balance
└─ timestamps
```

#### collections
```
┌─ id (PK)
├─ account_id (FK → accounts)
├─ collected_by (FK → users)
├─ branch_id (FK → branches) ⭐
├─ amount, payment_date, payment_method
├─ notes
└─ timestamps
```

#### expenses
```
┌─ id (PK)
├─ expense_number
├─ employee_id (FK → users)
├─ created_by (FK → users)
├─ branch_id (FK → branches) ⭐
├─ category, amount, description
├─ expense_date, status
└─ timestamps
```

#### targets
```
┌─ id (PK)
├─ employee_id (FK → users)
├─ branch_id (FK → branches) ⭐
├─ target_type (leads/collections/tickets)
├─ target_amount, period (monthly/quarterly/yearly)
├─ start_date, end_date
└─ timestamps
```

#### survey_documents
```
┌─ id (PK)
├─ ticket_id (FK → tickets)
├─ uploaded_by (FK → users)
├─ file_path, file_name, file_type
├─ file_size, description
├─ branch_id (FK → branches) ⭐
└─ timestamps
```

#### activity_logs
```
┌─ id (PK)
├─ user_id (FK → users)
├─ action, model_name, model_id
├─ branch_id (FK → branches)
├─ description, changes (JSON)
└─ timestamps
```

#### crm_notifications
```
┌─ id (PK)
├─ user_id (FK → users)
├─ type (ticket_assigned, lead_assigned, etc.)
├─ title, message
├─ action_url, read_at
├─ branch_id (FK → branches) ⭐
└─ timestamps
```

---

## 5. CRITICAL ISSUES & KNOWN BUGS

### 5.1 HIGH PRIORITY (Security & Data Integrity)

#### Issue 1: Overly Permissive Authorization Policies
**Files Affected**: 
- [app/Policies/ExpensePolicy.php](app/Policies/ExpensePolicy.php)
- [app/Policies/AccountPolicy.php](app/Policies/AccountPolicy.php)

**Problem**: 
- `ExpensePolicy::create()` returns `true` (anyone can create expenses)
- `AccountPolicy::create()` returns `true` (anyone can create accounts)

**Risk**: Unauthorized expense/account creation

**Fix**: Restrict to Super Admin and Branch Admin only

---

#### Issue 2: Incomplete Authorization in Policies
**Files Affected**: 
- [app/Policies/TaskPolicy.php](app/Policies/TaskPolicy.php)
- [app/Policies/FollowupPolicy.php](app/Policies/FollowupPolicy.php)

**Problem**:
- `update()` method doesn't allow assigned employees to update their own tasks
- `update()` method doesn't allow employees to update followups for assigned leads

**Risk**: Employees can't update their own work

**Fix**: Add employee authorization checks in update() methods

---

#### Issue 3: Overly Restrictive viewAny() Methods
**Files Affected**: Multiple policies (Ticket, Task, Followup, Confirmation, Target)

**Problem**:
- `viewAny()` methods explicitly check for role, should return `true` and filter at controller level

**Risk**: Inconsistent authorization patterns; harder to maintain

**Fix**: Standardize to pattern where `viewAny()` returns `true` and filtering happens in `view()` method

---

### 5.2 MEDIUM PRIORITY (Data Isolation)

#### Issue 4: Missing Branch Scoping in Controllers
**Affected Controllers**:
- LeadController - Employee dropdown not scoped to current branch
- TicketController - Partial branch scoping
- TaskController - No branch scoping in queries
- ExpenseController - No branch scoping
- FollowupController - No branch scoping
- ConfirmationController - No branch scoping

**Risk**: Data from other branches might be visible/accessible

**Fix**: Add `->where('branch_id', auth()->user()->branch_id)` to all queries for non-super-admins

---

#### Issue 5: Middleware Branch Validation Missing
**Problem**: 
- No middleware validates that users belong to requested branch
- No middleware enforces branch_id on CRUD requests

**Risk**: A user from Branch A could manipulate URLs to access Branch B data

**Fix**: Create `EnsureBranchAccess` middleware

---

### 5.3 LOW PRIORITY (Code Quality)

#### Issue 6: Missing Tests
**Status**: `phpunit.xml` exists but test coverage appears low

**Fix**: Add comprehensive feature/unit test suites

---

## 6. AUDIT FINDINGS SUMMARY

### 6.1 Database Schema Status
- ✅ Foreign keys point to `users` table (fixed)
- ✅ `branch_id` present on all multi-tenant tables
- ✅ Branch admin relationships established
- ✅ Employee model removed (users with role='employee')

**Migrations Applied** (43 total):
- Multi-tenant isolation added
- Foreign key corrections
- Branch admin relationships
- Activity logging tables
- Notification type enums
- Lead timeline tracking
- Ticket status logging

---

### 6.2 Authorization Policies Status
**Compliant** (3):
- ✅ LeadPolicy
- ✅ BranchPolicy
- ✅ EmployeePolicy

**Needs Fixes** (7):
- TicketPolicy (viewAny)
- TaskPolicy (viewAny + update)
- FollowupPolicy (viewAny + update)
- ConfirmationPolicy (viewAny)
- ExpensePolicy (create - CRITICAL)
- TargetPolicy (viewAny)
- AccountPolicy (create - CRITICAL)

---

## 7. API ROUTES & ENDPOINTS

### 7.1 Authentication Routes
```
POST   /login
GET    /logout
GET    /register
POST   /register
GET    /forgot-password
POST   /forgot-password
GET    /reset-password/{token}
POST   /reset-password
```

### 7.2 Public Routes
```
GET    /dashboard
```

### 7.3 Branch Management (Super Admin Only)
```
GET    /branches                 - List all branches
GET    /branches/create          - Create form
POST   /branches                 - Store new branch
GET    /branches/{branch}        - View branch
GET    /branches/{branch}/edit   - Edit form
PUT    /branches/{branch}        - Update branch
DELETE /branches/{branch}        - Delete branch
```

### 7.4 Lead Management
```
GET    /leads                    - List leads
GET    /leads/create             - Create form
POST   /leads                    - Store lead
GET    /leads/{lead}             - View lead
GET    /leads/{lead}/edit        - Edit form
PUT    /leads/{lead}             - Update lead
DELETE /leads/{lead}             - Delete lead
```

### 7.5 Ticket Management
```
GET    /tickets                  - List tickets
POST   /tickets                  - Store ticket
GET    /tickets/kanban/view      - Kanban view
PATCH  /tickets/{ticket}/status  - Update status
GET    /tickets/{ticket}/close-form - Close form
POST   /tickets/{ticket}/close   - Close ticket
POST   /tickets/{ticket}/upload-document - Upload document
```

### 7.6 Follow-ups & Confirmations
```
GET    /followups                - List
POST   /followups                - Create
GET    /confirmations            - List
POST   /confirmations            - Create
POST   /confirmations/{id}/action - Mark action
GET    /confirmations/pdf/download - Download PDF
```

### 7.7 Employee Management (Branch Admin Only)
```
GET    /employees                - List employees
GET    /employees/create         - Create form
POST   /employees                - Store employee
GET    /employees/{employee}     - View employee
GET    /employees/{employee}/edit - Edit form
PUT    /employees/{employee}     - Update employee
DELETE /employees/{employee}     - Delete employee
```

### 7.8 Tasks & Expenses
```
GET    /tasks                    - List tasks
POST   /tasks                    - Create task
GET    /expenses                 - List expenses
POST   /expenses                 - Create expense
```

### 7.9 Accounts & Collections
```
GET    /accounts                 - List accounts
GET    /accounts/{account}       - View account
GET    /accounts/{account}/collection - Add collection form
POST   /accounts/{account}/collection - Store collection
DELETE /accounts/{account}       - Delete account
```

### 7.10 Reports (Branch Admin Only)
```
GET    /reports                  - Reports dashboard
GET    /reports/leads            - Lead reports
GET    /reports/tickets          - Ticket reports
GET    /reports/collections      - Collection reports
GET    /reports/expenses         - Expense reports
GET    /reports/performance      - Employee performance
GET    /reports/accounts         - Account reports
GET    /reports/profit-loss      - P&L reports
```

### 7.11 Notifications
```
GET    /notifications            - List notifications
GET    /api/notifications/unread - Get unread count
POST   /notifications/{id}/mark  - Mark as read
POST   /notifications/mark-all   - Mark all as read
DELETE /notifications/{id}       - Delete notification
```

---

## 8. VIEWS & FRONTEND STRUCTURE

### 8.1 Blade Template Organization
```
resources/views/
├── auth/                    - Authentication templates
├── dashboard/               - Dashboard pages
├── branches/                - Branch management
├── leads/                   - Lead templates
├── tickets/                 - Ticket templates
│   └── close-form.blade.php
├── tasks/                   - Task templates
├── followups/               - Follow-up templates
├── confirmations/           - Confirmation templates
├── expenses/                - Expense templates
├── accounts/                - Account templates
├── targets/                 - Target templates
├── documents/               - Survey document templates
├── reports/                 - Report templates
├── notifications/           - Notification templates
├── components/              - Reusable Blade components
├── layouts/                 - Master layouts
└── welcome.blade.php
```

### 8.2 Frontend Stack
- **CSS Framework**: Tailwind CSS 4.0
- **Build Tool**: Vite 7.0
- **JavaScript**: Vanilla JS with Axios for AJAX
- **UI Components**: Custom Blade components
- **Styling**: Utility-first with Tailwind classes

---

## 9. CONFIGURATION & ENVIRONMENT

### 9.1 Key Configuration Files
- `config/app.php` - Application settings
- `config/auth.php` - Authentication configuration
- `config/database.php` - Database connection
- `config/filesystems.php` - File storage settings
- `config/mail.php` - Email configuration
- `config/queue.php` - Queue settings
- `config/services.php` - Third-party services
- `config/session.php` - Session management

### 9.2 Environment Requirements
```
PHP 8.2+
MySQL 5.7+ or MariaDB
Node.js 18+ (for frontend build)
Composer 2.0+
```

### 9.3 Development Commands
```bash
# Setup new installation
composer run setup

# Development server
composer run dev

# Run tests
composer run test

# Code formatting
composer run format
```

---

## 10. SERVICES & BUSINESS LOGIC

### 10.1 ActivityLogService
**Purpose**: Track all user actions for audit trail

**Key Methods**:
- `log($user, $action, $model, $modelId, $description, $changes)` - Create activity log
- `getByModel($modelName, $modelId)` - Retrieve logs for entity
- `getByUser($userId)` - Retrieve user's activity

---

### 10.2 NotificationService
**Purpose**: Create and manage CRM notifications

**Key Features**:
- Multiple notification types
- Branch-scoped delivery
- User preference management
- Email/in-app delivery

---

### 10.3 LeadTimelineService
**Purpose**: Track lead activity history

**Timeline Events**:
- Lead created
- Status changed
- Employee assigned
- Confirmation received
- Account opened
- Collection received

---

### 10.4 TicketStatusLogService
**Purpose**: Track ticket status history with timestamps

---

## 11. TESTING INFRASTRUCTURE

### 11.1 Test Structure
```
tests/
├── Feature/                 - Feature tests (integration)
├── Unit/                    - Unit tests
├── Concerns/                - Test helpers
└── TestCase.php
```

### 11.2 Testing Tools
- **Framework**: PHPUnit 11.5.50
- **Mocking**: Mockery 1.6
- **Factories**: FakerPHP 1.23
- **Debugging**: PsySH (Tinker), Collision error handler

### 11.3 Running Tests
```bash
# All tests
composer run test

# Specific test file
php artisan test tests/Feature/LeadTest.php

# With coverage
php artisan test --coverage
```

---

## 12. DEPLOYMENT & PRODUCTION

### 12.1 Build Process
```bash
# Install dependencies
composer install --no-dev

# Optimize autoloader
composer dump-autoload --optimize

# Build frontend assets
npm run build

# Run migrations
php artisan migrate --force

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 12.2 Server Requirements
- PHP-FPM 8.2+
- Nginx or Apache with URL rewriting
- MySQL/MariaDB (5.7+)
- Redis (optional, for caching/queues)
- Supervisor (for queue workers)

### 12.3 Environment Setup (.env)
```
APP_NAME=LandSurveyCRM
APP_ENV=production
APP_DEBUG=false
APP_KEY=generated_during_setup
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=land_survey_crm
DB_USERNAME=root
DB_PASSWORD=secure_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=cookie
```

---

## 13. SECURITY FEATURES

### 13.1 Authentication & Authorization
- ✅ Laravel Sanctum-based authentication
- ✅ Email verification required
- ✅ Password hashing with bcrypt
- ✅ CSRF protection on forms
- ✅ Role-based access control (RBAC)
- ✅ Policy-based authorization

### 13.2 Data Protection
- ✅ Multi-tenant branch isolation (branch_id)
- ✅ Activity logging for audit trail
- ✅ Soft deletes for data recovery
- ⚠️ Some overly permissive policies (needs fixing)
- ⚠️ Missing branch validation middleware

### 13.3 Input Validation
- Form request validation classes
- Database constraint validation
- File type validation for uploads

---

## 14. KNOWN LIMITATIONS & TODO

### 14.1 Immediate Fixes Needed
- [ ] Fix ExpensePolicy::create() - Restrict to admins
- [ ] Fix AccountPolicy::create() - Restrict to admins
- [ ] Add employee authorization to TaskPolicy::update()
- [ ] Add employee authorization to FollowupPolicy::update()
- [ ] Standardize viewAny() methods across policies
- [ ] Add branch scoping to TaskController queries
- [ ] Add branch scoping to ExpenseController queries
- [ ] Add branch scoping to FollowupController queries
- [ ] Add branch scoping to ConfirmationController queries

### 14.2 Short-term Enhancements
- [ ] Implement branch access middleware
- [ ] Add comprehensive test suite
- [ ] Add API documentation (OpenAPI/Swagger)
- [ ] Implement employee performance dashboard
- [ ] Add batch operations for bulk updates
- [ ] Implement advanced search/filtering
- [ ] Add export to Excel/CSV functionality

### 14.3 Long-term Features
- [ ] Mobile app (React Native/Flutter)
- [ ] Real-time collaboration (WebSockets)
- [ ] Advanced analytics and BI dashboards
- [ ] Third-party integrations (Stripe, Twilio, etc.)
- [ ] AI-powered lead scoring
- [ ] Automated workflow automation

---

## 15. FILE STATISTICS

### 15.1 Code Metrics
- **Controllers**: 16 main controllers
- **Models**: 20+ Eloquent models
- **Policies**: 10 authorization policies
- **Services**: 4 business logic services
- **Migrations**: 45+ database migrations
- **Views**: 30+ Blade templates
- **Tests**: PHPUnit infrastructure ready

### 15.2 Database
- **Tables**: 20+ normalized tables
- **Relationships**: Properly structured with foreign keys
- **Indexes**: Added for performance optimization

---

## 16. TROUBLESHOOTING & COMMON ISSUES

### 16.1 Database Issues
**Problem**: Migration fails
```bash
# Solution: Check database connection
php artisan migrate:reset  # Reset all migrations
php artisan migrate       # Re-run migrations
```

**Problem**: Foreign key constraint errors
```bash
# Solution: Check Doctrine DBAL is configured
composer require doctrine/dbal --dev
```

### 16.2 Authentication Issues
**Problem**: Users can't login
- Check users table has correct role values
- Verify email is verified_at is not NULL

### 16.3 Authorization Issues
**Problem**: Getting "This action is unauthorized"
- Check user's role matches policy requirements
- Verify branch_id matches resource's branch_id
- Check middleware is applied to routes

### 16.4 File Upload Issues
**Problem**: Documents won't upload
- Check `storage/app/uploads` directory exists and is writable
- Verify file type is allowed in `SurveyDocumentController`
- Check disk space availability

---

## 17. RELATED DOCUMENTATION

### 17.1 Generated Reports (In Project Root)
- **CONTROLLER_FIX_REPORT.md** - Controller audit findings
- **VIEWS_TEMPLATE.md** - View structure documentation
- **POLICY_AUDIT.md** - Policy authorization audit (in memory)
- **AUDIT_FINDINGS.md** - Database and architecture audit (in memory)

### 17.2 External References
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Tailwind CSS 4.0](https://tailwindcss.com/docs)
- [Vite](https://vitejs.dev)
- [Laravel Eloquent ORM](https://laravel.com/docs/12.x/eloquent)

---

## 18. CONTACT & SUPPORT

### 18.1 Development Team
- **Project Owner**: Jijau Software
- **Location**: Land Survey Department

### 18.2 Maintenance
For issues, bugs, or feature requests:
1. Create an issue in the project management system
2. Provide detailed reproduction steps
3. Include error logs and screenshots
4. Reference affected URLs/controllers

---

## APPENDIX A: MODEL RELATIONSHIPS DIAGRAM

```
User
├── Many Leads (created_by)
├── Many Tasks (created_by)
├── Many Expenses (created_by)
├── Many Collections (collected_by)
├── Many Notifications
├── Many Assigned Leads (assigned_employee_id)
├── Many Assigned Tickets (assigned_employee_id)
├── Many Assigned Confirmations (assigned_employee_id)
├── Many Assigned Tasks (assigned_employee_id)
├── Many Targets
├── Many Incentives
└── One Branch (belongs_to)

Branch
├── Many Users
├── Many Employees (users where role='employee')
├── One Branch Admin (users where role='branch_admin')
├── Many Leads
├── Many Tickets (through leads)
├── Many Followups
├── Many Confirmations
├── Many Tasks
├── Many Expenses
├── Many Accounts
├── Many Collections
├── Many Targets
├── Many Survey Documents
├── Many Activity Logs
└── Many Notifications

Lead
├── One Branch
├── One Assigned Employee (User)
├── One Created By (User)
├── Many Followups
├── Many Confirmations
├── Many Tickets
├── One Account
├── Many Activity Logs
└── One Lead Timeline

Ticket
├── One Lead
├── One Branch
├── One Assigned Employee (User)
├── Many Survey Documents
├── Many Ticket Status Logs
└── One Ticket Closing Form
```

---

**END OF DOCUMENT**

*Last Updated: 2026-06-22*  
*Next Review: 2026-07-22*
