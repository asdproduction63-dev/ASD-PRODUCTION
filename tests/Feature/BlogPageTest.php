<?php

namespace Tests\Feature;

use App\Support\Articles;
use App\Support\WorkHighlights;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_links_finished_articles_and_lists_upcoming_without_links(): void
    {
        $html = $this->get('/blog')->assertOk()
            ->assertSee('<title>Blog | ASD Production</title>', false)
            ->assertSee(WorkHighlights::DESIGN_SAMPLE)
            ->assertSee(WorkHighlights::AI_SAMPLE)
            ->getContent();

        foreach (Articles::visible() as $article) {
            $this->assertStringContainsString('href="'.$article['url'].'"', $html);
            $this->assertFileExists(public_path($article['image']));
        }

        $upcoming = strstr(substr($html, strpos($html, 'id="berikutnya"')), '</section>', true);
        $this->assertSame(count(Articles::upcoming()), substr_count($upcoming, 'Segera terbit'));
        $this->assertStringNotContainsString('<a ', $upcoming);
        foreach (Articles::upcoming() as $item) {
            $this->assertFileExists(public_path($item['image']));
        }
    }

    public function test_article_shows_every_section(): void
    {
        $article = Articles::visible()[0];

        $this->get($article['url'])
            ->assertOk()
            ->assertSee('<title>'.$article['title'].' | Blog ASD Production</title>', false)
            ->assertSeeInOrder([$article['intro'], ...array_column($article['sections'], 0), $article['closing'][0], 'Konsultasi lewat WhatsApp']);
    }

    public function test_unknown_article_returns_404(): void
    {
        $this->get('/blog/tidak-ada')->assertNotFound();
    }

    public function test_articles_without_a_date_stay_hidden_in_production(): void
    {
        $all = Articles::visible();
        $this->app->detectEnvironment(fn () => 'production');
        $published = Articles::visible();

        $this->assertNotContains(null, array_column($published, 'date'));
        foreach ($all as $article) {
            $this->get($article['url'])->assertStatus($article['date'] === null ? 404 : 200);
        }
        // Tanpa artikel terbit, halaman dan menunya ikut tersembunyi
        $this->get('/blog')->assertStatus($published === [] ? 404 : 200);
        $this->assertSame($published !== [], str_contains($this->get('/kontak')->getContent(), 'href="'.route('blog.index').'"'));
    }
}
