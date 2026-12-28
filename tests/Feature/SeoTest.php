<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_titles_are_escaped_only_once(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<title>Michael Agbozo — IT Professional, Web Developer &amp; Designer</title>', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
    }

    public function test_project_pages_get_descriptive_titles_and_full_descriptions(): void
    {
        $project = Project::create([
            'num' => '99', 'category' => 'development', 'title' => 'Test Academy', 'slug' => 'test-academy',
            'meta' => 'Bilingual website for a dance school', 'tags' => [], 'tech_stack' => ['WordPress', 'Elementor'],
            'body' => str_repeat('The site lists classes, events and online enrolment for new students. ', 4),
        ]);

        $this->assertSame('Test Academy: WordPress Website | Michael Agbozo', $project->seoTitle());
        $this->assertLessThanOrEqual(155, mb_strlen($project->seoDescription()));
        $this->assertGreaterThan(120, mb_strlen($project->seoDescription()));

        $this->get(route('project.show', $project))
            ->assertOk()
            ->assertSee('<title>Test Academy: WordPress Website | Michael Agbozo</title>', false);
    }

    public function test_sitemap_lists_images(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('xmlns:image=', false)
            ->assertSee('images/michael-portrait.jpg', false);
    }

    public function test_llms_txt_describes_michael_for_ai_tools(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=UTF-8')
            ->assertSee('# Michael Agbozo')
            ->assertSee(route('about'));
    }

    public function test_person_facts_label_the_photo_with_michaels_name(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('"caption": "Michael Agbozo"', false)
            ->assertSee('https://github.com/Michael-Agbozo', false)
            ->assertSee('https://www.linkedin.com/in/michael-agbozo-797b3a162/', false);
    }

    public function test_homepage_has_faq_for_people_and_ai_tools(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Does Michael work with clients outside Ghana?')
            ->assertSee('"@type": "FAQPage"', false);

        $this->get('/llms.txt')->assertOk()->assertSee('### Should my business choose WordPress or Laravel?');
    }

    public function test_homepage_offers_contact_near_the_top_and_after_the_work(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $hero = substr($html, strpos($html, 'class="em-hero"'), 6000);
        $this->assertStringContainsString('href="#contact"', $hero);
        $this->assertStringContainsString('Need a website, system or brand like these?', $html);
    }
}
