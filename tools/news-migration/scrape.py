"""
Scrape tracteasy.com/news into a WordPress import manifest for the TLD Robotics site.

The old site's News CPT is built with ACF flexible content, which the REST API does not
expose, so each post's rendered HTML is parsed and converted to core block markup.

Usage (stdlib only):
    python -I scrape.py <cache_dir> <out_dir>

Writes to <out_dir>:
    manifest.json   posts ready for import.php
    report.json     redirects, brand-name review log, internal links (feeds the xlsx)
"""

import html
import json
import os
import re
import sys
import urllib.request
from html.parser import HTMLParser

SOURCE = "https://tracteasy.com"
NEW_NAME = "TLD Robotics"
NEW_DOMAIN = "tldrobotics.com"

# Old news-category slug -> new term slug.
CATEGORY_MAP = {"news": "news", "insights": "articles"}

# The rebrand announcement itself: every TractEasy mention is historical, keep them all.
KEEP_ALL_SLUGS = {"tld-robotics-launched-as-alvest-group-acquires-easymile-and-tracteasy"}

VOID = {"br", "img", "hr", "source", "input", "meta", "link"}
INLINE_KEEP = {"strong", "b", "em", "i", "a", "br", "sup", "sub", "u"}


# --------------------------------------------------------------------------- fetch

def fetch(url, cache_dir, name):
    path = os.path.join(cache_dir, name)
    if not os.path.exists(path):
        req = urllib.request.Request(url, headers={"User-Agent": "TLD-news-migration/1.0"})
        with urllib.request.urlopen(req, timeout=60) as r:
            data = r.read()
        with open(path, "wb") as f:
            f.write(data)
    with open(path, encoding="utf-8") as f:
        return f.read()


# --------------------------------------------------------------------------- tiny DOM

class Node:
    def __init__(self, tag, attrs=None, parent=None):
        self.tag, self.attrs, self.parent, self.children = tag, dict(attrs or {}), parent, []

    def cls(self):
        return self.attrs.get("class", "").split()

    def find_all(self, pred):
        for c in self.children:
            if isinstance(c, Node):
                if pred(c):
                    yield c
                yield from c.find_all(pred)

    def find(self, pred):
        return next(self.find_all(pred), None)

    def text(self):
        return "".join(c if isinstance(c, str) else c.text() for c in self.children)


