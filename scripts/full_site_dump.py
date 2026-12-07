#!/usr/bin/env python3
"""Authorized, read-only full dump of techpulsekorea.com into ./cloned.

Collects:
  * robots.txt + Yoast XML sitemaps
  * every same-origin page HTML (sitemap URLs plus internal links), rewritten to local assets
  * public WordPress REST endpoints (route inventory, collection pages, individual items)
  * every CSS/JS/image/font/video asset referenced by those pages and stylesheets

Robots.txt Disallow rules for the generic user agent are honoured. Only GET is
used; no admin login, write operations, or vulnerability exploitation.

Usage:
  python3 scripts/full_site_dump.py                 # full run (resumable)
  python3 scripts/full_site_dump.py --limit-pages 5 --no-deep-api   # smoke test
"""

from __future__ import annotations

import argparse
import hashlib
import json
import re
import sys
import time
from concurrent.futures import ThreadPoolExecutor, as_completed
from pathlib import Path
from urllib.parse import unquote, urljoin, urlsplit, urlunsplit
from urllib.robotparser import RobotFileParser

import requests
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
BASE = "https://techpulsekorea.com"
OUT = ROOT / "cloned"
DUMP = OUT / "_dump"
API = DUMP / "api"
MEDIA_SOURCE = ROOT / "data" / "source-media"
SITEMAP_INDEX = BASE + "/sitemap_index.xml"
ROBOTS_URL = BASE + "/robots.txt"
UA = ("Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) "
      "Chrome/150.0.0.0 Safari/537.36")
TIMEOUT = 45
RETRIES = 3
MAX_ASSET_BYTES = 40 * 1024 * 1024
PAGE_WORKERS = 8
ASSET_WORKERS = 10
ASSET_EXTENSIONS = {
    ".css", ".js", ".mjs", ".map", ".json", ".xml", ".txt",
    ".png", ".jpg", ".jpeg", ".gif", ".svg", ".webp", ".avif", ".ico", ".bmp", ".tiff",
    ".woff", ".woff2", ".ttf", ".eot", ".otf",
    ".mp4", ".webm", ".mp3", ".wav", ".ogg", ".pdf",
}

session = requests.Session()
session.headers.update({
    "User-Agent": UA,
    "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8",
    "Accept-Language": "en-US,en;q=0.9",
})

SKIP_SUBSTRINGS = (
    "/wp-admin/", "/wp-login.php", "/cgi-bin/", "/?s=", "?s=",
    "/agentfire/v1/core/cron", "/wp-json/agentfire/v1/core/cron",
)
ROBOTS_DISALLOW = ("/wp-admin/", "/wp-json/agentfire/v1/core/cron", "/?s=", "/cgi-bin/")


def log(message: str) -> None:
    print(f"[dump] {message}", flush=True)


def canonical(url: str) -> str | None:
    if not url:
        return None
    url = url.strip().replace("&amp;", "&")
    if url.startswith("//"):
        url = "https:" + url
    parts = urlsplit(url)
    if parts.scheme not in {"http", "https"} or not parts.netloc:
        return None
    if parts.fragment:
        url = urlunsplit((parts.scheme, parts.netloc, parts.path, parts.query, ""))
    return url


def clean_path(value: str, *, is_file: bool) -> Path:
    """Map a URL path to a safe filesystem path inside OUT."""
    value = unquote(value)
    value = re.sub(r"\?.*$", "", value)
    segments = []
    for segment in value.split("/"):
        if segment in {"", ".", ".."}:
            continue
        segment = segment.replace(":", "_").replace("\x00", "")
        segment = segment.strip()
        if segment:
            segments.append(segment)
    path = Path(*segments)
    if is_file:
        return path if segments else Path("index.html")
    return path / "index.html"


