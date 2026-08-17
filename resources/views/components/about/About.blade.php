<section class="about" id="about">
    <div class="about__wrapper container">
        <div class="about__list">
            @foreach(iblock()->getById(1)->elements as $el)
                <div class="about__list-item">
                    <img src="{{$el->image()?->getFull()}}" alt="">
                </div>
            @endforeach


        </div>
        <div class="about__text">

            <div class="about__text-title">
                <h2>Lite<span>Food</span></h2>
            </div>
               {!! iblock()->getById(1)->description !!}

        </div>
    </div>

</section>
