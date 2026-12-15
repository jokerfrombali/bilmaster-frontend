#!/usr/bin/env python3
"""Сборка единого пакета импорта BilMaster для WP-CLI (import/bundle.json).

Источники (локальные копии файлов проекта):
  * billiard-seo/seo_research/wp_products_seo_import.json — ЧПУ, H1, Yoast, alt, ключи 2 752 товаров
  * SEO-структура-каталога-и-продвижения-2752-товаров-2026-12-14.xlsx — дерево, 126 фильтров, дедуп
  * SEO-бильярдное-оборудование-Москва-РФ-2026-12-14.xlsx — 202 страницы, ТЗ, план H2–H3, перелинковка
  * fortu.ru / weekend-billiard.com catalog.db — описания, характеристики, фото, связи

Запуск: <venv с openpyxl и lxml>/python -I build_bundle.py
"""
import json, re, sqlite3, sys, html
from collections import Counter, defaultdict
from pathlib import Path

import openpyxl
from lxml import html as lh

BASE = Path.home() / "Documents" / "Скачивание сайтов"
SEO = BASE / "billiard-seo" / "seo_research"
FDB = BASE / "fortu.ru" / "catalog_data" / "catalog.db"
WDB = BASE / "weekend-billiard.com" / "catalog_data" / "catalog.db"
OUT = Path(__file__).resolve().parent / "bundle.json"

# ---------------------------------------------------------------- зачистка доноров
DONOR_RE = [
    (re.compile(r"\+?7\s*\(?495\)?\s*109[\s-]*93[\s-]*53"), ""),
    (re.compile(r"https?://(www\.)?(fortu\.ru|weekend-billiard\.com(\.ua)?)\S*", re.I), ""),
    (re.compile(r"(www\.)?(fortu\.ru|weekend-billiard\.com(\.ua)?)", re.I), ""),
    (re.compile(r"weekend[\s-]?billiard", re.I), ""),
    (re.compile(r"Фортун[аыеуой]\b", re.I), ""),
    (re.compile(r"\bWBC\b"), ""),
]
UA_WORDS = {"так": "да", "ні": "нет", "гума": "резина", "сукно": "сукно", "дерево": "дерево", "чорний": "чёрный",
            "зелений": "зелёный", "синій": "синий", "червоний": "красный", "коричневий": "коричневый", "горіх": "орех",
            "дуб": "дуб", "сосна": "сосна", "білий": "белый", "сірий": "серый", "шкіра": "кожа", "плита": "плита",
            "грн": "₽", "Україна": "", "Китай": "Китай"}
UA_KEYS = {"Тип гри": "Тип игры", "Основа ігрового поля": "Основа игрового поля", "Габаритний розмір, см": "Габаритный размер, см",
           "Вага, кг": "Вес, кг", "Діаметр, мм": "Диаметр, мм", "Колір": "Цвет", "Розмір ігрового поля, см": "Размер игрового поля, см",
           "Мінімальні розміри приміщення, см": "Минимальный размер помещения, см", "Упакований": "Упаковка",
           "Товщина плит, мм": "Толщина плиты, мм", "Частин плити": "Частей плиты", "Лузи": "Лузы", "Бортова гума": "Бортовая резина",
           "Діаметр ноги, см": "Диаметр ноги, см", "Довжина, см": "Длина, см", "Розмір столу": "Размер стола",
           "Вес, гр.": "Вес, г", "Количество слоёв": "Количество слоёв", "Жёсткость": "Жесткость", "Скрутка": "Соединение", "Запилы": "Запилы"}


def clean_text(s):
    if not s:
        return ""
    s = str(s)
    for rx, rep in DONOR_RE:
        s = rx.sub(rep, s)
    return re.sub(r"[ \t]{2,}", " ", s).strip()


def ua_value(v):
    v = clean_text(v)
    for ua, ru in UA_WORDS.items():
        v = re.sub(rf"\b{re.escape(ua)}\b", ru, v)
    return v.strip()


ALLOWED = {"p", "ul", "ol", "li", "table", "thead", "tbody", "tr", "td", "th", "b", "strong", "i", "em", "br", "h3", "h4", "h2"}


