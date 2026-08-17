<template>
    <div class="consist__modal" :id="idModal">
        <div class="consist__modal-img">
            <img :src="product?.first_preview || '/images/test1.jpeg'" alt="">
        </div>

        <div class="consist__modal-content">
            <h3 v-if="product?.title" class="consist__modal-content-title">
                {{ product?.title }}
            </h3>
            <span v-if="product?.kcal" class="consist__modal-content-kcal">{{ product?.kcal }} ккал</span>
            <p v-if="product?.description" class="consist__modal-content-caption">
                {{ product?.description }}

            </p>
        </div>

    </div>
</template>

<script setup>


const props = defineProps({
    idModal: {
        type: String
    },
    product: {
        type: Object
    },
})
</script>

<style lang="scss" scoped>

</style>
