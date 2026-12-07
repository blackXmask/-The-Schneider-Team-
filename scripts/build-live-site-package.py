#!/usr/bin/env python3
"""Package captured TechPulse editorial content and its original image assets."""

import argparse
from concurrent.futures import ThreadPoolExecutor, as_completed
from datetime import datetime, timezone
from email.utils import format_datetime
from html import escape, unescape
from html.parser import HTMLParser
import json
import re
from pathlib import Path
import shutil
from urllib.error import HTTPError, URLError
from urllib.parse import quote, unquote, urlsplit, urlunsplit
from urllib.request import Request, urlopen
import xml.etree.ElementTree as ET
import hashlib
import zipfile


ROOT = Path(__file__).resolve().parents[1]
SOURCE_EXPORT = ROOT / "data" / "live-site-export.json"
SOURCE_MEDIA_EXPORT = ROOT / "data" / "live-site-media.json"
CONTENT_EXPORT = ROOT / "data" / "live-site-content.json"
WXR_EXPORT = ROOT / "data" / "techpulse-wordpress-import.xml"
DOWNLOAD_REPORT = ROOT / "data" / "source-media-download-errors.json"
THEME_ROOT = ROOT / "wordpress-theme" / "techpulse-korea"
SOURCE_MEDIA_ROOT = ROOT / "data" / "source-media"
MEDIA_BUNDLE = ROOT / "data" / "techpulse-media-bundle.zip"
MEDIA_MAP_PATH = THEME_ROOT / "assets" / "imported" / "media-map.json"
THEME_MEDIA_URL = "https://techpulsekorea.com/wp-content/uploads/techpulse-import/"
PREVIEW_MEDIA_URL = "data/source-media/"
THEME_PREVIEW_MEDIA_URL = "wordpress-theme/techpulse-korea/assets/imported/"
ALLOWED_HOSTS = {
    "admin.agentfire.com",
    "assets.agentfire2.com",
    "assets.agentfire3.com",
    "dwellwashington.com",
    "images.unsplash.com",
    "techpulsekorea.com",
    "www.dwellwashington.com",
    "www.techpulsekorea.com",
}
IMAGE_EXTENSIONS = {".avif", ".gif", ".jpeg", ".jpg", ".png", ".svg", ".webp"}
MAX_IMAGE_BYTES = 32 * 1024 * 1024
_REPLACER_CACHE = {}

NAMESPACES = {
    "content": "http://purl.org/rss/1.0/modules/content/",
    "dc": "http://purl.org/dc/elements/1.1/",
    "excerpt": "http://wordpress.org/export/1.2/excerpt/",
    "wp": "http://wordpress.org/export/1.2/",
}
for prefix, namespace in NAMESPACES.items():
    ET.register_namespace(prefix, namespace)


def element(parent, name, value=None, attributes=None):
    clean_attributes = {
        key: "".join(
            character
            for character in str(attribute_value)
            if ord(character) in {9, 10, 13}
            or 0x20 <= ord(character) <= 0xD7FF
            or 0xE000 <= ord(character) <= 0xFFFD
            or 0x10000 <= ord(character) <= 0x10FFFF
        )
        for key, attribute_value in (attributes or {}).items()
    }
    child = ET.SubElement(parent, name, clean_attributes)
    if value is not None:
        child.text = "".join(
            character
            for character in str(value)
            if ord(character) in {9, 10, 13}
            or 0x20 <= ord(character) <= 0xD7FF
            or 0xE000 <= ord(character) <= 0xFFFD
            or 0x10000 <= ord(character) <= 0x10FFFF
        )
    return child


def source_title(record):
    return unescape(record.get("title", {}).get("rendered", "")).strip()


def is_property_page(record):
    slug = record.get("slug", "")
    title = re.sub(r"<[^>]*>", "", source_title(record))
    return bool(re.match(r"^\d", slug)) or bool(re.match(r"^\d", title))


def canonical_url(value):
    value = unescape(value.strip())
    parsed = urlsplit(value)
    if parsed.scheme not in {"http", "https"} or parsed.hostname not in ALLOWED_HOSTS:
        return None
    if Path(parsed.path).suffix.lower() not in IMAGE_EXTENSIONS:
        return None
    path = quote(parsed.path, safe="/%:@!$&'()*+,;=-._~")
    query = quote(parsed.query, safe="=&?/:;+,%@!$'()*~-._")
    return urlunsplit((parsed.scheme, parsed.netloc, path, query, ""))


class ImageURLParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.urls = set()

    def _add(self, value):
        if not value:
            return
        url = canonical_url(value.split()[0].rstrip(","))
        if url:
            self.urls.add(url)

    def handle_starttag(self, tag, attrs):
        attributes = dict(attrs)
        if tag in {"img", "source"}:
            for name in ("src", "data-src", "data-lazy-src", "data-original"):
                self._add(attributes.get(name))
            for name in ("srcset", "data-srcset", "data-lazy-srcset"):
                candidates = attributes.get(name, "").split(",")
                if candidates and candidates[0].strip():
                    self._add(candidates[0].strip().split()[0])
        for match in re.findall(r"url\([\"']?(https?://[^)\"'\s]+)", attributes.get("style", ""), re.IGNORECASE):
            self._add(match)


def parse_image_urls(markup):
    parser = ImageURLParser()
    parser.feed(markup or "")
    return parser.urls


def filtered_records(source):
    posts = [record for record in source["posts"] if record.get("status") == "publish"]
    pages = [
        record for record in source["pages"]
        if record.get("status") == "publish"
        and record.get("slug") not in {"home-new", "sitemap"}
        and not is_property_page(record)
    ]
    return posts, pages


def collect_media_urls(source, posts, pages, media):
    urls = set()
    for record in posts + pages:
        urls.update(parse_image_urls(record.get("content", {}).get("rendered", "")))
        for media in record.get("_embedded", {}).get("wp:featuredmedia", []):
            url = canonical_url(media.get("source_url", ""))
            if url:
                urls.add(url)

    for record in media:
        url = canonical_url(record.get("source_url", ""))
        if url:
            urls.add(url)

    urls.update(collect_design_media_urls(source))
    return sorted(urls)


def collect_design_media_urls(source):
    urls = set()
    for image in source.get("homeImages", []):
        for value in image.get("attributes", {}).values():
            if value:
                urls.update(url for url in parse_image_urls(f'<img src="{escape(value, quote=True)}">') if "AUTOx380" in url)
    for path in (ROOT / "redesign.html", THEME_ROOT / "front-page.php"):
        if path.exists():
            markup = path.read_text(encoding="utf-8")
            urls.update(parse_image_urls(markup))
            for candidate in re.findall(r"url\([\"']?(https?://[^)\"'\s]+)", markup, re.IGNORECASE):
                url = canonical_url(candidate)
                if url:
                    urls.add(url)
    return urls


def media_relative_path(url):
    parsed = urlsplit(url)
    path = unquote(parsed.path).lstrip("/")
    if not path or ".." in Path(path).parts:
        raise ValueError(f"Unsafe image path in {url}")
    if parsed.hostname != "assets.agentfire3.com":
        path = f"external/{parsed.hostname}/{path}"
    if parsed.query:
        digest = hashlib.sha256(parsed.query.encode("utf-8")).hexdigest()[:12]
        original = Path(path)
        path = str(original.with_name(f"{original.stem}-{digest}{original.suffix}"))
    return path


def download_one(url):
    relative_path = media_relative_path(url)
    destination = SOURCE_MEDIA_ROOT / relative_path
    if destination.is_file() and destination.stat().st_size:
        return url, relative_path, None

    request = Request(url, headers={"User-Agent": "Mozilla/5.0 TechPulse content archive"})
    try:
        with urlopen(request, timeout=30) as response:
            payload = response.read(MAX_IMAGE_BYTES + 1)
            if len(payload) > MAX_IMAGE_BYTES:
                return url, relative_path, "image exceeds 32 MiB"
            if not response.headers.get("Content-Type", "").lower().startswith("image/"):
                return url, relative_path, f"unexpected content type {response.headers.get('Content-Type', 'unknown')}"
        destination.parent.mkdir(parents=True, exist_ok=True)
        temporary = destination.with_suffix(destination.suffix + ".tmp")
        temporary.write_bytes(payload)
        temporary.replace(destination)
        return url, relative_path, None
    except (HTTPError, URLError, TimeoutError, OSError) as error:
        return url, relative_path, str(error)


def download_media(urls):
    mapping = {}
    failures = []
    with ThreadPoolExecutor(max_workers=8) as pool:
        futures = [pool.submit(download_one, url) for url in urls]
        for future in as_completed(futures):
            url, relative_path, error = future.result()
            if error:
                failures.append((url, error))
            else:
                mapping[url] = relative_path
    return mapping, failures


