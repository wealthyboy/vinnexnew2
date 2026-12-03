@extends('layouts.listing')
@section('content')

@php
    $availableServices = ['diesel-bunker-supply', 'fresh-water-supply', 'ship-to-ship-operation', 'marine-security-services'];
    $legacyServiceSlugs = [
        'sts' => 'ship-to-ship-operation',
        'marine-security' => 'marine-security-services',
    ];
    $selectedService = request()->query('service');

    if (is_string($selectedService)) {
        $selectedService = $legacyServiceSlugs[$selectedService] ?? $selectedService;
    }

    if (!in_array($selectedService, $availableServices, true)) {
        $selectedService = 'diesel-bunker-supply';
    }
@endphp

@foreach(\App\Support\VinnexEditor::blocks('services') as $section)
@if($section['kind'] === 'builtin')
@switch($section['id'])
@case('hero')
<header>
    <div title="Vinnex Investment Services Limited (VISL) is an indigenous marine, energy & petroleum (E&P) services company incorporated and registered in June 2007 to carry out such businesses but not limited to the under listed. VISL is focused on products and services that have been structured to meet every one of your company’s/shipping needs such as the following:" class="page-header min-vh-75 h-28 position-relative" style="background-image: url(/images/operations/ship-to-ship.webp); background-position: center 60%;" loading="lazy">
        <span class="position-absolute top-0 start-0 w-100 h-100  bg-black opacity-50"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-white text-center">
                    <h1 class="title text-white" data-vinnex-copy="services_h1_1">{{ \App\Support\VinnexEditor::text('services_h1_1') }}</h1>
                </div>
            </div>
        </div>
    </div>
</header>
@break
@case('breadcrumbs')
<div class="">
    <nav class="breadcrumbs" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/" data-vinnex-copy="services_a_2">{{ \App\Support\VinnexEditor::text('services_a_2') }}</a></li>
            <li class="breadcrumb-item"><a href="/our-services/" data-vinnex-copy="services_a_3">{{ \App\Support\VinnexEditor::text('services_a_3') }}</a></li>
        </ol>
    </nav>
</div>

@break
@case('details')
<div id="service-details" style="background-color: #fff;">
    <div class="container" itemscope itemtype="https://schema.org/Service">
        <div class="row">
            <div class="col-md-4">
                <ul class="list-group d-flex flex-row flex-lg-column flex-wrap">
                    <li class="list-group-item{{ $selectedService === 'diesel-bunker-supply' ? ' active' : '' }}">
                        <a href="?service=diesel-bunker-supply#service-details" title="Diesel Bunker Supply VISL" @if ($selectedService === 'diesel-bunker-supply') aria-current="page" @endif data-vinnex-copy="services_a_4">{{ \App\Support\VinnexEditor::text('services_a_4') }}</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'fresh-water-supply' ? ' active' : '' }}">
                        <a href="?service=fresh-water-supply#service-details" title="Fresh Water Supply VISL" @if ($selectedService === 'fresh-water-supply') aria-current="page" @endif data-vinnex-copy="services_a_5">{{ \App\Support\VinnexEditor::text('services_a_5') }}</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'ship-to-ship-operation' ? ' active' : '' }}">
                        <a href="?service=ship-to-ship-operation#service-details" title="Ship-to-ship operation (STS) VISL" @if ($selectedService === 'ship-to-ship-operation') aria-current="page" @endif data-vinnex-copy="services_a_6">{{ \App\Support\VinnexEditor::text('services_a_6') }}</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'marine-security-services' ? ' active' : '' }}">
                        <a href="?service=marine-security-services#service-details" title="Marine Security Services VISL" @if ($selectedService === 'marine-security-services') aria-current="page" @endif data-vinnex-copy="services_a_7">{{ \App\Support\VinnexEditor::text('services_a_7') }}</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-8 mb-5">
                <div id="diesel-bunker-supply" class="services-content{{ $selectedService === 'diesel-bunker-supply' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name" data-vinnex-copy="services_h2_8">{{ \App\Support\VinnexEditor::text('services_h2_8') }}</h2>
                    <div itemprop="description">
                        <p data-vinnex-copy="services_p_9">{{ \App\Support\VinnexEditor::text('services_p_9') }}</p>
                        <p data-vinnex-copy="services_p_10">{{ \App\Support\VinnexEditor::text('services_p_10') }}</p>
                        <p data-vinnex-copy="services_p_11">{{ \App\Support\VinnexEditor::text('services_p_11') }}</p>
                    </div>
                </div>
                <div id="fresh-water-supply" class="services-content{{ $selectedService === 'fresh-water-supply' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name" data-vinnex-copy="services_h2_12">{{ \App\Support\VinnexEditor::text('services_h2_12') }}</h2>
                    <div itemprop="description">
                        <p data-vinnex-copy="services_p_13">{{ \App\Support\VinnexEditor::text('services_p_13') }}</p>
                    </div>
                </div>
                <div id="sts" class="services-content{{ $selectedService === 'ship-to-ship-operation' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name" data-vinnex-copy="services_h2_14">{{ \App\Support\VinnexEditor::text('services_h2_14') }}</h2>
                    <div itemprop="description">
                        <p data-vinnex-copy="services_p_15">{{ \App\Support\VinnexEditor::text('services_p_15') }}</p>
                        <p data-vinnex-copy="services_p_16">{{ \App\Support\VinnexEditor::text('services_p_16') }}</p>
                        <p data-vinnex-copy="services_p_17">{{ \App\Support\VinnexEditor::text('services_p_17') }}</p>
                        <p data-vinnex-copy="services_p_18">{{ \App\Support\VinnexEditor::text('services_p_18') }}</p>
                        <p data-vinnex-copy="services_p_19">{{ \App\Support\VinnexEditor::text('services_p_19') }}</p>
                    </div>
                </div>
                <div id="marine-security" class="services-content{{ $selectedService === 'marine-security-services' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name" data-vinnex-copy="services_h2_20">{{ \App\Support\VinnexEditor::text('services_h2_20') }}</h2>
                    <div itemprop="description">
                        <p data-vinnex-copy="services_p_21">{{ \App\Support\VinnexEditor::text('services_p_21') }}</p>
                        <p data-vinnex-copy="services_p_22">{{ \App\Support\VinnexEditor::text('services_p_22') }}</p>
                        <p data-vinnex-copy="services_p_23">{{ \App\Support\VinnexEditor::text('services_p_23') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@break
@endswitch
@else
@include('ai-editor.content-section')
@endif
@endforeach
@endsection
