# PROGRESS.md: Anzen Information System

Read `AGENTS.md` first. Update this file at the end of every session.

## How to work

- One small task per session. Do not mix layers (DB, backend, frontend) in one session.
- Plan first (list the files to create), wait for approval, then code.
- Commit after every working step.
- Always implement exception handling with Indonesian toast/notification messages.
- If a task touches an open decision (AGENTS.md section 12), stop and ask.

## Next step

> Phase 3, step 3.4: IBPR CRUD backend (Form Requests, `IbprReportService`, photo upload on private disk, multi-select 4M+1E incl. `method`, thin web/API controllers, feature tests).

## Decisions made (append only)

- PIC = division, not a person.
- One user = one role (`users.role_id`).
- IBPR uses **4M+1E** only (including `method`, multi-select 1/multiple/all hazard potentials). Temuan uses **STOP 6** only (`A, B, C, D, E, F, 2S, ENV`). Never mix them.
- Soft delete only.
- Database name: `db_she_fuji_sc2` (MySQL). Test database: `db_she_fuji_sc2_testing` (MySQL).
- UI base style & format: `Outfit`, blue `#465fff`, Indonesian UI text.
- 6 roles: `super_admin`, `foreman`, `supervisor`, `she`, `manager`, `plant_head`.
- `division_approvers` unique constraint is `(division_id, approver_role, user_id)` so PPIC (`Jupron/Wahyu`) and D55L (`Taslimah/Rita`) both remain active; UI displays `Name1/Name2`, first verifier locks the stage and shows who verified.
- Manager verifier = **Sesar Tri** only (all divisions). Other managers (`Hanang`, `Ria R`) are view-only at the manager stage.
- Plant Head verifier = **Imam S** (all divisions).
- Seeded accounts use temporary `@example.com` emails with `email_verified_at = null`.
- `users` retains Laravel starter kit columns `name` and `password` alongside Anzen columns.
- Sanctum token expiration defaults to 1440 minutes (`SANCTUM_TOKEN_EXPIRATION_MINUTES`).
- Public registration is disabled (web Fortify + API `/api/v1/register`); accounts are created by `super_admin` via Master Data Pengguna.
- Mandatory exception handling with Indonesian notification messages (`vue-sonner` mounted in every top-level layout).
- Rejection stops progression immediately and sets status `rejected` (mandatory note).
- v5 migrations approved: IBPR photos are per row; verify/print supports by day / per day / per row with PH, Manager, SHE, and Supervisor signatures.
- Temuan S/P/F scoring is filled by role **SHE**.

## Checklist

### Phase 1: Foundation (RBAC)

- [x] 1.1 Migrations, models (`$fillable`, `SoftDeletes`), seeders: `roles`, `users`, `divisions`, `division_lines`, `division_approvers` (DB: `db_she_fuji_sc2`, 6 roles, 16 divisions, 20 users, 50 approvers)
- [x] 1.2 Auth: login (`is_active` check, `last_login_at`), rate limiting (`api-login` per `email|ip`), Sanctum token expiry (`1440m`), public registration disabled, feature tests
- [x] 1.3 Policies/Gates for the 6 roles + division-scoped verification checks + role x ability test matrix (198 passed, 11 skipped)
- [x] 1.4 Manajemen Pengguna (Super Admin only): `UserService`, Form Requests, `Api\UserController`, `UserResource`, `/api/v1/users` + restore, feature tests (204 passed, 11 skipped)
- [x] 1.5 Manajemen Pengguna: Vue pages (list, create/edit modal, filters, pagination, soft delete `ConfirmModal` 3s delay, restore, toast)
- [x] 1.6 Layout: role-aware sidebar (starter-kit footer removed, active role footer added), logo links to Dashboard, `NotificationDropdown` (empty), role badge in user dropdown & Dashboard, shared `resources/js/lib/roles.ts`
- [x] 1.7 Exception handling & human-error fixes: global `bootstrap/app.php` exception responses (API + web), distinct Indonesian login errors (wrong email/password, inactive/deleted account, 429 rate limit), `<Toaster />` mounted in `AuthSimpleLayout` & `Welcome`, strict phone validation (digits/symbols only, no letters) on frontend & backend, Inertia `flashToast.ts` error/exception listeners

### Phase 2: Dashboard (dummy data)

- [x] 2.1 Page layout, blue theme, stat cards (role-aware KYT/Fire visibility, labeled as simulation data)
- [x] 2.2 Charts with hover tooltips (`apexcharts` + `vue3-apexcharts`, dark/light mode support): IBPR 4M+1E risk level, Temuan monthly trend, KYT participation, Fire readiness
- [ ] 2.3 Responsive check on phone width (manual browser verification pending due to subagent quota)

### Phase 3: IBPR

- [x] 3.1 Seeders & models: `risk_scale_items`, `risk_levels`
- [x] 3.2 Migrations + models for IBPR (schema v5, per-row photos, daily/row report & PH/Mgr/SHE/SPV verification)
- [x] 3.3 Risk scoring Service (point = S + P + F, level I-IV) + tests
- [ ] 3.4 CRUD backend (4M+1E incl. `method`, multi-select hazard potentials)
- [ ] 3.5 Verification chain Service + tests (shared SPV lock, rejection stops with mandatory note, PH/Mgr/SHE/SPV)
- [ ] 3.6 Vue pages + printable report (by day / per day / per row with signatures)

### Phase 4: Temuan

