# Mathura P.G. College website

Public pages in HTML, and an office area in PHP where the college changes notices, documents, photos, page text,
meta titles, contact details and settings. Everything is stored in one SQLite file, so no MySQL is needed.

## Folders

| Path | What is in it |
| --- | --- |
| `*.html` | The public pages, one file each. Every section starts with a comment, such as `<!-- Notice board -->`. The office area shows the page under these names |
| `partials/` | Head, header with menu, and footer. Shared by all pages |
| `assets/css/` | `base` colours and buttons, `layout` header and footer, `home` large photo, `notices`, `content`, `forms`, `responsive` small screens, `admin` office area |
| `assets/js/` | `main.js` starts the public pages, `admin.js` the office area. One file for each part in `modules/` and `admin/` |
| `assets/photos/`, `assets/docs/` | Photos and PDF files that belong to the website |
| `assets/icons/` | Icons of the homepage tiles, the Admin login button and the office area |
| `assets/data/site.json` | Notices, photos and documents that a new database starts with. Also shown where there is no PHP |
| `admin/` | Address of the office area: `/admin/` |
| `api/` | `site.php` sends notices and settings to the pages, `contact.php` receives the contact form |
| `inc/` | Shared PHP code. `config.php` holds the lists of pages, categories and document sections |
| `inc/admin/` | Office area: `routes.php` lists all screens and buttons, `page-sections.php` finds the sections of a page, `views/` holds the screens (`views/blocks/` what can stand in a section), `actions/` what the buttons do |
| `tools/` | `sync-partials.php`, see below |
| `data/`, `uploads/` | Database and uploaded files. They stay on the server and are not in Git |
| `page.php` | Sends a public page with the changes of the office in it |
| `.htaccess`, `router.php` | Addresses: on the server, and on your own computer |

## Run it on your computer

    php -S 127.0.0.1:8080 router.php

Website: http://127.0.0.1:8080/, office area: http://127.0.0.1:8080/admin/

Do not leave out `router.php`. Without it, changes to page text and Google titles do not show.

For the first account, open `/admin/`, copy the code from `data/setup-code.php`, and choose a username and password.

## Change the code

**Menu, footer or stylesheets:** edit the file in `partials/`, then copy it into all pages:

    php tools/sync-partials.php

**Text that the office can edit** sits between two marks in the `.html` file:

    <!--e index.intro|text|Line under the college name-->Study for a B.A. ...<!--/e-->

The first word is the key. Do not rename it, because saved changes belong to it. The kinds are explained in
`inc/page-parts.php`. Lists of documents sit between `<!--docs section|list-->` and `<!--/docs-->`.

**Sections in the office area** follow the page: a comment such as `<!-- Admit cards -->` starts a section, and everything below it
that can be changed is listed there. Rename the comment to rename the section.

**A new page:** copy an existing `.html` file and add its name to `PAGES` in `inc/config.php` and `PAGES_HINDI` in `inc/admin/routes.php`.

**A new screen in the office area:** add it to `inc/admin/routes.php`, with a file in `views/` and its actions in `actions/`.

## Put it on the server

- PHP 8.1 or newer with `pdo_sqlite`, `fileinfo`, `mbstring` and `dom`. `gd` makes large photos smaller, `zip` packs the backup.
- Apache or LiteSpeed with `mod_rewrite`, and the website at the top of its domain. If the server already has a
  `.htaccess`, add these rules to it instead of replacing it.
- `data/` and `uploads/` must be writable. Upload the hidden `.htaccess` files too.
- Create the office account straight after uploading.
- Old addresses such as `about.php` lead to the new pages. The rules are in `.htaccess`.
- Take a backup every month: office area, History and backup. To restore it, put its `data/` and `uploads/` files back.

GitHub Pages has no PHP. There the pages show the original text and the notices from `site.json`, and the office area
does not work.
