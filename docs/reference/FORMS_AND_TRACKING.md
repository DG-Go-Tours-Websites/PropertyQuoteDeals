# Forms and tracking

## The enquiry form

`resources/views/components/enquiry-form.blade.php`, validated by `App\Http\Requests\EnquiryRequest`. Questions come from the category's `form` column. It appears on the landing pages, service pages, area pages, the contact page and the header pop-up.

Protections: CSRF, server-side validation, reCAPTCHA v2 (fails closed), honeypot, 5 submissions a minute and 30 a day per IP, HTML stripped from text, photos limited to 3 JPG/PNG/WebP of 5 MB and stored privately.

PHP must allow the upload size: `upload_max_filesize` 6M or more and `post_max_size` 16M or more.

reCAPTCHA loads on the visitor's first interaction, not with the page.

## Consent evidence

Each enquiry stores the consent value, exact wording, version, time (UTC), IP address, browser and page URL. The optional marketing checkbox appears only if wording is entered in Settings. It is separate and unticked, and recorded on its own.

## Cookie consent

Google Consent Mode v2 defaults to denied. Accepting grants `ad_storage`, `ad_user_data`, `ad_personalization` and `analytics_storage`. Visitors can reopen the banner from "Cookie settings" in the footer.

## Attribution

UTM parameters, gclid, gbraid, wbraid, fbclid, msclkid, external referrer and landing page are captured as first and latest touch. They are sent with the form. The `pqd_attr` cookie that carries them between pages and subdomains is written only after consent, so without consent only the current page's parameters are recorded.

## Google Tag Manager setup

Enter the container ID in Settings. Then, inside GTM:

1. Create a **Custom Event** trigger named `generate_lead`.
2. Add a Google Ads Conversion Tracking tag (conversion ID and label from Google Ads) on that trigger, with Transaction ID set to the data layer variable `lead_id`.
3. Add the Google tag for GA4 on all pages, and a GA4 event `generate_lead` on the same trigger with parameter `lead_service`.
4. Add a Conversion Linker tag, and configure cross-domain settings if you add other domains.

The event is pushed only after a validated submission. Refreshing or revisiting the Thank You page does not repeat it. Phone clicks and page visits are not lead conversions.

## Form funnel events

To see where visitors give up, the form also pushes these to the data layer:

| Event | When |
|---|---|
| `quote_start` | First answer |
| `quote_step` | Each new step is shown (also when going back) |

Both carry `quote_service`, `quote_step` (number) and `quote_step_name`. In GTM, send them to GA4 as custom events. They are not conversions: keep Google Ads conversions on `generate_lead` only.

No GTM ID has been supplied, so tags have not been tested against a real container.
