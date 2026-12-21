@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>{{ url('/') }}</loc>
@if($lastUpdated)
        <lastmod>{{ $lastUpdated->toAtomString() }}</lastmod>
@endif
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
        <image:image><image:loc>{{ asset('images/michael-portrait.jpg') }}</image:loc></image:image>
        <image:image><image:loc>{{ asset('images/michael-og.jpg') }}</image:loc></image:image>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
        <image:image><image:loc>{{ asset('images/michael-portrait.jpg') }}</image:loc></image:image>
    </url>
@foreach($services as $slug => $service)
    <url>
        <loc>{{ route('service.show', $slug) }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.85</priority>
    </url>
@endforeach
@foreach($projects as $project)
    <url>
        <loc>{{ route('project.show', $project) }}</loc>
        <lastmod>{{ optional($project->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
@foreach(collect([$project->thumbnail()])->merge($project->images ?? [])->filter()->unique()->take(10) as $image)
        <image:image><image:loc>{{ \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : url($image) }}</image:loc></image:image>
@endforeach
    </url>
@endforeach
</urlset>
