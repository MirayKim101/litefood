import {defineStore} from 'pinia'

export const useRationsStore = defineStore('rations', {
    state: () => ({
        rations: null,
        selectedProgramId: null,
        selectedTypeId: null,
        selectedWeek: 1,
        selectedDayOfWeek: 1,

        prices: null,

    }),

    actions: {
        async getRations() {
            if (this.rations) return
            try {
                const {data} = await axios.get('/diets')
                this.rations = data

                this.prices = data.map(program => ({
                    title: program.title,
                    types: program.types.map(type => ({
                        title: type.title,
                        prices: type.prices
                    }))
                }))

                const firstProgram = data?.[0]

                const fiveMeal = firstProgram?.types?.find(t => t.title === 'Пятиразовое питание')
                const fallbackType = firstProgram?.types?.[0]

                this.selectedProgramId = firstProgram?.id || null
                this.selectedTypeId = fiveMeal?.id || fallbackType?.id || null
                this.selectedWeek = 1
                this.selectedDayOfWeek = 1


                console.log(data)

            } catch (e) {
                console.error('Ошибка в getRations', e)
            }
        },


        setProgram(id) {
            this.selectedProgramId = id

            const program = this.rations?.find(p => p.id === id)

            const fiveMeal = program?.types?.find(t => t.title === 'Пятиразовое питание')
            const fallbackType = program?.types?.[0]

            this.selectedTypeId = fiveMeal?.id || fallbackType?.id || null

            this.selectedWeek = 1
            this.selectedDayOfWeek = 1


        },



        setDayOfWeek(n) {
            this.selectedDayOfWeek = n
        },
        setNextWeek() {
            if (this.selectedWeek < 4) {
                this.selectedWeek++
                this.selectedDayOfWeek = 1
            }
        }, // setPrevWeek() {
        //     if (this.selectedWeek > 1) {
        //         this.selectedWeek--
        //         this.selectedDayOfWeek = 1
        //     }
        // }
    }
})
