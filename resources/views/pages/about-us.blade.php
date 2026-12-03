@extends('layouts.listing')
@section('content')

@foreach(\App\Support\VinnexEditor::blocks('about') as $section)
@if($section['kind'] === 'builtin')
@switch($section['id'])
@case('hero')
<header>
    <div title="Vinnex Investment Services Limited (VISL) is an indigenous marine, energy &amp; petroleum (E&amp;P) services company incorporated and registered in June 2007 to carry out such businesses but not limited to the under listed. VISL is focused on products and services that have been structured to meet every one of your company’s/shipping needs such as the following:" class="page-header min-vh-75 h-28 position-relative" style="background-image: url(/images/operations/star-elroi-at-sea.webp); background-position: center 55%;" loading="lazy">
        <span class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-white text-center">
                    <h1 class="title text-white" data-vinnex-copy="about_h1_1">{{ \App\Support\VinnexEditor::text('about_h1_1') }}</h1>
                </div>
            </div>
        </div>
    </div>
</header>

@break
@case('breadcrumbs')
<nav class="breadcrumbs" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="/" data-vinnex-copy="about_a_2">{{ \App\Support\VinnexEditor::text('about_a_2') }}</a></li>
        <li class="breadcrumb-item" data-vinnex-copy="about_li_3">{{ \App\Support\VinnexEditor::text('about_li_3') }}</li>
    </ol>
</nav>

