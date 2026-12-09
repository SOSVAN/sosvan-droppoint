<template>
  <ModalComponent v-if="showModal" @close="$emit('closeModal')" :modalWidth="'46.875rem'" :modalHeight="'auto'"
    :modalTitle="'Sutarties teisės ir sąlygos'">
    <template v-slot:body>
      <div class="terms-of-contract-modal-content-wrapper">
        <div class="terms-of-contract-modal-content modal-body">
          Šias „Sosvan“ bendruomenės siuntimo paslaugų teikimo privatiems klientams sąlygas sudaro siuntų
          pristatymo paslaugų teikimo sąlygos, nustatančios „Sosvan“ siuntimo paslaugų teikimo sąlygas ir tvarką.
          Šios Sąlygos reglamentuoja abipuses „Sosvan“ ir siuntimo paslaugų gavėjo teises bei įsipareigojimus,
          naudojantis siuntų pristatymo paslaugomis.<br>

          „Sosvan“, teikdama siuntų pristatymo paslaugas, yra asmens duomenų valdytojas. „Sosvan“ tvarko asmens
          duomenis, vadovaujantis BDAR įstatymu. Duomenys yra saugomi toje šalyje, kurioje randasi duomenų
          valdytojas, Lietuvoje ir Jungtinėje Karalystėje.<br>
          <br>
          <h6>APIBRĖŽIMAI</h6>
          <br>
          ADRESAI – tai prie siuntos pridėtas dokumentas, kuriame nurodomi siuntos persiuntimui reikalingi
          duomenys ir siuntos aprašymas.<br>
          ASMENS DUOMENYS– tai bet kuri su privačiu asmeniu susijusi informacija, kuri gali būti naudojama
          tiesioginiam ar netiesioginiam asmens identifikavimui.<br>
          BENDROSIOS SĄLYGOS – „Sosvan“ paslaugų teikimo sutarčių, kurios sudaromos su Siuntėju, kuris yra
          juridinis ar fizinis asmuo, bendrosios sąlygos. Bendrosios sąlygos taikomos visoms tarp „Sosvan“ ir Siuntėjo
          sudarytoms „Sosvan“ sutartims.<br>
          GAVĖJAS – tai asmuo, kuriam yra pristatoma siunta, pagal Siuntėjo pageidavimais.<br>
          SVORIS – tai siuntos svoris kilogramais, nustatomas pasvėrus siuntą.<br>
          UŽREGISTRUOTA SIUNTA –portale ar siuntų surinkimo punkte užregistruota siunta su siuntos pervežimo
          kodu užrašytu ant siuntos, kurios informacija elektroniniu būdu buvo išsiųsta „Sosvan“.<br>
          KLIENTO GRAŽINAMA SIUNTA – tai siunta, kurią Gavėjas grąžina Siuntėjui.<br>
          KLIENTŲ DUOMENŲ TVARKYMO SĄLYGOS– tai dokumentas, kuriame nurodomi bendrieji „Sosvan“ klientų
          duomenų tvarkymo principai ir sąlygos.<br>
          SIUNTŲ PAĖMIMO/ATIDAVIMO PUNKTAS – aptarnavimo punktas, kuriame užtikrinamas siuntų priėmimas ir
          pristatymas.<br>
          PRISTATYMO B0DAS – tai siuntos pristatymo jos Gavėjui būdas (pristatymas per Sosvan kurjer aptarnavimo
          punktus).<br>
          SIUNTA – tai tinkamai adresuotas ir supakuotas Siuntėjo Gavėjui pristatomas siuntinys.<br>
          SIUNTĖJAS – tai asmuo, atsakingas už siuntos turinį, kurio prašymu ir kurio vardu siunta perduodama
          „Sosvan“ pristatymui.<br>
          VERSLO KLIENTAS – tai juridinis asmuo, kuris su „Sosvan“ sudarė Bendrąją paslaugų teikimo sąlygų sutartį ir
          kuris naudojasi verslo klientams skirta e-savitarna.<br>
          <br>
          <h6>REIKALAVIMAI SIUNTOMS</h6>
          <br>
          „Sosvan“ pristatomos siuntos turi atitikti žemiau išvardintas sąlygas. Saugiam ir patogiam siuntos
          pervežimui saugojimui ir atsiėmimui rekomenduojame laikytis nurodytų svorio apibrėžimų nuo 0-50kg
          Visos siuntos turi būti saugiai supakuotos į pakavimui skirtas medžiagas.<br>
          Per didelio svorio siunta, tokių atveju bus susisiekta su Siuntėju/Gavėju ir tokia siunta bus pakartotinai
          užregistruota pristatymui arba grąžinta pagal galimybes bei Siuntėjo/Gavėjo pageidavimą.<br>
          <br>
          <h6>ADRESAVIMAS/UŽSAKYMO PILDYMAS</h6>
          <br>
          Siuntėjas gali iš anksto užregistruoti siuntą „Sosvan“ e-savitarnoje. Užregistravus siuntą iš anksto,
          sukuriamas unikalus siuntos kodas . Kodas užrašomas ant siuntos . Siuntos taip pat gali būti registruojamos
          „Sosvan “ priėmimo/atsiėmimo aptarnavimo punktuose.
          Norint sukurti užsakymą turi būti nurodyti tokie žemiau išvardinti Gavėjo ir Siuntėjo adreso duomenys :
          •Vardas (fizinio asmens vardas ir pavardė arba juridinio asmens pavadinimas);
          • Miestas ir Sosvan punkto pavadinimas.<br>
          • Gavėjo ir Siuntėjo telefono numeris, el. paštas<br>
          • Šalis (tik tarptautinėms siuntoms; šalies pavadinimas, miestas ir punkto pavadinimas);
          Siuntėjas užtikrina, kad jis turi teisę perduoti „Sosvan“ Gavėjo ir kitų susijusių asmenų (pvz.: verslo
          kliento<br>
          atstovo) asmens duomenis, kurie siuntos pristatymo metu yra būtini „Sosvan“ paslaugos suteikimui.
          Siekiant užtikrinti paslaugos kokybę, Siuntėjas privalo į Gavėjo duomenis įtraukti Gavėjo mobiliojo telefono
          numerį. Siuntėjas taip pat užtikrina, kad aukščiau nurodytieji asmens duomenys yra teisingi ir aktualūs.
          Siuntėjui neleidžiama perduoti „Sosvan“ tų Gavėjo ar trečiųjų asmenų asmens duomenų, kurie nėra
          reikalingi paslaugos suteikimui pagal šias Paslaugų teikimo sąlygas.<br>
          <br>
          <h6>PAKAVIMAS/ŽENKLINIMAS</h6>
          <br>
          Siunta turi būti saugiai supakuota supakuota, jai siunta dūžtanti turi būti pažymėta pildant pervežimo
          užsakymą, ir užklijuota skiriamoji ATSARGIAI DŪŠTA etiketė.<br>
          <br>
          <h6>DRAUDŽIAMAS TURINYS</h6>
          <br>
          Prieš siųsdamas siuntą Siuntėjas privalo įsitikinti, kad siuntoje nėra siųsti draudžiamų daiktų
          „Sosvan“ turi teisę atsisakyti priimti arba pristatyti siuntą, jeigu jos turinys yra draudžiamas arba jeigu
          kyla<br>
          įtarimų, kad siuntoje gali būti draudžiamų daiktų. Priimdami siuntas „Sosvan“ darbuotojai turi teisę
          reikalauti Siuntėjo atidaryti siuntą, kad įsitikintų, jog joje nėra siųsti draudžiamų medžiagų ar daiktų,
          įskaitant pagal specialiąsias sąlygas siunčiamas medžiagas ar daiktus, ir (arba) pavojingas medžiagas ar
          daiktus. Jeigu Siuntėjas atsisako atidaryti siuntą, tokia siunta nebus priimta siuntimui. Siuntos su
          draudžiamu turiniu grąžinimo kaštus padengia Siuntėjas.<br>
          Reikalavimai ir apribojimai gali skirtis, priklausomai nuo pristatymo šalies. Informaciją apie draudžiamą
          siuntų turinį ir pagal specialiąsias sąlygas siunčiamas siuntas galima rasti čia
          <a href=" https://www.post.lt/lt/pagalba/patarimai/draudziami-siusti-daiktai-0">
            https://www.post.lt/lt/pagalba/patarimai/draudziami-siusti-daiktai-0</a> <br>
          <br>
          <h6>APMOKĖJIMAS UŽ PASLAUGĄ</h6>
          <br>
          Ši paslauga yra apmokestinama, remiantis „Sosvan“ nustatytais kainoraščiais (su kuriais galima susipažinti
          www.sosvan.com
          „Sosvan“ turi teisę vienašališkai keisti paslaugų kainoraštį, pateikusi įspėjimą prieš 30 (trisdešimt)
          kalendorinių dienų. „Sosvan“ apie pasikeitimus praneš savo interneto svetainėse
          Jeigu Siuntėjas pildant užsakymą nurodė mažesnį siuntos svorį, siuntos gavimo ar atidavimo metu
          darbuotojai nustato siuntos neatitikimą „Sosvan“ turi teisę sustabdyti siuntos pristatymą ir reikalauti
          papildomo mokesčio iš Siuntėjo. Arba šalims susitarus siuntėjas/gavėjas, atlikus pristatymą, papildomo
          mokesčio reikalauti iš siuntos gavėjo.
          Privatūs klientai moka už paslaugas, kai pildo užsakymą e-savitarnoje, arba „Sosvan“ aptarnavimo
          punktuose.
          Mokesčiai už siuntos pristatymą gali būti mokami banko kortele (įskaitant mobiliuosius bekontakčius
          atsiskaitymus)<br>
          <br>
          <h6>
            PASLAUGOS TEIKIMAS
          </h6>
          <br>
          Norint išsiųsti siuntą, reikia užsisakyti e-savitarnoje arba Sosvan punktuose.
          Informacija apie siuntų pristatymo laikus prieinama interneto svetainėje www.sosvan.com
          Jeigu Gavėjas (ar jo vardu siuntą priimantis asmuo) atsisako pateikti atsiėmimui reikalingą kodą tuomet
          siunta nebus atiduodama, ji bus grąžinta Siuntėjui.
          Gavėjas turi teisę atsisakyti priimti jam adresuotą siuntą, neatidarydamas tos siuntos. Siunta tokiu atveju
          bus grąžinta Siuntėjui
          Jeigu kurjeris negali pristatyti siuntos Gavėjui arba jeigu Gavėjas atsisako priimti siuntą „Sosvan“ turi
          teisę
          imti iš Siuntėjo mokestį už nepristatytos siuntos grąžinimą, kuris būtų lygus kainoraštyje nurodytam siuntos
          siuntimo mokesčiui.<br>
          <br>
          <h6>PASLAUGŲ TIPAI</h6>
          <br>
          Siuntimo paslaugos yra tokios paslaugos, kai Siuntėjas perduoda siuntą į „Sosvan“ aptarnavimo punktą, o
          Gavėjas gauna siuntą į „Sosvan“ aptarnavimo punktą kitame mieste ar šalyje. Siuntos tarp miestų Klaipėda-
          Kaunas-Vilnius pristatomos kitą darbo dieną, nuo pirmadienio iki penktadienio (išskyrus valstybines
          šventes)
          Siunta bus prieinama Gavėjui pagal pristatymo laikus, kurie nurodyti interneto svetainėje.
          Sekančią dieną po siuntos gavimo (išskyrus sekmadienius ir valstybines šventes) „Sosvan“ informuos Gavėją
          SMS žinute apie pristatytą siuntą.<br>
          <br />
          <h6> SIUNTOS SAUGOJIMAS</h6>
          <br />
          Siuntinio saugojimo laikas yra 5 kalendorinės dienos Vėliau bus skaičiuojamas pasaugojimas 1 diena
          1 euras.<br />
          <br>
          <h6>SKUNDŲ PATEIKIMAS BEI NAGRINĖJIMAS</h6>
          <br>
          Siuntėjas arba Gavėjas gali pateikti raštišką skundą dėl netinkamo siuntos pristatymo, siuntos apgadinimo
          ar kitokio praradimo kompensavimo per 5 (penkias) kalendorines dienas kalendorines nuo aplinkybės, dėl
          kurios buvo paduotas skundas. Skundus siųsti hello@sosvan.com
          Pareiškime turi būti nurodyta tokia informacija:<br />
          • Pareiškimą pateikusio asmens vardas ir pavardė arba juridinio asmens įmonės pavadinimas, adresas, el.
          pašto adresas, telefono numeris.<br />
          • Siuntos, dėl kurios pateiktas pareiškimas, duomenys – siuntos kodas, Siuntėjo vardas, pavardė ir
          kontaktiniai duomenys, siuntos perdavimo data ir būdas ( pašto skyriaus pavadinimas arba adresas); Gavėjo
          vardas, pavardė, adresas.<br />
          • Siuntos turinio vertė jei siunta apgadinta – apgadintos siuntos, pakuotės ir siuntos turiniui padarytos
          žalos nuotraukos; • Būdas, kuriuo pareiškėjas pageidauja gauti atsakymą (el. paštu/telefonu)<br>
          <br>
          <h6>PAREIŠKIMŲ NAGRINĖJIMAS</h6>
          <br>
          Sosvan peržiūri pareiškimą ar skundą kaip įmanoma greičiau, bet ne vėliau kaip per 5 darbo dienų nuo tokio
          pareiškimo ar skundo pateikimo datos ir informuoja pareiškimo ar skundo pateikėją apie savo sprendimą jo
          prašomu būdu.<br />
          Jei per nustatytą laiką pateikti išsamaus atsakymo neįmanoma, pareiškėjui ar skundo pateikėjui bus rašytine
          forma pranešta apie tai, o galutinis atsakymas yra pateikiamas per 30 (trisdešimt) dienų.<br />
          Jei pareiškimo ar skundo išspręsti neįmanoma, pareiškimo ar skundo pateikėjui pateikiamas atsakymas su
          priežastimis, kodėl jo negalima išspręsti.<br />
          <br>
          <h6>ŽALOS ATLYGINIMAS</h6>
          <br>
          Sosvan yra materialiai atsakinga už tiesioginius nuostolius, atsiradusius dėl tokių priežasčių:<br />
          • Kai siunta prarandama;<br />
          • Kai siunta apgadinama dėl „Sosvan“ kaltės<br />
          3 Kompensacijos tarifai, jei prarandama ar apgadinama siunta:<br />
          • iki €300<br />
          Kompensacija išmokama eurais per 20 (trisdešimt) kalendorinių dienų. Kompensacija bus pervesta į
          kompensacijos Gavėjo einamąją banko sąskaitą.<br />

          <br>
          <h6>SOSVAN NĖRA ATSAKINGI UZ ŠIUOS ŽALOS ATVEJUS</h6>
          <br>
          •Jei siunta nėra tinkamai supakuota bei paženklinta etiketėmis ir papildoma paslauga „Atsargiai dūžta“
          nenaudojama dūžtantiems ir lengvai pažeidžiamiems daiktams (pvz.: stiklui, keramikai, elektroninei įrangai
          ir pan.)<br />

          •Siuntose yra draudžiamų daiktų ir (arba) medžiagų, kurie skelbiami interneto svetainėse:
          <a
            href="https://www.post.lt/lt/pagalba/patarimai/draudziami-siusti-daiktai-0">https://www.post.lt/lt/pagalba/patarimai/draudziami-siusti-daiktai-0</a><br />
          • Jei siuntos buvo konfiskuotos pagal įstatymą;<br />
          • Jei Siuntėjas elgiasi piktavališkai, tokiu būdu siekdamas gauti kompensaciją;<br />
          • Jei Siuntėjas nepateikė skundo per 5 kalendorines dienas<br />
          • Jei siunta buvo grąžinta Siuntėjui pasibaigus jos saugojimo terminui dėl to, kad jos nepavyko pristatyti ar
          dėl kurios kitos priežasties;<br />
          • Jei Siuntėjas ant siuntos nurofė neteisingą Gavėjo telefono numerį, todėl siunta buvo pristatyta trečiajam
          asmeniui;<br />
          <br>
          <h6>SIUNTOS ATIDARYMO IR LAIKYMO TVARKA</h6>
          <br>
          „Sosvan“ turi teisę atidaryti siuntą šiais atvejais:<br />
          • Kad galėtų apsaugoti sugadintos siuntos turinį.<br />
          • Jeigu kyla įtarimų, kad siuntos turinys dingo arba, sprendžiant iš išorinių siuntos savybių, galima manyti,
          kad siuntos turinys buvo išplėštas ar kelia pavojų kitoms siuntoms.<br />
          • Jeigu kyla įtarimų, kad siuntos turinys draudžiamas.<br />
          • Jeigu neįmanoma pristatyti siuntos, siekiant nustatyti Siuntėją
          Siunta yra saugoma 30 dienų nuo paskutinio nesėkmingo bandymo ją pristatyti. Jei Siuntėjas ar Gavėjas per
          šešis 30 dienų nesusisiekė su „Sosvan“, kad suderintų siuntos atsiėmimą, siunta pereina „Sosvan“
          nuosavybėn.<br />
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../../../../../components/modal/Modal.vue';
import './style.scss';

export default defineComponent({
  name: 'TermsOfContractModal',
  components: { ModalComponent },
  props: {
    showModal: {
      type: Boolean,
    },
  },
  emits: ['closeModal'],
  data() {
    return {};
  },
  methods: {},
});
</script>
