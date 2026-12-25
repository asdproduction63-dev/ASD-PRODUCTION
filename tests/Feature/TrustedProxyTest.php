<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Di hosting, HTTPS berakhir di proxy: aplikasi harus mengenali skema & IP asli pengunjung. */
class TrustedProxyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/_uji-proxy', fn (Request $request) => [
            'url' => url('/kontak'),
            'asset' => asset('favicon.ico'),
            'ip' => $request->ip(),
        ]);
        Route::get('/_uji-signed', fn () => 'ok')->middleware('signed')->name('uji.signed');
        Route::getRoutes()->refreshNameLookups();
    }

    public function test_links_use_https_and_visitor_ip_behind_proxy(): void
    {
        $this->get('http://situs.test/_uji-proxy', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-For' => '203.0.113.7',
        ])->assertOk()->assertExactJson([
            'url' => 'https://situs.test/kontak',
            'asset' => 'https://situs.test/favicon.ico',
            'ip' => '203.0.113.7',
        ]);
    }

    public function test_forwarded_host_is_ignored(): void
    {
        $this->get('http://situs.test/_uji-proxy', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'jahat.test',
        ])->assertOk()->assertJsonPath('url', 'https://situs.test/kontak');
    }

    public function test_signed_https_link_is_valid_behind_proxy(): void
    {
        URL::forceRootUrl('https://situs.test');
        URL::forceScheme('https');
        $signed = URL::temporarySignedRoute('uji.signed', now()->addMinutes(5));
        URL::forceRootUrl(null);
        URL::forceScheme(null);

        $this->get(str_replace('https://', 'http://', $signed), ['X-Forwarded-Proto' => 'https'])->assertOk();
    }
}
