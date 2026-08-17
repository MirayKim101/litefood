@if($news->count() > 0)
    <section class="news">
        <div class="news__wrapper container">
            <h2 class="news__title">
                Новости
            </h2>

            <div class="news__slider swiper">
                <div class="swiper-wrapper news__slider-list">
                    @foreach($news as $item)
                        <a href="{{ route('news.show', $item->alias) }}" class="news__slider-slide swiper-slide">
                            @if($item->image())
                                <div class="news__slider-slide-img">
                                    <img src="{{ asset($item->image()?->getPreview())  ?? asset('/images/no_image.png') }}" alt="">
                                </div>
                            @endif
                            <div class="news__slider-slide-content">
                            <span class="news__slider-slide-content-date">
                                 {{ $item->publication_date->format('d.m.Y') }}
                            </span>

                                <div class="news__slider-slide-content-text">
                                    <h3 class="news__slider-slide-content-text-title">
                                        {{ $item->title }}
                                    </h3>

                                    {!! $item->text !!}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="news__slider-pagination"></div>
            </div>
        </div>
    </section>
@endif