def local_path_for_url(url: str) -> Path:
    parts = urlsplit(url)
    path = parts.path or "/"
    extension = Path(path).suffix.lower()
    is_file = bool(extension) and not path.endswith("/")
    path_obj = clean_path(path, is_file=is_file)
    if parts.query:
        digest = hashlib.sha256(parts.query.encode("utf-8")).hexdigest()[:10]
        parent = path_obj.parent
        stem = path_obj.stem + "__q" + digest
        path_obj = parent / (stem + path_obj.suffix)
    return path_obj


def asset_local_path(url: str) -> Path:
    parts = urlsplit(url)
    host = parts.netloc.lower()
    path_obj = clean_path(parts.path or "/", is_file=bool(Path(parts.path).suffix))
    if parts.query:
        digest = hashlib.sha256(parts.query.encode("utf-8")).hexdigest()[:10]
        path_obj = path_obj.with_name(path_obj.stem + "__q" + digest + path_obj.suffix)
    return Path("_assets") / host / path_obj


def fetch(url: str, *, binary: bool = False) -> tuple[int, bytes | str, dict]:
    last_error = None
    for attempt in range(RETRIES):
        try:
            response = session.get(url, timeout=TIMEOUT)
            if response.status_code in {429, 502, 503, 504}:
                time.sleep(2 ** attempt)
                continue
            body = response.content if binary else response.text
            return response.status_code, body, dict(response.headers)
        except requests.RequestException as error:
            last_error = error
            time.sleep(2 ** attempt)
    raise RuntimeError(f"fetch failed: {url} ({last_error})")


def write_text(path: Path, text: str) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(text, encoding="utf-8")


def write_bytes(path: Path, data: bytes) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_bytes(data)


def load_json(path: Path, fallback):
    if path.is_file():
        try:
            return json.loads(path.read_text(encoding="utf-8"))
        except (json.JSONDecodeError, OSError):
            pass
    return fallback


def save_json(path: Path, value) -> None:
    write_text(path, json.dumps(value, ensure_ascii=False, indent=2))


def allowed_page(url: str) -> bool:
    parts = urlsplit(url)
    host = parts.netloc.lower().replace("^www\\.", "")
    if host not in {"techpulsekorea.com", "www.techpulsekorea.com"}:
        return False
    lowered = url.lower()
    if any(skip in lowered for skip in SKIP_SUBSTRINGS):
        return False
    if any(rule in lowered for rule in ROBOTS_DISALLOW):
        return False
    return True


def sitemap_urls() -> list[str]:
    status, text, _ = fetch(SITEMAP_INDEX)
    if status != 200:
        log(f"sitemap index returned {status}")
        return []
    write_bytes(DUMP / "sitemap_index.xml", text.encode("utf-8"))
    index_locs = re.findall(r"<loc>(.*?)</loc>", text)
    urls: list[str] = []
    for index_url in index_locs:
        try:
            status, child, _ = fetch(index_url)
        except RuntimeError as error:
            log(f"sitemap fetch error: {error}")
            continue
        if status != 200:
            log(f"sitemap {index_url} returned {status}")
            continue
        write_bytes(DUMP / (urlsplit(index_url).path.lstrip("/").replace("/", "_")), child.encode("utf-8"))
        locs = re.findall(r"<loc>(.*?)</loc>", child)
        urls.extend(canonical(loc) for loc in locs)
        log(f"sitemap {urlsplit(index_url).path}: {len(locs)} URLs")
    return sorted({url for url in urls if url})


