<?php

namespace Database\Seeders;

use App\Models\FaqSection;
use App\Models\FaqItem;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Skyrius 1: Bendri klausimai
        $generalSection = FaqSection::create([
            'name' => [
                'lt' => 'Bendri klausimai',
                'en' => 'General Questions',
                'ru' => 'Общие вопросы'
            ],
            'status' => 'ACTIVE',
            'position' => 1,
        ]);

        FaqItem::create([
            'faq_section_id' => $generalSection->id,
            'name' => [
                'lt' => 'Kas yra SOSVAN?',
                'en' => 'What is SOSVAN?',
                'ru' => 'Что такое SOSVAN?'
            ],
            'description' => [
                'lt' => '<p>SOSVAN yra siuntų pristatymo paslaugų teikėjas, kuris padeda išsiųsti ir gauti siuntas patogiai ir greitai.</p>',
                'en' => '<p>SOSVAN is a package delivery service provider that helps send and receive packages conveniently and quickly.</p>',
                'ru' => '<p>SOSVAN - это поставщик услуг доставки посылок, который помогает отправлять и получать посылки удобно и быстро.</p>'
            ],
            'status' => 'ACTIVE',
            'position' => 1,
            'is_featured' => true,
        ]);

        FaqItem::create([
            'faq_section_id' => $generalSection->id,
            'name' => [
                'lt' => 'Kokiose vietose veikiate?',
                'en' => 'In which locations do you operate?',
                'ru' => 'В каких местах вы работаете?'
            ],
            'description' => [
                'lt' => '<p>Mes veikiame visuose didžiuosiuose Lietuvos miestuose: Vilniuje, Kaune, Klaipėdoje, Šiauliuose, Panevėžyje ir kituose.</p>',
                'en' => '<p>We operate in all major Lithuanian cities: Vilnius, Kaunas, Klaipėda, Šiauliai, Panevėžys and others.</p>',
                'ru' => '<p>Мы работаем во всех крупных городах Литвы: Вильнюсе, Каунасе, Клайпеде, Шяуляе, Паневежисе и других.</p>'
            ],
            'status' => 'ACTIVE',
            'position' => 2,
            'is_featured' => false,
        ]);

        // Skyrius 2: Užsakymai
        $ordersSection = FaqSection::create([
            'name' => [
                'lt' => 'Užsakymai',
                'en' => 'Orders',
                'ru' => 'Заказы'
            ],
            'status' => 'ACTIVE',
            'position' => 2,
        ]);

        FaqItem::create([
            'faq_section_id' => $ordersSection->id,
            'name' => [
                'lt' => 'Kaip užsisakyti siuntą?',
                'en' => 'How to order a package?',
                'ru' => 'Как заказать посылку?'
            ],
            'description' => [
                'lt' => '<p>Užsisakyti siuntą galite mūsų svetainėje arba mobiliojoje aplikacijoje. Tiesiog pasirinkite paėmimo ir pristatymo vietas, įveskite gavėjo duomenis ir apmokėkite paslaugą.</p>',
                'en' => '<p>You can order a package on our website or mobile app. Simply select pickup and delivery locations, enter recipient details and pay for the service.</p>',
                'ru' => '<p>Вы можете заказать посылку на нашем сайте или в мобильном приложении. Просто выберите места получения и доставки, введите данные получателя и оплатите услугу.</p>'
            ],
            'status' => 'ACTIVE',
            'position' => 1,
            'is_featured' => true,
        ]);

        FaqItem::create([
            'faq_section_id' => $ordersSection->id,
            'name' => [
                'lt' => 'Ar galiu atšaukti užsakymą?',
                'en' => 'Can I cancel an order?',
                'ru' => 'Могу ли я отменить заказ?'
            ],
            'description' => [
                'lt' => '<p>Taip, užsakymą galite atšaukti iki tol, kol vairuotojas nepaėmė siuntos. Atšaukus užsakymą, pinigai bus grąžinami per 3-5 darbo dienas.</p>',
                'en' => '<p>Yes, you can cancel an order until the driver has picked up the package. When cancelling an order, money will be refunded within 3-5 business days.</p>',
                'ru' => '<p>Да, вы можете отменить заказ до тех пор, пока водитель не заберет посылку. При отмене заказа деньги будут возвращены в течение 3-5 рабочих дней.</p>'
            ],
            'status' => 'ACTIVE',
            'position' => 2,
            'is_featured' => false,
        ]);

        // Skyrius 3: Kainos (neaktyvus)
        $pricingSection = FaqSection::create([
            'name' => [
                'lt' => 'Kainos',
                'en' => 'Pricing',
                'ru' => 'Цены'
            ],
            'status' => 'DISABLED',
            'position' => 3,
        ]);

        FaqItem::create([
            'faq_section_id' => $pricingSection->id,
            'name' => [
                'lt' => 'Kiek kainuoja pristatymas?',
                'en' => 'How much does delivery cost?',
                'ru' => 'Сколько стоит доставка?'
            ],
            'description' => [
                'lt' => '<p>Pristatymo kaina priklauso nuo atstumo ir siuntos svorio. Tikslią kainą pamatysite užsakymo metu.</p>',
                'en' => '<p>Delivery cost depends on distance and package weight. You will see the exact price during ordering.</p>',
                'ru' => '<p>Стоимость доставки зависит от расстояния и веса посылки. Точную цену вы увидите при оформлении заказа.</p>'
            ],
            'status' => 'DISABLED',
            'position' => 1,
            'is_featured' => false,
        ]);
    }
} 