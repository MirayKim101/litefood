<template>

    <div class="rations__modal">
        <h2 class="rations__modal-title">
            Оформление заказа Пакет «{{ currentProgramTitle }}»
        </h2>
        <div class="" v-if="completed">
            Данные успешно отправлены, наш менеджер свяжется с вами в ближайшее время.
        </div>
        <form v-else @submit.prevent="store" class="rations__modal-form">
            <div class="rations__modal-form-top">
                <InputField placeholder="Имя и фамилия" name="name" label="Имя*" v-model="form.name"
                            :errors="errors['name']"/>
                <PhoneField placeholder="+7(999) 999-99-99" name="phone" label="Телефон*" v-model="form.phone"
                            :errors="errors['phone']"/>

            </div>
            <div class="rations__modal-form-body">
                <div class="rations__modal-form-body-top">
                     <span class="rations__modal-form-body-top-title">
                         Количество блюд в день
                     </span>
                    <div class="rations__modal-form-body-top-fields">

                        <label v-if="currentProgramTitle !== 'Атлет'">
                            <input
                                value="Трехразовое питание"
                                v-model="form.selectedModalType"
                                type="radio">
                            3 разовое
                        </label>
                        <label>
                            <input
                                value="Пятиразовое питание"
                                v-model="form.selectedModalType"
                                type="radio">
                            5 разовое

                        </label>

                    </div>
                </div>
                <div class="rations__modal-form-body-bottom">
                     <span class="rations__modal-form-body-bottom-title">
                         Количество дней
                     </span>
                    <div class="rations__modal-form-body-bottom-fields">
                        <label>
                            5 дней
                            <input type="radio" value="5" v-model="form.selectedModalDays">
                            ({{ currentPrices?.price_five ?? '-' }} руб.)
                        </label>

                        <label>
                            7 дней
                            <input type="radio" value="7" v-model="form.selectedModalDays">
                            ({{ currentPrices?.price_seven ?? '-'}} руб.)
                        </label>

                        <label>
                            20 дней
                            <input type="radio" value="20" v-model="form.selectedModalDays">
                            ({{ currentPrices?.price_twenty ?? '-'}} руб.)
                        </label>

                        <label>
                            28 дней
                            <input type="radio" value="28" v-model="form.selectedModalDays">
                            ({{ currentPrices?.price_twenty_eight ?? '-' }} руб.)
                        </label>
                    </div>
                </div>
            </div>
            <div class="rations__modal-form-footer">
                <InputField placeholder="Адрес доставки" name="address" label="Адрес*" v-model="form.address"
                            :errors="errors['address']"/>
            </div>
            <div class="rations__modal-form-licenses">
                <input v-model="allow" id="checkbox" type="checkbox">
                <label for="checkbox">
                    Я согласен на <a :href="privacyPolicyLink">обработку персональных данных</a>
                </label>
            </div>

            <button :disabled="!allow" class="rations__modal-form-btn" type="submit">
                Заказать
            </button>
        </form>
    </div>
    <div class="loader-frame" v-if="loading">
        <div class="loader"></div>
    </div>
</template>

<script>
import {useRationsStore} from "@/Stores/rations.js";
import InputField from "../Ui/Form/InputField.vue";
import PhoneField from "../Ui/Form/PhoneField.vue";
import FeedbackMixin from "../../Share/Mixins/FeedbackMixin";

export default {
    name: "Modal",
    components: {InputField, PhoneField},
    mixins: [FeedbackMixin],
    props: {
        privacyPolicyLink: null,
    },
    data() {
        return {
            name: 'rationsOrder',
            form: {
                name: null,
                phone: null,
                address: null,
                programTitle: '',
                selectedModalType: 'Трехразовое питание',
                selectedModalDays: null,
            },
            allow: false,

        }
    },
    methods: {},
    computed: {
        rationsStore() {
            return useRationsStore();
        },

        currentProgramTitle() {
            const selectedId = this.rationsStore.selectedProgramId;
            const program = this.rationsStore.rations?.find(p => p.id === selectedId);
            return program?.title || "";
        },

        currentPrices() {
            const program = this.rationsStore.rations?.find(
                p => p.title === this.currentProgramTitle
            )
            const types = program?.types || []

            const selectedType =
                types.find(t => t.title === this.form.selectedModalType) || types[0]

            this.form.selectedModalType = selectedType?.title || ''

            return selectedType?.prices || {}
        }
    },

    watch: {
        currentProgramTitle(newVal) {
            this.form.programTitle = newVal;
        }
    }

}
</script>

<style scoped>

</style>
