# Clubs Feature – Code Index and Deep Dive (2025-10-10)

This document maps and explains all Club-related code in this repository: data models, migrations, controllers, routes, views, and the front-end flow. It also calls out important edge cases and follow-ups.

## Overview

Clubs are student communities users can browse and join. The UI uses a rich static layout bundled in `club/club.html`, while Laravel injects real club data and wires join/withdraw actions. Admins manage clubs and review applications.

Key pillars:
- Data: `Club`, `ClubMembership`, `ClubApplication`, `ClubApplicationEvent`
- User flow: List/Detail (static layout) -> Apply -> Pending -> Approved (membership)
- Admin flow: Review applications -> Approve/Reject; CRUD Clubs


## Data Models

- app/Models/Club.php
  - fillable: name, slug, short_description, description, logo_image, cover_image, faculty_name, president_user_id, faculty_advisor_user_id, is_active, events_json, gallery_json
  - casts: is_active boolean, events_json array, gallery_json array
  - boot: auto-unique slug from name
  - relations: president(), facultyAdvisor(), memberships(), applications()
  - helpers: hasPendingApplicationFor(userId), isMember(userId)

- app/Models/ClubMembership.php
  - fillable: club_id, user_id, role, status
  - relations: club(), user()

- app/Models/ClubApplication.php
  - fillable: club_id, user_id, name_snapshot, motivation, participation_choice, whatsapp_opt_in, status, processed_by, processed_at, withdrawn_at
  - casts: processed_at datetime, withdrawn_at datetime
  - relations: club(), user(), processor()
  - accessors/scopes: getCanParticipateAttribute() returns participation_choice; scopes pending(), approved(), rejected(), activePending()

- app/Models/ClubApplicationEvent.php
  - For event/audit trail; timestamps disabled (manual created_at)
  - fillable: application_id, type, actor_id, meta, created_at
  - casts: meta array, created_at datetime
  - relations: application(), actor()


## Database Schema (Migrations)

- database/migrations/2025_08_14_150000_create_clubs_table.php
  - Core club fields incl. president/faculty advisor FKs and is_active

- database/migrations/2025_08_14_150100_create_club_memberships_table.php
  - club_id, user_id, role (default member), status (default active), unique(club_id,user_id)

- database/migrations/2025_08_14_150200_create_club_applications_table.php
  - club_id, user_id, name_snapshot, motivation, can_participate (string, 10), whatsapp_opt_in, status, processed_by, processed_at
  - indexes: (club_id,status), (user_id,club_id)

- database/migrations/2025_08_14_171000_add_participation_and_whatsapp_fields_to_club_applications_table.php
  - Adds boolean can_participate and whatsapp_opt_in if missing (guarded by Schema::hasColumn)

- database/migrations/2025_08_14_172000_add_participation_choice_to_club_applications_table.php
  - Adds participation_choice (string 10) if missing. Current code reads/writes this field.

- database/migrations/2025_08_14_180000_add_withdrawal_and_events_to_club_applications.php
  - Adds withdrawn_at (nullable timestamp) for user-driven withdrawal

- database/migrations/2025_10_09_150500_add_faculty_name_to_clubs_table.php
  - Adds faculty_name to clubs

- database/migrations/2025_10_10_120000_add_events_gallery_to_clubs_table.php
  - Adds events_json, gallery_json to clubs

Notes on column coexistence:
- The earliest applications migration created can_participate as string(10). Later, a migration attempts to add boolean can_participate but is guarded by hasColumn, so no conflict on fresh DBs created with the initial schema. The code now uses participation_choice; see “Known inconsistencies” below.


## Controllers

- app/Http/Controllers/ClubController.php
  - index(): Loads all active clubs, builds an array shape for the static UI, and renders `resources/views/clubs/static.blade.php`. Injects pending/joined state for logged-in user.
  - show($slug): Same as index but sets selected club key to the slug and renders the same static view.
  - memberships(): Lists user’s active memberships (requires auth), view: `clubs/memberships.blade.php`.
  - status(Request): Returns JSON mapping slug => { requested, applicationId, joined } for polling by the UI.

- app/Http/Controllers/ClubApplicationController.php
  - store(Request, $slug): Validates and creates a new pending application. Rejects if user banned, already member, or already pending. Accepts: motivation (optional), can_participate (yes|no|maybe), whatsapp_opt_in (bool). Writes to participation_choice.
  - withdraw(Request, ClubApplication $application): Owner-only withdrawal for pending apps.
  - withdrawBySlug(Request, $slug): Withdraw latest pending app by club slug for the current user (no ID needed). Helpful for optimistic UI.

