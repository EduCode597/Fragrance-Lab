const $ = s => document.querySelector(s);
const app = $('#app');
const PESO = n => '₱' + n.toLocaleString('en-PH');
const esc = s => String(s).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const FREE_SHIP = 1500, SHIP_FEE = 99, DISCOUNT_CODE = 'FLPH10', DISCOUNT_RATE = 0.1;

/* ---------- Data (edit freely) ---------- */
const GENDERS = [['him', 'For Him'], ['her', 'For Her'], ['all', 'For All']];
const GL = Object.fromEntries(GENDERS);
const SCENTS = ['Amber', 'Aquatic', 'Aromatic', 'Citrus', 'Floral', 'Fresh', 'Fruity', 'Gourmand', 'Green', 'Musky', 'Powdery', 'Spicy', 'Sweet', 'Vanilla', 'Woody'];
// Philippine regions, each with common cities (the City box suggests these but also accepts any city).
const REGIONS = {
  'NCR - National Capital Region': ['Metro Manila', 'Manila', 'Quezon City', 'Makati', 'Taguig', 'Pasig', 'Mandaluyong', 'Parañaque', 'Pasay', 'Caloocan', 'Las Piñas', 'Muntinlupa', 'Marikina', 'Valenzuela', 'Malabon', 'Navotas', 'San Juan', 'Pateros'],
  'CAR - Cordillera Administrative Region': ['Baguio', 'La Trinidad', 'Tabuk', 'Bontoc', 'Bangued'],
  'Region I - Ilocos Region': ['Laoag', 'Vigan', 'San Fernando (La Union)', 'Dagupan', 'Alaminos', 'Urdaneta', 'Candon'],
  'Region II - Cagayan Valley': ['Tuguegarao', 'Ilagan', 'Santiago', 'Cauayan', 'Bayombong'],
  'Region III - Central Luzon': ['Angeles', 'San Fernando (Pampanga)', 'Olongapo', 'Malolos', 'Tarlac City', 'Cabanatuan', 'Balanga', 'San Jose del Monte', 'Baliuag'],
  'Region IV-A - CALABARZON': ['Batangas City', 'Lipa', 'Tanauan', 'Calamba', 'Santa Rosa', 'San Pablo', 'Antipolo', 'Bacoor', 'Dasmariñas', 'Imus', 'General Trias', 'Lucena', 'Cainta'],
  'Region IV-B - MIMAROPA': ['Puerto Princesa', 'Calapan', 'Odiongan', 'Mamburao', 'Boac'],
  'Region V - Bicol Region': ['Legazpi', 'Naga', 'Sorsogon City', 'Masbate City', 'Tabaco', 'Iriga'],
  'Region VI - Western Visayas': ['Iloilo City', 'Bacolod', 'Roxas City', 'Kalibo', 'San Carlos', 'Bago'],
  'Region VII - Central Visayas': ['Cebu City', 'Mandaue', 'Lapu-Lapu', 'Talisay', 'Dumaguete', 'Tagbilaran', 'Danao'],
  'Region VIII - Eastern Visayas': ['Tacloban', 'Ormoc', 'Calbayog', 'Catbalogan', 'Maasin'],
  'Region IX - Zamboanga Peninsula': ['Zamboanga City', 'Dipolog', 'Pagadian', 'Dapitan'],
  'Region X - Northern Mindanao': ['Cagayan de Oro', 'Iligan', 'Valencia', 'Malaybalay', 'Ozamiz'],
  'Region XI - Davao Region': ['Davao City', 'Tagum', 'Digos', 'Panabo', 'Mati'],
  'Region XII - SOCCSKSARGEN': ['General Santos', 'Koronadal', 'Kidapawan', 'Tacurong'],
  'Region XIII - Caraga': ['Butuan', 'Surigao City', 'Bislig', 'Tandag', 'Cabadbaran'],
  'BARMM - Bangsamoro Autonomous Region': ['Cotabato City', 'Marawi', 'Lamitan', 'Jolo']
};
const cityOpts = r => (REGIONS[r] || Object.values(REGIONS).flat()).map(c => `<option value="${esc(c)}">`).join('');
// Slide row: [heading, text, button label, button link, image, image description]
const SLIDES = [
  ['The art of fine fragrance', 'Perfumes made for everyday wear, special nights and everything in between.', 'Shop now', '#shop', 'images/hero-1.webp', 'The Ultimate Fragrancelabph scent guide: six bottles for men, women and unisex fragrances'],
  ['Indulge in the essence of elegance', 'Floral, woody and gourmand scents that are easy to layer and even easier to gift.', 'Shop best sellers', '#shop?col=best', 'images/hero-2.webp', 'A hand holding a Fragrancelab Mar de Valaya bottle: the smell of quiet luxury'],
  ['Discover your scent', 'New scents land often. Be the first to try the latest releases.', 'See new arrivals', '#shop?col=new', 'images/hero-3.webp', 'Fragrancelab Black Vanilla and Floralbomb bottles']
];

// Sizes and prices (pesos). Edit here and the whole shop updates.
const SIZES = { '10ml': 129, '30ml': 279, '50ml': 379 };
const DEF_SIZE = '50ml';