class Builder(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.root = self.cur = Node("root")

    def handle_starttag(self, tag, attrs):
        n = Node(tag, attrs, self.cur)
        self.cur.children.append(n)
        if tag not in VOID:
            self.cur = n

    def handle_startendtag(self, tag, attrs):
        self.cur.children.append(Node(tag, attrs, self.cur))

    def handle_endtag(self, tag):
        n = self.cur
        while n is not None and n.tag != tag:
            n = n.parent
        if n is not None and n.parent is not None:
            self.cur = n.parent

    def handle_data(self, data):
        self.cur.children.append(data)


def parse(fragment):
    b = Builder()
    b.feed(fragment)
    return b.root


def has_class(name):
    return lambda n: name in n.cls()


# --------------------------------------------------------------------------- brand rules

class Brand:
    """TractEasy -> TLD Robotics, leaving historical/legal mentions and logging both."""

    WORD = re.compile(r"\bTract\s?Easy\b(?:(’|'|&#8217;)s\b)?", re.I)
    KEEP_AFTER = re.compile(r"^\s*(GmbH|LLC|SAS|S\.A\.S|Inc\.?|Ltd|name\b|brand\b)", re.I)
    KEEP_BEFORE = re.compile(r"(EasyMile,?\s+(and|&amp;|&)\s*|acquir\w*\s+(\w+\s+){0,4}|formerly\s+)$", re.I)

    def __init__(self):
        self.replaced, self.flagged = [], []

    def apply(self, text, post, field, keep_all=False):
        out, pos = [], 0
        for m in self.WORD.finditer(text):
            before, after = text[max(0, m.start() - 60):m.start()], text[m.end():m.end() + 60]
            ctx = clean_ctx(before + "[[" + m.group(0) + "]]" + after)
            reason = None
            is_domain = re.match(r"\.com", text[m.end():m.end() + 4], re.I)
            if keep_all:
                reason = "Rebrand announcement post: historical mention"
            elif re.search(r"[\w.-]+@$", text[max(0, m.start() - 40):m.start()]):
                reason = "Email address (pending confirmation of new addresses)"
            elif self.KEEP_AFTER.match(text[m.end():m.end() + 12]):
                reason = "Legal entity / brand-name reference"
            elif self.KEEP_BEFORE.search(text[max(0, m.start() - 40):m.start()]):
                reason = "Acquisition / historical context"
            out.append(text[pos:m.start()])
            if reason:
                out.append(m.group(0))
                self.flagged.append({"post": post, "field": field, "text": m.group(0), "context": ctx, "reason": reason})
            elif is_domain:
                # "visit tracteasy.com" → "visit tldrobotics.com"
                out.append(NEW_DOMAIN.split(".")[0])
                self.replaced.append({"post": post, "field": field, "context": ctx})
            else:
                new = NEW_NAME + (m.group(1) if m.group(1) else "")
                out.append(new)
                self.replaced.append({"post": post, "field": field, "context": ctx})
            pos = m.end()
        out.append(text[pos:])
        return "".join(out)


def clean_ctx(s):
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", s))).strip()


# --------------------------------------------------------------------------- converter

class Converter:
    def __init__(self, post_slug, slug_map, brand, keep_all, links_log):
        self.post, self.slug_map, self.brand = post_slug, slug_map, brand
        self.keep_all, self.links_log = keep_all, links_log
        self.images = []

    # -- inline -------------------------------------------------------------

    def inline(self, nodes):
        out = []
        for c in nodes:
            if isinstance(c, str):
                t = html.escape(c, quote=False).replace("\xa0", " ")
                out.append(self.brand.apply(t, self.post, "content", self.keep_all))
                continue
            if c.tag == "br":
                out.append("<br>")
            elif c.tag == "a":
                href = self.link(c.attrs.get("href", ""))
                attrs = f' href="{html.escape(href)}"'
                if c.attrs.get("target") == "_blank":
                    attrs += ' target="_blank" rel="noreferrer noopener"'
                out.append(f"<a{attrs}>{self.inline(c.children)}</a>")
            elif c.tag in ("b", "strong"):
                inner = self.inline(c.children)
                out.append(f"<strong>{inner}</strong>" if inner.strip() else inner)
            elif c.tag in ("i", "em"):
                inner = self.inline(c.children)
                out.append(f"<em>{inner}</em>" if inner.strip() else inner)
            elif c.tag in INLINE_KEEP:
                out.append(f"<{c.tag}>{self.inline(c.children)}</{c.tag}>")
            else:  # span, font, etc. — unwrap
                out.append(self.inline(c.children))
        return "".join(out)

    def link(self, href):
        m = re.match(r"https?://(?:www\.)?tracteasy\.com(/[^\s]*)?$", href.strip(), re.I)
        if not m:
            if re.search(r"tracteasy", href, re.I) and not re.search(r"/wp-content/uploads/", href):
                self.links_log.append({"post": self.post, "old": href, "new": href, "status": "External link mentions TractEasy: check"})
            return href
        path = m.group(1) or "/"
        nm = re.match(r"/news/([^/]+)/?", path)
        if nm and nm.group(1) in self.slug_map:
            new = f"/news/{self.slug_map[nm.group(1)]}/"
            self.links_log.append({"post": self.post, "old": href, "new": new, "status": "Rewritten (news post)"})
            return new
        self.links_log.append({"post": self.post, "old": href, "new": path, "status": "Needs target on new site"})
        return path

    # -- blocks -------------------------------------------------------------

    def para(self, inner):
        inner = inner.strip()
        if not re.sub(r"(<br>|\s|&nbsp;)", "", inner):
            return ""
        inner = re.sub(r"^(<br>\s*)+|(\s*<br>)+$", "", inner)
        return f"<!-- wp:paragraph -->\n<p>{inner}</p>\n<!-- /wp:paragraph -->"

    def heading(self, level, inner):
        inner = inner.strip()
        if not inner:
            return ""
        attrs = "" if level == 2 else f' {{"level":{level}}}'
        return f'<!-- wp:heading{attrs} -->\n<h{level} class="wp-block-heading">{inner}</h{level}>\n<!-- /wp:heading -->'

    def image(self, node):
        src = node.attrs.get("src", "")
        if not src:
            return ""
        alt = self.brand.apply(html.escape(node.attrs.get("alt", "")), self.post, "image alt", self.keep_all)
        self.images.append(src)
        return (f'<!-- wp:image {{"sizeSlug":"large","linkDestination":"none"}} -->\n'
                f'<figure class="wp-block-image size-large"><img src="{html.escape(src)}" alt="{alt}"/></figure>\n'
                f"<!-- /wp:image -->")

    def list_block(self, node):
        ordered = node.tag == "ol"
        items = []
        for li in node.children:
            if isinstance(li, Node) and li.tag == "li":
                sub = [c for c in li.children if isinstance(c, Node) and c.tag in ("ul", "ol")]
                text = [c for c in li.children if not (isinstance(c, Node) and c.tag in ("ul", "ol"))]
                inner = self.inline(text).strip() + "".join(self.list_block(s) for s in sub)
                items.append(f"<!-- wp:list-item -->\n<li>{inner}</li>\n<!-- /wp:list-item -->")
        if not items:
            return ""
        tag = "ol" if ordered else "ul"
        attrs = ' {"ordered":true}' if ordered else ""
        return f'<!-- wp:list{attrs} -->\n<{tag} class="wp-block-list">' + "\n".join(items) + f"</{tag}>\n<!-- /wp:list -->"

    def video(self, node):
        lite = node.find(lambda n: n.tag == "lite-youtube")
        if lite is not None:
            url = "https://www.youtube.com/watch?v=" + lite.attrs.get("videoid", "")
        else:
            frame = node.find(lambda n: n.tag == "iframe")
            if frame is None:
                return ""
            src = frame.attrs.get("src", "")
            vid = re.search(r"(?:embed/|v=|youtu\.be/)([\w-]{11})", src)
            if not vid:
                return f"<!-- wp:html -->\n{html.escape(src)}\n<!-- /wp:html -->"
            url = "https://www.youtube.com/watch?v=" + vid.group(1)
        return ('<!-- wp:embed {"url":"' + url + '","type":"video","providerNameSlug":"youtube","responsive":true,'
                '"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->\n'
                '<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube '
                'wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">\n'
                + url + "\n</div></figure>\n<!-- /wp:embed -->")

    def flow(self, nodes):
        """Convert a container's children into a list of block strings."""
        blocks, pending = [], []

        def flush():
            if pending:
                blocks.append(self.para(self.inline(pending)))
                pending.clear()

        for c in nodes:
            if isinstance(c, str) or c.tag in INLINE_KEEP or c.tag == "span":
                if isinstance(c, Node) and c.find(lambda n: n.tag == "img"):
                    flush()
                    blocks.extend(self.image(i) for i in c.find_all(lambda n: n.tag == "img"))
                    continue
                pending.append(c)
                continue
            flush()
            if c.tag == "p":
                imgs = list(c.find_all(lambda n: n.tag == "img"))
                if imgs:
                    blocks.extend(self.image(i) for i in imgs)
                    rest = [x for x in c.children if not (isinstance(x, Node) and (x.tag == "img" or x.find(lambda n: n.tag == "img")))]
                    blocks.append(self.para(self.inline(rest)))
                else:
                    blocks.append(self.para(self.inline(c.children)))
            elif re.fullmatch(r"h[1-6]", c.tag):
                blocks.append(self.heading(max(2, int(c.tag[1])), self.inline(c.children)))
            elif c.tag in ("ul", "ol"):
                blocks.append(self.list_block(c))
            elif c.tag == "img":
                blocks.append(self.image(c))
            elif c.tag == "blockquote":
                inner = "\n\n".join(b for b in self.flow(c.children) if b)
                blocks.append(f'<!-- wp:quote -->\n<blockquote class="wp-block-quote">{inner}</blockquote>\n<!-- /wp:quote -->')
            elif c.tag in ("iframe", "lite-youtube"):
                wrap = Node("div")
                wrap.children = [c]
                blocks.append(self.video(wrap))
            elif c.tag in ("style", "script"):
                continue
            else:  # div, figure, section … recurse
                blocks.extend(self.flow(c.children))
        flush()
        return [b for b in blocks if b]

    def columns(self, cols):
        out = []
        for col in cols:
            inner = "\n\n".join(col)
            out.append(f"<!-- wp:column -->\n<div class=\"wp-block-column\">{inner}</div>\n<!-- /wp:column -->")
        return ('<!-- wp:columns {"className":"c-news-section"} -->\n<div class="wp-block-columns c-news-section">'
                + "\n\n".join(out) + "</div>\n<!-- /wp:columns -->")

    def section(self, node):
        cls = node.cls()
        if "text-left-right" in cls:
            left = node.find(has_class("text-left"))
            right = node.find(has_class("text-right"))
            cols = [self.flow(left.children) if left else [], self.flow(right.children) if right else []]
            cols = [c for c in cols if c]
            if len(cols) == 1:
                return "\n\n".join(cols[0])
            return self.columns(cols) if cols else ""
        if "image-right-text-left" in cls or "image-left-text-right" in cls:
            text = node.find(has_class("text-container"))
            img = node.find(has_class("img-container"))
            tcol = self.flow(text.children) if text else []
            icol = self.flow(img.children) if img else []
            cols = [icol, tcol] if "image-left-text-right" in cls else [tcol, icol]
            cols = [c for c in cols if c]
            return self.columns(cols) if len(cols) > 1 else "\n\n".join(cols[0] if cols else [])
        if any(c.startswith("section_video") for c in cls):
            return self.video(node)
        if "block__spacer" in cls:
            return ""
        return "\n\n".join(self.flow(node.children))


# --------------------------------------------------------------------------- main

def new_slug(slug, keep):
    if keep:
        return slug
    return re.sub(r"tracteasys?", "tld-robotics", slug)


def main(cache_dir, out_dir):
    os.makedirs(os.path.join(cache_dir, "posts"), exist_ok=True)
    os.makedirs(out_dir, exist_ok=True)

    terms = {t["id"]: t["slug"] for t in json.loads(fetch(
        f"{SOURCE}/wp-json/wp/v2/news-category?per_page=100", cache_dir, "terms.json"))}
    listing = json.loads(fetch(
        f"{SOURCE}/wp-json/wp/v2/news?per_page=100&_fields=id,slug,link,date,title,news-category",
        cache_dir, "news.json"))

    brand = Brand()
    # Titles decide whether a slug changes: a title that keeps "TractEasy" keeps its slug.
    titles, slug_map = {}, {}
    for p in listing:
        keep_all = p["slug"] in KEEP_ALL_SLUGS
        raw = html.unescape(p["title"]["rendered"])
        title = brand.apply(raw, p["slug"], "title", keep_all)
        titles[p["slug"]] = title
        title_kept = bool(Brand.WORD.search(title))
        slug_map[p["slug"]] = new_slug(p["slug"], keep_all or title_kept)

    posts, links_log, redirects = [], [], []
    for p in listing:
        slug = p["slug"]
        keep_all = slug in KEEP_ALL_SLUGS
        page = fetch(p["link"], cache_dir, os.path.join("posts", f"{p['id']}.html"))
        start = page.find('<section id="post-')
        end = page.find('<section class="entry-footer"')
        body = parse(page[start:end])

        head = body.find(has_class("head"))
        loc = body.find(has_class("localisation"))
        author = body.find(has_class("turquoise"))
        banner = body.find(lambda n: "img-banner" in n.cls())
        banner_img = banner.find(lambda n: n.tag == "img") if banner else None
        intro = body.find(has_class("slide-text"))

        conv = Converter(slug, slug_map, brand, keep_all, links_log)

        # Intro: its first paragraph becomes the excerpt (single hero), the rest leads the
        # content — some press releases put the whole body in the intro field.
        excerpt, blocks = "", []
        intro_blocks = conv.flow(intro.children) if intro else []
        if intro_blocks and intro_blocks[0].startswith("<!-- wp:paragraph"):
            excerpt = clean_ctx(intro_blocks.pop(0))
        blocks.extend(intro_blocks)

        for sec in body.children:
            if not isinstance(sec, Node):
                continue
            if sec.attrs.get("id", "").startswith("post-"):
                continue  # header/intro section handled above
            if sec.tag in ("style", "script"):
                continue
            b = conv.section(sec)
            if b:
                blocks.append(b)

        cats = [CATEGORY_MAP.get(terms.get(t, ""), terms.get(t, "")) for t in p.get("news-category", [])]
        new = slug_map[slug]
        posts.append({
            "source_url": p["link"],
            "source_id": p["id"],
            "old_slug": slug,
            "slug": new,
            "date": p["date"],
            "title": titles[slug],
            "excerpt": excerpt,
            "content": "\n\n".join(blocks),
            "categories": cats,
            "location": clean_ctx(loc.text()).rstrip(".") if loc else "",
            "original_author": clean_ctx(author.text()) if author else "",
            "featured_image": banner_img.attrs.get("src", "") if banner_img else "",
            "featured_alt": brand.apply(html.escape(banner_img.attrs.get("alt", "")), slug, "image alt", keep_all) if banner_img else "",
            "images": conv.images,
        })
        redirects.append({
            "old": p["link"], "new": f"/news/{new}/", "slug_changed": new != slug, "title": titles[slug],
        })

    # Archive-level URLs.
    for old_slug, new_slug_ in CATEGORY_MAP.items():
        redirects.append({"old": f"{SOURCE}/news-category/{old_slug}/", "new": f"/news-category/{new_slug_}/",
                          "slug_changed": old_slug != new_slug_, "title": f"News Category: {old_slug}"})
    redirects.append({"old": f"{SOURCE}/news/", "new": "/news/", "slug_changed": False, "title": "News archive"})
    redirects.append({"old": f"{SOURCE}/news/feed/", "new": "/news/feed/", "slug_changed": False, "title": "News RSS feed"})
    pages = (len(listing) + 8) // 9
    redirects.append({"old": f"{SOURCE}/news/page/(.*)", "new": "/news/page/$1", "slug_changed": False,
                      "title": f"News pagination (regex; old site paged differently, new has {pages} pages of 9)"})

    with open(os.path.join(out_dir, "manifest.json"), "w", encoding="utf-8") as f:
        json.dump(posts, f, ensure_ascii=False, indent=1)
    with open(os.path.join(out_dir, "report.json"), "w", encoding="utf-8") as f:
        json.dump({"redirects": redirects, "replaced": brand.replaced, "flagged": brand.flagged,
                   "links": links_log}, f, ensure_ascii=False, indent=1)

    print(f"posts: {len(posts)}  images: {sum(len(p['images']) for p in posts)}  "
          f"replaced: {len(brand.replaced)}  flagged: {len(brand.flagged)}  links: {len(links_log)}  "
          f"slugs changed: {sum(r['slug_changed'] for r in redirects[:len(posts)])}")


if __name__ == "__main__":
    if len(sys.argv) != 3:
        sys.exit(__doc__)
    main(sys.argv[1], sys.argv[2])
