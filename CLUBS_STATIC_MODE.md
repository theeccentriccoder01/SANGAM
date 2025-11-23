# Clubs Static Mode

The Clubs pages are temporarily switched to a static, hardcoded design sourced from `club/club.html`.

- Routes affected: `GET /clubs`, `GET /clubs/{slug}` now render `resources/views/clubs/static.blade.php`.
- The static Blade view reads and inlines the original `club/club.html` file (styles + body) for a pixel-accurate result.
- Existing application logic (controllers, models, apply/withdraw endpoints) remains intact but is not wired into the static UI.

## Re-enabling the dynamic apply form UI later
- The full Join Club apply form UI has been preserved at:
  - `resources/views/clubs/_apply_form_backup.blade.php`
- When ready, integrate this partial back into the Clubs UI and restore `ClubController@index`/`show` to return the dynamic views (e.g., `clubs.index` / `clubs.show`).

## How it works
- `resources/views/clubs/static.blade.php` loads `club/club.html` using PHP and injects its `<style>` into the head and its `<body>` content into the page body.
- This ensures no Laravel styles interfere and the static design runs with its own JS and CSS.

## Rollback
- Edit `app/Http/Controllers/ClubController.php` and replace `return view('clubs.static')` with the original dynamic views:
  - `index()` → `return view('clubs.index', compact('clubs'));`
  - `show()`   → `return view('clubs.show', compact(/* vars */));`

Keep this document updated as the Clubs feature evolves.
