<template>
    <div>
    <CardComponent class="bonus-card">
        <template #cardContent>
            <div class="bonus-content">
                <div class="title-wrapper">
                    <p class="title">{{ $t('bonus') }}</p>
                </div>
                <div class="flex-container">
                    <div class="paragraph-wrapper">
                        <p class="paragraph">
                            {{ $t('bonus_condition') }}
                        </p>
                    </div>
                    <div class="bottom-wrapper">
                        <div class="total-bonus">
                            <p class="left-paragpraph">{{ $t('bonus_amount') }}:</p>
                            <p class="right-paragpraph">{{ calculatedBonus.toFixed(2) }}</p>
                        </div>
                        
                        
                        <ButtonComponent
                            :btnTitle="$t('become_driver')"
                            :btnWidth="'15.125rem'"
                            :btnHeight="'2.813rem'"
                            :btnColor="'#5d737e'"
                            @click="redirectToRegister"
                        />
                    
                    </div>
                </div>
            </div>
        </template>
    </CardComponent>
</div>
    <ModalBonus
    :showBonusModal="showBonusModal"
    @closeModal="showBonusModal = false"
  />
</template>

<script lang="ts">
import {computed, defineComponent, ref, watch} from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import { useStore } from 'vuex';
import { useRouter } from 'vue-router';
import ModalBonus from './ModalBonus.vue';
import './styles.scss';

export default defineComponent({
    name: 'Bonus',
    components: {
        CardComponent,
        ButtonComponent,
        ModalBonus
    },
    props: {
        orderData: {
            type: Object,
            default: () => ({}),
        },
    },
    setup(props) {
        const calculatedBonus = ref(0);
        const store = useStore();
        const router = useRouter();
        const isAuthorized = computed(() => {
        return !store.getters.getIsGuestUser;
        });
        const showBonusModal = ref(false);

        watch(
            () => props.orderData,
            (newValue) => {
                handleBonusChange(newValue);
            },
            { deep: true }
        );

        function handleBonusChange(newValue) {
            // @ts-ignore
            let values = Object.values(newValue).map((array) => array.price).flat();
            let sum = values
                .filter((value) => value !== '')
                .map((value) => Number(value))
                .reduce((acc, num) => acc + num, 0);

            calculatedBonus.value = sum * 0.05;
        }


        function handleNext() {
            this.$router.push('/sender/order-preview');
        }

        const redirectToRegister = () => {
            if (isAuthorized.value) {
                showBonusModal.value = true;
            } else {
                store.dispatch('setUserType', 'driver').then(() => {
                    window.open('/register', '_blank');
                });
            }
        };

        return {
            calculatedBonus,
            handleBonusChange,
            handleNext,
            redirectToRegister,
            showBonusModal
        };
    },
});
</script>