@break
@case('profile')
<div style="background-color: #fff;">
    <div class="container">


        <div class="row clearfix ">

            <!--Column-->
            <div class="col-md-8 col-sm-12 col-xs-12 content-column">
                <article class="inner-box">
                    <h2 data-vinnex-copy="about_h2_4">{{ \App\Support\VinnexEditor::text('about_h2_4') }}</h2>
                    <div class="text">
                        <p data-vinnex-copy="about_p_5">{{ \App\Support\VinnexEditor::text('about_p_5') }}</p>
                        <div class="row clearfix">
                            <!--Column-->
                            <div class="col-lg-6 col-md-6 col-xs-12 column">
                                <ul class="styled-list-one">
                                    <li data-vinnex-copy="about_li_6">{{ \App\Support\VinnexEditor::text('about_li_6') }}</li>
                                    <li data-vinnex-copy="about_li_7">{{ \App\Support\VinnexEditor::text('about_li_7') }}</li>
                                </ul>
                            </div>

                            <!--Column-->
                            <div class="col-lg-6 col-md-6 col-xs-12 column">
                                <ul class="styled-list-one">
                                    <li data-vinnex-copy="about_li_8">{{ \App\Support\VinnexEditor::text('about_li_8') }}</li>
                                    <li data-vinnex-copy="about_li_9">{{ \App\Support\VinnexEditor::text('about_li_9') }}</li>
                                </ul>
                            </div>
                        </div>
                        <p data-vinnex-copy="about_p_10">{{ \App\Support\VinnexEditor::text('about_p_10') }}</p>
                    </div>
                </article>
            </div>

            <!--Column-->
            <div class="col-md-4 col-sm-12 col-xs-12 content-column">
                <article class="inner-box">
                    <h2 data-vinnex-copy="about_h2_11">{{ \App\Support\VinnexEditor::text('about_h2_11') }}</h2>
                    <div class="text">
                        <p data-vinnex-copy="about_p_12">{{ \App\Support\VinnexEditor::text('about_p_12') }}</p>
                    </div>
                </article>
            </div>

        </div>
        <div class="row clearfix">

            <!--Column-->
            <div class="col-md-6 col-sm-12 col-xs-12 content-column">
                <article class="inner-box">
                    <h2 data-vinnex-copy="about_h2_13">{{ \App\Support\VinnexEditor::text('about_h2_13') }}</h2>
                    <div class="text">
                        <p data-vinnex-copy="about_p_14">{{ \App\Support\VinnexEditor::text('about_p_14') }}</p>
                    </div>
                </article>
            </div>

            <!--Column-->
            <div class="col-md-6 col-sm-12 col-xs-12 content-column">
                <article class="inner-box">
                    <h2 data-vinnex-copy="about_h2_15">{{ \App\Support\VinnexEditor::text('about_h2_15') }}</h2>
                    <div class="text">
                        <p data-vinnex-copy="about_p_16">{{ \App\Support\VinnexEditor::text('about_p_16') }}</p>
                        <p data-vinnex-copy="about_p_17">{{ \App\Support\VinnexEditor::text('about_p_17') }}</p>
                        <div class="row clearfix">
                            <!--Column-->
                            <div class="col-lg-12 col-md-12 col-xs-12 column">
                                <ul class="styled-list-one">
                                    <li data-vinnex-copy="about_li_18">{{ \App\Support\VinnexEditor::text('about_li_18') }}</li>
                                    <li data-vinnex-copy="about_li_19">{{ \App\Support\VinnexEditor::text('about_li_19') }}</li>
                                    <li data-vinnex-copy="about_li_20">{{ \App\Support\VinnexEditor::text('about_li_20') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

        </div>


        <div class="row clearfix">


            <!--Column-->
            <div class="col-md-6 col-sm-12 col-xs-12 content-column">
                <!--Why Us-->
                <article class="why-us-column style-two">
                    <h2 class="styled-title" data-vinnex-copy="about_h2_21">{{ \App\Support\VinnexEditor::text('about_h2_21') }}</h2>
                    <div class="desc-text">
                        <p data-vinnex-copy="about_p_22">{{ \App\Support\VinnexEditor::text('about_p_22') }}</p>
                    </div>

                    <div class="row clearfix">
                        <!--Column-->
                        <div class="col-lg-8 col-md-12 col-xs-12 column">
                            <ul class="styled-list-one">
                                <li data-vinnex-copy="about_li_23">{{ \App\Support\VinnexEditor::text('about_li_23') }}</li>
                                <li data-vinnex-copy="about_li_24">{{ \App\Support\VinnexEditor::text('about_li_24') }}</li>
                                <li data-vinnex-copy="about_li_25">{{ \App\Support\VinnexEditor::text('about_li_25') }}</li>
                                <li data-vinnex-copy="about_li_26">{{ \App\Support\VinnexEditor::text('about_li_26') }}</li>
                            </ul>
                        </div>

                        <!--Column-->

                    </div>


                </article><!--Why us End-->
            </div>

            <!--Column-->
            <div class="col-md-6 col-sm-12 col-xs-12 content-column">
                <!--Why Us-->
                <article class="why-us-column style-two">
                    <h2 class="styled-title" data-vinnex-copy="about_h2_27">{{ \App\Support\VinnexEditor::text('about_h2_27') }}</h2>
                    <div class="desc-text">
                        <p data-vinnex-copy="about_p_28">{{ \App\Support\VinnexEditor::text('about_p_28') }}</p>
                        <br>
                        Specifically our Policy objective is to:
                    </div>

                    <div class="row clearfix">
                        <!--Column-->
                        <div class="col-lg-8 col-md-12 col-xs-12 column">
                            <ul class="styled-list-one">
                                <li data-vinnex-copy="about_li_29">{{ \App\Support\VinnexEditor::text('about_li_29') }}</li>
                                <li data-vinnex-copy="about_li_30">{{ \App\Support\VinnexEditor::text('about_li_30') }}</li>
                                <li data-vinnex-copy="about_li_31">{{ \App\Support\VinnexEditor::text('about_li_31') }}</li>
                                <li data-vinnex-copy="about_li_32">{{ \App\Support\VinnexEditor::text('about_li_32') }}</li>
                                <li data-vinnex-copy="about_li_33">{{ \App\Support\VinnexEditor::text('about_li_33') }}</li>

                            </ul>
                        </div>

                        <!--Column-->

                    </div>


                </article><!--Why us End-->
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
@section('page-scripts')
@stop
@section('inline-scripts')






@stop
