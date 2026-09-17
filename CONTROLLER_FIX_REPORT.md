# Controller Fix Report

## BranchController
- Creates a branch admin as a `User` with `role = 'branch_admin'`.
- Stores branch admin linkage in `branches.branch_admin_id`.
- Updates the admin user's `branch_id` after branch creation.
- Cleans branch admin reassignment and branch deletion logic.

## LeadController
- Applies role-based lead visibility:
  - Branch Admin sees leads for their branch.
  - Employee sees only leads assigned to them.
- Filters employee lists by branch when creating or editing leads.
- Validates assigned employee belongs to the selected branch.

## DashboardController
- Differentiates dashboards for super admin, branch admin, and employee.
- Uses `assigned_employee_id` and branch-level filters to restrict employee views.

## General
- Controllers now use `User::where('role', 'employee')` for employee lists.
- Branch-based filtering is enforced consistently in lead, ticket, task, expense, and report controllers.
