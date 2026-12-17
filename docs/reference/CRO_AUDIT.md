# Landing page CRO audit

**Pages:** drain cleaning and pest control landing pages | **Industry:** home services quote matching | **Traffic source:** not supplied (Google Search assumed) | **Audited:** 17 December 2026

**Evidence base:** local build (the live subdomains show Hostinger's "Coming soon"), mobile and desktop screenshots, one test enquiry on a 390px screen, Lighthouse on this PC, app settings and database. No ads, analytics or sales feedback. **Confidence:** Medium on the page, none on real conversion behaviour.

Labels: [OBSERVED] seen on the page, in code or settings; [ASSUMPTION] inference.

## Re-audit 2: after the hero quiz and new sections

**Evidence:** local build; quiz tested on a 390px screen (full journey, one conversion event, no console errors); Lighthouse mobile on this PC (pest 87, drain 89; accessibility, best practices and SEO 100); settings and database. No ads or analytics supplied. Confidence: Medium.

| Category | Score |
|---|---|
| Message match and relevance | 7/10 |
| Value proposition and offer | 9/15 |
| CTA and conversion path | 11/12 |
| Form and friction | 12/15 |
| Trust and credibility | 3/10 |
| Social proof | 0/8 |
| Objection handling | 6/8 |
| Motivation and urgency | 1/4 |
| Clarity and hierarchy | 6/8 |
| Technical, mobile and tracking | 4/10 |
| **Total** | **59/100, capped at 55 (grade E)** |

**Blockers still open (each caps at 55):** not live; enquiries reach no one (mail goes to a log, no notification address, no partner companies); no Google Tag Manager ID; Privacy Policy (7 blanks) and Terms (2 blanks) are starter templates; no phone number.

**Keep:** problem-led headlines; the quiz in the hero, which shows the first question without scrolling on a phone; one button label; email optional; price factors without invented figures; hidden-until-true sections for checks, areas, owner and reviews.

**New finding, clarity:** the pest page is about 11,300px tall on a phone and the drain page about 11,100px. The "Get My Free Quotes" button appears six or more times. Fix: cut "Our Simple 3-Step Process" or merge it into the comparison, and drop the second button in the checklist band. ICE 6.0.

**Estimate with all information supplied:** about 87. Passing 90 needs real reviews and a few weeks of field data.

## Update, 17 December 2026: after page changes

The sections below this one describe the pages **before** these changes.

**Changed:** problem-led headlines; one button label; email optional; reassurance strip removed from the two landing pages; pest pricing section without figures; unconfirmed "vetted" and "we check every company" claims removed; settings added for response time and company checks.

| Category | Before (drain / pest) | After | With the information below (estimate) |
|---|---|---|---|
| Message match | 6 / 6 | 7 | 9 |
| Value proposition | 9 / 9 | 9 | 13 |
| CTA and path | 9 / 9 | 10 | 11 |
| Form | 10 / 10 | 11 | 13 |
| Trust | 3 / 3 | 3 | 9 |
| Social proof | 0 / 0 | 0 | 7 |
| Objections | 5 / 4 | 5 | 7 |
| Motivation | 1 / 1 | 1 | 3 |
| Clarity | 6 / 6 | 7 | 7 |
| Technical and tracking | 4 / 4 | 4 | 9 |
| **Total** | **53 / 52** | **57, capped at 55** | **about 88** |

Mobile Lighthouse performance on this PC: drain 84, pest 89 (accessibility, best practices and SEO 100).

**Still needed for 90:** live hosting; email delivery and partner companies; GTM, GA4 and Ads conversion; finished legal pages; phone number; business name and address; what is checked before a company joins; a real response time; real reviews with name, town and job; real photos of partners' work; ad wording; then field speed data.

## Score

| Category | Drain | Pest |
|---|---|---|
| Message match and relevance | 6/10 | 6/10 |
| Value proposition and offer | 9/15 | 9/15 |
| CTA and conversion path | 9/12 | 9/12 |
| Form and friction | 10/15 | 10/15 |
| Trust and credibility | 3/10 | 3/10 |
| Social proof | 0/8 | 0/8 |
| Objection handling | 5/8 | 4/8 |
| Motivation and urgency | 1/4 | 1/4 |
| Clarity and hierarchy | 6/8 | 6/8 |
| Technical, mobile and tracking | 4/10 | 4/10 |
| **Total** | **53/100 (E)** | **52/100 (E)** |

**Verdict:** the page layout and form work, but the pages cannot yet take a paid lead: nothing is live, no one is notified, nothing is tracked, and there is little a visitor can trust.

The rubric's grade E says "full rebuild". I do not recommend one: the lost points are mostly missing business information and setup, not design.

## Critical blockers (any one caps the score at 55)

1. **Not live.** Both subdomains show "Coming soon". [OBSERVED]
2. **Enquiries reach no one.** Mail is written to a log file, no notification address is set, and no partner companies are entered. [OBSERVED, local settings]
3. **No conversion tracking.** The `generate_lead` event fires, but no Google Tag Manager ID is set. [OBSERVED]
4. **Placeholder legal pages.** Privacy Policy and Terms still say "Starter template" with items in square brackets. [OBSERVED]
5. **No phone number** anywhere on either page. [OBSERVED]

## Keep these

- The main button is visible on a 390px screen, even with the cookie notice. [OBSERVED]
- The form follows the hero on phones, starts with one tap, and keeps contact details to the last step. [OBSERVED]
- Tapping a job photo preselects that answer. [OBSERVED]
- It says plainly that no more than 3 companies get the details, and that the site does not do the work. [OBSERVED]
- Accessibility, best practices and SEO scored 100 in Lighthouse. [OBSERVED]

## Findings

### Trust (3/10) and social proof (0/8)

- **Current:** no reviews, business name, address, registration number or phone. [OBSERVED]
- **Current:** "Checked Local Companies. We check every company before it joins." No companies are in the system yet. [OBSERVED] If no check exists, remove this today. If it does, list it: "Before a company joins we check: [insurance], [registration], [other]."
- **Problem:** visitors are asked to hand a phone number to an unknown middleman.
- **Fix:** add legal name, address and phone to the header and footer; name the checks; add real reviews with name, town and job as they arrive. Effort S once supplied. ICE 8.3.

### Value proposition (9/15)

- **Current:** "Drain Cleaning Quotes Ireland" / "Pest Control Quotes Ireland". [OBSERVED]
- **Problem:** a competitor could use either unchanged, and neither names the visitor's problem.

| Drain headline options | Pest headline options |
|---|---|
| Blocked Drain? Get Up to 3 Free Local Quotes | Rats, Mice or Wasps? Get Up to 3 Free Quotes |
| One Form, Up to 3 Drain Cleaning Quotes | One Form, Up to 3 Pest Control Quotes |
| Stop Ringing Round for a Drain Company | Stop Ringing Round for Pest Control |

Effort S. ICE 7.3. Keep the service words if ads bid on them.

### Form (10/15)

- **Current:** 4 to 5 steps and 9 required answers, then a consent box and a reCAPTCHA checkbox. [OBSERVED]
- **Problem:** each extra answer and check is a place to stop.
- **Fix:** required: problem, county, name, phone, consent. Make town, email, property type, "where" and urgency optional, unless the companies need them to quote. Switch to invisible reCAPTCHA. Effort M. ICE 6.7.
- **Add under the button:** "[Who] will contact you within [time]." Needs a real commitment. ICE 7.3.

### CTA (9/12)

- **Current:** hero button "Get a Free Quote", final button "Get My Free Quotes". [OBSERVED]
- **Fix:** use "Get My Free Quotes" everywhere (alternatives: "Compare My Quotes", "Find My Local Companies"), with "Free. No obligation. About 2 minutes." below. Add a call button to the sticky bar once there is a number. Effort S. ICE 7.0.

### Objections (drain 5/8, pest 4/8)

- **Current:** drain quotes another Westmeath company's "from €80"; pest gives no price guidance. [OBSERVED]
- **Fix:** get typical ranges from partner companies for both pages. Do not publish a figure without a source. Effort S. ICE 6.3.

### Clarity (6/8)

- **Current:** the drain page is about 7,600px tall on a phone; the reassurance strip, "Why choose" and "3-Step Process" repeat the same points. [OBSERVED]
- **Fix:** cut the reassurance strip to one line or merge it into "Why choose". Effort S. ICE 5.7.

### Technical (4/10)

- **Current:** Lighthouse mobile performance 84 on both; LCP 2.5s drain, 1.6s pest; CLS 0; blocking time 540 to 610ms. Lab results on this PC, not field data. [OBSERVED]
- **Fix:** measure again on the live server, then reduce script blocking time. Effort M. ICE 5.3.

## Priority plan

**Fix now**

1. Upload to Hostinger. Developer.
2. Set SMTP and the notification address, add partner companies, send a live test enquiry. Developer and owner. ICE 10.
3. Add the GTM container, GA4 and Google Ads conversion; verify one lead counts once. Marketer. ICE 9.7.
4. Complete and legally review privacy and terms. Owner. ICE 9.0.
5. Add phone number and business identity; confirm or remove "checked companies". Owner. ICE 8.3.

**High priority:** headlines, response-time line, one CTA label, shorter form, price ranges.

**Planned:** merge repeated sections, speed work, real photos.

**Testing:** do not A/B test yet. Below roughly 100 conversions a month, make changes one after another and compare.

**Expected effect:** items 1 to 3 decide whether leads exist and are counted at all. With all the fixes and some real reviews, I would expect a score in the 70s; that is an estimate, not a measurement.

## Measurement

Primary: completed enquiries per visitor, by traffic source. Guardrails: share of leads that companies accept, and cost per accepted lead. Re-audit two weeks after launch with traffic.

## To raise confidence

Please send what you can: phone number and business details; which companies are signed up and what you check; where traffic will come from and the ad wording; the questions people ask before booking; how fast someone will respond.