def replace_image_urls(value, mapping, base_url):
    if not mapping or not value:
        return value
    cache_key = (id(mapping), base_url)
    if cache_key not in _REPLACER_CACHE:
        replacements = {}
        for source_url, relative_path in mapping.items():
            target_url = base_url + relative_path
            replacements[source_url] = target_url
            replacements[escape(source_url, quote=True)] = escape(target_url, quote=True)
            decoded_url = unquote(source_url)
            replacements[decoded_url] = target_url
            replacements[escape(decoded_url, quote=True)] = escape(target_url, quote=True)
        pattern = re.compile("|".join(re.escape(key) for key in sorted(replacements, key=len, reverse=True)))
        _REPLACER_CACHE[cache_key] = (pattern, replacements)
    pattern, replacements = _REPLACER_CACHE[cache_key]
    return pattern.sub(lambda match: replacements[match.group(0)], value)


def prepare_html_content(value, mapping, base_url):
    value = replace_image_urls(value, mapping, base_url)

    def prepare_image(match, tag_name="img"):
        tag = match.group(0)
        lazy_source = re.search(r"\s+(?:data-src|data-lazy-src|data-original|srcset|data-srcset|data-lazy-srcset)\s*=\s*([\"'])(.*?)\1", tag, flags=re.IGNORECASE | re.DOTALL)
        current_source = re.search(r"\s+src\s*=\s*([\"'])(.*?)\1", tag, flags=re.IGNORECASE | re.DOTALL)
        if lazy_source and not current_source:
            quote = lazy_source.group(1)
            candidate = lazy_source.group(2).split(",", 1)[0].strip()
            source = candidate.split()[0] if candidate else ""
            if source:
                closing = "/>" if tag.rstrip().endswith("/>") else ">"
                tag = tag[:tag.rfind(">")] + f' src="{source}"' + closing
        elif lazy_source and current_source and tag_name == "img" and current_source.group(2).startswith("data:"):
            quote = lazy_source.group(1)
            candidate = lazy_source.group(2).split(",", 1)[0].strip()
            source = candidate.split()[0] if candidate else ""
            if source:
                tag = tag[:current_source.start()] + f" src={quote}{source}{quote}" + tag[current_source.end():]
        tag = re.sub(r"\s+(?:srcset|sizes|data-srcset|data-lazy-srcset|data-src|data-lazy-src|data-original)\s*=\s*([\"']).*?\1", "", tag, flags=re.IGNORECASE | re.DOTALL)
        return tag

    value = re.sub(r"<img\b[^>]*>", lambda match: prepare_image(match, "img"), value, flags=re.IGNORECASE | re.DOTALL)
    return re.sub(r"<source\b[^>]*>", lambda match: prepare_image(match, "source"), value, flags=re.IGNORECASE | re.DOTALL)


def local_content_record(record, mapping, media_by_id):
    featured = media_by_id.get(record.get("featured_media"))
    featured_url = canonical_url(featured.get("source_url", "")) if featured else None
    return {
        "id": record["id"],
        "slug": record.get("slug", ""),
        "date": record.get("date", ""),
        "title": source_title(record),
        "link": record.get("link", ""),
        "excerpt": prepare_html_content(record.get("excerpt", {}).get("rendered", ""), mapping, PREVIEW_MEDIA_URL),
        "content": prepare_html_content(record.get("content", {}).get("rendered", ""), mapping, PREVIEW_MEDIA_URL),
        "featured_image": PREVIEW_MEDIA_URL + mapping[featured_url] if featured_url in mapping else "",
    }


