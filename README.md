# Naam Tamilar Katchi (NTK) — Website + CMS

Laravel 12 · MySQL · plain CSS/JS (no Node build needed).

## Run locally (XAMPP)
- Website: http://localhost/ntk/public
- Admin CMS: http://localhost/ntk/public/admin
- Default admin: `admin@ntk.local` / `ChangeMe@2026` — **change it right away** (Admin → Change Password).
  You can also set `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` before seeding.

Alternative: `php artisan serve` → http://127.0.0.1:8000

## First-time setup on a new machine/server
```
composer install
cp .env.example .env && php artisan key:generate   # then set DB_* in .env
php artisan migrate --seed
php artisan storage:link
```
On a live server point the domain's document root at the `public/` folder, and set
`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`.

## How the public site works
- **Tamil first**, with an EN / தமிழ் switch and an அ+ bigger-text button in the header.
- **Home = a road.** Scroll down and the road draws itself; the election-symbol marker travels to each
  topic stop. Each stop shows that topic's video (tap ▶ to play full screen), photos and schemes.
- **Topic pages** (`/topic/agriculture` …) gather all videos, schemes and photos of one topic.
- **Every scheme has Watch / Listen / Read / Share.** Listen plays the uploaded MP3, or the phone reads the
  text aloud. Read opens the uploaded PDF. Share opens WhatsApp.
- **"I am…" filters** (farmer, woman, student…) show the schemes made for that person.
- Mobile gets a bottom tab bar (Home, Videos, Schemes, Join).

Logo and election symbol are bundled in `public/images/` and can be replaced in Admin → Site Settings.

## What the CMS manages
| Section | Purpose |
|---|---|
| Schemes | Tamil + English title, summary, benefits and details; who it is for; cover image; YouTube video; PDF; MP3 |
| Scheme Categories (topics) | Name, icon (picked from a set), order — order sets the colour and the stop number on the road |
| Videos & Speeches | Paste any YouTube link. Type = *Scheme Explanation* or *Speech*; topic; "solutions discussed" |
| Gallery + Albums | Bulk photo upload (keep each batch under 40 MB), by album, topic and scheme |
| CMS Pages | Any page (About, Manifesto…) at `/p/slug`, optionally in the main menu |
| Leaders | Coordinators; the lowest "order" is featured as chief |
| Messages & Joins | Submissions from the Contact and Join forms |
| Site Settings | Logo, election symbol + name, headline, taglines, contact details, WhatsApp, social links |

Note: scheme/page rich text is rendered as HTML — only give admin accounts to trusted people.

## User access control (Admin → Access control)

- **Super admin** (tick "Super admin" on a user): full access to everything. At least one active super admin always remains; you cannot delete or disable yourself.
- **Roles** (Roles & Permissions): a grid of modules × View / Add / Edit / Delete. Starter roles: *Content Editor*, *Media Team*, *Volunteer Desk*, *Viewer* (`php artisan db:seed --class=RoleSeeder` re-creates any that are missing).
- **Users**: give each person one role, or untick *Account active* to block sign-in without deleting them. A user with no role cannot sign in.
- Every admin route is checked by `App\Http\Middleware\EnsureAdmin` against `App\Support\Access`; menus and buttons a role cannot use are hidden (`@allowed('module.action')`).
- Nobody can hand out more than they have: a non-super user can only assign roles / tick permissions they hold themselves, cannot edit their own role, and cannot touch super admins.
- **Activity log**: sign-ins (including failed and blocked ones), every add/edit/delete, and refused access attempts, with user, section, item and IP.
- Passwords pasted in from online "bcrypt generators" (`$2a$` / `$2b$`) are accepted once and upgraded automatically on the next sign-in.