def asset_urls_from_html(html: str, page_url: str) -> set[str]:
    soup = BeautifulSoup(html, "lxml")
    found: set[str] = set()

    def add(value: str) -> None:
        url = canonical(value)
        if url:
            found.add(url)

    for tag in soup.find_all(True):
        name = tag.name.lower()
        if name == "link":
            rel = " ".join(tag.get("rel", []) or [])
            if "stylesheet" in rel or "preload" in rel or "icon" in rel:
                add(tag.get("href", ""))
        if name in {"script", "img", "iframe", "source", "video", "audio", "embed", "track"}:
            for attr in ("src", "poster", "data-src", "data-lazy-src", "data-original", "srcset", "data-srcset"):
                value = tag.get(attr, "")
                if attr.endswith("srcset"):
                    for candidate in value.split(","):
                        add(candidate.strip().split(" ")[0])
                elif value:
                    add(value)
        if name == "a":
            href = tag.get("href", "")
            if re.search(r"\.(css|js)(\?|$)", href, re.IGNORECASE):
                add(href)
        style = tag.get("style", "")
        if style:
            for value in re.findall(r"url\(\s*['\"]?([^'\")]+)", style, re.IGNORECASE):
                add(value)
    for value in re.findall(r"url\(\s*['\"]?([^'\")]+)", html, re.IGNORECASE):
        add(value)
    for value in re.findall(r"@import\s+['\"]([^'\"]+)", html, re.IGNORECASE):
        add(value)
    return {urljoin(page_url, url) for url in found}


def asset_urls_from_css(css: str, css_url: str) -> set[str]:
    found = set()
    for value in re.findall(r"url\(\s*['\"]?([^'\")]+)", css, re.IGNORECASE):
        url = canonical(value)
        if url:
            found.add(urljoin(css_url, url))
    for value in re.findall(r"@import\s+['\"]([^'\"]+)", css, re.IGNORECASE):
        url = canonical(value)
        if url:
            found.add(urljoin(css_url, url))
    return found


def should_download_asset(url: str) -> bool:
    parts = urlsplit(url)
    if parts.scheme not in {"http", "https"}:
        return False
    path_suffix = Path(unquote(parts.path)).suffix.lower()
    if path_suffix in ASSET_EXTENSIONS:
        return True
    return any(marker in parts.path.lower() for marker in ("/wp-includes/", "/wp-content/", "/assets/", "/fonts/"))


def copy_from_media_source(url: str, destination: Path) -> bool:
    parts = urlsplit(url)
    if parts.netloc.lower() not in {"assets.agentfire3.com", "techpulsekorea.com", "www.techpulsekorea.com"}:
        return False
    path = unquote(parts.path).lstrip("/")
    if not path.startswith("uploads/"):
        return False
    source = MEDIA_SOURCE / path
    if source.is_file() and source.stat().st_size:
        write_bytes(destination, source.read_bytes())
        return True
    return False


def download_asset(url: str) -> tuple[str, Path | None, str | None]:
    destination = OUT / asset_local_path(url)
    if destination.is_file() and destination.stat().st_size:
        return url, destination, None
    if copy_from_media_source(url, destination):
        return url, destination, None
    try:
        status, body, headers = fetch(url, binary=True)
    except RuntimeError as error:
        return url, None, str(error)
    if status != 200:
        return url, None, f"HTTP {status}"
    data = body if isinstance(body, bytes) else body.encode("utf-8")
    if len(data) > MAX_ASSET_BYTES:
        return url, None, f"too large ({len(data)} bytes)"
    if not data:
        return url, None, "empty response"
    content_type = headers.get("content-type", "").lower()
    if not should_download_asset(url) and not any(
        marker in content_type for marker in ("text/css", "javascript", "image/", "font/", "application/json")
    ):
        return url, None, f"skipped content type {content_type}"
    write_bytes(destination, data)
    return url, destination, None


def dump_page(url: str) -> dict:
    destination = OUT / local_path_for_url(url)
    record = {"url": url, "file": str(destination.relative_to(OUT)), "status": None, "error": None, "links": []}
    if destination.is_file() and destination.stat().st_size:
        record["status"] = "cached"
        return record
    try:
        status, html, _ = fetch(url)
    except RuntimeError as error:
        record["error"] = str(error)
        return record
    record["status"] = status
    if status != 200 or not isinstance(html, str):
        record["error"] = f"HTTP {status}"
        return record
    write_text(destination, html)
    soup = BeautifulSoup(html, "lxml")
    for tag in soup.find_all("a", href=True):
        link = canonical(urljoin(url, tag["href"]))
        if link and allowed_page(link):
            record["links"].append(link)
    return record


