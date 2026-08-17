<template>
    <div class="form-mb" :class="{ shake: errors }">
        <label v-if="label" class="form-label">{{ label }}:</label>
        <textarea :class="{ 'is-invalid': errors }" class="form-control"
                  :name="name" :value="modelValue" :placeholder="placeholder"
                  @input="updateInput"></textarea>
        <div v-for="error in errors" class="invalid-feedback">
            {{ error }}
        </div>
    </div>
</template>

<script>
export default {
    name: "TextField",
    props: {
        placeholder: null,
        type: {
            type: String,
            default: 'text',
        },
        label: {
            type: String,

        },
        name: String,
        modelValue: [String, Number],
        errors: {
            type: Array,
            default: null,
        }
    },
    methods: {
        updateInput(event) {
            this.$emit('update:modelValue', event.target.value);
        }
    }
}
</script>

<style scoped>

</style>
