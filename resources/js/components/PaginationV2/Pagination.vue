<template>
  <div class="pagination-buttons-wrapper">
    <button rel="prev" type="button" @click="prevPage" :disabled="!links.prev">
      <i class="fa-solid fa-chevron-left fa-xs"></i>
    </button>
    <template v-for="(item, index) in calculatePageNumbers()" :key="index">
      <button
        v-if="item !== '...'"
        @click="handlePageChange(item - 1)"
        type="button"
        :class="{ active: meta.current_page === item }"
      >
        {{ item }}
      </button>
      <span v-else class="pagination-ellipsis">...</span>
    </template>
    <button rel="next" type="button" @click="nextPage" :disabled="!links.next">
      <i class="fa-solid fa-chevron-right fa-xs"></i>
    </button>
  </div>
</template>


<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'PaginationComponent',
  props: {
    filterData: {
      type: Object,
    },
    action: {
      type: String,
      required: true,
    },
    meta: {
      type: Object,
      required: true,
    },
    links: {
      type: Object,
      required: true,
    },
    pagesLength: {
      type: Number,
      required: true,
    },
  },
  setup(props) {
    const store = useStore();
    const handlePageChange = (index: number) => {
      store.dispatch(props.action, {
        page: (props.meta.current_page = index + 1),
        filter: { ...props.filterData },
      });
    };
    const prevPage = () => {
      store.dispatch(props.action, {
        page: props.meta.current_page - 1,
        filter: { ...props.filterData },
      });
    };
    const nextPage = () => {
      store.dispatch(props.action, {
        page: props.meta.current_page + 1,
        filter: { ...props.filterData },
      });
    };

    // New method to calculate page numbers
    const calculatePageNumbers = () => {
      let pages = [];
      const totalPages = props.pagesLength;
      const currentPage = props.meta.current_page;

      // Add the first page
      pages.push(1);

      // Check if we need to add the dots before the current page
      if (currentPage - 2 > 2) pages.push("...");

      // Add two pages before the current page
      if (currentPage - 2 > 1) pages.push(currentPage - 2);
      if (currentPage - 1 > 1) pages.push(currentPage - 1);

      // Add the current page, but only if it's not the first page
      if (currentPage !== 1) pages.push(currentPage);

      // Add two pages after the current page
      if (currentPage + 1 < totalPages) pages.push(currentPage + 1);
      if (currentPage + 2 < totalPages) pages.push(currentPage + 2);

      // Check if we need to add the dots after the current page
      if (currentPage + 2 < totalPages - 1) pages.push("...");

      // Add the last page, but only if it's not already in the list
      if (!pages.includes(totalPages)) {
        pages.push(totalPages);
      }

      return pages;
    };

    return { store, handlePageChange, prevPage, nextPage, calculatePageNumbers };
  },
});
</script>
