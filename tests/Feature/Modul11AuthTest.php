<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Modul11AuthTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::updateOrCreate(
            ['email' => 'mahasiswa@example.test'],
            ['name' => 'Mahasiswa Praktikum', 'password' => Hash::make('LatihanWeb123!')]
        );
    }

    public function test_halaman_login_dapat_dibuka(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Login Praktikum');
        $response->assertSee(route('login.proses'));
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('Masuk');
    }

    public function test_skenario_1_get_buku_tanpa_login_dialihkan_ke_login(): void
    {
        $response = $this->get('/buku');

        $response->assertRedirect('/login');
    }

    public function test_skenario_2_login_gagal_jika_password_salah(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'mahasiswa@example.test',
            'password' => 'PasswordSalah123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        $this->assertGuest();

        // Verifikasi bahwa email tetap terisi dan password tidak
        $this->assertEquals('mahasiswa@example.test', session('_old_input.email'));
        $this->assertArrayNotHasKey('password', session('_old_input') ?? []);
    }

    public function test_skenario_3_login_berhasil_dialihkan_ke_buku(): void
    {
        $response = $this->post('/login', [
            'email' => 'mahasiswa@example.test',
            'password' => 'LatihanWeb123!',
        ]);

        $response->assertRedirect(route('buku.index'));
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_skenario_3_halaman_buku_menampilkan_nama_dan_tombol_keluar(): void
    {
        $response = $this->actingAs($this->user)->get('/buku');

        $response->assertOk();
        $response->assertSee('Masuk sebagai Mahasiswa Praktikum');
        $response->assertSee('Keluar');
        $response->assertSee(route('logout'));
    }

    public function test_skenario_4_logout_mengakhiri_sesi_dan_mengalihkan_ke_login(): void
    {
        $response = $this->actingAs($this->user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        // Setelah logout, kunjungan ulang ke /buku harus dialihkan ke /login
        $kunjunganUlang = $this->get('/buku');
        $kunjunganUlang->assertRedirect('/login');
    }

    public function test_skenario_5_post_login_tanpa_csrf_ditolak(): void
    {
        $middleware = new class(app(), app('encrypter')) extends \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken {
            protected function runningUnitTests(): bool
            {
                return false;
            }
        };

        $request = \Illuminate\Http\Request::create('/login', 'POST', [
            'email' => 'mahasiswa@example.test',
            'password' => 'LatihanWeb123!',
        ]);

        $session = app('session.store');
        $session->start();
        $request->setLaravelSession($session);

        $this->expectException(\Illuminate\Session\TokenMismatchException::class);
        $middleware->handle($request, function () {
            return response('OK');
        });
    }
}
