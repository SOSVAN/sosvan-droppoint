<template>
  <span ref="trigger"></span>
  <MoonLoader :isLoading="isLoading" />
</template>
<script lang="ts">
import { computed, defineComponent, onMounted, onUnmounted, ref } from 'vue';
import MoonLoader from '../../MoonLoader/MoonLoader.vue';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'MobileLoader',
  components: {
    MoonLoader,
  },
  props: {
    options: {
      type: Object,
      default: {
        root: null,
        threshold: '0',
      },
    },
    action: {
      type: String,
      required: true,
    },
    filterData: {
      type: Object,
    },
    pagesLength: {
      type: Number,
      required: true,
    },
    isLoading: {
      type: Boolean,
    },
    currentPage: {
      type: Number,
      required: true,
    },
    currentPageAction: {
      type: String,
      required: true,
    },
  },
  setup(props) {
    const store = useStore();
    const trigger = ref(null);
    let observer = null;

    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });

    const handleScroll = async () => {
      if (props.currentPage < props.pagesLength) {
        await store.dispatch(props.currentPageAction, props.currentPage + 1);
        await store.dispatch(props.action, {
          page: props.currentPage,
          filter: { ...props.filterData },
        });
      }
    };

    const handleIntersect = (entry) => {
      if (entry.isIntersecting) {
        handleScroll();
      }
    };
    onMounted(() => {
      if (isMobileDevice.value) {
        observer = new IntersectionObserver((entries) => {
          handleIntersect(entries[0]);
        }, props.options);
        observer.observe(trigger.value);
      }
    });
    onUnmounted(() => {
      if (isMobileDevice.value) {
        observer.disconnect();
      }
    });

    return {
      trigger,
    };
  },
});
</script>
