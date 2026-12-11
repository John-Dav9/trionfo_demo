"""Export statique -> publish/ (artifact privé) et ghpages/ (GitHub Pages), avec bandeau « non officielle » et CSP en meta."""
import os, re, shutil
SRC='/home/user/trionfo/demo/trionfo-demo'; PUB='/home/user/trionfo/publish'; GH='/home/user/trionfo/ghpages'
OLD='Prototype privé · proposition de site pour Trionfo · contenus et photos provisoires'
NEW='Maquette non officielle · proposition de site, ce n’est pas le site du restaurant · contenus et photos provisoires'
SEARCH=('<meta name="claude:search" content="Maquette non officielle de site vitrine pour une pizzeria parisienne, proposée par un tiers. '
        'Accueil avec carrousel photos et avis, menu filtrable, infos pratiques, version anglaise. Palette ivoire, bordeaux et doré.">')
CSP=('<meta http-equiv="Content-Security-Policy" content="default-src \'self\'; script-src \'self\'; style-src \'self\' \'unsafe-inline\'; '
     'img-src \'self\' data:; font-src \'self\'; connect-src \'self\'; frame-src https://www.google.com; object-src \'none\'; '
     'base-uri \'self\'; form-action \'none\'">'
     '<meta name="referrer" content="strict-origin-when-cross-origin">')
for d in (PUB, GH):
    shutil.rmtree(d, ignore_errors=True); shutil.copytree(SRC, d)
for d in (PUB, GH):
    for root,_,files in os.walk(d):
        for f in files:
            if not f.endswith('.html'): continue
            p=os.path.join(root,f); h=open(p).read()
            h=h.replace(OLD,NEW)
            h=re.sub(r"<meta name='robots' content='max-image-preview:large' />\s*",'',h)
            h=h.replace('<meta charset="UTF-8">','<meta charset="UTF-8">'+CSP,1)
            if d==PUB: h=h.replace(CSP.split('<meta name="referrer"')[0],'',1)  # pas de CSP dans l'artifact (le lecteur injecte ses propres scripts)
            if d==PUB and p.endswith('/publish/index.html'):
                h=re.sub(r'(<title>.*?</title>)', lambda m: m.group(1)+SEARCH, h, count=1, flags=re.S)
            open(p,'w').write(h)
open(GH+'/robots.txt','w').write('User-agent: *\nDisallow: /\n'); open(GH+'/.nojekyll','w').write('')
print('ok')
