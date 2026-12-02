/**
 * Google Apps Script: receive pledges from lewiscounty3to5.com and add
 * them to this spreadsheet. Setup steps are in the theme README under
 * "Pledge form > Copy pledges to a Google Sheet".
 */

// Paste the "Shared secret" from WordPress > Pledges > Settings.
var SECRET = 'PASTE-SECRET-HERE';

var COLUMNS = [
  ['date', 'Date'],
  ['first_name', 'First name'],
  ['last_name', 'Last name'],
  ['email', 'Email'],
  ['phone', 'Phone'],
  ['address', 'Street address'],
  ['town', 'City or town'],
  ['updates', 'Email updates'],
  ['volunteer', 'Will help collect'],
  ['repeat', 'Pledged before'],
  ['source', 'Page']
];

function doPost(e) {
  var data;
  try {
    data = JSON.parse(e.postData.contents);
  } catch (err) {
    return reply({ ok: false, error: 'bad json' });
  }
  if (!SECRET || data.secret !== SECRET) {
    return reply({ ok: false, error: 'forbidden' });
  }

  var lock = LockService.getScriptLock();
  lock.waitLock(10000);
  try {
    var sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName('Pledges') ||
      SpreadsheetApp.getActiveSpreadsheet().insertSheet('Pledges');
    if (sheet.getLastRow() === 0) {
      sheet.appendRow(COLUMNS.map(function (c) { return c[1]; }));
      sheet.setFrozenRows(1);
    }
    sheet.appendRow(COLUMNS.map(function (c) {
      var v = data[c[0]] == null ? '' : String(data[c[0]]);
      // Keep Sheets from reading text as a formula or a number.
      return /^[=+\-@0-9]/.test(v) && c[0] !== 'date' ? "'" + v : v;
    }));
  } finally {
    lock.releaseLock();
  }
  return reply({ ok: true });
}

function reply(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}
