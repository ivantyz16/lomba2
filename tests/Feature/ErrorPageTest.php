<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach ([403, 404, 405, 419, 422, 429, 500, 502, 503] as $status) {
            Route::get("/__errors/{$status}", fn () => abort($status));
        }
    }

    public function test_each_supported_error_status_renders_its_own_page(): void
    {
        $pages = [
            403 => 'Akses dibatasi',
            404 => 'Ups!',
            405 => 'Akses tidak sesuai',
            419 => 'Sesi halaman berakhir',
            429 => 'Terlalu cepat mengirim',
            500 => 'Sistem sedang terganggu',
            503 => 'Sedang pemeliharaan',
        ];

        foreach ($pages as $status => $heading) {
            $response = $this->get("/__errors/{$status}");

            $response->assertStatus($status);
            $response->assertSee($heading);
            $response->assertSee('DESA-SIRKULAR');
            $response->assertSee('Kode kesalahan '.$status);
            $response->assertSee('Bank Sampah Karanganyar');
        }
    }

    public function test_missing_route_renders_the_404_page(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada');

        $response->assertNotFound();
        $response->assertSee('Ups!');
        $response->assertSee('Halaman yang Anda cari tidak ditemukan');
        $response->assertSee('Kode kesalahan 404');
        $response->assertDontSee('Halaman sebelumnya');
    }

    public function test_previous_page_action_only_appears_when_it_differs_from_home(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada', [
            'referer' => 'http://localhost/pengelola/setoran',
        ]);

        $response->assertNotFound();
        $response->assertSee('Halaman sebelumnya');
        $response->assertSee('http://localhost/pengelola/setoran', false);
    }

    public function test_unlisted_4xx_status_falls_back_to_the_generic_client_error_page(): void
    {
        $response = $this->get('/__errors/422');

        $response->assertStatus(422);
        $response->assertSee('Permintaan tidak dapat diproses');
        $response->assertSee('Permintaan Anda belum dapat kami proses');
        $response->assertSee('Kode kesalahan 422');
    }

    public function test_unlisted_5xx_status_falls_back_to_the_generic_server_error_page(): void
    {
        $response = $this->get('/__errors/502');

        $response->assertStatus(502);
        $response->assertSee('Sistem sedang terganggu');
        $response->assertSee('Kode kesalahan 502');
    }

    public function test_error_pages_do_not_expose_exception_details(): void
    {
        foreach ([403, 419, 500, 503] as $status) {
            $response = $this->get("/__errors/{$status}");

            $response->assertDontSee('Whoops');
            $response->assertDontSee('Stack trace');
            $response->assertDontSee('vendor/laravel');
            $response->assertDontSee('HttpException');
        }
    }
}
