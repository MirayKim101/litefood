<template>
        <div class="rations__dish">
            <div class="rations__dish-img">
                <img :src="product?.first_preview || '/images/no_image.png'" alt="">
            </div>
            <div class="rations__dish-content">
                <h3 class="rations__dish-content-title">
                    {{ product.title }}
                </h3>

                <div class="rations__dish-content-properties">

                    <div class="rations__dish-content-properties-item">

                    <span class="rations__dish-content-properties-item-title">
                        Белки
                    </span>

                        <span class="rations__dish-content-properties-item-dots"></span>


                        <span class="rations__dish-content-properties-item-value">
                        {{ product.proteins }}г
                    </span>
                    </div>

                    <div class="rations__dish-content-properties-item">

                    <span class="rations__dish-content-properties-item-title">
                        Жиры
                    </span>

                        <span class="rations__dish-content-properties-item-dots"></span>


                        <span class="rations__dish-content-properties-item-value">
                        {{ product.fats }}г
                    </span>
                    </div>


                    <div class="rations__dish-content-properties-item">

                    <span class="rations__dish-content-properties-item-title">
                        Углеводы
                    </span>

                        <span class="rations__dish-content-properties-item-dots"></span>


                        <span class="rations__dish-content-properties-item-value">
                        {{ product.carbohydrates }}г
                    </span>
                    </div>

                    <div class="rations__dish-content-properties-item">

                    <span class="rations__dish-content-properties-item-title">
                        Ккал
                    </span>

                        <span class="rations__dish-content-properties-item-dots"></span>


                        <span class="rations__dish-content-properties-item-value">
                        {{ product.kcal }} ккал
                    </span>
                    </div>

                </div>
            </div>
            <a
                @click="$emit('open-modal', product)"
                href="#"
                data-src="#ConsistModal"
                data-auto-focus="false"
                data-fancybox
                class="rations__dish-consist">Состав</a>

        </div>


</template>

<script setup>


const props = defineProps({
    product: {
        type: Object
    }
})
</script>

<style lang="scss" scoped>

</style>
