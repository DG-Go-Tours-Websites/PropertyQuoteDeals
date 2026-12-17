# Backup lead log (Google Sheet)

Every enquiry is also written as one row in a Google Sheet, in case GoHighLevel or the email queue fails. It does **not** use the queue: the row is sent right after the visitor sees the thank-you page. A lead that could not be sent is marked "failed", shown as a warning on the admin dashboard, and retried by `php artisan leads:sheet-sync`.

## One-time setup (about 5 minutes)

1. Open the Google Sheet, then **Extensions > Apps Script**.
2. Delete the sample code and paste the whole of [lead-sheet.gs](lead-sheet.gs).
3. Change `SECRET` to a long random string. Keep a copy.
4. **Deploy > New deployment > Web app**. Execute as **Me**. Who has access: **Anyone**. Approve the permissions.
5. Copy the **Web app URL** (ends in `/exec`).
6. In the site admin, open **Google Sheet log**. Paste the Web app URL and the secret, press **Save**, then **Send a test row**. (Alternatively set `LEAD_SHEET_URL` and `LEAD_SHEET_SECRET` in `.env`; the admin page wins if both are set.)
7. Press **Also send leads from before it was connected** to add past enquiries.
8. Send a test enquiry. A tab named after the service ("Pest Control" or "Drain Cleaning") appears with a header row, and the lead is row 2. Each service has its own tab, so the two never mix. You can delete the empty "Sheet1".

## Notes

- Anyone with the web app URL can reach the script, but it ignores every request without the secret. Do not share the URL or secret.
- If you edit the script later, create a **new version** under Manage deployments, or the site keeps calling the old one.
- Past enquiries can be sent from the admin page, or with `php artisan leads:sheet-sync --all`. It skips any reference already in the sheet.
- Only the Sheet owner and people you share it with can read the leads. The sheet holds names and phone numbers, so keep it private. The Privacy Policy should list Google as a service provider.
- Cron: `leads:sheet-sync` is scheduled every 5 minutes. That needs one cron entry on the server: `php artisan schedule:run` every minute.
