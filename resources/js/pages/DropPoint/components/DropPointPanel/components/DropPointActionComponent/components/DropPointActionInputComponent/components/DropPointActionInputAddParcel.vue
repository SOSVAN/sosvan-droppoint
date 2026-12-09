<template>
  <div class="drop-point-action-add-input">
    <i class="fa fa-plus" @click="addInput"/>
    <p>{{ $t('add_shipment') }}</p>
  </div>
</template>

<script lang="ts">
import './dropPointActionInputAddParcel.scss';
import { defineComponent } from 'vue';

export default defineComponent({
  name: 'DropPointActionInputAddParcel',
  emits: ['add-input'],
  setup(_, { emit }) {
    const addInput = () => {
      emit('add-input');
    };

    return { addInput };
  },
});
</script>
