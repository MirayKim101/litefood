<template>
    <button :class="['rations__days-day', { active: isActive }]"
            @click="$emit('select')">
           <span class="rations__days-day-title">{{day.day_name_short.toUpperCase()}}</span>
        <span class="rations__days-day-date">{{ day.date_human }}</span>
    </button>
</template>

<script setup>
const props = defineProps({
    day: {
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