// Product photos: add 'Product name': 'images/file.webp' as you get them. Products without one show the placeholder.
const IMAGES = {
  'Mr Sport': 'images/mr-sport.webp',
  'Eroic': 'images/eroic.webp',
  'Homme Liberty': 'images/homme-liberty.webp',
  'Myself': 'images/myself.webp',
  'Y Men EDP': 'images/y-men-edp.webp',
  'Legendary': 'images/legendary.webp',
  'Victor': 'images/victor.webp',
  'Millionaire': 'images/millionaire.webp',
  'Ocean Blue': 'images/ocean-blue.webp',
  'Ultramen': 'images/ultramen.webp',
  'Code Black': 'images/code-black.webp',
  'Code Red': 'images/code-red.webp',
  'White Blanc': 'images/white-blanc.webp',
  'Homme Eclat': 'images/homme-eclat.webp',
  'Le Imagination': 'images/le-imagination.webp',
  'Silver MT': 'images/silver-mt.webp',
  'Savage Man': 'images/savage-man.webp',
  'Aqua de Citrus': 'images/aqua-de-citrus.webp',
  'Stronger Intensely': 'images/stronger-intensely.webp',
  'The Boss': 'images/the-boss.webp',
  'Scandal Men': 'images/scandal-men.webp',
  'Aquatic Marine': 'images/aquatic-marine.webp',
  'Extreme': 'images/extreme.webp',
  'Blueman': 'images/blueman.webp',
  'Happy Men': 'images/happy-men.webp',
  'Royale': 'images/royale.webp',
  'Floralbomb': 'images/floralbomb.webp',
  'Sexybomb': 'images/sexybomb.webp',
  'Black Vanilla': 'images/black-vanilla.webp',
  'Liberty': 'images/liberty.webp',
  'L’E Dole': 'images/l-e-dole.webp',
  'Eclat': 'images/eclat.webp',
  'Modern Princess': 'images/modern-princess.webp',
  'Mar de Valaya': 'images/mar-de-valaya.webp',
  'Bright Crystal': 'images/bright-crystal.webp',
  'Purple': 'images/purple.webp',
  'Joy Adore': 'images/joy-adore.webp',
  'Miss Roses': 'images/miss-roses.webp',
  'Lite Blue': 'images/lite-blue.webp',
  'Spellbound': 'images/spellbound.webp',
  'Peony Blush': 'images/peony-blush.webp',
  'Crystalline': 'images/crystalline.webp',
  'GG Girl': 'images/gg-girl.webp',
  'Chance Gold': 'images/chance-gold.webp',
  'Chance Pink': 'images/chance-pink.webp',
  'Lady Damsel': 'images/lady-damsel.webp',
  'Khloe': 'images/khloe.webp',
  'Happy Women': 'images/happy-women.webp',
  'Rosa Delina': 'images/rosa-delina.webp',
  'Blooming Floral': 'images/blooming-floral.webp',
  'Miss Ari': 'images/miss-ari.webp',
  'Cloud': 'images/cloud.webp',
  'Cloud Pink': 'images/cloud-pink.webp',
  'Moonlight': 'images/moonlight.webp',
  'Billieish': 'images/billieish.webp',
  'Berry Goddess': 'images/berry-goddess.webp',
  'Weekend': 'images/weekend.webp',
  'Amethyst': 'images/amethyst.webp',
  'Coral': 'images/coral.webp',
  'Pistachio Gelato': 'images/pistachio-gelato.webp',
  'Vanilla Powder': 'images/vanilla-powder.webp',
  'Apogee': 'images/apogee.webp',
  'Sable Rose': 'images/sable-rose.webp',
  'Glossy You': 'images/glossy-you.webp',
  'English Pear': 'images/english-pear.webp',
  'Nectarine': 'images/nectarine.webp',
  'Wild Bluebell': 'images/wild-bluebell.webp',
  'Fluid Gold': 'images/fluid-gold.webp',
  'Fluid Silver': 'images/fluid-silver.webp',
  'C. One': 'images/c-one.webp',
  'Matcha Meditation': 'images/matcha-meditation.webp',
  'Lazy Sunday': 'images/lazy-sunday.webp',
  'Baccarat': 'images/baccarat.webp',
  'Blanch Clean': 'images/blanch-clean.webp',
  'Mojave Ghost': 'images/mojave-ghost.webp',
  'Sundazed': 'images/sundazed.webp',
  'El Papier': 'images/el-papier.webp',
  'Jardin Verde': 'images/jardin-verde.webp',
  'Poppy & Barley': 'images/poppy-and-barley.webp',
  'Woodsage': 'images/woodsage.webp',
  'Another 13': 'images/another-13.webp',
  'Santalwood': 'images/santalwood.webp'
};
const IMG_W = 600, IMG_H = 600;
// Best sellers and new arrivals: product names, shown in this order on the home page and the Shop filters.
const BEST = ['Homme Eclat', 'Savage Man', 'Fluid Silver', 'Eclat', 'Black Vanilla', 'Sexybomb', 'Baccarat', 'Santalwood', 'Another 13'];
const NEW = ['Royale', 'Victor', 'Lite Blue', 'Berry Goddess', 'Jardin Verde', 'Mar de Valaya'];

