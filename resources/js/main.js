import Swiper from 'swiper';
import {Navigation, Pagination, Controller, EffectFade, Autoplay} from 'swiper/modules';

Swiper.use([Navigation, Pagination, Controller, EffectFade, Autoplay]);

import 'jquery-ui';
import "jquery-ui/ui/widgets/mouse";
import "jquery-ui/ui/widgets/slider";
import 'jquery-ui-touch-punch';

import "jquery-ui/themes/base/all.css";

import '@fancyapps/fancybox';
import '@fancyapps/fancybox/dist/jquery.fancybox.css';

//Мобильное меню
document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.querySelector('.header__mobile-buttons-burger');
    const menu = document.querySelector('.header__mobile');
    const menuContent = document.querySelector('.header__mobile-content');

    if (!menu || !menuBtn || !menuContent) return;

    const openMenu = () => {
        menu.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    const closeMenu = () => {
        menu.classList.remove('active');
        document.body.style.overflow = '';
    };

    menuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (menu.classList.contains('active')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.addEventListener('click', (e) => {
        if (
            menu.classList.contains('active') &&
            !menuBtn.contains(e.target) &&
            !menuContent.contains(e.target)
        ) {
            closeMenu();
        }
    });

    const mediaQuery = window.matchMedia('(min-width: 992px)');
    mediaQuery.addEventListener('change', (e) => {
        if (e.matches) {
            closeMenu();
        }
    });

    const links = document.querySelectorAll('.header__mobile-content-nav-list li a')
    links.forEach((el) => {
        el.addEventListener('click', () => {
            closeMenu()
        });
    })
});
//Слайдер баннер
document.addEventListener('DOMContentLoaded', () => {
    const bannerSliderEl = document.querySelector('.banner__slider');
    const bannerSlides = bannerSliderEl?.querySelectorAll('.swiper-slide') || [];

    if (bannerSliderEl && bannerSlides.length) {
        const loopBanner = bannerSlides.length >= 4;

        new Swiper('.banner__slider', {
            slidesPerView: 'auto',
            loop: loopBanner,
            watchOverflow: true,
            spaceBetween: 20,

            navigation: {
                nextEl: '.banner__slider-slide-content-buttons-slider-next',
                prevEl: '.banner__slider-slide-content-buttons-slider-prev',
            },

            pagination: {
                el: '.banner__slider-pagination',
                clickable: true,
            },
        });
    }
});
//Аккордеон вопрос-ответ
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.faq__list-item');

    items.forEach(item => {
        const btn = item.querySelector('.faq__list-item-header');
        const content = item.querySelector('.faq__list-item-content');

        if (!btn || !content) return;

        btn.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');

            items.forEach(otherItem => {
                if (otherItem !== item) {
                    const otherContent = otherItem.querySelector('.faq__list-item-content');
                    if (otherContent) {
                        otherItem.classList.remove('open');
                        otherContent.style.height = otherContent.scrollHeight + 'px';
                        requestAnimationFrame(() => {
                            otherContent.style.height = '0px';
                        });
                    }
                }
            });

            if (isOpen) {
                content.style.height = content.scrollHeight + 'px';
                requestAnimationFrame(() => {
                    content.style.height = '0px';
                });
                item.classList.remove('open');
            } else {
                content.style.height = 'auto';
                const height = content.scrollHeight + 'px';
                content.style.height = '0px';
                requestAnimationFrame(() => {
                    content.style.height = height;
                });
                item.classList.add('open');
            }
        });
    });
});
//Слайдер новостей
document.addEventListener("DOMContentLoaded", () => {
    let swiperInstance = null;
    const breakpoint = window.matchMedia("(max-width: 790px)");

    const enableSwiper = () => {
        swiperInstance = new Swiper(".news__slider", {
            slidesPerView: 1.1,
            spaceBetween: 8,
            pagination: {
                el: ".news__slider-pagination",
                clickable: true,
            },
        });
    };

    const disableSwiper = () => {
        if (swiperInstance) {
            swiperInstance.destroy(true, true);
            swiperInstance = null;
        }
    };

    const checkBreakpoint = () => {
        if (breakpoint.matches) {
            if (!swiperInstance) enableSwiper();
        } else {
            disableSwiper();
        }
    };

    breakpoint.addEventListener("change", checkBreakpoint);
    checkBreakpoint();
});
//Кнопка навверх
document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('toTop');

    const firstSection =
        document.getElementById('hero') ||
        //Атрибут не проставлен для главных секций, но логика на него есть.
        // При желании можно добавить атрибут на секцию за которой хочется следить
        document.querySelector('[data-scroll]') ||
        document.querySelector('main > :first-child') ||
        null;


    const setButtonVisible = (isVisible) => {
        button.hidden = !isVisible;
        button.classList.toggle('is-visible', isVisible);
    }

    const scrollToTop = () => {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({top: 0, behavior: reduceMotion ? 'auto' : 'smooth'});
    }
    button.addEventListener('click', scrollToTop);


    //Наблюдение за первым блоком
    if (firstSection && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            const isFirstSectionInView = entries[0].isIntersecting;
            setButtonVisible(!isFirstSectionInView);
        }, {
            root: null,
            threshold: 0
        });
        observer.observe(firstSection);

        //Фолбек на случай старых бразуеров
    } else if (firstSection) {
        const updateVisibilityFromSection = () => {
            const rect = firstSection.getBoundingClientRect();
            const shouldShow = rect.bottom <= 0;
            setButtonVisible(shouldShow);
        };
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateVisibilityFromSection();
                    ticking = false;
                });
                ticking = true;
            }
        }, {passive: true});
        updateVisibilityFromSection();

    } else {

        const vh = () => window.innerHeight;
        const updateVisibilityFromScroll = () => {
            const shouldShow = (window.scrollY || window.pageYOffset) >= vh();
            setButtonVisible(shouldShow);
        };
        let ticking = false;
        const onScrollOrResize = () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateVisibilityFromScroll();
                    ticking = false;
                });
                ticking = true;
            }
        };
        window.addEventListener('scroll', onScrollOrResize, {passive: true});
        window.addEventListener('resize', onScrollOrResize, {passive: true});
        updateVisibilityFromScroll();
    }
});
//Cookie
document.addEventListener('DOMContentLoaded', ()=> {
    const container = document.querySelector("#cookieee");
    if (!container) return;
    if (!document.cookie.includes("cookieee")) {
        container.classList.add("cookieee-show");
    }
    const applyButton = container.querySelector("#cookieee__apply");
    if (applyButton) {
        applyButton.addEventListener("click", function() {
            container.classList.remove("cookieee-show");
            document.cookie = "cookieee=true; max-age=2592000; path=/";
        });
    }
})












