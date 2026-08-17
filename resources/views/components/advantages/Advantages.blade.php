<section class="advantages">
    <div class="advantages__wrapper container">
        <h2 class="advantages__title">
            {{iblock()->getById(2)->title}}
        </h2>

        <div class="advantages__list">

            @foreach( iblock()->getById(2)->elements as $el)
                <div class="advantages__list-item">
                    <div class="advantages__list-item-img">
                        <img src="{{$el->image()?->getFull() ?? asset('/images/no_image.png')}}" alt="">
                    </div>

                    <div class="advantages__list-item-content">
                        <span>{{$el->title}}</span>
                        {!! $el->description !!}
                    </div>


                </div>
            @endforeach
        </div>
    </div>
</section>
