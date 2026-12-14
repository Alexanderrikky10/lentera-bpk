<?php

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use App\Services\NewsService;

/**
 * Payload berita tanpa efek samping ke database (kategori sudah dibuat pemanggil).
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function securityNewsPayload(int $categoryId, array $overrides = []): array
{
    return array_merge([
        'title' => 'Berita Uji Keamanan',
        'media_name' => 'Media Uji',
        'published_at' => now()->subDay()->toDateString(),
        'url' => 'https://example.test/uji-keamanan',
        'category_id' => $categoryId,
        'summary' => 'Ringkasan berita untuk pengujian keamanan.',
        'issue_name' => 'Isu Uji',
    ], $overrides);
}

it('redirects guests from every internal page', function () {
    $owner = User::factory()->create();
    $category = Category::factory()->create();
    $news = News::factory()->create(['created_by' => $owner->id, 'category_id' => $category->id]);

    $paths = [
        '/dashboard',
        '/news',
        '/news/create',
        '/news/export',
        "/news/{$news->id}",
        "/news/{$news->id}/edit",
        '/analysis',
        '/trends',
        '/clustering',
        '/categories',
        '/categories/create',
        "/categories/{$category->id}/edit",
        '/users',
        '/users/create',
        "/users/{$owner->id}/edit",
    ];

    foreach ($paths as $path) {
        $this->get($path)->assertRedirect('/login');
    }
});

it('blocks admins from superuser-only actions but lets superusers through', function () {
    $admin = User::factory()->create();
    $superuser = User::factory()->superuser()->create();
    $other = User::factory()->create();
    $news = News::factory()->create();

    $this->actingAs($admin)->get('/users')->assertForbidden();
    $this->actingAs($admin)->get('/users/create')->assertForbidden();
    $this->actingAs($admin)->post('/users', ['name' => 'X'])->assertForbidden();
    $this->actingAs($admin)->get("/users/{$other->id}/edit")->assertForbidden();
    $this->actingAs($admin)->put("/users/{$other->id}", ['name' => 'X'])->assertForbidden();
    $this->actingAs($admin)->delete("/users/{$other->id}")->assertForbidden();
    $this->actingAs($admin)->delete("/news/{$news->id}/force")->assertForbidden();

    expect(User::find($other->id))->not->toBeNull()
        ->and(News::withTrashed()->find($news->id))->not->toBeNull();

    $news->delete();

    $this->actingAs($superuser)
        ->delete("/news/{$news->id}/force")
        ->assertRedirect(route('news.trash'));

    expect(News::withTrashed()->find($news->id))->toBeNull();
});

it('refuses to permanently delete a news item that is not soft deleted yet', function () {
    $superuser = User::factory()->superuser()->create();
    $news = News::factory()->create();

    $this->actingAs($superuser)
        ->delete(route('news.force-destroy', $news))
        ->assertNotFound();

    expect(News::withTrashed()->find($news->id))->not->toBeNull();
});

it('keeps every write action closed to guests without changing data', function () {
    $owner = User::factory()->create();
    $category = Category::factory()->create();
    $news = News::factory()->create(['created_by' => $owner->id, 'category_id' => $category->id]);
    $payload = securityNewsPayload($category->id);

    $this->post('/news', $payload)->assertRedirect('/login');
    $this->put("/news/{$news->id}", $payload)->assertRedirect('/login');
    $this->delete("/news/{$news->id}")->assertRedirect('/login');
    $this->post("/news/{$news->id}/restore")->assertRedirect('/login');
    $this->delete("/news/{$news->id}/force")->assertRedirect('/login');
    $this->post('/categories', ['name' => 'Kategori Uji'])->assertRedirect('/login');
    $this->post('/clustering', [])->assertRedirect('/login');
    $this->post('/users', ['name' => 'Akun Uji'])->assertRedirect('/login');

    expect(News::withTrashed()->count())->toBe(1)
        ->and(News::withTrashed()->first()->title)->toBe($news->title)
        ->and(Category::count())->toBe(1)
        ->and(User::count())->toBe(1);
});

it('serves the public monitor as read-only without internal links', function () {
    $owner = User::factory()->create(['name' => 'Pemilik Internal', 'email' => 'pemilik@lentera.test']);
    $category = Category::factory()->create();
    $news = News::factory()->create(['created_by' => $owner->id, 'category_id' => $category->id]);
    $deleted = News::factory()->create(['title' => 'Berita Terhapus Internal']);
    $deleted->delete();

    $pages = [
        '/pemantau',
        '/pemantau/berita',
        "/pemantau/berita/{$news->id}",
        '/pemantau/analisis',
        '/pemantau/trend',
        '/pemantau/clustering',
    ];

    foreach ($pages as $page) {
        $this->get($page)
            ->assertOk()
            ->assertDontSee('Unduh Word')
            ->assertDontSee('Tambah Berita')
            ->assertDontSee('Tambah Kategori')
            ->assertDontSee('Tambah Pengguna')
            ->assertDontSee('Jalankan Clustering')
            ->assertDontSee('Diarsipkan oleh')
            ->assertDontSee('pemilik@lentera.test')
            ->assertDontSee('Pemilik Internal')
            ->assertDontSee('Berita Terhapus Internal')
            ->assertDontSee(route('news.index'))
            ->assertDontSee(route('users.index'))
            ->assertDontSee(route('clustering.index'));
    }

    $this->get("/pemantau/berita/{$deleted->id}")->assertNotFound();
});

it('escapes stored html in the admin and public pages', function () {
    $superuser = User::factory()->superuser()->create(['name' => '<script>alert("akun")</script>']);
    $category = Category::factory()->create(['name' => '<script>alert("kategori")</script>']);
    $news = News::factory()->create([
        'title' => '<script>alert("judul")</script>',
        'summary' => '<img src=x onerror=alert("ringkasan")>',
        'category_id' => $category->id,
        'created_by' => $superuser->id,
    ]);

    $payloads = [
        '<script>alert("akun")</script>',
        '<script>alert("kategori")</script>',
        '<script>alert("judul")</script>',
        '<img src=x onerror=alert("ringkasan")>',
    ];

    $pages = [
        '/dashboard',
        '/news',
        "/news/{$news->id}",
        '/users',
        '/pemantau/berita',
        "/pemantau/berita/{$news->id}",
    ];

    foreach ($pages as $page) {
        $response = $this->actingAs($superuser)->get($page)->assertOk();

        foreach ($payloads as $payload) {
            $response->assertDontSee($payload, false);
        }
    }

    $this->actingAs($superuser)->get("/news/{$news->id}")
        ->assertSee('&lt;script&gt;alert(&quot;judul&quot;)&lt;/script&gt;', false)
        ->assertSee('&lt;img src=x onerror=alert(&quot;ringkasan&quot;)&gt;', false);
});

it('never renders password hashes on account pages', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();
    $hash = $admin->password;

    $this->actingAs($superuser)->get('/users')->assertOk()->assertDontSee($hash);
    $this->actingAs($superuser)->get("/users/{$admin->id}/edit")->assertOk()->assertDontSee($hash);

    expect($hash)->toStartWith('$2y$');
});

it('ignores over-posted ownership and derived fields on news', function () {
    $admin = User::factory()->create();
    $other = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->post('/news', securityNewsPayload($category->id, [
            'created_by' => $other->id,
            'url_hash' => str_repeat('a', 64),
            'id' => 999,
        ]))
        ->assertRedirect(route('news.index'));

    $news = News::firstOrFail();

    expect($news->created_by)->toBe($admin->id)
        ->and($news->url_hash)->toBe(app(NewsService::class)->hashUrl('https://example.test/uji-keamanan'))
        ->and($news->url_hash)->not->toBe(str_repeat('a', 64))
        ->and($news->id)->not->toBe(999);
});

it('only accepts http and https news urls', function (string $url) {
    $admin = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->post('/news', securityNewsPayload($category->id, ['url' => $url]))
        ->assertSessionHasErrors('url');

    expect(News::count())->toBe(0);
})->with([
    'javascript scheme' => ['javascript:alert(1)'],
    'data uri' => ['data:text/html,<script>alert(1)</script>'],
]);

it('adds hardening headers to every response', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');

    $csp = (string) $response->headers->get('Content-Security-Policy');

    expect($csp)->toContain("default-src 'self'")
        ->and($csp)->toContain("object-src 'none'")
        ->and($csp)->toContain("frame-ancestors 'none'")
        ->and($csp)->toContain("form-action 'self'")
        ->and($csp)->toContain("base-uri 'self'");
});

it('escapes xml markup in the word export', function () {
    $admin = User::factory()->create();

    News::factory()->create([
        'title' => '<script>alert("judul")</script> & Rekan',
        'summary' => '<b>ringkasan</b>',
        'published_at' => '2026-02-01',
    ]);

    $document = docxEntry($this->actingAs($admin)->get('/news/export')->getContent());

    expect($document)
        ->toContain('&lt;script&gt;alert(&quot;judul&quot;)&lt;/script&gt; &amp; Rekan')
        ->toContain('&lt;b&gt;ringkasan&lt;/b&gt;')
        ->not->toContain('<script>');
});
