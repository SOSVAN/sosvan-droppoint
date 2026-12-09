<template>
  <ModalComponent
    v-if="showPrivacyPoliceModal"
    @close="$emit('closeModal')"
    :modalWidth="'59.5rem'"
    :modalHeight="'auto'"
    :modalTitleWihoutBorder="true"
  >
    <template v-slot:header>
      <h3>{{ $t('privacy_policy	') }}</h3>
    </template>
    <template v-slot:body>
      <div class="register-terms-of-contract-modal-content-wrapper">
        <div class="terms-of-contract-modal-content modal-body">
          <b
            >SOS VAN, LTD PRIVATUMO POLITIKOS TAISYKLĖS Vadovaujantis 2016 m. balandžio 27 d.
            Europos Parlamento ir Tarybos reglamento (ES) 2016/679 dėl fizinių asmenų apsaugos
            tvarkant asmens duomenis ir dėl laisvo tokių duomenų judėjimo nuostatomis.</b
          >
          <p>
            1. Šioje Privatumo politikoje numatytos pagrindinės asmens duomenų rinkimo, kaupimo bei
            jų tvarkymo taisyklės naudojantis www.sosvan.com bei SOSVAN mobiliosios programėlės
            siūlomomis paslaugomis.
          </p>
          <p>
            2. Privatumo politika skirta apsaugoti ir ginti www.sosvan.com bei SOSVAN mobiliosios
            programėlės naudotojų asmens duomenis nuo neteisėto jų naudojimo. Registruodamiesi
            tinklapyje www.sosvan.com arba SOSVAN mobiliojoje programėlėje jūs patikite MB SOS VAN
            įmonės kodas 305728247, adresas Dubysos g. 60, LT-94107 Klaipėda, el. paštas:
            hello@sosvan.com (toliau - Bendrovė)savo asmeninius duomenis ir suteikiate mums teisę
            juos tvarkyti ta apimtimi, tais būdais ir tais tikslais, kurie numatyti šioje Privatumo
            politikoje (toliau - Politika) ir Naudojimosi taisyklėse (toliau - Taisyklės).Jei jūs
            nesutinkate su Taisyklėmis, Politika ar atskiromis jų nuostatomis, bendrovė negalės jums
            suteikti galimybės naudotis visomis ar atskiromis tinklalapio www.sosvan.com ir SOSVAN
            mobiliosios programėlės paslaugomis.
          </p>
          <p>
            3. Bendrovė renka ir tvarko šioje Politikoje išvardintus asmeninius duomenis tokiais
            teisiniais pagrindais:
          </p>
          <ul>
            <li>
              Remdamasi naudotojo sutikimu su sąlygomis, nustatytomis Taisyklėse ir šioje
              Politikoje.
            </li>
            <li>Remdamasi savo teisėtu interesu.</li>
            <li>Vykdydama teisinius įsipareigojimus, kylančius ir taikomus bendrovei.</li>
            <li>
              4. Asmenys yra laikomi susipažinusiais su šia Politika, kai užpildydami registracijos
              formą, pažymi, kad sutinka.
            </li>
          </ul>
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import ModalComponent from '../../../../../components/modal/Modal.vue';
import './privacyPolicemodal.scss';

export default defineComponent({
  name: 'PrivacyPoliceModal',
  components: {
    ModalComponent,
  },
  props: {
    showPrivacyPoliceModal: {
      type: Boolean,
    },
  },
  emits: ['closeModal'],
  setup() {
    const store = useStore();
    return {
      store,
    };
  },
});
</script>
