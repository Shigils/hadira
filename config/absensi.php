<?php

return [
    'jatah_cuti' => (int) env('ABSENSI_JATAH_CUTI', 12),
    'lokasi_kantor' => env('ABSENSI_LOKASI_KANTOR', 'Kantor Pusat · Jakarta'),
    'jam_kerja_default' => env('ABSENSI_JAM_KERJA', '07:30 – 15:30 WIB'),
];
