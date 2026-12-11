<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@mail.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('admin'),
        ]);

        Mahasiswa::updateOrCreate(['nim' => '2024001'], ['nama' => 'Budi Santoso', 'alamat' => 'Medan']);
        Mahasiswa::updateOrCreate(['nim' => '2024002'], ['nama' => 'Siti Aisyah', 'alamat' => 'Binjai']);

        $dosen = Dosen::updateOrCreate(['nidn' => '0101018801'], [
            'nama' => 'Dr. Ahmad Fauzi, M.Kom',
            'email' => 'ahmad@mail.com',
            'alamat' => 'Medan',
        ]);

        Matakuliah::updateOrCreate(['kode' => 'IF101'], [
            'nama' => 'Pemrograman Berbasis Web',
            'sks' => 3,
            'dosen_id' => $dosen->id,
        ]);
    }
}
