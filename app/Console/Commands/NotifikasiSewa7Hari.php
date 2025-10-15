<?php

namespace App\Console\Commands;

use App\Models\SewaModel;
use App\Models\User;
use App\Notifications\NotifikasiSewa;
use Illuminate\Console\Command;
use Jenssegers\Date\Date;

class NotifikasiSewa7Hari extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notifikasi-sewa7-hari';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $now = Date::now();
        $dueDate = Date::now()->addDays(7);

        $users = User::all();

        $sewa_notifikasi = SewaModel::where('status_transaksi', 1)
            ->whereBetween('tgl_selesai_sewa', [$now, $dueDate])
            ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->select('sewa.*', 'customer.nama_customer')
            ->get();

        foreach ($sewa_notifikasi as $sewa) {

            if ($sewa->status_pkp == 0)
            {
                $sewa->status_pkp = 'Toko';
            }
            else if ($sewa->status_pkp == 1)
            {
                $sewa->status_pkp = 'Perusahaan';
            }

            $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d F Y');

            foreach ($users as $user) {
                $user->notify(new NotifikasiSewa($sewa));
            }
        }

        $this->info('Notifikasi sewa 7 hari sebelum berakhir telah dikirim');
    }
}
