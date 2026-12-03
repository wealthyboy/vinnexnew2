@extends('layouts.listing')
@section('content')

@foreach(\App\Support\VinnexEditor::blocks('board') as $section)
@if($section['kind'] === 'builtin')
@switch($section['id'])
@case('hero')
<header>
    <div class="page-header min-vh-75 h-28 position-relative" style="background-image: url(/images/operations/star-elroi-bow.webp); background-position: center 44%;" loading="lazy">
        <span class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-white text-center">
                    <h1 class="title text-white" itemprop="headline" title="About Us" data-vinnex-copy="board_h1_1">{{ \App\Support\VinnexEditor::text('board_h1_1') }}</h1>
                </div> 
            </div>
        </div>
    </div>
</header>

@break
@case('breadcrumbs')
<nav class="breadcrumbs" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="/" data-vinnex-copy="board_a_2">{{ \App\Support\VinnexEditor::text('board_a_2') }}</a></li>
        <li class="breadcrumb-item" data-vinnex-copy="board_li_3">{{ \App\Support\VinnexEditor::text('board_li_3') }}</li>
    </ol>
</nav>

@break
@case('members')
<section class="bg-white py-5" aria-label="Board members">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <article class="h-100 rounded bg-light p-4">
                    <p class="primary-color font-weight-bold text-uppercase mb-2" data-vinnex-copy="board_p_4">{{ \App\Support\VinnexEditor::text('board_p_4') }}</p>
                    <h2 class="h4 mb-0" data-vinnex-copy="board_h2_5">{{ \App\Support\VinnexEditor::text('board_h2_5') }}</h2>
                </article>
            </div>
            <div class="col-md-6 mb-4">
                <article class="h-100 rounded bg-light p-4">
                    <p class="primary-color font-weight-bold text-uppercase mb-2" data-vinnex-copy="board_p_6">{{ \App\Support\VinnexEditor::text('board_p_6') }}</p>
                    <h2 class="h4 mb-0" data-vinnex-copy="board_h2_7">{{ \App\Support\VinnexEditor::text('board_h2_7') }}</h2>
                </article>
            </div>
        </div>
    </div>
</section>

@break
@endswitch
@else
@include('ai-editor.content-section')
@endif
@endforeach

@php
    $managementTeam = [
        ['SRHC Iyadua V. Igietemho', 'Chairman & Chief Executive Officer', 'Leads Vinnex’s maritime business with a focus on managing transaction risk and improving operations. He holds degrees in Business Administration and Diplomacy and Strategic Studies.'],
        ['Mrs Blessing O. Igietemho', 'Human Resource Manager', 'Oversees human resources and brings experience in office management and administration. She holds a degree in Sociology.'],
        ['Mr Omoughie John', 'Operations Manager', 'An experienced operations professional who has worked with large teams. He holds a degree in Sociology and Anthropology from the University of Benin.'],
        ['Olabanji Ayodele', 'Financial Director', 'Coordinates finance and administration, drawing on experience in service marketing, payment operations, customer relationships, and shipping.'],
        ['Capt. Alegbeleye Oluwaseun Peter', 'Operations / Technical Director', 'Oversees vessel operations and brings more than 15 years of oil and gas experience, with training in navigation, maritime safety, and tanker operations.'],
        ['Joy Ekpemi Yamah', 'Administrative Officer & Executive Assistant', 'Supports administrative operations, executive coordination, documentation, and communications. She holds a degree in International Relations from Caleb University.'],
    ];
@endphp

<section id="management-team" class="bg-white pb-5" aria-labelledby="management-team-heading">
    <div class="container">
        <h2 id="management-team-heading" class="mb-4">Our management team</h2>
        <div class="row">
            @foreach ($managementTeam as [$name, $role, $bio])
                <div class="col-md-6 mb-4">
                    <article class="h-100 rounded bg-light p-4">
                        <p class="primary-color font-weight-bold text-uppercase mb-2">{{ $role }}</p>
                        <h3 class="h4 mb-2">{{ $name }}</h3>
                        <p class="mb-0">{{ $bio }}</p>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
@section('page-scripts')
@stop
@section('inline-scripts')
@stop
