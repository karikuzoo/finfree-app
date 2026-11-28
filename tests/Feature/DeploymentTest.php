<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Middleware\TrustProxies;
use Tests\TestCase;

/**
 * Bagian yang hanya dipakai saat Arus berjalan di hosting (docker/start.sh,
 * docs/DEPLOY-SERVER.md).
 */
class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // TrustProxies::at() menyimpan nilainya statis — jangan bocor ke test lain.
        TrustProxies::flushState();

        parent::tearDown();
    }

    public function test_akun_demo_diisi_bila_basis_data_kosong(): void
    {
        $this->artisan('app:seed-demo-if-empty')->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => DemoSeeder::EMAIL]);
    }

    /** Restart kontainer tidak boleh menghapus apa yang dicoba pengunjung. */
    public function test_akun_demo_tidak_diisi_ulang_bila_sudah_ada_pengguna(): void
    {
        $this->artisan('app:seed-demo-if-empty');
        $demo = User::where('email', DemoSeeder::EMAIL)->sole();
        $tujuanAwal = $demo->goals()->count();
        $demo->goals()->first()->update(['name' => 'Diubah pengunjung']);

        $this->artisan('app:seed-demo-if-empty')->assertSuccessful();

        $this->assertSame($tujuanAwal, $demo->goals()->count());
        $this->assertTrue($demo->goals()->where('name', 'Diubah pengunjung')->exists());
    }

    /** Tanpa TRUSTED_PROXIES, header X-Forwarded-* diabaikan seperti sebelumnya. */
    public function test_header_proxy_diabaikan_secara_bawaan(): void
    {
        $this->get('http://arus.test/login', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertDontSee('https://arus.test', false);
    }

    /** Di belakang tunnel/proxy, tautan harus ber-https agar tidak diblokir browser. */
    public function test_tautan_memakai_https_bila_proxy_dipercaya(): void
    {
        config(['app.trusted_proxies' => '*']);
        $this->app->getProvider(\App\Providers\AppServiceProvider::class)->boot();

        $this->get('http://arus.test/login', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('https://arus.test', false);
    }
}