// Row format: [name, inspired by, scent notes (from the list in SCENTS)]. Prices come from SIZES above.
const CATALOG = {
  him: [
    ['Mr Sport', 'Ralph Lauren Polo Sport', ['Citrus', 'Fresh', 'Aromatic']],
    ['Eroic', 'Versace Eros', ['Fresh', 'Sweet', 'Vanilla']],
    ['Homme Liberty', 'YSL L’Homme Libre', ['Woody', 'Fresh', 'Spicy']],
    ['Myself', 'YSL MYSLF', ['Woody', 'Floral', 'Fresh']],
    ['Y Men EDP', 'YSL Y Eau de Parfum', ['Fresh', 'Aromatic', 'Woody']],
    ['Legendary', 'Montblanc Legend', ['Aromatic', 'Fresh', 'Woody']],
    ['Victor', 'Paco Rabanne Invictus', ['Fresh', 'Aquatic', 'Woody']],
    ['Millionaire', 'Paco Rabanne One Million', ['Spicy', 'Sweet', 'Amber']],
    ['Ocean Blue', 'Ralph Lauren Polo Blue', ['Aquatic', 'Fresh', 'Aromatic']],
    ['Ultramen', 'Jean Paul Gaultier Ultra Male', ['Sweet', 'Vanilla', 'Aromatic']],
    ['Code Black', 'Lacoste Black', ['Woody', 'Spicy', 'Fresh']],
    ['Code Red', 'Lacoste Red', ['Citrus', 'Spicy', 'Woody']],
    ['White Blanc', 'Lacoste White Blanc', ['Citrus', 'Fresh', 'Woody']],
    ['Homme Eclat', 'Lanvin Homme Eclat', ['Citrus', 'Aromatic', 'Fresh']],
    ['Le Imagination', 'Louis Vuitton Imagination', ['Citrus', 'Spicy', 'Woody']],
    ['Silver MT', 'Creed Silver Mountain Water', ['Citrus', 'Green', 'Fresh']],
    ['Savage Man', 'Dior Sauvage', ['Spicy', 'Citrus', 'Amber']],
    ['Aqua de Citrus', 'Giorgio Armani Acqua di Gio', ['Aquatic', 'Citrus', 'Fresh']],
    ['Stronger Intensely', 'Giorgio Armani Stronger With You Intensely', ['Amber', 'Spicy', 'Vanilla']],
    ['The Boss', 'Hugo Boss Bottled', ['Woody', 'Spicy', 'Fruity']],
    ['Scandal Men', 'Jean Paul Gaultier Scandal', ['Amber', 'Sweet', 'Gourmand']],
    ['Aquatic Marine', 'Bvlgari Aqva Marine', ['Aquatic', 'Fresh', 'Citrus']],
    ['Extreme', 'Bvlgari Pour Homme Extreme', ['Citrus', 'Spicy', 'Aromatic']],
    ['Blueman', 'Chanel Bleu de Chanel', ['Citrus', 'Woody', 'Aromatic']],
    ['Happy Men', 'Clinique Happy Men', ['Citrus', 'Fresh', 'Aromatic']],
    ['Royale', 'Creed Aventus', ['Fruity', 'Woody', 'Fresh']]
  ],
  her: [
    ['Floralbomb', 'Viktor & Rolf Flowerbomb', ['Floral', 'Powdery', 'Sweet']],
    ['Sexybomb', 'Victoria’s Secret Bombshell', ['Fruity', 'Floral', 'Sweet']],
    ['Black Vanilla', 'YSL Black Opium', ['Gourmand', 'Vanilla', 'Sweet']],
    ['Liberty', 'YSL Libre', ['Floral', 'Vanilla', 'Aromatic']],
    ['L’E Dole', 'Lancôme Idôle', ['Floral', 'Musky', 'Powdery']],
    ['Eclat', 'Lanvin Éclat d’Arpège', ['Floral', 'Fresh', 'Green']],
    ['Modern Princess', 'Lanvin Modern Princess', ['Fruity', 'Sweet', 'Gourmand']],
    ['Mar de Valaya', 'Parfums de Marly Valaya', ['Floral', 'Musky', 'Powdery']],
    ['Bright Crystal', 'Versace Bright Crystal', ['Fruity', 'Floral', 'Fresh']],
    ['Purple', 'Versace Dylan Purple', ['Fruity', 'Floral', 'Sweet']],
    ['Joy Adore', 'Dior J’adore', ['Floral', 'Fruity', 'Fresh']],
    ['Miss Roses', 'Dior Miss Dior Roses', ['Floral', 'Citrus', 'Fresh']],
    ['Lite Blue', 'Dolce & Gabbana Light Blue', ['Citrus', 'Fresh', 'Fruity']],
    ['Spellbound', 'Louis Vuitton Spell On You', ['Floral', 'Fruity', 'Powdery']],
    ['Peony Blush', 'Jo Malone Peony & Blush Suede', ['Floral', 'Fruity', 'Powdery']],
    ['Crystalline', 'Bvlgari Omnia Crystalline', ['Fresh', 'Green', 'Floral']],
    ['GG Girl', 'Carolina Herrera Good Girl', ['Floral', 'Sweet', 'Gourmand']],
    ['Chance Gold', 'Chanel Chance', ['Floral', 'Fresh', 'Powdery']],
    ['Chance Pink', 'Chanel Chance Eau Tendre', ['Fruity', 'Floral', 'Musky']],
    ['Lady Damsel', 'Chanel Coco Mademoiselle', ['Citrus', 'Floral', 'Amber']],
    ['Khloe', 'Chloé Eau de Parfum', ['Floral', 'Powdery', 'Fresh']],
    ['Happy Women', 'Clinique Happy for Women', ['Citrus', 'Floral', 'Fruity']],
    ['Rosa Delina', 'Parfums de Marly Delina', ['Floral', 'Fruity', 'Sweet']],
    ['Blooming Floral', 'Dior Miss Dior Blooming Bouquet', ['Floral', 'Fresh', 'Powdery']],
    ['Miss Ari', 'Ariana Grande Ari', ['Sweet', 'Fruity', 'Musky']],
    ['Cloud', 'Ariana Grande Cloud', ['Gourmand', 'Sweet', 'Vanilla']],
    ['Cloud Pink', 'Ariana Grande Cloud Pink', ['Fruity', 'Sweet', 'Musky']],
    ['Moonlight', 'Ariana Grande Moonlight', ['Floral', 'Sweet', 'Musky']],
    ['Billieish', 'Billie Eilish Eilish', ['Amber', 'Sweet', 'Vanilla']],
    ['Berry Goddess', 'Burberry Goddess', ['Vanilla', 'Aromatic', 'Gourmand']],
    ['Weekend', 'Burberry Weekend for Women', ['Floral', 'Fresh', 'Fruity']],
    ['Amethyst', 'Bvlgari Omnia Amethyste', ['Floral', 'Fruity', 'Powdery']],
    ['Coral', 'Bvlgari Omnia Coral', ['Fruity', 'Floral', 'Fresh']]
  ],
  all: [
    ['Pistachio Gelato', 'Kayali Yum Pistachio Gelato', ['Gourmand', 'Sweet', 'Vanilla']],
    ['Vanilla Powder', 'Matiere Premiere Vanilla Powder', ['Vanilla', 'Powdery', 'Sweet']],
    ['Apogee', 'Louis Vuitton Apogée', ['Floral', 'Fresh', 'Musky']],
    ['Sable Rose', 'Louis Vuitton Les Sables Roses', ['Floral', 'Woody', 'Spicy']],
    ['Glossy You', 'Glossier You', ['Musky', 'Amber', 'Spicy']],
    ['English Pear', 'Jo Malone English Pear & Freesia', ['Fruity', 'Floral', 'Fresh']],
    ['Nectarine', 'Jo Malone Nectarine Blossom & Honey', ['Fruity', 'Sweet', 'Floral']],
    ['Wild Bluebell', 'Jo Malone Wild Bluebell', ['Floral', 'Fresh', 'Green']],
    ['Fluid Gold', 'Maison Francis Kurkdjian Gentle Fluidity Gold', ['Amber', 'Spicy', 'Vanilla']],
    ['Fluid Silver', 'Maison Francis Kurkdjian Gentle Fluidity Silver', ['Aromatic', 'Woody', 'Musky']],
    ['C. One', 'Calvin Klein CK One', ['Citrus', 'Green', 'Musky']],
    ['Matcha Meditation', 'Maison Margiela Replica Matcha Meditation', ['Green', 'Fresh', 'Woody']],
    ['Lazy Sunday', 'Maison Margiela Replica Lazy Sunday Morning', ['Powdery', 'Musky', 'Floral']],
    ['Baccarat', 'Maison Francis Kurkdjian Baccarat Rouge 540', ['Amber', 'Woody', 'Sweet']],
    ['Blanch Clean', 'Byredo Blanche', ['Powdery', 'Musky', 'Floral']],
    ['Mojave Ghost', 'Byredo Mojave Ghost', ['Woody', 'Floral', 'Musky']],
    ['Sundazed', 'Byredo Sundazed', ['Citrus', 'Fresh', 'Sweet']],
    ['El Papier', 'Diptyque L’Eau Papier', ['Powdery', 'Musky', 'Woody']],
    ['Jardin Verde', 'Hermès Un Jardin sur le Toit', ['Green', 'Fruity', 'Fresh']],
    ['Poppy & Barley', 'Jo Malone Poppy & Barley', ['Floral', 'Green', 'Woody']],
    ['Woodsage', 'Jo Malone Wood Sage & Sea Salt', ['Woody', 'Aquatic', 'Aromatic']],
    ['Another 13', 'Le Labo Another 13', ['Musky', 'Amber', 'Woody']],
    ['Santalwood', 'Le Labo Santal 33', ['Woody', 'Spicy', 'Sweet']]
  ]
};
const P = Object.entries(CATALOG).flatMap(([g, rows]) => rows.map(([n, ins, sn]) => ({ g, n, ins, sn, p: SIZES[DEF_SIZE], img: IMAGES[n] })))
  .map((p, i) => ({ ...p, id: i + 1, best: BEST.includes(p.n), new: NEW.includes(p.n) }));
