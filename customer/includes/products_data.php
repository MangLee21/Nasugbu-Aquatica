<?php
/**
 * Shared Products & Categories Data
 */

$categories = [
    ['name'=>'Fish',               'slug'=>'Fish',               'icon'=>'bi-water',               'emoji'=>'🐠','count'=>'4 products',
     'image'=>'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=900'],
    ['name'=>'Aquarium Plants',    'slug'=>'Aquarium Plants',    'icon'=>'bi-flower1',              'emoji'=>'🌿','count'=>'3 products',
     'image'=>'https://cdn.shopify.com/s/files/1/0311/3149/files/marimo_moss_balls.jpg?v=1603905184'],
    ['name'=>'Fish Food',          'slug'=>'Fish Food',          'icon'=>'bi-basket2',              'emoji'=>'🥣','count'=>'3 products',
     'image'=>'https://img.lazcdn.com/g/ff/kf/S73ea4c1f306b42b6985b40ef903931a4t.png_720x720q80.png'],
    ['name'=>'Aquarium Equipment', 'slug'=>'Aquarium Equipment', 'icon'=>'bi-gear-wide-connected',  'emoji'=>'🧰','count'=>'4 products',
     'image'=>'https://www.everything-ponds.com/media/catalog/product/cache/ae5ea043ae92b4ea892c648e164918ff/1/8/1800galpondkit__36688.jpg'],
    ['name'=>'Decorations',        'slug'=>'Decorations',        'icon'=>'bi-gem',                  'emoji'=>'🪸','count'=>'2 products',
     'image'=>'https://filebroker-cdn.lazada.com.ph/kf/S467085c2792a42b5af559783d0d688f7B.png'],
    ['name'=>'Water Care',         'slug'=>'Water Care',         'icon'=>'bi-droplet-half',         'emoji'=>'💧','count'=>'2 products',
     'image'=>'https://down-ph.img.susercontent.com/file/28c0ade644e9954ef4f1d5628037dce8'],
];

