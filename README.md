# The Post — WordPress Theme (v1.0.0 skeleton)

A custom WordPress theme skeleton for **thepost.bd**, migrating the site's
structure from Next.js to WordPress. This is the **foundation build**: all
core templates, content types, and taxonomy are wired up and functional.
Design values (exact colors/fonts/spacing) are approximated — see below.

## ⚠️ Important — design accuracy
This was built by fetching the *live rendered page text*, not the site's
actual CSS/design files (colors, exact fonts, and spacing weren't
accessible that way). Every visual value lives in one place —
`style.css`, top of file, inside `:root { ... }` — so once you confirm
the real hex codes and font names (via browser dev tools on the live
site, or a brand guide), updating them there updates the whole theme.

## Content model
| thepost.bd section | WordPress type          | URL           |
|---------------------|--------------------------|---------------|
| নিবন্ধ (Articles)   | Native `post`            | `/articles`   |
| ভিডিও (Videos)      | CPT `video`               | `/videos`     |
| অডিও (Podcasts)     | CPT `podcast`             | `/podcasts`   |
| Categories           | Taxonomy `story_category` | `/browse`, `/browse/{slug}`, or `/browse?category=Name` |
| About                | Page (slug `about`)       | `/about`      |

## Setup steps
1. Zip and upload this folder (or the whole zip) via **Appearance → Themes → Add New → Upload Theme**, then Activate.
2. **Settings → Reading**: set "Your homepage displays" → *A static page*... actually this theme uses `front-page.php`, which WordPress uses automatically as long as you have a homepage set OR simply leave "Your latest posts" — `front-page.php` takes priority regardless. No extra config needed.
3. Create two Pages (Pages → Add New):
   - Title **Articles**, slug `articles` → auto-uses `page-articles.php`.
   - Title **Browse**, slug `browse` → auto-uses `page-browse.php`.
   - Title **About**, slug `about` → uses default `page.php`.
4. **Appearance → Menus**: create a Primary menu with দেখুন (→ /videos), পড়ুন (→ /articles), শুনুন (→ /podcasts) and assign it to "Primary Menu". (The theme has a hardcoded fallback matching this if you skip it.)
5. **Appearance → Customize → Social Links**: set your Facebook/YouTube/Instagram URLs (already pre-filled with the values seen on the live site).
6. Add Categories under the new **Categories** (`story_category`) taxonomy — e.g. রাজনীতি (Politics), সংস্কৃতি (Culture), জলবায়ু (Climate) — from the Videos or Podcasts admin screens, or add a quick admin page for it if preferred.
7. When publishing a Video or Podcast post, use the meta box on the edit screen to paste the YouTube/Vimeo URL or the mp3 file URL.
8. Add a `screenshot.png` (1200×900) at the theme root for the admin theme picker — not included here.

## Bilingual (বাংলা / EN)
The header/footer language toggle (`thepost_language_switch()` in
`inc/template-tags.php`) is currently a **UI stub** — it links to
`?lang=bn` / `?lang=en` but doesn't yet swap content. Real bilingual
content (separate Bangla/English versions of each post) needs a
multilingual plugin — **Polylang** (free) or **WPML** (paid) are the
standard choices for WordPress. Once you pick one, I can wire the
switcher to it directly.

## What's not built yet (next phases)
- Exact color/font/spacing match against the real brand (needs dev-tools
  inspection or brand assets from you).
- `screenshot.png` for the theme admin picker.
- Real bilingual content switching (needs Polylang/WPML decision).
- Any interactive/animated behavior visible on the live site that a
  static text fetch can't capture (transitions, hover states beyond
  what's included, etc.) — flag anything specific you want matched
  and I'll build it.
- Content migration/import from the existing Next.js backend, if
  needed (can be scripted once we know the data source — API, CMS
  export, or manual re-entry).