const hay = p => (p.n + ' ' + p.ins + ' ' + p.sn.join(' ') + ' ' + GL[p.g]).toLowerCase();

/* ---------- Storage ---------- */
const ls = {
  get(k, d) { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } },
  set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} }
};
let cart = ls.get('flph-cart-v2', {}), rate = 0;

/* ---------- Cart helpers ---------- */
const find = id => P.find(p => p.id == id);
// Cart keys look like "12|30ml" (product id | size). Keys without a size count as the default size.
const items = () => Object.entries(cart).map(([key, q]) => {
  const [id, size = DEF_SIZE] = key.split('|'), prod = find(id);
  return prod && SIZES[size] ? { ...prod, q, key, s: size, p: SIZES[size] } : null;
}).filter(Boolean);
const sub = () => items().reduce((s, i) => s + i.p * i.q, 0);
const ship = () => (!sub() || sub() >= FREE_SHIP ? 0 : SHIP_FEE);
const dAmt = () => Math.round(sub() * rate);
const total = () => sub() - dAmt() + ship();
function save() {
  ls.set('flph-cart-v2', cart);
  $('#count').textContent = Object.values(cart).reduce((a, b) => a + b, 0);
}
function toast(m) {
  const t = $('#toast');
  t.textContent = m; t.classList.add('on');
  clearTimeout(toast.t);
  toast.t = setTimeout(() => t.classList.remove('on'), 1800);
}

