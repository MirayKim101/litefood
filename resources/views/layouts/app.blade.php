<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="canonical" href="{{ url()->current() }}"/>
    <link rel="icon" type="image/x-icon" href="{{ asset('/' . settings('favicon', default: 'default-favicon.ico')) }}">
    @if(seo()->metaData()->getDescription())
        <meta name="description" content="{{ seo()->metaData()->getDescription() }}">
    @endif
    @if(seo()->metaData()->getKeywords())
        <meta name="keywords" content="{{ seo()->metaData()->getKeywords() }}">
    @endif
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <title>{{ seo()->metaData()->getTitle() ?? config('app.name') }}</title>
    {!! settings('counters') !!}
</head>
<body>
<div class="wrapper{{ !Route::is('index') ? ' page-content':'' }}" id="wrapper">
    <x-header.Header/>
    <main class="content">
        @yield('app.content')
    </main>

    <x-footer.Footer/>

    <div id="feedback-popup" style="display: none;" class="vue_app">
        <feedback-form-component
            privacy-policy-link="{{ route('page.show', settings('policy_page', default: 1)) }}"></feedback-form-component>
    </div>

    <div class="vue_app calculator" id="calculator" style="display: none;">
        <calculator/>
    </div>

    <div class="vue_app rations__modal" id="rationsModal" style="display: none;">
        <modal
            privacy-policy-link="{{ route('page.show', settings('personal-data-processing', default: 1)) }}"
        />
    </div>

    <div id="cookieee">
        <p>Мы используем cookie-файлы для наилучшего представления нашего сайта. Продолжая использовать этот сайт, вы
            соглашаетесь c
            <a href="{{ route('page.show', settings('policy_page', default: 1)) }}">политикой конфиденциальности.
            </a></p>
        <button id="cookieee__apply">Принять</button>
    </div>

    <button id="toTop" aria-label="Прокрутить вверх" hidden>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path
                d="M5.69209 15.7099C5.59991 15.802 5.49049 15.875 5.37009 15.9247C5.24969 15.9745 5.12067 16.0001 4.99039 16C4.86011 15.9999 4.73112 15.9741 4.61079 15.9242C4.49046 15.8742 4.38115 15.8011 4.28909 15.7089C4.19704 15.6167 4.12404 15.5073 4.07427 15.3869C4.0245 15.2665 3.99893 15.1375 3.99902 15.0072C3.99912 14.8769 4.02487 14.7479 4.07481 14.6276C4.12475 14.5073 4.19791 14.398 4.29009 14.3059L11.3001 7.2909C11.4858 7.10527 11.7375 7.00098 12.0001 7.00098C12.2626 7.00098 12.5144 7.10527 12.7001 7.2909L19.7101 14.3059C19.8808 14.4948 19.9725 14.7421 19.9661 14.9966C19.9597 15.2512 19.8558 15.4935 19.6758 15.6736C19.4958 15.8538 19.2535 15.9578 18.999 15.9644C18.7445 15.971 18.4971 15.8795 18.3081 15.7089L12.0001 9.39491L5.69209 15.7099Z"
                fill="#808080"/>
        </svg>
    </button>

</div>
</body>
</html>
