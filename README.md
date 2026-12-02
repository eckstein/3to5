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