/* ---------- Templates ---------- */
// IMAGE PLACEHOLDER: replace the BOTTLE svg inside .ph with <img src="images/..." alt="...">
const CHK = '<svg class="chk" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10.5l4 4 8-9"/></svg>';
const split = t => t.split(' ').map((w, i, a) => `<span class="w${i == a.length - 1 ? ' it' : ''}"><span style="--i:${i}">${w}</span></span>`).join(' ');
const BOTTLE = '<svg viewBox="0 0 40 60" fill="currentColor" opacity=".3" aria-hidden="true"><rect x="15" y="2" width="10" height="9" rx="2"/><rect x="8" y="13" width="24" height="44" rx="7"/></svg>';
const pic = (p, cls = '', extra = '') => p.img
  ? `<div class="ph ${cls}"><img src="${p.img}" alt="${esc(p.n)} bottle" width="${IMG_W}" height="${IMG_H}" loading="lazy" decoding="async">${extra}</div>`
  : `<div class="ph ${cls}" role="img" aria-label="Image placeholder for ${esc(p.n)}">${BOTTLE}${extra}</div>`;
const sizePick = p => `<div class="sizes" role="group" aria-label="Choose size for ${esc(p.n)}">${Object.entries(SIZES).map(([z, pr]) => `<button type="button" class="size${z == DEF_SIZE ? ' on' : ''}" data-size="${z}" data-price="${pr}" aria-pressed="${z == DEF_SIZE}"><b>${z}</b><small>${PESO(pr)}</small></button>`).join('')}</div>`;
const card = p => `<article class="card">${pic(p, '', p.best ? '<span class="tag">Best seller</span>' : p.new ? '<span class="tag">New</span>' : '')}
<div class="info"><small>${GL[p.g]}</small><h3>${esc(p.n)}</h3><p class="notes">Inspired by ${esc(p.ins)}</p><small>${p.sn.join(', ')}</small>
${sizePick(p)}
<div class="row"><b class="price">${PESO(SIZES[DEF_SIZE])}</b><button class="btn sm" data-add="${p.id}">Add to cart</button></div></div></article>`;
const noteImg = n => `images/notes/${n.toLowerCase()}.webp`;
const noteTile = (s, n) => `<a class="tile note" href="#shop?note=${s}"><div class="ph nt"><img src="${noteImg(s)}" alt="" width="120" height="120" loading="lazy" decoding="async"></div><h3>${s}</h3><span>${n} item${n == 1 ? '' : 's'}</span></a>`;
const tile = (href, t, s) => `<a class="tile" href="${href}"><div class="ph sm" role="img" aria-label="${t} image placeholder">${BOTTLE}</div><h3>${t}</h3>${s ? `<span>${s}</span>` : ''}</a>`;
const totals = () => `<dl><dt>Subtotal</dt><dd>${PESO(sub())}</dd>${rate ? `<dt>Discount</dt><dd>−${PESO(dAmt())}</dd>` : ''}<dt>Shipping</dt><dd>${ship() ? PESO(ship()) : 'Free'}</dd><dt>Total</dt><dd><b>${PESO(total())}</b></dd></dl>${ship() ? `<p class="sub">Add ${PESO(FREE_SHIP - sub())} more for free shipping.</p>` : ''}`;
const summary = (b, code) => `<aside class="box"><h3>Order summary</h3>${b}${code ? '<div class="disc"><input id="code" placeholder="Discount code" aria-label="Discount code" autocomplete="off"><button class="btn ghost" type="button" data-apply="1">Apply</button></div>' : ''}<div id="tot">${totals()}</div></aside>`;
const hero = () => `<section class="hero" aria-roledescription="carousel" aria-label="Featured"><div class="slides">${SLIDES.map(([h, t, b, l, img, alt], i) => `<div class="slide" role="group" aria-roledescription="slide" aria-label="${i + 1} of ${SLIDES.length}"><div><h2>${split(h)}</h2><p>${t}</p><a class="btn" href="${l}">${b}</a></div><div class="ph big hero-img"><img src="${img}" alt="${esc(alt)}" decoding="async"${i ? ' loading="lazy"' : ''}></div></div>`).join('')}</div>
<div class="ctl"><button class="arrow" data-step="-1" aria-label="Previous slide">‹</button>${SLIDES.map((_, i) => `<button class="dot" data-dot="${i}" aria-label="Go to slide ${i + 1}" aria-current="${!i}"></button>`).join('')}<button class="arrow" data-step="1" aria-label="Next slide">›</button></div></section>`;

