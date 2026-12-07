<?php

use App\Http\Controllers\Admin\RefundPembelianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankSampahController;
use App\Http\Controllers\DataMasterController;
use App\Http\Controllers\DusunController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriSampahController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\MasyarakatSaldoController;
use App\Http\Controllers\Mitra\CheckoutController;
use App\Http\Controllers\Mitra\KeranjangController;
use App\Http\Controllers\Mitra\ProfilController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PelaporanController;
use App\Http\Controllers\Pengelola\PembelianController;
use App\Http\Controllers\Pengelola\PenarikanSaldoController;
use App\Http\Controllers\PengelolaController;
use App\Http\Controllers\PenjemputanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisPenerimaanController;
use App\Http\Controllers\TugasBerlangsungController;
use App\Http\Controllers\TugasPenjemputanController;
use App\Models\BankSampah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $bankSampah = BankSampah::query()
        ->with('pengelola')
        ->where('status', 'aktif')
        ->whereHas('desa', static function (Builder $query): void {
            $query->where('kecamatan', 'Karanganyar')
                ->where('kabupaten', 'Karanganyar')
                ->where('provinsi', 'Jawa Tengah');
        })
        ->orderBy('nama_bank')
        ->get();

    return view('index', compact('bankSampah'));
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login/post', [AuthController::class, 'login'])->name('post-login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

Route::post('/midtrans/webhook', [KatalogController::class, 'webhook'])->name('midtrans.webhook');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
    Route::patch('/admin/pengaduan/{nomor}/terima', [AdminPengaduanController::class, 'accept'])->name('admin.pengaduan.accept');
    Route::patch('/admin/pengaduan/{nomor}/klarifikasi', [AdminPengaduanController::class, 'requestClarification'])->name('admin.pengaduan.klarifikasi');
    Route::patch('/admin/pengaduan/{nomor}/proses', [AdminPengaduanController::class, 'process'])->name('admin.pengaduan.proses');
    Route::patch('/admin/pengaduan/{nomor}/putusan', [AdminPengaduanController::class, 'decide'])->name('admin.pengaduan.putusan');
    Route::get('/admin/pengaduan/{nomor}/bukti/{buktiId}', [AdminPengaduanController::class, 'downloadEvidence'])->name('admin.pengaduan.bukti');
    Route::get('/admin/pengaduan/{nomor}/bukti/{buktiId}/pratinjau', [AdminPengaduanController::class, 'previewEvidence'])->name('admin.pengaduan.bukti-pratinjau');
    Route::get('/admin/pengaduan/{nomor}', [AdminPengaduanController::class, 'show'])->name('admin.pengaduan.show');
    Route::get('/admin/pengguna', [DataMasterController::class, 'pengguna'])->name('admin.pengguna');
    Route::patch('/admin/pengguna/{id}/toggle-status', [DataMasterController::class, 'toggleStatus'])->name('admin.pengguna.toggle-status');
    // Tambahkan route ini di samping route toggle-status yang lama
    Route::patch('/admin/pengguna/{id}/verify', [DataMasterController::class, 'verify'])->name('admin.pengguna.verify');
    Route::get('/admin/manajemen/mitra', [DataMasterController::class, 'mitra'])->name('admin.manajemen.mitra');
    Route::patch('/admin/manajemen/mitra/{id}/toggle-status', [DataMasterController::class, 'toggleStatusMitra'])->name('admin.manajemen.mitra.toggle-status');

    Route::get('/admin/manajemen/bank-sampah', [BankSampahController::class, 'index'])->name('admin.manajemen.bank-sampah');
    Route::post('/admin/manajemen/bank-sampah', [BankSampahController::class, 'store'])->name('admin.manajemen.bank-sampah.store');
    Route::put('/admin/manajemen/bank-sampah/{bankSampah}', [BankSampahController::class, 'update'])->name('admin.manajemen.bank-sampah.update');
    Route::patch('/admin/manajemen/bank-sampah/{bankSampah}/toggle-status', [BankSampahController::class, 'toggleStatus'])->name('admin.manajemen.bank-sampah.toggle-status');
    Route::delete('/admin/manajemen/bank-sampah/{bankSampah}', [BankSampahController::class, 'destroy'])->name('admin.manajemen.bank-sampah.destroy');

    Route::get('/admin/dusun', [DusunController::class, 'index'])->name('admin.manajemen.dusun.index');
    Route::post('/admin/dusun', [DusunController::class, 'store'])->name('admin.manajemen.dusun.store');
    Route::put('/admin/dusun/{dusun}', [DusunController::class, 'update'])->name('admin.manajemen.dusun.update');
    Route::delete('/admin/dusun/{dusun}', [DusunController::class, 'destroy'])->name('admin.manajemen.dusun.destroy');

    Route::get('/admin/manajemen/petugas', [DataMasterController::class, 'petugas'])->name('admin.manajemen.petugas');
    Route::post('/admin/manajemen/petugas', [DataMasterController::class, 'store_petugas'])->name('admin.manajemen.petugas.store');
    Route::put('/admin/manajemen/petugas/{id}', [DataMasterController::class, 'updatePetugas'])->name('admin.manajemen.petugas.update');
    Route::patch('/admin/manajemen/petugas/{id}/toggle-status', [DataMasterController::class, 'toggleStatusPetugas'])->name('admin.manajemen.petugas.toggle-status');

    Route::get('/admin/kategori-sampah', [KategoriSampahController::class, 'index'])->name('admin.kategori-sampah.index');
    Route::post('/admin/kategori-sampah', [KategoriSampahController::class, 'store'])->name('admin.kategori-sampah.store');
    Route::put('/admin/kategori-sampah/{id}', [KategoriSampahController::class, 'update'])->name('admin.kategori-sampah.update');
    Route::patch('/admin/kategori-sampah/{id}/toggle-status', [KategoriSampahController::class, 'toggleStatus'])->name('admin.kategori-sampah.toggle-status');
    Route::delete('/admin/kategori-sampah/{id}', [KategoriSampahController::class, 'destroy'])->name('admin.kategori-sampah.destroy');

    Route::get('/admin/penjemputan', [PenjemputanController::class, 'penugasan'])->name('admin.penugasan.index');
    Route::get('/admin/penarikan', [AdminController::class, 'penarikan'])->name('admin.penarikan.index');
    Route::get('/admin/refund-pembelian', [RefundPembelianController::class, 'index'])->name('admin.refund.index');
    Route::get('/admin/refund-pembelian/{refund}', [RefundPembelianController::class, 'show'])->name('admin.refund.show');
    Route::post('/admin/refund-pembelian/{refund}/manual', [RefundPembelianController::class, 'processManual'])->name('admin.refund.manual');
    Route::get('/admin/stok', [AdminController::class, 'stok'])->name('admin.stok.index');
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan.index');
});

