import re, os, urllib.request, shutil, posixpath
B='http://localhost:8080'; OUT='/home/user/trionfo/demo/trionfo-demo'
shutil.rmtree(OUT, ignore_errors=True); os.makedirs(OUT)
pages={'/':'index.html','/menu/':'menu/index.html','/mentions-legales/':'mentions-legales/index.html',
       '/confidentialite/':'confidentialite/index.html','/cookies/':'cookies/index.html','/page-introuvable-demo/':'404.html','/en/':'en/index.html','/en/menu/':'en/menu/index.html'}
assets=set()
RIBBON=('<div class="demo-ribbon" role="note">Prototype privé · proposition de site pour Trionfo · '
        'contenus et photos provisoires</div>')
RIBBON_CSS=('<style>.demo-ribbon{position:sticky;top:0;z-index:200;background:#2E1116;color:#E4C98F;'
            'font:500 12px/1.4 Jost,system-ui,sans-serif;letter-spacing:.08em;text-transform:uppercase;'
            'text-align:center;padding:8px 12px}</style><meta name="robots" content="noindex, nofollow">')
def get(u):
    try: return urllib.request.urlopen(B+u).read()
    except urllib.error.HTTPError as e: return e.read()
for u,f in pages.items():
    h=get(u).decode()
    for m in re.findall(r'(?:src|href|srcset|content)="([^"]+)"', h):
        for part in m.split(','):
            p=part.strip().split(' ')[0]
            if p.startswith(B+'/wp-content/') or p.startswith('/wp-content/'): assets.add(p.replace(B,''))
    for m in re.findall(r'url\(([^)]+)\)', h): pass
    depth=f.count('/')
    pre='../'*depth or './'
    def link(m):
        path=m.group(1); frag=m.group(2) or ''
        target=pages.get(path)
        if target: return pre+target+frag if target!='index.html' or True else ''
        return m.group(0)
    h=re.sub(r'http://localhost:8080(/[^"\'#\s,]*?)(#[^"\'\s]*)?(?=["\'\s,])', lambda m: (pre+pages[m.group(1)]+(m.group(2) or '')) if m.group(1) in pages else pre+m.group(1).lstrip('/')+(m.group(2) or ''), h)
    h=re.sub(r'<link rel=["\']preload["\'][^>]*woff2[^>]*>','',h)
    h=h.replace('</head>', RIBBON_CSS+'</head>',1)
    h=re.sub(r'(<body[^>]*>)', r'\1'+RIBBON, h, count=1)
    os.makedirs(os.path.dirname(os.path.join(OUT,f)) or OUT, exist_ok=True)
    open(os.path.join(OUT,f),'w').write(h)
# assets + everything css references
theme='/home/user/trionfo/wp/core/wp-content/themes/trionfo'
shutil.copytree(theme+'/assets', OUT+'/wp-content/themes/trionfo/assets')
shutil.copy(theme+'/style.css', OUT+'/wp-content/themes/trionfo/style.css')
missing=[a for a in assets if not os.path.exists(OUT+a.split('?')[0])]
print('assets referenced',len(assets),'missing',missing)
