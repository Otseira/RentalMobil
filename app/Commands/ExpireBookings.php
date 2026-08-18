<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\PemesananModel;

/**
 * Cron job untuk expire booking dan auto-cancel.
 * 
 * Jalankan via: php spark bookings:expire
 * 
 * Setup cron:
 * * * * * * cd /path/to/project && php spark bookings:expire >> /dev/null 2>&1
 */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'Rental';
    protected $name        = 'bookings:expire';
    protected $description = 'Expire unpaid bookings and auto-cancel no-departure bookings.';
    protected $usage       = 'bookings:expire';

    public function run(array $params)
    {
        $pemesananModel = new PemesananModel();

        CLI::write('Memproses expire booking...', 'yellow');

        // 1. Expire booking yang belum dibayar
        $expiredCount = $pemesananModel->expireUnpaidBookings();
        CLI::write("  ✓ {$expiredCount} booking di-expire (belum bayar).", 'green');

        // 2. Auto-cancel yang sudah bayar tapi tidak berangkat
        $cancelledCount = $pemesananModel->autoCancelNoDepart();
        CLI::write("  ✓ {$cancelledCount} booking di-cancel (tidak berangkat).", 'green');

        CLI::write('Selesai.', 'green');

        // Log
        log_message('info', "Cron ExpireBookings: {$expiredCount} expired, {$cancelledCount} cancelled.");
    }
}
