<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\DetailPembelian;
use App\Models\GatewayWebhook;
use App\Models\KategoriSampah;
use App\Models\MutasiStok;
use App\Models\PembayaranPembelian;
use App\Models\Pembelian;
use App\Models\StokSampah;
use App\Services\PembelianStokService;
use App\Services\PendingPurchaseAvailability;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KatalogController extends Controller
{
    public function index(PendingPurchaseAvailability $pendingPurchaseAvailability)
    {
        // Ambil semua stok tersedia (> 0) dari kategori aktif
        $stocks = StokSampah::with([
            'kategoriSampah.hargaSampah',
            'bankSampah',
        ])
            ->where('jumlah_tersedia', '>', 0)
            ->whereHas('kategoriSampah', fn ($q) => $q->where('status', 'aktif'))
            ->orderByDesc('jumlah_tersedia')
            ->get();
        $reservedQuantities = $pendingPurchaseAvailability->reservedQuantities($stocks);
        $stokList = $stocks
            ->map(function (StokSampah $stok) use ($pendingPurchaseAvailability, $reservedQuantities) {
                $kat = $stok->kategoriSampah;
                $jumlahTersedia = $pendingPurchaseAvailability->availableQuantity(
                    (int) $stok->bank_sampah_id,
                    (int) $stok->kategori_sampah_id,
                    (float) $stok->jumlah_tersedia,
                    $reservedQuantities,
                );

                if ($jumlahTersedia <= 0) {
                    return null;
                }

                // Aman untuk relasi hasOne maupun hasMany
                $hargaModel = $kat->hargaSampah instanceof Collection
                    ? $kat->hargaSampah->sortByDesc('id')->first()
                    : $kat->hargaSampah;

                $harga = $hargaModel->harga_per_kg
                    ?? $hargaModel->harga
                    ?? $kat->harga_per_kg
                    ?? 0;

                return (object) [
                    'stok_id' => $stok->id,
                    'bank_sampah_id' => $stok->bank_sampah_id,
                    'nama_bank' => $stok->bankSampah->nama_bank ?? 'Bank Sampah Desa',
                    'alamat_bank' => $stok->bankSampah->alamat ?? '-',
                    'kategori_id' => $kat->id,
                    'kode_kategori' => $kat->kode_kategori ?? '',
                    'nama_kategori' => $kat->nama_kategori,
                    'gambar_url' => $kat->gambar_url,
                    'deskripsi' => $kat->deskripsi,
                    'satuan' => $kat->satuan ?? 'kg',
                    'harga_per_kg' => (float) $harga,
                    'jumlah_tersedia' => $jumlahTersedia,
                ];
            })
            ->filter()
            ->values();

        // Data filter dropdown
        $bankSampahs = BankSampah::orderBy('nama_bank')->get();
        $kategoris = KategoriSampah::where('status', 'aktif')->orderBy('nama_kategori')->get();

        // Ringkasan KPI Katalog
        $totalUnitBank = $stokList->pluck('bank_sampah_id')->unique()->count();
        $totalJenisTersedia = $stokList->count();
        $totalBeratSiapBeli = $stokList->sum('jumlah_tersedia');
        $lokasiLengkap = Auth::user()->Mitra?->hasCoordinates() ?? false;

        return view('mitra.katalog', compact(
            'stokList',
            'bankSampahs',
            'kategoris',
            'totalUnitBank',
            'totalJenisTersedia',
            'totalBeratSiapBeli',
            'lokasiLengkap'
        ));
    }

    public function create(Request $request, PendingPurchaseAvailability $pendingPurchaseAvailability)
    {
        if ($redirect = $this->redirectIfMitraHasNoLocation()) {
            return $redirect;
        }

        $bankSampahs = BankSampah::all();
        $selectedBankId = $request->query('bank_sampah_id');
        $selectedKategoriId = $request->query('kategori_sampah_id');

        $stocks = StokSampah::with(['kategoriSampah.hargaSampah'])->get();
        $reservedQuantities = $pendingPurchaseAvailability->reservedQuantities($stocks);
        $stokTersedia = $stocks
            ->map(function (StokSampah $stok) use ($pendingPurchaseAvailability, $reservedQuantities) {
                $kategori = $stok->kategoriSampah;
                $harga = $kategori?->hargaSampah;

                $jumlahTersedia = $pendingPurchaseAvailability->availableQuantity(
                    (int) $stok->bank_sampah_id,
                    (int) $stok->kategori_sampah_id,
                    (float) ($stok->jumlah_tersedia ?? $stok->berat_kg ?? $stok->jumlah_stok ?? $stok->stok ?? 0),
                    $reservedQuantities,
                );
                $hargaPerKg = (float) ($harga->harga_jual ?? $harga->harga_mitra ?? $harga->harga_per_kg ?? $harga->harga ?? $harga->harga_beli ?? 0);

                return [
                    'bank_sampah_id' => $stok->bank_sampah_id,
                    'kategori_sampah_id' => $stok->kategori_sampah_id,
                    'nama_kategori' => $kategori->nama_kategori ?? '-',
                    'satuan' => $kategori->satuan ?? 'kg',
                    'jumlah_tersedia' => $jumlahTersedia,
                    'harga_per_kg' => $hargaPerKg,
                ];
            })
            ->filter(fn ($item) => $item['jumlah_tersedia'] > 0)
            ->values();

        return view('mitra.pembelian.create', compact(
            'bankSampahs',
            'selectedBankId',
            'selectedKategoriId',
            'stokTersedia'
        ));
    }

    public function store(
        Request $request,
        PembelianStokService $stokService,
        PendingPurchaseAvailability $pendingPurchaseAvailability,
    ) {
        if ($redirect = $this->redirectIfMitraHasNoLocation()) {
            return $redirect;
        }

        $request->validate([
            'bank_sampah_id' => ['required', Rule::exists(BankSampah::class, 'id')],
            'metode_pembayaran' => ['required', Rule::in(['qris', 'tunai'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kategori_sampah_id' => ['required', Rule::exists(KategoriSampah::class, 'id')],
            'items.*.jumlah_kg' => ['required', 'numeric', 'min:0.1'],
        ]);

        $mitra = Auth::user();
        $metode = $request->metode_pembayaran;

        if ($metode === 'qris' && empty(config('midtrans.server_key'))) {
            return back()->withInput()->withErrors([
                'midtrans' => 'Server Key Midtrans belum dikonfigurasi di .env',
            ]);
        }

        $items = collect($request->items);
        $jumlahPerKategori = $items
            ->groupBy('kategori_sampah_id')
            ->map(fn ($kategoriItems) => $kategoriItems->sum('jumlah_kg'));

        $kodePembelian = 'PB-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
        $gatewayOrderId = $kodePembelian.'-'.time();

        $hasilPembuatan = DB::transaction(function () use (
            $request,
            $mitra,
            $metode,
            $items,
            $jumlahPerKategori,
            $kodePembelian,
            $gatewayOrderId,
            $pendingPurchaseAvailability,
        ) {
            $kategoriById = KategoriSampah::with('hargaSampah')
                ->whereIn('id', $jumlahPerKategori->keys())
                ->get()
                ->keyBy('id');

            $stokByKategori = StokSampah::where('bank_sampah_id', $request->bank_sampah_id)
                ->whereIn('kategori_sampah_id', $jumlahPerKategori->keys())
                ->orderBy('kategori_sampah_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('kategori_sampah_id');
            $reservedQuantities = $pendingPurchaseAvailability->reservedQuantities($stokByKategori);

            foreach ($jumlahPerKategori as $kategoriId => $jumlah) {
                $stok = $stokByKategori->get($kategoriId);
                $jumlahDapatDiajukan = $stok
                    ? $pendingPurchaseAvailability->availableQuantity(
                        (int) $stok->bank_sampah_id,
                        (int) $kategoriId,
                        (float) $stok->jumlah_tersedia,
                        $reservedQuantities,
                    )
                    : 0;

                if (! $stok || (float) $jumlah > $jumlahDapatDiajukan) {
                    $namaKategori = $kategoriById->get($kategoriId)?->nama_kategori ?? 'kategori sampah';

                    return ['error' => "Stok {$namaKategori} tidak cukup untuk pesanan ini."];
                }
            }

            $pembelian = Pembelian::create([
                'kode_pembelian' => $kodePembelian,
                'mitra_id' => $mitra->id,
                'bank_sampah_id' => $request->bank_sampah_id,
                'tanggal_pengajuan' => now(),
                'total_berat' => $items->sum('jumlah_kg'),
                'total_harga' => 0,
                'metode_pembayaran' => $metode,
                'status' => 'menunggu_pembayaran',
            ]);

            $totalHarga = 0;
            $itemDetails = [];

            foreach ($items as $item) {
                $kategori = $kategoriById->get($item['kategori_sampah_id']);
                $hargaModel = $kategori->hargaSampah;
                $berat = (float) $item['jumlah_kg'];
                $hargaSatuan = (float) ($hargaModel->harga_jual ?? $hargaModel->harga_mitra ?? $hargaModel->harga_per_kg ?? $hargaModel->harga ?? $hargaModel->harga_beli ?? 0);
                $subtotal = round($berat * $hargaSatuan);

                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'kategori_sampah_id' => $kategori->id,
                    'jumlah' => $berat,
                    'harga_per_kg' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ]);

                $totalHarga += $subtotal;
                $itemDetails[] = [
                    'id' => 'KAT-'.$kategori->id,
                    'price' => (int) $subtotal,
                    'quantity' => 1,
                    'name' => substr($kategori->nama_kategori.' ('.$berat.' '.($kategori->satuan ?? 'kg').')', 0, 50),
                ];
            }

            $pembelian->update(['total_harga' => $totalHarga]);

            foreach ($jumlahPerKategori as $kategoriId => $jumlah) {
                $stok = $stokByKategori->get($kategoriId);
                $stok->decrement('jumlah_tersedia', $jumlah);
                $stok->increment('jumlah_dipesan', $jumlah);

                MutasiStok::create([
                    'bank_sampah_id' => $request->bank_sampah_id,
                    'kategori_sampah_id' => $kategoriId,
                    'jenis' => 'reservasi',
                    'jumlah' => $jumlah,
                    'referensi_tipe' => 'pembelian',
                    'referensi_id' => $pembelian->id,
                    'keterangan' => 'Stok dicadangkan untuk menunggu pembayaran.',
                ]);
            }

            PembayaranPembelian::create([
                'pembelian_id' => $pembelian->id,
                'gateway' => $metode === 'qris' ? 'midtrans' : 'manual',
                'metode_pembayaran' => $metode,
                'nominal' => $totalHarga,
                'status' => $metode === 'tunai' ? 'menunggu_verifikasi' : 'pending',
                'gateway_order_id' => $gatewayOrderId,
            ]);

            return [
                'pembelian' => $pembelian,
                'total_harga' => $totalHarga,
                'item_details' => $itemDetails,
            ];
        });

        if (isset($hasilPembuatan['error'])) {
            return back()->withInput()->withErrors(['items' => $hasilPembuatan['error']]);
        }

        $pembelian = $hasilPembuatan['pembelian'];

        if ($metode === 'qris') {
            $snapUrl = config('midtrans.snap_url') ?: (config('midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions');

            try {
                $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                    ->acceptJson()
                    ->timeout(30)
                    ->connectTimeout(15)
                    ->withOptions(['force_ip_resolve' => 'v4'])
                    ->post($snapUrl, [
                        'transaction_details' => [
                            'order_id' => $gatewayOrderId,
                            'gross_amount' => (int) round($hasilPembuatan['total_harga']),
                        ],
                        'enabled_payments' => ['other_qris'],
                        'item_details' => $hasilPembuatan['item_details'],
                        'customer_details' => [
                            'first_name' => $mitra->name,
                            'email' => $mitra->email,
                        ],
                        'callbacks' => [
                            'finish' => route('mitra.pembelian.pay', $pembelian->id),
                        ],
                    ]);
            } catch (ConnectionException $exception) {
                report($exception);

                return back()->withInput()->withErrors([
                    'midtrans' => 'Status pembuatan pembayaran belum dapat dipastikan. Periksa status pesanan sebelum membuat pesanan baru.',
                ]);
            }

            if ($response->failed()) {
                if ($response->clientError()) {
                    $stokService->resolveGatewayPayment($pembelian->id, paid: false);
                }

                $errorMsg = $response->json('error_messages.0') ?? $response->body();

                return back()->withInput()->withErrors([
                    'midtrans' => 'Gagal membuat transaksi QRIS Midtrans: '.$errorMsg,
                ]);
            }

            $snapData = $response->json();

            if (empty($snapData['token']) || empty($snapData['redirect_url'])) {
                return back()->withInput()->withErrors([
                    'midtrans' => 'Respons pembayaran tidak lengkap. Periksa status pesanan sebelum membuat pesanan baru.',
                ]);
            }

            PembayaranPembelian::where('pembelian_id', $pembelian->id)
                ->where('gateway_order_id', $gatewayOrderId)
                ->update([
                    'gateway_transaction_id' => $snapData['token'],
                    'payment_url' => $snapData['redirect_url'],
                ]);
        }

        return redirect()->route('mitra.pembelian.pay', $pembelian->id);
    }

    public function uploadBukti(Request $request, Pembelian $pembelian)
    {
        abort_if($pembelian->mitra_id !== Auth::id(), 403);

        $pembayaran = $pembelian->pembayaranPembelian;

        abort_if(
            $pembayaran && $pembayaran->gateway === 'midtrans',
            422,
            'Pembayaran QRIS diverifikasi otomatis melalui webhook payment gateway.'
        );

        $bolehUnggahBukti = $pembayaran
            && in_array($pembayaran->status, ['pending', 'menunggu_verifikasi'], true)
            && in_array($pembelian->status, ['menunggu', 'menunggu_pembayaran', 'menunggu_verifikasi'], true);

        abort_unless(
            $bolehUnggahBukti,
            422,
            'Bukti hanya dapat dikirim selama pembayaran masih menunggu.'
        );

        $request->validate([
            'bukti_gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($pembelian->bukti_gambar && Storage::disk('public')->exists($pembelian->bukti_gambar)) {
            Storage::disk('public')->delete($pembelian->bukti_gambar);
        }

        $path = $request->file('bukti_gambar')->store('bukti-pembelian', 'public');

        $pembelian->update([
            'bukti_gambar' => $path,
            'status' => $pembayaran->gateway === 'manual' ? 'menunggu_verifikasi' : $pembelian->status,
        ]);

        return redirect()
            ->route('mitra.pembelian.pay', $pembelian->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi pengelola.');
    }

    public function pay(Request $request, Pembelian $pembelian)
    {
        abort_if($pembelian->mitra_id !== Auth::id(), 403);

        $pembelian->load([
            'bankSampah',
            'detailPembelian.kategoriSampah',
            'pembayaranPembelian',
            'refundTerbaru',
        ]);
        $pembayaran = $pembelian->pembayaranPembelian;

        $checkoutPaymentIds = $request->session()->pull('checkoutPaymentIds', []);
        $checkoutPayments = Pembelian::query()
            ->with(['bankSampah', 'pembayaranPembelian'])
            ->where('mitra_id', Auth::id())
            ->whereIn('id', is_array($checkoutPaymentIds) ? $checkoutPaymentIds : [])
            ->orderBy('id')
            ->get();

        return view('mitra.pembelian.pay', compact('pembelian', 'pembayaran', 'checkoutPayments'));
    }

    public function webhook(Request $request, PembelianStokService $stokService): Response
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:150'],
            'status_code' => ['required', 'string', 'max:10'],
            'gross_amount' => ['required', 'string', 'regex:/^\d+(\.\d{1,2})?$/'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_status' => ['required', 'string', 'max:30'],
            'transaction_id' => ['nullable', 'string', 'max:150'],
            'fraud_status' => ['nullable', 'string', 'max:30'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'bank_confirmed_at' => ['nullable', 'date'],
        ]);

        $serverKey = config('midtrans.server_key');

        abort_unless(is_string($serverKey) && $serverKey !== '', 503, 'Kunci Midtrans belum dikonfigurasi.');

        $signature = hash(
            'sha512',
            $data['order_id'].$data['status_code'].$data['gross_amount'].$serverKey
        );

        abort_unless(hash_equals($signature, $data['signature_key']), 403, 'Tanda tangan notifikasi Midtrans tidak valid.');

        $pembayaran = PembayaranPembelian::where('gateway', 'midtrans')
            ->where('gateway_order_id', $data['order_id'])
            ->firstOrFail();

        $nominalNotifikasi = (int) round((float) $data['gross_amount'] * 100);
        $nominalPembayaran = (int) round((float) $pembayaran->nominal * 100);

        abort_unless(
            $nominalNotifikasi === $nominalPembayaran,
            422,
            'Nominal notifikasi Midtrans tidak sesuai dengan pembayaran.'
        );

        $eventId = implode(':', [
            $data['order_id'],
            $data['status_code'],
            $data['transaction_status'],
            (string) ($data['transaction_id'] ?? ''),
        ]);

        $shouldProcess = DB::transaction(function () use ($eventId, $pembayaran, $data, $request): bool {
            $existing = GatewayWebhook::where('gateway', 'midtrans')
                ->where('event_id', $eventId)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->status === 'processed') {
                return false;
            }

            if ($existing) {
                $existing->update([
                    'payload' => $request->all(),
                    'status' => 'pending',
                ]);
            } else {
                GatewayWebhook::create([
                    'gateway' => 'midtrans',
                    'event_id' => $eventId,
                    'referensi_tipe' => 'pembayaran_pembelian',
                    'referensi_id' => $pembayaran->id,
                    'event_type' => $data['transaction_status'],
                    'payload' => $request->all(),
                    'status' => 'pending',
                ]);
            }

            return true;
        }, attempts: 3);

        if (! $shouldProcess) {
            return response()->noContent();
        }

        $auditMeta = array_filter([
            'gateway' => 'midtrans',
            'event_id' => $eventId,
            'transaction_id' => $data['transaction_id'] ?? null,
            'transaction_status' => $data['transaction_status'],
        ]);

        if (
            $data['transaction_status'] === 'settlement'
            || ($data['transaction_status'] === 'capture' && ($data['fraud_status'] ?? null) === 'accept')
        ) {
            $stokService->resolveGatewayPayment(
                purchaseId: $pembayaran->pembelian_id,
                paid: true,
                expired: false,
                gatewayTransactionId: $data['transaction_id'] ?? null,
                auditMetadata: $auditMeta,
            );
        } elseif (in_array($data['transaction_status'], ['expire', 'cancel', 'deny'], true)) {
            $stokService->resolveGatewayPayment(
                purchaseId: $pembayaran->pembelian_id,
                paid: false,
                expired: $data['transaction_status'] === 'expire',
                gatewayTransactionId: $data['transaction_id'] ?? null,
                auditMetadata: $auditMeta,
            );
        } elseif ($data['transaction_status'] === 'refund') {
            $refundAmount = isset($data['refund_amount'])
                ? (float) $data['refund_amount']
                : (float) $data['gross_amount'];

            $stokService->markGatewayRefunded(
                purchaseId: $pembayaran->pembelian_id,
                refundAmount: $refundAmount,
                gatewayRefundId: $data['transaction_id'] ?? null,
                gatewayResponse: $request->all(),
            );
        }

        GatewayWebhook::where('gateway', 'midtrans')
            ->where('event_id', $eventId)
            ->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

        return response()->noContent();
    }

    public function checkStatus(Pembelian $pembelian, PembelianStokService $stokService)
    {
        abort_if($pembelian->mitra_id !== Auth::id(), 403);

        $pembayaran = $pembelian->pembayaranPembelian;

        if (! $pembayaran || ! $pembayaran->gateway_order_id) {
            return back()->withErrors(['midtrans' => 'Data pembayaran tidak ditemukan.']);
        }

        if ($pembayaran->gateway !== 'midtrans') {
            return back()->withErrors(['midtrans' => 'Status pembayaran ini diverifikasi secara manual.']);
        }

        if ($pembayaran->status === 'paid') {
            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->with('success', 'Pembayaran QRIS telah terverifikasi LUNAS!');
        }

        if ($pembayaran->status === 'refunded') {
            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->with('success', 'Pengembalian dana QRIS telah dikonfirmasi.');
        }

        if ($pembayaran->status === 'failed') {
            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->withErrors(['midtrans' => 'Transaksi QRIS kedaluwarsa atau dibatalkan. Silakan buat pesanan baru.']);
        }

        $serverKey = config('midtrans.server_key');

        if (! is_string($serverKey) || $serverKey === '') {
            return back()->withErrors(['midtrans' => 'Server Key Midtrans belum dikonfigurasi.']);
        }

        $baseUrl = config('midtrans.is_production')
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(30)
                ->connectTimeout(15)
                ->withOptions([
                    'force_ip_resolve' => 'v4',
                ])
                ->get($baseUrl.$pembayaran->gateway_order_id.'/status');
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors([
                'midtrans' => 'Koneksi ke Midtrans gagal. Cadangan stok tetap tersimpan sampai status pembayaran dapat dipastikan.',
            ]);
        }

        if ($response->failed()) {
            return back()->withErrors(['midtrans' => 'Gagal mengecek status ke Midtrans: '.$response->body()]);
        }

        $data = $response->json();

        if (
            ! is_array($data)
            || ! isset($data['order_id'], $data['gross_amount'])
            || ! hash_equals($pembayaran->gateway_order_id, (string) $data['order_id'])
            || (int) round((float) $data['gross_amount'] * 100) !== (int) round((float) $pembayaran->nominal * 100)
        ) {
            return back()->withErrors(['midtrans' => 'Data status pembayaran dari Midtrans tidak sesuai dengan pesanan.']);
        }

        $transactionStatus = $data['transaction_status'] ?? null;

        if (
            $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && ($data['fraud_status'] ?? null) === 'accept')
        ) {
            $stokService->resolveGatewayPayment($pembelian->id, paid: true);

            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->with('success', 'Pembayaran QRIS telah terverifikasi LUNAS!');
        }

        if (
            $transactionStatus === 'refund'
            && isset($data['refund_amount'])
            && (int) round((float) $data['refund_amount'] * 100) >= (int) round((float) $pembayaran->nominal * 100)
        ) {
            $stokService->markGatewayRefunded(
                purchaseId: $pembelian->id,
                refundAmount: (float) $data['refund_amount'],
                gatewayRefundId: isset($data['transaction_id']) ? (string) $data['transaction_id'] : null,
                gatewayResponse: $data,
                actorId: Auth::id(),
            );

            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->with('success', 'Pengembalian dana QRIS telah dikonfirmasi.');
        }

        if (\in_array($transactionStatus, ['expire', 'cancel', 'deny'], true)) {
            $stokService->resolveGatewayPayment(
                $pembelian->id,
                paid: false,
                expired: $transactionStatus === 'expire',
            );

            return redirect()
                ->route('mitra.pembelian.pay', $pembelian->id)
                ->withErrors(['midtrans' => 'Transaksi QRIS kedaluwarsa atau dibatalkan ('.$transactionStatus.').']);
        }

        return redirect()
            ->route('mitra.pembelian.pay', $pembelian->id)
            ->with('info', 'Status pembayaran saat ini masih menunggu (Pending). Silakan selesaikan pembayaran QRIS.');
    }

    private function redirectIfMitraHasNoLocation(): ?RedirectResponse
    {
        if (Auth::user()->Mitra?->hasCoordinates()) {
            return null;
        }

        return redirect()
            ->route('mitra.profil')
            ->with('error', 'Tentukan titik lokasi gudang pada peta di Profil Mitra sebelum mengajukan pembelian.');
    }
}