def clean_html(raw):
    """Санитайзер описания: только смысловые теги, без картинок/ссылок/стилей доноров."""
    if not raw or not raw.strip():
        return ""
    try:
        root = lh.fragment_fromstring(raw, create_parent="div")
    except Exception:
        return "<p>" + html.escape(clean_text(re.sub("<[^>]+>", " ", raw))) + "</p>"
    for el in root.xpath(".//script|.//style|.//img|.//iframe|.//video|.//noscript|.//form|.//button|.//input"):
        el.drop_tree()
    for el in root.xpath(".//*[contains(@class,'title')]"):
        if (el.text_content() or "").strip().lower() in ("описание", "характеристики", "опис"):
            el.drop_tree()
    for el in list(root.iter()):
        if el is root:
            continue
        if el.tag == "h2" or el.tag == "h1":
            el.tag = "h3"
        if el.tag not in ALLOWED:
            el.drop_tag()
        else:
            el.attrib.clear()
    out = lh.tostring(root, encoding="unicode")
    out = re.sub(r"^<div>|</div>$", "", out)
    out = clean_text(out)
    out = re.sub(r"<(p|li|td|b|strong)>\s*</\1>", "", out)
    out = re.sub(r"\s+", " ", out).strip()
    if out and not out.startswith("<"):
        out = f"<p>{out}</p>"
    return out


def slugify(text, max_len=75):
    tr = dict(zip("абвгдеёжзийклмнопрстуфхцчшщъыьэюя", ["a","b","v","g","d","e","e","zh","z","i","y","k","l","m","n","o","p","r","s","t","u","f","h","ts","ch","sh","shch","","y","","e","yu","ya"]))
    t = "".join(tr.get(ch, ch) for ch in text.lower())
    t = re.sub(r"[^a-z0-9]+", "-", t).strip("-")
    return t[:max_len].strip("-")


def sheet(wb, name):
    rows = list(wb[name].iter_rows(values_only=True))
    hdr = [str(h) for h in rows[0]]
    return [dict(zip(hdr, r)) for r in rows[1:] if any(c is not None for c in r)]


