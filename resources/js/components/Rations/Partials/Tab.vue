<template>
    <button
        :class="['rations__tabs-tab',{active:isActive}]" @click="$emit('select')">
        <span class="rations__tabs-tab-title">{{ program.title }}</span>
        <span class="rations__tabs-tab-subtitle">{{ program.sub_title }}</span>
    </button>
</template>

<script setup>
const props = defineProps({
    program: {
        type: Object
    },
    isActive: {
        type: Boolean
    }
})

defineEmits(['select'])
</script>

<style lang="scss" scoped>

</style>
