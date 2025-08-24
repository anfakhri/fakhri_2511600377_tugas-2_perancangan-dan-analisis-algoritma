<?php
// Waktu berangkat dan tiba
$start_time = strtotime("08:52:45");
$end_time   = strtotime("12:15:10");

// Hitung selisih detik
$duration = $end_time - $start_time;

// Konversi ke jam, menit, detik
$hours = floor($duration / 3600);
$minutes = floor(($duration % 3600) / 60);
$seconds = $duration % 60;

echo "Lama perjalanan: {$hours} jam {$minutes} menit {$seconds} detik";
