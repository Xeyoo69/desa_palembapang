<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Gallery;
use App\Models\User;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Resident;
use App\Models\Service;
use App\Models\VillageProfile;
use App\Models\WebsiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@desa.test'],
            [
                'name' => 'Super Admin Desa',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'AdminDesa2026!')),
                'role' => 'super_admin',
                'is_active' => true,
            ],
        );

        WebsiteSetting::updateOrCreate(['id' => 1], [
            'site_name' => 'Website Resmi Desa Palembapang',
            'tagline' => 'Desa Digital, Pelayanan Lebih Dekat',
            'description' => 'Pusat informasi dan layanan desa yang dapat diperbarui oleh administrator.',
            'address' => 'Alamat desa belum tersedia',
            'email' => 'kontak@desa.test',
            'phone' => 'Belum tersedia',
            'footer_text' => 'Desa Palembapang',
        ]);

        VillageProfile::updateOrCreate(['id' => 1], [
            'history' => 'Konten sejarah desa masih berupa data contoh dan menunggu data resmi dari pemerintah desa.',
            'overview' => 'Desa Palembapang berkomitmen menghadirkan informasi desa yang transparan dan layanan yang mudah diakses.',
            'vision' => 'Contoh visi desa. Silakan ganti melalui pengaturan profil desa.',
            'mission' => 'Contoh misi desa. Tambahkan program dan kegiatan desa yang sah pada modul data pemerintahan.',
            'potentials' => 'Potensi desa dapat dikelola melalui dashboard setelah data resmi tersedia.',
        ]);

        foreach ([
            'Surat Domisili',
            'Surat Pengantar',
            'Surat Keterangan Usaha',
            'Surat Keterangan Tidak Mampu',
        ] as $serviceName) {
            Service::updateOrCreate(
                ['slug' => Str::slug($serviceName)],
                [
                    'name' => $serviceName,
                    'description' => 'Informasi singkat mengenai layanan ini akan ditinjau dan diperbarui oleh administrator desa.',
                    'requirements' => 'Persyaratan resmi belum tersedia. Silakan hubungi kantor desa untuk informasi terbaru.',
                    'is_active' => true,
                ],
            );
        }

        $category = NewsCategory::updateOrCreate(
            ['slug' => 'pengumuman'],
            ['name' => 'Pengumuman'],
        );

        News::updateOrCreate(
            ['slug' => 'informasi-penggunaan-website-desa'],
            [
                'news_category_id' => $category->id,
                'author_id' => $admin->id,
                'title' => 'Informasi Penggunaan Website Desa',
                'excerpt' => 'Website desa mulai menyediakan pusat informasi dan pengelolaan layanan.',
                'content' => 'Ini merupakan konten contoh. Pemerintah desa dapat memperbarui berita, pengumuman, dan informasi resmi melalui dashboard administrator.',
                'status' => 'published',
                'published_at' => now(),
            ],
        );

        Gallery::updateOrCreate(
            ['title' => 'Suasana Desa'],
            [
                'description' => 'Data galeri contoh yang dapat diganti dengan dokumentasi desa.',
                'category' => 'Dokumentasi',
                'image' => '',
                'is_published' => true,
            ],
        );

        Family::updateOrCreate(
            ['family_card_number' => '3200000000000001'],
            [
                'head_of_family_name' => 'Contoh Kepala Keluarga',
                'address' => 'Alamat contoh',
                'rt' => '001',
                'rw' => '001',
            ],
        );

        Resident::updateOrCreate(
            ['nik' => '3200000000000001'],
            [
                'family_card_number' => '3200000000000001',
                'full_name' => 'Contoh Penduduk',
                'gender' => 'male',
                'birth_place' => 'Tempat lahir contoh',
                'birth_date' => '1990-01-01',
                'address' => 'Alamat contoh',
                'rt' => '001',
                'rw' => '001',
                'religion' => 'Contoh',
                'education' => 'Contoh',
                'occupation' => 'Contoh',
                'marital_status' => 'Contoh',
                'status' => 'active',
            ],
        );
    }
}
