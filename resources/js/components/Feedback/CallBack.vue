<template>
    <div class="callback__wrapper container">
        <div class="callback__content">
            <div class="callback__content-heading">
                <h2 class="callback__content-heading-title">
                    Оформи заказ прямо сейчас
                </h2>
                <span class="callback__content-heading-subtitle">
                    Наши консультанты помогут определиться с оптимальной программой питания
                </span>
            </div>
            <div class="feedback__complete" v-if="completed">
                Данные успешно отправлены, наш менеджер свяжется с вами в ближайшее время.
            </div>
            <form v-else @submit.prevent="store" class="callback__content-form">
                <div class="callback__content-form-inputs">
                    <div class="callback__content-form-inputs-fields">
                        <InputField name="name" placeholder="Ваше имя*" v-model="form.name" :errors="errors['name']"/>
                        <PhoneField name="phone" placeholder="+7 (___) ___-__-__*" v-model="form.phone"
                                    :errors="errors['phone']"/>
                        <InputField name="email" placeholder="E-mail" v-model="form.email" :errors="errors['email']"/>
                    </div>
                    <TextField name="message" placeholder="Комментарий" v-model="form.message"
                               :errors="errors['message']"/>
                </div>

                <div class="callback__content-form-info">
                    <div class="callback__content-form-info-privacy">
                        <input v-model="checked" id="callback" name="callback" type="checkbox">
                        <label for="callback">Я согласен на <a :href="personalDataProcessing">обработку персональных данных</a></label>
                    </div>

                    <button :disabled="!checked" class="callback__content-form-info-btn" type="submit">
                        Заказать звонок
                    </button>
                </div>


            </form>


        </div>
    </div>
    <div class="callback__img">
        <img src="/images/callback_img.jpg" alt="">
    </div>
    <div class="loader-frame" v-if="loading">
        <div class="loader"></div>
    </div>
</template>

<script>
import InputField from "../Ui/Form/InputField.vue";
import PhoneField from "../Ui/Form/PhoneField.vue";
import TextField from "../Ui/Form/TextField.vue";
import FeedbackMixin from "../../Share/Mixins/FeedbackMixin";

export default {
    name: "CallBack",
    components: {InputField, PhoneField, TextField},
    mixins: [FeedbackMixin],
    props: {
        personalDataProcessing: null
    },
    data() {
        return {
            name: 'CallBackForm',
            checked: false,
            form: {
                name: null,
                email: null,
                phone: null,
                message: null,
            }
        }
    },
    methods: {}
}
</script>

<style scoped>

</style>