const views = {
  home: () => `${hero()}
<section><div class="head"><h2>Best sellers</h2><a href="#shop?col=best">View all</a></div><div class="grid">${BEST.map(n => P.find(p => p.n == n)).map(card).join('')}</div></section>
<section><div class="head"><h2>New arrivals</h2><a href="#shop?col=new">View all</a></div><div class="grid">${NEW.map(n => P.find(p => p.n == n)).map(card).join('')}</div></section>
<section><div class="head"><h2>Sample the spectrum</h2><a href="#shop">Shop all</a></div><div class="tiles">${SCENTS.map(s => { const n = P.filter(p => p.sn.includes(s)).length; return noteTile(s, n); }).join('')}</div></section>
<section class="perks"><div><b>Free shipping</b><span>On orders of ${PESO(FREE_SHIP)} and up</span></div><div><b>Cash on delivery</b><span>Pay when it arrives</span></div><div><b>Carefully packed</b><span>Boxed and wrapped for the trip</span></div></section>`,

  shop: q => {
    const col = q.get('col') || '', g = q.get('g') || '', note = q.get('note') || '', term = q.get('q') || '', sort = q.get('sort') || '';
    const r = P.filter(p => (!col || p[col] === true) && (!g || p.g == g) && (!note || p.sn.includes(note)) && (!term || hay(p).includes(term.toLowerCase())));
    const order = col == 'best' ? BEST : col == 'new' ? NEW : null;
    if (order) r.sort((a, b) => order.indexOf(a.n) - order.indexOf(b.n));
    if (sort == 'low') r.sort((a, b) => a.p - b.p);
    if (sort == 'high') r.sort((a, b) => b.p - a.p);
    const title = term ? 'Search results' : col == 'best' ? 'Best sellers' : col == 'new' ? 'New arrivals' : g ? GL[g] : note ? note + ' scents' : 'Shop';
    const chip = (a, t, on) => `<button class="chip${on ? ' on' : ''}" ${a}>${t}</button>`;
    const opt = (v, t, cur) => `<option value="${v}"${cur == v ? ' selected' : ''}>${t}</option>`;
    return `<h1 class="pg">${title}</h1>
<div class="filters">${chip('data-all="1"', 'All', !col && !g)}${chip('data-col="best"', 'Best Sellers', col == 'best')}${chip('data-col="new"', 'New Arrivals', col == 'new')}${GENDERS.map(([k, t]) => chip(`data-g="${k}"`, t, g == k)).join('')}
<select id="note" aria-label="Filter by scent note">${opt('', 'All scent notes', note)}${SCENTS.map(s => opt(s, s, note)).join('')}</select>
<select id="sort" aria-label="Sort products">${opt('', 'Featured', sort)}${opt('low', 'Price: low to high', sort)}${opt('high', 'Price: high to low', sort)}</select></div>
<p class="mute">${r.length} product${r.length == 1 ? '' : 's'}${term ? ` for "${esc(term)}"` : ''}</p>
${r.length ? `<div class="grid">${r.map(card).join('')}</div>` : '<div class="empty"><h2>No matches</h2><p class="mute">Try a different word or clear the filters.</p><a class="btn" href="#shop">Show all products</a></div>'}`;
  },

  cart: () => {
    const it = items();
    if (!it.length) return `<div class="cartempty"><h1>Your cart</h1><h2>Your cart is currently empty.</h2><p>Begin your exploration with these signature collections.</p><a class="btn" href="#shop">Continue shopping</a></div>`;
    return `<h1 class="pg">Your cart</h1><div class="two"><div>${it.map(i => `<div class="line">${pic(i, 'xs')}
<div><h3>${esc(i.n)}</h3><span class="mute">${i.s}, ${PESO(i.p)} each</span>
<div class="qty"><button data-dec="${i.key}" aria-label="Decrease quantity">−</button><span>${i.q}</span><button data-inc="${i.key}" aria-label="Increase quantity">+</button><button class="link" data-rm="${i.key}">Remove</button></div></div>
<b>${PESO(i.p * i.q)}</b></div>`).join('')}</div>${summary('', false).replace('</aside>', '<a class="btn" href="#checkout">Proceed to checkout</a></aside>')}</div>`;
  },

  checkout: () => {
    const it = items();
    if (!it.length) return views.cart();
    const lines = it.map(i => `<div class="sumline"><div class="thumb">${pic(i)}</div><span>${esc(i.n)} x ${i.q}<br><small>${i.s}</small></span><b>${PESO(i.p * i.q)}</b></div>`).join('');
    return `<h1 class="pg">Checkout</h1><div class="two"><form id="co" class="box form">
<h3>Contact</h3>
<label>Email<input name="email" type="email" required autocomplete="email" placeholder="e.g. juan@email.com"></label>
<label class="opt"><input type="checkbox" name="news"> Email me with news and offers</label>
<h3>Delivery address</h3>
<div class="r2"><label>First name<input name="first" required autocomplete="given-name" placeholder="e.g. Juan"></label><label>Last name<input name="last" required autocomplete="family-name" placeholder="e.g. Dela Cruz"></label></div>
<label>Address<input name="addr" required autocomplete="address-line1" placeholder="House no., street, barangay"></label>
<label>Apartment, suite, etc. (optional)<input name="apt" autocomplete="address-line2" placeholder="Unit, building, floor (optional)"></label>
<div class="r3"><label>Region<select name="region" required autocomplete="address-level1"><option value="">Select region</option>${Object.keys(REGIONS).map(r => `<option>${r}</option>`).join('')}</select></label>
<label>City<input name="city" required list="cities" autocomplete="off" placeholder="e.g. Cebu City"><datalist id="cities">${cityOpts()}</datalist></label>
<label>Postal code<input name="zip" required inputmode="numeric" pattern="[0-9]{4}" title="4-digit postal code" autocomplete="postal-code" placeholder="e.g. 1100" maxlength="4"></label></div>
<label>Phone<input name="phone" required inputmode="tel" pattern="(\\+63|0)9[0-9]{9}" title="Example: 09171234567" autocomplete="tel" placeholder="e.g. 09171234567"></label>
<h3>Shipping method</h3>
<label class="opt"><input type="radio" name="ship" checked> Standard delivery <b style="margin-left:auto">${ship() ? PESO(ship()) : 'Free'}</b></label>
<h3>Payment</h3>
<p class="sub">Demo store: no payment is taken, so please don't enter real card details.</p>
<label class="opt"><input type="radio" name="pay" value="QRPh" checked> QRPh</label>
<label class="opt"><input type="radio" name="pay" value="Credit or debit card"> Credit or debit card</label>
<div id="cardf" class="form" hidden>
<label>Card number<input name="cc" required disabled inputmode="numeric" pattern="[0-9 ]{13,19}" placeholder="e.g. 1234 5678 9012 3456" autocomplete="cc-number"></label>
<label>Name on card<input name="ccname" required disabled autocomplete="cc-name" placeholder="Name as shown on the card"></label>
<div class="r2"><label>Expiration (MM / YY)<input name="exp" required disabled pattern="(0[1-9]|1[0-2]) ?/ ?[0-9]{2}" placeholder="MM / YY" autocomplete="cc-exp"></label><label>Security code<input name="cvv" required disabled inputmode="numeric" pattern="[0-9]{3,4}" autocomplete="cc-csc" placeholder="3 or 4 digits"></label></div></div>
<label class="opt"><input type="radio" name="pay" value="Cash on delivery"> Cash on delivery</label>
<h3>Billing address</h3>
<label class="opt"><input type="radio" name="bill" value="same" checked> Same as shipping address</label>
<label class="opt"><input type="radio" name="bill" value="diff"> Use a different billing address</label>
<div id="billf" class="form" hidden><label>Address<input name="baddr" required disabled autocomplete="billing address-line1" placeholder="House no., street, barangay"></label>
<div class="r2"><label>City<input name="bcity" required disabled placeholder="e.g. Quezon City"></label><label>Postal code<input name="bzip" required disabled inputmode="numeric" pattern="[0-9]{4}" placeholder="e.g. 1100" maxlength="4"></label></div></div>
<button class="btn">Pay now</button><a class="back" href="#cart">Return to cart</a></form>
${summary(lines, true)}</div>`;
  },

  about: () => `<h1 class="pg">About FragrancelabPH</h1><div class="two"><div class="ph big" role="img" aria-label="About image placeholder">${BOTTLE}</div>
<div class="prose"><p>FragrancelabPH is a Philippine fragrance shop for people who like to try, layer and gift scents. Replace this paragraph with your own story.</p>
<p>Questions about an order? Add your Facebook page or email here.</p></div></div>`
};

