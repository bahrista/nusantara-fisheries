@extends('layouts.app')

@section('title', __('site.nav.business_line').' — '.($site['brand'] ?? 'Nusantara Fisheries'))

@section('content')
    @php use App\Support\NusantaraContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.business_line')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.business.eyebrow') }}</p>
                <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900">{{ __('site.business.title') }}</h1>
                <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.business.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($businessLines as $unit)
                    <a href="{{ route('business-line.show', ['slug' => $unit['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200 card-lift flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden relative bg-slate-100">
                            <x-media-image :src="$unit['img']" :alt="$unit['name']" class="w-full h-full object-cover img-zoom" />
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 text-navy-900 text-xs font-bold shadow-sm">{{ $unit['code'] }}</span>
                        </div>
                        <div class="p-7 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-semibold text-ocean-600 mb-1">{{ NusantaraContent::tr($unit['location']) }}</p>
                                <h2 class="text-xl font-display font-bold text-navy-900 group-hover:text-ocean-600 mb-3">{{ $unit['name'] }}</h2>
                                <p class="text-[15px] text-slate-600 leading-relaxed">{{ NusantaraContent::tr($unit['short']) }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-ocean-600">
                                <span>{{ __('site.business.open_profile') }}</span>
                                <span>&rarr;</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
