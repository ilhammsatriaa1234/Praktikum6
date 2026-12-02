<?php
$judulHalaman = $judulHalaman ?? "Katalog";
$halamanAktif = $halamanAktif ?? "";
$sudahLogin = isset($_SESSION['pengguna']);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$kelasMenu = static function (string $file) use ($halamanAktif): string {
    return $file === $halamanAktif
        ? 'bg-blue-600 text-white'
        : 'text-slate-600 hover:bg-blue-50';
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> - <?= e($namaToko) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

<header class="bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
        <a href="index.php" class="text-xl font-bold text-blue-700">
            🛍️ <?= e($namaToko) ?>
        </a>

        <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold">
            <a href="index.php" class="px-3 py-2 rounded-lg <?= $kelasMenu('index.php') ?>">Katalog</a>

            <?php if ($sudahLogin): ?>
                <a href="keranjang.php" class="px-3 py-2 rounded-lg <?= $kelasMenu('keranjang.php') ?>">Keranjang</a>
                <span class="px-2 text-slate-500">Halo, <?= e($_SESSION['pengguna']['nama']) ?></span>
                <form action="logout.php" method="post" class="inline">
                    <button type="submit" class="px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="px-3 py-2 rounded-lg <?= $kelasMenu('login.php') ?>">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8 w-full flex-1">
    <?php if (is_array($flash) && isset($flash['pesan'])): ?>
        <?php $gagal = ($flash['jenis'] ?? '') === 'gagal'; ?>
        <div class="mb-6 rounded-lg p-3 <?= $gagal ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' ?>">
            <?= e((string) $flash['pesan']) ?>
        </div>
    <?php endif; ?>