$allProducts = [
    ['id'=>'P001','name'=>'Halfmoon Betta – Blue',        'category'=>'Fish',               'price'=>180, 'stock'=>24,'fit'=>'cover',
     'image'=>'https://cdn.shopify.com/s/files/1/0667/6237/5466/files/image3_d3bc37f5-0fbb-49e1-bb5f-7d9c15cd0a9e_1024x1024.png?v=1776830458'],
    ['id'=>'P002','name'=>'Neon Tetra (Pack of 6)',        'category'=>'Fish',               'price'=>95,  'stock'=>60,'fit'=>'cover',
     'image'=>'https://petcorpbacolod.com/wp-content/uploads/2024/09/neon-tetra.png'],
    ['id'=>'P003','name'=>'Fancy Guppy Pair',       'category'=>'Fish',               'price'=>350, 'stock'=>10,'fit'=>'cover',
     'image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQo3i0PhwFTbEgR3nSFRtG7fYlCpjZt5o5DP3pDv332GlLQSgZSYcVDvuBu&s=10'],
    ['id'=>'P004','name'=>'Oranda Goldfish',                    'category'=>'Fish',               'price'=>420, 'stock'=>0, 'fit'=>'cover',
     'image'=>'https://www.tfhmagazine.com/-/media/Project/OneWeb/TFH/US/articles/402_top_of_the_food_chain_feeding_oscars.jpg'],
    ['id'=>'P005','name'=>'Java Fern',                     'category'=>'Aquarium Plants',    'price'=>85,  'stock'=>30,'fit'=>'cover',
     'image'=>'https://www.yourfishstuff.com/cdn/shop/products/java-fern8.jpg?v=1740093216'],
    ['id'=>'P006','name'=>'Amazon Sword',                  'category'=>'Aquarium Plants',    'price'=>120, 'stock'=>20,'fit'=>'cover',
     'image'=>'https://i.etsystatic.com/22016538/r/il/db87b0/2872847529/il_1080xN.2872847529_eg2h.jpg'],
    ['id'=>'P007','name'=>'Anubias Nana',              'category'=>'Aquarium Plants',    'price'=>75,  'stock'=>50,'fit'=>'cover',
     'image'=>'https://cdn.shopify.com/s/files/1/0311/3149/files/marimo_moss_balls.jpg?v=1603905184'],
    ['id'=>'P008','name'=>'Premium Fish Flakes 100g',       'category'=>'Fish Food',          'price'=>65,  'stock'=>100,'fit'=>'contain',
     'image'=>'https://www.thetechden.com.au/cdn/shop/files/Aqua_One_Premium_Goldfish_Flake_Food_50g_1024x1024.jpg?v=1777254961'],
    ['id'=>'P009','name'=>'Betta Pellets 50g','category'=>'Fish Food',        'price'=>290, 'stock'=>35,'fit'=>'contain',
     'image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0_1r4ZVbbbMdY5yLciDK3Nduvgw2MktUcgO2iXQadVA&s=10'],
    ['id'=>'P010','name'=>'Frozen Bloodworm Cubes',             'category'=>'Fish Food',          'price'=>55,  'stock'=>80,'fit'=>'contain',
     'image'=>'https://www.petbarn.com.au/media/catalog/product/1/1/11004_79181_1_s_aqua-one-betta-pellets-30g_1.jpg?optimize=medium&fit=bounds&height=&width='],
    ['id'=>'P011','name'=>'Sponge Filter Set',             'category'=>'Aquarium Equipment', 'price'=>320, 'stock'=>15,'fit'=>'contain',
     'image'=>'https://aqualabaquaria.com/cdn/shop/files/action-sponge-filters-mini-up-to-10-gallons-bacto-surge-biological-action-sponge-filters-kit-aquarium-solutions-hikari-7347698958441_600x.jpg?v=1728264640'],
    ['id'=>'P012','name'=>'LED Aquarium Light 60cm',       'category'=>'Aquarium Equipment', 'price'=>1250,'stock'=>9, 'fit'=>'contain',
     'image'=>'https://images.matjrah.online/1358/image/cache/catalog/1705027482-Alibaba101683601160606060606060606-1100x1100w.jpg'],
    ['id'=>'P013','name'=>'Submersible Heater 100W',    'category'=>'Aquarium Equipment', 'price'=>780, 'stock'=>12,'fit'=>'contain',
     'image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQ05d_2yEYVVk_tkb5Sf8cuSb1hyqzwFV239yIAChU0ffDOIxuPt6_OOZX&s=10'],
    ['id'=>'P014','name'=>'Dual Outlet Air Pump',          'category'=>'Aquarium Equipment', 'price'=>195, 'stock'=>25,'fit'=>'contain',
     'image'=>'https://down-ph.img.susercontent.com/file/sg-11134201-7rdwe-m069qcqlchwz10'],
    ['id'=>'P015','name'=>'Driftwood Centerpiece',         'category'=>'Decorations',        'price'=>450, 'stock'=>8, 'fit'=>'cover',
     'image'=>'https://aquadecorbackgrounds.com/cdn/shop/files/v1-tree-trunk-centerpiece-3.webp?v=1785312640&width=1920'],
    ['id'=>'P016','name'=>'Mini Castle Ornament',               'category'=>'Decorations',        'price'=>220, 'stock'=>14,'fit'=>'contain',
     'image'=>'https://down-ph.img.susercontent.com/file/9f93538678671846f9f8bbcdffc52d58'],
    ['id'=>'P017','name'=>'Water Conditioner 250ml',       'category'=>'Water Care',         'price'=>210, 'stock'=>45,'fit'=>'contain',
     'image'=>'https://petzone.com/media/catalog/product/cache/2d92da7ab601683e12f7f5d424912dc8/s/e/seachemprimewaterconditioner250ml-1_1.jpg'],
    ['id'=>'P018','name'=>'Freshwater pH Test Kit',        'category'=>'Water Care',         'price'=>360, 'stock'=>3, 'fit'=>'contain',
     'image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJqxHbosufh41V_YrebRuBLzKw2el-qtNmBnVGFXpsNSBbYOB_yELX5sQG&s=10'],
];

// Keep the original catalog available only as an image fallback for existing products.
$catalogFallbackProducts = $allProducts;

