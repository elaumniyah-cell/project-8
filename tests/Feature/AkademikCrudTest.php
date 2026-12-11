<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AkademikCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (['/dashboard', '/mahasiswa', '/dosen', '/matakuliah'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_pages_render_for_authenticated_user(): void
    {
        $this->actingAs(User::factory()->create());
        $dosen = Dosen::create(['nidn' => '1', 'nama' => 'A']);
        $mk = Matakuliah::create(['kode' => 'K1', 'nama' => 'B', 'sks' => 2, 'dosen_id' => $dosen->id]);

        foreach (['/dashboard', '/mahasiswa', '/dosen', '/dosen/create', "/dosen/{$dosen->id}/edit",
            '/matakuliah', '/matakuliah/create', "/matakuliah/{$mk->id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_dosen_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/dosen', ['nidn' => '123', 'nama' => 'Dosen Satu', 'email' => 'd@mail.com'])
            ->assertRedirect(route('dosen.index'));
        $dosen = Dosen::firstOrFail();

        $this->post('/dosen', ['nidn' => '123', 'nama' => 'Duplikat'])->assertSessionHasErrors('nidn');

        $this->put("/dosen/{$dosen->id}", ['nidn' => '123', 'nama' => 'Diubah'])
            ->assertRedirect(route('dosen.index'));
        $this->assertSame('Diubah', $dosen->fresh()->nama);

        $this->delete("/dosen/{$dosen->id}")->assertRedirect(route('dosen.index'));
        $this->assertDatabaseCount('dosen', 0);
    }

    public function test_matakuliah_crud_and_dosen_relation(): void
    {
        $this->actingAs(User::factory()->create());
        $dosen = Dosen::create(['nidn' => '1', 'nama' => 'Pengampu']);

        $this->post('/matakuliah', ['kode' => 'IF1', 'nama' => 'Algoritma', 'sks' => 3, 'dosen_id' => $dosen->id])
            ->assertRedirect(route('matakuliah.index'));
        $mk = Matakuliah::firstOrFail();
        $this->assertSame('Pengampu', $mk->dosen->nama);

        $this->post('/matakuliah', ['kode' => 'IF2', 'nama' => 'X', 'sks' => 9])->assertSessionHasErrors('sks');

        $this->put("/matakuliah/{$mk->id}", ['kode' => 'IF1', 'nama' => 'Algoritma 2', 'sks' => 4])
            ->assertRedirect(route('matakuliah.index'));
        $this->assertSame(4, $mk->fresh()->sks);

        $dosen->delete();
        $this->assertNull($mk->fresh()->dosen_id);

        $this->delete("/matakuliah/{$mk->id}")->assertRedirect(route('matakuliah.index'));
        $this->assertDatabaseCount('matakuliah', 0);
    }
}
