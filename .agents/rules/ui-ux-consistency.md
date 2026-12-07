---
description: UI/UX consistency rules for Student Academic Planner
alwaysApply: true
---

# UI/UX Consistency Rule

For every UI task in this repository:

## Scope — dashboard vs landing page
- **These rules apply to the dashboard and application shell** (mahasiswa, dosen, admin) and other in-app pages, including the login flow.
- **The public landing page is explicitly excluded.** Do not apply the dashboard visual direction, application-shell layout, sidebar rules, calendar-dominance rule, or dashboard fidelity checklist to the landing page.
- For any landing page work, read `docs/LANDING_PAGE.md` in full and inspect `docs/reference/landing-reference.png`. That document and image are the visual source of truth **for the landing page only**.
- `docs/SYSTEM_REQUIREMENTS.md` stays the feature source of truth, and the security and boundary rules in `AGENTS.md` apply to every page, including the landing page.
- Do not delete or weaken any existing dashboard rule below; this section only limits where those rules apply.

## Visual direction
- The approved visual direction **for the dashboard and in-app pages** preserves the **Student Academic Planner** identity (Navy `#201F31`, Lime `#DAF17C`, Off-white `#F8F8F8`, pastel accents, Plus Jakarta Sans) inspired by `docs/reference/eduplex-dashboard.png` and Tahap 2–3 Hero/Stat-Card refinements, with **Light Mode and Dark Mode as official supported modes**.
- **Match the visual craft without copying reference content** (never copy names, ratings, prices, "Go Premium", "Download mobile app", course titles, or hour counts). Use real application data per the mapping in `docs/DESIGN_SYSTEM.md`.
- The theme is **not** purple-neon / glassmorphism / gradient-heavy / flat admin gray. Light and Dark are both first-class modes that preserve the same SAP identity.
- Core look (both modes, via semantic tokens in `resources/css/app.css`): clean page surface `--color-surface` (`#F8F8F8` light / `#12121C` dark) with page padding (no outer `--color-canvas` / `--color-frame` floating frame), floating navy sidebar `--color-sidebar` (`#201F31` / `#161622`, `rounded-panel`), lime `--color-primary` (`#DAF17C`) active/CTA, `--color-card` surfaces (`rounded-card`) with subtle shadow in Light Mode and subtle ring in Dark Mode, pill primary buttons/chips, consistent `rounded-control` inputs/secondary controls.
- **Theme mode rules:** use semantic design tokens (CSS custom properties) for all UI colors/states. Do not hardcode hex colors or use `hover:bg-white` in components. Dark mode uses `data-theme="dark"` and Tailwind custom variant `dark:` only as needed; prefer semantic tokens. Respect system preference on first load, persist explicit choice in `localStorage` key `sap_theme`, and avoid FOUC (including on `auth/login.blade.php`).
- Keep Plus Jakarta Sans. Do not add a second font family.

## Global layout (dashboard only)
- One application shell for Mahasiswa, Dosen, and Admin: left floating navy sidebar + main area (no filled topbar) + right panel on the dashboard.
- Do not rebuild the shell per page/role. Reuse `components.app-layout`, `components.sidebar`, `components.topbar`.
- Do not apply this shell rule to the landing page.

## Calendar
- The academic calendar is the most important component on the Mahasiswa, Dosen, and Admin dashboards.
- It must occupy the largest visual area of the main content. It is not a small decorative widget.
- Support month view, week view, and agenda/list view (agenda/list preferred on mobile).
- Provide both a Calendar View and a Timeline View where the design calls for it.
- Visually distinguish agenda types by color and icon/shape: Tugas, UTS, UAS, Jadwal Kuliah, Agenda Akademik, Pengumuman. Do not rely on color alone.
- Task events must distinguish `dipublikasikan_pada` (publication) and `deadline` as two different markers. Never merge or confuse them. A published announcement date is not a deadline.