if (!function_exists('resolveProductImageUrl')) {
    /**
     * Resolves a product image to a working, browser-accessible URL.
     * Handles:
     *  - External URLs (http://, https://)
     *  - Local uploaded paths (assets/images/products/...)
     *  - Validates file existence on disk; falls back to $allProducts catalog default if missing
     *  - Store logo fallback as last resort
     */
    function resolveProductImageUrl(?string $image, string $productName = '', string|int $productId = ''): string {
        global $catalogFallbackProducts;

        $trimmed = trim((string)$image);

        // 1. External, protocol-relative, or data URI: return as is
        if ($trimmed !== '' && preg_match('/^(https?:\/\/|\/\/|data:)/i', $trimmed)) {
            return $trimmed;
        }

        // 2. Check if local file exists on disk
        if ($trimmed !== '') {
            $clean = preg_replace('/^(\.\.\/)+/', '', $trimmed);
            $clean = ltrim($clean, '/');

            // Check against project root
            $projectRoot = dirname(__DIR__, 2);
            $fullPath = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
            if (file_exists($fullPath) && !is_dir($fullPath)) {
                return $clean;
            }
        }

        // 3. Fallback to $allProducts catalog default if DB image is empty or missing from disk
        if (!empty($catalogFallbackProducts) && $productName !== '') {
            foreach ($catalogFallbackProducts as $ap) {
                // Match by name only so a new database product never inherits an
                // unrelated hardcoded image just because it has the same numeric ID.
                if (isset($ap['name']) && strcasecmp(trim($ap['name']), trim($productName)) === 0) {
                    if (!empty($ap['image'])) {
                        return $ap['image'];
                    }
                }
            }
        }

        // 4. If an image path string was supplied, return it normalized
        if ($trimmed !== '') {
            $clean = preg_replace('/^(\.\.\/)+/', '', $trimmed);
            return ltrim($clean, '/');
        }

        // 5. Ultimate fallback to store logo
        return 'assets/images/logo/logo.png';
    }
}

// Use active database products as the shop catalog so newly added products appear
// automatically in Shop, Categories, and product details.
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $dbProdRes = @$conn->query("
        SELECT p.id, p.name, p.price, p.stock, p.image, p.status, c.name AS cat_name 
        FROM products p 
        LEFT JOIN categories c ON c.id = p.category_id 
        WHERE p.status = 'Active' 
        ORDER BY p.created_at DESC, p.id DESC
    ");
    if ($dbProdRes) {
        $databaseProducts = [];
        while ($dRow = $dbProdRes->fetch_assoc()) {
            $databaseProducts[] = [
                'id'       => 'P' . str_pad((string)$dRow['id'], 3, '0', STR_PAD_LEFT),
                'name'     => $dRow['name'],
                'category' => $dRow['cat_name'] ?? 'General',
                'price'    => (float)$dRow['price'],
                'stock'    => (int)$dRow['stock'],
                'fit'      => 'cover',
                'image'    => $dRow['image'] ?? '',
            ];
        }
        $allProducts = $databaseProducts;
    }

    $dbCategoryRes = @$conn->query("
        SELECT c.name, c.icon, COUNT(p.id) AS product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id AND p.status = 'Active'
        GROUP BY c.id, c.name, c.icon
        ORDER BY c.id ASC
    ");
    if ($dbCategoryRes) {
        $categoryDefaultsByName = [];
        foreach ($categories as $defaultCategory) {
            $categoryDefaultsByName[strtolower($defaultCategory['name'])] = $defaultCategory;
        }

        $databaseCategories = [];
        while ($cRow = $dbCategoryRes->fetch_assoc()) {
            $default = $categoryDefaultsByName[strtolower($cRow['name'])] ?? [];
            $count = (int)$cRow['product_count'];
            $databaseCategories[] = [
                'name'  => $cRow['name'],
                'slug'  => $cRow['name'],
                'icon'  => $cRow['icon'] ?: ($default['icon'] ?? 'bi-tag'),
                'emoji' => $default['emoji'] ?? '🐠',
                'count' => $count . ' product' . ($count === 1 ? '' : 's'),
                'image' => $default['image'] ?? 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=900',
            ];
        }
        $categories = $databaseCategories;
    }
}

