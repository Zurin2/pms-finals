# portfolios/ — member portfolio landing area

Each member's portfolio CMS is dropped here as its own folder, named with the
slug below. The About page (`about.html`) links to `portfolios/<slug>/`.

| # | Member | Folder (slug) | Status |
|---|---|---|---|
| 1 | Mathew Payopelin | `mathew-payopelin/` | pending |
| 2 | Jose Miguel Esperat | `jose-miguel-esperat/` | **integrated** (public page + CMS) |
| 3 | Kimberly Natividad | `kimberly-natividad/` | pending |
| 4 | Ric Fermo | `ric-fermo/` | pending |
| 5 | Andie Adrian Entong | `andie-adrian-entong/` | pending |
| 6 | Danley Chiong | `danley-chiong/` | pending |
| 7 | Israel Ocampo | `israel-ocampo/` | pending |

## How to integrate one portfolio

1. Copy the member's whole CMS folder to `portfolios/<slug>/`
   (keep their own `index.html` / `index.php`, assets, and config intact).
2. Open `js/about.js` and set `live: true` for that member.
3. Refresh `about.html` — the "Portfolio coming soon" label becomes a
   **View portfolio** button opening `portfolios/<slug>/` in a new tab.

## Notes before integrating

- **Jose Miguel Esperat is already integrated** and is the reference example:
  `portfolios/jose-miguel-esperat/` holds only the public page + assets
  (`index.php`, `_data.php`, `assets/css/style.css`, `assets/uploads/`). Its old
  `admin/` panel and upload API were removed; content is edited through the
  app's own CMS at `cms/login.html` (reachable from the gear menu beside Logout).
  Its content lives in the `pms_inventory` tables created by
  `sql/08_portfolio_cms.sql` and seeded by `scripts/import_portfolio.php`.
- Other members keep their own `config`/`db` file. Check each database name —
  two portfolios using the same database name can clash.
- Each portfolio runs as its own small app inside this folder; PHP/HTML
  files here execute normally under XAMPP — no extra configuration needed.
- Keep each portfolio's folder self-contained; do not merge files into the
  PMS app root.
- Delete this README only if the professor's folder listing must be clean
  (it is safe to keep).