Route::middleware(['auth', 'role:pengelola'])->group(function () {

    Route::get('/pengelola', [PengelolaController::class, 'index'])
        ->name('pengelola.dashboard');

    Route::get('/pengelola/setoran', [PengelolaController::class, 'setoran'])
        ->name('pengelola.setoran');

    Route::post('/pengelola/setoran', [PengelolaController::class, 'store'])
        ->name('pengelola.setoran.store');

    Route::get('/pengelola/monitoring-stok', [PengelolaController::class, 'stok'])
        ->name('pengelola.stok');

    Route::get('/pengelola/kategori-sampah', [PengelolaController::class, 'kategori'])
        ->name('pengelola.kategori-sampah.index');

    Route::get('/pengelola/riwayat/penimbangan', [PengelolaController::class, 'riwayatpenimbangan'])
        ->name('pengelola.riwayat.penimbangan');

    Route::get('/pengelola/monitoring-penjemputan', [PenjemputanController::class, 'monitoringPengelola'])
        ->name('pengelola.monitoring.penjemputan');

    // Pembelian Mitra
    Route::get('/pengelola/pembelian', [PembelianController::class, 'index'])
        ->name('pengelola.pembelian.index');

    Route::get('/pengelola/pembelian/{id}/pengiriman', [PembelianController::class, 'editPengiriman'])
        ->name('pengelola.pembelian.pengiriman');

    Route::put('/pengelola/pembelian/{id}/pengiriman', [PembelianController::class, 'updatePengiriman'])
        ->name('pengelola.pembelian.pengiriman.update');

    Route::patch('/pengelola/pembelian/{pembelian}/tolak', [PembelianController::class, 'rejectPurchase'])
        ->name('pengelola.pembelian.tolak');

    Route::patch('/pengelola/pembelian/{pembelian}/refund/retry', [PembelianController::class, 'retryRefund'])
        ->name('pengelola.pembelian.refund.retry');

    Route::patch('/pengelola/pembelian/{pembelian}/pembayaran/setujui', [PembelianController::class, 'approveManualPayment'])
        ->name('pengelola.pembelian.pembayaran.setujui');

    Route::patch('/pengelola/pembelian/{pembelian}/pembayaran/tolak', [PembelianController::class, 'rejectManualPayment'])
        ->name('pengelola.pembelian.pembayaran.tolak');

    Route::get('/pengelola/penarikan', [PenarikanSaldoController::class, 'index'])
        ->name('pengelola.penarikan.index');
    Route::post('/pengelola/penarikan/{id}/setujui', [PenarikanSaldoController::class, 'setujui'])
        ->name('pengelola.penarikan.setujui');
    Route::post('/pengelola/penarikan/{id}/tolak', [PenarikanSaldoController::class, 'tolak'])
        ->name('pengelola.penarikan.tolak');
    Route::post('/pengelola/penarikan/{id}/selesaikan', [PenarikanSaldoController::class, 'selesaikan'])
        ->name('pengelola.penarikan.selesaikan');
    Route::get('/pengelola/penarikan/{id}/qris', [QrisPenerimaanController::class, 'showForPengelola'])
        ->name('pengelola.penarikan.qris');

    Route::get('/pengelola/pelaporan', [PelaporanController::class, 'index'])->name('pengelola.pelaporan.index');
    Route::get('/pengelola/pelaporan/buat', [PelaporanController::class, 'create'])->name('pengelola.pelaporan.create');
    Route::post('/pengelola/pelaporan', [PelaporanController::class, 'store'])->name('pengelola.pelaporan.store');
    Route::get('/pengelola/pelaporan/{nomor}/bukti/{buktiId}', [PelaporanController::class, 'downloadEvidence'])->name('pengelola.pelaporan.bukti');
    Route::get('/pengelola/pelaporan/{nomor}/bukti/{buktiId}/pratinjau', [PelaporanController::class, 'previewEvidence'])->name('pengelola.pelaporan.bukti-pratinjau');
    Route::get('/pengelola/pelaporan/{nomor}', [PelaporanController::class, 'show'])->name('pengelola.pelaporan.show');

});

