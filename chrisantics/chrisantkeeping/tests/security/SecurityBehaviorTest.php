<?php

use App\Libraries\ImageUploadPolicy;
use App\Libraries\ThrottlePolicy;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/** @internal */
final class SecurityBehaviorTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAnonymousOwnerRoutesDoNotExposeTheStudioOrPrivatePreviews(): void
    {
        $this->get('/owner')->assertRedirectTo('/login');
        $this->get('/owner/media/1/preview')->assertRedirectTo('/login');
    }

    public function testSessionPostsRequireCsrfToken(): void
    {
        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
        $this->post('/login', ['email' => 'owner@example.test', 'password' => 'incorrect-password'])
            ->assertStatus(403);
    }

    public function testDraftJournalEntryIsNotPublic(): void
    {
        db_connect()->table('journal_entries')->insert([
            'slug' => 'quiet-draft', 'title' => 'Private draft title', 'excerpt' => 'Draft', 'body' => 'secret',
            'is_published' => 0, 'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->get('/journal')->assertDontSee('Private draft title');
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('/journal/quiet-draft');
    }

    public function testPrivateMediaDoesNotHavePublicResponse(): void
    {
        db_connect()->table('media_assets')->insert([
            'storage_name' => str_repeat('a', 32) . '.jpg', 'caption' => 'Private photo', 'alt_text' => 'Private',
            'mime_type' => 'image/jpeg', 'byte_size' => 1, 'is_published' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->get('/media/1')->assertStatus(404);
    }

    public function testStoryMarkupIsRenderedAsText(): void
    {
        $html = view('post', ['post' => [
            'slug' => 'xss', 'title' => '<script>alert(1)</script>', 'excerpt' => '<img src=x onerror=alert(1)>',
            'body' => '<svg onload=alert(1)>', 'youtube_id' => null, 'published_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
        ]]);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('<svg onload=alert(1)>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testUploadPolicyRejectsExecutableAndMismatchedFiles(): void
    {
        $this->assertFalse(ImageUploadPolicy::allows('php', 'text/x-php', 100, 10, 10));
        $this->assertFalse(ImageUploadPolicy::allows('jpg', 'text/html', 100, 10, 10));
        $this->assertFalse(ImageUploadPolicy::allows('png', 'image/png', 9 * 1024 * 1024, 10, 10));
        $this->assertTrue(ImageUploadPolicy::allows('jpg', 'image/jpeg', 1000, 100, 100));
    }

    public function testLoginThrottleLocksAfterFiveFailuresAndExpires(): void
    {
        $now = 1_800_000_000;
        $state = null;
        for ($i = 0; $i < 5; $i++) $state = ThrottlePolicy::next($state, $now + $i);
        $this->assertSame(5, $state['attempts']);
        $this->assertSame($now + 4 + 900, $state['locked_until']);
        $afterWindow = ThrottlePolicy::next($state, $now + 901);
        $this->assertSame(1, $afterWindow['attempts']);
        $this->assertSame(0, $afterWindow['locked_until']);
    }
}