def append_wxr_item(channel, record, post_type, mapping, media_by_id):
    item = ET.SubElement(channel, "item")
    title = source_title(record)
    link = record.get("link", "")
    content = record.get("content", {}).get("rendered", "")
    excerpt = record.get("excerpt", {}).get("rendered", "")
    content = prepare_html_content(content, mapping, THEME_MEDIA_URL)
    excerpt = prepare_html_content(excerpt, mapping, THEME_MEDIA_URL)

    try:
        source_date = datetime.fromisoformat(record["date"].replace("Z", "+00:00"))
    except (KeyError, ValueError):
        source_date = datetime(1970, 1, 1, tzinfo=timezone.utc)
    if source_date.tzinfo is None:
        source_date = source_date.replace(tzinfo=timezone.utc)
    date_gmt = source_date.astimezone(timezone.utc)

    element(item, "title", title)
    element(item, "link", link)
    element(item, "pubDate", format_datetime(date_gmt))
    element(item, f"{{{NAMESPACES['dc']}}}creator", "techpulse_import")
    element(item, "guid", link, {"isPermaLink": "false"})
    element(item, "description", re.sub(r"<[^>]+>", " ", unescape(excerpt)).strip())
    element(item, f"{{{NAMESPACES['content']}}}encoded", content)
    element(item, f"{{{NAMESPACES['excerpt']}}}encoded", excerpt)
    element(item, f"{{{NAMESPACES['wp']}}}post_id", record["id"])
    element(item, f"{{{NAMESPACES['wp']}}}post_date", source_date.strftime("%Y-%m-%d %H:%M:%S"))
    element(item, f"{{{NAMESPACES['wp']}}}post_date_gmt", date_gmt.strftime("%Y-%m-%d %H:%M:%S"))
    element(item, f"{{{NAMESPACES['wp']}}}comment_status", "closed")
    element(item, f"{{{NAMESPACES['wp']}}}ping_status", "closed")
    element(item, f"{{{NAMESPACES['wp']}}}post_name", record.get("slug", ""))
    element(item, f"{{{NAMESPACES['wp']}}}status", "publish")
    element(item, f"{{{NAMESPACES['wp']}}}post_parent", 0)
    element(item, f"{{{NAMESPACES['wp']}}}menu_order", 0)
    element(item, f"{{{NAMESPACES['wp']}}}post_type", post_type)
    element(item, f"{{{NAMESPACES['wp']}}}is_sticky", 0)
    if "post" == post_type:
        featured = media_by_id.get(record.get("featured_media"))
        featured_url = canonical_url(featured.get("source_url", "")) if featured else None
        if featured_url and featured_url in mapping:
            postmeta = ET.SubElement(item, f"{{{NAMESPACES['wp']}}}postmeta")
            element(postmeta, f"{{{NAMESPACES['wp']}}}meta_key", "_thumbnail_id")
            element(postmeta, f"{{{NAMESPACES['wp']}}}meta_value", record["featured_media"])


def append_wxr_attachment(channel, media, mapping):
    url = canonical_url(media.get("source_url", ""))
    if not url or url not in mapping:
        return
    relative_path = mapping[url]
    item = ET.SubElement(channel, "item")
    title = media.get("title", {}).get("rendered", "") or Path(relative_path).name
    element(item, "title", unescape(title))
    element(item, "link", url)
    element(item, "pubDate", format_datetime(datetime(2025, 1, 1, tzinfo=timezone.utc)))
    element(item, f"{{{NAMESPACES['dc']}}}creator", "techpulse_import")
    element(item, "guid", url, {"isPermaLink": "false"})
    element(item, f"{{{NAMESPACES['wp']}}}post_id", media["id"])
    element(item, f"{{{NAMESPACES['wp']}}}post_date", "2025-01-01 00:00:00")
    element(item, f"{{{NAMESPACES['wp']}}}post_date_gmt", "2025-01-01 00:00:00")
    element(item, f"{{{NAMESPACES['wp']}}}comment_status", "closed")
    element(item, f"{{{NAMESPACES['wp']}}}ping_status", "closed")
    element(item, f"{{{NAMESPACES['wp']}}}post_name", Path(relative_path).stem)
    element(item, f"{{{NAMESPACES['wp']}}}status", "inherit")
    element(item, f"{{{NAMESPACES['wp']}}}post_parent", 0)
    element(item, f"{{{NAMESPACES['wp']}}}menu_order", 0)
    element(item, f"{{{NAMESPACES['wp']}}}post_type", "attachment")
    element(item, f"{{{NAMESPACES['wp']}}}attachment_url", THEME_MEDIA_URL + relative_path)
    element(item, f"{{{NAMESPACES['wp']}}}post_mime_type", media.get("mime_type", "image/jpeg"))
    alt_text = media.get("alt_text", "")
    if alt_text:
        postmeta = ET.SubElement(item, f"{{{NAMESPACES['wp']}}}postmeta")
        element(postmeta, f"{{{NAMESPACES['wp']}}}meta_key", "_wp_attachment_image_alt")
        element(postmeta, f"{{{NAMESPACES['wp']}}}meta_value", alt_text)


