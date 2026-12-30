# Test checklist for the staging site

Do this on a copy of the website, not the live one. Tick each line.

## Before you start
- [ ] Back up the files and the database of the live site.
- [ ] Make the staging copy. Note its PHP version (Tools > Site Health > Info > Server). It must be 7.4 or newer.
- [ ] In the staging wp-config.php, set `define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false );`

## Install or update
- [ ] Appearance > Themes > Add New > Upload Theme: bard-research.zip. On an existing Bangladesh Academy for Research and Development site, choose "Replace current with uploaded".
- [ ] Press "Install and activate Bangladesh Academy for Research and Development Core" in the red notice. You see "Bangladesh Academy for Research and Development Core is active".
- [ ] If the button fails, upload bard-research-core.zip in Plugins > Add New > Upload Plugin and activate it.
- [ ] Publications in the dashboard lists all your papers; Training batches, People, Partners, Events, Jobs and Questions are all there.

## Every page, as a visitor (use a private window)
- [ ] Home, Research & Development, Projects & Collaboration, Training, Publications, About and Career open and look as before.
- [ ] The carousel moves, pauses and goes back and forth; a cover opens its paper.
- [ ] Publications: subject buttons and the search box filter the list.
- [ ] Research & Development: partner sections, joint papers, the HSTU letter opens and closes.
- [ ] About: each name opens its profile; Close works.
- [ ] Training: batch buttons switch; Register opens your form, or WhatsApp with the batch name typed in.
- [ ] Career: All, Jobs and Internships filter.
- [ ] The search bar finds a paper, a person, a question and "WhatsApp".
- [ ] Language button: Deutsch, Magyar, বাংলা, Français and العربية change the page; reload keeps the language. Arabic runs from right to left.
- [ ] Dark mode button works, and text is readable in dark mode.
- [ ] /my-account/ shows "This page is not here" (unless you switched the demo on).
- [ ] A phone (or a narrow window): the Menu button opens and closes the menu.

## Dashboard
- [ ] Appearance > Bangladesh Academy for Research and Development settings: change the email, save, check the contact section and the "Send your CV" buttons.
- [ ] Add an office, move it up, remove it. Add a social link for the footer only.
- [ ] Leave the email empty: the email line disappears, nothing breaks. Put it back.
- [ ] Registration tab: switch My account on and off and check the menu and the Register buttons.
- [ ] Add a paper with a DOI and "Fill in from DOI".
- [ ] Make a draft "Batch 10" marked as current: the site still shows Batch 9. Delete the draft.
- [ ] Log in as an Author (make a test user): the Publications and batch menus are not offered.
- [ ] Appearance > Translations > "Find texts without a translation" lists only new texts.

## Content only you can check
- [ ] On a site updated from 2.0.0, My account stays on until you switch it off in the Registration tab. Two questions ("How much does the course cost?" and "How do I register?") still say payment is a demo: edit them if you switch the demo off.
- [ ] Budapest address spelling (Pottoys utca) and the WhatsApp number.

## Before going live
- [ ] wp-content/debug.log has no lines from researchcraft or researchcraft-core.
- [ ] Turn WP_DEBUG off again.
- [ ] If your server sends a Content Security Policy, allow scripts from 'self'. WordPress's speculative loading also needs 'inline-speculation-rules' (or turn that feature off); the theme itself needs nothing more.
