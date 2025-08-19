<?php

return [
    // Bobot total = 1.00
    'weights' => [
        'disiplin'    => 0.35,
        'sikap'       => 0.35,
        'nilai_rapor' => 0.30,
    ],
    // Semua kriteria bersifat benefit (semakin besar semakin baik)
    'benefit' => [
        'disiplin'    => true,
        'sikap'       => true,
        'nilai_rapor' => true,
    ],
    // Banyak bar yang ditampilkan di chart
    'chart_limit' => 7,
];
