<?php

namespace App\Support;

class CatalogData
{
    public static function scentNotes(): array
    {
        return [
            'Amber', 'Aquatic', 'Aromatic', 'Citrus', 'Floral',
            'Fresh', 'Fruity', 'Gourmand', 'Green', 'Musky',
            'Powdery', 'Spicy', 'Sweet', 'Vanilla', 'Woody',
        ];
    }

    public static function defaultVariants(): array
    {
        return [
            '10ml' => ['price' => 129.00, 'unit_cost' => 58.00, 'stock_qty' => 50],
            '30ml' => ['price' => 279.00, 'unit_cost' => 125.00, 'stock_qty' => 50],
            '50ml' => ['price' => 379.00, 'unit_cost' => 170.00, 'stock_qty' => 50],
        ];
    }

    public static function bestSellerNames(): array
    {
        return [
            'Homme Eclat', 'Savage Man', 'Fluid Silver', 'Eclat',
            'Black Vanilla', 'Sexybomb', 'Baccarat', 'Santalwood', 'Another 13',
        ];
    }

    public static function newArrivalNames(): array
    {
        return [
            'Royale', 'Victor', 'Lite Blue', 'Berry Goddess', 'Jardin Verde', 'Mar de Valaya',
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'heading' => 'The art of fine fragrance',
                'text' => 'Perfumes made for everyday wear, special nights and everything in between.',
                'button_label' => 'Shop now',
                'button_href' => '/shop',
                'image' => '/images/hero-1.webp',
                'alt' => 'The Ultimate Fragrancelabph scent guide: six bottles for men, women and unisex fragrances',
            ],
            [
                'heading' => 'Indulge in the essence of elegance',
                'text' => 'Floral, woody and gourmand scents that are easy to layer and even easier to gift.',
                'button_label' => 'Shop best sellers',
                'button_href' => '/shop?col=best',
                'image' => '/images/hero-2.webp',
                'alt' => 'A hand holding a Fragrancelab Mar de Valaya bottle: the smell of quiet luxury',
            ],
            [
                'heading' => 'Discover your scent',
                'text' => 'New scents land often. Be the first to try the latest releases.',
                'button_label' => 'See new arrivals',
                'button_href' => '/shop?col=new',
                'image' => '/images/hero-3.webp',
                'alt' => 'Fragrancelab Black Vanilla and Floralbomb bottles',
            ],
        ];
    }

    public static function regions(): array
    {
        return [
            'NCR - National Capital Region' => ['Metro Manila', 'Manila', 'Quezon City', 'Makati', 'Taguig', 'Pasig', 'Mandaluyong', 'Parañaque', 'Pasay', 'Caloocan', 'Las Piñas', 'Muntinlupa', 'Marikina', 'Valenzuela', 'Malabon', 'Navotas', 'San Juan', 'Pateros'],
            'CAR - Cordillera Administrative Region' => ['Baguio', 'La Trinidad', 'Tabuk', 'Bontoc', 'Bangued'],
            'Region I - Ilocos Region' => ['Laoag', 'Vigan', 'San Fernando (La Union)', 'Dagupan', 'Alaminos', 'Urdaneta', 'Candon'],
            'Region II - Cagayan Valley' => ['Tuguegarao', 'Ilagan', 'Santiago', 'Cauayan', 'Bayombong'],
            'Region III - Central Luzon' => ['Angeles', 'San Fernando (Pampanga)', 'Olongapo', 'Malolos', 'Tarlac City', 'Cabanatuan', 'Balanga', 'San Jose del Monte', 'Baliuag'],
            'Region IV-A - CALABARZON' => ['Batangas City', 'Lipa', 'Tanauan', 'Calamba', 'Santa Rosa', 'San Pablo', 'Antipolo', 'Bacoor', 'Dasmariñas', 'Imus', 'General Trias', 'Lucena', 'Cainta'],
            'Region IV-B - MIMAROPA' => ['Puerto Princesa', 'Calapan', 'Odiongan', 'Mamburao', 'Boac'],
            'Region V - Bicol Region' => ['Legazpi', 'Naga', 'Sorsogon City', 'Masbate City', 'Tabaco', 'Iriga'],
            'Region VI - Western Visayas' => ['Iloilo City', 'Bacolod', 'Roxas City', 'Kalibo', 'San Carlos', 'Bago'],
            'Region VII - Central Visayas' => ['Cebu City', 'Mandaue', 'Lapu-Lapu', 'Talisay', 'Dumaguete', 'Tagbilaran', 'Danao'],
            'Region VIII - Eastern Visayas' => ['Tacloban', 'Ormoc', 'Calbayog', 'Catbalogan', 'Maasin'],
            'Region IX - Zamboanga Peninsula' => ['Zamboanga City', 'Dipolog', 'Pagadian', 'Dapitan'],
            'Region X - Northern Mindanao' => ['Cagayan de Oro', 'Iligan', 'Valencia', 'Malaybalay', 'Ozamiz'],
            'Region XI - Davao Region' => ['Davao City', 'Tagum', 'Digos', 'Panabo', 'Mati'],
            'Region XII - SOCCSKSARGEN' => ['General Santos', 'Koronadal', 'Kidapawan', 'Tacurong'],
            'Region XIII - Caraga' => ['Butuan', 'Surigao City', 'Bislig', 'Tandag', 'Cabadbaran'],
            'BARMM - Bangsamoro Autonomous Region' => ['Cotabato City', 'Marawi', 'Lamitan', 'Jolo'],
        ];
    }

    public static function images(): array
    {
        return [
            'Mr Sport' => '/images/mr-sport.webp',
            'Eroic' => '/images/eroic.webp',
            'Homme Liberty' => '/images/homme-liberty.webp',
            'Myself' => '/images/myself.webp',
            'Y Men EDP' => '/images/y-men-edp.webp',
            'Legendary' => '/images/legendary.webp',
            'Victor' => '/images/victor.webp',
            'Millionaire' => '/images/millionaire.webp',
            'Ocean Blue' => '/images/ocean-blue.webp',
            'Ultramen' => '/images/ultramen.webp',
            'Code Black' => '/images/code-black.webp',
            'Code Red' => '/images/code-red.webp',
            'White Blanc' => '/images/white-blanc.webp',
            'Homme Eclat' => '/images/homme-eclat.webp',
            'Le Imagination' => '/images/le-imagination.webp',
            'Silver MT' => '/images/silver-mt.webp',
            'Savage Man' => '/images/savage-man.webp',
            'Aqua de Citrus' => '/images/aqua-de-citrus.webp',
            'Stronger Intensely' => '/images/stronger-intensely.webp',
            'The Boss' => '/images/the-boss.webp',
            'Scandal Men' => '/images/scandal-men.webp',
            'Aquatic Marine' => '/images/aquatic-marine.webp',
            'Extreme' => '/images/extreme.webp',
            'Blueman' => '/images/blueman.webp',
            'Happy Men' => '/images/happy-men.webp',
            'Royale' => '/images/royale.webp',
            'Floralbomb' => '/images/floralbomb.webp',
            'Sexybomb' => '/images/sexybomb.webp',
            'Black Vanilla' => '/images/black-vanilla.webp',
            'Liberty' => '/images/liberty.webp',
            'L’E Dole' => '/images/l-e-dole.webp',
            'Eclat' => '/images/eclat.webp',
            'Modern Princess' => '/images/modern-princess.webp',
            'Mar de Valaya' => '/images/mar-de-valaya.webp',
            'Bright Crystal' => '/images/bright-crystal.webp',
            'Purple' => '/images/purple.webp',
            'Joy Adore' => '/images/joy-adore.webp',
            'Miss Roses' => '/images/miss-roses.webp',
            'Lite Blue' => '/images/lite-blue.webp',
            'Spellbound' => '/images/spellbound.webp',
            'Peony Blush' => '/images/peony-blush.webp',
            'Crystalline' => '/images/crystalline.webp',
            'GG Girl' => '/images/gg-girl.webp',
            'Chance Gold' => '/images/chance-gold.webp',
            'Chance Pink' => '/images/chance-pink.webp',
            'Lady Damsel' => '/images/lady-damsel.webp',
            'Khloe' => '/images/khloe.webp',
            'Happy Women' => '/images/happy-women.webp',
            'Rosa Delina' => '/images/rosa-delina.webp',
            'Blooming Floral' => '/images/blooming-floral.webp',
            'Miss Ari' => '/images/miss-ari.webp',
            'Cloud' => '/images/cloud.webp',
            'Cloud Pink' => '/images/cloud-pink.webp',
            'Moonlight' => '/images/moonlight.webp',
            'Billieish' => '/images/billieish.webp',
            'Berry Goddess' => '/images/berry-goddess.webp',
            'Weekend' => '/images/weekend.webp',
            'Amethyst' => '/images/amethyst.webp',
            'Coral' => '/images/coral.webp',
            'Pistachio Gelato' => '/images/pistachio-gelato.webp',
            'Vanilla Powder' => '/images/vanilla-powder.webp',
            'Apogee' => '/images/apogee.webp',
            'Sable Rose' => '/images/sable-rose.webp',
            'Glossy You' => '/images/glossy-you.webp',
            'English Pear' => '/images/english-pear.webp',
            'Nectarine' => '/images/nectarine.webp',
            'Wild Bluebell' => '/images/wild-bluebell.webp',
            'Fluid Gold' => '/images/fluid-gold.webp',
            'Fluid Silver' => '/images/fluid-silver.webp',
            'C. One' => '/images/c-one.webp',
            'Matcha Meditation' => '/images/matcha-meditation.webp',
            'Lazy Sunday' => '/images/lazy-sunday.webp',
            'Baccarat' => '/images/baccarat.webp',
            'Blanch Clean' => '/images/blanch-clean.webp',
            'Mojave Ghost' => '/images/mojave-ghost.webp',
            'Sundazed' => '/images/sundazed.webp',
            'El Papier' => '/images/el-papier.webp',
            'Jardin Verde' => '/images/jardin-verde.webp',
            'Poppy & Barley' => '/images/poppy-and-barley.webp',
            'Woodsage' => '/images/woodsage.webp',
            'Another 13' => '/images/another-13.webp',
            'Santalwood' => '/images/santalwood.webp',
        ];
    }

    public static function perfumes(): array
    {
        $catalog = [
            'him' => [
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
                ['Royale', 'Creed Aventus', ['Fruity', 'Woody', 'Fresh']],
            ],
            'her' => [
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
                ['Coral', 'Bvlgari Omnia Coral', ['Fruity', 'Floral', 'Fresh']],
            ],
            'all' => [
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
                ['Santalwood', 'Le Labo Santal 33', ['Woody', 'Spicy', 'Sweet']],
            ],
        ];

        $images = self::images();
        $best = self::bestSellerNames();
        $new = self::newArrivalNames();

        $rows = [];
        foreach ($catalog as $gender => $entries) {
            foreach ($entries as [$name, $inspiredBy, $notes]) {
                $rows[] = [
                    'name' => $name,
                    'gender' => $gender,
                    'inspired_by' => $inspiredBy,
                    'scent_notes' => $notes,
                    'image_path' => $images[$name] ?? null,
                    'is_best_seller' => in_array($name, $best, true),
                    'is_new_arrival' => in_array($name, $new, true),
                ];
            }
        }

        return $rows;
    }
}
