<template>
    <ModalComponent v-if="showModal" @close="$emit('closeModal')" :modalWidth="'46.875rem'" :modalHeight="'auto'"
        :modalTitle="deliveryType === 'address' ? $t('drop_point_to_address_title') : $t('drop_point_to_drop_point_title')">
        <template v-slot:body>
            <div class="terms-of-contract-modal-content-wrapper">
              <div class="terms-of-contract-modal-content modal-body center">
                <!-- Content for drop point to drop point -->
                <div v-if="deliveryType === 'drop_point'">
                  <h3>{{$t('terms_of_contract_title')}}</h3>
                  <p>{{$t('cities')}}</p>
                  <p>
                      <span v-for="(city, index) in normalizedCities" :key="`city-${String(index)}`">
                        {{ String(city) }}<span v-if="Number(index) < normalizedCities.length - 1">, </span>
                      </span>

                    </p>
                  <p>{{$t('delivery_times')}}</p>
                  
                  <h3>{{$t('transport_prices_title')}}</h3>
                  <p>{{$t('price_0_5kg')}}</p>
                  <p>{{$t('price_5_10kg')}}</p>
                  <p>{{$t('price_10_15kg')}}</p>
                  <p>{{$t('price_15_20kg')}}</p>
                  <p>{{$t('price_20_30kg')}}</p>
                  <p>{{$t('price_30_40kg')}}</p>
                </div>

                <!-- Content for drop point to address -->
                <div v-else-if="deliveryType === 'address'">
                  <h3>{{$t('drop_point_to_address_info_title')}}</h3>
                  <p>{{$t('drop_point_to_address_description')}}</p>
                  
                  <h3>{{$t('how_it_works_title')}}</h3>
                    <p>{{$t('step_1_drop_point_to_address')}}</p>
                    <p>{{$t('step_2_drop_point_to_address')}}</p>
                    <p>{{$t('step_3_drop_point_to_address')}}</p>
                  
                  <h3>{{$t('additional_services_title')}}</h3>
                  <p>{{$t('door_to_door_service')}}</p>
                  <p>{{$t('flexible_delivery_times')}}</p>
                  
                </div>
                
                <br>
                <p>{{$t('thank_you_message')}}</p>
                <p>{{$t('become_carrier')}} <a
                    href="https://app.sosvan.com/register">https://app.sosvan.com/register</a></p>
              </div>
            </div>
            <div class="continue-container">
              <a href="" @click.prevent="continueHandle" class="continue">
                {{$t('continue_button')}}
              </a>
            </div>
          </template>
    </ModalComponent>
</template>

<script lang="ts">
import { computed, defineComponent, PropType  } from 'vue';
import ModalComponent from '../../../../components/modal/Modal.vue';
import './style.scss';

export default defineComponent({
    name: 'PriceModal',
    components: { ModalComponent },
    props: {
        showModal: {
            type: Boolean,
        },
        cities: {
            type: Array as PropType<Array<string | { id: number | string; name: string }>>, 
            required: true
        },
        deliveryType: {
            type: String as PropType<'drop_point' | 'address'>,
            required: true
        }
    },
    emits: ['closeModal', 'continue'],
    setup(props) {
        const normalizedCities = computed(() => {
            if (!props.cities) return [] as string[];
            return props.cities.map((c: any) => typeof c === 'string' ? c : c?.name).filter(Boolean);
        });
        return { normalizedCities };
    },
    methods: {
        continueHandle() {
            this.$emit('closeModal');
            this.$emit('continue');
        }
    },
});
</script>
<style lang="scss">
.center {
    text-align: center;
}

.continue-container {
    display: flex;
    justify-content: center;
}

.continue {
    margin: 0 auto;
    width: 150px;
    padding: 15px;
    background-color: #c4262d;
    color: white;
    text-align: center;
    border-radius: 5px;
    margin-bottom: 15px;
}
</style>