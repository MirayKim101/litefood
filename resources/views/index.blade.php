@extends('layouts.app')
@section('app.content')

    <section class="banner" id="hero">
        <x-slider::slider-component code="banner"/>
    </section>
    <x-about.About/>
    <x-advantages.Advantages/>
    <section class="rations vue_app" id="rations">
        <rations/>
    </section>
    <x-faq.faq/>
{{--    <x-news::last-news-component limit="3"/>--}}

    <section class="callback vue_app" id="callback">
        <call-back
            personal-data-processing="{{ route('page.show', settings('personal-data-processing', default: 1)) }}"
        />
    </section>


@endsection
