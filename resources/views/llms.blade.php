# Michael Agbozo

> Michael Agbozo is a Ghana-based IT systems professional, web developer and brand designer with 9+ years in design and 4+ years in development. He builds Laravel web applications and WordPress websites end to end, designs brand identities and print artwork, and keeps business IT systems running. He works with clients in Ghana and remotely worldwide.

- Website: {{ url('/') }}
- Email: michaelsogagbozo@gmail.com
- WhatsApp: +233 24 858 1824
- Based in: Ghana (available for remote work)
- CV: {{ url('/cv/michael-agbozo-cv.pdf') }}

## Services

@foreach($services as $slug => $service)
- [{{ $service['name'] }}]({{ route('service.show', $slug) }}): {{ $service['summary'] }}
@endforeach

## Selected projects

@foreach($projects as $project)
- [{{ $project->title }}]({{ route('project.show', $project) }}): {{ $project->seoDescription() }}@if($project->url) Live site: {{ $project->url }}@endif

@endforeach

## Frequently asked questions

@foreach(\App\Http\Controllers\PortfolioController::HOME_FAQ as $item)
### {{ $item['question'] }}

{{ $item['answer'] }}

@endforeach
## About

- [About Michael Agbozo]({{ route('about') }}): background, skills and how he works.
- [Contact]({{ url('/') }}#contact): send a message through the site, or email michaelsogagbozo@gmail.com.

## Profiles

- LinkedIn: https://www.linkedin.com/in/michael-agbozo-797b3a162/
- GitHub: https://github.com/Michael-Agbozo
- Facebook: https://web.facebook.com/mykell.writes.official
- X (Twitter): https://twitter.com/mykell_Writes
- Instagram: https://www.instagram.com/mykell_writes/
