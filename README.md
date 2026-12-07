# TechPulse Korea redesign and WordPress theme

## Preview locally

From this directory, run:

```sh
python -m http.server 8000
```

Open `http://127.0.0.1:8000/`. The root page redirects to [`redesign.html`](./redesign.html), the static design preview.

The preview includes the publication-cover carousel, agent profiles, an interactive office map, registration/subscription form layouts, and a top-right toggle for the neutral black dark theme. Theme choice is saved in the browser; the first visit is always the white/light theme, regardless of the device color preference. Buttons that formerly opened TechPulse Korea pages now open matching pages inside the rebuild. Smooth page, carousel, and modal transitions and scroll reveals are enabled where supported; motion is reduced when the visitor prefers reduced motion. The site does not include county IDX. Existing article titles and excerpts are retained; no AI-generated posts have been added.

The original published article archive is included in the preview: open **Blog** to browse the captured posts, or open an article card to read its original body. The **Featured Areas** page links to the original county/community guides, but omits their live IDX listings, map widgets, and changing market statistics.

## Original-site source archive

The [cloned/](./cloned/) folder contains the downloaded original homepage, public REST/sitemap data, and locally saved assets. That page crawl is partial: the dump recorded 7 of 70 pages saved and 216 asset requests denied with HTTP 403. The separate REST capture contains 461 published posts and 162 non-listing pages; property-detail pages are intentionally excluded.

Generated import files are in [data/](./data/):

- `techpulse-wordpress-import.xml` — WordPress WXR import for the captured posts, pages, and featured-image attachments.
- `techpulse-media-bundle.zip` — local copies of downloadable article and design images, stored under `techpulse-import/`.
- `live-site-content.json` — the source text and locally rewritten image URLs used by the static preview.
- `source-media-download-errors.json` — 1,581 images the original servers denied for direct copying. Their source URLs remain in the content; if an image still cannot load, the preview replaces its broken-image icon with a descriptive placeholder. A source-site export or authorized media access is needed to restore every original image locally.

To load the original content into a new WordPress installation, first extract `techpulse-media-bundle.zip` into `wp-content/uploads/`, keeping the `techpulse-import/` folder. Then open **Tools → Import → WordPress**, install the WordPress importer if prompted, and upload `techpulse-wordpress-import.xml`. Choose an existing administrator as the content author. Review imported pages before publishing, since they may contain original external form/listing embeds that need replacement or removal. Back up the destination before importing, and do not import over live production content without reviewing duplicate slugs.

## Installable theme package

The WordPress theme is in [`wordpress-theme/techpulse-korea/`](./wordpress-theme/techpulse-korea/). It includes the redesigned front page, shared site header/footer, editable WordPress page and post templates, archive/search/404 layouts, mobile navigation, a persistent light/dark theme toggle, and internal routes for service, area, team, article, and registration pages. Shared page transitions, staggered card entrances, and interactive controls honor reduced-motion preferences.

To install it after WordPress is available:

1. Zip the `techpulse-korea` theme folder, or use the provided `wordpress-theme/dwell-washington-theme.zip` package.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**, upload the ZIP, then activate it.
3. Set a static homepage under **Settings → Reading**. The theme's `front-page.php` is used for the homepage. Assign the `news` page as the Posts page to use the theme's article archive.
4. Import the original WordPress pages/posts or create pages in the editor. The theme automatically uses those page contents and published posts.
5. Create a menu under **Appearance → Menus** and assign it to **Primary navigation**. Existing links to the old site are redirected to internal routes. If you create a published WordPress page with a matching slug, its editor content is used instead.
6. To edit a built-in page, create a WordPress page with one of these slugs: `residential`, `buy`, `selling`, `properties`, `perfect-home-finder`, `whats-my-home-worth`, `mortgage-calculator`, `commercial-for-sale`, `business`, `recent-properties`, `recently-sold`, `virginia`, `maryland`, `washington-d-c`, `our-areas`, `our-agents`, `news`, `registration`, `paper-subscription`, or `contact`. Until then, the internal route renders a built-in page.

The theme does not overwrite existing WordPress content or automatically create pages. Dynamic listings also require a listing feed or other approved data source; county IDX and area maps are intentionally omitted.

## Important: not yet a production WordPress site

The theme package is prepared but not installed on DreamHost. This workspace is not connected to a WordPress database or mail service. The registration, file-upload, newsletter, and paper-subscription forms are front-end demonstrations and do **not** transmit or save data. Do not collect real personal information through them.

WordPress installation, administrator access, secure file handling, and email notifications remain outstanding. An authorized DreamHost account holder must install WordPress and the theme; do not put account passwords or other secrets in this folder.

## DreamHost custom-domain email guide

After the domain and mail service are active:

1. Sign in to the DreamHost Panel.
2. Open **Mail → Manage Email**, then choose the option to create an email address.
3. Enter the mailbox name (for example, `info`) and select `techpulsekorea.com`.
4. Set a strong, unique password and choose the mailbox settings, then create the address.
5. In the panel, confirm that mail routing and the required MX records are configured. If DNS is hosted elsewhere, add the MX records DreamHost lists for the domain at that DNS provider.
6. Sign in to DreamHost webmail at `https://webmail.dreamhost.com`, or use the IMAP/SMTP server settings shown in the panel to connect an email app.
7. Send a test message both to and from the new address.

DreamHost's panel labels and mail settings can change; use the current values shown in the account rather than copying server settings from an old guide.

## Editing and uploading content

### This preview

The static preview is a hand-edited HTML file, not a WordPress editor. Update `redesign.html` in a code editor and place any new local images in the project directory, then reference them with relative paths. Content and forms are not published or saved to a CMS.

### After WordPress is installed

1. Open `https://techpulsekorea.com/wp-admin` and sign in with the administrator account created during installation.
2. To edit a page, open **Pages → All Pages**, select the page, make changes, and preview before updating.
3. To add a genuine article, open **Posts → Add New**, add the title and content, set categories and a featured image, preview, then publish. Do not publish AI-generated posts.
4. To upload images or documents, open **Media → Add New** (or use the media picker while editing). Add descriptive alt text to images and only upload files you have permission to publish.
5. Use **Appearance → Menus** to set navigation. The theme's visual design is in `style.css`; avoid changing theme files from the dashboard because updates can overwrite edits.
6. Install and configure a trusted form plugin before using registration/subscription forms. Enable admin email notifications and, if accepting uploads, restrict file types/size and access, set retention rules, and test delivery. The included preview form is not a secure upload endpoint.
7. Back up the site before changing themes, plugins, or important settings.

The production theme, administrator login, custom-domain email, and working registration/subscription processing still need to be configured in the DreamHost WordPress installation.
