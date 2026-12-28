<?php

namespace Tests\Feature;

use App\Blog;
use App\Support\Seo;
use Tests\TestCase;

class SeoAuditTest extends TestCase
{
    public function test_retired_urls_redirect_once_with_query_parameters()
    {
        foreach (config('seo.redirects') as $old => $new) {
            $this->get($old . '?source=audit')->assertStatus(301)->assertRedirect(url($new) . '?source=audit');
        }
        $this->get('/index.php')->assertRedirect(url('/') . '/');
        // Laravel's test URL generator normalizes relative trailing slashes first.
        $this->get('http://127.0.0.1:8000/about-us/?source=audit')->assertRedirect('http://127.0.0.1:8000/about-us?source=audit');
        $this->get('http://www.grannyannexecompany.co.uk/index.php?source=audit')
            ->assertRedirect('https://www.grannyannexecompany.co.uk/?source=audit');
        $this->get('http://grannyannexecompany.co.uk/contact/')
            ->assertRedirect('https://www.grannyannexecompany.co.uk/contact-us');
    }

    public function test_unknown_services_and_confirmation_references_are_not_public_pages()
    {
        $this->get('/service/seo-audit-nonexistent')->assertNotFound();
        $this->get('/thank-you/seo-audit-check')->assertNotFound();
        $this->getJson('/contact/token')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->withSession(['contact_confirmation' => 'valid-reference'])
            ->get('/thank-you/valid-reference')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertSee('Thank You | The Granny Annexe Company')->assertSee('content="noindex,follow"', false);
    }

    public function test_sitemap_contains_only_preferred_testimonials_and_no_token_endpoint()
    {
        $response = $this->get('/sitemap.xml')->assertOk();
        $xml = simplexml_load_string($response->getContent());
        $locations = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
        $this->assertNotContains(route('contactToken'), $locations);
        foreach (config('seo.testimonials') as $slug) {
            $this->assertSame(1, count(array_keys($locations, route('testimonialDetail', $slug))));
        }
        foreach (array_keys(config('seo.redirects')) as $old) $this->assertNotContains(url($old), $locations);
    }

    public function test_article_identity_and_metadata_follow_the_current_record()
    {
        foreach (['First garden design', 'Second family annexe'] as $index => $title) {
            $blog = (new Blog())->forceFill([
                'title' => $title, 'slug' => 'article-' . $index, 'description' => '<p>Useful &amp; accurate garden advice.</p>',
                'created_at' => '2026-06-01 12:00:00', 'updated_at' => '2026-12-01 12:00:00',
                'blog_img' => 'blogs/example-' . $index . '.webp',
            ]);
            $graph = Seo::article($blog)['@graph'];
            $this->assertSame($title, $graph[1]['headline']);
            $this->assertSame(route('blogDeails', $blog->slug), $graph[1]['url']);
            $this->assertSame(Seo::image($blog->blog_img), $graph[2]['url']);
            $this->assertSame('Useful & accurate garden advice.', $graph[1]['description']);
            $this->assertStringStartsWith('2026-06-01', $graph[1]['datePublished']);
            $this->assertSame(Seo::ORGANIZATION, $graph[1]['publisher']['@id']);
        }
        $this->assertStringNotContainsString('</script>', Seo::json(['headline' => '</script><script>alert(1)</script>']));
    }

    public function test_cms_links_are_corrected_without_rewriting_external_links()
    {
        $html = '<a href="/contact?source=blog#form">Contact</a><a href="https://example.com/contact">External</a>';
        $fixed = Seo::content($html);
        $this->assertStringContainsString(url('/contact-us') . '?source=blog#form', $fixed);
        $this->assertStringContainsString('href="https://example.com/contact"', $fixed);
    }

    public function test_rendered_head_and_schema_match_the_page()
    {
        foreach (['/services', '/blog', '/faq', '/the-garden-retreat', '/team-details'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('#<head>(.*?)</head>#s', $html, $head);
            $this->assertStringNotContainsString('<iframe', $head[1]);
            $this->assertStringNotContainsString('gtm.js?id=G-4ZHTHG51SF', $html);
            $this->assertSame(1, substr_count($html, '/css/swiper-bundle.min.css'));
            $this->assertSame(1, substr_count($html, '/js/swiper-bundle.min.js'));
            $this->assertSame(1, preg_match_all('/<h1\b/i', $html));
            $this->assertMatchesRegularExpression('/<meta name="description"\s+content="[^"]+"/', $head[1]);
            $this->assertStringContainsString('property="og:image"', $head[1]);
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $scripts);
            foreach ($scripts[1] as $json) {
                json_decode($json, true);
                $this->assertSame(JSON_ERROR_NONE, json_last_error(), $path . ': ' . json_last_error_msg());
                $this->assertStringNotContainsString('BLOG TITLE', $json);
            }
            if ($path === '/the-garden-retreat') {
                $this->assertStringContainsString('Garden Retreat', $head[1]);
                $this->assertStringNotContainsString('Garden Studio', $head[1]);
            }
        }
    }
}
