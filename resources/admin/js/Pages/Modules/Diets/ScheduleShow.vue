<template>
    <div class="space-y-6">
        <draggable v-model="selectedProducts" item-key="id" class="flex flex-wrap gap-4 cursor-grab">
            <template #item="{ element, index }">
                <el-card shadow="hover" class="relative p-2 w-[250px]">
                    <el-button
                        circle
                        size="small"
                        class="absolute top-2 right-2"
                        @click="removeProduct(index)"
                    >✕</el-button>

                    <el-select
                        v-model="element.id"
                        placeholder="Выберите продукт"
                        filterable
                        clearable
                        class="w-full mt-4"
                        @change="onProductSelect(element)"
                    >
                        <el-option v-for="product in allProducts.data" :key="product.id" :label="product.title" :value="product.id">
                            <div class="flex flex-row items-center gap-2">
                                <img :src="product.first_preview" alt="" class="w-6 h-6 object-cover rounded" />
                                <span>{{ product.title }}</span>
                            </div>
                        </el-option>
                    </el-select>

                    <!-- превью продукта -->
                    <div v-if="element.id" class="flex items-center gap-4 mt-4">
                        <img :src="element.first_preview" alt="" class="w-16 h-16 object-cover rounded" />
                        <div>
                            <div class="font-semibold break-words">{{ element.title }}</div>
                            <div class="text-sm text-gray-500">Белки: {{ element.proteins }}</div>
                            <div class="text-sm text-gray-500">Жиры: {{ element.fats }}</div>
                            <div class="text-sm text-gray-500">Углеводы: {{ element.carbohydrates }}</div>
                            <div class="text-sm text-gray-500">Ккал: {{ element.kcal }}</div>
                        </div>
                    </div>
                </el-card>
            </template>
        </draggable>

        <div class="flex justify-between items-center">
            <el-button type="primary" @click="addProduct">Добавить продукт</el-button>
        </div>

        <el-divider />

        <div class="flex justify-end">
            <el-button type="success" size="large" @click="submitProducts">Сохранить</el-button>
        </div>
    </div>
</template>

<script>
import MainLayout from "../../../Layouts/MainLayout.vue";
import draggable from "vuedraggable";

export default {
    layout: MainLayout,
    components: { draggable },
    props: {
        schedule: Object,
        allProducts: Object,
    },
    data() {
        return {
            selectedProducts: [],
        };
    },
    created() {
        if (this.schedule.data.products) {
            this.selectedProducts = this.schedule.data.products
        }
    },
    methods: {
        addProduct() {
            this.selectedProducts.push({ id: null, sort_order: 0 });
        },
        removeProduct(index) {
            this.selectedProducts.splice(index, 1);
        },
        onProductSelect(element) {
            const product = this.allProducts.data.find(p => p.id === element.id);
            if (product) {
                Object.assign(element, { ...product });
            }
        },
        submitProducts() {
            const payload = {
                week_number: this.schedule.data.week_number,
                day_of_week: this.schedule.data.day_of_week,
                products: this.selectedProducts
                    .filter((p) => p.id !== null)
                    .map((p, i) => ({
                        ...p,
                        sort_order: i,
                    })),
            };

            this.$inertia.patch(
                route("admin.diets.types.schedules.products.update", {
                    diet: this.schedule.data.diet_id,
                    type: this.schedule.data.diet_type_id,
                }),
                payload
            );
        },
    },
};
</script>
