<div class="banner__wrapper container">
    <div class="banner__slider swiper">
        <div class="swiper-wrapper">
            @foreach($slides as $slide)
                <div class="swiper-slide banner__slider-slide">
                    <div class="banner__slider-slide-content">
                        <h2 class="banner__slider-slide-content-title">
                            {{$slide->title}}
                            <span>{{$slide->props['subtitle']}}</span>
                        </h2>

                        <div class="banner__slider-slide-content-buttons">
                            <div class="banner__slider-slide-content-buttons-cta">
                                <a href="#callback">
                                    Получить консультацию
                                </a>
                            </div>
                            <div class="banner__slider-slide-content-buttons-slider">
                                <button class="banner__slider-slide-content-buttons-slider-prev">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="21" viewBox="0 0 15 21"
                                    >
                                        <path
                                            d="M14.3184 18.3985L5.68643 10.5L14.3184 2.60154L11.4752 0L0.000177383 10.5L11.4752 21L14.3184 18.3985Z"
                                        />
                                    </svg>
                                </button>
                                <button class="banner__slider-slide-content-buttons-slider-next">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="21" viewBox="0 0 15 21"
                                    >
                                        <path
                                            d="M0 2.60154L8.63193 10.5L0 18.3985L2.84313 21L14.3182 10.5L2.84313 0L0 2.60154Z"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="banner__slider-slide-img">
                        <img src="{{$slide->image()?->getFull()}}" alt="">
                    </div>
                </div>
            @endforeach
        </div>
        @if($slides->count() > 1)
            <div class="banner__slider-pagination"></div>
        @endif
    </div>
</div>
