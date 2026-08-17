<template>
    <div>
        <el-button type="primary" class="mb-6" @click="openCreateDialog">
            Добавить рацион
        </el-button>

        <el-table :data="diets.data" v-loading="loading">
            <el-table-column prop="id" label="ID" width="80" />
            <el-table-column prop="title" label="Заголовок">
                <template #default="{ row }">
                    <span class="cursor-pointer hover:underline" @click="$inertia.visit(route('admin.diets.show', row.id))">
                      {{ row.title }}
                    </span>
                </template>
            </el-table-column>
            <el-table-column prop="sub_title" label="Подзаголовок" />
            <el-table-column prop="is_active" label="Статус" width="120">
                <template #default="{ row }">
                    <el-tag :type="row.is_active ? 'success' : 'danger'">
                        {{ row.is_active ? 'Активен' : 'Неактивен' }}
                    </el-tag>
                </template>
            </el-table-column>
            <el-table-column label="Управление" width="300">
                <template #default="{ row }">
                    <el-button size="small" type="info" @click="$inertia.visit(route('admin.diets.show', row.id))">
                        Открыть
                    </el-button>
                    <el-button size="small" type="primary" @click="editDiet(row)">
                        Изменить
                    </el-button>
                    <v-modal-delete :url="route('admin.diets.delete', row.id)" :refresh="true"/>
                </template>
            </el-table-column>
        </el-table>

        <el-dialog
            :title="dialogTitle"
            v-model="showDialog"
            :close-on-click-modal="false"
            @close="resetForm"
        >
            <el-form :model="dietForm" :rules="rules" ref="dietFormRef" label-width="120px">
                <el-form-item label="Название" prop="title">
                    <el-input v-model="dietForm.title" placeholder="Введите название рациона" />
                </el-form-item>
                <el-form-item label="Описание" prop="sub_title">
                    <el-input
                        v-model="dietForm.sub_title"
                        type="textarea"
                        :rows="3"
                        placeholder="Введите описание рациона"
                    />
                </el-form-item>
                <el-form-item label="Статус" prop="is_active">
                    <el-switch v-model="dietForm.is_active" active-text="Активен" inactive-text="Неактивен" />
                </el-form-item>
                <el-form-item label="Порядок" prop="sort_order">
                    <el-input-number v-model="dietForm.sort_order"/>
                </el-form-item>
            </el-form>

            <template #footer>
        <span class="dialog-footer">
          <el-button @click="showDialog = false">Отмена</el-button>
          <el-button type="primary" @click="submitForm">
            {{ submitButtonText }}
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
    name: "DietIndex",
    layout: MainLayout,
    components: { VModalDelete, MainLayout },

    props: {
        diets: {
            type: Object,
            default: () => ({ data: [] })
        }
    },

    data() {
        return {
            loading: false,
            showDialog: false,
            editingDiet: null,
            dietForm: {
                title: "",
                sub_title: "",
                is_active: true,
                sort_order: 0
            },
            rules: {
                title: [
                    { required: true, message: "Пожалуйста, введите название рациона", trigger: "blur" }
                ],
                sub_title: [
                    { required: true, message: "Пожалуйста, введите описание рациона", trigger: "blur" }
                ]
            }
        };
    },

    computed: {
        dialogTitle() {
            return this.editingDiet ? "Редактирование рациона" : "Создание рациона";
        },
        submitButtonText() {
            return this.editingDiet ? "Обновить" : "Создать";
        }
    },

    methods: {
        openCreateDialog() {
            this.resetForm();
            this.showDialog = true;
        },

        editDiet(diet) {
            this.editingDiet = diet;
            this.dietForm = {
                title: diet.title || "",
                sub_title: diet.sub_title || "",
                is_active: Boolean(diet.is_active),
                sort_order: diet.sort_order || 0,
            };
            this.showDialog = true;
        },

        submitForm() {
            this.$refs.dietFormRef.validate((valid) => {
                if (!valid) return;

                const formData = { ...this.dietForm };

                const options = {
                    onSuccess: () => {
                        this.showDialog = false;
                        this.resetForm();
                    }
                };

                if (this.editingDiet) {
                    this.$inertia.patch(route("admin.diets.update", this.editingDiet.id), formData, options);
                } else {
                    this.$inertia.post(route("admin.diets.store"), formData, options);
                }
            });
        },

        resetForm() {
            this.dietForm = { title: "", sub_title: "", is_active: true, sort_order: 0};
            this.editingDiet = null;
            this.$nextTick(() => {
                if (this.$refs.dietFormRef) {
                    this.$refs.dietFormRef.resetFields();
                }
            });
        }
    }
};
</script>
