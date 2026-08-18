<?php

if (!function_exists('tgl_indo')) {
    /**
     * Format tanggal Indonesia lengkap
     * Input: 2024-01-15 → Output: 15 Januari 2024
     */
    function tgl_indo(?string $tanggal): string
    {
        if (empty($tanggal)) return '-';

        $bulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $dt = new DateTime($tanggal);
        return $dt->format('d') . ' ' . $bulan[(int)$dt->format('n')] . ' ' . $dt->format('Y');
    }
}

if (!function_exists('tgl_indo_short')) {
    /**
     * Format tanggal Indonesia pendek
     * Input: 2024-01-15 → Output: 15 Jan 2024
     */
    function tgl_indo_short(?string $tanggal): string
    {
        if (empty($tanggal)) return '-';

        $bulan = [
            1 => 'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
            'Des'
        ];

        $dt = new DateTime($tanggal);
        return $dt->format('d') . ' ' . $bulan[(int)$dt->format('n')] . ' ' . $dt->format('Y');
    }
}

if (!function_exists('tgl_waktu_indo')) {
    /**
     * Format tanggal + waktu Indonesia
     * Input: 2024-01-15 14:30:00 → Output: 15 Januari 2024, 14:30
     */
    function tgl_waktu_indo(?string $datetime): string
    {
        if (empty($datetime)) return '-';

        $dt = new DateTime($datetime);
        return tgl_indo($datetime) . ', ' . $dt->format('H:i');
    }
}

if (!function_exists('rupiah')) {
    /**
     * Format angka ke Rupiah
     * Input: 500000 → Output: Rp 500.000
     */
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }
}

if (!function_exists('status_badge')) {
    /**
     * HTML badge untuk status pemesanan
     */
    function status_badge(string $status): string
    {
        $map = [
            'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'class' => 'warning'],
            'dibayar'             => ['label' => 'Dibayar', 'class' => 'info'],
            'berangkat'           => ['label' => 'Berangkat', 'class' => 'primary'],
            'berlangsung'         => ['label' => 'Berlangsung', 'class' => 'primary'],
            'selesai'             => ['label' => 'Selesai', 'class' => 'success'],
            'dibatalkan'          => ['label' => 'Dibatalkan', 'class' => 'danger'],
            'expired'             => ['label' => 'Expired', 'class' => 'secondary'],
        ];

        $info = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'secondary'];
        return '<span class="badge bg-' . $info['class'] . '">' . $info['label'] . '</span>';
    }
}
