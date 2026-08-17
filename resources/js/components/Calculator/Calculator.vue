<template>

    <div class="calculator__wrapper">
        <div class="calculator__heading">
            <h2 class="calculator__heading-title">
                Узнайте свою дневную норму калорий
            </h2>
            <p class="calculator__heading-subtitle">
                Настройте калькулятор с учетом ваших особенностей и целей
            </p>
        </div>

        <div class="calculator__content">
            <div class="calculator__content-left">
                <div class="calculator__content-left-gender">
                    <h3 class="calculator__content-left-gender-title">
                        Пол
                    </h3>
                    <div class="calculator__content-left-gender-fields">
                        <label v-for="gender in genders" :key="gender.title">
                            <input :value="gender.value" v-model="genderSelected" type="radio" name="gender">
                            {{ gender.title }}
                        </label>

                    </div>
                </div>

                <div class="calculator__content-left-growth">
                    <h3 class="calculator__content-left-growth-title">
                        Рост,см
                    </h3>
                    <input type="number" v-model="growth" placeholder="Введите число*" class="calculator__content-left-growth-input">
                </div>


                <div class="calculator__content-left-activities">
                    <h3 class="calculator__content-left-activities-title">
                        Активность
                    </h3>
                    <div class="calculator__content-left-activities-fields">
                        <label v-for="activity in activities" :key="activity.title">
                            <input name="activity" :value="activity.value" v-model="activitySelected" type="radio">
                            {{ activity.title }}
                        </label>
                    </div>
                </div>
            </div>


            <div class="calculator__content-right">
                <div class="calculator__content-right-age">
                    <h3 class="calculator__content-right-age-title">
                        Возраст
                    </h3>
                    <input v-model="age" type="number" placeholder="Введите число*">
                </div>

                <div class="calculator__content-right-weight">
                    <h3 class="calculator__content-right-weight-title">Вес,кг</h3>
                    <input v-model="weight" type="number" placeholder="Введите число*">
                </div>

                <div class="calculator__content-right-goals">
                    <h3 class="calculator__content-right-goals-title">
                        Цель
                    </h3>

                    <div class="calculator__content-right-goals-fields">
                        <label v-for="goal in goals" :key="goal.title">
                            <input name="goal" :value="goal.value" v-model="goalSelected" type="radio">
                            {{ goal.title }}
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="calculator__footer">
            <div class="calculator__footer-content">
                <h2>
                    Результат
                </h2>

                <span v-if="resultCalories">{{ resultCalories }}кКал/день</span>
            </div>
        </div>
    </div>


</template>

<script setup>
import {ref,computed} from 'vue'

const genderSelected = ref(null)
const age = ref(null)
const growth = ref(null)
const weight = ref(null)
const activitySelected = ref(null)
const goalSelected = ref(null)


const activities = ref([
    {value: 1.2, title: 'Низкая, малоподвижный или сидячий образ жизни'},
    {value: 1.55, title: 'Средняя, МНОго ходьбы или умеренные физические нагрузки'},
    {value: 1.725, title: 'Высокая, занятия Спортом или частые физические нагрузки'},
])
const goals = ref([
    {value: 0.8, title: 'Похудеть срочно (в безопасном режиме для вашего организма - следите за самочувствием)'},
    {value: 0.9, title: 'Снизить вес и похудеть'},
    {value: 1, title: 'Сохранить вес и поддержать форму'},
    {value: 1.1, title: 'Набрать вес и нарастить мышечную массу'}
])
const genders = ref([
    {value: 'man', title: 'Мужской'},
    {value: 'female', title: 'Женский'}

])

const resultCalories = computed(() => {
    if (!genderSelected.value || !age.value || !growth.value || !weight.value || !activitySelected.value || !goalSelected.value) {
        return null;
    }

    const weightNum = Number(weight.value);
    const heightNum = Number(growth.value);
    const ageNum = Number(age.value);
    const activityRatio = Number(activitySelected.value);
    const goalRatio = Number(goalSelected.value);


    let baseBMR;

    if (genderSelected.value === 'man') {
        baseBMR = 10 * weightNum + 6.25 * heightNum - 5 * ageNum + 5;
    } else {
        baseBMR = 10 * weightNum + 6.25 * heightNum - 5 * ageNum - 161;
    }

    const total = baseBMR * activityRatio * goalRatio;
    return Math.round(total);


})

</script>

