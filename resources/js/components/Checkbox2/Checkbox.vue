<template>
    <label id="checkbox" class="checkbox-label">
        <input
            type="checkbox"
            @change="handleChange"
            v-model="modelValue"
            :id="id"
        />
        {{ title }}
    </label>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import './styles.scss';

export default defineComponent({
    name: 'CheckboxComponent',
    props: {
        modelValue: {
            type: Boolean,
            required: false,
        },
        id: {
            type: String,
        },
        title: {
            type: String,
        },
    },
    emits: ['update:modelValue'],
    methods: {
        handleChange() {
            this.$emit('update:modelValue', !this.modelValue);
        },
    },
});
</script>
