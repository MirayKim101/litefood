<template>
    <div class="rations__tabs">
        <Tab
            v-for="program in programs"
            :key="program.id"
            :program="program"
            :is-active=" program.id === selectedProgramId"
            @select="store.setProgram(program.id)"
        />

    </div>
</template>

<script setup>
import {computed} from 'vue'
import {useRationsStore} from '../../Stores/rations.js'

import Tab from "@/components/Rations/Partials/Tab.vue";


const store = useRationsStore()

const programs = computed(() => store.rations || [])
const selectedProgramId = computed(() => store.selectedProgramId)
</script>

<style lang="scss" scoped>

</style>
