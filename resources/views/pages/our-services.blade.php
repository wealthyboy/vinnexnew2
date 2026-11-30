@extends('layouts.listing')
@section('content')

<header>
    <div title="Vinnex Investment Services Limited (VISL) is an indigenous marine, energy & petroleum (E&P) services company incorporated and registered in June 2007 to carry out such businesses but not limited to the under listed. VISL is focused on products and services that have been structured to meet every one of your company’s/shipping needs such as the following:" class="page-header min-vh-75 h-28 position-relative" style="background-image: url(/images/banners/vinnex_Services_ship_bunkering-3.jpg); " loading="lazy">
        <span class="position-absolute top-0 start-0 w-100 h-100  bg-black opacity-50"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-white text-center">
                    <h1 class="title text-white">Our Services</h1>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="">
    <nav class="breadcrumbs" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/our-services/">Our Services</a></li>
        </ol>
    </nav>
</div>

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

<div id="service-details" style="background-color: #fff;">
    <div class="container" itemscope itemtype="https://schema.org/Service">
        <div class="row">
            <div class="col-md-4">
                <ul class="list-group d-flex flex-row flex-lg-column flex-wrap">
                    <li class="list-group-item{{ $selectedService === 'diesel-bunker-supply' ? ' active' : '' }}">
                        <a href="?service=diesel-bunker-supply#service-details" title="Diesel Bunker Supply VISL" @if ($selectedService === 'diesel-bunker-supply') aria-current="page" @endif>Diesel Bunker Supply</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'fresh-water-supply' ? ' active' : '' }}">
                        <a href="?service=fresh-water-supply#service-details" title="Fresh Water Supply VISL" @if ($selectedService === 'fresh-water-supply') aria-current="page" @endif>Fresh Water Supply</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'ship-to-ship-operation' ? ' active' : '' }}">
                        <a href="?service=ship-to-ship-operation#service-details" title="Ship-to-ship operation (STS) VISL" @if ($selectedService === 'ship-to-ship-operation') aria-current="page" @endif>Ship-to-ship operation (STS)</a>
                    </li>
                    <li class="list-group-item{{ $selectedService === 'marine-security-services' ? ' active' : '' }}">
                        <a href="?service=marine-security-services#service-details" title="Marine Security Services VISL" @if ($selectedService === 'marine-security-services') aria-current="page" @endif>Marine Security Services</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-8 mb-5">
                <div id="diesel-bunker-supply" class="services-content{{ $selectedService === 'diesel-bunker-supply' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name">Diesel Bunker Supply</h2>
                    <div itemprop="description">
                        <p>VISL guarantees a reliable and compliant supply of marine diesel fuels, meeting the stringent standards of the industry. Our diesel bunker supply services are designed to ensure that vessels are equipped with high-quality fuel that supports optimal performance and efficiency.</p>
                        <p>We understand the critical importance of timely and consistent fuel delivery to maintain the smooth operation of marine activities. Our commitment to quality extends to environmental responsibility, ensuring that our diesel fuels adhere to international environmental regulations and standards, thereby reducing the environmental impact of marine operations.</p>
                        <p>With our robust supply chain and expert team, we offer seamless fuel management solutions that cater to the specific needs of each vessel, providing peace of mind and operational continuity for our clients.</p>
                    </div>
                </div>
                <div id="fresh-water-supply" class="services-content{{ $selectedService === 'fresh-water-supply' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name">Fresh Water Supply</h2>
                    <div itemprop="description">
                        <p>Vinnex coordinates fresh water supply for vessels that need replenishment during port calls or marine operations. We plan around each vessel’s requirements, including the quantity needed, delivery arrangements and the vessel’s schedule.</p>
                    </div>
                </div>
                <div id="sts" class="services-content{{ $selectedService === 'ship-to-ship-operation' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name">Ship-to-ship operation (STS)</h2>
                    <div itemprop="description">
                        <p>Facilitating safe and efficient ship-to-ship transfer operations, VISL ensures compliance with international regulations, enabling vessels to transfer fuel or cargo at sea with confidence.</p>
                        <p>At VISL, we specialize in facilitating ship-to-ship (STS) transfer operations. Our services are designed to ensure that these transfers are conducted safely and efficiently, adhering to the highest standards of safety and regulatory compliance.</p>
                        <p>Our team of experienced professionals meticulously plans and executes each STS operation, taking into consideration all relevant international regulations. This ensures that every transfer is carried out smoothly, minimizing risks and maximizing efficiency.</p>
                        <p>We provide comprehensive support for STS operations, including the necessary equipment and expertise to handle the transfer of fuel or cargo between vessels. Our commitment to safety and compliance allows our clients to conduct their maritime operations with confidence.</p>
                        <p>VISL's dedication to excellence in ship-to-ship transfer operations makes us a trusted partner in the maritime industry. We aim to provide seamless and reliable STS services, ensuring the uninterrupted flow of goods and resources at sea.</p>
                    </div>
                </div>
                <div id="marine-security" class="services-content{{ $selectedService === 'marine-security-services' ? ' d-block' : '' }}" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/ItemList">
                    <h2 itemprop="name">Marine Security Services</h2>
                    <div itemprop="description">
                        <p>Security is paramount in maritime operations. VISL's dedicated team offers comprehensive marine security services, safeguarding vessels and personnel against potential threats, piracy, and unauthorized access.</p>
                        <p>Ensuring the safety of vessels and crew is a top priority in the maritime industry. At VISL, we recognize the critical importance of security and have developed robust measures to protect our clients' assets. Our experienced team provides comprehensive marine security services designed to address a wide range of potential threats.</p>
                        <p>From protecting against piracy to preventing unauthorized access, our security solutions are tailored to meet the specific needs of each vessel and operation. We employ advanced techniques and technologies to monitor and safeguard vessels, ensuring a secure environment for both personnel and cargo. Our commitment to security helps our clients navigate the complexities of maritime operations with confidence and peace of mind.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