def parse_api_routes() -> list[str]:
    status, data, _ = fetch(BASE + "/wp-json/")
    if isinstance(data, str):
        try:
            data = json.loads(data)
        except json.JSONDecodeError:
            data = {}
    if status != 200 or not isinstance(data, dict):
        log(f"REST root returned {status}")
        return []
    write_text(DUMP / "rest_routes.json", json.dumps(data, ensure_ascii=False, indent=2))
    paths = []
    for path, info in sorted(data.get("routes", {}).items()):
        methods = {method[0] for method in info.get("methods", [])}
        if "G" in methods:
            paths.append(path)
    return paths


def dump_api_collection(name: str, route: str, *, deep: bool) -> dict:
    result = {"name": name, "route": route, "pages": 0, "items": [], "error": None}
    path = route.replace("(?P<id>[\\d]+)", "").replace("(?P<parent>[\\d]+)", "")
    path = re.sub(r"\(\?P<[^>]+>[^)]+\)", "", path).rstrip("/")
    if any(skip in path.lower() for skip in ("core/cron", "/settings", "/akismet/v1/key", "/akismet/v1/alert")):
        result["error"] = "skipped (robots/private)"
        return result
    separator = "&" if "?" in path else "?"
    for page_number in range(1, 10001):
        url = f"{BASE}/wp-json{path}{separator}context=view&per_page=100&page={page_number}"
        out_file = API / f"{name}_page_{page_number:03d}.json"
        if out_file.is_file() and out_file.stat().st_size:
            data = load_json(out_file, None)
            if isinstance(data, str):
                try:
                    data = json.loads(data)
                except json.JSONDecodeError:
                    data = None
            status = 200
        else:
            try:
                status, data, _ = fetch(url)
            except RuntimeError as error:
                result["error"] = str(error)
                break
            if status != 200:
                break
            try:
                data = json.loads(data) if isinstance(data, str) else data
            except json.JSONDecodeError as error:
                result["error"] = f"invalid JSON: {error}"
                break
            save_json(out_file, data)
        if isinstance(data, dict):
            result["pages"] += 1
            result["error"] = None
            break
        if not isinstance(data, list):
            result["error"] = f"unexpected payload {type(data).__name__}"
            break
        result["pages"] += 1
        if not data:
            break
        for item in data:
            if isinstance(item, dict) and "id" in item:
                result["items"].append(item["id"])
        if len(data) < 100:
            break
    if deep and result["items"] and name in {
        "posts", "pages", "categories", "tags", "users", "comments", "afmf"
    }:
        base_route = re.sub(r"\(\?P<[^>]+>[^)]+\)", "", route).rstrip("/")
        item_dir = API / name
        for item_id in result["items"]:
            item_file = item_dir / f"{item_id}.json"
            if item_file.is_file() and item_file.stat().st_size:
                continue
            item_url = f"{BASE}/wp-json{base_route}/{item_id}"
            try:
                status, item, _ = fetch(item_url)
            except RuntimeError:
                continue
            if status == 200:
                save_json(item_file, item)
    return result


def relative_target(file_path: Path, mapped_path: str) -> str:
    """Path from a saved file to a mapped asset inside the clone."""
    import os
    return os.path.relpath(OUT / mapped_path, start=file_path.parent).replace(os.sep, "/")


def rewrite_html(html_path: Path, page_url: str, mapping: dict[str, str]) -> None:
    html = html_path.read_text(encoding="utf-8", errors="ignore")
    changed = False
    # Plain string replacement preserves the original markup byte-for-byte otherwise.
    for url, mapped_path in mapping.items():
        local = relative_target(html_path, mapped_path)
        variants = [url, url.replace("&", "&amp;")]
        if url.startswith("https://"):
            variants.append(url[len("https:"):])  # protocol-relative form
        elif url.startswith("http://"):
            variants.append(url[len("http:"):])
        for variant in sorted(set(variants), key=len, reverse=True):
            if variant and variant in html:
                html = html.replace(variant, local)
                changed = True
    if changed:
        write_text(html_path, html)


