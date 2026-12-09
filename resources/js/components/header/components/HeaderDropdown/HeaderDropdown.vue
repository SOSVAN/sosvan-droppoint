<template>
  <div class="header-dropdown-container">
    <button class="dropdown-button" @click="handleOpenDropdown">
      <span class="button-title">
        {{ store.state.user.name }}
        <template v-if="!isDropPoint">{{ store.state.user.surname }}</template>
      </span>
      <img src="/icons/small-icons/arrow-down-small.svg" alt="arrow-down" />
    </button>
    <div v-if="isDropdownOpen" class="header-dropdown-content">
      <ul>
        <li
          v-for="(item, index) in dropdownItems"
          :key="index"
          @click="handleDropdownItemClick(item.action)"
        >
          {{ $t(item.title) }}
          <img
            class="arrow-right-icon"
            src="/icons/small-icons/arrow-right-small.svg"
            alt="arrow-right"
          />
          <div v-if="index === 0" class="dropdown-content-border"></div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onMounted, onUnmounted } from 'vue';
import { useStore } from 'vuex';
import { useRouter } from 'vue-router';
import { useState } from '../../../../hooks/useState';
import './styles.scss';

export default defineComponent({
  name: 'HeaderDropdown',
  props: {
    getProfileImage: {
      type: String,
      required: false,
    },
  },
  setup() {
    const store = useStore();
    const router = useRouter();
    const [isDropdownOpen, setIsDropdownOpen] = useState(false);
    const isDropPoint = computed(() => {
      const user = store.state.user;
      return user && user.roles && Array.isArray(user.roles) && user.roles.includes('DropPoint');
    });

    const handleOpenDropdown = () => {
      setIsDropdownOpen(true);
    };
    const handleDropdownItemClick = async (action: string) => {
      if (action === 'logout') {
        const userRoles = await store.dispatch('logout');

        if (userRoles.includes('Admin')) {
          await router.push('/login/admin');
        } else if (userRoles.includes('DropPoint')) {
          await router.push('/drop-point/login');
        } else {
          await router.push('/');
        }
      } else if (action === 'profile') {
        await router.push('/profile');
      }
      setIsDropdownOpen(false);
    };
    const handleClickOutside = (event) => {
      if (
        !document.querySelector('.header-dropdown-container').contains(event.target) &&
        isDropdownOpen.value
      ) {
        setIsDropdownOpen(false);
        return;
      }
    };
    onMounted(() => {
      document.addEventListener('click', handleClickOutside);
    });

    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside);
    });

    return {
      store,
      handleOpenDropdown,
      handleDropdownItemClick,
      isDropdownOpen,
      isDropPoint
    };
  },
  data() {
    return {
      dropdownItems: [
        { title: 'my_profile', action: 'profile' },
        { title: 'logout', action: 'logout' },
      ],
    };
  },
});
</script>
