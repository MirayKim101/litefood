<template>
    <div class="rations__days">
        <Day
            v-for="day in currentWeekDays"
            :key="day.day_of_week"
            :day="day"
            :is-active="day.day_of_week === store.selectedDayOfWeek"
            @select="store.setDayOfWeek(day.day_of_week)"

        />

    </div>
</template>

<script setup>
import Day from "@/components/Rations/Partials/Day.vue";
import { useRationsStore } from '@/Stores/rations'

const props = defineProps({
    currentWeekDays: {
        type: Array,
    }
})


const store = useRationsStore()
</script>

<style lang="scss" scoped>

</style>
