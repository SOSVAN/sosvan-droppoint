<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $translations = [
            ['locale' => 'lt', 'key' => 'dp_method_title_1', 'value' => 'Pasirinkite siuntos'],
            ['locale' => 'lt', 'key' => 'dp_method_title_2', 'value' => 'pristatymo būdą'],
            ['locale' => 'lt', 'key' => 'dp_method_point_title', 'value' => 'Siųsti į siuntų punktą'],
            ['locale' => 'lt', 'key' => 'dp_method_point_hint', 'value' => 'Gavėjas atsiima siuntą jam patogiu metu.'],
            ['locale' => 'lt', 'key' => 'dp_method_point_button', 'value' => 'Pasirinkti siuntų punktą'],
            ['locale' => 'lt', 'key' => 'dp_method_address_title', 'value' => 'Siųsti nurodytu adresu'],
            ['locale' => 'lt', 'key' => 'dp_method_address_hint', 'value' => 'Siuntą pristatysime tiesiai gavėjui.'],
            ['locale' => 'lt', 'key' => 'dp_method_address_button', 'value' => 'Pristatyti adresu'],
            ['locale' => 'lt', 'key' => 'dp_parcel_point', 'value' => 'Siuntų punktas'],
            ['locale' => 'lt', 'key' => 'dp_accepted_shipments', 'value' => 'Siuntų priėmimas'],
            ['locale' => 'lt', 'key' => 'dp_shipments_standard', 'value' => 'Siuntos'],
            ['locale' => 'lt', 'key' => 'dp_shipments_non_standard', 'value' => 'Nestandartinės siuntos'],
            ['locale' => 'lt', 'key' => 'dp_day_closed', 'value' => 'Nedirbame'],
            ['locale' => 'lt', 'key' => 'dp_day_open', 'value' => 'Dirbame'],
            ['locale' => 'lt', 'key' => 'dp_lunch_break', 'value' => 'Pietų pertrauka'],
            ['locale' => 'lt', 'key' => 'dp_lunch_yes', 'value' => 'Yra'],
            ['locale' => 'lt', 'key' => 'dp_lunch_no', 'value' => 'Nėra'],
            ['locale' => 'lt', 'key' => 'dp_day_monday', 'value' => 'Pirmadienis'],
            ['locale' => 'lt', 'key' => 'dp_day_tuesday', 'value' => 'Antradienis'],
            ['locale' => 'lt', 'key' => 'dp_day_wednesday', 'value' => 'Trečiadienis'],
            ['locale' => 'lt', 'key' => 'dp_day_thursday', 'value' => 'Ketvirtadienis'],
            ['locale' => 'lt', 'key' => 'dp_day_friday', 'value' => 'Penktadienis'],
            ['locale' => 'lt', 'key' => 'dp_day_saturday', 'value' => 'Šeštadienis'],
            ['locale' => 'lt', 'key' => 'dp_day_sunday', 'value' => 'Sekmadienis'],
            ['locale' => 'lt', 'key' => 'dp_copy_to_weekdays', 'value' => 'Taikyti visoms darbo dienoms'],
            ['locale' => 'lt', 'key' => 'dp_accepted_shipments_hint', 'value' => 'Pažymėkite, kokias siuntas priimate – tai matys klientai žemėlapyje.'],
            ['locale' => 'lt', 'key' => 'dp_accepted_shipments_required', 'value' => 'Pasirinkite bent vieną siuntų tipą.'],
            ['locale' => 'lt', 'key' => 'dp_photo', 'value' => 'Siuntų punkto nuotrauka'],
            ['locale' => 'lt', 'key' => 'dp_photo_hint', 'value' => 'Nuotrauka rodoma punkto kortelėje žemėlapyje (JPG, PNG arba WEBP, iki 5 MB).'],
            ['locale' => 'lt', 'key' => 'dp_photo_empty', 'value' => 'Nuotrauka neįkelta'],
            ['locale' => 'lt', 'key' => 'dp_photo_upload', 'value' => 'Įkelti nuotrauką'],
            ['locale' => 'lt', 'key' => 'dp_photo_change', 'value' => 'Keisti nuotrauką'],
            ['locale' => 'en', 'key' => 'dp_method_title_1', 'value' => 'Choose the'],
            ['locale' => 'en', 'key' => 'dp_method_title_2', 'value' => 'delivery method'],
            ['locale' => 'en', 'key' => 'dp_method_point_title', 'value' => 'Send to a parcel point'],
            ['locale' => 'en', 'key' => 'dp_method_point_hint', 'value' => 'The recipient collects the parcel at a convenient time.'],
            ['locale' => 'en', 'key' => 'dp_method_point_button', 'value' => 'Choose a parcel point'],
            ['locale' => 'en', 'key' => 'dp_method_address_title', 'value' => 'Send to an address'],
            ['locale' => 'en', 'key' => 'dp_method_address_hint', 'value' => 'We deliver the parcel straight to the recipient.'],
            ['locale' => 'en', 'key' => 'dp_method_address_button', 'value' => 'Deliver to an address'],
            ['locale' => 'en', 'key' => 'dp_parcel_point', 'value' => 'Parcel point'],
            ['locale' => 'en', 'key' => 'dp_accepted_shipments', 'value' => 'Accepted parcels'],
            ['locale' => 'en', 'key' => 'dp_shipments_standard', 'value' => 'Parcels'],
            ['locale' => 'en', 'key' => 'dp_shipments_non_standard', 'value' => 'Non-standard parcels'],
            ['locale' => 'en', 'key' => 'dp_day_closed', 'value' => 'Closed'],
            ['locale' => 'en', 'key' => 'dp_day_open', 'value' => 'Open'],
            ['locale' => 'en', 'key' => 'dp_lunch_break', 'value' => 'Lunch break'],
            ['locale' => 'en', 'key' => 'dp_lunch_yes', 'value' => 'Yes'],
            ['locale' => 'en', 'key' => 'dp_lunch_no', 'value' => 'None'],
            ['locale' => 'en', 'key' => 'dp_day_monday', 'value' => 'Monday'],
            ['locale' => 'en', 'key' => 'dp_day_tuesday', 'value' => 'Tuesday'],
            ['locale' => 'en', 'key' => 'dp_day_wednesday', 'value' => 'Wednesday'],
            ['locale' => 'en', 'key' => 'dp_day_thursday', 'value' => 'Thursday'],
            ['locale' => 'en', 'key' => 'dp_day_friday', 'value' => 'Friday'],
            ['locale' => 'en', 'key' => 'dp_day_saturday', 'value' => 'Saturday'],
            ['locale' => 'en', 'key' => 'dp_day_sunday', 'value' => 'Sunday'],
            ['locale' => 'en', 'key' => 'dp_copy_to_weekdays', 'value' => 'Apply to all weekdays'],
            ['locale' => 'en', 'key' => 'dp_accepted_shipments_hint', 'value' => 'Select which parcels you accept – customers will see this on the map.'],
            ['locale' => 'en', 'key' => 'dp_accepted_shipments_required', 'value' => 'Select at least one parcel type.'],
            ['locale' => 'en', 'key' => 'dp_photo', 'value' => 'Parcel point photo'],
            ['locale' => 'en', 'key' => 'dp_photo_hint', 'value' => 'Shown on the point card on the map (JPG, PNG or WEBP, up to 5 MB).'],
            ['locale' => 'en', 'key' => 'dp_photo_empty', 'value' => 'No photo uploaded'],
            ['locale' => 'en', 'key' => 'dp_photo_upload', 'value' => 'Upload photo'],
            ['locale' => 'en', 'key' => 'dp_photo_change', 'value' => 'Change photo'],
            ['locale' => 'ru', 'key' => 'dp_method_title_1', 'value' => 'Выберите'],
            ['locale' => 'ru', 'key' => 'dp_method_title_2', 'value' => 'способ доставки'],
            ['locale' => 'ru', 'key' => 'dp_method_point_title', 'value' => 'Отправить в пункт посылок'],
            ['locale' => 'ru', 'key' => 'dp_method_point_hint', 'value' => 'Получатель заберёт посылку в удобное время.'],
            ['locale' => 'ru', 'key' => 'dp_method_point_button', 'value' => 'Выбрать пункт посылок'],
            ['locale' => 'ru', 'key' => 'dp_method_address_title', 'value' => 'Отправить по адресу'],
            ['locale' => 'ru', 'key' => 'dp_method_address_hint', 'value' => 'Доставим посылку прямо получателю.'],
            ['locale' => 'ru', 'key' => 'dp_method_address_button', 'value' => 'Доставить по адресу'],
            ['locale' => 'ru', 'key' => 'dp_parcel_point', 'value' => 'Пункт посылок'],
            ['locale' => 'ru', 'key' => 'dp_accepted_shipments', 'value' => 'Приём посылок'],
            ['locale' => 'ru', 'key' => 'dp_shipments_standard', 'value' => 'Посылки'],
            ['locale' => 'ru', 'key' => 'dp_shipments_non_standard', 'value' => 'Нестандартные посылки'],
            ['locale' => 'ru', 'key' => 'dp_day_closed', 'value' => 'Не работаем'],
            ['locale' => 'ru', 'key' => 'dp_day_open', 'value' => 'Работаем'],
            ['locale' => 'ru', 'key' => 'dp_lunch_break', 'value' => 'Обеденный перерыв'],
            ['locale' => 'ru', 'key' => 'dp_lunch_yes', 'value' => 'Есть'],
            ['locale' => 'ru', 'key' => 'dp_lunch_no', 'value' => 'Нет'],
            ['locale' => 'ru', 'key' => 'dp_day_monday', 'value' => 'Понедельник'],
            ['locale' => 'ru', 'key' => 'dp_day_tuesday', 'value' => 'Вторник'],
            ['locale' => 'ru', 'key' => 'dp_day_wednesday', 'value' => 'Среда'],
            ['locale' => 'ru', 'key' => 'dp_day_thursday', 'value' => 'Четверг'],
            ['locale' => 'ru', 'key' => 'dp_day_friday', 'value' => 'Пятница'],
            ['locale' => 'ru', 'key' => 'dp_day_saturday', 'value' => 'Суббота'],
            ['locale' => 'ru', 'key' => 'dp_day_sunday', 'value' => 'Воскресенье'],
            ['locale' => 'ru', 'key' => 'dp_copy_to_weekdays', 'value' => 'Применить ко всем будням'],
            ['locale' => 'ru', 'key' => 'dp_accepted_shipments_hint', 'value' => 'Отметьте, какие посылки вы принимаете – это увидят клиенты на карте.'],
            ['locale' => 'ru', 'key' => 'dp_accepted_shipments_required', 'value' => 'Выберите хотя бы один тип посылок.'],
            ['locale' => 'ru', 'key' => 'dp_photo', 'value' => 'Фото пункта посылок'],
            ['locale' => 'ru', 'key' => 'dp_photo_hint', 'value' => 'Показывается в карточке пункта на карте (JPG, PNG или WEBP, до 5 МБ).'],
            ['locale' => 'ru', 'key' => 'dp_photo_empty', 'value' => 'Фото не загружено'],
            ['locale' => 'ru', 'key' => 'dp_photo_upload', 'value' => 'Загрузить фото'],
            ['locale' => 'ru', 'key' => 'dp_photo_change', 'value' => 'Изменить фото'],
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
                'dp_method_title_1',
                'dp_method_title_2',
                'dp_method_point_title',
                'dp_method_point_hint',
                'dp_method_point_button',
                'dp_method_address_title',
                'dp_method_address_hint',
                'dp_method_address_button',
                'dp_parcel_point',
                'dp_accepted_shipments',
                'dp_shipments_standard',
                'dp_shipments_non_standard',
                'dp_day_closed',
                'dp_day_open',
                'dp_lunch_break',
                'dp_lunch_yes',
                'dp_lunch_no',
                'dp_day_monday',
                'dp_day_tuesday',
                'dp_day_wednesday',
                'dp_day_thursday',
                'dp_day_friday',
                'dp_day_saturday',
                'dp_day_sunday',
                'dp_copy_to_weekdays',
                'dp_accepted_shipments_hint',
                'dp_accepted_shipments_required',
                'dp_photo',
                'dp_photo_hint',
                'dp_photo_empty',
                'dp_photo_upload',
                'dp_photo_change',
            ])
            ->delete();
    }
};