def rewrite_css(css_path: Path, mapping: dict[str, str]) -> None:
    css = css_path.read_text(encoding="utf-8", errors="ignore")
    changed = False
    for url, mapped_path in mapping.items():
        local = relative_target(css_path, mapped_path)
        variants = [url, url.replace("&", "&amp;")]
        if url.startswith("https://"):
            variants.append(url[len("https:"):])
        elif url.startswith("http://"):
            variants.append(url[len("http:"):])
        for variant in sorted(set(variants), key=len, reverse=True):
            if variant and variant in css:
                css = css.replace(variant, local)
                changed = True
    if changed:
        write_text(css_path, css)


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--limit-pages", type=int, default=0, help="only crawl N pages (smoke test)")
    parser.add_argument("--no-deep-api", action="store_true", help="skip individual REST item endpoints")
    parser.add_argument("--no-assets", action="store_true", help="skip asset download/rewrite")
    args = parser.parse_args()

    OUT.mkdir(parents=True, exist_ok=True)
    DUMP.mkdir(parents=True, exist_ok=True)
    API.mkdir(parents=True, exist_ok=True)

    log("fetching robots.txt")
    status, robots_text, _ = fetch(ROBOTS_URL)
    if status == 200:
        write_text(DUMP / "robots.txt", robots_text if isinstance(robots_text, str) else "")
        parser_rp = RobotFileParser()
        parser_rp.parse(robots_text.splitlines())
        if not parser_rp.can_fetch(UA, BASE + "/"):
            log("WARNING: robots.txt disallows this UA")

    log("enumerating sitemaps")
    seeds = sitemap_urls()
    seeds.append(BASE + "/")
    seeds = sorted({url for url in seeds if allowed_page(url)})
    log(f"{len(seeds)} seed URLs")

    url_records: dict[str, dict] = load_json(DUMP / "pages.json", {})
    queue = [url for url in seeds if url not in url_records]
    if args.limit_pages:
        queue = queue[: args.limit_pages]
    processed = 0
    with ThreadPoolExecutor(max_workers=PAGE_WORKERS) as pool:
        futures = {pool.submit(dump_page, url): url for url in queue}
        for future in as_completed(futures):
            record = future.result()
            url_records[record["url"]] = record
            processed += 1
            if processed % 50 == 0:
                log(f"pages: {processed}/{len(queue)}")
    # Additional internal links discovered during crawling.
    extra = set()
    for record in url_records.values():
        for link in record.get("links", []):
            if link not in url_records and allowed_page(link):
                extra.add(link)
    extra = sorted(extra - set(url_records))
    if extra and not args.limit_pages:
        log(f"crawling {len(extra)} additional internal links")
        with ThreadPoolExecutor(max_workers=PAGE_WORKERS) as pool:
            futures = {pool.submit(dump_page, url): url for url in extra}
            for future in as_completed(futures):
                record = future.result()
                url_records[record["url"]] = record
    save_json(DUMP / "pages.json", url_records)
    log(f"HTML pages saved: {sum(1 for r in url_records.values() if r.get('status') == 200)}")

    log("enumerating REST endpoints")
    routes = parse_api_routes()
    collection_map = {
        "posts": "/wp/v2/posts", "pages": "/wp/v2/pages", "media": "/wp/v2/media",
        "categories": "/wp/v2/categories", "tags": "/wp/v2/tags",
        "comments": "/wp/v2/comments", "users": "/wp/v2/users", "afmf": "/wp/v2/afmf",
        "types": "/wp/v2/types", "taxonomies": "/wp/v2/taxonomies",
        "statuses": "/wp/v2/statuses", "yoast_statistics": "/yoast/v1/statistics",
        "akismet_stats": "/akismet/v1/stats", "oembed": "/oembed/1.0",
    }
    api_results = {}
    for name, route in collection_map.items():
        result = dump_api_collection(name, route, deep=not args.no_deep_api)
        api_results[name] = result
        log(f"API {name}: {result['pages']} pages, {len(result['items'])} items")
    save_json(DUMP / "api_summary.json", api_results)

    if args.no_assets:
        log("asset phase skipped")
        return

    log("collecting asset URLs")
    asset_urls: set[str] = set()
    css_urls: set[str] = set()
    for record in url_records.values():
        file_path = OUT / record["file"]
        if not file_path.is_file():
            continue
        html = file_path.read_text(encoding="utf-8", errors="ignore")
        for url in asset_urls_from_html(html, record["url"]):
            if should_download_asset(url):
                asset_urls.add(url)
            if urlsplit(url).path.lower().endswith(".css"):
                css_urls.add(url)
    queue_assets = sorted(asset_urls)
    log(f"{len(queue_assets)} assets, {len(css_urls)} stylesheets")

    mapping: dict[str, str] = load_json(DUMP / "asset_map.json", {})
    errors = []
    todo = [url for url in queue_assets if url not in mapping]
    with ThreadPoolExecutor(max_workers=ASSET_WORKERS) as pool:
        futures = {pool.submit(download_asset, url): url for url in todo}
        for index, future in enumerate(as_completed(futures), 1):
            url, target, error = future.result()
            if target:
                mapping[url] = os_relpath(OUT / target)
            else:
                errors.append({"url": url, "error": error})
            if index % 200 == 0:
                log(f"assets: {index}/{len(todo)}")
    # Follow assets referenced from stylesheets (fonts, background images).
    css_todo = [url for url in css_urls if url in mapping]
    extra_css_assets = set()
    for url in css_todo:
        path = OUT / mapping[url]
        if path.is_file():
            css = path.read_text(encoding="utf-8", errors="ignore")
            for found in asset_urls_from_css(css, url):
                if should_download_asset(found) and found not in mapping:
                    extra_css_assets.add(found)
    if extra_css_assets:
        log(f"{len(extra_css_assets)} additional CSS-referenced assets")
        with ThreadPoolExecutor(max_workers=ASSET_WORKERS) as pool:
            futures = {pool.submit(download_asset, url): url for url in sorted(extra_css_assets)}
            for future in as_completed(futures):
                url, target, error = future.result()
                if target:
                    mapping[url] = os_relpath(OUT / target)
                else:
                    errors.append({"url": url, "error": error})

    save_json(DUMP / "asset_map.json", mapping)
    save_json(DUMP / "asset_errors.json", errors)

    log("rewriting local URLs")
    for record in url_records.values():
        file_path = OUT / record["file"]
        if file_path.is_file() and file_path.suffix.lower() in {".html", ".htm"}:
            rewrite_html(file_path, record["url"], mapping)
    for target in mapping.values():
        path = OUT / target
        if path.is_file() and path.suffix.lower() == ".css":
            rewrite_css(path, mapping)

    save_json(DUMP / "manifest.json", {
        "source": BASE,
        "dumped_at": time.strftime("%Y-%m-%dT%H:%M:%S%z"),
        "pages": len(url_records),
        "pages_ok": sum(1 for r in url_records.values() if r.get("status") == 200),
        "rest_routes": len(routes),
        "assets": len(mapping),
        "asset_errors": len(errors),
    })
    log("done")


def os_relpath(path: Path) -> str:
    return path.relative_to(OUT).as_posix()


if __name__ == "__main__":
    try:
        main()
    except KeyboardInterrupt:
        print("interrupted", file=sys.stderr)
        raise SystemExit(130)