Route::middleware(['auth', 'role:mitra'])->group(function () {
    Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.dashboard');
    Route::get('/mitra/katalog', [KatalogController::class, 'index'])->name('mitra.katalog.index');
    Route::get('/mitra/keranjang', [KeranjangController::class, 'index'])->name('mitra.cart.index')->block(30, 10);
    Route::post('/mitra/keranjang/items', [KeranjangController::class, 'store'])->name('mitra.cart.items.store')->block(30, 10);
    Route::patch('/mitra/keranjang/items/{stokSampah}', [KeranjangController::class, 'update'])->name('mitra.cart.items.update')->block(30, 10);
    Route::delete('/mitra/keranjang/items/{stokSampah}', [KeranjangController::class, 'destroy'])->name('mitra.cart.items.destroy')->block(30, 10);
    Route::get('/mitra/checkout', [CheckoutController::class, 'index'])->name('mitra.checkout.index')->block(30, 10);
    Route::post('/mitra/checkout', [CheckoutController::class, 'store'])->name('mitra.checkout.store')->block(30, 10);
    Route::get('/mitra/checkout/pembayaran', [CheckoutController::class, 'payment'])->name('mitra.checkout.payment')->block(30, 10);
    Route::post('/mitra/checkout/pembayaran', [CheckoutController::class, 'storePayment'])->name('mitra.checkout.payment.store')->block(30, 10);
    Route::get('/mitra/pembelian/create', [KatalogController::class, 'create'])->name('mitra.pembelian.create');
    Route::post('mitra/pembelian', [KatalogController::class, 'store'])->name('mitra.pembelian.store');
    Route::get('mitra/pembelian/{pembelian}/pay', [KatalogController::class, 'pay'])->name('mitra.pembelian.pay');
    Route::post('mitra/pembelian/{pembelian}/check-status', [KatalogController::class, 'checkStatus'])->name('mitra.pembelian.check-status');

    Route::post('mitra/pembelian/{pembelian}/upload-bukti', [KatalogController::class, 'uploadBukti'])
        ->name('mitra.pembelian.upload-bukti');

    Route::get('/mitra/cek-pengiriman', [MitraController::class, 'cekPengiriman'])
        ->name('mitra.pengiriman');

    Route::get('/mitra/cek-pengiriman/{id}', [MitraController::class, 'detailPengiriman'])
        ->name('mitra.pengiriman.detail');

    Route::post('/mitra/cek-pengiriman/{id}/konfirmasi', [MitraController::class, 'konfirmasiPengiriman'])
        ->name('mitra.pengiriman.konfirmasi');

    Route::get('/mitra/profil', [ProfilController::class, 'index'])
        ->name('mitra.profil');

    Route::put('/mitra/profil', [ProfilController::class, 'update'])
        ->name('mitra.profil.update');

    Route::get('/mitra/pelaporan', [PelaporanController::class, 'index'])->name('mitra.pelaporan.index');
    Route::get('/mitra/pelaporan/buat', [PelaporanController::class, 'create'])->name('mitra.pelaporan.create');
    Route::post('/mitra/pelaporan', [PelaporanController::class, 'store'])->name('mitra.pelaporan.store');
    Route::get('/mitra/pelaporan/{nomor}/bukti/{buktiId}', [PelaporanController::class, 'downloadEvidence'])->name('mitra.pelaporan.bukti');
    Route::get('/mitra/pelaporan/{nomor}/bukti/{buktiId}/pratinjau', [PelaporanController::class, 'previewEvidence'])->name('mitra.pelaporan.bukti-pratinjau');
    Route::get('/mitra/pelaporan/{nomor}', [PelaporanController::class, 'show'])->name('mitra.pelaporan.show');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.dashboard');
    Route::get('/petugas/daftar-tugas', [TugasPenjemputanController::class, 'index'])->name('petugas.daftar-tugas');
    Route::post('/petugas/daftar-tugas/{id}/ambil', [TugasPenjemputanController::class, 'take'])->name('petugas.daftar-tugas.ambil');
    Route::get('/petugas/lokasi-penjemputan', [TugasPenjemputanController::class, 'lokasipenjemputan'])->name('petugas.lokasi.index');

    Route::get('petugas/tugas-berlangsung/{id?}', [TugasBerlangsungController::class, 'index'])->name('petugas.berlangsung.index');
    Route::patch('petugas/tugas-berlangsung/{id}/status', [TugasBerlangsungController::class, 'updateStatus'])->name('petugas.berlangsung.update-status');
    Route::patch('petugas/tugas-berlangsung/{id}/ke-bank', [TugasBerlangsungController::class, 'continueToBank'])->name('petugas.berlangsung.ke-bank');
    Route::patch('petugas/tugas-berlangsung/{id}/gagal', [TugasBerlangsungController::class, 'markFailed'])->name('petugas.berlangsung.gagal');
    Route::get('petugas/riwayat-penjemputan', [TugasBerlangsungController::class, 'riwayatPenjemputan'])->name('petugas.riwayat.penjemputan');

    Route::get('/petugas/tugas-pengiriman', [PetugasController::class, 'pengiriman'])
        ->name('petugas.pengiriman');

    // Detail tugas pengiriman
    Route::get('/petugas/tugas-pengiriman/{id}', [PetugasController::class, 'detailPengiriman'])
        ->name('petugas.pengiriman.detail');

    // Update status pengiriman
    Route::put('/petugas/tugas-pengiriman/{id}', [PetugasController::class, 'updatePengiriman'])
        ->name('petugas.pengiriman.update');

    Route::get('/petugas/pelaporan', [PelaporanController::class, 'index'])->name('petugas.pelaporan.index');
    Route::get('/petugas/pelaporan/buat', [PelaporanController::class, 'create'])->name('petugas.pelaporan.create');
    Route::post('/petugas/pelaporan', [PelaporanController::class, 'store'])->name('petugas.pelaporan.store');
    Route::get('/petugas/pelaporan/{nomor}/bukti/{buktiId}', [PelaporanController::class, 'downloadEvidence'])->name('petugas.pelaporan.bukti');
    Route::get('/petugas/pelaporan/{nomor}/bukti/{buktiId}/pratinjau', [PelaporanController::class, 'previewEvidence'])->name('petugas.pelaporan.bukti-pratinjau');
    Route::get('/petugas/pelaporan/{nomor}', [PelaporanController::class, 'show'])->name('petugas.pelaporan.show');
});

