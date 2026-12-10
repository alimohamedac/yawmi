<!-- الصق الملف ده كله في أي أداة برمجة (Claude Code / Cursor / Codex) وهي شغالة جوه مشروع لارافيل. -->

# Task: finish the Laravel side of the "Yawmi Office" screen

You are working inside an existing Laravel application called **Yawmi**. A pixel-art office
front-end is already built and working. Your job is only the Laravel half: a `tasks` table,
an `office` endpoint that feeds the front-end, and the auth wiring. Do not redesign or
rewrite the front-end.

## What already exists

A static folder (drop it into the project first if it is not there yet):

```
resources/views/office/index.blade.php   <- copy of index.html, links still point to ./styles.css and ./app.js
public/vendor/office/styles.css
public/vendor/office/app.js
public/vendor/office/mock-data.js        <- dev-only mock, must NOT be used in production
api-response.example.json                <- the exact JSON shape the front-end expects
LARAVEL-NOTES.md                         <- the full integration notes, read it
```

The front-end is plain HTML/CSS/JS. No build step, no framework, no CDN, no npm packages.
It renders a top-down pixel office: eight workers, ten desks, a lounge with a ping-pong and
a pool table, and a meeting room. A worker with a `working` task sits at their desk and
animates; a worker with no task walks to the lounge and idles or plays. Everything is in
Arabic, RTL.

## How the front-end gets data

`app.js` reads `window.YAWMY_CONFIG.endpoint`. If it is set it polls that URL every
`pollMs` milliseconds and re-renders from the JSON. If it is null it falls back to
`window.YAWMY_DATA` from `mock-data.js`.

So the endpoint is the whole contract. Read `api-response.example.json` before writing any
PHP — it is the source of truth for field names, types and nullability.

## What you must build

1. **Migrations + models**

   - `workers` table: `name`, `role`, `role_key`, `desk_index` (nullable tinyint), `shirt`,
     `pants`, `skin`, `hair` (7-char hex strings), `idle_line`, `work_line`, timestamps.
   - `tasks` table: `title`, `kind` (`agent|self`), `role_key` (nullable), `source`
     (`telegram|whatsapp|manual`), `status` (`waiting|working|done`),
     `assignment` (`auto|manual`), `worker_id` (nullable FK -> workers, nullOnDelete),
     `progress` (float 0..1), `duration` (nullable int, seconds), `note` (nullable text),
     `done_at` (nullable timestamp), timestamps.
   - Eloquent models `Worker` and `Task` with the fillable fields and the `Task::worker()`
     and `Worker::tasks()` relations.
   - A seeder that inserts the eight workers from `api-response.example.json` (names,
     roles, `role_key`s and `desk_index` 0..7, leaving desks 8 and 9 empty) and the ten
     example tasks.

2. **`GET /api/office`**

   Returns exactly the object in `api-response.example.json`:

   - `version` (int), `generated_at` (ISO 8601), `owner` (`id`, `name`, `initials`, `color`),
   - `workers[]` — each `id` must be the string `"w{id}"`, and `desk_index` must be the
     integer 0..9 or `null`,
   - `tasks[]` — each `id` must be the string `"t{id}"`, and `assignee` must be `"w{id}"` or
     `null`.

   Use `JSON_UNESCAPED_UNICODE` so the Arabic comes back readable. Do not wrap the object in
   a `data` key — the front-end reads the top level directly.

3. **Auth wiring**

   - The office page (`/office`) must sit behind `auth` middleware.
   - `GET /api/office` must also require authentication. Use Sanctum if it is already
     installed; otherwise a simple token guard is fine, but the token must not be hardcoded
     in the Blade view.
   - The Blade view must print the token into
     `<meta name="office-token" content="...">` — `app.js` reads that meta tag name from
     `YAWMY_CONFIG.tokenMeta`.

4. **Blade view**

   - Move `index.html` to `resources/views/office/index.blade.php`.
   - Replace the CSS/JS tags with `{{ asset('vendor/office/styles.css') }}` and
     `{{ asset('vendor/office/app.js') }}`.
   - Delete the `<script src="mock-data.js">` tag.
   - Add, before `app.js`:

     ```blade
     <script>
       window.YAWMY_CONFIG = {
         endpoint: "{{ url('/api/office') }}",
         pollMs: 6000,
         tokenMeta: "office-token"
       };
     </script>
     <meta name="office-token" content="{{ $officeToken ?? '' }}">
     ```

5. **Write endpoints (stretch, only if the above works)**

   - `POST /api/office/tasks` — create a task. Body: `title` (required, max 70 chars),
     `kind` (`agent|self`), `worker_id` (nullable). If `worker_id` is present set
     `assignment = manual` and `assignee = worker_id`, else `assignment = auto` and
     `assignee = null`. New tasks start as `waiting`.
   - `PATCH /api/office/tasks/{task}` — update `status`, `progress` or `assignee`.
   - Both must return the updated task in the same shape the index uses.

## Rules

- Do not change `app.js`, `styles.css` or the JSON field names. If something in the
  front-end looks wrong, report it instead of editing it.
- Do not add npm, Vite, Tailwind or any build step. The files are served from `public/`.
- Do not add a `data` wrapper to the JSON.
- Keep the Arabic strings exactly as they are in the example file.
- Every id crossing the wire is a prefixed string (`w1`, `t14`), never a bare integer.

## How to run it (Laragon on Windows)

1. Put the project in `C:\laragon\www\yawmi`.
2. Start Laragon (Apache + MySQL), then in the project folder:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```
3. Set `APP_URL=http://yawmi.test` in `.env` and let Laragon map the pretty URL
   (Menu > Apache > sites-enabled), or just use `http://localhost/yawmi/public`.
4. Visit `/office`, sign in, and the office should load with the seeded workers.
5. Check `http://yawmi.test/api/office` directly in a browser or with
   `curl -H "Accept: application/json" http://yawmi.test/api/office` — you should get the
   same JSON shape as `api-response.example.json`.

## How to verify

- `php artisan migrate:fresh --seed` runs clean.
- `GET /api/office` returns valid JSON with no `data` wrapper, all eight workers, all ten
  tasks, Arabic not escaped.
- Loading `/office` shows the pixel office with workers at desks and a few in the lounge,
  the three counters at the top filled in, and the task shelf on the right populated.
- A worker whose task has `status = working` is sitting at a desk and animating; a worker
  with no task is in the lounge.
- No console errors in the browser.
- The page works after a hard refresh (no 404 on `vendor/office/*`).

## Report back with

- The files you created or changed, with paths.
- The exact output of `curl` against `/api/office` (first 40 lines is enough).
- Anything in the front-end you had to work around, and anything you could not finish.
