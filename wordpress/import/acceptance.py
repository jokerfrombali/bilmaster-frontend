#!/usr/bin/env python3
"""Приёмка по разделу 5 ТЗ: обходит все URL из sitemap_index.xml и проверяет
200 OK, один H1, Title, Description, валидный JSON-LD, хлебные крошки, 0 доноров и украинского в HTML, битые картинки.
Запуск: python3 -I acceptance.py http://localhost:8120  → отчёт acceptance-report.json
"""
import json, re, sys, urllib.request, concurrent.futures as cf
from collections import Counter
from pathlib import Path

BASE = sys.argv[1].rstrip("/") if len(sys.argv) > 1 else "http://localhost:8120"
DONOR = re.compile(r"fortu\.ru|weekend-billiard|Фортун|109-93-53|\bWBC\b", re.I)
UA = re.compile(r"[іїєґІЇЄҐ]")


def get(url, timeout=60):
    req = urllib.request.Request(url, headers={"User-Agent": "BilMaster-acceptance"})
    try:
        with urllib.request.urlopen(req, timeout=timeout) as r:
            return r.status, r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        return e.code, ""
    except Exception as e:
        return 0, str(e)


def sitemap_urls():
    _, idx = get(BASE + "/sitemap_index.xml")
    urls = []
    for sm in re.findall(r"<loc>([^<]+)</loc>", idx):
        _, x = get(sm)
        urls += re.findall(r"<loc>([^<]+)</loc>", x)
    return [u for u in dict.fromkeys(urls) if not re.search(r"\.(jpe?g|png|webp)$", u)]


def check(url):
    st, h = get(url)
    r = {"url": url, "status": st}
    if st != 200:
        return r
    text = re.sub(r"<script(?![^>]*ld\+json)[^>]*>.*?</script>|<style.*?</style>", " ", h, flags=re.S)
    r["h1"] = len(re.findall(r"<h1[\s>]", h))
    r["title"] = bool(re.search(r"<title>[^<]{10,}</title>", h))
    r["desc"] = bool(re.search(r'<meta name="description" content="[^"]{30,}"', h))
    lds, bad = [], 0
    for m in re.findall(r'<script type="application/ld\+json"[^>]*>(.*?)</script>', h, re.S):
        try:
            d = json.loads(m)
            for g in (d.get("@graph") or [d]):
                t = g.get("@type")
                lds += t if isinstance(t, list) else [t]
        except Exception:
            bad += 1
    r["ld"] = sorted(set(map(str, lds)))
    r["ld_invalid"] = bad
    r["crumbs"] = "BreadcrumbList" in r["ld"]
    r["donor"] = DONOR.findall(text)[:3]
    r["ua"] = bool(UA.search(re.sub(r"<[^>]+>", " ", text)))
    r["robots_noindex"] = bool(re.search(r'<meta name=.robots. content=.[^"]*noindex', h))
    r["imgs"] = re.findall(r'<img[^>]+src="(' + re.escape(BASE) + r'/wp-content/uploads/catalog_photos/[^"]+)"', h)[:2]
    return r


def main():
    urls = sitemap_urls()
    extra = ["/", "/uslugi/peretyazhka-sukna/", "/robots.txt", "/llms.txt"]
    with cf.ThreadPoolExecutor(6) as ex:
        res = list(ex.map(check, urls))
    imgs = {i for r in res for i in r.get("imgs", [])}
    with cf.ThreadPoolExecutor(6) as ex:
        broken = [u for u, st in zip(imgs, ex.map(lambda u: get(u, 30)[0], imgs)) if st != 200]
    kind = lambda u: "product" if "/product/" in u else "filter" if re.search(r"/catalog/.+/(brand-|[0-9a-z-]+-(futov|mm)|[a-z-]+)/$", u) and u.count("/") > 5 else "catalog" if "/catalog/" in u else "brand" if "/brands/" in u else "blog" if "/blog/" in u else "page"
    summary = {
        "urls": len(res), "by_kind": Counter(kind(r["url"]) for r in res), "status": Counter(r["status"] for r in res),
        "no_single_h1": [r["url"] for r in res if r.get("h1") != 1][:20], "no_title": [r["url"] for r in res if r["status"] == 200 and not r.get("title")][:20],
        "no_desc": [r["url"] for r in res if r["status"] == 200 and not r.get("desc")][:20], "ld_invalid": [r["url"] for r in res if r.get("ld_invalid")][:20],
        "no_crumbs": [r["url"] for r in res if r["status"] == 200 and not r.get("crumbs") and r["url"].rstrip("/") != BASE][:20],
        "product_without_Product_ld": [r["url"] for r in res if "/product/" in r["url"] and "Product" not in r.get("ld", [])][:20],
        "donor_in_html": [(r["url"], r["donor"]) for r in res if r.get("donor")][:20], "ukrainian_in_html": [r["url"] for r in res if r.get("ua")][:20],
        "noindex_in_sitemap": [r["url"] for r in res if r.get("robots_noindex")][:20],
        "images_checked": len(imgs), "broken_images": broken[:20],
        "extra": {u: get(BASE + u)[0] for u in extra},
    }
    Path(__file__).with_name("acceptance-report.json").write_text(json.dumps({"summary": summary, "pages": res}, ensure_ascii=False, indent=1), encoding="utf-8")
    print(json.dumps(summary, ensure_ascii=False, indent=1, default=str))


if __name__ == "__main__":
    main()
