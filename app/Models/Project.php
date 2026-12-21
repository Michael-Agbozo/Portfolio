<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'num',
        'category',
        'feature_image',
        'title',
        'slug',
        'meta',
        'client_name',
        'project_year',
        'services',
        'tech_stack',
        'challenge',
        'solution',
        'results',
        'testimonial',
        'before_image',
        'after_image',
        'body',
        'images',
        'tags',
        'url',
        'active',
    ];

    protected $casts = [
        'tags' => 'array',
        'services' => 'array',
        'tech_stack' => 'array',
        'images' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Use the slug (e.g. "emefs-foods") instead of the numeric id when
     * Laravel resolves {project} from the URL — keeps links readable.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Search-result title, e.g. "Kingdom Arts Academy: WordPress Website | Michael Agbozo",
     * kept within the ~60 characters Google shows.
     */
    public function seoTitle(): string
    {
        $stack = array_map('strtolower', $this->tech_stack ?? []);
        $services = strtolower(implode(' ', array_merge($this->services ?? [], $this->tags ?? [])));

        $kind = match (true) {
            in_array('laravel', $stack, true) => 'Laravel Web App',
            in_array('wordpress', $stack, true) => 'WordPress Website',
            $this->category === 'design' || str_contains($services, 'brand') => 'Brand & Web Design',
            default => 'Website Design',
        };

        foreach (["{$this->title}: {$kind} | Michael Agbozo", "{$this->title}: {$kind}"] as $title) {
            if (mb_strlen($title) <= 60) {
                return $title;
            }
        }

        return "{$this->title} | Michael Agbozo";
    }

    /** Search-result description: the summary, topped up from the write-up, about 155 characters. */
    public function seoDescription(): string
    {
        $clean = fn (?string $value) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5)));
        $summary = $clean($this->meta);
        $body = $clean($this->body);

        // Join summary and write-up as sentences, without doubling the full stop.
        if ($summary !== '' && $body !== '' && ! preg_match('/[.!?]$/u', $summary)) {
            $summary .= '.';
        }
        $text = trim($summary.' '.$body);

        if ($text === '') {
            return 'A web development, design or IT systems project by Michael Agbozo, a Ghana-based developer and designer.';
        }

        if (mb_strlen($text) <= 155) {
            return $text;
        }

        $cut = mb_substr($text, 0, 154);

        return rtrim(mb_substr($cut, 0, mb_strrpos($cut, ' ') ?: 154), ' ,;:–-').'…';
    }

    /** The cover image: the feature image, or else the first gallery image. */
    public function thumbnail(): ?string
    {
        return $this->feature_image ?: ($this->images[0] ?? null);
    }
}
