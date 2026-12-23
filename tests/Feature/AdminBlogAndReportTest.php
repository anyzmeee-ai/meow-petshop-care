<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminBlogAndReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
    }

    /**
     * Test admin can view blog management page with stats and article list.
     */
    public function test_admin_can_view_blog_management_page(): void
    {
        $response = $this->get(route('admin.blogs.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Artikel', false);
        $response->assertSee('Total Artikel', false);
        $response->assertSee('Tulis Artikel Baru', false);
    }

    /**
     * Test admin can create a new blog post.
     */
    public function test_admin_can_create_a_new_blog_post(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $this->actingAs($admin);

        $response = $this->post(route('admin.blogs.store'), [
            'title' => 'Cara Merawat Kucing Anggora Agar Bulu Lebat Berkilau',
            'category' => 'Tips & Perawatan',
            'excerpt' => 'Panduan lengkap menyisir bulu dan asupan omega 3 untuk kucing anggora.',
            'content' => "Kucing anggora memiliki bulu semi-longhair yang membutuhkan perawatan rutin setiap hari.\n\nGunakan sisir deshedding seminggu 2 kali dan berikan pakan tinggi protein.",
            'thumbnail' => 'images/rc-babycat.jpg',
            'is_published' => 1,
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'Cara Merawat Kucing Anggora Agar Bulu Lebat Berkilau',
            'category' => 'Tips & Perawatan',
            'is_published' => true,
        ]);
    }

    /**
     * Test admin can update an existing blog post.
     */
    public function test_admin_can_update_a_blog_post(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $this->actingAs($admin);

        $post = Post::first();

        $response = $this->put(route('admin.blogs.update', $post), [
            'title' => 'Judul Artikel Diperbarui Oleh Admin MEOW',
            'category' => 'Kesehatan Medis',
            'excerpt' => 'Ringkasan artikel yang baru diperbarui.',
            'content' => 'Konten artikel edukasi baru yang telah diperbarui dengan tips medis dokter hewan.',
            'thumbnail' => 'images/vet-examination.jpg',
            'is_published' => 1,
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Judul Artikel Diperbarui Oleh Admin MEOW',
            'category' => 'Kesehatan Medis',
        ]);
    }

    /**
     * Test admin can toggle publish status of a blog post.
     */
    public function test_admin_can_toggle_blog_post_publish_status(): void
    {
        $post = Post::first();
        $originalStatus = $post->is_published;

        $response = $this->patch(route('admin.blogs.update-status', $post));

        $response->assertRedirect();
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'is_published' => ! $originalStatus,
        ]);
    }

    /**
     * Test admin can delete a blog post.
     */
    public function test_admin_can_delete_a_blog_post(): void
    {
        $post = Post::create([
            'user_id' => User::first()->id,
            'title' => 'Artikel Uji Coba Hapus',
            'slug' => 'artikel-uji-coba-hapus-'.time(),
            'category' => 'Tips & Perawatan',
            'thumbnail' => 'images/rc-babycat.jpg',
            'content' => 'Isi artikel sementara untuk tes hapus.',
            'is_published' => false,
        ]);

        $response = $this->delete(route('admin.blogs.destroy', $post));

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    /**
     * Test admin can view reports and omzet page.
     */
    public function test_admin_can_view_reports_and_omzet_page(): void
    {
        $response = $this->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan', false);
        $response->assertSee('Total Omzet Masuk', false);
        $response->assertSee('Omzet Produk Toko', false);
        $response->assertSee('Omzet Layanan & Hotel', false);
        $response->assertSee('Komposisi & Distribusi Sumber Omzet', false);
        $response->assertSee('Rincian Buku Transaksi & Omzet Terkini', false);
    }

    /**
     * Test admin can filter reports by period.
     */
    public function test_admin_can_filter_reports_by_period(): void
    {
        $periods = ['today', 'this_week', 'this_month', 'this_year', 'all'];

        foreach ($periods as $period) {
            $response = $this->get(route('admin.reports.index', ['period' => $period]));
            $this->assertEquals(200, $response->status(), "Failed asserting status 200 for period {$period}");
            $this->assertTrue(str_contains($response->getContent(), 'Laporan Keuangan'), "Failed asserting content for period {$period}");
        }

        // Custom Date Range filter
        $customResponse = $this->get(route('admin.reports.index', [
            'start_date' => now()->subDays(7)->toDateString(),
            'end_date' => now()->toDateString(),
        ]));
        $customResponse->assertStatus(200);
    }

    /**
     * Test read-only Pelanggan & Anabul directory replaces the removed legacy Data Pelanggan page.
     */
    public function test_customer_directory_page_is_available_as_read_only_pelanggan_dan_anabul(): void
    {
        $this->assertTrue(Route::has('admin.customers.index'));

        $response = $this->get(route('admin.customers.index'));
        $response->assertStatus(200);
        $response->assertSee('Pelanggan &amp; Anabul', false);
        $response->assertSee('Read-Only', false);

        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Pelanggan & Anabul', false);
        $dashboardResponse->assertDontSee('Data Pelanggan', false);
    }

    /**
     * Test public home page and blog page display posts properly.
     */
    public function test_public_pages_display_posts(): void
    {
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Tips Perawatan & Kesehatan Terkini', false);

        $blogResponse = $this->get(route('blog'));
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('artikel edukasi', false);
    }
}
