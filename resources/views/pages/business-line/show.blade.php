@extends('layouts.app')

@section('title', $unit['name'].' — '.($site['brand'] ?? 'Nusantara Fisheries'))

@section('content')
    @php use App\Support\NusantaraContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.business_line'), 'href' => route('business-line.index')],
                    ['label' => $unit['name']],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-10 items-center mb-14">
                <div class="lg:col-span-6 space-y-5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3.5 py-1 rounded-full bg-ocean-50 text-ocean-600 text-xs font-bold">{{ $unit['code'] }}</span>
                        <span class="text-sm font-medium text-slate-500">{{ NusantaraContent::tr($unit['location']) }}</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900 leading-tight">{{ $unit['name'] }}</h1>
                    <p class="text-[17px] text-slate-600 leading-relaxed">{{ NusantaraContent::tr($unit['overview']) }}</p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('partner', ['unit' => $unit['name'], 'type' => 'overseas-importer']) }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-navy-900 hover:bg-ocean-500 text-white font-semibold text-sm transition-colors">
                            <span>{{ __('site.business.inquire_with', ['code' => $unit['code']]) }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="px-6 py-3.5 rounded-full border border-slate-200 hover:border-ocean-500 text-navy-900 font-semibold text-sm transition-colors">{{ __('site.business.view_all_products') }}</a>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-[16/10] bg-slate-100">
                        <x-media-image :src="$unit['img']" :alt="$unit['name']" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>

            {{-- Key Operational Metrics --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-14">
                @foreach ($unit['metrics'] as $metric)
                    <div class="rounded-2xl bg-mist border border-slate-200/80 p-6">
                        <div class="text-2xl sm:text-3xl font-display font-extrabold text-navy-900 mb-1.5">{{ $metric['value'] }}</div>
                        <p class="text-sm text-slate-600">{{ NusantaraContent::tr($metric['label']) }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Capabilities & Markets --}}
            <div class="grid lg:grid-cols-12 gap-8 mb-16">
                <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-9">
                    <h2 class="text-2xl font-display font-bold text-navy-900 mb-5">{{ __('site.business.capabilities_title') }}</h2>
                    <ul class="space-y-4">
                        @foreach (NusantaraContent::tr($unit['capabilities']) as $capability)
                            <li class="flex items-start gap-3.5 text-[16px] text-slate-700">
                                <span class="w-6 h-6 rounded-full bg-ocean-50 text-ocean-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>{{ $capability }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="lg:col-span-4 bg-navy-900 text-white rounded-3xl p-7 sm:p-9 flex flex-col justify-between">
                    <div class="space-y-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-ocean-400">{{ __('site.business.market_coverage') }}</p>
                        <h3 class="text-xl font-display font-bold">{{ NusantaraContent::tr($unit['markets']) }}</h3>
                        <p class="text-sm text-slate-300 leading-relaxed">{{ __('site.business.market_note') }}</p>
                    </div>
                    <a href="{{ route('partner', ['unit' => $unit['name']]) }}" class="mt-6 inline-flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-ocean-500 hover:bg-ocean-400 text-white font-semibold text-sm transition-colors">
                        {{ __('site.business.request_specs') }}
                    </a>
                </div>
            </div>

            {{-- Related Products --}}
            @if (count($unitProducts) > 0)
                <div class="mb-16">
                    <h2 class="text-2xl font-display font-bold text-navy-900 mb-6">{{ __('site.business.products_from', ['name' => $unit['name']]) }}</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($unitProducts as $product)
                            <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200 card-lift flex flex-col">
                                <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                    <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                </div>
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-ocean-600 mb-1">{{ $product['unit_name'] }}</p>
                                        <h3 class="font-display font-bold text-navy-900 group-hover:text-ocean-600">{{ $product['name'] }}</h3>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-navy-900 group-hover:text-ocean-600">
                                        <span>{{ __('site.product_home.view_detail') }}</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Other Business Lines Switcher --}}
            <div class="pt-10 border-t border-slate-200">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">{{ __('site.business.explore_other') }}</p>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($otherUnits as $other)
                        <a href="{{ route('business-line.show', ['slug' => $other['slug']]) }}" class="px-4 py-2.5 rounded-full bg-mist hover:bg-ocean-50 hover:text-ocean-600 text-sm font-semibold text-navy-900 border border-slate-200/80 transition-colors">
                            {{ $other['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
