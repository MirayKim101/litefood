<template>
    <div>
        <el-button type="primary" class="mb-6" @click="showCreateTypeDialog = true">
            Добавить тип
        </el-button>

        <el-table :data="diet.data.types" style="width: 100%" row-key="id">

            <el-table-column type="expand">
                <template #default="{ row }">
                    <div class="grid gap-4">
                        <div v-for="week in 4" :key="week" class="p-4 rounded-lg shadow-sm">
                            <strong>Неделя {{ week }}</strong>
                            <div class="grid grid-cols-7 gap-2 mt-2">
                                <div v-for="day in 7"
                                     :key="day"
                                     @click="$inertia.visit(
                                        route('admin.diets.types.schedules.show', {diet: diet.data.id, type:row.id, week: week, day: day})
                                     )"
                                     class="border border-gray-200 p-2 flex flex-col items-center justify-center rounded-md text-sm hover:bg-gray-700 hover:border-gray-500 cursor-pointer transition-colors duration-200"
                                >
                                    <strong>
                                        День {{ day }}
                                    </strong>
                                    <template v-for="schedule in [findSchedule(row.schedules, week, day)]" :key="week + day">
                                        <ul v-if="schedule" class="flex flex-row gap-3 mt-2">
                                            <li v-for="product in schedule.products" :key="product.id">
                                                <img :src="product.first_preview" alt="" class="w-10 h-10 object-cover rounded" />
                                            </li>
                                        </ul>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </el-table-column>

            <el-table-column prop="id" label="ID" width="80"/>
            <el-table-column prop="title" label="Заголовок типа"/>
            <!-- Цена -->
            <el-table-column prop="price_five" label="Цена за 5 дней"/>
            <el-table-column prop="price_seven" label="Цена за 7 дней"/>
            <el-table-column prop="price_twenty" label="Цена за 20 дней"/>
            <el-table-column prop="price_twenty_eight" label="Цена за 28 дней"/>
            <!-- /Цена -->
            <el-table-column prop="is_active" label="Статус" width="120">
                <template #default="{ row }">
                    <el-tag :type="row.is_active ? 'success' : 'danger'">
                        {{ row.is_active ? 'Активен' : 'Неактивен' }}
                    </el-tag>
                </template>
            </el-table-column>

            <el-table-column label="Управление" width="200">
                <template #default="{ row }">
                    <el-button size="small" type="primary" @click="editType(row)">
                        Изменить
                    </el-button>
                    <v-modal-delete
                        :url="route('admin.diets.types.delete', {diet: diet.data.id, type: row.id})"
                        :refresh="true"
                    />
                </template>
            </el-table-column>
        </el-table>

        <el-dialog
            :title="editingType ? 'Редактирование типа' : 'Создание типа'"
            v-model="showCreateTypeDialog"
            :close-on-click-modal="false"
            @close="resetTypeForm"
        >
            <el-form :model="typeForm" ref="typeFormRef" label-width="120px">
                <el-form-item label="Название" prop="title">
                    <el-input v-model="typeForm.title" placeholder="Введите название типа"/>
                </el-form-item>
                <el-form-item label="Статус" prop="is_active">
                    <el-switch v-model="typeForm.is_active" active-text="Активен" inactive-text="Неактивен"/>
                </el-form-item>
                <el-form-item label="Порядок" prop="sort_order">
                    <el-input-number v-model="typeForm.sort_order"/>
                </el-form-item>
                <!-- Цена -->
                <el-form-item label="Цена за 5 дней" prop="price_five">
                    <el-input-number min="0" v-model="typeForm.price_five"/>
                </el-form-item>

                <el-form-item label="Цена за 7 дней" prop="price_seven">
                    <el-input-number min="0" v-model="typeForm.price_seven"/>
                </el-form-item>

                <el-form-item label="Цена за 20 дней" prop="price_twenty">
                    <el-input-number min="0" v-model="typeForm.price_twenty"/>
                </el-form-item>

                <el-form-item label="Цена за 28 дней" prop="price_twenty_eight">
                    <el-input-number min="0" v-model="typeForm.price_twenty_eight"/>
                </el-form-item>
                <!-- /Цена -->
            </el-form>

            <template #footer>
        <span class="dialog-footer">
          <el-button @click="showCreateTypeDialog = false">Отмена</el-button>
          <el-button type="primary" @click="submitTypeForm">
            {{ editingType ? 'Обновить' : 'Создать' }}
          </el-button>
        </span>
            </template>
        </el-dialog>
    </div>
</template>

<script>

import MainLayout from "../../../Layouts/MainLayout.vue";
import VModalDelete from "../../../components/UI/Feedback/VModalDelete.vue";

export default {
    name: "Index",
    layout: MainLayout,
    components: {VModalDelete, MainLayout},
    props: {
        diet: Object,
    },
    data() {
        return {
            showCreateTypeDialog: false,
            editingType: null,
            typeForm: {
                title: '',
                is_active: true,
                sort_order: 0,
                price_five: 0,
                price_seven: 0,
                price_twenty: 0,
                price_twenty_eight: 0,
            }
        };
    },
    methods: {
        editType(type) {
            this.editingType = type;
            this.typeForm = {
                title: type.title || '',
                is_active: Boolean(type.is_active),
                sort_order: type.sort_order || 0,
                price_five: type.price_five || 0,
                price_seven: type.price_seven || 0,
                price_twenty: type.price_twenty || 0,
                price_twenty_eight: type.price_twenty_eight || 0
            };
            this.showCreateTypeDialog = true;
        },

        submitTypeForm() {
            const formData = {
                title: this.typeForm.title,
                is_active: this.typeForm.is_active,
                sort_order: this.typeForm.sort_order,
                price_five: this.typeForm.price_five,
                price_seven: this.typeForm.price_seven,
                price_twenty: this.typeForm.price_twenty,
                price_twenty_eight: this.typeForm.price_twenty_eight
            };

            if (this.editingType) {
                this.$inertia.patch(
                    route('admin.diets.types.update', {diet: this.diet.data.id, type: this.editingType.id}),
                    formData,
                    {
                        onSuccess: () => {
                            this.showCreateTypeDialog = false;
                            this.resetTypeForm();
                        },
                        preserveState: true
                    },
                );
            } else {
                this.$inertia.post(
                    route('admin.diets.types.store', {diet: this.diet.data.id}),
                    formData,
                    {
                        onSuccess: () => {
                            this.showCreateTypeDialog = false;
                            this.resetTypeForm();
                        },
                        preserveState: true
                    }
                );
            }
        },

        resetTypeForm() {
            this.typeForm = {title: '', is_active: true};
            this.editingType = null;
            this.$nextTick(() => {
                if (this.$refs.typeFormRef) {
                    this.$refs.typeFormRef.resetFields();
                }
            });
        },

        findSchedule(schedules, week, day) {
            return schedules.find(s => s.week_number === week && s.day_of_week === day) || null
        }
    }
};
</script>