## Dashboard hierarchy
- Greeting: `Selamat pagi/siang/sore/malam, [Nama Lengkap] 👋` (wave emoji only here) plus active period context.
- Hero Banner per role is allowed and kept: it must show real greeting/identity/academic context, role-appropriate local illustration, and a real working CTA. It must remain readable in Light and Dark Mode.
- Summary stat cards: exactly **4 cards** in the main summary row — **1 anchor card (navy)** + **3 secondary cards**. Use real numbers only; never invent statistics.
- Large calendar in the main area; mini calendar in the right panel as a navigator of the main calendar (not a second calendar).
- Right panel: notifications, nearest deadlines, upcoming exams, important agenda — all from real data.

## Components and consistency
- Reuse existing Blade components before creating new ones.
- Use one icon library consistently (no mixed icon sets, no decorative emoji except the greeting wave).
- Keep naming and visual treatment consistent across roles: same component = same structure/radius/shadow/states.
- **Hero Banner:** use `x-dashboard-hero` with local **WebP** role assets (`public/images/dashboard/hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp` — do not replace with SVG). Keep height compact (`min-h-[136px] sm:min-h-[172px]`), eager loading with `fetchpriority="high"`, accessible `alt`, and high-contrast scrim in Light and Dark Mode.
- **Stat Card:** use `x-stat-card`. Anchor variant is the single navy emphasis card; secondary cards use clean card + pastel tile styling without decorative stripes or blur circles. Keep hover/focus/contrast consistent.
- **Pagination, Loading, Dialog:** use `vendor/pagination/tailwind.blade.php` for pagination, `<x-loading-spinner>` for reduced-motion-safe loading indicators, and native `<dialog class="ui-dialog">` (centered, scrollable, dark-mode backdrop) for modals.
- Do not create fake buttons, filters, or actions. If not connected, mark inactive or implement it properly.
- No dummy data shown as real. Seed/demo data must be labeled.

## Quality bar
- Accessible: WCAG AA contrast, keyboard focus, form labels, non-color status cues. Theme toggle must have accessible name/state and keyboard support.
- Responsive: desktop, tablet, mobile — calendar becomes agenda/list on small screens. Check 1440px and 390px at minimum.
- Light/Dark: both modes must remain readable for text, badges, charts, calendar, forms, modals, and notifications.
- **Performance:** CSS-first for visuals/hover/entrance; JS only for real state (calendar, dropdown, modal, theme toggle). No new animation/chart/UI libraries without approval. Respect `prefers-reduced-motion`. Do not lazy-load above-the-fold media; lazy-load below-the-fold media. Keep page weight lean (no heavy video backgrounds, no large unoptimized images, no blocking scripts).
- Do not invent dates, agenda items, grades, or statuses. Use real data or explicit empty states.

## Design fidelity checklist (run before finishing a dashboard UI task)
- [ ] Preserves SAP visual identity (color/radius/shadow/spacing/type) across dashboard and management views.
- [ ] Works in both Light Mode and Dark Mode (tokens, contrast, focus, badges, tables, charts, calendar, dialogs, login).
- [ ] Clean `bg-surface` shell + floating navy sidebar (`rounded-panel`), without outer `--color-canvas` / `--color-frame` floating frame.
- [ ] No filled topbar; theme toggle, notifications, and real actions on the right.
- [ ] Hero Banner uses real data/CTA, local WebP role illustration (`hero-*.webp`), compact height, and strong contrast.
- [ ] Stat cards: exactly 1 anchor (navy) + 3 secondary, real data only.
- [ ] Calendar is the dominant main-area element; mini calendar only navigates it.
- [ ] Lime used for active nav/CTA/today/+ action; readable text (`text-primary-text`) on lime.
- [ ] Cards use `bg-card`, `rounded-card`, `shadow-card`, no heavy borders.
- [ ] Agenda colors/shapes match the legend; `dipublikasikan_pada` vs `deadline` distinguished.
- [ ] No reference content copied; no dummy data shown as real.
- [ ] No new animation/chart/UI library; no lazy-loaded above-the-fold media; `prefers-reduced-motion` respected.
- [ ] Hover/tooltip/keyboard/focus states work; no console errors introduced.
