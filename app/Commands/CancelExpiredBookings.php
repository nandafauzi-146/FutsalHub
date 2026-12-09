<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use DateTimeImmutable;

class CancelExpiredBookings extends BaseCommand
{
    protected $group = 'Bookings';
    protected $name = 'booking:cancel-expired';
    protected $description = 'Batalkan booking pending yang melewati batas waktu.';
    protected $usage = 'booking:cancel-expired [--hours=24] [--dry-run]';
    protected $options = [
        '--hours' => 'Batas umur booking pending dalam jam (default: 24).',
        '--dry-run' => 'Hitung booking yang akan dibatalkan tanpa mengubah data.',
    ];

    public function run(array $params)
    {
        $hours = filter_var($this->hoursOption(), FILTER_VALIDATE_INT);
        if ($hours === false || $hours < 1) {
            CLI::error('Nilai --hours harus berupa bilangan bulat lebih besar dari 0.');

            return EXIT_ERROR;
        }

        $cutoff = (new DateTimeImmutable())->modify('-' . $hours . ' hours');

        $db = db_connect();
        $expiredBookings = $db->table('bookings')
            ->where('status', 'pending')
            ->where('created_at <', $cutoff->format('Y-m-d H:i:s'));

        if (CLI::getOption('dry-run')) {
            $count = $expiredBookings->countAllResults();
            CLI::write("Dry run: {$count} booking pending akan dibatalkan.", 'yellow');

            return EXIT_SUCCESS;
        }

        $expiredBookings->update(['status' => 'cancelled']);
        $count = $db->affectedRows();
        CLI::write("{$count} booking pending berhasil dibatalkan.", 'green');

        return EXIT_SUCCESS;
    }

    private function hoursOption(): mixed
    {
        $options = CLI::getOptions();
        if (array_key_exists('hours', $options)) {
            return $options['hours'];
        }

        foreach (array_keys($options) as $option) {
            if (str_starts_with($option, 'hours=')) {
                return substr($option, strlen('hours='));
            }
        }

        return 24;
    }
}