def main():
    seo = json.loads((SEO / "wp_products_seo_import.json").read_text(encoding="utf-8"))
    prods = seo["products"]
    s1 = openpyxl.load_workbook(SEO / "SEO-структура-каталога-и-продвижения-2752-товаров-2026-12-14.xlsx", read_only=True)
    s2 = openpyxl.load_workbook(SEO / "SEO-бильярдное-оборудование-Москва-РФ-2026-12-14.xlsx", read_only=True)
    tree = sheet(s1, "02 Единое дерево категорий")
    flts = sheet(s1, "03 SEO-фильтры и бренды")
    dups = sheet(s1, "06 Дедупликация доноров")
    struct = sheet(s2, "03 Структура")
    plan = sheet(s2, "06 План H2-H3")
    tz = {r["page_id"]: r for r in sheet(s2, "05 ТЗ страниц")}
    links = sheet(s2, "08 Перелинковка")

    # ------------------------------------------------------------ доноры: строки, фото, связи
    donor = {}
    imgmap = {}
    for tag, db in (("f", FDB), ("w", WDB)):
        c = sqlite3.connect(f"file:{db}?mode=ro", uri=True)
        c.row_factory = sqlite3.Row
        for r in c.execute("select url, local_rel_path from images where status='ok'"):
            imgmap[r["url"]] = f"catalog_photos/{tag}/" + r["local_rel_path"].split("/", 1)[1]
        cols = "url,name,category_path,availability,description_html,characteristics_json,image_urls_json" + (",related_urls_json" if tag == "f" else "")
        for r in c.execute(f"select {cols} from products where status='ok'"):
            donor[r["url"]] = dict(r) | {"_tag": tag}
        c.close()

    by_url = {p["donor_url"]: p for p in prods}
    uid_by_url = {p["donor_url"]: p["prod_uid"] for p in prods}

    # ------------------------------------------------------------ дедупликация (лист 06)
    # Все 171 группа — совпадения названий внутри одного донора. Сливаем только если совпадают
    # и цена, и набор характеристик (тот же товар, разные карточки); иначе это вариации — оставляем.
    by_uid = {p["prod_uid"]: p for p in prods}
    merged_into, redirects, dup_report = {}, [], Counter()
    for g in dups:
        canon = g["Основной prod_uid"]
        members = [u.strip() for u in str(g["Все prod_uid группы"]).split(",") if u.strip()]
        cp = by_uid.get(canon)
        for u in members:
            if u == canon or u not in by_uid:
                continue
            o = by_uid[u]
            dc, do = donor.get(cp["donor_url"], {}), donor.get(o["donor_url"], {})
            same = (cp["price_rub"] == o["price_rub"]) and (dc.get("characteristics_json") == do.get("characteristics_json"))
            if same:
                merged_into[u] = canon
                redirects.append({"from": o["new_url"], "to": cp["new_url"]})
                dup_report["merged"] += 1
            else:
                dup_report["kept_as_variation"] += 1

    # ------------------------------------------------------------ SEO-фильтры: точные правила из скрипта исследования
    src = (SEO / "04_build_full_product_seo_structure.py").read_text(encoding="utf-8")
    block = src[src.index("ATTR_LANDINGS = ["):src.index("cat_url_map = {")]
    ns = {"re": re}
    exec(block.replace("    ATTR_LANDINGS", "ATTR_LANDINGS").replace("\n    ", "\n"), ns)
    rule_by_slug = {fslug: fn for (_pid, fslug, _n, _k, fn) in ns["ATTR_LANDINGS"]}

    def rule_ctx(p):
        d = donor.get(p["donor_url"], {})
        return {"name": d.get("name") or p["h1"], "donor_cat": d.get("category_path") or "", "donor_url": p["donor_url"],
                "brand_clean": p["brand"], "target_cat_pid": p["target_cat_pid"]}

    ctxs = {p["prod_uid"]: rule_ctx(p) for p in prods}
    filters, fcheck = [], []
    for f in flts:
        url = f["SEO URL"]
        fslug = url.rstrip("/").split("/")[-1]
        if f["Тип посадочной"] == "Атрибутивный фильтр":
            fn = rule_by_slug[fslug]
            uids = [u for u, c in ctxs.items() if fn(c)]
        else:
            bslug = fslug[len("brand-"):]
            uids = [p["prod_uid"] for p in prods if p["target_cat_pid"] == f["Родительский page_id"] and slugify(p["brand"]) == bslug]
        fcheck.append((f["filter_id"], f["Товаров в базе"], len(uids)))
        filters.append({"id": f["filter_id"], "parent_pid": f["Родительский page_id"], "type": f["Тип посадочной"], "url": url,
                        "slug": f["filter_id"].lower(), "h1": f["H1"], "title": f["SEO Title"], "desc": f["Meta Description"],
                        "kw": f["Главный SEO-ключ"], "uids": [u for u in uids if u not in merged_into]})
    # В листе 03 два фильтра ведут на один URL (Joe Porper`s / Joe Porper's) — объединяем в одну посадочную
    seen, uniq, url_dupes = {}, [], []
    for f in filters:
        if f["url"] in seen:
            url_dupes.append((f["id"], seen[f["url"]]["id"]))
            seen[f["url"]]["uids"] = sorted(set(seen[f["url"]]["uids"]) | set(f["uids"]))
            continue
        seen[f["url"]] = f
        uniq.append(f)
    filters = uniq
    mismatch = [x for x in fcheck if x[1] != x[2] and x[0] not in {a for a, _ in url_dupes} | {b for _, b in url_dupes}]

    # ------------------------------------------------------------ категории / бренды (лист 02 + 03 Структура)
    st = {r["page_id"]: r for r in struct}
    short = {}
    for p in prods:
        short.setdefault(p["target_cat_pid"], p["target_cat_name"])
    SHORT_FIX = {"PG-002": "Каталог", "PG-003": "Бильярдные столы", "PG-008": "Кии", "PG-004": "Русская пирамида", "PG-005": "Пул",
                 "PG-006": "Снукер", "PG-007": "Трансформеры и мини", "PG-009": "Для русской пирамиды", "PG-010": "Для пула",
                 "PG-011": "Снукер и шафты"}
    short.update(SHORT_FIX)
    cats, brands = [], []
    for r in tree:
        pid, typ, url = r["page_id"], r["Тип"], r["URL"]
        meta = {"pid": pid, "url": url, "h1": r["H1"], "title": r["SEO Title"], "desc": r["Meta Description"], "kw": r["Базовые ключи"],
                "count": r["Товаров всего"]}
        if typ == "категория" and pid != "PG-002":
            parts = url.strip("/").split("/")[1:]
            meta |= {"slug": parts[-1], "parent_path": "/".join(parts[:-1]), "name": short.get(pid) or r["H1"]}
            cats.append(meta)
        elif typ == "бренд":
            slug = url.strip("/").split("/")[-1]
            meta |= {"slug": slug, "name": r["H1"].split(" — ")[0].split(" (")[0]}
            brands.append(meta)
    catalog_meta = next(r for r in tree if r["page_id"] == "PG-002")
    home_meta = next(r for r in tree if r["page_id"] == "PG-001")

    # ------------------------------------------------------------ страницы, хабы, статьи
    outline = defaultdict(list)
    for b in plan:
        outline[b["page_id"]].append({"lvl": b["Уровень"], "h": b["Заголовок H2/H3"], "t": b["Тезисы раздела"], "need": b["Обязательные факты"],
                                      "media": b["Пример / Таблица / Медиа"], "link": b["Внутренняя ссылка"], "cta": b["CTA"],
                                      "vol": b["Ориентир объёма (зн. с пр.)"]})
    plinks = defaultdict(list)
    for l in links:
        plinks[l["source_page_id"]].append({"to": l["target_page_id"], "url": l["Целевой URL"], "anchor": l["Предлагаемый анкор"], "kind": l["Тип ссылки"]})
    pages = []
    for r in struct:
        pid = r["page_id"]
        if r["Тип"] in ("услуга", "инфо", "хаб", "статья"):
            t = tz.get(pid, {})
            pages.append({"pid": pid, "type": r["Тип"], "url": r["URL"], "parent": r["parent_page_id"], "h1": r["H1"], "title": r["Title"],
                          "desc": r["Description"], "cluster": r["Кластер"], "queue": r["Очередь"], "main_q": t.get("Основной запрос"),
                          "volume": t.get("Диапазон объёма"), "outline": outline.get(pid, []), "links": plinks.get(pid, [])})

    # ------------------------------------------------------------ товары
    ATTR_TAX = {"Тип игры": "game_type", "Страна производства": "country", "Цвет": "color", "Жесткость": "hardness", "Твердость": "hardness",
                "Размер стола": "size", "Диаметр шаров": "size"}
    DROP = {"Бренд", "Производитель", "Код EAN-13"}
    out_products, photos_total, missing_img = [], 0, 0
    for p in prods:
        if p["prod_uid"] in merged_into:
            continue
        d = donor.get(p["donor_url"], {})
        chars = json.loads(d.get("characteristics_json") or "{}")
        tax, attrs = defaultdict(list), []
        for k, v in chars.items():
            k2 = UA_KEYS.get(k, k)
            if k2 in DROP or v in (None, ""):
                continue
            v2 = ua_value(v)
            if not v2:
                continue
            if k2 in ATTR_TAX:
                tax[ATTR_TAX[k2]].append(v2[:80])
            else:
                attrs.append([k2, v2[:200]])
        if p["target_cat_pid"] in ("PG-003", "PG-004", "PG-005", "PG-006", "PG-007"):
            # у столов «Размер» = футы из названия; диаметр шаров — отдельной характеристикой
            for v in tax.pop("size", []):
                if "мм" in v:
                    attrs.append(["Диаметр шаров", v])
            m = re.search(r"(?<!\d)(3|4|5|6|7|8|9|10|11|12)\s*-?\s*(футов|фута|фут|фт|ф\b|ft)", (d.get("name") or p["h1"]).lower())
            if m:
                tax["size"] = [f"{m.group(1)} " + ("фута" if m.group(1) in ("3", "4") else "футов")]
        imgs = []
        for u in json.loads(d.get("image_urls_json") or "[]"):
            if u in imgmap:
                imgs.append(imgmap[u])
            else:
                missing_img += 1
        for u2, c in merged_into.items():  # фото слитых дублей — в галерею канона
            if c == p["prod_uid"]:
                for u in json.loads(donor.get(by_uid[u2]["donor_url"], {}).get("image_urls_json") or "[]"):
                    if u in imgmap and imgmap[u] not in imgs:
                        imgs.append(imgmap[u])
        photos_total += len(imgs)
        related = [uid_by_url[u] for u in json.loads(d.get("related_urls_json") or "[]") if u in uid_by_url]
        related = [merged_into.get(u, u) for u in related if merged_into.get(u, u) != p["prod_uid"]]
        avail = (d.get("availability") or "").lower()
        out_products.append({
            "uid": p["prod_uid"], "slug": p["new_slug"], "name": clean_text(p["h1"]), "cat_pid": p["target_cat_pid"],
            "brand": clean_text(p["brand"]) or "", "brand_pid": p["brand_pid"], "hub_pid": p["hub_pid"],
            "sku": p["sku"], "ean": p["ean13"], "price": p["price_rub"], "stock": "outofstock" if "нет в наличии" in avail else "instock",
            "desc": clean_html(d.get("description_html") or ""), "tax": {k: sorted(set(v)) for k, v in tax.items()}, "attrs": attrs,
            "images": imgs, "alt": clean_text(p["img_alt"]), "related": list(dict.fromkeys(related))[:8],
            "yoast": {"title": clean_text(p["yoast_title"]), "desc": clean_text(p["yoast_desc"]), "kw": clean_text(p["primary_kw"])},
        })

    def deep_clean(o):
        if isinstance(o, str):
            return clean_text(o)
        if isinstance(o, list):
            return [deep_clean(x) for x in o]
        if isinstance(o, dict):
            return {k: deep_clean(v) for k, v in o.items()}
        return o
    pages = deep_clean(pages)
    # ---- украинский текст второго донора → русский (ТЗ: 0 украинских «крошек»)
    UA = re.compile(r"[іїєґІЇЄҐ]")
    fix = json.loads((Path(__file__).with_name("ua_fix.json")).read_text(encoding="utf-8"))
    ua_report = Counter()
    for pr in out_products:
        if pr["uid"] in fix["names"]:
            old_url = f"/product/{pr['slug']}/"
            pr["name"] = fix["names"][pr["uid"]]
            pr["slug"] = slugify(pr["name"])
            redirects.append({"from": old_url, "to": f"/product/{pr['slug']}/"})
            pr["alt"] = f"{pr['name']} — фото, характеристики"
            pr["yoast"]["title"] = re.sub(r"^.*? — купить", pr["name"] + " — купить", pr["yoast"]["title"])
            pr["yoast"]["desc"] = f"{pr['name']} — купить в интернет-магазине бильярдного оборудования. Цена, характеристики, фото. Доставка по Москве и РФ."
            pr["yoast"]["kw"] = (pr["name"].lower() + " купить")[:90]
            ua_report["names"] += 1
        pr["tax"] = {k: [fix["values"].get(v, v) for v in vs if not UA.search(fix["values"].get(v, v))] for k, vs in pr["tax"].items()}
        pr["attrs"] = [[k, fix["values"].get(v, v)] for k, v in pr["attrs"] if not UA.search(fix["values"].get(v, v)) and not UA.search(k)]
        for ua_v, ru_v in fix["values"].items():
            pr["desc"] = pr["desc"].replace(ua_v, ru_v)
        if UA.search(pr["desc"]):
            specs = "".join(f"<li>{html.escape(k)}: {html.escape(v)}</li>" for k, v in pr["attrs"][:8])
            pr["desc"] = f"<p>{html.escape(pr['name'])} — в наличии в шоуруме BilMaster в Москве, доставка по Москве, МО и всей России.</p>" + (f"<ul>{specs}</ul>" if specs else "")
            ua_report["desc_replaced"] += 1
        for fld in ("title", "desc"):
            for ua_k, ru_k in UA_KEYS.items():
                pr["yoast"][fld] = pr["yoast"][fld].replace(ua_k, ru_k)
            if UA.search(pr["yoast"][fld]):
                pr["yoast"][fld] = (f"{pr['name']} — купить в интернет-магазине бильярдного оборудования. Цена, характеристики, фото. Доставка по Москве и РФ." if fld == "desc" else f"{pr['name']} — купить в Москве и РФ")
                ua_report["yoast_" + fld] += 1
        pr["name"] = re.sub(r"''\s*(.+?)\s*''", r"«\1»", pr["name"])
        pr["name"] = re.sub(r"[»«]([^«»]+?)»", r"«\1»", pr["name"])
        pr["yoast"]["title"] = re.sub(r"''\s*(.+?)\s*''", r"«\1»", pr["yoast"]["title"])
    ua_left = sum(1 for pr in out_products if UA.search(json.dumps(pr, ensure_ascii=False)))

    bundle = {"generated": seo["generated_at"], "home": {"h1": home_meta["H1"], "title": home_meta["SEO Title"], "desc": home_meta["Meta Description"]},
              "catalog": {"h1": catalog_meta["H1"], "title": catalog_meta["SEO Title"], "desc": catalog_meta["Meta Description"]},
              "categories": cats, "brands": brands, "filters": filters, "pages": pages, "products": out_products, "redirects": redirects}
    OUT.write_text(json.dumps(bundle, ensure_ascii=False), encoding="utf-8")

    # ------------------------------------------------------------ отчёт + проверка доноров в пакете
    txt = OUT.read_text(encoding="utf-8")
    donor_hits = {w: len(re.findall(w, txt, re.I)) for w in [r"fortu\.ru", r"weekend-billiard", r"Фортун", r"109-93-53", r"\bWBC\b", r"donor_url"]}
    print(json.dumps({"products": len(out_products), "photos": photos_total, "img_missing": missing_img, "categories": len(cats),
                      "brands": len(brands), "filters": len(filters), "filter_url_dupes_merged": url_dupes, "filter_count_mismatch": mismatch[:10], "pages": Counter(p["type"] for p in pages),
                      "dedup": dup_report, "redirects": len(redirects), "ua_fixed": ua_report, "ua_left_products": ua_left, "donor_mentions_in_bundle": donor_hits,
                      "size_mb": round(OUT.stat().st_size / 1e6, 1)}, ensure_ascii=False, indent=1, default=str))


if __name__ == "__main__":
    sys.exit(main())
