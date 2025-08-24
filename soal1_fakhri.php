<?php
// Waktu berangkat
$start_time = strtotime("08:52:45");

// Lama perjalanan
$duration = 5000;

// Hitung waktu tiba
$arrival_time = $start_time + $duration;

// Lama perjalanan dalam hitungan jam:menit:detik
$hours   = floor($duration / 3600);
$minutes = floor(($duration % 3600) / 60);
$seconds = $duration % 60;

// Cetak hasil
echo "Waktu berangkat pukul : " . date("H:i:s", $start_time) . "<br>";
echo "Lama perjalanan       : {$hours} jam {$minutes} menit {$seconds} detik<br>";
echo "Tiba pada pukul       : " . date("H:i:s", $arrival_time);