const done = d => `<div class="cartempty"><svg class="okmark" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/><path d="M14 27l8 8 16-17"/></svg><h1>Thank you, ${esc(d.first)}!</h1>
<p>Order <b>${d.no}</b> is placed. Total ${PESO(d.total)}, paying by ${esc(d.pay)}.<br>A confirmation is on its way to ${esc(d.email)}.</p><a class="btn" href="#shop">Keep shopping</a></div>`;

/* ---------- Hero slideshow ---------- */
let hi = 0, ht;
function slide(n) {
  const s = document.querySelectorAll('.slide');
  if (!s.length) return;
  hi = (n + s.length) % s.length;
  s.forEach((e, i) => { e.classList.toggle('on', i == hi); e.setAttribute('aria-hidden', i != hi); });
  document.querySelectorAll('.dot').forEach((d, i) => d.setAttribute('aria-current', i == hi));
}
function auto() {
  clearInterval(ht);
  if (matchMedia('(prefers-reduced-motion:reduce)').matches) return;
  ht = setInterval(() => { if (!document.querySelector('.hero:hover,.hero:focus-within')) slide(hi + 1); }, 6000);
}

/* ---------- Scroll reveal (home sections) ---------- */
const io = 'IntersectionObserver' in window ? new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add('vis'); io.unobserve(e.target); }
}), { threshold: 0.12 }) : null;

const REVEAL = '.pg,.head,.filters,.card,.tile,.perks>div,.line,.box,.cartempty,.prose,.empty,.two>.ph.big';
function reveal() {
  if (!io) return;
  document.querySelectorAll(REVEAL).forEach(el => {
    if (el.closest('.hero')) return;
    el.style.setProperty('--d', ([...el.parentNode.children].indexOf(el) % 6) * 70 + 'ms');
    el.classList.add('rv'); io.observe(el);
  });
}

/* ---------- Light parallax (desktop only) ---------- */
const PARA = matchMedia('(min-width:761px) and (prefers-reduced-motion:no-preference)');
let ptick = false;
addEventListener('scroll', () => {
  if (ptick) return;
  ptick = true;
  requestAnimationFrame(() => {
    ptick = false;
    const h = $('.hero');
    if (h) h.style.setProperty('--py', PARA.matches ? Math.min(scrollY, 900) * 0.25 + 'px' : '0px');
  });
}, { passive: true });

/* ---------- Categories dropdown ---------- */
const cb = $('#catBtn'), cm = $('#catMenu'), dd = cb.parentElement;
const L = (h, t) => `<li><a href="${h}">${t}</a></li>`;
cm.innerHTML = `<div class="in"><div><h4>Collections</h4><ul>${L('#shop?col=best', 'Best Sellers')}${L('#shop?col=new', 'New Arrivals')}${L('#shop', 'Shop All')}</ul></div>
<div><h4>By Gender</h4><ul>${GENDERS.map(([k, t]) => L('#shop?g=' + k, t)).join('')}</ul></div>
<div><h4>Scent Notes</h4><ul class="cols">${SCENTS.map(s => L('#shop?note=' + s, `<img class="nd" src="${noteImg(s)}" alt="" width="24" height="24" loading="lazy">${s}`)).join('')}</ul></div></div>`;
const menu = o => { cm.classList.toggle('open', o); cb.setAttribute('aria-expanded', o); };
const canHover = () => matchMedia('(hover:hover)').matches;
let mt;
cb.onclick = () => menu(canHover() ? true : !cm.classList.contains('open'));
dd.addEventListener('mouseenter', () => { if (canHover()) { clearTimeout(mt); menu(true); } });
dd.addEventListener('mouseleave', () => { mt = setTimeout(() => menu(false), 150); });
addEventListener('keydown', e => { if (e.key == 'Escape' && cm.classList.contains('open')) { menu(false); cb.focus(); } });