$(function () {
    $(document).on('click', '.time-more, .header_top-time__text, .header_top-time__ico', function () {
        $('.header_top-time__content').toggleClass('active')
    })

    $(document).on('click', '.phone-more', function () {
        $('.header_top-phone__additional').toggleClass('active')
    })

    $(document).on('click', '.footer-phone__more', function () {
        $('.footer-phone__content').toggleClass('active')
    })

    const mainSlider = new Swiper('.main-slider__content', {
        speed: 400,
        loop: true,
        navigation: {
            nextEl: '.main-slider__next',
            prevEl: '.main-slider__perv',
        },
        pagination: {
            el: '.main-slider__pagination',
            type: 'fraction',
        },
    });

    const promotionSlider = new Swiper('.promotion-list', {
        slidesPerView: 2,
        spaceBetween: 40,
        speed: 400,
        loop: true,
        autoplay: {
            delay: 3000,
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 1,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 2,
            }
        }
    });

    const brandsSlider = new Swiper('.brands-list', {
        slidesPerView: 7,
        spaceBetween: 22,
        grid: {
            rows: 2,
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 2,
            },
            576: {
                slidesPerView: 4,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 6,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 7,
            }
        },
    });

    $('.header_middle-login__link').click(function () {
        $('.login-popup').fadeToggle();
    })
})

$(document).ready(function () {
    let page = 1; // текущая страница
    let perPage = 5; // количество блоков на странице
    let totalPages = Math.ceil($('.hit-item').length / perPage); // общее количество страниц
    let totalItems = $('.hit-item').length; // общее количество блоков
    let shownItems = perPage; // количество показанных блоков

    // показать только первые 10 блоков
    $('.hit-item').slice(0, perPage).show();

    // добавить обработчик события click на кнопку "Показать еще"
    $('.hit-list__more').click(function () {
        // проверить, не достигнут ли конец списка блоков
        if (page < totalPages) {
            // скрыть все блоки на текущей странице
            $('.hit-item').slice(page * perPage, (page + 1) * perPage).hide();
            // увеличить номер текущей страницы
            page++;
            // показать следующую страницу блоков
            $('.hit-item').slice(page * perPage - perPage, page * perPage).show();
            // обновить количество показанных блоков
            shownItems += perPage;
            // проверить, не нужно ли спрятать кнопку "Показать еще"
            if (shownItems >= totalItems) {
                $('.hit-list__more').hide();
            }
        }
    });
});

