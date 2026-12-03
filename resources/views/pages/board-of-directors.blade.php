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
@endsection
@section('page-scripts')
@stop
@section('inline-scripts')
@stop
