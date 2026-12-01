<?php

// Konfigurasi direktori tulis sementara (/tmp) khusus lingkungan Serverless Vercel
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $tmpStorage = '/tmp/storage';
    $dirs = [
        $tmpStorage . '/app/public',
        $tmpStorage . '/app/private/berkas/ktp',
        $tmpStorage . '/app/private/berkas/kk',
        $tmpStorage . '/app/private/bukti_surat',
        $tmpStorage . '/app/private/surat_keluar',
        $tmpStorage . '/framework/cache/data',
        $tmpStorage . '/framework/sessions',
        $tmpStorage . '/framework/views',
        $tmpStorage . '/logs',
    ];

    foreach ($dirs as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    foreach (['packages.php', 'services.php'] as $cacheFile) {
        $src = __DIR__ . '/../bootstrap/cache/' . $cacheFile;
        $dst = '/tmp/' . $cacheFile;
        if (is_file($src) && ! is_file($dst)) {
            @copy($src, $dst);
        }
    }

    // Otomatis deteksi domain HTTPS Vercel jika APP_URL belum disetel manual
    $vercelHost = $_ENV['VERCEL_PROJECT_PRODUCTION_URL'] ?? $_SERVER['VERCEL_PROJECT_PRODUCTION_URL']
        ?? $_ENV['VERCEL_URL'] ?? $_SERVER['VERCEL_URL'] ?? null;

    if ($vercelHost && empty($_ENV['APP_URL']) && empty($_SERVER['APP_URL'])) {
        $autoUrl = 'https://' . ltrim($vercelHost, 'https://');
        putenv("APP_URL={$autoUrl}");
        $_ENV['APP_URL'] = $autoUrl;
        $_SERVER['APP_URL'] = $autoUrl;
    }
}

require __DIR__ . '/../public/index.php';
