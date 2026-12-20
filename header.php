<?php
$pageTitle = $pageTitle ?? 'GitaraoAsawa_ | Stock Gallery';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-zinc-100 min-h-screen flex flex-col antialiased relative">

    <!-- Background -->
    <div
        class="fixed inset-0 -z-10 pointer-events-none bg-cover bg-center bg-no-repeat"
        style="background-image: url('https://img.magnific.com/premium-photo/black-rich-abstract-velvet-polygon-field_1140986-32260.jpg?semt=ais_hybrid&w=740&q=80');"
        aria-hidden="true"
    >
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <!-- Navbar-->
    <header class="bg-[#323232] border-b border-[#404040] sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 h-14 flex items-center justify-between gap-4">
            <!-- Logo and links -->
            <div class="flex items-center gap-6">
                <a href="index.php" class="flex items-center gap-2.5 shrink-0">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwlBPMD63IoRM66bh-UPKhPA_43aCG2hI2Mb0LFUEYYQ&s=10"
                        class="w-9 h-9 rounded-full object-contain bg-white p-0.5 border border-zinc-400"
                    >
                    <span class="text-sm font-semibold text-zinc-100 tracking-wide">
                        Gitara O Asawa Music Shop
                    </span>
                </a>
            </div>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="px-4 py-2.5">
                        <p class="text-[11px] text-zinc-400">CATALOG MODELS</p>
                        <p class="text-lg font-bold text-zinc-100"><?= $totalModels ?></p>
                    </div>

                    <div class="px-4 py-2.5">
                        <p class="text-[11px] text-zinc-400">AVAILABLE STOCK</p>
                        <p class="text-lg font-bold text-zinc-100"><?= $totalAvailableUnits ?> units</p>
                    </div>

                    <div class="px-4 py-2.5">
                        <p class="text-[11px] text-zinc-400">OVERALL INVENTORY VALUE</p>
                        <p class="text-lg font-bold text-zinc-100"><?= formatPrice($totalInventoryValue) ?></p>
                    </div>
                </section>
        </div>
    </header>