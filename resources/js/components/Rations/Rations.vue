<template>
    <div class="rations__wrapper container">
        <h2 class="rations__title">
            Рационы
        </h2>

        <div class="rations__content">
            <Tabs/>
            <div class="rations__content-info">
                <CustomSelect :active-program="activeProgram"/>

                <a href="#" data-src="#calculator" data-auto-focus="false" data-fancybox
                   class="rations__content-info-calculator">
                    Калькулятор калорий
                </a>
            </div>
            <div class="rations__content-meals">
                <div class="rations__content-meals-top">
                    <div class="rations__content-meals-top-week">
                        <Days :current-week-days="currentWeekDays"/>
                    </div>

                    <button @click="store.setNextWeek()" class="rations__content-meals-top-next">
                        Следующая неделя
                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                            <path
                                d="M4.55172 6.0618L5.27586 5.19663L6 6.0618L5.27586 6.92697L4.55172 6.0618ZM1.44828 0.5L5.27586 5.19663L3.82759 6.92697L0 2.23034L1.44828 0.5ZM5.27586 6.92697L1.44828 11.5L0 9.76966L3.82759 5.07303L5.27586 6.92697Z"
                                fill="white"/>
                        </svg>
                    </button>
                </div>


                <div class="rations__content-meals-body">
                    <transition-group v-if="!isMobile" name="dish" tag="div" class="rations__content-meals-body-list">
                        <Dish
                            @open-modal="openModalWithProduct"
                            :product="product"
                            v-for="(product, index) in currentDay?.products || []"
                            :key="index"/>

                        <Total
                            :products="currentDay.products"
                            v-if="currentDay?.products?.length > 0"/>
                    </transition-group>

                    <div  v-else class="rations__content-meals-body-slider">
                        <swiper
                            :loop="currentDay?.products?.length >= 4"
                            :spaceBetween="12"
                            class="rations__slider">
                            <swiper-slide
                                v-for="(product, index) in currentDay?.products || []"
                                :key="index">
                                <Dish
                                    @open-modal="openModalWithProduct"
                                    :product="product"
                                />
                            </swiper-slide>
                        </swiper>

                        <Total
                            :products="currentDay.products"
                            v-if="currentDay?.products?.length > 0"/>
                    </div>

                </div>
            </div>
        </div>

        <a href="#" v-if="!isMobile" class="rations__btn" data-src="#rationsModal" data-auto-focus="false" data-fancybox>Заказать</a>
    </div>
    <ConsistModal
        :product="selectedProduct"
        style="display: none"
        idModal="ConsistModal"/>
</template>

<script setup>
import {ref, onMounted, computed, onBeforeUnmount} from 'vue'
import {useRationsStore} from '../../Stores/rations.js'
import Dish from "@/components/Rations/Partials/Dish.vue";
import Total from "@/components/Rations/Partials/Total.vue";
import Tabs from "@/components/Rations/Tabs.vue";
import CustomSelect from "@/components/Rations/CustomSelect.vue";
import Days from "@/components/Rations/Days.vue";
import ConsistModal from "@/components/Rations/ConsistModal.vue";
import {Swiper, SwiperSlide} from "swiper/vue";

const store = useRationsStore()
const isMobile = ref(false)




function updateIsMobile() {
    isMobile.value = window.matchMedia('(max-width: 576px)').matches
}

const selectedProduct = ref(null)

function openModalWithProduct(product) {
    selectedProduct.value = product
}

const activeProgram = computed(() =>
    store.rations?.find(p => p.id === store.selectedProgramId)
)

const activeType = computed(() =>
    activeProgram.value?.types?.find(t => t.id === store.selectedTypeId)
)

const activeCalendar = computed(() => activeType.value?.calendar ?? [])

const currentWeek = computed(() =>
    activeCalendar.value.find(w => w.week_number === store.selectedWeek)
)

const currentWeekDays = computed(() => currentWeek.value?.days || [])

const currentDay = computed(() =>
    currentWeek.value?.days?.find(day => day.day_of_week === store.selectedDayOfWeek)
)
onMounted(() => {
    store.getRations()


    updateIsMobile()

    window.addEventListener('resize', updateIsMobile)
})

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateIsMobile)
})


</script>


