<?php

namespace App\Http\Controllers;

use App\Models\GroupBarangKalibrasiModel;
use App\Models\GroupBarangServiceModel;
use App\Models\GroupItemJualModel;
use App\Models\GroupItemSewaModel;
use App\Models\GroupTerminJasaModel;
use App\Models\GroupTerminJualModel;
use App\Models\GroupTerminSewaModel;
use App\Models\JasaModel;
use App\Models\JualModel;
use App\Models\SewaModel;
use Illuminate\Http\Request;

class FixDBController extends Controller
{
    //
    public function add_urutan_to_group_item_sewa_table()
    {
        $sewa_id = null;
        $urutan = null;
        $group_item_sewa = GroupItemSewaModel::orderBy('sewa_id', 'asc')
            ->get();
        foreach ($group_item_sewa as $item)
        {
            if ($sewa_id != $item->sewa_id)
            {
                $sewa_id = $item->sewa_id;
                $urutan = 1;
                $item->urutan = $urutan;
                $item->save();
            }
            else if ($sewa_id == $item->sewa_id)
            {
                $item->urutan = $urutan + 1;
                $urutan = $urutan + 1;
                $item->save();
            }
        }
    }

    public function add_urutan_to_group_item_jual_table()
    {
        $jual_id = null;
        $urutan = null;
        $group_item_jual = GroupItemJualModel::orderBy('jual_id', 'asc')
            ->get();
        foreach ($group_item_jual as $item)
        {
            if ($jual_id != $item->jual_id)
            {
                $jual_id = $item->jual_id;
                $urutan = 1;
                $item->urutan = $urutan;
                $item->save();
            }
            else if ($jual_id == $item->jual_id)
            {
                $item->urutan = $urutan + 1;
                $urutan = $urutan + 1;
                $item->save();
            }
        }
    }

    public function add_urutan_to_group_barang_service_table()
    {
        $service_kalibrasi_id = null;
        $urutan = null;
        $group_barang_service = GroupBarangServiceModel::orderBy('service_kalibrasi_id', 'asc')->get();

        foreach ($group_barang_service as $item)
        {
            if ($service_kalibrasi_id != $item->service_kalibrasi_id)
            {
                $service_kalibrasi_id = $item->service_kalibrasi_id;
                $urutan = 1;
                $item->urutan = $urutan;
                $item->save();
            }
            else if ($service_kalibrasi_id == $item->service_kalibrasi_id)
            {
                $item->urutan = $urutan + 1;
                $urutan = $urutan + 1;
                $item->save();
            }
        }
    }

    public function add_urutan_to_group_barang_kalibrasi_table()
    {
        $service_kalibrasi_id = null;
        $urutan = null;
        $group_barang_kalibrasi = GroupBarangKalibrasiModel::orderBy('service_kalibrasi_id', 'asc')->get();

        foreach ($group_barang_kalibrasi as $item)
        {
            if ($service_kalibrasi_id != $item->service_kalibrasi_id)
            {
                $service_kalibrasi_id = $item->service_kalibrasi_id;
                $urutan = 1;
                $item->urutan = $urutan;
                $item->save();
            }
            else if ($service_kalibrasi_id == $item->service_kalibrasi_id)
            {
                $item->urutan = $urutan + 1;
                $urutan = $urutan + 1;
                $item->save();
            }
        }
    }

    public function fix_status_termin()
    {
        // $sewa = SewaModel::where('status_termin', 2)
        //     ->get();

        // foreach ($sewa as $item)
        // {
        //     $item->status_termin = 0;
        //     $item->save();
        // }

        // $jual = JualModel::where('status_termin', 2)
        //     ->get();

        // foreach ($jual as $item)
        // {
        //     $item->status_termin = 0;
        //     $item->save();
        // }

        // $jasa = JasaModel::where('status_termin', 2)
        //     ->get();

        // foreach ($jasa as $item)
        // {
        //     $item->status_termin = 0;
        //     $item->save();
        // }

        $group_termin_sewa = GroupTerminSewaModel::where('status_aktif', 1)
            ->get();

        foreach ($group_termin_sewa as $item)
        {
            $item->status_aktif = 2;
            $item->save();
        }

        $group_termin_jual = GroupTerminJualModel::where('status_aktif', 1)
            ->get();

        foreach ($group_termin_jual as $item)
        {
            $item->status_aktif = 2;
            $item->save();
        }

        $group_termin_jasa = GroupTerminJasaModel::where('status_aktif', 1)
            ->get();

        foreach ($group_termin_jasa as $item)
        {
            $item->status_aktif = 2;
            $item->save();
        }
    }

    public function add_diskon_to_group_item_sewa_table()
    {
        $sewa = SewaModel::get();

        foreach ($sewa as $item)
        {
            $group_item_sewa = GroupItemSewaModel::where('harga', '!=', 0)
                ->where('harga', '!=', null)
                ->where('sewa_id', $item->id)
                ->get();
            //

            if (count($group_item_sewa) > 0)
            {
                $diskon = $item->diskon / count($group_item_sewa);
                $biaya_pengiriman = $item->biaya_pengiriman / count($group_item_sewa);

                foreach ($group_item_sewa as $item)
                {
                    $item->diskon = $diskon;
                    $item->biaya_pengiriman = $biaya_pengiriman;
                    $item->save();
                }
            }

        }
    }

    public function add_diskon_to_group_item_jual_table()
    {
        $jual = JualModel::get();

        foreach ($jual as $item)
        {
            $group_item_jual = GroupItemJualModel::where('harga', '!=', 0)
                ->where('harga', '!=', null)
                ->where('jual_id', $item->id)
                ->get();

            //
            if (count($group_item_jual) > 0)
            {
                $diskon = $item->diskon / count($group_item_jual);
                $biaya_pengiriman = $item->biaya_pengiriman / count($group_item_jual);

                foreach ($group_item_jual as $item)
                {
                    $item->diskon = $diskon;
                    $item->biaya_pengiriman = $biaya_pengiriman;
                    $item->save();
                }
            }
        }
    }
}
