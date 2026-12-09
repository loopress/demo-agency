# Creates the site's two languages in Polylang, French (default) then English. Polylang keeps
# its languages as terms, which no Loopress resource writes, so they are seeded once per site
# through Polylang's own REST API. Idempotent: a language that already exists is left as it is.
#   python3 content/seed.py https://agency.local admin "<application password>" [ca-file]
import base64, json, ssl, sys, urllib.error, urllib.request

url, user, password = sys.argv[1:4]
context = ssl.create_default_context(cafile=sys.argv[4]) if len(sys.argv) > 4 else None
auth = "Basic " + base64.b64encode(f"{user}:{password}".encode()).decode()

LANGUAGES = [
    {"locale": "fr_FR", "slug": "fr", "name": "Français", "flag_code": "fr", "term_group": 0},
    {"locale": "en_GB", "slug": "en", "name": "English", "flag_code": "gb", "term_group": 1},
]


def call(path, method="GET", body=None):
    request = urllib.request.Request(f"{url}/wp-json/pll/v1/{path}", method=method,
                                     data=json.dumps(body).encode() if body else None,
                                     headers={"Authorization": auth, "Content-Type": "application/json"})
    return json.load(urllib.request.urlopen(request, context=context))


existing = {language["slug"] for language in call("languages")}
for language in LANGUAGES:
    if language["slug"] in existing:
        print(f"exists: {language['slug']}")
        continue
    call("languages", "POST", language)
    print(f"created: {language['slug']}")