Route::middleware(['auth', 'role:masyarakat'])->group(function () {
    Route::get('/masyarakat', [MasyarakatController::class, 'index'])->name('masyarakat.dashboard');
    Route::get('/masyarakat/saldo', [MasyarakatSaldoController::class, 'index'])->name('masyarakat.saldo.index');
    Route::post('/masyarakat/saldo/qris', [MasyarakatSaldoController::class, 'storeQris'])->name('masyarakat.saldo.qris.store');
    Route::get('/masyarakat/saldo/qris', [QrisPenerimaanController::class, 'showOwn'])->name('masyarakat.saldo.qris');
    Route::post('/masyarakat/saldo/penarikan', [MasyarakatSaldoController::class, 'storePenarikan'])->name('masyarakat.saldo.penarikan.store');
    Route::get('/masyarakat/kategori-sampah', [MasyarakatController::class, 'kategoriSampah'])->name('masyarakat.kategori-sampah');
    Route::get('/masyarakat/setoran', [MasyarakatController::class, 'setoran'])->name('masyarakat.setoran');
    Route::get('/masyarakat/penjemutan', [PenjemputanController::class, 'index'])->name('masyarakat.penjemputan.index');
    Route::patch('/masyarakat/penjemputan/{id}/batalkan', [PenjemputanController::class, 'cancel'])->name('masyarakat.penjemputan.cancel');
    Route::get('/masyarakat/penjemputan/create', [PenjemputanController::class, 'create'])->name('masyarakat.penjemputan.create');
    Route::post('/masyarakat/store/penjemputan', [PenjemputanController::class, 'store'])->name('masyarakat.penjemputan.store');

    Route::get('/masyarakat/riwayat-transaksi', [MasyarakatController::class, 'riwayatTransaksi'])
        ->name('masyarakat.riwayat-transaksi');
    Route::get('/masyarakat/status-pengajuan', [MasyarakatController::class, 'statusPengajuan'])
        ->name('masyarakat.status-pengajuan');
    Route::get('/masyarakat/pelaporan', [PelaporanController::class, 'index'])->name('masyarakat.pelaporan.index');
    Route::get('/masyarakat/pelaporan/buat', [PelaporanController::class, 'create'])->name('masyarakat.pelaporan.create');
    Route::post('/masyarakat/pelaporan', [PelaporanController::class, 'store'])->name('masyarakat.pelaporan.store');
    Route::get('/masyarakat/pelaporan/{nomor}/bukti/{buktiId}', [PelaporanController::class, 'downloadEvidence'])->name('masyarakat.pelaporan.bukti');
    Route::get('/masyarakat/pelaporan/{nomor}/bukti/{buktiId}/pratinjau', [PelaporanController::class, 'previewEvidence'])->name('masyarakat.pelaporan.bukti-pratinjau');
    Route::get('/masyarakat/pelaporan/{nomor}', [PelaporanController::class, 'show'])->name('masyarakat.pelaporan.show');
    Route::get('/masyrakat/lokasi-bank-sampah', [MasyarakatController::class, 'lokasiBankSampah'])->name('masyarakat.lokasi-bank');
});