/* ---------- Router ---------- */
const qs = () => new URLSearchParams(location.hash.split('?')[1] || '');
function go(o) {
  const q = qs();
  for (const k in o) o[k] ? q.set(k, o[k]) : q.delete(k);
  location.hash = 'shop?' + q;
}
function render(keepScroll) {
  const [v, query] = (location.hash.slice(1) || 'home').split('?');
  const view = views[v] ? v : v == 'categories' ? 'shop' : 'home', params = new URLSearchParams(query || '');
  app.innerHTML = views[view](params);
  document.querySelectorAll('.nav>a').forEach(a => a.classList.toggle('on', a.dataset.v == view || (view == 'checkout' && a.dataset.v == 'cart')));
  $('#suggest').hidden = true;
  menu(false);
  $('#q').value = view == 'shop' ? params.get('q') || '' : '';
  hi = 0; clearInterval(ht);
  if (view == 'home') { requestAnimationFrame(() => requestAnimationFrame(() => slide(0))); auto(); }
  if (keepScroll !== true) reveal();
  if (keepScroll !== true) scrollTo(0, 0);
}
addEventListener('hashchange', () => render());

/* ---------- Events ---------- */
const tog = (s, on) => { const el = $(s); el.hidden = !on; el.querySelectorAll('input').forEach(i => i.disabled = !on); };
document.addEventListener('click', e => {
  const t = e.target.closest('button'), d = t ? t.dataset : {};
  if (d.add) {
    const size = t.closest('.card')?.querySelector('.size.on')?.dataset.size || DEF_SIZE, key = d.add + '|' + size;
    cart[key] = (cart[key] || 0) + 1; save(); toast('Added to cart (' + size + ')');
    const c = $('#count'); c.classList.remove('bump'); void c.offsetWidth; c.classList.add('bump');
    t.innerHTML = CHK + ' Added'; t.classList.add('ok');
    clearTimeout(t.tm); t.tm = setTimeout(() => { t.textContent = 'Add to cart'; t.classList.remove('ok'); }, 1200);
  }
  if (d.size) {
    const c = t.closest('.card');
    c.querySelectorAll('.size').forEach(b => { b.classList.toggle('on', b == t); b.setAttribute('aria-pressed', b == t); });
    const pr = c.querySelector('.price'); pr.textContent = PESO(+d.price);
    pr.classList.remove('bump'); void pr.offsetWidth; pr.classList.add('bump');
  }
  if (d.inc) { cart[d.inc]++; save(); render(true); }
  if (d.dec) { cart[d.dec] > 1 ? cart[d.dec]-- : delete cart[d.dec]; save(); render(true); }
  if (d.rm) { delete cart[d.rm]; save(); render(true); }
  if (d.all) go({ col: '', g: '', note: '', q: '' });
  else if (d.col) go({ col: d.col, g: '' });
  else if (d.g) go({ g: d.g, col: '' });
  if (d.step) { slide(hi + +d.step); auto(); }
  if (d.dot) { slide(+d.dot); auto(); }
  if (d.apply) {
    const ok = $('#code').value.trim().toUpperCase() == DISCOUNT_CODE;
    rate = ok ? DISCOUNT_RATE : 0;
    $('#tot').innerHTML = totals();
    toast(ok ? 'Discount applied' : 'That code is not valid');
  }
  if (!e.target.closest('.search')) $('#suggest').hidden = true;
  if (!e.target.closest('.dd') || e.target.closest('.menu a')) menu(false);
});
document.addEventListener('change', e => {
  if (e.target.id == 'sort') go({ sort: e.target.value });
  if (e.target.id == 'note') go({ note: e.target.value });
  if (e.target.name == 'region') { const dl = $('#cities'); if (dl) dl.innerHTML = cityOpts(e.target.value); }
  if (e.target.name == 'pay' || e.target.name == 'bill') {
    tog('#cardf', $('input[name=pay]:checked').value == 'Credit or debit card');
    tog('#billf', $('input[name=bill]:checked').value == 'diff');
  }
});
document.addEventListener('submit', e => {
  if (e.target.id != 'co') return;
  e.preventDefault();
  const f = Object.fromEntries(new FormData(e.target));
  const d = { first: f.first, email: f.email, pay: f.pay, no: 'FLPH-' + Date.now().toString(36).toUpperCase(), total: total() };
  cart = {}; rate = 0; save();
  app.innerHTML = done(d);
  reveal();
  scrollTo(0, 0);
});

/* ---------- Search with suggestions ---------- */
const q = $('#q'), sg = $('#suggest');
q.addEventListener('input', () => {
  const s = q.value.trim().toLowerCase();
  const r = s ? P.filter(p => hay(p).includes(s)).slice(0, 5) : [];
  sg.innerHTML = r.map(p => `<li><a href="#shop?q=${encodeURIComponent(p.n)}">${esc(p.n)}<span class="mute">from ${PESO(SIZES['10ml'])}</span></a></li>`).join('');
  sg.hidden = !r.length;
});
$('#searchForm').addEventListener('submit', e => {
  e.preventDefault();
  sg.hidden = true;
  location.hash = 'shop?q=' + encodeURIComponent(q.value.trim());
});

/* ---------- Dark / light mode ---------- */
const root = document.documentElement;
const setTheme = t => { root.dataset.theme = t; $('#theme').setAttribute('aria-checked', t == 'dark'); ls.set('flph-theme', t); };
setTheme(ls.get('flph-theme', matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light'));
$('#theme').onclick = () => setTheme(root.dataset.theme == 'dark' ? 'light' : 'dark');

save();
render();