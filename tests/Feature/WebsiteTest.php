<?php

use App\Models\Family;
use App\Models\News;
use App\Models\Resident;
use App\Models\Service;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
});

test('public homepage and published news pages are accessible', function () {
    WebsiteSetting::create([
        'site_name' => 'Website Resmi Desa Palembapang',
        'tagline' => 'Desa Digital, Pelayanan Lebih Dekat',
    ]);

    $this->get('/')->assertOk();
    $this->get('/berita')->assertOk();

    $author = User::factory()->create();
    $news = News::create([
        'author_id' => $author->id,
        'title' => 'Berita Uji',
        'slug' => 'berita-uji',
        'excerpt' => 'Ringkasan berita uji.',
        'content' => 'Isi berita uji.',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->get('/berita/berita-uji')
        ->assertOk()
        ->assertSee('Berita Uji');
});

test('public assets use the forwarded HTTPS host behind a tunnel', function () {
    $this->withHeaders([
        'X-Forwarded-Host' => 'desa-example.ngrok-free.app',
        'X-Forwarded-Proto' => 'https',
    ])->get('/')
        ->assertOk()
        ->assertSee('href="https://desa-example.ngrok-free.app/build/assets/app-', false);
});

test('admin dashboard requires authentication', function () {
    $this->get('/admin/dashboard')->assertRedirect('/admin/login');
});

test('admin can login and access dashboard', function () {
    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->post('/admin/login', [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect('/admin/dashboard');

    $this->get('/admin/dashboard')->assertOk();
});

test('admin login rejects a wrong password', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $this->post('/admin/login', [
        'email' => $admin->email,
        'password' => 'password-salah',
    ])->assertSessionHasErrors('email');
});

test('admin can upload website images', function () {
    Storage::fake('public');

    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

    $this->actingAs($admin)->put('/admin/settings', [
        'site_name' => 'Desa Palembapang',
        'tagline' => 'Desa Digital',
        'logo' => UploadedFile::fake()->createWithContent('logo.png', $png),
        'hero_image' => UploadedFile::fake()->createWithContent('hero.png', $png),
    ])->assertRedirect();

    $settings = WebsiteSetting::first();

    Storage::disk('public')->assertExists($settings->logo);
    Storage::disk('public')->assertExists($settings->hero_image);
});

test('admin can upload favicon and public page renders it', function () {
    Storage::fake('public');

    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

    $this->actingAs($admin)->put('/admin/settings', [
        'site_name' => 'Desa Palembapang',
        'favicon' => UploadedFile::fake()->createWithContent('favicon.png', $png),
    ])->assertRedirect();

    $settings = WebsiteSetting::first();

    Storage::disk('public')->assertExists($settings->favicon);
    $this->get('/')->assertOk()->assertSee(asset('storage/'.$settings->favicon), false);
});

test('admin can manage resident records', function () {
    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $payload = [
        'nik' => '3200000000000002',
        'family_card_number' => '3200000000000002',
        'full_name' => 'Penduduk Uji',
        'gender' => 'male',
        'birth_place' => 'Palembapang',
        'birth_date' => '1995-01-01',
        'address' => 'Alamat Uji',
        'rt' => '001',
        'rw' => '002',
        'religion' => 'Islam',
        'education' => 'SLTA',
        'occupation' => 'Petani',
        'marital_status' => 'Belum Kawin',
        'status' => 'active',
    ];

    $this->actingAs($admin)->post('/admin/residents', $payload)
        ->assertRedirect('/admin/residents');

    $resident = Resident::where('nik', $payload['nik'])->firstOrFail();

    $this->actingAs($admin)->put('/admin/residents/'.$resident->id, [
        ...$payload,
        'full_name' => 'Penduduk Uji Updated',
    ])->assertRedirect('/admin/residents');

    $this->assertDatabaseHas('residents', [
        'id' => $resident->id,
        'full_name' => 'Penduduk Uji Updated',
    ]);

    $this->actingAs($admin)->delete('/admin/residents/'.$resident->id)
        ->assertRedirect('/admin/residents');

    $this->assertSoftDeleted('residents', ['id' => $resident->id]);
});

test('admin can manage family records and resident links', function () {
    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $resident = Resident::create([
        'nik' => '3200000000000010',
        'family_card_number' => '3200000000000010',
        'full_name' => 'Anggota Uji',
        'gender' => 'female',
        'status' => 'active',
    ]);

    $this->actingAs($admin)->post('/admin/families', [
        'family_card_number' => '3200000000000010',
        'head_of_family_name' => 'Kepala Uji',
        'address' => 'Alamat Uji',
        'rt' => '001',
        'rw' => '002',
        'resident_ids' => [$resident->id],
    ])->assertRedirect('/admin/families');

    $family = Family::where('family_card_number', '3200000000000010')->firstOrFail();

    $this->assertTrue($family->residents()->where('residents.id', $resident->id)->exists());

    $this->actingAs($admin)->delete('/admin/families/'.$family->id)
        ->assertRedirect('/admin/families');

    $this->assertSoftDeleted('families', ['id' => $family->id]);
});

test('admin can manage public services', function () {
    $admin = User::factory()->create([
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin)->post('/admin/services', [
        'name' => 'Surat Uji',
        'description' => 'Layanan pengujian',
        'requirements' => 'KTP',
        'is_active' => true,
    ])->assertRedirect('/admin/services');

    $service = Service::where('name', 'Surat Uji')->firstOrFail();

    $this->actingAs($admin)->put('/admin/services/'.$service->id, [
        'name' => 'Surat Uji Updated',
        'description' => 'Layanan pengujian diperbarui',
        'requirements' => 'KTP dan KK',
        'is_active' => false,
    ])->assertRedirect('/admin/services');

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'slug' => 'surat-uji-updated',
        'is_active' => false,
    ]);

    $this->actingAs($admin)->delete('/admin/services/'.$service->id)
        ->assertRedirect();

    $this->assertSoftDeleted('services', ['id' => $service->id]);
});

test('regular admin cannot manage administrator accounts', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin)->get('/admin/users')->assertForbidden();
    $this->actingAs($admin)->post('/admin/users', [
        'name' => 'Admin Tidak Sah',
        'email' => 'tidak-sah@example.test',
        'password' => 'password-kuat',
        'role' => 'admin',
        'is_active' => true,
    ])->assertForbidden();
});