- app/Http/Controllers/ClubApplicationAdminController.php
  - index(Request): Paginated applications with filter tabs (pending/approved/rejected/withdrawn) + counts.
  - approve(ClubApplication): Transactionally marks approved, creates ClubMembership if missing, and dispatches a Notification.
  - reject(ClubApplication, Request): Marks rejected and dispatches a Notification.

- app/Http/Controllers/AdminClubController.php
  - index(): Paginated club list view.
  - create(): Show create form.
  - store(Request): Validates, uploads images to public disk, stores gallery_json and events_json arrays; sets is_active.
  - edit(Club): Show edit form with previews.
  - update(Request, Club): Validates, handles optional image updates and gallery additions, updates events_json, is_active.
  - destroy(Club): Deletes the club (cascade deletes memberships/applications via FKs where applicable).


## Routes (names and middleware)

Defined in routes/web.php.

User (auth + nonadmin):
- GET /clubs -> ClubController@index (clubs.index)
- GET /club -> redirect to /clubs
- GET /clubs/memberships -> ClubController@memberships (clubs.memberships)
- GET /clubs/{slug} -> ClubController@show (clubs.show)
- POST /clubs/{slug}/apply -> ClubApplicationController@store (clubs.apply)
- POST /club-applications/{application}/withdraw -> ClubApplicationController@withdraw (clubs.applications.withdraw)
- POST /clubs/{slug}/withdraw -> ClubApplicationController@withdrawBySlug (clubs.withdrawBySlug)
- GET /clubs/status -> ClubController@status (clubs.status)

Admin (auth + admin):
- GET /admin/club-applications -> ClubApplicationAdminController@index (admin.clubs.applications.index)
- POST /admin/club-applications/{application}/approve -> ...approve (admin.clubs.applications.approve)
- POST /admin/club-applications/{application}/reject -> ...reject (admin.clubs.applications.reject)
- Clubs CRUD:
  - GET /admin/clubs -> AdminClubController@index (admin.clubs.index)
  - GET /admin/clubs/create -> ...create (admin.clubs.create)
  - POST /admin/clubs -> ...store (admin.clubs.store)
  - GET /admin/clubs/{club}/edit -> ...edit (admin.clubs.edit)
  - PUT /admin/clubs/{club} -> ...update (admin.clubs.update)
  - DELETE /admin/clubs/{club} -> ...destroy (admin.clubs.destroy)


## Views (Blade)

User-facing:
- resources/views/clubs/static.blade.php
  - Core hybrid UI. Pulls raw HTML/CSS from `club/club.html` and injects into the app shell.
  - Server injects DB data via `<script type="application/json" id="db-clubs-json">` and `window.__DB_SELECTED__`.
  - JS replaces the static `clubs` array with DB data, updates the right-hand list, and sets selected club.
  - Join/Withdraw button behavior:
    - Uses optimistic UI; immediately flips state.
    - POST /clubs/{slug}/apply (JSON body) and POST /clubs/{slug}/withdraw (CSRF token header).
    - Falls back to ID-based withdraw if needed.
    - Polls GET /clubs/status to reflect approvals (every 5s, capped at ~1 min).
  - Ensures orbit avatars render with placeholders; fixes scroll and search behavior.

- resources/views/clubs/memberships.blade.php
  - Simple grid listing the clubs the user is a member of (active only).

- resources/views/clubs/index.blade.php
  - Legacy/simple index card grid. Not currently wired from the controller; `index()` renders `clubs.static` instead. Retained as alternative layout.

- resources/views/clubs/show.blade.php
  - A dynamic club detail page with a modal join form. Also not currently used; `show()` renders `clubs.static`.

Admin:
- resources/views/admin/clubs/index.blade.php – Club list (name, slug, faculty, active) + actions
- resources/views/admin/clubs/create.blade.php – Create form with events and gallery uploader
- resources/views/admin/clubs/edit.blade.php – Edit form with image previews and events/gallery maintenance
- resources/views/admin/clubs/applications.blade.php – Applications review table with Approve/Reject buttons

Backups/placeholders:
- resources/views/clubs/_apply_form_backup.blade.php – Saved join form UI
- resources/views/clubs/show_placeholder.blade.php – Placeholder detail (admin layout)

