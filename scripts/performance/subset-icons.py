"""Subset current icons; full original fonts remain fallbacks for future content."""
from pathlib import Path
import hashlib
import re
import sys

sys.path.insert(0, str(Path(__file__).parent / 'python-packages'))
from fontTools import subset
from fontTools.ttLib import TTFont

css_dir = Path('public/frontend/assets/css')
templates = '\n'.join(p.read_text(encoding='utf-8') for p in Path('resources/views/frontend').rglob('*.php'))
used = set(re.findall(r'fa-[a-z0-9-]+', templates))
codes = set()
for selectors, declarations in re.findall(r'([^{}]+)\{([^{}]*)\}', (css_dir / 'all.min.css').read_text()):
    if used.intersection(re.findall(r'fa-[a-z0-9-]+', selectors)):
        match = re.search(r'content:\s*["\']\\([a-fA-F0-9]+)', declarations)
        if match:
            codes.add(int(match[1], 16))
for name in ['main.css', 'custom.css', 'gallery.css', 'cookie.css']:
    codes.update(int(code, 16) for code in re.findall(r'content:\s*["\']\\([a-fA-F0-9]+)', (css_dir / name).read_text(encoding='utf-8')))

rules = ['/* Font Awesome Free 6.6.0; fonts SIL OFL 1.1. Original complete fonts remain fallbacks. */']
for name, family, weight in [('solid', 'Free', 900), ('regular', 'Free', 400), ('brands', 'Brands', 400)]:
    source = Path(f'public/frontend/assets/fonts/fa-{name}-{weight}.woff2')
    font = TTFont(source)
    available = codes.intersection(font.getBestCmap())
    options = subset.Options()
    options.flavor = 'woff2'
    options.name_IDs = [0, 1, 2, 3, 4, 5, 6, 13, 14]
    builder = subset.Subsetter(options=options)
    builder.populate(unicodes=available)
    builder.subset(font)
    digest = hashlib.sha256(source.read_bytes() + str(sorted(available)).encode()).hexdigest()[:12]
    target = source.parent / 'site' / f'icons-{name}-{digest}.woff2'
    font.save(target)
    ranges = ','.join(f'U+{code:X}' for code in sorted(available))
    rules.append(f'@font-face{{font-family:"Font Awesome 6 {family}";font-style:normal;font-weight:{weight};font-display:swap;src:url(../fonts/site/{target.name}) format("woff2");unicode-range:{ranges}}}')
    print(f'{name}: {source.stat().st_size} -> {target.stat().st_size} bytes; {len(available)} icons')
(css_dir / 'icon-subsets.css').write_text('\n'.join(rules), encoding='utf-8')
