<?php
// One-off helper to rewind the resync watermark by N days, for testing.
$p = __DIR__ . '/data/last_sync.json';
$days = (int) ($argv[1] ?? 7);
$s = json_decode(file_get_contents($p), true);
$s['last_resync'] = gmdate('c', strtotime("-$days days"));
file_put_contents($p, json_encode($s, JSON_PRETTY_PRINT));
echo "Rewound watermark to: " . $s['last_resync'] . "\n";
