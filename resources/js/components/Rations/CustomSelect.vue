<template>
    <div class="rations__select">
        <button class="rations__select-header" @click="toggleOpen">
            <span class="rations__select-header-title">{{ selectedType?.title }}</span>

            <svg class="rations__select-header-icon"
                 :class="{ open: isOpen }"

                 xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                <path
                    d="M9.4382 10.5517L10.3034 11.2759L9.4382 12L8.57303 11.2759L9.4382 10.5517ZM15 7.44828L10.3034 11.2759L8.57303 9.82759L13.2697 6L15 7.44828ZM8.57303 11.2759L4 7.44828L5.73034 6L10.427 9.82759L8.57303 11.2759Z"
                    fill="#161616"/>
            </svg>
        </button>
        <transition name="dropdown">
            <ul v-if="isOpen" class="rations__select-list">
                <li
                    v-for="type in otherTypes"
                    :key="type.id"
                    @click="selectType(type.id)"
                >
                    {{ type.title }}
                </li>
            </ul>
        </transition>
    </div>

</template>

<script setup>
import {ref, computed} from 'vue'
import {useRationsStore} from '../../Stores/rations.js'

const props = defineProps({
    activeProgram: {
        type: Object
    }
})

const store = useRationsStore()


const isOpen = ref(false)

const toggleOpen = () => {
    isOpen.value = !isOpen.value
}

const selectedType = computed(() =>
    props.activeProgram?.types?.find(t => t.id === store.selectedTypeId)
)


const otherTypes = computed(() =>
    (props.activeProgram?.types ?? []).filter(t => t.id !== store.selectedTypeId )
)



const selectType = (id) => {
    store.selectedTypeId = id
    store.selectedWeek = 1
    store.selectedDayOfWeek = 1
    isOpen.value = false
}
</script>

<style lang="scss" scoped>

</style>
