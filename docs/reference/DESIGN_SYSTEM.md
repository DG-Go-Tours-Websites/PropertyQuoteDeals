# Design system

Tokens: `resources/css/app.css` (`@theme` block).

| Token | Value | Use |
|---|---|---|
| navy | #1A1F33 | Headings, dark buttons, footer |
| pest | #FFE135 | Main site and pest control accent, navy text only |
| drain | #2E7031 | Drain cleaning accent, white text |
| muted | #55596E | Secondary text |
| mist / line | #F3F4F1 / #DCDFE4 | Panels and borders |

Fonts: Inter, self-hosted, for headings (800) and text. Buttons are pill shaped; inputs 0.625rem, panels 1rem.

Each site sets `--accent`, `--cream` (tinted bands) and `--logo` through `theme-pest`, `theme-drain` or `theme-main`. Never put white text on yellow.

Classes: `btn-accent`, `btn-pest`, `btn-drain`, `btn-navy`, `btn-outline`, `card`, `panel`, `photo`, `input`, `label`, `chip`, `section`, `wrap`.

Components (`resources/views/components`): layout, logo, hero, hero-quiz, quiz-choices, trust, quote-section, comparison, checklist, price, jobs, checks, coverage, about-us, steps, reviews-band, faqs, cta, page-header, section, testimonials, picture, icon, ticks, breadcrumbs, field, choices, enquiry-form, admin.

## Layout

The design follows the client's mockup of 16 December 2026: white header, light hero with a photo of the actual work behind a slanted accent edge (the home hero splits it into one linked panel per service), reassurance strip, quote form, photo cards, "why" band with a badge, three steps, FAQs with a help card, accent call-to-action, dark footer. Claims in the mockup that have no evidence (ratings, numbers of homes, guarantees, a named review) were replaced with true statements.

- On phones the quote form comes straight after the hero, and a quote bar appears once it is scrolled past.
- The form asks one short question group per step once JavaScript runs, and moves on when a tapped answer completes the step; without JavaScript every field shows.
- Tapping a photo card preselects that problem in the form.
- The review band appears only when reviews are published in the admin.
- The header logo is drawn in `x-logo`; `public/images/logo.webp` is still used for search engine data.
- Photos are chosen in `resources/views/site/*.blade.php`; the hero photo comes from the category or service. Credits: `IMAGE_CREDITS.md`.
