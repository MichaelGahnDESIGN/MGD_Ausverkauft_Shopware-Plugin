<?php

declare(strict_types=1);

// Farbregel: nur Schwarz, Weiss, Rot - kein Streifen links, Grenze nie negativ
$root = dirname(__DIR__);
$fail = 0;
$check = static function (bool $ok, string $name) use (&$fail): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $name . "\n";
    $fail += $ok ? 0 : 1;
};
$read = static fn (string $f): string => (string) file_get_contents($root . '/' . $f);

// Grautoene oder Rot (Rot-Kanal vorne, Gruen und Blau nah beieinander)
$erlaubt = static function (string $hex): bool {
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    [$r, $g, $b] = array_map('hexdec', str_split(substr($hex, 0, 6), 2));
    if (max($r, $g, $b) - min($r, $g, $b) <= 12) {
        return true;
    }
    return $r > $g && $r > $b && abs($g - $b) <= 16;
};

$files = ['src/Resources/app/storefront/src/scss/base.scss', 'src/Resources/public/storefront/plugin.css', 'src/Resources/config/plugin.svg', 'assets/banner.svg'];
foreach ($files as $file) {
    preg_match_all('~#(?:[0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b~', $read($file), $m);
    $bad = array_values(array_unique(array_filter($m[0], static fn (string $c): bool => !$erlaubt($c))));
    $check($bad === [], 'Farben ok: ' . $file . ($bad === [] ? '' : ' (' . implode(', ', $bad) . ')'));
}

$scss = $read('src/Resources/app/storefront/src/scss/base.scss');
$css = $read('src/Resources/public/storefront/plugin.css');
$check(!str_contains($scss, 'border-left') && !str_contains($css, 'border-left'), 'kein farbiger Streifen links');
$check(!str_contains($scss, 'uppercase') && !str_contains($css, 'uppercase'), 'keine GROSS gesperrte Beschriftung');

foreach (['component/product/card/box-standard', 'component/buy-widget/buy-widget'] as $view) {
    $check(str_contains($read('src/Resources/views/storefront/' . $view . '.html.twig'), "max(0, config('MgdSoldOut.config.stockThreshold')|default(0))"), 'Bestandsgrenze nie negativ: ' . $view);
}

exit($fail === 0 ? 0 : 1);
