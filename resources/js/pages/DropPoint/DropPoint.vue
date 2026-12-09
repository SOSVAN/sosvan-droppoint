<template>
    <div class="page">
      <DropPointPanel />
    </div>
</template>

<script lang="ts">
import {defineComponent} from 'vue'
import DropPointPanel from './components/DropPointPanel/DropPointPanel.vue';

export default defineComponent({
    name:"DropPoint",
    components: {
        DropPointPanel
    },
    setup() {

    },
})
</script>
