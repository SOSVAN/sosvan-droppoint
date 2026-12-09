<template>
  <div class="pagination-component">
    <button
      @click="changePage(current - 1)"
      :disabled="current === 1"
    >
      <i class="fa-solid fa-chevron-left fa-xs"></i>
    </button>

    <template v-for="(page, index) in visiblePages" :key="index">
      <button
        v-if="typeof page === 'number'"
        @click="changePage(page)"
        :class="{ active: current === page }"
      >
        {{ page }}
      </button>

      <span v-else>...</span>
    </template>

    <button
      @click="changePage(current + 1)"
      :disabled="current === total"
    >
      <i class="fa-solid fa-chevron-right fa-xs"></i>
    </button>
  </div>
</template>

<script lang="ts">
import { computed } from "vue";
import "./paginationComponent.scss";

export default {
  name: "PaginationComponent",
  props: {
    currentPage: {
      type: Number,
      required: true,
    },
    totalPages: {
      type: Number,
      required: true,
    },
  },
  setup(props, { emit }) {
    // Konvertuojame props į number, kad TypeScript nematytų symbol
    const current = Number(props.currentPage);
    const total = Number(props.totalPages);

    const changePage = (page: number) => {
      if (page > 0 && page <= total) {
        emit("page-changed", page);
      }
    };

    const visiblePages = computed<(number | string)[]>(() => {
      const pages: (number | string)[] = [];

      pages.push(1);

      if (current - 2 > 2) pages.push("...");

      if (current - 2 > 1) pages.push(current - 2);
      if (current - 1 > 1) pages.push(current - 1);

      if (current !== 1) pages.push(current);

      if (current + 1 < total) pages.push(current + 1);
      if (current + 2 < total) pages.push(current + 2);

      if (current + 2 < total - 1) pages.push("...");

      if (!pages.includes(total)) pages.push(total);

      return pages;
    });

    return {
      current,
      total,
      changePage,
      visiblePages,
    };
  },
};
</script>