Static template source:
- club/club.html – Static layout and scripting the app embeds/overrides in `clubs.static`


## Front-end data shapes (contract)

Clubs array injected into the static UI (per item):
- key: string (slug)
- type: array<string> (tags; currently a placeholder ['art'])
- emoji: string (placeholder star)
- name: string
- faculty: string – "Faculty Coordinator: {name|N/A}"
- img: string (logo_image or cover_image)
- images: array<string> (gallery_json or [cover, logo] if available)
- desc: string (short_description or stripped description)
- who: string (description or short_description)
- events: array<string>
- applicationId: number|null
- requested: boolean – pending application exists for user
- joined: boolean – user is a member

Status payload from GET /clubs/status:
- { statuses: { [slug: string]: { requested: boolean, applicationId: number|null, joined: boolean } } }


## Edge cases and behavior notes

- Optimistic apply/withdraw: UI flips immediately; on backend failure the state reverts and a toast shows an error.
- Race between apply and withdraw: withdraw-by-slug retries up to twice with 250ms delay if server returns 404 (application not found yet).
- Logged-out users clicking Join are redirected to login.
- Membership approval creates a ClubMembership if missing; idempotent via firstOrCreate.
- Admin Applications list filters out withdrawn from "pending" by checking withdrawn_at is null.


## Known inconsistencies / risks

- can_participate vs participation_choice:
  - The initial create migration added can_participate as string(10); a later migration conditionally adds a boolean can_participate, and another adds participation_choice string.
  - The model writes to participation_choice and exposes getCanParticipateAttribute() for legacy templates.
  - Risk: DBs created at different times may carry both can_participate (string or boolean) and participation_choice. Application code consistently uses participation_choice, so functionally OK, but the redundant column is confusing.
  - Recommendation: Plan a cleanup migration to remove/rename legacy can_participate, keeping only participation_choice. Update any analytics/exports accordingly.

- Static vs dynamic views:
  - `clubs/index.blade.php` and `clubs/show.blade.php` are unused in current routing (both endpoints render `clubs.static`). Keep them if you plan to switch to a fully dynamic Blade approach later; otherwise mark as deprecated or remove to reduce confusion.

- Throttling:
  - Apply/withdraw endpoints aren’t explicitly throttled. Consider adding rate limits to avoid spam (e.g., throttle:10,1 in non-production relaxed).

- Media paths:
  - Admin uses Storage::disk('public'). Ensure `php artisan storage:link` has been run and `filesystems.php` is correctly configured.

- Notifications dependency:
  - Admin approval/rejection references App\Models\Notification. Ensure the model/table exists and users can see these notifications.


## How to verify end-to-end (manual smoke)

1) As admin:
- Create 2-3 clubs (active) with logos/covers, add a few Events and Gallery images.
- Confirm they appear on Admin Clubs index and are sorted by name.

2) As student (non-admin):
- Visit /clubs: right panel lists active clubs. Selecting a club should render details. Join button should reflect request/joined state.
- Click Join: button switches to Withdraw immediately; a toast shows "Application submitted" upon success.
- Refresh: the request state persists. After admin approves, status polling should flip button to Joined (disabled).

3) Admin reviews:
- Visit /admin/club-applications (Pending tab). Approve one, reject another. Confirm Notifications created and membership is added on approve.


## File map (quick reference)

- Models: app/Models/Club.php, ClubMembership.php, ClubApplication.php, ClubApplicationEvent.php
- Controllers: app/Http/Controllers/ClubController.php, ClubApplicationController.php, ClubApplicationAdminController.php, AdminClubController.php
- Migrations: database/migrations/*club*.php (see list above)
- Views (user): resources/views/clubs/static.blade.php, memberships.blade.php, index.blade.php, show.blade.php, _apply_form_backup.blade.php, show_placeholder.blade.php
- Views (admin): resources/views/admin/clubs/*.blade.php
- Static template: club/club.html
- Routes: routes/web.php (search for "Club" sections)


## Suggested next steps

- Schema cleanup: remove legacy `can_participate` column in favor of `participation_choice` only.
- Tests: add feature tests for apply/withdraw flows and admin approval path.
- Throttling: add rate limiter middleware on apply/withdraw endpoints.
- UX: optionally expose a user-facing Applications page that lists own pending/withdrawn/processed applications with statuses.
