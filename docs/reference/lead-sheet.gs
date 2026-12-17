/**
 * Backup lead log for Property Quote Deals.
 * Paste into the Google Sheet: Extensions > Apps Script. Then Deploy > New deployment > Web app,
 * Execute as: Me, Who has access: Anyone. Copy the web app URL into LEAD_SHEET_URL in the site's .env.
 * Set SECRET below to a long random string and put the same value in LEAD_SHEET_SECRET.
 */
const SECRET = 'PASTE-A-LONG-RANDOM-STRING-HERE';
// Each service gets its own tab ('Pest Control', 'Drain Cleaning'). A tab is created the first time a lead for it arrives.

function doPost(e) {
  const lock = LockService.getScriptLock();
  try {
    const body = JSON.parse(e.postData.contents);
    if (!SECRET || body.secret !== SECRET) return out({ ok: false, error: 'bad secret' });

    lock.waitLock(20000);
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const tab = String(body.tab || 'Other').slice(0, 90);
    const sheet = ss.getSheetByName(tab) || ss.insertSheet(tab);
    const columns = body.columns;

    if (sheet.getLastRow() === 0) {
      const header = sheet.getRange(1, 1, 1, columns.length);
      header.setValues([columns.map(label)]).setFontWeight('bold');
      sheet.setFrozenRows(1);
    }

    // The reference is column A. A reference already in the sheet is skipped, so a retry never duplicates a lead.
    const last = sheet.getLastRow();
    if (last > 1) {
      const refs = sheet.getRange(2, 1, last - 1, 1).getValues().map((r) => String(r[0]));
      if (refs.indexOf(String(body.row.reference)) !== -1) return out({ ok: true, duplicate: true });
    }

    // Text format first, so phone numbers and "=..." text are stored exactly as sent.
    const range = sheet.getRange(last + 1, 1, 1, columns.length);
    range.setNumberFormat('@');
    range.setValues([columns.map((c) => (body.row[c] === undefined || body.row[c] === null ? '' : String(body.row[c])))]);
    return out({ ok: true });
  } catch (err) {
    return out({ ok: false, error: String(err) });
  } finally {
    try { lock.releaseLock(); } catch (ignore) {}
  }
}

function label(key) {
  const text = key.replace(/_/g, ' ');
  return text.charAt(0).toUpperCase() + text.slice(1);
}

function out(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}