// $(function () {
//     $('main').css('padding-top', `${$('header').height()}px`)
//     $(window).resize(function () {
//         $('main').css('padding-top', `${$('header').height()}px`)
//     })
// })

$(document).ready(function () {
    $('.mobile-menu__item').click(function (event) {
        if ($(this).hasClass('fake-current')) {
            $(".mobile-menu__item").removeClass('hide-current');
            $(".mobile-menu__item").removeClass('fake-current');
        } else {
            $(".mobile-menu__item").removeClass('fake-current');
            $(".mobile-menu__item").addClass('hide-current');
            $(this).addClass('fake-current');
            $(this).removeClass('hide-current');
        }
    });

    $('.catalog-menu__close, .modal-menu__close').click(function (event) {
        $(".mobile-menu__item").removeClass('hide-current');
        $(".mobile-menu__item").removeClass('fake-current');
    });
});

$(document).ready(function () {
    $('.menu-catalog, .catalog-menu__close').click(function (event) {
        $('.catalog-menu').toggleClass('show');
        $('.modal-menu').removeClass('show');
        if ($('.catalog-menu').hasClass('show')) {
            $('html').addClass('lock')
        } else {
            $('html').removeClass('lock')
        }
    });
    $('.menu-list, .modal-menu__close').click(function (event) {
        $('.modal-menu').toggleClass('show');
        $('.catalog-menu').removeClass('show');
        if ($('.modal-menu').hasClass('show')) {
            $('html').addClass('lock')
        } else {
            $('html').removeClass('lock')
        }
    });
});

$(function () {
    $('.header-burger, .burger-menu__close').click(function (event) {
        $('.header-burger, .burger-menu').toggleClass('active');
        $('html').toggleClass('lock')
    });
    $('.burger-menu__shadow').click(function (event) {
        $('.burger-menu').removeClass('active');
        $('html').removeClass('lock');
        $('.header-burger').removeClass('active');
    });
})

$(function () {
    $('.sub-menu__arrow').click(function () {
        $(this).toggleClass('active')
        $(this).siblings('.sub-menu').slideToggle();
    })
})

$(function () {
    $('.header-search__item').click(function () {
        $('.header-search__popup').fadeToggle();
    })
})

$(function () {
    const productSliderMain = new Swiper('.product-slider_main', {
        speed: 400,
        spaceBetween: 15,
        loop: true,
        loopedSlides: 4,
        // navigation: {
        //     nextEl: '.main-slider__next',
        //     prevEl: '.main-slider__perv',
        // },
    });

    const productSliderNav = new Swiper('.product-slider_navigate', {
        slidesPerView: 4,
        spaceBetween: 24,
        speed: 400,
        touchRatio: 0.2,
        slideToClickedSlide: true,
        loop: true,
        loopedSlides: 4,
        navigation: {
            nextEl: '.product-next',
            prevEl: '.product-prev',
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 3,
            },
            576: {
                slidesPerView: 4,
            }
        }
    });

    productSliderMain.controller.control = productSliderNav;
    productSliderNav.controller.control = productSliderMain;
})

$(function () {
    const similarSlider = new Swiper('.product-similar__slider', {
        slidesPerView: 5,
        spaceBetween: 14,
        speed: 400,
        loop: true,
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 4,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 5,
            }
        }
    });

    const watchedSlider = new Swiper('.product-watched__slider', {
        slidesPerView: 5,
        spaceBetween: 14,
        speed: 400,
        loop: true,
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 4,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 5,
            }
        }
    });
})

$(function () {
    $('.product-tabs__item:first-child').addClass('active')
    $('.product-description').addClass('active')
    $('.product-tabs__item').click(function () {
        $('.product-tabs__item').removeClass('active');
        $('.product-tabs__content').removeClass('active');
        $(this).addClass('active');
        $(`.product-tabs__content[data-tab="${this.dataset.tab}"]`).addClass('active');
    });
})





