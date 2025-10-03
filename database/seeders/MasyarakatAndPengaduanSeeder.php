<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class MasyarakatAndPengaduanSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $masyarakatRole = Role::firstOrCreate([
            'name' => 'masyarakat',
            'guard_name' => 'web',
        ]);

        $users = collect([
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Siti Nurjanah',
                'email' => 'siti@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Dedi Setiawan',
                'email' => 'dedi@example.com',
                'password' => Hash::make('password123'),
            ],
        ])->map(function ($data) use ($masyarakatRole) {
            /** @var \App\Models\User $user */
            $user = User::firstOrCreate(['email' => $data['email']], $data);
            if (! $user->hasRole('masyarakat')) {
                $user->assignRole($masyarakatRole);
            }
            return $user;
        });

        $faker = \Faker\Factory::create('id_ID');

        $statusOptions = ['belum ditinjau', 'ditinjau', 'selesai'];

        for ($i = 1; $i <= 10; $i++) {
            $user = $users->random();

            $createdAt        = $faker->dateTimeBetween('-30 days', 'now');
            $tanggalKejadian  = $faker->dateTimeBetween('-60 days', '-1 days');
            $status           = $faker->randomElement($statusOptions);

            $pengaduanId = DB::table('pengaduans')->insertGetId([
                'judul_aduan'       => $faker->randomElement([
                    'Lampu Jalan Padam',
                    'Jalan Berlubang',
                    'Sampah Menumpuk',
                    'Pohon Tumbang',
                    'Saluran Air Tersumbat',
                    'Gangguan Air Bersih',
                    'Kebisingan Malam Hari',
                    'Parkir Liar',
                    'Penerangan Taman Kurang',
                    'Kemacetan di Jam Pulang',
                ]) . ' - ' . $faker->streetName(),
                'nama_pelapor'      => $user->name,
                'no_telp_pelapor'   => '08' . $faker->numerify(str_repeat('#', 10)),
                'lokasi_kejadian'   => $faker->address(),
                'tanggal_kejadian'  => $tanggalKejadian->format('Y-m-d'),
                'isi_aduan'         => $faker->paragraphs(2, true),
                'bukti_aduan'       => 'storage/asset/images/pengaduan/bukti_' . Str::padLeft((string) $i, 2, '0') . '.jpg',
                'status'            => $status, 
                'user_id'           => $user->id,
                'created_at'        => $createdAt,
                'updated_at'        => $createdAt,
            ]);

            
            if ($status !== 'belum ditinjau') {
            
                $tglDitinjau = (clone $createdAt)->modify('+' . rand(1, 3) . ' days');

                if ($status === 'selesai') {
                    $tglSelesai = (clone $tglDitinjau)->modify('+' . rand(1, 5) . ' days');
                } else {
                    $tglSelesai = (clone $tglDitinjau);
                }

                DB::table('detail_pengaduans')->insert([
                    'tgl_ditinjau'   => $tglDitinjau->format('Y-m-d'),
                    'tgl_selesai'    => $tglSelesai->format('Y-m-d'),
                    'pengaduan_id'   => $pengaduanId,    
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }
    }
}
