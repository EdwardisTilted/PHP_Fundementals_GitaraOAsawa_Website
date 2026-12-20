<?php
$pageTitle = 'Stock Gallery | GitaraoAsawa_';
$guitars = [
    [
        'name'        => "PRS Custom 24 Mango Top Ltd Ed Sprayer's Choice - Cobalt Smokeburst (1 of 1)",
        'category'    => 'Private Stock',
        'description' => 'PRS Private Stock #5719 Custom 24 Hollow Body',
        'price'       => 599000.00,
        'stock'       => 1,
        'image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDGA7DTO9pL0mjXyX-Iz5IjEpubEbhvcAaM8bwWGTKbg&s',
    ],
    [
        'name'        => "PRS Custom 24-08 Sprayer's Choice - Electric Lime Green - 1 of 1",
        'category'    => 'Private Stock',
        'description' => "PRS Custom 24-08 Sprayer's Choice",
        'price'       => 699000.00,
        'stock'       => 0,
        'image'       => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRU0Bcgp717wSlDaCEZAvnfl7H3UgMxfTNDcpoAzDiwUQ&s',
    ],
    [
        'name'        => 'PRS SE Silver Sky Defender Limited Edition - Carpathian Grey',
        'category'    => 'SE Series',
        'description' => 'PRS SE Silver Sky Defender Limited Edition',
        'price'       => 299999.00,
        'stock'       => 4,
        'image'       => 'https://thevibratobar.com/cdn/shop/files/1_0b18f1ac-bc07-42af-8d9e-1b6a3cb9af0d.jpg?v=1790085907&width=600',
    ],
    [
        'name'        => 'PRS SE NF 53 - White Pearl',
        'category'    => 'SE Series',
        'description' => 'PRS SE NF 53',
        'price'       => 50999.00,
        'stock'       => 10,
        'image'       => 'https://thevibratobar.com/cdn/shop/files/1_2daa8a55-d4d8-4f7b-9f2e-1f2ead183d69.jpg?v=1772023570&width=600',
    ],
    [
        'name'        => 'PRS SE Hollowbody II Piezo - Peacock Blue Burst',
        'category'    => 'Hollowbody',
        'description' => 'PRS SE Hollowbody II Piezo Electric',
        'price'       => 98000.00,
        'stock'       => 3,
        'image'       => 'https://thevibratobar.com/cdn/shop/files/1_62324435-fc88-4054-ba38-a647a6b5b891.jpg?v=1777409168&width=600',
    ],
    [
        'name'        => 'PRS SE DGT David Grissom - Goldtop',
        'category'    => 'SE Series',
        'description' => 'PRS SE DGT Signature Model',
        'price'       => 62500.00,
        'stock'       => 12,
        'image'       => 'https://thevibratobar.com/cdn/shop/files/1_9e079073-dc41-4606-ba42-594e4551c73a.jpg?v=1779631543&width=600',
    ],
    [
        'name'        => 'PRS Core Custom 24 - Charcoal Burst',
        'category'    => 'Core Series',
        'description' => 'PRS Core Custom 24 Carved Maple Top',
        'price'       => 289000.00,
        'stock'       => 0,
        'image'       => 'https://thevibratobar.com/cdn/shop/files/1_3ae8f36e-fdd0-4ad2-b292-2634fa7d996f.jpg?v=1772198538&width=600',
    ],
];
// Custom PHP Functions

function formatPrice(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function getTotalAvailableItems(array $items): int
{
    $totalUnits = 0;

    foreach ($items as $item) {
        $totalUnits += (int) $item['stock'];
    }

    return $totalUnits;
}

function getTotalInventoryValue(array $items): float
{
    $totalValue = 0.0;

    foreach ($items as $item) {
        $totalValue += (float) $item['price'] * (int) $item['stock'];
    }

    return $totalValue;
}

$totalModels         = count($guitars);
$totalAvailableUnits = getTotalAvailableItems($guitars);
$totalInventoryValue = getTotalInventoryValue($guitars);

require __DIR__ . '/header.php';
?>

<main class="max-w-7xl w-full mx-auto px-6 py-10">

    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
            <h1 class="text-3xl font-bold text-white">Stock Gallery</h1>
    </div>

    <!-- 4-Column Dynamic Guitar Card Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($guitars as $guitar): ?>
            <?php
            $stock = (int) $guitar['stock'];

            // Logic ng stock availability
            if ($stock === 0) {
                $badgeLabel   = 'Out of Stock';
                $badgeClasses = 'text-red-300 border-red-500';
                $stockNote    = '0 left';
            } elseif ($stock <= 5) {
                $badgeLabel   = 'Low Stock';
                $badgeClasses = 'text-orange-400 border-orange-500';
                $stockNote    = $stock . ' left';
            } else {
                $badgeLabel   = 'In Stock';
                $badgeClasses = 'text-green-500 border-green-500';
                $stockNote    = $stock . ' left';
            }
            ?>

            <article class="bg-[#242424] border border-[#363636] hover:border-[#4e4e4e] rounded-[4px] p-5 flex flex-col transition shadow-lg shadow-black/40">

               <!-- Product Images -->
               <div class="aspect-square w-full overflow-hidden rounded-[2px] bg-[#181818] mb-5">
                   <img
                       src="<?= htmlspecialchars($guitar['image'], ENT_QUOTES, 'UTF-8') ?>"
                       alt="<?= htmlspecialchars($guitar['name'], ENT_QUOTES, 'UTF-8') ?>"
                       class="w-full h-full object-cover"
                   >
               </div>

                <!-- Category -->
                <p class="text-[11px] uppercase tracking-wider text-zinc-500 mb-1.5">
                    <?= htmlspecialchars($guitar['category'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <!-- Guitar Name -->
                <h2 class="text-[15px] font-bold text-zinc-100 leading-snug mb-3">
                    <?= htmlspecialchars($guitar['name'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <!-- Subtitle / Description -->
                <p class="text-xs text-zinc-400 leading-relaxed mb-6">
                    <?= htmlspecialchars($guitar['description'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <!-- Footer Row: Price (Left) & Availability Badge (Right) -->
                <div class="mt-auto pt-3 border-t border-[#323232] flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-zinc-100 tracking-wide">
                        <?= formatPrice((float) $guitar['price']) ?>
                    </span>

                    <div class="flex flex-col items-end gap-0.5 shrink-0">
                        <span class="text-[10px] font-semibold uppercase tracking-wide px-2 py-0.5 rounded border <?= $badgeClasses ?>">
                            <?= $badgeLabel ?>
                        </span>
                        <span class="text-[10px] text-zinc-500"><?= $stockNote ?></span>
                    </div>
                </div>

            </article>
        <?php endforeach; ?>
    </section>

</main>

<?php
// Load shared footer partial
require __DIR__ . '/footer.php';
?>