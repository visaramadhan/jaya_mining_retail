<?php

use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\AlatProdukController;
use App\Http\Controllers\Admin\BrandProdukController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DaftarReimburseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DetailProdukController;
use App\Http\Controllers\Admin\DivisiController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\GroupBarangKalibrasiController;
use App\Http\Controllers\Admin\GroupBarangServiceController;
use App\Http\Controllers\Admin\GroupFotoJualController;
use App\Http\Controllers\Admin\GroupFotoSewaController;
use App\Http\Controllers\Admin\GroupPembelianAksesorisController;
use App\Http\Controllers\Admin\InvoicesController;
use App\Http\Controllers\Admin\JasaController;
use App\Http\Controllers\Admin\JualController;
use App\Http\Controllers\Admin\KategoriDescJasaController;
use App\Http\Controllers\Admin\KategoriDokumenController;
use App\Http\Controllers\Admin\KwitansiController;
use App\Http\Controllers\Admin\LogAsetController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PenawaranController;
use App\Http\Controllers\Admin\PengembalianSewaController;
use App\Http\Controllers\Admin\PengirimanJasaController;
use App\Http\Controllers\Admin\PengirimanJualController;
use App\Http\Controllers\Admin\PengirimanSewaController;
use App\Http\Controllers\Admin\PengirimanSKController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PurchasingOrderController;
use App\Http\Controllers\Admin\RequestReimburseController;
use App\Http\Controllers\Admin\ReminderPengembalianSewaController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\Select2Controller;
use App\Http\Controllers\Admin\ServiceKalibrasiController;
use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\SKUAksesorisController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Admin\StokAksesorisController;
use App\Http\Controllers\Admin\SuratPerjanjianSewaController;
use App\Http\Controllers\Admin\SuratTugasJasaController;
use App\Http\Controllers\Admin\TipeProdukController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FixDBController;
use App\Models\GroupFotoServiceModel;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login.view');
});

// Buat Fix DB
Route::get('/fix-db-urutan-sewa', [FixDBController::class, 'add_urutan_to_group_item_sewa_table'])->name('fix-db-urutan-sewa');

Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login.view');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::group(['middleware' => ['auth']], function () {
    // Dashboard
    Route::name('dashboard.')->group(function () {
        Route::prefix('dashboard')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('index');
            // Route::get('/data-invoices', [DashboardController::class, 'data_invoices'])->name('data_invoices');
            Route::get('/data-produk-sewa', [DashboardController::class, 'data_produk_sewa'])->name('data_produk_sewa');
            Route::get('/data-produk-jual', [DashboardController::class, 'data_produk_jual'])->name('data_produk_jual');
            // Route::get('/data-aksesoris-sewa', [DashboardController::class, 'data_aksesoris_sewa'])->name('data_aksesoris_sewa');
            Route::get('/detail-stok-produk-sewa', [DashboardController::class, 'detail_stok_produk_sewa'])->name('detail_stok_produk_sewa');
            Route::get('/detail-stok-produk-jual', [DashboardController::class, 'detail_stok_produk_jual'])->name('detail_stok_produk_jual');
            // Route::get('/detail-stok-aksesoris-sewa', [DashboardController::class, 'detail_stok_aksesoris_sewa'])->name('detail_stok_aksesoris_sewa');
            Route::get('/create-produk', [DashboardController::class, 'create_produk'])->name('create_produk');

            Route::name('statistik.')->group(function () {
                Route::prefix('statistik')->group(function () {
                    Route::get('/', [StatistikController::class, 'index'])->name('index');
                    Route::get('/get-data-grafik/{label}', [StatistikController::class, 'get_data_grafik'])->name('get_data_grafik');
                    Route::get('/get-data-alat/{bulan}', [StatistikController::class, 'get_data_alat'])->name('get_data_alat');
                    Route::get('/get-data-customer/{bulan}', [StatistikController::class, 'get_data_customer'])->name('get_data_customer');
                    Route::get('/get-data-pembayaran/{bulan}', [StatistikController::class, 'get_data_pembayaran'])->name('get_data_pembayaran');
                    Route::get('/get-data-transaksi/{bulan}', [StatistikController::class, 'get_data_transaksi'])->name('get_data_transaksi');
                });
            });
        });
    });

