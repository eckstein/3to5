# 3 to 5 theme

WordPress theme for [lewiscounty3to5.com](https://lewiscounty3to5.com).

## Editing the site

- **Front page:** Pages > the page marked "Front Page". It is a normal page built from blocks. Each section (hero, donate stripe, about, reasons and quotes, take action, where to sign, FAQ, get involved) is a Group or Cover block. Edit text in place, and duplicate a card, quote, location or FAQ item to add another.
- **Add a section back:** in the block inserter, open Patterns > "3 to 5 sections".
- **Footer:** Appearance > Edit Footer. It is a synced pattern, so the change shows on every page.
- **Share text and image:** the front page's title, excerpt and featured image set the Facebook/X preview and the search description.
- **"Get Updates" pop-up:** any button or link pointing to `#get-updates` opens it.
- **Menu links:** the sections keep their ids (`#about`, `#why`, `#action`, `#faq`, `#contact`, `#donate`). Set them under Block > Advanced > HTML anchor.

## Moving from the old Customizer content

After updating the theme, an admin notice offers **Move content to an editable front page**. It builds the page and footer from the old Customizer values and sets the page as the front page. The old values stay in the database. Until you click it, the site keeps showing the old layout (`template-parts/legacy-front.php`, `template-parts/legacy-footer.php`), so updating the theme never breaks the live site.

Brand colors still come from the two saved color values.

## Pledge form

People can't sign the petition online, so the site asks them to pledge to sign.

- **Add it to a page:** insert the "Pledge to sign" pattern (Patterns > 3 to 5 sections). It has a heading, the live counter and the form, in a section with the anchor `#pledge`. Point the hero's main button at `#pledge`. The "Pledge form" and "Pledge counter" blocks can also be added on their own, and `[pledge_form]` / `[pledge_count goal="1000"]` work as shortcodes.
- **Form settings:** select the form block to change the button text, thank-you message and privacy note in the sidebar.
- **Counter settings:** select the counter to set a goal (shows a progress bar), the number it must reach before visitors see it (default 25, so it never shows "3 people"), and pledges collected elsewhere, such as on paper, to add to the total.
- **See pledges:** the **Pledges** menu in wp-admin. Search by name, email, phone or town. **Export CSV** at the top of the list downloads everything, e.g. to import the people who ticked "Email updates" into Zeffy.
- **Duplicates:** a second pledge with the same email or phone updates the first one and isn't counted twice.
- **Spam:** a hidden trap field, a minimum time on the page, and at most 10 pledges an hour from one connection. No CAPTCHA.

### Copy pledges to a Google Sheet (optional)

1. Create a Google Sheet. Open **Extensions > Apps Script**, delete what's there and paste in `docs/pledge-sheet.gs` from this theme.
2. In WordPress, open **Pledges > Settings** and copy the **Shared secret** into the script's `SECRET` line. Save the script.
3. Click **Deploy > New deployment**, choose type **Web app**, set *Execute as* to **Me** and *Who has access* to **Anyone**, and deploy. Approve the permissions Google asks for.
4. Copy the **Web app URL** (ends in `/exec`) into **Pledges > Settings** and save.

New pledges then appear as rows on a "Pledges" tab. Pledges made before this was set up stay in WordPress; use Export CSV to copy them over. If you edit the script later, use **Deploy > Manage deployments > Edit > New version** so the URL stays the same.
