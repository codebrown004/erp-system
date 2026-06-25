# Organization Module

The Organization module is the first production slice of the ERP platform. It establishes the multi-company and multi-branch structure used by HR, payroll, procurement, inventory, sales, accounting, projects, assets, workflow, reports, and audit modules.

## Implemented

- UUID-backed organization tables: companies, branches, departments, divisions, business units, cost centers, warehouses, and locations.
- Soft deletes, foreign keys, unique tenant-scoped codes, indexes, and an `organization_structure_summary` database view.
- Eloquent models with relationships and factories.
- `OrganizationOnboardingService` for transactional company onboarding.
- RBAC permissions through Spatie Laravel Permission.
- Company activity logging through Spatie Activity Log.
- Sanctum-protected API endpoints under `/api/v1/companies`.
- Livewire organization workspace under `/organization`.
- Feature tests for onboarding and API authorization.

## Seed Account

After running `php artisan migrate:fresh --seed`, sign in with:

- Email: `admin@example.com`
- Password: `password`

## Module Pattern

Future ERP modules should follow the same shape:

1. Database schema with tenant/company scope, foreign keys, indexes, soft deletes, and audit-sensitive columns.
2. Models with relationships, factories, seeders, policies, validation requests, API resources, services, Livewire screens, and tests.
3. Business logic in services or actions, not controllers or Livewire views.
4. Route access controlled by policies and named permissions.
