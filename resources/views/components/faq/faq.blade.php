<section class="faq">
    <div class="faq__wrapper container">
        <h2 class="faq__title">
            {{iblock()->getById(3)->title}}
        </h2>

        <div class="faq__list">

            @foreach(iblock()->getById(3)->elements as $el)
                <div class="faq__list-item">
                    <button class="faq__list-item-header">
                        <h3 class="faq__list-item-header-title">
                            {{ $el->title}}
                        </h3>
                        <svg class="faq__list-item-icon plus" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect y="11" width="24" height="2" fill="#111111"/>
                            <rect x="11" width="2" height="24" fill="#111111"/>
                        </svg>

                        <svg class="faq__list-item-icon minus" xmlns="http://www.w3.org/2000/svg" width="24" height="2" viewBox="0 0 24 2" fill="none">
                            <rect width="24" height="2" fill="#111111"/>
                        </svg>


                    </button>
                    <div class="faq__list-item-content">
                        {!!  $el->description !!}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
