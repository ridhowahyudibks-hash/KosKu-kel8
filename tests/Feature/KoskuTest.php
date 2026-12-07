<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KoskuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test public pages render correctly.
     */
    public function test_public_pages_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('KosKu');

        $response = $this->get('/cek-booking');
        $response->assertStatus(200);

        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->get('/penyewa/login');
        $response->assertStatus(200);

        $response = $this->get('/penyewa/register');
        $response->assertStatus(200);
    }

    /**
     * Test admin authentication and dashboard access.
     */
    public function test_admin_can_login_and_access_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();

        $adminResponse = $this->get('/admin');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Dashboard');

        $kamarResponse = $this->get('/admin/kamar');
        $kamarResponse->assertStatus(200);

        $penyewaResponse = $this->get('/admin/penyewa');
        $penyewaResponse->assertStatus(200);

        $bookingResponse = $this->get('/admin/booking');
        $bookingResponse->assertStatus(200);

        $pembayaranResponse = $this->get('/admin/pembayaran');
        $pembayaranResponse->assertStatus(200);

        $transaksiResponse = $this->get('/admin/transaksi');
        $transaksiResponse->assertStatus(200);

        $notifikasiResponse = $this->get('/admin/notifikasi');
        $notifikasiResponse->assertStatus(200);

        $pengaturanResponse = $this->get('/admin/pengaturan');
        $pengaturanResponse->assertStatus(200);
    }

    /**
     * Test tenant registration, login and portal access.
     */
    public function test_tenant_can_register_and_login(): void
    {
        $response = $this->post('/penyewa/register', [
            'nama_penyewa' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_telepon' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/penyewa/dashboard');
        $this->assertAuthenticated('penyewa');

        $dashboardResponse = $this->get('/penyewa/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Budi Santoso');
    }

    /**
     * Test OAuth redirect routes return redirect (302).
     */
    public function test_oauth_routes_exist_and_redirect(): void
    {
        // Google redirect
        $googleResponse = $this->get('/penyewa/auth/google');
        $googleResponse->assertStatus(302);

        // Apple redirect
        $appleResponse = $this->get('/penyewa/auth/apple');
        $appleResponse->assertStatus(302);
    }

    /**
     * Test booking flow when tenant is logged in.
     */
    public function test_tenant_can_submit_booking(): void
    {
        $penyewa = Penyewa::first();
        $kamar = Kamar::where('status_kamar', 'Kosong')->first();

        $response = $this->actingAs($penyewa, 'penyewa')->post('/booking', [
            'kamar_id' => $kamar->id,
            'nama_pemesan' => $penyewa->nama_penyewa,
            'no_telepon' => $penyewa->no_telepon,
            'tanggal_rencana_masuk' => now()->addDays(3)->format('Y-m-d'),
            'jumlah_dp' => 200000,
            'catatan' => 'Mohon dikonfirmasi',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('booking', [
            'penyewa_id' => $penyewa->id,
            'kamar_id' => $kamar->id,
            'status_booking' => 'Menunggu Verifikasi',
        ]);
    }

    /**
     * Test tenant forgot password and reset password flow.
     */
    public function test_tenant_can_reset_forgotten_password(): void
    {
        $penyewa = Penyewa::whereNotNull('email')->first();

        $forgotPage = $this->get('/penyewa/forgot-password');
        $forgotPage->assertStatus(200);
        $forgotPage->assertSee('Atur Ulang Kata Sandi');

        $sendResponse = $this->post('/penyewa/forgot-password', [
            'email' => $penyewa->email,
        ]);
        $sendResponse->assertSessionHas('success');

        $token = \Illuminate\Support\Facades\Password::broker('penyewa')->createToken($penyewa);

        $resetPage = $this->get('/penyewa/reset-password/' . $token . '?email=' . urlencode($penyewa->email));
        $resetPage->assertStatus(200);
        $resetPage->assertSee('Buat Kata Sandi Baru');

        $resetResponse = $this->post('/penyewa/reset-password', [
            'token' => $token,
            'email' => $penyewa->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $resetResponse->assertRedirect('/penyewa/login');
        $resetResponse->assertSessionHas('success');

        $loginResponse = $this->post('/penyewa/login', [
            'email' => $penyewa->email,
            'password' => 'newpassword123',
        ]);
        $loginResponse->assertRedirect('/penyewa/dashboard');
        $this->assertAuthenticated('penyewa');
    }
}
