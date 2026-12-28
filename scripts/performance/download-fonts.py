"""Vendor the existing Google Fonts to remove third-party font round trips."""
from pathlib import Path
from urllib.request import Request, urlopen
import hashlib
import re

url = 'https://fonts.googleapis.com/css2?family=Albert+Sans:ital,wght@0,100..900;1,100..900&family=Allura&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap'
headers = {'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36'}
css = urlopen(Request(url, headers=headers), timeout=30).read().decode()
directory = Path('public/frontend/assets/fonts/site')
directory.mkdir(parents=True, exist_ok=True)
for source in sorted(set(re.findall(r'https://fonts.gstatic.com/[^)\s]+', css))):
    name = hashlib.sha256(source.encode()).hexdigest()[:16] + '.woff2'
    target = directory / name
    if not target.exists():
        target.write_bytes(urlopen(Request(source, headers=headers), timeout=30).read())
    css = css.replace(source, '../fonts/site/' + name)
Path('public/frontend/assets/css/fonts.css').write_text(css, encoding='utf-8')
for block in css.split('/* latin */')[1:]:
    face = block.split('}')[0]
    if "font-family: 'Albert Sans'" in face and 'font-style: normal' in face:
        print('Preload:', re.search(r'url\((.*?)\)', face)[1])
print('Saved font CSS and assets.')

for family in ['albertsans', 'allura', 'dmsans', 'spacegrotesk']:
    license_url = f'https://raw.githubusercontent.com/google/fonts/main/ofl/{family}/OFL.txt'
    (directory / (family + '-OFL.txt')).write_bytes(urlopen(license_url, timeout=30).read())
