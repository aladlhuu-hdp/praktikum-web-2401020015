<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MahasiswaCrudModul7Test extends TestCase
{
    private const TEST_NIM_1 = '9901020091';
    private const TEST_NIM_2 = '9901020092';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'mysql']);
        config(['database.connections.mysql.database' => 'praktikum_web_2401020015']);
        config(['database.connections.mysql.host' => '127.0.0.1']);
        config(['database.connections.mysql.username' => 'root']);
        config(['database.connections.mysql.password' => '']);
        DB::purge('mysql');
    }

    protected function tearDown(): void
    {
        try {
            $this->hapusDataUji();
        } catch (\Throwable) {
            // Abaikan jika test sengaja memakai nama database salah.
        }

        parent::tearDown();
    }

    private function hapusDataUji(): void
    {
        DB::connection()->getPdo()
            ->prepare('DELETE FROM mahasiswa WHERE nim IN (?, ?)')
            ->execute([self::TEST_NIM_1, self::TEST_NIM_2]);
    }

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nim' => self::TEST_NIM_1,
            'nama' => 'Mahasiswa Uji Satu',
            'email' => 'uji.satu@example.com',
            'usia' => 20,
            'program_studi_id' => 1,
        ], $ubah);
    }

    public function test_read_menampilkan_daftar_mahasiswa_dan_program_studi(): void
    {
        $response = $this->get('/mahasiswa');

        $response->assertOk();
        $response->assertSee('Data Mahasiswa');
        $response->assertSee('Tambah Mahasiswa');
        $response->assertSee('Pencarian dan Filter');
        $response->assertSee('Rina Kurnia');
        $response->assertSee('Teknik Informatika');
    }

    public function test_pencarian_dan_filter_mempertahankan_parameter(): void
    {
        $response = $this->get('/mahasiswa?q=Rina&program_studi_id=1');

        $response->assertOk();
        $response->assertSee('Rina Kurnia');
        $response->assertSee('value="Rina"', false);
        $response->assertDontSee('Nabiilah Rifa');
    }

    public function test_create_valid_dan_penolakan_duplikat(): void
    {
        $this->hapusDataUji();

        $response = $this->post('/mahasiswa', $this->dataValid());
        $response->assertRedirect('/mahasiswa');
        $response->assertSessionHas('berhasil', 'Data mahasiswa berhasil ditambahkan.');
        $this->get('/mahasiswa')->assertSee('Mahasiswa Uji Satu');

        $duplikat = $this->from('/mahasiswa')->post('/mahasiswa', $this->dataValid([
            'email' => 'uji.lain@example.com',
        ]));
        $duplikat->assertRedirect('/mahasiswa');
        $duplikat->assertSessionHas('gagal', 'NIM atau email sudah digunakan.');
    }

    public function test_edit_dan_update_berhasil_serta_duplikat_ditolak(): void
    {
        $this->hapusDataUji();
        $this->post('/mahasiswa', $this->dataValid());
        $this->post('/mahasiswa', $this->dataValid([
            'nim' => self::TEST_NIM_2,
            'nama' => 'Mahasiswa Uji Dua',
            'email' => 'uji.dua@example.com',
        ]));

        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare('SELECT id FROM mahasiswa WHERE nim = ?');
        $stmt->execute([self::TEST_NIM_1]);
        $id = (int) $stmt->fetchColumn();

        $this->get("/mahasiswa/{$id}/edit")
            ->assertOk()
            ->assertSee('Ubah Mahasiswa')
            ->assertSee('Mahasiswa Uji Satu');

        $this->put("/mahasiswa/{$id}", $this->dataValid([
            'nama' => 'Mahasiswa Uji Diperbarui',
            'email' => 'uji.baru@example.com',
            'usia' => 22,
        ]))->assertRedirect('/mahasiswa')
            ->assertSessionHas('berhasil', 'Data mahasiswa berhasil diperbarui.');

        $this->get('/mahasiswa')->assertSee('Mahasiswa Uji Diperbarui');

        $this->from("/mahasiswa/{$id}/edit")
            ->put("/mahasiswa/{$id}", $this->dataValid([
                'email' => 'uji.dua@example.com',
            ]))
            ->assertRedirect("/mahasiswa/{$id}/edit")
            ->assertSessionHas('gagal', 'NIM atau email sudah digunakan mahasiswa lain.')
            ->assertSessionHasInput('email', 'uji.dua@example.com');
    }

    public function test_edit_id_tidak_ditemukan_redirect_dengan_pesan_gagal(): void
    {
        $this->get('/mahasiswa/9999999/edit')
            ->assertRedirect('/mahasiswa')
            ->assertSessionHas('gagal', 'Data mahasiswa tidak ditemukan.');
    }

    public function test_delete_berhasil_dan_id_tidak_ditemukan_ditangani(): void
    {
        $this->hapusDataUji();
        $this->post('/mahasiswa', $this->dataValid());

        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare('SELECT id FROM mahasiswa WHERE nim = ?');
        $stmt->execute([self::TEST_NIM_1]);
        $id = (int) $stmt->fetchColumn();

        $this->delete("/mahasiswa/{$id}")
            ->assertRedirect('/mahasiswa')
            ->assertSessionHas('berhasil', 'Data mahasiswa berhasil dihapus.');

        $this->get('/mahasiswa')->assertDontSee(self::TEST_NIM_1);

        $this->delete('/mahasiswa/9999999')
            ->assertRedirect('/mahasiswa')
            ->assertSessionHas('gagal', 'Data mahasiswa tidak ditemukan.');
    }

    public function test_error_handling_koneksi_database_gagal(): void
    {
        config(['database.connections.mysql.database' => 'praktikum_web_salah']);
        DB::purge('mysql');

        $this->get('/mahasiswa')
            ->assertStatus(500)
            ->assertSee('Data tidak dapat dibaca. Periksa koneksi dan query.');
    }
}
