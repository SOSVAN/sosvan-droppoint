<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $translations = [
            ['locale' => 'lt', 'key' => 'dp_loc_title', 'value' => 'Raskite artimiausią siuntų punktą'],
            ['locale' => 'lt', 'key' => 'dp_loc_subtitle', 'value' => 'Įrašykite adresą – parodysime artimiausius SOSVAN siuntų punktus ir atstumą iki jų.'],
            ['locale' => 'lt', 'key' => 'dp_loc_dropoff', 'value' => 'Palikti siuntą'],
            ['locale' => 'lt', 'key' => 'dp_loc_dropoff_hint', 'value' => 'Kur jums patogu palikti siuntą?'],
            ['locale' => 'lt', 'key' => 'dp_loc_pickup', 'value' => 'Atsiimti siuntą'],
            ['locale' => 'lt', 'key' => 'dp_loc_pickup_hint', 'value' => 'Kur gavėjui patogu atsiimti siuntą?'],
            ['locale' => 'lt', 'key' => 'dp_loc_address', 'value' => 'Pristatymas adresu'],
            ['locale' => 'lt', 'key' => 'dp_loc_address_hint', 'value' => 'Siuntą pristatysime gavėjui tiesiai į namus ar biurą.'],
            ['locale' => 'lt', 'key' => 'dp_loc_placeholder', 'value' => 'Įrašykite savo adresą'],
            ['locale' => 'lt', 'key' => 'dp_loc_placeholder_recipient', 'value' => 'Įrašykite gavėjo adresą'],
            ['locale' => 'lt', 'key' => 'dp_loc_or', 'value' => 'arba'],
            ['locale' => 'lt', 'key' => 'dp_loc_nearest', 'value' => 'Artimiausi siuntų punktai'],
            ['locale' => 'lt', 'key' => 'dp_loc_select', 'value' => 'Pasirinkti'],
            ['locale' => 'lt', 'key' => 'dp_loc_change', 'value' => 'Keisti'],
            ['locale' => 'lt', 'key' => 'dp_loc_show_on_map', 'value' => 'Rodyti žemėlapyje'],
            ['locale' => 'lt', 'key' => 'dp_loc_today', 'value' => 'Šiandien'],
            ['locale' => 'lt', 'key' => 'dp_loc_continue', 'value' => 'Tęsti užsakymą'],
            ['locale' => 'lt', 'key' => 'dp_loc_continue_hint', 'value' => 'Pasirinkite, kur paliksite siuntą ir kaip ją gaus gavėjas.'],
            ['locale' => 'lt', 'key' => 'dp_loc_cities_only', 'value' => 'Kol kas pristatymus adresu atliekame tik šiuose miestuose: Vilnius, Kaunas, Klaipėda.'],
            ['locale' => 'lt', 'key' => 'dp_loc_cities_only_hint', 'value' => 'Galite pasirinkti atsiėmimą artimiausiame siuntų punkte.'],
            ['locale' => 'lt', 'key' => 'dp_loc_pick_from_list', 'value' => 'Pasirinkite adresą iš siūlomo sąrašo.'],
            ['locale' => 'lt', 'key' => 'dp_loc_need_house_number', 'value' => 'Nurodykite tikslų adresą su namo numeriu.'],
            ['locale' => 'lt', 'key' => 'dp_loc_address_ok', 'value' => 'Pristatome šiuo adresu'],
            ['locale' => 'lt', 'key' => 'dp_loc_use_location', 'value' => 'Naudoti mano buvimo vietą'],
            ['locale' => 'lt', 'key' => 'dp_loc_my_location', 'value' => 'Mano buvimo vieta'],
            ['locale' => 'lt', 'key' => 'dp_loc_location_failed', 'value' => 'Nepavyko nustatyti jūsų vietos. Įrašykite adresą.'],
            ['locale' => 'lt', 'key' => 'dp_loc_no_points', 'value' => 'Siuntų punktų nerasta.'],
            ['locale' => 'lt', 'key' => 'dp_loc_card_dropoff', 'value' => 'Paliksiu siuntą čia'],
            ['locale' => 'lt', 'key' => 'dp_loc_card_pickup', 'value' => 'Gavėjas atsiims čia'],
            ['locale' => 'en', 'key' => 'dp_loc_title', 'value' => 'Find your nearest parcel point'],
            ['locale' => 'en', 'key' => 'dp_loc_subtitle', 'value' => 'Enter an address and we will show the nearest SOSVAN parcel points and the distance to them.'],
            ['locale' => 'en', 'key' => 'dp_loc_dropoff', 'value' => 'Drop off a parcel'],
            ['locale' => 'en', 'key' => 'dp_loc_dropoff_hint', 'value' => 'Where is it convenient for you to drop it off?'],
            ['locale' => 'en', 'key' => 'dp_loc_pickup', 'value' => 'Collect a parcel'],
            ['locale' => 'en', 'key' => 'dp_loc_pickup_hint', 'value' => 'Where is it convenient for the recipient to collect it?'],
            ['locale' => 'en', 'key' => 'dp_loc_address', 'value' => 'Delivery to an address'],
            ['locale' => 'en', 'key' => 'dp_loc_address_hint', 'value' => 'We will deliver the parcel straight to the recipient’s home or office.'],
            ['locale' => 'en', 'key' => 'dp_loc_placeholder', 'value' => 'Enter your address'],
            ['locale' => 'en', 'key' => 'dp_loc_placeholder_recipient', 'value' => 'Enter the recipient’s address'],
            ['locale' => 'en', 'key' => 'dp_loc_or', 'value' => 'or'],
            ['locale' => 'en', 'key' => 'dp_loc_nearest', 'value' => 'Nearest parcel points'],
            ['locale' => 'en', 'key' => 'dp_loc_select', 'value' => 'Select'],
            ['locale' => 'en', 'key' => 'dp_loc_change', 'value' => 'Change'],
            ['locale' => 'en', 'key' => 'dp_loc_show_on_map', 'value' => 'Show on the map'],
            ['locale' => 'en', 'key' => 'dp_loc_today', 'value' => 'Today'],
            ['locale' => 'en', 'key' => 'dp_loc_continue', 'value' => 'Continue the order'],
            ['locale' => 'en', 'key' => 'dp_loc_continue_hint', 'value' => 'Choose where you will drop the parcel off and how the recipient will get it.'],
            ['locale' => 'en', 'key' => 'dp_loc_cities_only', 'value' => 'For now we deliver to an address only in these cities: Vilnius, Kaunas, Klaipėda.'],
            ['locale' => 'en', 'key' => 'dp_loc_cities_only_hint', 'value' => 'You can choose collection at the nearest parcel point instead.'],
            ['locale' => 'en', 'key' => 'dp_loc_pick_from_list', 'value' => 'Please choose an address from the suggested list.'],
            ['locale' => 'en', 'key' => 'dp_loc_need_house_number', 'value' => 'Please enter the exact address with a house number.'],
            ['locale' => 'en', 'key' => 'dp_loc_address_ok', 'value' => 'We deliver to this address'],
            ['locale' => 'en', 'key' => 'dp_loc_use_location', 'value' => 'Use my location'],
            ['locale' => 'en', 'key' => 'dp_loc_my_location', 'value' => 'My location'],
            ['locale' => 'en', 'key' => 'dp_loc_location_failed', 'value' => 'We could not determine your location. Please enter an address.'],
            ['locale' => 'en', 'key' => 'dp_loc_no_points', 'value' => 'No parcel points found.'],
            ['locale' => 'en', 'key' => 'dp_loc_card_dropoff', 'value' => 'I will drop the parcel off here'],
            ['locale' => 'en', 'key' => 'dp_loc_card_pickup', 'value' => 'The recipient will collect here'],
            ['locale' => 'ru', 'key' => 'dp_loc_title', 'value' => 'Найдите ближайший пункт выдачи'],
            ['locale' => 'ru', 'key' => 'dp_loc_subtitle', 'value' => 'Введите адрес — покажем ближайшие пункты SOSVAN и расстояние до них.'],
            ['locale' => 'ru', 'key' => 'dp_loc_dropoff', 'value' => 'Сдать посылку'],
            ['locale' => 'ru', 'key' => 'dp_loc_dropoff_hint', 'value' => 'Где вам удобно сдать посылку?'],
            ['locale' => 'ru', 'key' => 'dp_loc_pickup', 'value' => 'Забрать посылку'],
            ['locale' => 'ru', 'key' => 'dp_loc_pickup_hint', 'value' => 'Где получателю удобно забрать посылку?'],
            ['locale' => 'ru', 'key' => 'dp_loc_address', 'value' => 'Доставка по адресу'],
            ['locale' => 'ru', 'key' => 'dp_loc_address_hint', 'value' => 'Доставим посылку получателю прямо домой или в офис.'],
            ['locale' => 'ru', 'key' => 'dp_loc_placeholder', 'value' => 'Введите свой адрес'],
            ['locale' => 'ru', 'key' => 'dp_loc_placeholder_recipient', 'value' => 'Введите адрес получателя'],
            ['locale' => 'ru', 'key' => 'dp_loc_or', 'value' => 'или'],
            ['locale' => 'ru', 'key' => 'dp_loc_nearest', 'value' => 'Ближайшие пункты'],
            ['locale' => 'ru', 'key' => 'dp_loc_select', 'value' => 'Выбрать'],
            ['locale' => 'ru', 'key' => 'dp_loc_change', 'value' => 'Изменить'],
            ['locale' => 'ru', 'key' => 'dp_loc_show_on_map', 'value' => 'Показать на карте'],
            ['locale' => 'ru', 'key' => 'dp_loc_today', 'value' => 'Сегодня'],
            ['locale' => 'ru', 'key' => 'dp_loc_continue', 'value' => 'Продолжить заказ'],
            ['locale' => 'ru', 'key' => 'dp_loc_continue_hint', 'value' => 'Выберите, где сдадите посылку и как её получит получатель.'],
            ['locale' => 'ru', 'key' => 'dp_loc_cities_only', 'value' => 'Пока доставляем по адресу только в этих городах: Вильнюс, Каунас, Клайпеда.'],
            ['locale' => 'ru', 'key' => 'dp_loc_cities_only_hint', 'value' => 'Вы можете выбрать получение в ближайшем пункте.'],
            ['locale' => 'ru', 'key' => 'dp_loc_pick_from_list', 'value' => 'Выберите адрес из предложенного списка.'],
            ['locale' => 'ru', 'key' => 'dp_loc_need_house_number', 'value' => 'Укажите точный адрес с номером дома.'],
            ['locale' => 'ru', 'key' => 'dp_loc_address_ok', 'value' => 'Доставляем по этому адресу'],
            ['locale' => 'ru', 'key' => 'dp_loc_use_location', 'value' => 'Использовать моё местоположение'],
            ['locale' => 'ru', 'key' => 'dp_loc_my_location', 'value' => 'Моё местоположение'],
            ['locale' => 'ru', 'key' => 'dp_loc_location_failed', 'value' => 'Не удалось определить ваше местоположение. Введите адрес.'],
            ['locale' => 'ru', 'key' => 'dp_loc_no_points', 'value' => 'Пункты не найдены.'],
            ['locale' => 'ru', 'key' => 'dp_loc_card_dropoff', 'value' => 'Сдам посылку здесь'],
            ['locale' => 'ru', 'key' => 'dp_loc_card_pickup', 'value' => 'Получатель заберёт здесь'],
        ];

        foreach ($translations as $translation) {
            $query = DB::table('ltm_translations')->where([
                'locale' => $translation['locale'],
                'group' => 'frontend',
                'key' => $translation['key'],
            ]);

            if ($query->exists()) {
                $query->update([
                    'status' => 1,
                    'value' => $translation['value'],
                    'updated_at' => $now,
                ]);

                continue;
            }

            DB::table('ltm_translations')->insert([
                'locale' => $translation['locale'],
                'group' => 'frontend',
                'key' => $translation['key'],
                'status' => 1,
                'value' => $translation['value'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('ltm_translations')
            ->where('group', 'frontend')
            ->whereIn('key', [
                'dp_loc_title',
                'dp_loc_subtitle',
                'dp_loc_dropoff',
                'dp_loc_dropoff_hint',
                'dp_loc_pickup',
                'dp_loc_pickup_hint',
                'dp_loc_address',
                'dp_loc_address_hint',
                'dp_loc_placeholder',
                'dp_loc_placeholder_recipient',
                'dp_loc_or',
                'dp_loc_nearest',
                'dp_loc_select',
                'dp_loc_change',
                'dp_loc_show_on_map',
                'dp_loc_today',
                'dp_loc_continue',
                'dp_loc_continue_hint',
                'dp_loc_cities_only',
                'dp_loc_cities_only_hint',
                'dp_loc_pick_from_list',
                'dp_loc_need_house_number',
                'dp_loc_address_ok',
                'dp_loc_use_location',
                'dp_loc_my_location',
                'dp_loc_location_failed',
                'dp_loc_no_points',
                'dp_loc_card_dropoff',
                'dp_loc_card_pickup',
            ])
            ->delete();
    }
};