- [x] 4.1 Seeder & model: `patrol_categories` (STOP 6: A, B, C, D, E, F, 2S, ENV)
- [ ] 4.2 Migrations + models (v5 incl. `patrol_finding_verifications`)
- [ ] 4.3 CRUD backend + photo upload (before/after, private disk) + SHE fills S/P/F
- [ ] 4.4 Verification chain (shared SPV lock, rejection stops with mandatory note, PH/Mgr/SHE/SPV)
- [ ] 4.5 Vue pages

### Phase 5: Fire Equipment

- [ ] 5.1 Migrations + models (incl. floor plan tables)
- [ ] 5.2 CRUD APAR / Hydrant Box / Hydrant Pump / Alarm System
- [ ] 5.3 Floor plan view (`pos_x`, `pos_y` as percent)

### Phase 6: KYT

- [ ] 6.1 Upload + import (needs Google Form sample)
- [ ] 6.2 Dedupe by NIK (`is_latest`)
- [ ] 6.3 Vue pages

### Later

- [ ] Klinik
- [ ] APD

## Session log

| Date       | Done                                                                                                                                                                                                                                                                                                                                                                                                                     | Next                      |
| ---------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------- |
| 2026-12-29 | Restyled Vue views (`Outfit`, blue `#465fff`, Indonesian UI, `ComponentCard`, `PageBreadcrumb`, `ConfirmModal`, `NotificationDropdown`)                                                                                                                                                                                                                                                                                  | Phase 1, step 1.1         |
| 2026-12-29 | Phase 1.1 complete: DB renamed to `db_she_fuji_sc2`, `ApproverRole` enum, 5 migrations, 4 new models + `User` updated, `RoleSeeder` (6 roles), `DivisionSeeder` (16 divisions, shared SPVs `Jupron/Wahyu` & `Taslimah/Rita`, manager `Sesar Tri`, plant_head `Imam S`), `migrate:fresh --seed` verified, `AGENTS.md` & `PROGRESS.md` updated                                                                             | Phase 1, step 1.2         |
| 2026-12-29 | Phase 1.2 complete: `config/sanctum.php` (1440m expiry), `AuthService`, `ApiLoginRequest`, `UserResource`, `api-login` rate limiter, `is_active` & `last_login_at` checks, public registration disabled (web + API), MySQL test DB `db_she_fuji_sc2_testing`, `ApiAuthenticationTest`                                                                                                                                    | Phase 1, step 1.3         |
| 2026-12-29 | Phase 1.3 complete: `RoleName` enum, `UserPolicy`, `VerificationPolicy`, Gates in `AppServiceProvider`, `RolePolicyMatrixTest` (198 passed, 11 skipped)                                                                                                                                                                                                                                                                  | Phase 1, step 1.4         |
| 2026-12-29 | Phase 1.4 complete: `UserService`, `StoreUserRequest`, `UpdateUserRequest`, `Api\UserController`, `/api/v1/users` + restore, `UserManagementApiTest` (204 passed, 11 skipped)                                                                                                                                                                                                                                            | Phase 1, step 1.5         |
| 2026-12-29 | Phase 1.5 complete: web `UserController`, `routes/web.php`, `HandleInertiaRequests` abilities, `resources/js/pages/users/Index.vue`, `UserFormModal.vue`, sidebar link, `UserManagementWebTest`, removed all `tailadmin` comments                                                                                                                                                                                        | Phase 1, step 1.6         |
| 2026-12-29 | Phase 1.6 complete: shared `resources/js/lib/roles.ts`, removed starter-kit footer links from `AppSidebar.vue` & added active role footer, showed role badge in `UserInfo.vue`/`UserMenuContent.vue`, added role/division & conditional `Manajemen Pengguna` quick link to `Dashboard.vue`.                                                                                                                              | Phase 2, step 2.1         |
| 2026-12-29 | Phase 2.1 & 2.2 complete: installed `apexcharts` & `vue3-apexcharts`, added `dashboardDummy.ts`, `StatCard`, `FindingsTrendChart`, `IbprRiskChart`, `KytParticipationChart`, `FireEquipmentChart`, updated `Dashboard.vue` & `app.css`.                                                                                                                                                                                  | Phase 1.7 + Phase 3.1/4.1 |
| 2026-12-30 | Phase 1.7, 3.1 & 4.1 complete: updated `AGENTS.md`/`PROGRESS.md` with exception-handling rule & decisions, fixed phone validation (no letters), added global Indonesian exception handling + `<Toaster />` on all layouts + login error notifications (wrong email/password, inactive, deleted, 429), added `risk_levels`, `risk_scale_items`, and `patrol_categories` (STOP 6: A-F, 2S, ENV) migrations/models/seeders. | Phase 3, step 3.2         |
| 2026-12-30 | Phase 3.2 complete: added `ControlType`, `VerificationStage`, `VerificationStatus`, `IbprReportStatus`, `PhotoPhase` enums; v5 migrations & models for `ibpr_reports` (multi-select 4M+1E `hazard_factors`, `report_date`, `repair_pic_division_id`, rejection note), `ibpr_report_photos`, `ibpr_report_verifications`; `IbprSchemaTest` passed. | Phase 3, step 3.3 |
| 2026-12-30 | Phase 3.3 complete: `RiskScoringService` (validates S/P/F against `risk_scale_items` dynamically for `ibpr`/`patrol`, computes `risk_point` & resolves `RiskLevel` server-side) + `RiskScoringServiceTest`. | Phase 3, step 3.4 |
