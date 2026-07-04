from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
import http.client, re, os
from datetime import datetime
BACKEND = "127.0.0.1"
LOG = "/app/Petukhov_Web_WAF/waf.log"
os.makedirs("/app/Petukhov_Web_WAF", exist_ok=True)

class WAF(BaseHTTPRequestHandler):
    def request(self):
        size = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(size)
        data = self.path + " " + body.decode(errors="ignore")

        rule = r"(?i)(or\+1%3d1|or\s+1=1|union|sqlite_master|group_concat)"

        if re.search(rule, data):
            with open(LOG, "a") as f:
                f.write(f"{datetime.now()}) BLOCKED {data}\n")

            page = b"<h1>Request blocked by WAF</h1><p>SQL injection detected</p>"
            self.send_response(403)
            self.send_header("Content-Type", "text/html")
            self.end_headers()
            self.wfile.write(page)
            return

        conn = http.client.HTTPConnection(BACKEND, 8080)
        headers = {"Content-Type": self.headers.get("Content-Type", "application/x-www-form-urlencoded"), "Cookie": self.headers.get("Cookie", "")}
        conn.request(self.command, self.path, body or None, headers)
        response = conn.getresponse()
        content = response.read()

        self.send_response(response.status)
        for name, value in response.getheaders():
            if name.lower() not in ("content-length", "connection"):
                self.send_header(name, value)

        self.end_headers()
        self.wfile.write(content)
    do_GET = request
    do_POST = request

ThreadingHTTPServer(("0.0.0.0", 8081), WAF).serve_forever()