// Route::group(['middleware' => ['check.route.permission']], function () {
    Route::group(['middleware' => ['auth']], function () {
        // Pembelian Aset
        Route::prefix('pembelian-aset')->group(function () {
            // Route Alat
            Route::prefix('alat-produk')->group(function () {
                Route::name('alat-produk.')->group(function () {
                    Route::get('/data', [AlatProdukController::class, 'data'])->name('data');
                });
            });
            Route::resource('alat-produk', AlatProdukController::class);

            // Route Brand
            Route::prefix('brand-produk')->group(function () {
                Route::name('brand-produk.')->group(function () {
                    Route::get('/data', [BrandProdukController::class, 'data'])->name('data');
                });
            });
            Route::resource('brand-produk', BrandProdukController::class);

            // Route Tipe
            Route::prefix('tipe-produk')->group(function () {
                Route::name('tipe-produk.')->group(function () {
                    Route::get('/data', [TipeProdukController::class, 'data'])->name('data');
                });
            });
            Route::resource('tipe-produk', TipeProdukController::class);

            // Route Produk
            Route::prefix('produk')->group(function () {
                Route::name('produk.')->group(function () {
                    Route::get('/data-sewa', [ProdukController::class, 'data_sewa'])->name('data_sewa');
                    Route::get('/data-jual', [ProdukController::class, 'data_jual'])->name('data_jual');
                    Route::post('destroy-bulk', [ProdukController::class, 'destroy_bulk'])->name('destroy_bulk');
                    Route::delete('{id}/destroy-foto/', [ProdukController::class, 'destroy_foto'])->name('destroy_foto');

                    Route::prefix('detail-produk')->group(function () {
                        Route::name('detail-produk.')->group(function () {
                            Route::get('/{id}', [DetailProdukController::class, 'index'])->name('index');
                            // Get Data
                            Route::get('data-riwayat-sewa/{id}', [DetailProdukController::class, 'data_riwayat_sewa'])->name('data_riwayat_sewa');
                            Route::get('data-riwayat-jual/{id}', [DetailProdukController::class, 'data_riwayat_jual'])->name('data_riwayat_jual');
                            Route::get('data-kalibrasi/{id}', [DetailProdukController::class, 'data_kalibrasi'])->name('data_kalibrasi');
                            Route::get('data-kelengkapan/{id}', [DetailProdukController::class, 'data_kelengkapan'])->name('data_kelengkapan');
                            Route::get('data-pengeluaran/{id}', [DetailProdukController::class, 'data_pengeluaran'])->name('data_pengeluaran');
                            // Store Data
                            Route::post('store-kalibrasi/{id}', [DetailProdukController::class, 'store_kalibrasi'])->name('store_kalibrasi');
                            Route::post('store-pengeluaran/{id}', [DetailProdukController::class, 'store_pengeluaran'])->name('store_pengeluaran');
                            Route::post('store-kelengkapan/{id}', [DetailProdukController::class, 'store_kelengkapan'])->name('store_kelengkapan');
                            // Edit Data
                            Route::get('edit-kalibrasi/{id}', [DetailProdukController::class, 'edit_kalibrasi'])->name('edit_kalibrasi');
                            Route::get('edit-pengeluaran/{id}', [DetailProdukController::class, 'edit_pengeluaran'])->name('edit_pengeluaran');
                            Route::get('edit-kelengkapan/{id}', [DetailProdukController::class, 'edit_kelengkapan'])->name('edit_kelengkapan');
                            // Update Data
                            Route::put('update-kalibrasi/{id}', [DetailProdukController::class, 'update_kalibrasi'])->name('update_kalibrasi');
                            Route::put('update-pengeluaran/{id}', [DetailProdukController::class, 'update_pengeluaran'])->name('update_pengeluaran');
                            Route::put('update-kelengkapan/{id}', [DetailProdukController::class, 'update_kelengkapan'])->name('update_kelengkapan');
                            // Delete Data
                            Route::delete('destroy-kelengkapan/{id}', [DetailProdukController::class, 'destroy_kelengkapan'])->name('destroy_kelengkapan');
                            // Cetak Sertifikat Kalibrasi
                            Route::get('cetak-sertifikat-total-station/{id}', [DetailProdukController::class, 'cetak_sertifikat_total_station'])->name('cetak_sertifikat_total_station');
                            Route::get('cetak-sertifikat-theodolite/{id}', [DetailProdukController::class, 'cetak_sertifikat_theodolite'])->name('cetak_sertifikat_theodolite');
                            Route::get('cetak-sertifikat-autolevel/{id}', [DetailProdukController::class, 'cetak_sertifikat_autolevel'])->name('cetak_sertifikat_autolevel');
                        });
                    });
                });
            });
            Route::resource('produk', ProdukController::class);

            // SKU Aksesoris
            Route::prefix('sku-aksesoris')->group(function () {
                Route::name('sku-aksesoris.')->group(function () {
                    Route::get('/data', [SKUAksesorisController::class, 'data'])->name('data');
                    Route::delete('{id}/destroy-foto/', [SKUAksesorisController::class, 'destroy_foto'])->name('destroy_foto');
                });

                Route::prefix('pembelian-aksesoris')->group(function () {
                    Route::name('pembelian-aksesoris.')->group(function () {
                        Route::get('/data/{id}', [GroupPembelianAksesorisController::class, 'data'])->name('data');
                    });
                });
                Route::resource('pembelian-aksesoris', GroupPembelianAksesorisController::class);
            });
            Route::resource('sku-aksesoris', SKUAksesorisController::class);

            // Stok Aksesoris
            Route::prefix('stok-aksesoris')->group(function () {
                Route::name('stok-aksesoris.')->group(function () {
                    Route::get('/data-sewa', [StokAksesorisController::class, 'data_sewa'])->name('data_sewa');
                    Route::get('/data-jual', [StokAksesorisController::class, 'data_jual'])->name('data_jual');
                });
            });
            Route::resource('stok-aksesoris', StokAksesorisController::class);

            Route::prefix('log-aset')->group(function () {
                Route::name('log-aset.')->group(function () {
                    Route::get('/', [LogAsetController::class, 'index'])->name('index');
                    Route::get('/data', [LogAsetController::class, 'data'])->name('data');
                    Route::put('/{id}', [LogAsetController::class, 'update'])->name('update');
                });
            });
        });

        // Customer
        Route::prefix('customer')->group(function () {
            Route::name('customer.')->group(function () {
                Route::get('/data', [CustomerController::class, 'data'])->name('data');
                Route::get('/export', [CustomerController::class, 'export'])->name('export');
            });
        });
        Route::resource('customer', CustomerController::class);

        Route::prefix('purchasing-order')->group(function () {
            Route::name('purchasing-order.')->group(function () {
                Route::get('/data', [PurchasingOrderController::class, 'data'])->name('data');
                Route::get('/export', [PurchasingOrderController::class, 'export'])->name('export');
            });
            Route::resource('vendor', VendorController::class);
        });

        Route::resource('purchasing-order', PurchasingOrderController::class);

        // Dokumen
        Route::prefix('dokumen')->group(function () {
            // Kategori Dokumen
            Route::prefix('kategori-dokumen')->group(function () {
                Route::name('kategori-dokumen.')->group(function () {
                    Route::get('/data', [KategoriDokumenController::class, 'data'])->name('data');
                });
            });
            Route::resource('kategori-dokumen', KategoriDokumenController::class);

            // Upload Dokumen
            Route::prefix('upload-dokumen')->group(function () {
                Route::name('upload-dokumen.')->group(function () {
                    Route::get('/data', [DokumenController::class, 'data'])->name('data');
                });
            });
            Route::resource('upload-dokumen', DokumenController::class);
        });

        // Penawaran
        Route::prefix('penawaran')->group(function () {
            Route::name('penawaran.')->group(function () {
                Route::get('/data', [PenawaranController::class, 'data'])->name('data');
                Route::get('/{status_pkp}', [PenawaranController::class, 'index'])->name('index');
                Route::get('/{status_pkp}/create', [PenawaranController::class, 'create'])->name('create');
                Route::get('/{status_pkp}/{id}/edit', [PenawaranController::class, 'edit'])->name('edit');
                Route::get('/{id}/cetak-penawaran', [PenawaranController::class, 'cetak_penawaran'])->name('cetak_penawaran');
                Route::get('/{id}/preview-proposal', [PenawaranController::class, 'preview_proposal'])->name('preview_proposal');
                Route::put('/{id}/update-status', [PenawaranController::class, 'update_status'])->name('update_status');
                Route::delete('/{id}/destroy-item', [PenawaranController::class, 'destroy_item'])->name('penawaran.destroy_item');
                Route::delete('/{id}/destroy-desc', [PenawaranController::class, 'destroy_desc'])->name('penawaran.destroy_desc');
                Route::delete('/{id}/destroy-item-service-kalibrasi', [PenawaranController::class, 'destroy_item_service_kalibrasi'])->name('penawaran.destroy_item_service_kalibrasi');
                Route::delete('/{id}/destroy-catatan', [PenawaranController::class, 'destroy_catatan'])->name('penawaran.destroy_catatan');
            });
        });
        Route::resource('penawaran', PenawaranController::class)->except(['index', 'create', 'edit']);

        // Layanan
        Route::prefix('layanan')->group(function () {
            // Sewa
            Route::prefix('sewa')->group(function () {
                Route::name('sewa.')->group(function () { //Route name 'sewa.' akan di tambahkan di setiap route yang ada di dalam group ini

                    // Menu Pengembalian Sewa
                    Route::get('/{status_pkp}/pengembalian', [PengembalianSewaController::class, 'index'])->name('pengembalian.index');
                    Route::get('/pengembalian/data-pengembalian', [PengembalianSewaController::class, 'data_pengembalian'])->name('pengembalian.data_pengembalian');
                    Route::get('/pengembalian/data-riwayat', [PengembalianSewaController::class, 'data_riwayat'])->name('pengembalian.data_riwayat');
                    Route::post('/pengembalian/update-status', [PengembalianSewaController::class, 'update_status'])->name('pengembalian.update_status');
                    Route::get('/{status_pkp}/pengembalian/{id}/edit', [PengembalianSewaController::class, 'edit'])->name('pengembalian.edit');
                    Route::resource('pengembalian', PengembalianSewaController::class)->except(['index', 'create', 'edit']);

                    // Menu Reminder Pengembalian Sewa
                    Route::get('/{status_pkp}/reminder-pengembalian', [ReminderPengembalianSewaController::class, 'index'])->name('reminder-pengembalian.index');
                    Route::get('/reminder-pengembalian/data', [ReminderPengembalianSewaController::class, 'data'])->name('reminder-pengembalian.data');

                    Route::get('data', [SewaController::class, 'data'])->name('data'); //Bakal Menghasilkan URL 'sewa/data' , dengan nama 'sewa.data'
                    Route::get('{id}/detail-item', [SewaController::class, 'detail_item'])->name('detail_item');
                    Route::get('{id}/cetak-delivery-note', [SewaController::class, 'cetak_delivery_note'])->name('cetak_delivery_note');
                    Route::get('{id}/cetak-penarikan-unit', [SewaController::class, 'cetak_penarikan_unit'])->name('cetak_penarikan_unit');
                    Route::get('{id}/cetak-perjanjian', [SewaController::class, 'cetak_perjanjian'])->name('cetak_perjanjian');
                    Route::get('{id}/cetak-proforma/{tipe_proforma}', [SewaController::class, 'cetak_proforma'])->name('cetak_proforma');
                    Route::get('{id}/cetak-invoice/{tipe_invoice}', [SewaController::class, 'cetak_invoice'])->name('cetak_invoice');
                    Route::get('{id}/cetak-kwitansi/{tipe_kwitansi}', [SewaController::class, 'cetak_kwitansi'])->name('cetak_kwitansi');
                    Route::get('{id}/cetak-proforma-termin/{tipe_proforma}', [SewaController::class, 'cetak_proforma_termin'])->name('cetak_proforma_termin');
                    Route::get('{id}/cetak-invoice-termin/{tipe_invoice}', [SewaController::class, 'cetak_invoice_termin'])->name('cetak_invoice_termin');
                    Route::get('{id}/cetak-kwitansi-termin/{tipe_kwitansi}', [SewaController::class, 'cetak_kwitansi_termin'])->name('cetak_kwitansi_termin');
                    // Route::post('{id}/report-sewa', [SewaController::class, 'report_sewa'])->name('report_sewa');
                    Route::delete('{id}/destroy-item', [SewaController::class, 'destroy_item'])->name('destroy_item');
                    Route::delete('{id}/destroy-termin', [SewaController::class, 'destroy_termin'])->name('destroy_termin');
                    Route::delete('{id}/destroy-catatan', [SewaController::class, 'destroy_catatan'])->name('destroy_catatan');
                    Route::put('{id}/update-status', [SewaController::class, 'update_status'])->name('update_status');
                    // Upload Foto Sewa
                    Route::prefix('upload-foto')->group(function () {
                        Route::name('upload-foto.')->group(function () { //Route name 'upload-foto.' akan di tambahkan di setiap route yang ada di dalam group ini
                            Route::get('{id}/data', [GroupFotoSewaController::class, 'data'])->name('data'); //Bakal Menghasilkan URL 'sewa/upload-foto/data/{id}' , dengan nama 'sewa.upload-foto.data'
                        });
                    });
                    Route::resource('upload-foto', GroupFotoSewaController::class);
                    // Route Sewa berdasarkan status PKP
                    Route::get('/{status_pkp}', [SewaController::class, 'index'])->name('index');
                    Route::get('/{status_pkp}/create', [SewaController::class, 'create'])->name('create');
                    Route::get('/{status_pkp}/{id}/edit', [SewaController::class, 'edit'])->name('edit');
                    Route::post('/{status_pkp}/{id}/report-sewa', [SewaController::class, 'report_sewa'])->name('report_sewa');
                });
            });
            // Jual
            Route::prefix('jual')->group(function () {
                Route::name('jual.')->group(function () {
                    Route::get('data', [JualController::class, 'data'])->name('data');
                    Route::get('{id}/detail-item', [JualController::class, 'detail_item'])->name('detail_item');
                    Route::get('{id}/cetak-delivery-note', [JualController::class, 'cetak_delivery_note'])->name('cetak_delivery_note');
                    Route::get('{id}/cetak-garansi', [JualController::class, 'cetak_garansi'])->name('cetak_garansi');
                    Route::get('{id}/cetak-penarikan-unit', [JualController::class, 'cetak_penarikan_unit'])->name('cetak_penarikan_unit');
                    Route::get('{id}/cetak-proforma/{tipe_proforma}', [JualController::class, 'cetak_proforma'])->name('cetak_proforma');
                    Route::get('{id}/cetak-invoice/{tipe_invoice}', [JualController::class, 'cetak_invoice'])->name('cetak_invoice');
                    Route::get('{id}/cetak-kwitansi/{tipe_kwitansi}', [JualController::class, 'cetak_kwitansi'])->name('cetak_kwitansi');
                    Route::get('{id}/cetak-proforma-termin/{tipe_proforma}', [JualController::class, 'cetak_proforma_termin'])->name('cetak_proforma_termin');
                    Route::get('{id}/cetak-invoice-termin/{tipe_invoice}', [JualController::class, 'cetak_invoice_termin'])->name('cetak_invoice_termin');
                    Route::get('{id}/cetak-kwitansi-termin/{tipe_kwitansi}', [JualController::class, 'cetak_kwitansi_termin'])->name('cetak_kwitansi_termin');
                    Route::delete('{id}/destroy-item', [JualController::class, 'destroy_item'])->name('destroy_item');
                    Route::delete('{id}/destroy-termin', [JualController::class, 'destroy_termin'])->name('destroy_termin');
                    Route::delete('{id}/destroy-catatan', [JualController::class, 'destroy_catatan'])->name('destroy_catatan');
                    Route::put('{id}/update-status', [JualController::class, 'update_status'])->name('update_status');
                    // Upload Foto Jual
                    Route::prefix('upload-foto')->group(function () {
                        Route::name('upload-foto.')->group(function () {
                            Route::get('{id}/data', [GroupFotoJualController::class, 'data'])->name('data');
                        });
                    });
                    Route::resource('upload-foto', GroupFotoJualController::class);
                    // Route Jual berdasarkan status PKP
                    Route::get('/{status_pkp}', [JualController::class, 'index'])->name('index');
                    Route::get('/{status_pkp}/create', [JualController::class, 'create'])->name('create');
                    Route::get('/{status_pkp}/{id}/edit', [JualController::class, 'edit'])->name('edit');
                    Route::post('/{status_pkp}/{id}/report-jual', [JualController::class, 'report_jual'])->name('report_jual');
                });
            });
            // Jasa
            Route::prefix('jasa')->group(function () {
                Route::name('jasa.')->group(function () {

                    Route::name('kategori-jasa.')->group(function () {
                        Route::get('data', [KategoriDescJasaController::class, 'data'])->name('data');
                    });
                    Route::resource('kategori-jasa', KategoriDescJasaController::class);

                    Route::prefix('surat-tugas')->group(function () {
                        Route::name('surat-tugas.')->group(function () {
                            Route::get('data', [SuratTugasJasaController::class, 'data'])->name('data');
                        });
                    });
                    Route::resource('surat-tugas', SuratTugasJasaController::class);

                    Route::get('data', [JasaController::class, 'data'])->name('data');
                    Route::get('{id}/cetak-proforma/{tipe_proforma}', [JasaController::class, 'cetak_proforma'])->name('cetak_proforma');
                    Route::get('{id}/cetak-invoice/{tipe_invoice}', [JasaController::class, 'cetak_invoice'])->name('cetak_invoice');
                    Route::get('{id}/cetak-kwitansi/{tipe_kwitansi}', [JasaController::class, 'cetak_kwitansi'])->name('cetak_kwitansi');
                    Route::get('{id}/cetak-proforma-termin/{tipe_proforma}', [JasaController::class, 'cetak_proforma_termin'])->name('cetak_proforma_termin');
                    Route::get('{id}/cetak-invoice-termin/{tipe_invoice}', [JasaController::class, 'cetak_invoice_termin'])->name('cetak_invoice_termin');
                    Route::get('{id}/cetak-kwitansi-termin/{tipe_kwitansi}', [JasaController::class, 'cetak_kwitansi_termin'])->name('cetak_kwitansi_termin');
                    Route::put('{id}/update-status', [JasaController::class, 'update_status'])->name('update_status');
                    Route::delete('{id}/destroy-desc', [JasaController::class, 'destroy_desc'])->name('destroy_desc');
                    Route::delete('{id}/destroy-termin', [JasaController::class, 'destroy_termin'])->name('destroy_termin');
                    Route::delete('{id}/destroy-catatan', [JasaController::class, 'destroy_catatan'])->name('destroy_catatan');
                    Route::put('{id}/update-status', [JasaController::class, 'update_status'])->name('update_status');
                    // Route Jasa berdasarkan status PKP
                    Route::get('/{status_pkp}', [JasaController::class, 'index'])->name('index');
                    Route::get('/{status_pkp}/create', [JasaController::class, 'create'])->name('create');
                    Route::get('/{status_pkp}/{id}/edit', [JasaController::class, 'edit'])->name('edit');
                });
            });

            // Service Kalibrasi
            Route::prefix('service-kalibrasi')->group(function () {
                Route::name('service-kalibrasi.')->group(function () {
                    Route::get('data', [ServiceKalibrasiController::class, 'data'])->name('data');
                    Route::get('{id}/cetak-delivery-note', [ServiceKalibrasiController::class, 'cetak_delivery_note'])->name('cetak_delivery_note');
                    Route::get('{id}/cetak-proforma/{tipe_proforma}', [ServiceKalibrasiController::class, 'cetak_proforma'])->name('cetak_proforma');
                    Route::get('{id}/cetak-invoice/{tipe_invoice}', [ServiceKalibrasiController::class, 'cetak_invoice'])->name('cetak_invoice');
                    Route::get('{id}/cetak-kwitansi/{tipe_kwitansi}', [ServiceKalibrasiController::class, 'cetak_kwitansi'])->name('cetak_kwitansi');
                    Route::put('{id}/update-status', [ServiceKalibrasiController::class, 'update_status'])->name('update_status');
                    Route::delete('{id}/destroy-item-service', [ServiceKalibrasiController::class, 'destroy_item_service'])->name('destroy_item_service');
                    Route::delete('{id}/destroy-item-kalibrasi', [ServiceKalibrasiController::class, 'destroy_item_kalibrasi'])->name('destroy_item_kalibrasi');
                    Route::delete('{id}/destroy-catatan', [ServiceKalibrasiController::class, 'destroy_catatan'])->name('destroy_catatan');
                    // Barang Service
                    Route::prefix('barang-service')->group(function () {
                        Route::name('barang-service.')->group(function () {
                            Route::get('data', [GroupBarangServiceController::class, 'data'])->name('data');
                            Route::get('/{status_pkp}', [GroupBarangServiceController::class, 'index'])->name('index');
                            Route::get('/{status_pkp}/{id}/edit', [GroupBarangServiceController::class, 'edit'])->name('edit');
                        });
                    });
                    Route::resource('barang-service', GroupBarangServiceController::class)->except(['index', 'create', 'edit']);

                    // Barang Kalibrasi
                    Route::prefix('barang-kalibrasi')->group(function () {
                        Route::name('barang-kalibrasi.')->group(function () {
                            Route::get('data', [GroupBarangKalibrasiController::class, 'data'])->name('data');
                            Route::get('/{status_pkp}/{id}/cetak-sertifikat', [GroupBarangKalibrasiController::class, 'cetak_sertifikat'])->name('cetak_sertifikat');
                            Route::get('/{status_pkp}', [GroupBarangKalibrasiController::class, 'index'])->name('index');
                            Route::get('/{status_pkp}/{id}/edit', [GroupBarangKalibrasiController::class, 'edit'])->name('edit');
                        });
                    });
                    Route::resource('barang-kalibrasi', GroupBarangKalibrasiController::class)->except(['index', 'create', 'edit']);

                    // Upload Foto Service Kalibrasi
                    Route::prefix('upload-foto')->group(function () {
                        Route::name('upload-foto.')->group(function () {
                            Route::get('{id}/data', [GroupFotoServiceModel::class, 'data'])->name('data');
                        });
                    });
                    Route::resource('upload-foto', GroupFotoServiceModel::class);
                    // Route Service Kalibrasi berdasarkan status PKP
                    Route::get('/{status_pkp}', [ServiceKalibrasiController::class, 'index'])->name('index');
                    Route::get('/{status_pkp}/create', [ServiceKalibrasiController::class, 'create'])->name('create');
                    Route::get('/{status_pkp}/{id}/edit', [ServiceKalibrasiController::class, 'edit'])->name('edit');
                    Route::post('/{status_pkp}/{id}/report-service-kalibrasi', [ServiceKalibrasiController::class, 'report_service_kalibrasi'])->name('report_service_kalibrasi');
                });
            });
            // Route Resource Sewa (Except index, create, edit karena butuh parameter)
            Route::resource('sewa', SewaController::class)->except(['index', 'create', 'edit']);
            Route::resource('jual', JualController::class)->except(['index', 'create', 'edit']);
            Route::resource('jasa', JasaController::class)->except(['index', 'create', 'edit']);
            Route::resource('service-kalibrasi', ServiceKalibrasiController::class)->except(['index', 'create', 'edit']);
        });

        Route::prefix('pengiriman')->group(function () {
            Route::resource('sewa', PengirimanSewaController::class)
                ->except(['create', 'store'])
                ->names('pengiriman.sewa');
            // Route::get('sewa/create', [PengirimanSewaController::class])->name('pengiriman.sewa.create');
            Route::get('sewa-export', [PengirimanSewaController::class, 'export'])->name('pengiriman.sewa.export');


            Route::resource('jual', PengirimanJualController::class)
                ->except(['create', 'store'])
                ->names('pengiriman.jual');

            Route::get('jual-export', [PengirimanJualController::class, 'export'])->name('pengiriman.jual.export');

            Route::resource('jasa', PengirimanJasaController::class)
                ->except(['create', 'store'])
                ->names('pengiriman.jasa');

            Route::get('jasa-export', [PengirimanJasaController::class, 'export'])->name('pengiriman.jasa.export');

            Route::resource('service-kalibrasi', PengirimanSKController::class)
                ->except(['create', 'store'])
                ->names('pengiriman.service-kalibrasi');

            Route::get('service-kalibrasi-export', [PengirimanSKController::class, 'export'])->name('pengiriman.service-kalibrasi.export');
        });

        Route::prefix('pembayaran')->group(function () {
            Route::name('pembayaran.')->group(function () {
                Route::get('/data', [PembayaranController::class, 'data'])->name('data');
                Route::get('/{status_pkp}', [PembayaranController::class, 'index'])->name('index');
                Route::post('/{status_pkp}/report-pembayaran', [PembayaranController::class, 'report_pembayaran'])->name('report_pembayaran');
                Route::get('/{status_pkp}/{id}/edit/{status}', [PembayaranController::class, 'edit'])->name('edit');
                Route::put('/{id}/update', [PembayaranController::class, 'update'])->name('update');
            });
        });

        Route::prefix('surat-perjanjian')->group(function () {
            Route::name('surat-perjanjian.')->group(function () {
                Route::get('/data', [SuratPerjanjianSewaController::class, 'data'])->name('data');
                Route::delete('{id}/destroy-item', [SuratPerjanjianSewaController::class, 'destroy_item'])->name('destroy_item');
            });
        });
        Route::resource('surat-perjanjian', SuratPerjanjianSewaController::class);

        // Reimburse
        Route::prefix('reimburse')->group(function () {
            // Request Reimburse
            Route::prefix('request-reimburse')->group(function () {
                Route::name('request-reimburse.')->group(function () {
                    Route::get('/data', [RequestReimburseController::class, 'data'])->name('data');
                });
            });
            Route::resource('request-reimburse', RequestReimburseController::class);

            // Daftar Reimburse
            Route::prefix('daftar-reimburse')->group(function () {
                Route::name('daftar-reimburse.')->group(function () {
                    Route::get('/data', [DaftarReimburseController::class, 'data'])->name('data');
                    Route::get('/export', [DaftarReimburseController::class, 'export'])->name('export');
                });
            });
            Route::resource('daftar-reimburse', DaftarReimburseController::class);
        });

        // Kelola User
        Route::prefix('kelola-user')->group(function () {
            Route::name('kelola-user.')->group(function () {
                Route::get('/data', [UsersController::class, 'data'])->name('data');
            });
        });
        Route::resource('kelola-user', UsersController::class);

        Route::resource('kelola-divisi', DivisiController::class);

        Route::resource('kelola-role', RoleController::class);
    });

    // Profile
    Route::prefix('profile')->group(function () {
        Route::name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'index'])->name('index');
            Route::put('/{id}/update', [ProfileController::class, 'update'])->name('update');
            Route::put('/{id}/update-password', [ProfileController::class, 'update_password'])->name('update-password');
        });
    });

    // Select2
    Route::name('select2.')->group(function () {
        Route::prefix('select2')->group(function () {
            Route::get('produk-penawaran/', [Select2Controller::class, 'data_produk_penawaran'])->name('data_produk_penawaran');
            Route::get('produk-sewa/', [Select2Controller::class, 'data_produk_sewa'])->name('data_produk_sewa');
            Route::get('produk-jual/', [Select2Controller::class, 'data_produk_jual'])->name('data_produk_jual');
            Route::get('customer/', [Select2Controller::class, 'data_customer'])->name('data_customer');
            Route::get('perusahaan/', [Select2Controller::class, 'data_perusahaan'])->name('data_perusahaan');
            Route::get('aksesoris/', [Select2Controller::class, 'data_aksesoris'])->name('data_aksesoris');
            Route::get('kategori-desc-jasa/', [Select2Controller::class, 'data_kategori_desc_jasa'])->name('data_kategori_desc_jasa');
            Route::get('alat-produk/', [Select2Controller::class, 'data_alat_produk'])->name('data_alat_produk');
            Route::get('brand-produk/', [Select2Controller::class, 'data_brand_produk'])->name('data_brand_produk');
            Route::get('tipe-produk/', [Select2Controller::class, 'data_tipe_produk'])->name('data_tipe_produk');
            Route::get('kategori-dokumen/', [Select2Controller::class, 'data_kategori_dokumen'])->name('data_kategori_dokumen');
            Route::get('user/', [Select2Controller::class, 'data_user'])->name('data_user');
        });
    });

    // Notifikasi
    Route::post('/notifikasi/{id}/mark-as-read', [NotifikasiController::class, 'mark_as_read'])->name('notifikasi.mark_as_read');
    Route::post('/notifikasi/mark-all-as-read', [NotifikasiController::class, 'mark_all_as_read'])->name('notifikasi.mark_all_as_read');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/fix-status-termin', [FixDBController::class, 'fix_status_termin'])->name('fix-status-termin');
Route::get('/add-diskon-to-item-sewa', [FixDBController::class, 'add_diskon_to_group_item_sewa_table'])->name('add-diskon-to-item-sewa');
Route::get('/add-diskon-to-item-jual', [FixDBController::class, 'add_diskon_to_group_item_jual_table'])->name('add-diskon-to-item-jual');
