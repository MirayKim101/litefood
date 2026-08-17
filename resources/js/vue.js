import {createApp, defineAsyncComponent} from 'vue'
import { createPinia } from 'pinia'
const pinia = createPinia()
import directives from "../admin/js/Shared/Directives/directives";
const app = () => createApp({})
const vue_apps = document.querySelectorAll('.vue_app');

vue_apps.forEach(function (el) {
    const vueApp = app();
    // Shop
    vueApp.component('CartComponent', defineAsyncComponent(() => import('./components/Cart/CartComponent.vue')))
    vueApp.component('ProductSorterComponent', defineAsyncComponent(() => import('./components/Shop/ProductSorterComponent.vue')))
    vueApp.component('ProductFilterComponent', defineAsyncComponent(() => import('./components/Shop/ProductFilterComponent.vue')))

    // Personal
    vueApp.component('LoginFormComponent', defineAsyncComponent(() => import('./components/Personal/LoginFormComponent.vue')))
    vueApp.component('RegisterFormComponent', defineAsyncComponent(() => import('./components/Personal/RegisterFormComponent.vue')))


    vueApp.component('QuestionFormComponent', defineAsyncComponent(() => import('./components/Questions/QuestionFormComponent.vue')))
    vueApp.component('ReviewFormComponent', defineAsyncComponent(() => import('./components/Reviews/ReviewFormComponent.vue')))
    vueApp.component('FeedbackFormComponent', defineAsyncComponent(() => import('./components/Feedback/FeedbackFormComponent.vue')))
    vueApp.component('CallBack', defineAsyncComponent(() => import('./components/Feedback/CallBack.vue')))
    vueApp.component('Calculator', defineAsyncComponent(() => import('./components/Calculator/Calculator.vue')))
    vueApp.component('Rations', defineAsyncComponent(() => import('./components/Rations/Rations.vue')))
    vueApp.component('Dish', defineAsyncComponent(() => import('./components/Rations/Partials/Dish.vue')))
    vueApp.component('Total', defineAsyncComponent(() => import('./components/Rations/Partials/Total.vue')))
    vueApp.component('Tab', defineAsyncComponent(() => import('./components/Rations/Partials/Tab.vue')))
    vueApp.component('Tabs', defineAsyncComponent(() => import('./components/Rations/Tabs.vue')))
    vueApp.component('CustomSelect', defineAsyncComponent(() => import('./components/Rations/CustomSelect.vue')))
    vueApp.component('Day', defineAsyncComponent(() => import('./components/Rations/Partials/Day.vue')))
    vueApp.component('Days', defineAsyncComponent(() => import('./components/Rations/Days.vue')))
    vueApp.component('Modal', defineAsyncComponent(() => import('./components/Rations/Modal.vue')))
    vueApp.component('ConsistModal', defineAsyncComponent(() => import('./components/Rations/ConsistModal.vue')))
    vueApp.use(pinia).use(directives).mount(el);
});

document.addEventListener('DOMContentLoaded', function () {

});
