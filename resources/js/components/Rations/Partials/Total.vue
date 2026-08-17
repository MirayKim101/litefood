<template>

    <div class="rations__total">
        <h2 class="rations__total-title">
            ИТОГО
        </h2>
        <div class="rations__total-properties">
            <div class="rations__total-properties-item">
                <span class="rations__total-properties-item-title">
                    Белки
                </span>

                <span class="rations__total-properties-item-dots"></span>

                <span class="rations__total-properties-item-value">
                      {{ totalNutrition.proteins.toFixed(1) }} г
                </span>
            </div>


            <div class="rations__total-properties-item">
                <span class="rations__total-properties-item-title">
                    Жиры
                </span>

                <span class="rations__total-properties-item-dots"></span>

                <span class="rations__total-properties-item-value">
                      {{ totalNutrition.fats.toFixed(1) }} г

                </span>
            </div>

            <div class="rations__total-properties-item">
                <span class="rations__total-properties-item-title">
                    Углеводы
                </span>

                <span class="rations__total-properties-item-dots"></span>

                <span class="rations__total-properties-item-value">
                        {{ totalNutrition.carbohydrates.toFixed(1) }} г

                </span>
            </div>

            <div class="rations__total-properties-item">
                <span class="rations__total-properties-item-title">
                    Ккал
                </span>

                <span class="rations__total-properties-item-dots"></span>

                <span class="rations__total-properties-item-value">
                       {{ totalNutrition.kcal.toFixed(1) }} г
                </span>
            </div>

        </div>

        <a href="#" v-if="isMobile"  class="rations__btn" data-src="#rationsModal" data-auto-focus="false" data-fancybox>Заказать</a>

    </div>

</template>

<script setup>
import {ref, computed, onMounted, onBeforeUnmount} from "vue";



const isMobile = ref(false)
function updateIsMobile() {
    isMobile.value = window.matchMedia('(max-width: 576px)').matches
}



const props = defineProps({
    products: {
        type: Array
    }
})

function parseValue(raw) {
    if (!raw) return 0
    return raw
        .split('/')
        .map(str => parseFloat(str.replace(',', '.')) || 0)
        .reduce((sum, val) => sum + val, 0)
}


const totalNutrition = computed(() => {
    let proteins = 0
    let fats = 0
    let carbohydrates = 0
    let kcal = 0

    for (const product of props.products) {
        proteins += parseValue(product.proteins)
        fats += parseValue(product.fats)
        carbohydrates += parseValue(product.carbohydrates)
        kcal += parseValue(product.kcal)
    }

    return { proteins, fats, carbohydrates, kcal }
})



onMounted(() => {

    updateIsMobile()
    window.addEventListener('resize', updateIsMobile)
})

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateIsMobile)
})

</script>

<style lang="scss" scoped>

</style>
