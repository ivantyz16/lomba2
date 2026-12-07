@extends('layouts.mitra')

@section('title', 'Checkout - DESA-SIRKULAR')
@section('page-title', 'Checkout')
@section('page-subtitle', $paymentSelection ? 'Pilih cara pembayaran untuk melanjutkan checkout.' : 'Periksa pesanan sebelum memilih cara pembayaran.')

@section('content')
    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-error/30 bg-error-container px-lg py-md text-on-error-container">
            <p class="font-title text-label-md">Pengajuan belum dapat diproses</p>
            <ul class="mt-xs list-inside list-disc font-body text-body-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($groups === [])
        <section class="rounded-2xl border border-outline-variant bg-surface-container px-lg py-2xl text-center sm:px-2xl">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-outline-variant bg-surface">
                <i data-lucide="shopping-basket" aria-hidden="true" class="h-6 w-6 text-primary"></i>
            </div>
            <h2 class="mt-md font-headline text-title-lg text-on-surface">Keranjang belum berisi produk</h2>
            <p class="mx-auto mt-xs max-w-lg font-body text-body-sm text-on-surface-variant">
                Pilih material dari katalog untuk melihat rincian dan mengajukan pembelian.
            </p>
            <a href="{{ route('mitra.katalog.index') }}"
                class="mt-lg inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-xl py-md font-title text-label-md text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                Buka Katalog
            </a>
        </section>
    @else
        <form action="{{ $paymentSelection ? route('mitra.checkout.payment.store') : route('mitra.checkout.store') }}" method="POST" class="grid grid-cols-1 items-start gap-lg xl:grid-cols-12">
            @csrf
            <input type="hidden" name="checkout_key" value="{{ $checkoutKey }}">

            <section class="flex flex-col gap-lg xl:col-span-8">
                <div class="rounded-2xl bg-primary p-lg text-on-primary sm:p-xl">
                    <p class="font-label text-label-sm">{{ $paymentSelection ? 'PEMBAYARAN PESANAN' : 'RINGKASAN CHECKOUT' }}</p>
                    <h2 class="mt-xs font-headline text-headline-sm sm:text-headline-md">{{ $paymentSelection ? 'Pilih cara pembayaran' : 'Periksa pilihan material' }}</h2>
                    <p class="mt-xs max-w-2xl font-body text-body-sm text-on-primary">
                        {{ $paymentSelection ? 'Setiap Bank Sampah diproses sebagai transaksi tersendiri. Persetujuan Pengelola diminta setelah pembayaran terverifikasi.' : 'Produk dikelompokkan menurut Bank Sampah. Setiap kelompok akan tersimpan sebagai transaksi tersendiri.' }}
                    </p>
                </div>

                @foreach ($groups as $bankId => $group)
                    <section class="overflow-hidden rounded-2xl border border-outline-variant bg-surface-container">
                        <header class="flex flex-wrap items-center justify-between gap-sm border-b border-outline-variant px-lg py-md">
                            <div>
                                <h3 class="font-headline text-title-md text-on-surface">{{ $group['bank_name'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">
                                    {{ count($group['items']) }} produk · {{ number_format($group['total_weight'], 2, ',', '.') }} kg
                                </p>
                            </div>
                            <span class="rounded-lg bg-primary-container px-sm py-xs font-title text-label-sm text-primary">
                                1 transaksi
                            </span>
                        </header>

                        <div class="flex flex-col divide-y divide-outline-variant">
                            @foreach ($group['items'] as $item)
                                <article class="flex flex-col gap-md p-lg sm:flex-row sm:items-center">
                                    <div class="flex min-w-0 flex-1 items-center gap-md">
                                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-outline-variant bg-primary-container">
                                            @if ($item['image_url'])
                                                <img src="{{ $item['image_url'] }}" alt="{{ $item['category_name'] }}" width="64" height="64"
                                                    loading="lazy" class="h-full w-full object-cover">
                                            @else
                                                <i data-lucide="recycle" aria-hidden="true" class="h-7 w-7 text-primary"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="truncate font-headline text-title-md text-on-surface">{{ $item['category_name'] }}</h4>
                                            <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                                                Rp{{ number_format($item['price_per_kg'], 0, ',', '.') }}/{{ $item['unit'] }}
                                            </p>
                                            <p class="font-body text-body-sm text-on-surface-variant">
                                                Jumlah {{ number_format($item['quantity'], 2, ',', '.') }} {{ $item['unit'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="sm:text-right">
                                        <span class="block font-body text-body-sm text-on-surface-variant">Subtotal</span>
                                        <span class="font-headline text-title-md text-on-surface tabular-nums">
                                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </span>
                                    </div>

                                    @if ($item['availability_message'])
                                        <p class="w-full rounded-lg border border-error/30 bg-error-container px-md py-sm font-body text-body-sm text-on-error-container sm:basis-full">
                                            {{ $item['availability_message'] }}
                                        </p>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        <footer class="flex items-center justify-between gap-md border-t border-outline-variant bg-surface px-lg py-md">
                            <span class="font-body text-body-sm text-on-surface-variant">Subtotal Bank Sampah</span>
                            <span class="font-headline text-title-md text-primary tabular-nums">
                                Rp{{ number_format($group['total'], 0, ',', '.') }}
                            </span>
                        </footer>
                    </section>
                @endforeach
            </section>

            <aside class="flex flex-col gap-md rounded-2xl border border-outline-variant bg-surface-container p-lg xl:col-span-4 xl:sticky xl:top-6">
                <div>
                    <h2 class="font-headline text-title-lg text-on-surface">Informasi Mitra</h2>
                    <p class="mt-xs font-title text-label-md text-on-surface">{{ $mitra->name }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant">{{ $mitra->email }}</p>
                    @if ($mitra->phone)
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $mitra->phone }}</p>
                    @endif
                </div>

                <div class="border-t border-outline-variant pt-md">
                    <h3 class="font-title text-label-md text-on-surface">Ringkasan Pesanan</h3>
                    <dl class="mt-sm flex flex-col gap-sm font-body text-body-sm">
                        <div class="flex justify-between gap-sm">
                            <dt class="text-on-surface-variant">Bank Sampah</dt>
                            <dd class="text-right text-on-surface">{{ count($groups) }} transaksi</dd>
                        </div>
                        <div class="flex justify-between gap-sm">
                            <dt class="text-on-surface-variant">Total berat</dt>
                            <dd class="text-on-surface">{{ number_format($totalWeight, 2, ',', '.') }} kg</dd>
                        </div>
                        <div class="flex justify-between gap-sm border-t border-outline-variant pt-sm">
                            <dt class="font-title text-label-md text-on-surface">Total pembelian</dt>
                            <dd class="font-headline text-title-md text-primary tabular-nums">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                @if ($paymentSelection)
                    <fieldset class="flex flex-col gap-sm border-t border-outline-variant pt-md">
                        <legend class="font-title text-label-md text-on-surface">Metode pembayaran</legend>
                        <label class="flex min-h-12 cursor-pointer items-start gap-sm rounded-lg border border-outline-variant bg-surface px-md py-sm focus-within:ring-2 focus-within:ring-primary">
                            <input type="radio" name="metode_pembayaran" value="tunai" @checked(old('metode_pembayaran', 'tunai') === 'tunai') required class="mt-1 accent-primary">
                            <span>
                                <span class="block font-title text-label-md text-on-surface">Tunai</span>
                                <span class="block font-body text-body-sm text-on-surface-variant">Pengelola akan memverifikasi setelah uang diterima.</span>
                            </span>
                        </label>
                        <label class="flex min-h-12 cursor-pointer items-start gap-sm rounded-lg border border-outline-variant bg-surface px-md py-sm focus-within:ring-2 focus-within:ring-primary">
                            <input type="radio" name="metode_pembayaran" value="qris" @checked(old('metode_pembayaran') === 'qris') required class="mt-1 accent-primary">
                            <span>
                                <span class="block font-title text-label-md text-on-surface">QRIS</span>
                                <span class="block font-body text-body-sm text-on-surface-variant">Pembayaran diverifikasi otomatis oleh gateway.</span>
                            </span>
                        </label>
                    </fieldset>
                @else
                    <div class="rounded-lg border border-outline-variant bg-surface px-md py-sm">
                        <p class="font-title text-label-sm text-on-surface">Pembayaran dilakukan sebelum persetujuan</p>
                        <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                            Setelah pembayaran berhasil diverifikasi, pesanan diteruskan ke Pengelola.
                        </p>
                    </div>
                @endif

                <button type="submit" @disabled(!$checkoutReady)
                    class="inline-flex min-h-[48px] w-full items-center justify-center rounded-lg bg-primary px-xl py-md font-title text-label-md text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:bg-outline-variant disabled:text-on-surface-variant">
                    {{ $paymentSelection ? 'Lanjut ke Pembayaran' : 'Pilih Cara Pembayaran' }}
                </button>

                @unless ($checkoutReady)
                    <p class="font-body text-body-sm text-on-error-container">
                        Perbarui pilihan di keranjang untuk melanjutkan.
                    </p>
                @endunless

                <a href="{{ route('mitra.katalog.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-primary px-xl py-md font-title text-label-md text-primary transition-colors hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Kembali ke Katalog
                </a>
            </aside>
        </form>
    @endif
@endsection