def write_exports(source, posts, pages, media, mapping, failures):
    media_by_id = {record["id"]: record for record in media}
    theme_urls = collect_design_media_urls(source)
    theme_mapping = {url: mapping[url] for url in theme_urls if url in mapping}
    MEDIA_MAP_PATH.parent.mkdir(parents=True, exist_ok=True)
    MEDIA_MAP_PATH.write_text(json.dumps(theme_mapping, ensure_ascii=False, indent=2), encoding="utf-8")
    for relative_path in theme_mapping.values():
        source_path = SOURCE_MEDIA_ROOT / relative_path
        destination = THEME_ROOT / "assets" / "imported" / relative_path
        if source_path.is_file():
            destination.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(source_path, destination)

    content = {
        "source": source.get("source", ""),
        "capturedAt": source.get("capturedAt", ""),
        "posts": [local_content_record(record, mapping, media_by_id) for record in posts],
        "pages": [local_content_record(record, mapping, media_by_id) for record in pages],
    }
    CONTENT_EXPORT.parent.mkdir(parents=True, exist_ok=True)
    CONTENT_EXPORT.write_text(json.dumps(content, ensure_ascii=False), encoding="utf-8")

    rss = ET.Element("rss", {"version": "2.0"})
    channel = ET.SubElement(rss, "channel")
    element(channel, "title", "TechPulse Korea original content")
    element(channel, "link", "https://techpulsekorea.com/")
    element(channel, "description", "Original published pages and articles captured for the redesign.")
    element(channel, f"{{{NAMESPACES['wp']}}}wxr_version", "1.2")
    element(channel, f"{{{NAMESPACES['wp']}}}base_site_url", "https://techpulsekorea.com")
    element(channel, f"{{{NAMESPACES['wp']}}}base_blog_url", "https://techpulsekorea.com")
    author = ET.SubElement(channel, f"{{{NAMESPACES['wp']}}}author")
    element(author, f"{{{NAMESPACES['wp']}}}author_id", 1)
    element(author, f"{{{NAMESPACES['wp']}}}author_login", "techpulse_import")
    element(author, f"{{{NAMESPACES['wp']}}}author_display_name", "Original content import")

    for record in media:
        append_wxr_attachment(channel, record, mapping)
    for record in posts:
        append_wxr_item(channel, record, "post", mapping, media_by_id)
    for record in pages:
        append_wxr_item(channel, record, "page", mapping, media_by_id)

    ET.indent(rss, space="  ")
    WXR_EXPORT.parent.mkdir(parents=True, exist_ok=True)
    ET.ElementTree(rss).write(WXR_EXPORT, encoding="utf-8", xml_declaration=True)

    with zipfile.ZipFile(MEDIA_BUNDLE, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=6) as archive:
        for relative_path in sorted(set(mapping.values())):
            path = SOURCE_MEDIA_ROOT / relative_path
            if path.is_file():
                archive.write(path, f"techpulse-import/{relative_path}")

    DOWNLOAD_REPORT.write_text(
        json.dumps(
            [{"url": url, "error": error} for url, error in failures],
            ensure_ascii=False,
            indent=2,
        ),
        encoding="utf-8",
    )

    preview_path = ROOT / "redesign.html"
    if preview_path.is_file():
        markup = preview_path.read_text(encoding="utf-8")
        markup = replace_image_urls(markup, theme_mapping, THEME_PREVIEW_MEDIA_URL)
        markup = markup.replace(
            'const base="https://assets.agentfire3.com/uploads/sites/2256/";',
            f'const base="{THEME_PREVIEW_MEDIA_URL}uploads/sites/2256/";',
        )
        preview_path.write_text(markup, encoding="utf-8")

    front_page_path = THEME_ROOT / "front-page.php"
    if front_page_path.is_file():
        markup = front_page_path.read_text(encoding="utf-8")
        markup = replace_image_urls(markup, theme_mapping, THEME_MEDIA_URL)
        front_page_path.write_text(markup, encoding="utf-8")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--dry-run", action="store_true", help="Count source records and images without downloading or writing exports.")
    args = parser.parse_args()

    source = json.loads(SOURCE_EXPORT.read_text(encoding="utf-8"))
    media_records = json.loads(SOURCE_MEDIA_EXPORT.read_text(encoding="utf-8"))
    posts, pages = filtered_records(source)
    featured_ids = {record.get("featured_media") for record in posts + pages if record.get("featured_media")}
    media = [record for record in media_records if record.get("id") in featured_ids]
    missing_media = featured_ids - {record.get("id") for record in media}
    if missing_media:
        raise ValueError(f"Featured media metadata is missing for {len(missing_media)} editorial records")
    urls = collect_media_urls(source, posts, pages, media)
    print(f"Editorial records: {len(posts)} posts, {len(pages)} non-listing pages")
    print(f"Image assets to package: {len(urls)}")
    if args.dry_run:
        return

    mapping, failures = download_media(urls)
    write_exports(source, posts, pages, media, mapping, failures)
    print(f"Downloaded or already present: {len(mapping)}")
    print(f"Export files: {CONTENT_EXPORT}, {WXR_EXPORT}, {MEDIA_BUNDLE}, {DOWNLOAD_REPORT}")
    if failures:
        print(f"Images still linked to their source URL because the server denied copying: {len(failures)}")


if __name__ == "__main__":
    main()
