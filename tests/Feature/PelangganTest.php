<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PelangganTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_daftar_pelanggan_tampil_dan_mendukung_pencarian(): void
    {
        $response = $this->get(route('pelanggan.index'));

        $response->assertStatus(200);
        $response->assertSee('Sistem Informasi Data Pelanggan Salon');
        $response->assertSee('Siti Aisyah');

        $searchResponse = $this->get(route('pelanggan.index', ['search' => 'Smoothing']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Dewi Lestari');
        $searchResponse->assertDontSee('Siti Aisyah');
    }

    public function test_dapat_menambah_pelanggan_baru(): void
    {
        $createPage = $this->get(route('pelanggan.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Tambah Pelanggan Baru');

        $response = $this->post(route('pelanggan.store'), [
            'nama' => 'Kartika Sari',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081299887766',
            'alamat' => 'Jl. Cempaka No. 10',
            'layanan' => 'Hair Coloring',
            'tanggal_daftar' => '2026-12-12',
        ]);

        $response->assertRedirect(route('pelanggan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pelanggans', [
            'nama' => 'Kartika Sari',
            'no_hp' => '081299887766',
        ]);
    }

    public function test_validasi_menolak_input_kosong_dan_tidak_valid(): void
    {
        $response = $this->post(route('pelanggan.store'), [
            'nama' => '',
            'jenis_kelamin' => 'Lainnya',
            'no_hp' => 'abc',
            'alamat' => '',
            'layanan' => '',
            'tanggal_daftar' => 'bukan-tanggal',
        ]);

        $response->assertSessionHasErrors([
            'nama',
            'jenis_kelamin',
            'no_hp',
            'alamat',
            'layanan',
            'tanggal_daftar',
        ]);
    }

    public function test_dapat_mengubah_data_pelanggan(): void
    {
        $pelanggan = Pelanggan::firstOrFail();

        $editPage = $this->get(route('pelanggan.edit', $pelanggan));
        $editPage->assertStatus(200);
        $editPage->assertSee($pelanggan->nama);

        $response = $this->put(route('pelanggan.update', $pelanggan), [
            'nama' => 'Siti Aisyah Updated',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081200001111',
            'alamat' => 'Jl. Melati Baru No. 99',
            'layanan' => 'Manicure & Pedicure',
            'tanggal_daftar' => '2026-12-11',
        ]);

        $response->assertRedirect(route('pelanggan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pelanggans', [
            'id' => $pelanggan->id,
            'nama' => 'Siti Aisyah Updated',
            'layanan' => 'Manicure & Pedicure',
        ]);
    }

    public function test_dapat_menghapus_data_pelanggan(): void
    {
        $pelanggan = Pelanggan::firstOrFail();

        $response = $this->delete(route('pelanggan.destroy', $pelanggan));

        $response->assertRedirect(route('pelanggan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('pelanggans', [
            'id' => $pelanggan->id,
        ]);
    }
}
