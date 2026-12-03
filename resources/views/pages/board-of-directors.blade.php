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
        ['SRHC Iyadua V. Igietemho', 'Chairman & Chief Executive Officer', 'SRHC Iyadua V. Igietemho is the Chairman and Chief Executive Officer (CEO) of VISL, an experienced businessman. He holds a Second Class Upper Bachelor’s degree in Business Administration from the University of Benin, Edo State, Nigeria. He also earned a Master’s degree in Diplomacy and Strategic Studies from the University of Lagos (Akoka). Over the years, he has made significant strides in the marine industry. Working with a team of experts, his focus includes minimising transaction risks, streamlining manpower and enhancing operational profitability. Beyond his professional achievements, he is happily married and blessed with children. Under his leadership, the company continues to pursue growth and success in the marine industry.'],
        ['Mrs Blessing O. Igietemho', 'Human Resource Manager', 'Mrs Blessing O. Igietemho serves as Human Resource Manager. She graduated from Enugu State University of Science and Technology, obtaining a Second Class Lower Division degree in Sociology. With extensive experience in human-resource and office management, she has developed her expertise through years of service with reputable multinational companies. Her knowledge and professional experience contribute to the effective management of the company’s human resources. Beyond her professional accomplishments, she is a dedicated wife and mother. Her commitment and capabilities support the company’s organisational efficiency.'],
        ['Mr Omoughie John', 'Operations Manager', 'Mr Omoughie John holds a Second Class Upper Division Bachelor of Science degree in Sociology and Anthropology from the University of Benin, Edo State, Nigeria. He is an experienced operational professional who has worked with a large team. He is married with three children.'],
        ['Olabanji Ayodele', 'Financial Director', 'Olabanji Ayodele has served as Finance and Administration Manager with Equitorial Energy Company Limited in Apapa, overseeing company activities, service marketing, product payments, customer relationship management and general shipping operations. The original profile records more than nine years of experience in finance and marketing, including five years in shipping and petroleum products. It identifies him as Financial Director, responsible for coordinating the financial and administrative activities of the firm.'],
        ['Capt. Alegbeleye Oluwaseun Peter', 'Operations / Technical Director', 'Capt. Alegbeleye Oluwaseun Peter has over 15 years of experience in the oil and gas industry. He has worked with several organisations and has a strong understanding of Nigerian territorial waters. He holds qualifications in Navigation and has completed professional training in Fire Prevention and Fighting, Proficiency in Medical Care, First Aid, Oil Tanker Familiarisation, Personal Survival, Personal Safety and Social Responsibility, Global Maritime Distress and Safety System (GMDSS), Lifeboat, ARPA Radar and the International Safety Management (ISM) Code at the Regional Maritime Academy, Accra, Ghana. The original profile identifies him as Operations / Technical Director, responsible for overseeing vessel operations.'],
        ['Joy Ekpemi Yamah', 'Administrative Officer & Executive Assistant', 'Joy Ekpemi Yamah is a graduate of Caleb University, Imota, Lagos, where she obtained a Bachelor of Science degree in International Relations, graduating with Second Class Honours (Upper Division). She began her professional journey with the company during her National Youth Service Corps (NYSC) programme, where she demonstrated dedication, professionalism, and commitment to her responsibilities. Following the successful completion of her service, she was retained by the company and currently serves as an Administrative Officer and Executive Assistant, supporting administrative operations, executive coordination, documentation, communication, and overall organizational efficiency.'],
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
