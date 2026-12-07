#!/usr/bin/env python3
"""Receive a public WordPress export captured from its same-origin browser session."""

from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
import json
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "data" / "live-site-export.json"
MEDIA_OUTPUT = ROOT / "data" / "live-site-media.json"
ALLOWED_ORIGINS = {"https://techpulsekorea.com"}
MAX_BODY_BYTES = 100 * 1024 * 1024


class ExportHandler(BaseHTTPRequestHandler):
    def _cors_headers(self):
        origin = self.headers.get("Origin")
        if origin in ALLOWED_ORIGINS:
            self.send_header("Access-Control-Allow-Origin", origin)
            self.send_header("Vary", "Origin")
            self.send_header("Access-Control-Allow-Methods", "POST, OPTIONS")
            self.send_header("Access-Control-Allow-Headers", "Content-Type")
            if self.headers.get("Access-Control-Request-Private-Network") == "true":
                self.send_header("Access-Control-Allow-Private-Network", "true")

    def _reply(self, status, payload):
        body = json.dumps(payload).encode("utf-8")
        self.send_response(status)
        self._cors_headers()
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def do_OPTIONS(self):
        self.send_response(204)
        self._cors_headers()
        self.send_header("Access-Control-Max-Age", "600")
        self.end_headers()

    def do_GET(self):
        if self.path == "/health":
            self._reply(200, {"ready": True})
            return
        self._reply(404, {"error": "Not found"})

    def do_POST(self):
        if self.path not in {"/capture", "/capture-media"}:
            self._reply(404, {"error": "Not found"})
            return
        if self.headers.get("Origin") not in ALLOWED_ORIGINS:
            self._reply(403, {"error": "Unexpected origin"})
            return

        try:
            length = int(self.headers.get("Content-Length", "0"))
        except ValueError:
            self._reply(400, {"error": "Invalid content length"})
            return
        if length <= 0 or length > MAX_BODY_BYTES:
            self._reply(413, {"error": "Export size is invalid"})
            return

        try:
            payload = json.loads(self.rfile.read(length))
        except json.JSONDecodeError:
            self._reply(400, {"error": "Invalid JSON export"})
            return
        if self.path == "/capture-media":
            records = payload.get("media") if isinstance(payload, dict) else None
            if not isinstance(records, list) or not all(isinstance(record, dict) for record in records):
                self._reply(400, {"error": "Media export must contain a media array"})
                return
            output = MEDIA_OUTPUT
            response = {"saved": True, "media": len(records)}
        else:
            if not isinstance(payload, dict) or not isinstance(payload.get("posts"), list) or not isinstance(payload.get("pages"), list):
                self._reply(400, {"error": "Export must contain posts and pages arrays"})
                return
            records = payload
            output = OUTPUT
            response = {"saved": True, "posts": len(records["posts"]), "pages": len(records["pages"])}

        output.parent.mkdir(parents=True, exist_ok=True)
        temporary = output.with_suffix(".json.tmp")
        temporary.write_text(json.dumps(records, ensure_ascii=False), encoding="utf-8")
        temporary.replace(output)
        self._reply(200, response)

    def log_message(self, format, *args):
        print("export receiver:", format % args)


if __name__ == "__main__":
    server = ThreadingHTTPServer(("127.0.0.1", 8001), ExportHandler)
    print("Export receiver ready at http://127.0.0.1:8001")
    server.serve_forever()
