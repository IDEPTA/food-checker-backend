<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Увлажняющие кремы',
                'parent_id' => null,
                'source_tag' => 'ar:كريمات-مرطبة',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'be:meet',
            ],
            [
                'name' => 'Масло',
                'parent_id' => null,
                'source_tag' => 'be:oil',
            ],
            [
                'name' => 'Соки',
                'parent_id' => null,
                'source_tag' => 'be:Сокі',
            ],
            [
                'name' => 'Хлебцы',
                'parent_id' => null,
                'source_tag' => 'be:Хлебцы',
            ],
            [
                'name' => 'Сахар',
                'parent_id' => null,
                'source_tag' => 'be:Цукар',
            ],
            [
                'name' => 'Растительное масло',
                'parent_id' => null,
                'source_tag' => 'be:алей',
            ],
            [
                'name' => 'Масло',
                'parent_id' => null,
                'source_tag' => 'be:масло',
            ],
            [
                'name' => 'Тостовый хлеб',
                'parent_id' => null,
                'source_tag' => 'be:хлеб-тостввы',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'bg:A',
            ],
            [
                'name' => 'Рамен быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'bg:Instant ramen',
            ],
            [
                'name' => 'Конфета',
                'parent_id' => null,
                'source_tag' => 'bg:Един бонбон',
            ],
            [
                'name' => 'Йогурт',
                'parent_id' => null,
                'source_tag' => 'bg:Йогурт',
            ],
            [
                'name' => 'Рисовые чипсы',
                'parent_id' => null,
                'source_tag' => 'bg:Оризов чипс',
            ],
            [
                'name' => 'Рисовые хлебцы',
                'parent_id' => null,
                'source_tag' => 'bg:Оризовки',
            ],
            [
                'name' => 'Сэндвич',
                'parent_id' => null,
                'source_tag' => 'bg:Сандвич',
            ],
            [
                'name' => 'Варенье',
                'parent_id' => null,
                'source_tag' => 'bg:Сладко',
            ],
            [
                'name' => 'Чипсы со вкусом мексиканского чили',
                'parent_id' => null,
                'source_tag' => 'bg:Чипс-с-вкус-на-мексикански-чили',
            ],
            [
                'name' => '28293993',
                'parent_id' => null,
                'source_tag' => 'bs:28293993',
            ],
            [
                'name' => '8997665454045',
                'parent_id' => null,
                'source_tag' => 'bs:8997665454045',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'bs:kdkgkg',
            ],
            [
                'name' => 'Пиво ИПА',
                'parent_id' => null,
                'source_tag' => 'ca:cervesa-ipa',
            ],
            [
                'name' => 'Рифлёные чипсы',
                'parent_id' => null,
                'source_tag' => 'da:bølge-chips',
            ],
            [
                'name' => 'Хлебные чипсы со вкусом курицы',
                'parent_id' => null,
                'source_tag' => 'de:Brotchips mit Hühner-Aroma',
            ],
            [
                'name' => 'Хлебные чипсы со вкусом колбасы',
                'parent_id' => null,
                'source_tag' => 'de:Brotchips mit Jagdwurst-Aroma',
            ],
            [
                'name' => 'Корм для собак',
                'parent_id' => null,
                'source_tag' => 'de:Hundefutter',
            ],
            [
                'name' => 'Чёрный чай',
                'parent_id' => null,
                'source_tag' => 'de:Schwarzer Tee',
            ],
            [
                'name' => 'Ополаскиватели',
                'parent_id' => null,
                'source_tag' => 'de:Spülung',
            ],
            [
                'name' => 'Веганские продукты',
                'parent_id' => null,
                'source_tag' => 'de:Vegan',
            ],
            [
                'name' => 'Пшеничная каша',
                'parent_id' => null,
                'source_tag' => 'de:Weizenbrei',
            ],
            [
                'name' => 'Пшеничная крупа',
                'parent_id' => null,
                'source_tag' => 'de:Weizengrütze',
            ],
            [
                'name' => 'Хлебные чипсы со вкусом сыра',
                'parent_id' => null,
                'source_tag' => 'de:brotchips-mit-käse-aroma',
            ],
            [
                'name' => 'Карамельный соус',
                'parent_id' => null,
                'source_tag' => 'de:caramel-sauce',
            ],
            [
                'name' => 'Крем из фундука со сливками',
                'parent_id' => null,
                'source_tag' => 'de:haselnusscrème-mit-haselnusssahne',
            ],
            [
                'name' => 'Пудинг пастеризованный со взбитыми сливками гранд десерт ваниль массовая доля жира 47',
                'parent_id' => null,
                'source_tag' => 'de:пудинг-пастеризованный-со-взбитыми-сливками-гранд-десерт-ваниль-массовая-доля-жира-47',
            ],
            [
                'name' => 'Алкоголь',
                'parent_id' => null,
                'source_tag' => 'el:Αλκοόλ',
            ],
            [
                'name' => 'Белый сыр',
                'parent_id' => null,
                'source_tag' => 'el:Λευκό τυρι',
            ],
            [
                'name' => '10% красное вино',
                'parent_id' => null,
                'source_tag' => 'en:10-red-wine',
            ],
            [
                'name' => '100% подсолнечное рафинированное дезодорированное вымороженное масло гост 1129 2013 первый сорт',
                'parent_id' => null,
                'source_tag' => 'en:100%-подсолнечное-рафинированное-дезодорированное-вымороженное-масло-гост-1129-2013-первый-сорт',
            ],
            [
                'name' => '100 апельсиново манговый сок',
                'parent_id' => null,
                'source_tag' => 'en:100-апельсиново-манговый-сок',
            ],
            [
                'name' => 'Розовое вино 11',
                'parent_id' => null,
                'source_tag' => 'en:11-rose-wine',
            ],
            [
                'name' => '13% красное вино',
                'parent_id' => null,
                'source_tag' => 'en:13-red-wine',
            ],
            [
                'name' => 'Шампуни «2 в 1»',
                'parent_id' => null,
                'source_tag' => 'en:2-in-1-shampoos',
            ],
            [
                'name' => '4% до 6% пастеризованное',
                'parent_id' => null,
                'source_tag' => 'en:4% до 6% пастеризованное',
            ],
            [
                'name' => '5',
                'parent_id' => null,
                'source_tag' => 'en:5',
            ],
            [
                'name' => 'Пиво 5',
                'parent_id' => null,
                'source_tag' => 'en:5-beer',
            ],
            [
                'name' => 'Слабосолёные смеси растительных и животных жиров жирностью 50–63 %',
                'parent_id' => null,
                'source_tag' => 'en:50-63-lightly-salted-blended-fat-with-vegetable-and-animal-origins',
            ],
            [
                'name' => 'Майонез жирностью 70 %',
                'parent_id' => null,
                'source_tag' => 'en:70-fat-mayonnaise',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:76thhhgg',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:997552-1910-too-04-2015',
            ],
            [
                'name' => 'Аперитивы',
                'parent_id' => null,
                'source_tag' => 'en:Apéritif',
            ],
            [
                'name' => 'Сухие молочные смеси для детей от 12 месяцев',
                'parent_id' => null,
                'source_tag' => 'en:Baby milks in powder (12+ months)',
            ],
            [
                'name' => 'Хлебобулочные изделия',
                'parent_id' => null,
                'source_tag' => 'en:Bakery',
            ],
            [
                'name' => 'Шоколадные батончики с орехами',
                'parent_id' => null,
                'source_tag' => 'en:Barres chocolatées aux fruits oléagineux',
            ],
            [
                'name' => 'Алкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:Bebidas alcohólicas',
            ],
            [
                'name' => 'Напитки с грейпфрутом',
                'parent_id' => null,
                'source_tag' => 'en:Beverages with grapefruit',
            ],
            [
                'name' => 'Сухарики из чёрного хлеба со вкусом икры',
                'parent_id' => null,
                'source_tag' => 'en:Black bread croutons with caviar flavour',
            ],
            [
                'name' => 'Блины',
                'parent_id' => null,
                'source_tag' => 'en:Blini',
            ],
            [
                'name' => 'Бонефетти',
                'parent_id' => null,
                'source_tag' => 'en:Bonefetti',
            ],
            [
                'name' => 'Батончики из сухих завтраков',
                'parent_id' => null,
                'source_tag' => 'en:Breakfast cereal bar',
            ],
            [
                'name' => 'Запеканки',
                'parent_id' => null,
                'source_tag' => 'en:Casseroles',
            ],
            [
                'name' => 'Сыры из России',
                'parent_id' => null,
                'source_tag' => 'en:Cheeses from Russia',
            ],
            [
                'name' => 'Шоколад с печеньем',
                'parent_id' => null,
                'source_tag' => 'en:Chocolate with biscuits',
            ],
            [
                'name' => 'Шоколад с миндалём',
                'parent_id' => null,
                'source_tag' => 'en:Chocolates con almendras',
            ],
            [
                'name' => 'Напитки со вкусом колы',
                'parent_id' => null,
                'source_tag' => 'en:Cola beverages',
            ],
            [
                'name' => 'Косметические средства',
                'parent_id' => null,
                'source_tag' => 'en:Cosmetic products',
            ],
            [
                'name' => 'Творожная запеканка',
                'parent_id' => null,
                'source_tag' => 'en:Cottage cheese casserole',
            ],
            [
                'name' => 'Десерты',
                'parent_id' => null,
                'source_tag' => 'en:Desert',
            ],
            [
                'name' => 'Десерты',
                'parent_id' => null,
                'source_tag' => 'en:Deserts',
            ],
            [
                'name' => 'Докторская колбаса',
                'parent_id' => null,
                'source_tag' => 'en:Doctor\'s sausages',
            ],
            [
                'name' => 'Сырокопчёная колбаса',
                'parent_id' => null,
                'source_tag' => 'en:Dry-smoked sausage',
            ],
            [
                'name' => 'Сладости',
                'parent_id' => null,
                'source_tag' => 'en:Dulces',
            ],
            [
                'name' => 'Энергия',
                'parent_id' => null,
                'source_tag' => 'en:Energy',
            ],
            [
                'name' => 'Детское питание',
                'parent_id' => null,
                'source_tag' => 'en:Food for children',
            ],
            [
                'name' => 'Фруктовое пюре',
                'parent_id' => null,
                'source_tag' => 'en:Fruit puree',
            ],
            [
                'name' => 'Глазированные вафли',
                'parent_id' => null,
                'source_tag' => 'en:Glazed waffles',
            ],
            [
                'name' => 'Бакалея',
                'parent_id' => null,
                'source_tag' => 'en:Groceries',
            ],
            [
                'name' => 'Увлажняющие кремы для рук',
                'parent_id' => null,
                'source_tag' => 'en:Hand-moisturiser',
            ],
            [
                'name' => 'Ореховая паста с какао',
                'parent_id' => null,
                'source_tag' => 'en:Hazelnut spread with cocoa',
            ],
            [
                'name' => 'Медовые сиропы',
                'parent_id' => null,
                'source_tag' => 'en:Honey syrops',
            ],
            [
                'name' => 'Соки',
                'parent_id' => null,
                'source_tag' => 'en:Juices',
            ],
            [
                'name' => 'Кремы для рук',
                'parent_id' => null,
                'source_tag' => 'en:Kremy do rąk',
            ],
            [
                'name' => 'Овсяные каши',
                'parent_id' => null,
                'source_tag' => 'en:Oatmeal porridges',
            ],
            [
                'name' => 'Окрошка',
                'parent_id' => null,
                'source_tag' => 'en:Okroshka',
            ],
            [
                'name' => 'Открытые данные о товарах',
                'parent_id' => null,
                'source_tag' => 'en:Open-products-facts',
            ],
            [
                'name' => 'Плов',
                'parent_id' => null,
                'source_tag' => 'en:Pilaf',
            ],
            [
                'name' => 'Растительные продукты и напитки: шоколадный овсяный напиток',
                'parent_id' => null,
                'source_tag' => 'en:Plant-based foods and beverages  Plant-based foods  Напиток овсяный шоколадный  oat-milks',
            ],
            [
                'name' => 'Поке',
                'parent_id' => null,
                'source_tag' => 'en:Poke',
            ],
            [
                'name' => 'Поке',
                'parent_id' => null,
                'source_tag' => 'en:Pokes',
            ],
            [
                'name' => 'Киши с курицей',
                'parent_id' => null,
                'source_tag' => 'en:Quiches with chicken',
            ],
            [
                'name' => 'Салат',
                'parent_id' => null,
                'source_tag' => 'en:Salad',
            ],
            [
                'name' => 'Салаты',
                'parent_id' => null,
                'source_tag' => 'en:Salads',
            ],
            [
                'name' => 'Сардины',
                'parent_id' => null,
                'source_tag' => 'en:Sardin',
            ],
            [
                'name' => 'Шаурма',
                'parent_id' => null,
                'source_tag' => 'en:Shawarma wraps',
            ],
            [
                'name' => 'Сидр',
                'parent_id' => null,
                'source_tag' => 'en:Sidras',
            ],
            [
                'name' => 'Солёные снеки',
                'parent_id' => null,
                'source_tag' => 'en:Snacks-salés',
            ],
            [
                'name' => 'Соусы',
                'parent_id' => null,
                'source_tag' => 'en:Souce',
            ],
            [
                'name' => 'Хрустящие хлебцы на закваске',
                'parent_id' => null,
                'source_tag' => 'en:Sourdough crisp bread',
            ],
            [
                'name' => 'Соевый напиток с добавлением кальция и витаминов',
                'parent_id' => null,
                'source_tag' => 'en:Soya drink with added calcium and vitamins',
            ],
            [
                'name' => 'Смеси спагетти',
                'parent_id' => null,
                'source_tag' => 'en:Spaghetti mix',
            ],
            [
                'name' => 'Без сахара',
                'parent_id' => null,
                'source_tag' => 'en:Sugar-free',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:Super',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:Super2',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:Superr',
            ],
            [
                'name' => 'Сырники',
                'parent_id' => null,
                'source_tag' => 'en:Syrniki',
            ],
            [
                'name' => 'Смеси для тайского чая',
                'parent_id' => null,
                'source_tag' => 'en:Thai tea mix',
            ],
            [
                'name' => 'Солёное тонкое печенье',
                'parent_id' => null,
                'source_tag' => 'en:Tuiles-salées',
            ],
            [
                'name' => 'Творог',
                'parent_id' => null,
                'source_tag' => 'en:Tvorog',
            ],
            [
                'name' => 'Ванильные бисквиты',
                'parent_id' => null,
                'source_tag' => 'en:Vanilla sponge cakes',
            ],
            [
                'name' => 'Обработанные замороженные овощи',
                'parent_id' => null,
                'source_tag' => 'en:Vegetables - Prepared/Processed (Frozen)',
            ],
            [
                'name' => 'Необработанные овощи длительного хранения',
                'parent_id' => null,
                'source_tag' => 'en:Vegetables - Unprepared/Unprocessed (Shelf Stable)',
            ],
            [
                'name' => 'Сывороточный белок',
                'parent_id' => null,
                'source_tag' => 'en:Whey protein',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:a',
            ],
            [
                'name' => 'Аббатские эли',
                'parent_id' => null,
                'source_tag' => 'en:abbey-ales',
            ],
            [
                'name' => 'Клеи и герметики',
                'parent_id' => null,
                'source_tag' => 'en:adhesives-sealants',
            ],
            [
                'name' => 'Пористый молочный шоколад',
                'parent_id' => null,
                'source_tag' => 'en:aerated-milk-chocolate',
            ],
            [
                'name' => 'Агар-агар',
                'parent_id' => null,
                'source_tag' => 'en:agar-agar',
            ],
            [
                'name' => 'Алкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:alcoholic-beverages',
            ],
            [
                'name' => 'Эли',
                'parent_id' => null,
                'source_tag' => 'en:ales',
            ],
            [
                'name' => 'Универсальные чистящие средства',
                'parent_id' => null,
                'source_tag' => 'en:all-purpose-cleaners',
            ],
            [
                'name' => 'Душистый перец',
                'parent_id' => null,
                'source_tag' => 'en:allspice',
            ],
            [
                'name' => 'Миндальное молоко',
                'parent_id' => null,
                'source_tag' => 'en:almond-based-drinks',
            ],
            [
                'name' => 'Миндальная паста',
                'parent_id' => null,
                'source_tag' => 'en:almond-paste',
            ],
            [
                'name' => 'Миндаль',
                'parent_id' => null,
                'source_tag' => 'en:almonds',
            ],
            [
                'name' => 'Напитки с алоэ вера',
                'parent_id' => null,
                'source_tag' => 'en:aloe-vera-drinks',
            ],
            [
                'name' => 'животные жиры',
                'parent_id' => null,
                'source_tag' => 'en:animal-fats',
            ],
            [
                'name' => 'Антиперспиранты',
                'parent_id' => null,
                'source_tag' => 'en:anti-perspirants',
            ],
            [
                'name' => 'Антислеживающие добавки',
                'parent_id' => null,
                'source_tag' => 'en:anticaking-agents',
            ],
            [
                'name' => 'Жаропонижающие средства',
                'parent_id' => null,
                'source_tag' => 'en:antipyretic',
            ],
            [
                'name' => 'Аксессуары для одежды',
                'parent_id' => null,
                'source_tag' => 'en:apparel-accessories',
            ],
            [
                'name' => 'Аппетайзеры',
                'parent_id' => null,
                'source_tag' => 'en:appetizers',
            ],
            [
                'name' => 'Яблочные компоты',
                'parent_id' => null,
                'source_tag' => 'en:apple-compotes',
            ],
            [
                'name' => 'Яблочные соки',
                'parent_id' => null,
                'source_tag' => 'en:apple-juices',
            ],
            [
                'name' => 'Яблочные соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:apple-juices-from-concentrate',
            ],
            [
                'name' => 'Нектары яблочные',
                'parent_id' => null,
                'source_tag' => 'en:apple-nectars',
            ],
            [
                'name' => 'Яблоки',
                'parent_id' => null,
                'source_tag' => 'en:apples',
            ],
            [
                'name' => 'Абрикосовые джемы',
                'parent_id' => null,
                'source_tag' => 'en:apricot-jams',
            ],
            [
                'name' => 'Абрикосовые нектары',
                'parent_id' => null,
                'source_tag' => 'en:apricot-nectars',
            ],
            [
                'name' => 'Абрикосы',
                'parent_id' => null,
                'source_tag' => 'en:apricots',
            ],
            [
                'name' => 'Кофе арабика в зёрнах',
                'parent_id' => null,
                'source_tag' => 'en:arabica-coffee-beans',
            ],
            [
                'name' => 'Арабика кофе',
                'parent_id' => null,
                'source_tag' => 'en:arabica-coffees',
            ],
            [
                'name' => 'Пряные растения',
                'parent_id' => null,
                'source_tag' => 'en:aromatic-plants',
            ],
            [
                'name' => 'Ароматные сорта риса',
                'parent_id' => null,
                'source_tag' => 'en:aromatic-rices',
            ],
            [
                'name' => 'Соусы аррабьята',
                'parent_id' => null,
                'source_tag' => 'en:arrabbiata-sauces',
            ],
            [
                'name' => 'Материалы для творчества',
                'parent_id' => null,
                'source_tag' => 'en:art-crafting-materials',
            ],
            [
                'name' => 'Искусственные заменители сахара',
                'parent_id' => null,
                'source_tag' => 'en:artificial-sugar-substitutes',
            ],
            [
                'name' => 'Напитки с искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:artificially-sweetened-beverages',
            ],
            [
                'name' => 'Ремесленные продукты',
                'parent_id' => null,
                'source_tag' => 'en:artisan-products',
            ],
            [
                'name' => 'Ремесленные крепкие алкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:artisanal-spirits',
            ],
            [
                'name' => 'Товары для рукоделия',
                'parent_id' => null,
                'source_tag' => 'en:arts-crafts',
            ],
            [
                'name' => 'Искусство и развлечения',
                'parent_id' => null,
                'source_tag' => 'en:arts-entertainment',
            ],
            [
                'name' => 'Аскорбиновая кислота',
                'parent_id' => null,
                'source_tag' => 'en:ascorbic acid',
            ],
            [
                'name' => 'Аскорбиновая кислота',
                'parent_id' => null,
                'source_tag' => 'en:ascorbic-acids',
            ],
            [
                'name' => 'Заливное',
                'parent_id' => null,
                'source_tag' => 'en:aspic',
            ],
            [
                'name' => 'Ассорти шоколадных конфет',
                'parent_id' => null,
                'source_tag' => 'en:assorted-chocolate-candies',
            ],
            [
                'name' => 'Шоколадное ассорти',
                'parent_id' => null,
                'source_tag' => 'en:assorted-chocolates',
            ],
            [
                'name' => 'Аудиотехника',
                'parent_id' => null,
                'source_tag' => 'en:audio',
            ],
            [
                'name' => 'Аудиокомпоненты',
                'parent_id' => null,
                'source_tag' => 'en:audio-components',
            ],
            [
                'name' => 'Масла авокадо',
                'parent_id' => null,
                'source_tag' => 'en:avocado-oils',
            ],
            [
                'name' => 'Айран',
                'parent_id' => null,
                'source_tag' => 'en:ayran',
            ],
            [
                'name' => 'Напитки для детей',
                'parent_id' => null,
                'source_tag' => 'en:baby-drinks',
            ],
            [
                'name' => 'Молочные смеси для детей от 5 месяцев',
                'parent_id' => null,
                'source_tag' => 'en:baby-follow-on-milk-from-5-months',
            ],
            [
                'name' => 'Детское питание',
                'parent_id' => null,
                'source_tag' => 'en:baby-foods',
            ],
            [
                'name' => 'Фруктовые десерты для детей',
                'parent_id' => null,
                'source_tag' => 'en:baby-fruit-desserts',
            ],
            [
                'name' => 'Детские молочные смеси',
                'parent_id' => null,
                'source_tag' => 'en:baby-milks',
            ],
            [
                'name' => 'Сухие детские молочные смеси',
                'parent_id' => null,
                'source_tag' => 'en:baby-milks-in-powder',
            ],
            [
                'name' => 'Бекон',
                'parent_id' => null,
                'source_tag' => 'en:bacon',
            ],
            [
                'name' => 'Ломтики бекона',
                'parent_id' => null,
                'source_tag' => 'en:bacon-rashers',
            ],
            [
                'name' => 'Бейглы',
                'parent_id' => null,
                'source_tag' => 'en:bagel-breads',
            ],
            [
                'name' => 'Французский багет',
                'parent_id' => null,
                'source_tag' => 'en:baguettes',
            ],
            [
                'name' => 'Запечённая фасоль в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'en:baked-beans-in-tomato-sauce',
            ],
            [
                'name' => 'Молоко топлёное',
                'parent_id' => null,
                'source_tag' => 'en:baked-milk',
            ],
            [
                'name' => 'Пекарские дрожжи',
                'parent_id' => null,
                'source_tag' => 'en:baker-s-yeast',
            ],
            [
                'name' => 'Разрыхлители теста',
                'parent_id' => null,
                'source_tag' => 'en:baking-powder-or-raising-agent',
            ],
            [
                'name' => 'Бананы',
                'parent_id' => null,
                'source_tag' => 'en:bananas',
            ],
            [
                'name' => 'Чипсы со вкусом барбекю',
                'parent_id' => null,
                'source_tag' => 'en:barbecue-crisps',
            ],
            [
                'name' => 'Ячмень',
                'parent_id' => null,
                'source_tag' => 'en:barley',
            ],
            [
                'name' => 'Батончики',
                'parent_id' => null,
                'source_tag' => 'en:bars',
            ],
            [
                'name' => 'Батончики в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:bars-covered-with-chocolate',
            ],
            [
                'name' => 'Рис Басмати',
                'parent_id' => null,
                'source_tag' => 'en:basmati-rices',
            ],
            [
                'name' => 'Батарейки',
                'parent_id' => null,
                'source_tag' => 'en:batteries',
            ],
            [
                'name' => 'Лавровый лист',
                'parent_id' => null,
                'source_tag' => 'en:bay-laurel',
            ],
            [
                'name' => 'Соевый творог',
                'parent_id' => null,
                'source_tag' => 'en:beancurd',
            ],
            [
                'name' => 'Продукция пчеловодства',
                'parent_id' => null,
                'source_tag' => 'en:bee-products',
            ],
            [
                'name' => 'Говядина',
                'parent_id' => null,
                'source_tag' => 'en:beef',
            ],
            [
                'name' => 'Говядина и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:beef-and-its-products',
            ],
            [
                'name' => 'Стейки из говяжьей рёберной части',
                'parent_id' => null,
                'source_tag' => 'en:beef-rib-steak',
            ],
            [
                'name' => 'Стейки из говяжьего филе',
                'parent_id' => null,
                'source_tag' => 'en:beef-sirloin-steak',
            ],
            [
                'name' => 'Алкогольные напитки на основе пива',
                'parent_id' => null,
                'source_tag' => 'en:beer-based-alcoholic-beverages',
            ],
            [
                'name' => 'пиво',
                'parent_id' => null,
                'source_tag' => 'en:beers',
            ],
            [
                'name' => 'Немецкое пиво',
                'parent_id' => null,
                'source_tag' => 'en:beers-from-germany',
            ],
            [
                'name' => 'Фруктовое пиво',
                'parent_id' => null,
                'source_tag' => 'en:beers-with-fruits',
            ],
            [
                'name' => 'Бельгийское пиво',
                'parent_id' => null,
                'source_tag' => 'en:belgian-beers',
            ],
            [
                'name' => 'Бельгийские эли дуббель',
                'parent_id' => null,
                'source_tag' => 'en:belgian-style-dubbel-ales',
            ],
            [
                'name' => 'Чёрный чай с бергамотом',
                'parent_id' => null,
                'source_tag' => 'en:bergamot-flavored-black-teas',
            ],
            [
                'name' => 'Ягоды',
                'parent_id' => null,
                'source_tag' => 'en:berries',
            ],
            [
                'name' => 'Варенье из ягод',
                'parent_id' => null,
                'source_tag' => 'en:berry-jams',
            ],
            [
                'name' => 'Основы для приготовления напитков',
                'parent_id' => null,
                'source_tag' => 'en:beverage-preparations',
            ],
            [
                'name' => 'Напитки',
                'parent_id' => null,
                'source_tag' => 'en:beverages',
            ],
            [
                'name' => 'Напитки и основы для напитков',
                'parent_id' => null,
                'source_tag' => 'en:beverages-and-beverages-preparations',
            ],
            [
                'name' => 'Напитки с клюквой',
                'parent_id' => null,
                'source_tag' => 'en:beverages-with-cranberry',
            ],
            [
                'name' => 'Пищевая сода',
                'parent_id' => null,
                'source_tag' => 'en:bicarbonates-of-soda',
            ],
            [
                'name' => 'Йогурты с бифидобактериями',
                'parent_id' => null,
                'source_tag' => 'en:bifidus-yogurts',
            ],
            [
                'name' => 'Черничные джемы',
                'parent_id' => null,
                'source_tag' => 'en:bilberries-jams',
            ],
            [
                'name' => 'Биометрические приборы',
                'parent_id' => null,
                'source_tag' => 'en:biometric-monitors',
            ],
            [
                'name' => 'Печенье с фруктовой начинкой',
                'parent_id' => null,
                'source_tag' => 'en:biscuit-filled-with-fruit-paste',
            ],
            [
                'name' => 'Печенье с шоколадной плиткой',
                'parent_id' => null,
                'source_tag' => 'en:biscuit-with-a-chocolate-bar-covering',
            ],
            [
                'name' => 'Печенье с плиткой молочного шоколада',
                'parent_id' => null,
                'source_tag' => 'en:biscuit-with-a-milk-chocolate-bar-covering',
            ],
            [
                'name' => 'Печенье в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:biscuit-with-chocolate-covering',
            ],
            [
                'name' => 'Печенье с молоком',
                'parent_id' => null,
                'source_tag' => 'en:biscuit-with-milk',
            ],
            [
                'name' => 'бисквит',
                'parent_id' => null,
                'source_tag' => 'en:biscuits',
            ],
            [
                'name' => 'Пироги и печенье',
                'parent_id' => null,
                'source_tag' => 'en:biscuits-and-cakes',
            ],
            [
                'name' => 'Печенье и крекеры',
                'parent_id' => null,
                'source_tag' => 'en:biscuits-and-crackers',
            ],
            [
                'name' => 'Печенье длительного хранения',
                'parent_id' => null,
                'source_tag' => 'en:biscuits-cookies-shelf-stable',
            ],
            [
                'name' => 'Сухарики из чёрного хлеба со вкусом краба',
                'parent_id' => null,
                'source_tag' => 'en:black-bread-croutons-with-crab-flavour',
            ],
            [
                'name' => 'Нарезанные маслины',
                'parent_id' => null,
                'source_tag' => 'en:black-chopped-olives',
            ],
            [
                'name' => 'Маслины чёрные',
                'parent_id' => null,
                'source_tag' => 'en:black-olives',
            ],
            [
                'name' => 'Чёрный перец горошком',
                'parent_id' => null,
                'source_tag' => 'en:black-peppercorns',
            ],
            [
                'name' => 'перец-чёрный',
                'parent_id' => null,
                'source_tag' => 'en:black-peppers',
            ],
            [
                'name' => 'Чёрные маслины без косточки',
                'parent_id' => null,
                'source_tag' => 'en:black-pitted-olives',
            ],
            [
                'name' => 'Чай чёрный',
                'parent_id' => null,
                'source_tag' => 'en:black-teas',
            ],
            [
                'name' => 'Купажированный шотландский виски',
                'parent_id' => null,
                'source_tag' => 'en:blended-scotch-whisky',
            ],
            [
                'name' => 'Купажированный виски',
                'parent_id' => null,
                'source_tag' => 'en:blended-whisky',
            ],
            [
                'name' => 'Сыры с голубой плесенью',
                'parent_id' => null,
                'source_tag' => 'en:blue-veined-cheeses',
            ],
            [
                'name' => 'Средства для тела',
                'parent_id' => null,
                'source_tag' => 'en:body',
            ],
            [
                'name' => 'Кремы для тела',
                'parent_id' => null,
                'source_tag' => 'en:body-creams',
            ],
            [
                'name' => 'Напольные весы',
                'parent_id' => null,
                'source_tag' => 'en:body-weight-scales',
            ],
            [
                'name' => 'Добавки для бодибилдинга',
                'parent_id' => null,
                'source_tag' => 'en:bodybuilding-supplements',
            ],
            [
                'name' => 'Соусы болоньезе',
                'parent_id' => null,
                'source_tag' => 'en:bolognese-sauces',
            ],
            [
                'name' => 'Конфеты',
                'parent_id' => null,
                'source_tag' => 'en:bonbons',
            ],
            [
                'name' => 'Книги',
                'parent_id' => null,
                'source_tag' => 'en:books',
            ],
            [
                'name' => 'Газированная вода «Арканс» средней минерализации',
                'parent_id' => null,
                'source_tag' => 'en:bottled-averagely-mineralized-sparkling-water-arcens',
            ],
            [
                'name' => 'Бульонные кубики',
                'parent_id' => null,
                'source_tag' => 'en:bouillon-cubes',
            ],
            [
                'name' => 'Отруби',
                'parent_id' => null,
                'source_tag' => 'en:bran',
            ],
            [
                'name' => 'Хлеб с отрубями',
                'parent_id' => null,
                'source_tag' => 'en:bran-bread',
            ],
            [
                'name' => 'Панировочные сухари',
                'parent_id' => null,
                'source_tag' => 'en:bread-crumbs',
            ],
            [
                'name' => 'Мука хлебопекарная',
                'parent_id' => null,
                'source_tag' => 'en:bread-flours',
            ],
            [
                'name' => 'Буха́нка',
                'parent_id' => null,
                'source_tag' => 'en:bread-loaves',
            ],
            [
                'name' => 'Булочки',
                'parent_id' => null,
                'source_tag' => 'en:bread-rolls',
            ],
            [
                'name' => 'Хлеб белый из пшеничной муки высшего сорта ГОСТ 26987-86',
                'parent_id' => null,
                'source_tag' => 'en:bread-white-from-wheat-flour-of-the-highest-grade-gost-26987-86',
            ],
            [
                'name' => 'Курица в панировке',
                'parent_id' => null,
                'source_tag' => 'en:breaded-chicken',
            ],
            [
                'name' => 'Куриные котлеты в панировке',
                'parent_id' => null,
                'source_tag' => 'en:breaded-chicken-cutlets',
            ],
            [
                'name' => 'Рыба в панировке',
                'parent_id' => null,
                'source_tag' => 'en:breaded-fish',
            ],
            [
                'name' => 'Мясные котлеты в панировке',
                'parent_id' => null,
                'source_tag' => 'en:breaded-meat-cutlets',
            ],
            [
                'name' => 'Хлебные продукты',
                'parent_id' => null,
                'source_tag' => 'en:breaded-products',
            ],
            [
                'name' => 'Хлеб',
                'parent_id' => null,
                'source_tag' => 'en:breads',
            ],
            [
                'name' => 'Хлеб с семенами',
                'parent_id' => null,
                'source_tag' => 'en:breads-with-seeds',
            ],
            [
                'name' => 'Гриссини',
                'parent_id' => null,
                'source_tag' => 'en:breadsticks',
            ],
            [
                'name' => 'Хлопья к завтраку',
                'parent_id' => null,
                'source_tag' => 'en:breakfast-cereals',
            ],
            [
                'name' => 'Сухие завтраки с шоколадной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:breakfast-cereals-filled-with-chocolate',
            ],
            [
                'name' => 'Сухие завтраки без обогащения витаминами и минеральными веществами',
                'parent_id' => null,
                'source_tag' => 'en:breakfast-cereals-not-fortified-with-vitamins-and-chemical-elements',
            ],
            [
                'name' => 'На завтрак',
                'parent_id' => null,
                'source_tag' => 'en:breakfasts',
            ],
            [
                'name' => 'Рассольные сыры',
                'parent_id' => null,
                'source_tag' => 'en:brined-cheeses',
            ],
            [
                'name' => 'брокколи',
                'parent_id' => null,
                'source_tag' => 'en:broccoli',
            ],
            [
                'name' => 'бульон',
                'parent_id' => null,
                'source_tag' => 'en:broths',
            ],
            [
                'name' => 'Бурый рис',
                'parent_id' => null,
                'source_tag' => 'en:brown-rices',
            ],
            [
                'name' => 'Коричневый сахар',
                'parent_id' => null,
                'source_tag' => 'en:brown-sugars',
            ],
            [
                'name' => 'Брауни',
                'parent_id' => null,
                'source_tag' => 'en:brownies',
            ],
            [
                'name' => 'Брюссельская капуста',
                'parent_id' => null,
                'source_tag' => 'en:brussels-sprouts',
            ],
            [
                'name' => 'Гречиха посевная',
                'parent_id' => null,
                'source_tag' => 'en:buckwheat',
            ],
            [
                'name' => 'Гречневые напитки',
                'parent_id' => null,
                'source_tag' => 'en:buckwheat-based-drinks',
            ],
            [
                'name' => 'Гречневые хлопья',
                'parent_id' => null,
                'source_tag' => 'en:buckwheat-flakes',
            ],
            [
                'name' => 'Гречневые крупы',
                'parent_id' => null,
                'source_tag' => 'en:buckwheat-groats',
            ],
            [
                'name' => 'Строительные расходные материалы',
                'parent_id' => null,
                'source_tag' => 'en:building-consumables',
            ],
            [
                'name' => 'Строительные материалы',
                'parent_id' => null,
                'source_tag' => 'en:building-materials',
            ],
            [
                'name' => 'Болгарские мясные продукты',
                'parent_id' => null,
                'source_tag' => 'en:bulgarian-meat-products',
            ],
            [
                'name' => 'булгур',
                'parent_id' => null,
                'source_tag' => 'en:bulgur',
            ],
            [
                'name' => 'Развесные товары',
                'parent_id' => null,
                'source_tag' => 'en:bulk',
            ],
            [
                'name' => 'Товары для бизнеса и промышленности',
                'parent_id' => null,
                'source_tag' => 'en:business-industrial',
            ],
            [
                'name' => 'Молочный жир',
                'parent_id' => null,
                'source_tag' => 'en:butter-fat',
            ],
            [
                'name' => 'Пахта',
                'parent_id' => null,
                'source_tag' => 'en:buttermilks',
            ],
            [
                'name' => 'масло сливочное',
                'parent_id' => null,
                'source_tag' => 'en:butters',
            ],
            [
                'name' => 'Капуста',
                'parent_id' => null,
                'source_tag' => 'en:cabbages',
            ],
            [
                'name' => 'Салаты «Цезарь»',
                'parent_id' => null,
                'source_tag' => 'en:caesar-salads',
            ],
            [
                'name' => 'Кофеинсодержащие продукты',
                'parent_id' => null,
                'source_tag' => 'en:caffeinic',
            ],
            [
                'name' => 'пирожное',
                'parent_id' => null,
                'source_tag' => 'en:cakes',
            ],
            [
                'name' => 'Кальмар',
                'parent_id' => null,
                'source_tag' => 'en:calamari',
            ],
            [
                'name' => 'Сыр Камамбер',
                'parent_id' => null,
                'source_tag' => 'en:camemberts',
            ],
            [
                'name' => 'Сладости',
                'parent_id' => null,
                'source_tag' => 'en:candies',
            ],
            [
                'name' => 'Шоколадные плитки',
                'parent_id' => null,
                'source_tag' => 'en:candy-chocolate-bars',
            ],
            [
                'name' => 'Шоколадные батончики с молочным кремом',
                'parent_id' => null,
                'source_tag' => 'en:candy-chocolate-bars-filled-with-a-dairy-cream',
            ],
            [
                'name' => 'Шоколадные батончики с карамелью и арахисом',
                'parent_id' => null,
                'source_tag' => 'en:candy-chocolate-bars-filled-with-caramel-and-peanuts',
            ],
            [
                'name' => 'Тростниковый сахар',
                'parent_id' => null,
                'source_tag' => 'en:cane-sugar',
            ],
            [
                'name' => 'Консервированные зерновые',
                'parent_id' => null,
                'source_tag' => 'en:canned-cereals',
            ],
            [
                'name' => 'Консервированные шампиньоны',
                'parent_id' => null,
                'source_tag' => 'en:canned-champignon-mushrooms',
            ],
            [
                'name' => 'Консервированный нут',
                'parent_id' => null,
                'source_tag' => 'en:canned-chickpeas',
            ],
            [
                'name' => 'Консервированная печень трески',
                'parent_id' => null,
                'source_tag' => 'en:canned-cod-liver',
            ],
            [
                'name' => 'Бобы в консервах',
                'parent_id' => null,
                'source_tag' => 'en:canned-common-beans',
            ],
            [
                'name' => 'Консервированая кукуруза',
                'parent_id' => null,
                'source_tag' => 'en:canned-corn',
            ],
            [
                'name' => 'Рыбные консервы',
                'parent_id' => null,
                'source_tag' => 'en:canned-fishes',
            ],
            [
                'name' => 'Консервы',
                'parent_id' => null,
                'source_tag' => 'en:canned-foods',
            ],
            [
                'name' => 'Консервированные фрукты',
                'parent_id' => null,
                'source_tag' => 'en:canned-fruits',
            ],
            [
                'name' => 'Консервированная сельдь',
                'parent_id' => null,
                'source_tag' => 'en:canned-herrings',
            ],
            [
                'name' => 'Консервированная фасоль',
                'parent_id' => null,
                'source_tag' => 'en:canned-kidney-common-beans',
            ],
            [
                'name' => 'Бобовые в консервах',
                'parent_id' => null,
                'source_tag' => 'en:canned-legumes',
            ],
            [
                'name' => 'Консервированная чечевица',
                'parent_id' => null,
                'source_tag' => 'en:canned-lentils',
            ],
            [
                'name' => 'Консервированные блюда',
                'parent_id' => null,
                'source_tag' => 'en:canned-meals',
            ],
            [
                'name' => 'Консервированное мясо',
                'parent_id' => null,
                'source_tag' => 'en:canned-meats',
            ],
            [
                'name' => 'Консервированные грибы',
                'parent_id' => null,
                'source_tag' => 'en:canned-mushrooms',
            ],
            [
                'name' => 'Консервы из сайры тихоокеанской',
                'parent_id' => null,
                'source_tag' => 'en:canned-pacific-sauries',
            ],
            [
                'name' => 'Горошек консервированный',
                'parent_id' => null,
                'source_tag' => 'en:canned-peas',
            ],
            [
                'name' => 'Консервированный перец',
                'parent_id' => null,
                'source_tag' => 'en:canned-peppers',
            ],
            [
                'name' => 'Консервы из растительных продуктов',
                'parent_id' => null,
                'source_tag' => 'en:canned-plant-based-foods',
            ],
            [
                'name' => 'Консервированные готовые салаты',
                'parent_id' => null,
                'source_tag' => 'en:canned-prepared-salads',
            ],
            [
                'name' => 'Консервированный лосось',
                'parent_id' => null,
                'source_tag' => 'en:canned-salmons',
            ],
            [
                'name' => 'Консервированные сардины',
                'parent_id' => null,
                'source_tag' => 'en:canned-sardines',
            ],
            [
                'name' => 'Консервированные супы',
                'parent_id' => null,
                'source_tag' => 'en:canned-soups',
            ],
            [
                'name' => 'Консервированная сладкая кукуруза',
                'parent_id' => null,
                'source_tag' => 'en:canned-sweet-corn',
            ],
            [
                'name' => 'Консервированные томатные продукты',
                'parent_id' => null,
                'source_tag' => 'en:canned-tomato-products',
            ],
            [
                'name' => 'Консервированная томатная мякоть',
                'parent_id' => null,
                'source_tag' => 'en:canned-tomato-pulp',
            ],
            [
                'name' => 'Консервированные томаты',
                'parent_id' => null,
                'source_tag' => 'en:canned-tomatoes',
            ],
            [
                'name' => 'Консервы из тунца',
                'parent_id' => null,
                'source_tag' => 'en:canned-tunas',
            ],
            [
                'name' => 'Консервированные овощи',
                'parent_id' => null,
                'source_tag' => 'en:canned-vegetables',
            ],
            [
                'name' => 'Консервированная белая фасоль',
                'parent_id' => null,
                'source_tag' => 'en:canned-white-common-beans',
            ],
            [
                'name' => 'Мойва',
                'parent_id' => null,
                'source_tag' => 'en:capelin',
            ],
            [
                'name' => 'Икра мойвы',
                'parent_id' => null,
                'source_tag' => 'en:capelin-roe',
            ],
            [
                'name' => 'Капеллини',
                'parent_id' => null,
                'source_tag' => 'en:capellini',
            ],
            [
                'name' => 'Капсулы',
                'parent_id' => null,
                'source_tag' => 'en:capsules',
            ],
            [
                'name' => 'Шоколадные батончики с карамелью',
                'parent_id' => null,
                'source_tag' => 'en:caramel-chocolate-bars',
            ],
            [
                'name' => 'Карамельные пасты',
                'parent_id' => null,
                'source_tag' => 'en:caramel-spreads',
            ],
            [
                'name' => 'Карамель',
                'parent_id' => null,
                'source_tag' => 'en:caramels',
            ],
            [
                'name' => 'Соусы карбонара',
                'parent_id' => null,
                'source_tag' => 'en:carbonara-sauces',
            ],
            [
                'name' => 'Газированные напитки',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-drinks',
            ],
            [
                'name' => 'Газированный фруктовый безалкогольный напиток',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-fruit-soft-drink',
            ],
            [
                'name' => 'Газированные фруктовые напитки с содержанием сока менее 10 %',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-fruit-soft-drink-with-less-than-10-of-fruit-juice',
            ],
            [
                'name' => 'Газированные фруктовые напитки с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-fruit-soft-drink-with-sugar',
            ],
            [
                'name' => 'Газированные фруктовые напитки с сахаром и содержанием сока менее 10 %',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-fruit-soft-drink-with-sugar-and-less-than-10-of-fruit-juice',
            ],
            [
                'name' => 'Газированные фруктовые напитки с сахаром и содержанием сока 10–50 %',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-fruit-soft-drinks-with-sugar-with-10-50-of-fruit-juice',
            ],
            [
                'name' => 'Газированная минеральная вода',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-mineral-waters',
            ],
            [
                'name' => 'Природная газированная минеральная вода',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-natural-mineral-waters',
            ],
            [
                'name' => 'Газированные напитки без сока и сахара с искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-soft-drink-without-fruit-juice-without-sugar-and-with-artificial-sweeteners',
            ],
            [
                'name' => 'Газированные напитки с экстрактом чая',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-soft-drinks-with-tea-extract',
            ],
            [
                'name' => 'Газированные напитки без фруктового сока',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-soft-drinks-without-fruit-juice',
            ],
            [
                'name' => 'Газированные напитки с сахаром без фруктового сока',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-soft-drinks-without-fruit-juice-with-sugar',
            ],
            [
                'name' => 'Газированные напитки без сока с сахаром и искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-soft-drinks-without-fruit-juice-with-sugar-and-artificial-sweeteners',
            ],
            [
                'name' => 'Газированная вода',
                'parent_id' => null,
                'source_tag' => 'en:carbonated-waters',
            ],
            [
                'name' => 'Морковные соки',
                'parent_id' => null,
                'source_tag' => 'en:carrot-juices',
            ],
            [
                'name' => 'Морковные салаты',
                'parent_id' => null,
                'source_tag' => 'en:carrot-salads',
            ],
            [
                'name' => 'Морковь',
                'parent_id' => null,
                'source_tag' => 'en:carrots',
            ],
            [
                'name' => 'Кешью',
                'parent_id' => null,
                'source_tag' => 'en:cashew',
            ],
            [
                'name' => 'Орехи Кешью',
                'parent_id' => null,
                'source_tag' => 'en:cashew-nuts',
            ],
            [
                'name' => 'Корм для кошек',
                'parent_id' => null,
                'source_tag' => 'en:cat-food',
            ],
            [
                'name' => 'Цветная капуста',
                'parent_id' => null,
                'source_tag' => 'en:cauliflowers',
            ],
            [
                'name' => 'Искусственная икра',
                'parent_id' => null,
                'source_tag' => 'en:caviar-substitutes',
            ],
            [
                'name' => 'Заменители икры из водорослей',
                'parent_id' => null,
                'source_tag' => 'en:caviar-substitutes-from-algae',
            ],
            [
                'name' => 'Икра',
                'parent_id' => null,
                'source_tag' => 'en:caviars',
            ],
            [
                'name' => 'Мюсли-батончики',
                'parent_id' => null,
                'source_tag' => 'en:cereal-bars',
            ],
            [
                'name' => 'Зерновое молоко',
                'parent_id' => null,
                'source_tag' => 'en:cereal-based-drinks',
            ],
            [
                'name' => 'Зерновые отруби',
                'parent_id' => null,
                'source_tag' => 'en:cereal-brans',
            ],
            [
                'name' => 'Зерновые кластеры с шоколадом',
                'parent_id' => null,
                'source_tag' => 'en:cereal-clusters-with-chocolate',
            ],
            [
                'name' => 'Зерновые хлопья',
                'parent_id' => null,
                'source_tag' => 'en:cereal-flakes',
            ],
            [
                'name' => 'крупяная мука',
                'parent_id' => null,
                'source_tag' => 'en:cereal-flours',
            ],
            [
                'name' => 'Злаковое зерно',
                'parent_id' => null,
                'source_tag' => 'en:cereal-grains',
            ],
            [
                'name' => 'Макаронные изделия из зерновых',
                'parent_id' => null,
                'source_tag' => 'en:cereal-pastas',
            ],
            [
                'name' => 'Крупы из зерновых',
                'parent_id' => null,
                'source_tag' => 'en:cereal-semolinas',
            ],
            [
                'name' => 'Зерновые и картофель',
                'parent_id' => null,
                'source_tag' => 'en:cereals-and-potatoes',
            ],
            [
                'name' => 'Зерновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:cereals-and-their-products',
            ],
            [
                'name' => 'Зерновые продукты с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:cereals-with-fruits',
            ],
            [
                'name' => 'Зерновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:cerial',
            ],
            [
                'name' => 'Сервелат',
                'parent_id' => null,
                'source_tag' => 'en:cervelat',
            ],
            [
                'name' => 'Цейлонский чай',
                'parent_id' => null,
                'source_tag' => 'en:ceylan-teas',
            ],
            [
                'name' => 'Шампиньоны',
                'parent_id' => null,
                'source_tag' => 'en:champignon-mushrooms',
            ],
            [
                'name' => 'Чечил',
                'parent_id' => null,
                'source_tag' => 'en:chechil',
            ],
            [
                'name' => 'Сыр чеддер',
                'parent_id' => null,
                'source_tag' => 'en:cheddar-cheese',
            ],
            [
                'name' => 'Свежий сыр из сырого козьего молока',
                'parent_id' => null,
                'source_tag' => 'en:cheese-from-goat-s-milk-fresh-from-raw-milk',
            ],
            [
                'name' => 'Сырная пицца',
                'parent_id' => null,
                'source_tag' => 'en:cheese-pizzas',
            ],
            [
                'name' => 'Сырные продукты',
                'parent_id' => null,
                'source_tag' => 'en:cheese-preparations',
            ],
            [
                'name' => 'Сырные соусы',
                'parent_id' => null,
                'source_tag' => 'en:cheese-sauces',
            ],
            [
                'name' => 'Сырные пасты',
                'parent_id' => null,
                'source_tag' => 'en:cheese-spreads',
            ],
            [
                'name' => 'Чизбургер',
                'parent_id' => null,
                'source_tag' => 'en:cheeseburgers',
            ],
            [
                'name' => 'Чизкейки',
                'parent_id' => null,
                'source_tag' => 'en:cheesecakes',
            ],
            [
                'name' => 'Чизкейки с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:cheesecakes-with-fruits',
            ],
            [
                'name' => 'Сыры',
                'parent_id' => null,
                'source_tag' => 'en:cheeses',
            ],
            [
                'name' => 'Английские сыры',
                'parent_id' => null,
                'source_tag' => 'en:cheeses-from-england',
            ],
            [
                'name' => 'Британские сыры',
                'parent_id' => null,
                'source_tag' => 'en:cheeses-from-the-united-kingdom',
            ],
            [
                'name' => 'Голландские сыры',
                'parent_id' => null,
                'source_tag' => 'en:cheeses-of-the-netherlands',
            ],
            [
                'name' => 'Вишнёвые джемы',
                'parent_id' => null,
                'source_tag' => 'en:cherry-jams',
            ],
            [
                'name' => 'Вишнёвое пиво крик',
                'parent_id' => null,
                'source_tag' => 'en:cherry-kriek-beers',
            ],
            [
                'name' => 'Томаты черри',
                'parent_id' => null,
                'source_tag' => 'en:cherry-tomatoes',
            ],
            [
                'name' => 'Жевательная резинка',
                'parent_id' => null,
                'source_tag' => 'en:chewing-gum',
            ],
            [
                'name' => 'Жевательная резинка',
                'parent_id' => null,
                'source_tag' => 'en:chewing-gums',
            ],
            [
                'name' => 'Курица и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:chicken-and-its-products',
            ],
            [
                'name' => 'куриные грудки',
                'parent_id' => null,
                'source_tag' => 'en:chicken-breasts',
            ],
            [
                'name' => 'Яйца куриные',
                'parent_id' => null,
                'source_tag' => 'en:chicken-eggs',
            ],
            [
                'name' => 'Паштет из куриной печени',
                'parent_id' => null,
                'source_tag' => 'en:chicken-liver-pate',
            ],
            [
                'name' => 'куриные наггетсы',
                'parent_id' => null,
                'source_tag' => 'en:chicken-nuggets',
            ],
            [
                'name' => 'Куриные котлеты',
                'parent_id' => null,
                'source_tag' => 'en:chicken-patties',
            ],
            [
                'name' => 'Продукты из курицы',
                'parent_id' => null,
                'source_tag' => 'en:chicken-preparations',
            ],
            [
                'name' => 'Салаты с курицей',
                'parent_id' => null,
                'source_tag' => 'en:chicken-salads',
            ],
            [
                'name' => 'Куриные колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'en:chicken-sausages',
            ],
            [
                'name' => 'Куриные полоски',
                'parent_id' => null,
                'source_tag' => 'en:chicken-strips',
            ],
            [
                'name' => 'Куриные бедра',
                'parent_id' => null,
                'source_tag' => 'en:chicken-thighs',
            ],
            [
                'name' => 'Роллы с курицей',
                'parent_id' => null,
                'source_tag' => 'en:chicken-wraps',
            ],
            [
                'name' => 'курица',
                'parent_id' => null,
                'source_tag' => 'en:chickens',
            ],
            [
                'name' => 'Нут',
                'parent_id' => null,
                'source_tag' => 'en:chickpeas',
            ],
            [
                'name' => 'Китайские пельмени',
                'parent_id' => null,
                'source_tag' => 'en:chinese-dumplings',
            ],
            [
                'name' => 'Китайский зелёный чай',
                'parent_id' => null,
                'source_tag' => 'en:chinese-green-teas',
            ],
            [
                'name' => 'Китайская лапша',
                'parent_id' => null,
                'source_tag' => 'en:chinese-noodles',
            ],
            [
                'name' => 'Чипсы и картофель фри',
                'parent_id' => null,
                'source_tag' => 'en:chips-and-fries',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'en:chocolat',
            ],
            [
                'name' => 'Шоколадное печенье',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-biscuits',
            ],
            [
                'name' => 'Шоколадные батончики с печеньем',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-biscuity-bars',
            ],
            [
                'name' => 'Шоколадные торты',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-cakes',
            ],
            [
                'name' => 'Шоколад и шоколадные конфеты',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-candies',
            ],
            [
                'name' => 'Шоколадные сухие завтраки',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-cereals',
            ],
            [
                'name' => 'Печенье с кусочками шоколада',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-chip-cookies',
            ],
            [
                'name' => 'Мороженое в шоколадной глазури',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-coated-ice-cream',
            ],
            [
                'name' => 'Шоколадные конфеты с вафельной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-confectioneries-filled-with-wafer',
            ],
            [
                'name' => 'Шоколадные конфеты с молочной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-confectionery-with-dairy-filling',
            ],
            [
                'name' => 'Печенье с шоколадной глазурью',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-covered-biscuits',
            ],
            [
                'name' => 'Орехи в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-covered-nuts',
            ],
            [
                'name' => 'Орехи и фрукты в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-covered-nuts-and-fruits',
            ],
            [
                'name' => 'Шоколадные сливочные пудинги',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-creamy-puddings',
            ],
            [
                'name' => 'Шоколадные десерты',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-desserts',
            ],
            [
                'name' => 'Шоколадное мороженое в контейнерах',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-ice-cream-tubs',
            ],
            [
                'name' => 'Шоколадные мадлен',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-madeleines',
            ],
            [
                'name' => 'Шоколадное молоко',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-milks',
            ],
            [
                'name' => 'Шоколадные маффины',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-muffins',
            ],
            [
                'name' => 'Шоколадные пироги',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-pies',
            ],
            [
                'name' => 'Шоколадные порошки',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-powders',
            ],
            [
                'name' => 'Шоколадное печенье с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-sandwich-cookies',
            ],
            [
                'name' => 'Шоколадные пасты',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-spreads',
            ],
            [
                'name' => 'Вафли с шоколадной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-stuffed-wafers',
            ],
            [
                'name' => 'Шоколадные трюфели',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-truffles',
            ],
            [
                'name' => 'Шоколадно-ванильное мороженое в рожке',
                'parent_id' => null,
                'source_tag' => 'en:chocolate-vanilla-ice-cream-cones',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'en:chocolates',
            ],
            [
                'name' => 'Шоколад с миндальной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:chocolates-stuffed-with-almond-paste',
            ],
            [
                'name' => 'Шоколад с миндалём',
                'parent_id' => null,
                'source_tag' => 'en:chocolates-with-almonds',
            ],
            [
                'name' => 'Шоколад с фундуком',
                'parent_id' => null,
                'source_tag' => 'en:chocolates-with-hazelnuts',
            ],
            [
                'name' => 'Шоколад с подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:chocolates-with-sweeteners',
            ],
            [
                'name' => 'Нарезанные оливки',
                'parent_id' => null,
                'source_tag' => 'en:chopped-olives',
            ],
            [
                'name' => 'Рождественская еда и напитки',
                'parent_id' => null,
                'source_tag' => 'en:christmas-foods-and-drinks',
            ],
            [
                'name' => 'Рождественские сладости',
                'parent_id' => null,
                'source_tag' => 'en:christmas-sweets',
            ],
            [
                'name' => 'Сидры',
                'parent_id' => null,
                'source_tag' => 'en:ciders',
            ],
            [
                'name' => 'Сигареты',
                'parent_id' => null,
                'source_tag' => 'en:cigarettes',
            ],
            [
                'name' => 'Булочки с корицей',
                'parent_id' => null,
                'source_tag' => 'en:cinnamon-rolls',
            ],
            [
                'name' => 'Лимонная кислота',
                'parent_id' => null,
                'source_tag' => 'en:citric-acid',
            ],
            [
                'name' => 'Цитрусовые',
                'parent_id' => null,
                'source_tag' => 'en:citrus',
            ],
            [
                'name' => 'Цитрусовые джемы',
                'parent_id' => null,
                'source_tag' => 'en:citrus-jams',
            ],
            [
                'name' => 'Топлёное масло',
                'parent_id' => null,
                'source_tag' => 'en:clarified-butter',
            ],
            [
                'name' => 'Очищающие средства',
                'parent_id' => null,
                'source_tag' => 'en:cleansers',
            ],
            [
                'name' => 'Климатическая техника',
                'parent_id' => null,
                'source_tag' => 'en:climate-control-appliances',
            ],
            [
                'name' => 'Прищепки',
                'parent_id' => null,
                'source_tag' => 'en:clothespins',
            ],
            [
                'name' => 'Одежда',
                'parent_id' => null,
                'source_tag' => 'en:clothing',
            ],
            [
                'name' => 'Гвоздика',
                'parent_id' => null,
                'source_tag' => 'en:cloves',
            ],
            [
                'name' => 'Клубный сэндвич',
                'parent_id' => null,
                'source_tag' => 'en:club-sandwiches',
            ],
            [
                'name' => 'Какао и шоколадные порошки',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-and-chocolate-powders',
            ],
            [
                'name' => 'Пасты с какао и фундуком',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-and-hazelnuts-spreads',
            ],
            [
                'name' => 'Какао и продукты из него',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-and-its-products',
            ],
            [
                'name' => 'Овсяные напитки с какао',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-oat-based-drinks',
            ],
            [
                'name' => 'Какао-порошок для напитков с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-powder-for-beverages-with-sugar',
            ],
            [
                'name' => 'Какао-порошок',
                'parent_id' => null,
                'source_tag' => 'en:cocoa-powders',
            ],
            [
                'name' => 'Кокосовое молоко',
                'parent_id' => null,
                'source_tag' => 'en:coconut-based-drinks',
            ],
            [
                'name' => 'Кокосовая стружка',
                'parent_id' => null,
                'source_tag' => 'en:coconut-flakes',
            ],
            [
                'name' => 'Кокосовое молоко',
                'parent_id' => null,
                'source_tag' => 'en:coconut-milks',
            ],
            [
                'name' => 'Кокосовое молоко и сливки',
                'parent_id' => null,
                'source_tag' => 'en:coconut-milks-and-creams',
            ],
            [
                'name' => 'Кокосовое масло',
                'parent_id' => null,
                'source_tag' => 'en:coconut-oils',
            ],
            [
                'name' => 'Кокосовый сахар',
                'parent_id' => null,
                'source_tag' => 'en:coconut-sugar',
            ],
            [
                'name' => 'Кокосовая вода',
                'parent_id' => null,
                'source_tag' => 'en:coconut-waters',
            ],
            [
                'name' => 'Йогурты из кокосового молока',
                'parent_id' => null,
                'source_tag' => 'en:coconutmilk-yogurts',
            ],
            [
                'name' => 'Кокосы',
                'parent_id' => null,
                'source_tag' => 'en:coconuts',
            ],
            [
                'name' => 'Кокосы и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:coconuts-and-their-products',
            ],
            [
                'name' => 'Филе трески',
                'parent_id' => null,
                'source_tag' => 'en:cod-fillets',
            ],
            [
                'name' => 'Печень трески',
                'parent_id' => null,
                'source_tag' => 'en:cod-livers',
            ],
            [
                'name' => 'Треска',
                'parent_id' => null,
                'source_tag' => 'en:cods',
            ],
            [
                'name' => 'Ассорти кофе и чая',
                'parent_id' => null,
                'source_tag' => 'en:coffee-and-tea-variety-packs',
            ],
            [
                'name' => 'Кофе в зёрнах',
                'parent_id' => null,
                'source_tag' => 'en:coffee-beans',
            ],
            [
                'name' => 'Кофе-капсулы',
                'parent_id' => null,
                'source_tag' => 'en:coffee-capsules',
            ],
            [
                'name' => 'Кофейные напитки',
                'parent_id' => null,
                'source_tag' => 'en:coffee-drinks',
            ],
            [
                'name' => 'Кофейный тирамису',
                'parent_id' => null,
                'source_tag' => 'en:coffee-tiramisu',
            ],
            [
                'name' => 'Кофе',
                'parent_id' => null,
                'source_tag' => 'en:coffees',
            ],
            [
                'name' => 'Коньяк',
                'parent_id' => null,
                'source_tag' => 'en:cognac',
            ],
            [
                'name' => 'Кола с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:cola-with-sugar',
            ],
            [
                'name' => 'Кола с сахаром и искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:cola-with-sugar-and-artificial-sweetener',
            ],
            [
                'name' => 'Кола',
                'parent_id' => null,
                'source_tag' => 'en:colas',
            ],
            [
                'name' => 'Холодные супы',
                'parent_id' => null,
                'source_tag' => 'en:cold-soups',
            ],
            [
                'name' => 'Холодные закуски',
                'parent_id' => null,
                'source_tag' => 'en:cold-starters',
            ],
            [
                'name' => 'Комплексные блюда',
                'parent_id' => null,
                'source_tag' => 'en:combination-meals',
            ],
            [
                'name' => 'Фасоль',
                'parent_id' => null,
                'source_tag' => 'en:common-beans',
            ],
            [
                'name' => 'Компот',
                'parent_id' => null,
                'source_tag' => 'en:compotes',
            ],
            [
                'name' => 'Питьевые компоты',
                'parent_id' => null,
                'source_tag' => 'en:compotes-to-drink',
            ],
            [
                'name' => 'Концентраты',
                'parent_id' => null,
                'source_tag' => 'en:concentrate',
            ],
            [
                'name' => 'Концентрированные томатные соки',
                'parent_id' => null,
                'source_tag' => 'en:concentrated-tomato-juices',
            ],
            [
                'name' => 'Сгущённое молоко',
                'parent_id' => null,
                'source_tag' => 'en:condensed-milks',
            ],
            [
                'name' => 'Приправы',
                'parent_id' => null,
                'source_tag' => 'en:condiments',
            ],
            [
                'name' => 'Кондитерские аэрозоли',
                'parent_id' => null,
                'source_tag' => 'en:confectionary aerosol',
            ],
            [
                'name' => 'Кондитерские изделия',
                'parent_id' => null,
                'source_tag' => 'en:confectioneries',
            ],
            [
                'name' => 'Ломтики приготовленной куриной грудки',
                'parent_id' => null,
                'source_tag' => 'en:cooked-chicken-breast-slices',
            ],
            [
                'name' => 'Печенье с молочным шоколадом',
                'parent_id' => null,
                'source_tag' => 'en:cookies-with-milk-chocolate',
            ],
            [
                'name' => 'Кулинарные добавки',
                'parent_id' => null,
                'source_tag' => 'en:cooking-helpers',
            ],
            [
                'name' => 'Кукуруза',
                'parent_id' => null,
                'source_tag' => 'en:corn',
            ],
            [
                'name' => 'Кукурузные чипсы',
                'parent_id' => null,
                'source_tag' => 'en:corn-chips',
            ],
            [
                'name' => 'Кукурузные хлопья',
                'parent_id' => null,
                'source_tag' => 'en:corn-flakes',
            ],
            [
                'name' => 'Кукурузная крупа',
                'parent_id' => null,
                'source_tag' => 'en:corn-grits',
            ],
            [
                'name' => 'Космик',
                'parent_id' => null,
                'source_tag' => 'en:cosmic',
            ],
            [
                'name' => 'Коттедж',
                'parent_id' => null,
                'source_tag' => 'en:cottage',
            ],
            [
                'name' => 'Зернёный творог',
                'parent_id' => null,
                'source_tag' => 'en:cottage-cheeses',
            ],
            [
                'name' => 'Сахарная вата',
                'parent_id' => null,
                'source_tag' => 'en:cotton-candy',
            ],
            [
                'name' => 'Пастилки от кашля',
                'parent_id' => null,
                'source_tag' => 'en:cough-lozenges',
            ],
            [
                'name' => 'Пиво отдельных стран',
                'parent_id' => null,
                'source_tag' => 'en:country-specific-beers',
            ],
            [
                'name' => 'Кускус',
                'parent_id' => null,
                'source_tag' => 'en:couscous',
            ],
            [
                'name' => 'сыр из коровьего молока',
                'parent_id' => null,
                'source_tag' => 'en:cow-cheeses',
            ],
            [
                'name' => 'Коровье молоко',
                'parent_id' => null,
                'source_tag' => 'en:cow-milks',
            ],
            [
                'name' => 'Крабовый салат',
                'parent_id' => null,
                'source_tag' => 'en:crab salad',
            ],
            [
                'name' => 'Крекеры',
                'parent_id' => null,
                'source_tag' => 'en:crackers',
            ],
            [
                'name' => 'Солёное печенье',
                'parent_id' => null,
                'source_tag' => 'en:crackers-appetizers',
            ],
            [
                'name' => 'Крекеры для завтрака',
                'parent_id' => null,
                'source_tag' => 'en:crackers-breakfast',
            ],
            [
                'name' => 'Крафтовое пиво',
                'parent_id' => null,
                'source_tag' => 'en:craft-beers',
            ],
            [
                'name' => 'Клей для творчества и офиса',
                'parent_id' => null,
                'source_tag' => 'en:craft-office-glue',
            ],
            [
                'name' => 'Клеи и магниты для творчества',
                'parent_id' => null,
                'source_tag' => 'en:crafting-adhesives-magnets',
            ],
            [
                'name' => 'Клюква',
                'parent_id' => null,
                'source_tag' => 'en:cranberries',
            ],
            [
                'name' => 'Клюквенный мармелад',
                'parent_id' => null,
                'source_tag' => 'en:cranberry-marmalade',
            ],
            [
                'name' => 'Крем-сыры',
                'parent_id' => null,
                'source_tag' => 'en:cream-cheeses',
            ],
            [
                'name' => 'Крем-супы',
                'parent_id' => null,
                'source_tag' => 'en:cream-soups',
            ],
            [
                'name' => 'Забеливатели для кофе',
                'parent_id' => null,
                'source_tag' => 'en:creamer',
            ],
            [
                'name' => 'Сливки',
                'parent_id' => null,
                'source_tag' => 'en:creams',
            ],
            [
                'name' => 'Сливочные пудинги',
                'parent_id' => null,
                'source_tag' => 'en:creamy-puddings',
            ],
            [
                'name' => 'Крем-брюле',
                'parent_id' => null,
                'source_tag' => 'en:creme-brulee',
            ],
            [
                'name' => 'Блины и галеты',
                'parent_id' => null,
                'source_tag' => 'en:crepes-and-galettes',
            ],
            [
                'name' => 'Блины',
                'parent_id' => null,
                'source_tag' => 'en:crepes-and-pancakes',
            ],
            [
                'name' => 'Хрустящие хлебцы',
                'parent_id' => null,
                'source_tag' => 'en:crispbreads',
            ],
            [
                'name' => 'Цельнозерновые хлебцы',
                'parent_id' => null,
                'source_tag' => 'en:crispbreads-wholemeal',
            ],
            [
                'name' => 'Чипсы',
                'parent_id' => null,
                'source_tag' => 'en:crisps',
            ],
            [
                'name' => 'Круассаны с джемом',
                'parent_id' => null,
                'source_tag' => 'en:croissant-filled-with-jam',
            ],
            [
                'name' => 'Круассаны',
                'parent_id' => null,
                'source_tag' => 'en:croissants',
            ],
            [
                'name' => 'гренки',
                'parent_id' => null,
                'source_tag' => 'en:croutons',
            ],
            [
                'name' => 'Хрустящие зерновые кластеры',
                'parent_id' => null,
                'source_tag' => 'en:crunchy-cereal-clusters',
            ],
            [
                'name' => 'Ракообразные',
                'parent_id' => null,
                'source_tag' => 'en:crustaceans',
            ],
            [
                'name' => 'Огурцы',
                'parent_id' => null,
                'source_tag' => 'en:cucumbers',
            ],
            [
                'name' => 'Семена тыквенных культур',
                'parent_id' => null,
                'source_tag' => 'en:cucurbitacea-seeds',
            ],
            [
                'name' => 'Кулинарные растения',
                'parent_id' => null,
                'source_tag' => 'en:culinary-plants',
            ],
            [
                'name' => 'Творог',
                'parent_id' => null,
                'source_tag' => 'en:curd',
            ],
            [
                'name' => 'Творожные сырки',
                'parent_id' => null,
                'source_tag' => 'en:curd-snacks',
            ],
            [
                'name' => 'Пицца с вяленой ветчиной',
                'parent_id' => null,
                'source_tag' => 'en:cured-ham-pizza',
            ],
            [
                'name' => 'Сыровяленая ветчина',
                'parent_id' => null,
                'source_tag' => 'en:cured-hams',
            ],
            [
                'name' => 'Сыровяленые колбасы',
                'parent_id' => null,
                'source_tag' => 'en:cured-sausages',
            ],
            [
                'name' => 'Молочные продукты',
                'parent_id' => null,
                'source_tag' => 'en:dairies',
            ],
            [
                'name' => 'Молочные шоколадные десерты',
                'parent_id' => null,
                'source_tag' => 'en:dairy-chocolate-desserts',
            ],
            [
                'name' => 'Молочные десерты',
                'parent_id' => null,
                'source_tag' => 'en:dairy-desserts',
            ],
            [
                'name' => 'молочные напитки',
                'parent_id' => null,
                'source_tag' => 'en:dairy-drinks',
            ],
            [
                'name' => 'Молочные пасты',
                'parent_id' => null,
                'source_tag' => 'en:dairy-spreads',
            ],
            [
                'name' => 'Заменители молочных продуктов',
                'parent_id' => null,
                'source_tag' => 'en:dairy-substitutes',
            ],
            [
                'name' => 'Тёмные эли',
                'parent_id' => null,
                'source_tag' => 'en:dark-ales',
            ],
            [
                'name' => 'Батончики из тёмного шоколада с пралине',
                'parent_id' => null,
                'source_tag' => 'en:dark-chocolate-bar-filled-with-praline',
            ],
            [
                'name' => 'Тёмный шоколад',
                'parent_id' => null,
                'source_tag' => 'en:dark-chocolates',
            ],
            [
                'name' => 'Тёмный шоколад с миндалём',
                'parent_id' => null,
                'source_tag' => 'en:dark-chocolates-with-almonds',
            ],
            [
                'name' => 'Тёмный шоколад с фундуком',
                'parent_id' => null,
                'source_tag' => 'en:dark-chocolates-with-hazelnuts',
            ],
            [
                'name' => 'Тёмный шоколад с подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:dark-chocolates-with-sweeteners',
            ],
            [
                'name' => 'Хлеб Дарницкий',
                'parent_id' => null,
                'source_tag' => 'en:darnitsky-bread',
            ],
            [
                'name' => 'финик',
                'parent_id' => null,
                'source_tag' => 'en:dates',
            ],
            [
                'name' => 'Финики и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:dates-and-their-products',
            ],
            [
                'name' => 'Кофе без кофеина',
                'parent_id' => null,
                'source_tag' => 'en:decaffeinated-coffees',
            ],
            [
                'name' => 'растворимый кофе без кофеина',
                'parent_id' => null,
                'source_tag' => 'en:decaffeinated-instant-coffees',
            ],
            [
                'name' => 'Финики сорта деглет-нур',
                'parent_id' => null,
                'source_tag' => 'en:deglet-noor-dates',
            ],
            [
                'name' => 'Растворимые напитки',
                'parent_id' => null,
                'source_tag' => 'en:dehydrated-beverages',
            ],
            [
                'name' => 'Сухие бульоны',
                'parent_id' => null,
                'source_tag' => 'en:dehydrated-broths',
            ],
            [
                'name' => 'Сухие смеси для заливного с мадерой',
                'parent_id' => null,
                'source_tag' => 'en:dehydrated-madeira-wine-aspic',
            ],
            [
                'name' => 'Сухие супы',
                'parent_id' => null,
                'source_tag' => 'en:dehydrated-soups',
            ],
            [
                'name' => 'Дезодоранты',
                'parent_id' => null,
                'source_tag' => 'en:deodorants',
            ],
            [
                'name' => 'Десерты',
                'parent_id' => null,
                'source_tag' => 'en:deserts',
            ],
            [
                'name' => 'Смеси для десертов',
                'parent_id' => null,
                'source_tag' => 'en:dessert-mixes',
            ],
            [
                'name' => 'Десертные соусы',
                'parent_id' => null,
                'source_tag' => 'en:dessert-sauces',
            ],
            [
                'name' => 'Десерты',
                'parent_id' => null,
                'source_tag' => 'en:desserts',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:dick',
            ],
            [
                'name' => 'Диетические напитки',
                'parent_id' => null,
                'source_tag' => 'en:diet-beverages',
            ],
            [
                'name' => 'Диетическая кола',
                'parent_id' => null,
                'source_tag' => 'en:diet-cola-soft-drink',
            ],
            [
                'name' => 'Диетические газированные напитки',
                'parent_id' => null,
                'source_tag' => 'en:diet-sodas',
            ],
            [
                'name' => 'Диетические спортивные напитки',
                'parent_id' => null,
                'source_tag' => 'en:dietary-drink-for-sport',
            ],
            [
                'name' => 'Биологически активные добавки',
                'parent_id' => null,
                'source_tag' => 'en:dietary-supplements',
            ],
            [
                'name' => 'Цифровые вывески',
                'parent_id' => null,
                'source_tag' => 'en:digital-signs',
            ],
            [
                'name' => 'Дижонская горчица',
                'parent_id' => null,
                'source_tag' => 'en:dijon-mustards',
            ],
            [
                'name' => 'провалы',
                'parent_id' => null,
                'source_tag' => 'en:dips',
            ],
            [
                'name' => 'Дистиллированные алкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:distilled-beverages',
            ],
            [
                'name' => 'Корм для собак и кошек',
                'parent_id' => null,
                'source_tag' => 'en:dog-and-cat-food',
            ],
            [
                'name' => 'Кофейные капсулы для «Дольче Густо»',
                'parent_id' => null,
                'source_tag' => 'en:dolce-gusto-compatible-coffee-capsules',
            ],
            [
                'name' => 'Тан',
                'parent_id' => null,
                'source_tag' => 'en:doogh',
            ],
            [
                'name' => 'Тан и айран',
                'parent_id' => null,
                'source_tag' => 'en:doogh-and-ayran',
            ],
            [
                'name' => 'Пончики',
                'parent_id' => null,
                'source_tag' => 'en:doughnuts',
            ],
            [
                'name' => 'Драже',
                'parent_id' => null,
                'source_tag' => 'en:dragees',
            ],
            [
                'name' => 'Абрикосы сушёные',
                'parent_id' => null,
                'source_tag' => 'en:dried-apricots',
            ],
            [
                'name' => 'Сушёные пряные растения',
                'parent_id' => null,
                'source_tag' => 'en:dried-aromatic-plants',
            ],
            [
                'name' => 'Бананы сушёные',
                'parent_id' => null,
                'source_tag' => 'en:dried-bananas',
            ],
            [
                'name' => 'Сушёный лавровый лист',
                'parent_id' => null,
                'source_tag' => 'en:dried-bay-laurel',
            ],
            [
                'name' => 'Сухой нут',
                'parent_id' => null,
                'source_tag' => 'en:dried-chickpeas',
            ],
            [
                'name' => 'Сушёная рыба',
                'parent_id' => null,
                'source_tag' => 'en:dried-fish',
            ],
            [
                'name' => 'Сушеные фрукты',
                'parent_id' => null,
                'source_tag' => 'en:dried-fruits',
            ],
            [
                'name' => 'Вяленая ветчина',
                'parent_id' => null,
                'source_tag' => 'en:dried-hams',
            ],
            [
                'name' => 'Сухая чечевица',
                'parent_id' => null,
                'source_tag' => 'en:dried-lentils',
            ],
            [
                'name' => 'Манго сушёные',
                'parent_id' => null,
                'source_tag' => 'en:dried-mangoes',
            ],
            [
                'name' => 'Сухие готовые блюда',
                'parent_id' => null,
                'source_tag' => 'en:dried-meals',
            ],
            [
                'name' => 'Сушёное мясо',
                'parent_id' => null,
                'source_tag' => 'en:dried-meats',
            ],
            [
                'name' => 'Сушёная петрушка',
                'parent_id' => null,
                'source_tag' => 'en:dried-parsley',
            ],
            [
                'name' => 'Персики и нектарины сушёные',
                'parent_id' => null,
                'source_tag' => 'en:dried-peaches',
            ],
            [
                'name' => 'Сухой горох',
                'parent_id' => null,
                'source_tag' => 'en:dried-peas',
            ],
            [
                'name' => 'Сушеные блюда из растений',
                'parent_id' => null,
                'source_tag' => 'en:dried-plant-based-foods',
            ],
            [
                'name' => 'Обезвоженные продукты',
                'parent_id' => null,
                'source_tag' => 'en:dried-products',
            ],
            [
                'name' => 'Сухие продукты для восстановления водой',
                'parent_id' => null,
                'source_tag' => 'en:dried-products-to-be-rehydrated',
            ],
            [
                'name' => 'Сухая красная фасоль',
                'parent_id' => null,
                'source_tag' => 'en:dried-red-kidney-beans',
            ],
            [
                'name' => 'Сухой колотый горох',
                'parent_id' => null,
                'source_tag' => 'en:dried-split-peas',
            ],
            [
                'name' => 'Питьевые йогурты',
                'parent_id' => null,
                'source_tag' => 'en:drinkable-yogurts',
            ],
            [
                'name' => 'Питьевая вода',
                'parent_id' => null,
                'source_tag' => 'en:drinking-water',
            ],
            [
                'name' => 'Печенье',
                'parent_id' => null,
                'source_tag' => 'en:drop-cookies',
            ],
            [
                'name' => 'Сухие макаронные изделия из твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'en:dry-durum-wheat-pasta',
            ],
            [
                'name' => 'Макароны',
                'parent_id' => null,
                'source_tag' => 'en:dry-pastas',
            ],
            [
                'name' => 'Пельмени',
                'parent_id' => null,
                'source_tag' => 'en:dumplings',
            ],
            [
                'name' => 'Макаронные изделия из муки твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'en:durum-wheat-pasta',
            ],
            [
                'name' => 'Макаронные изделия группы А высший сорт по ГОСТ',
                'parent_id' => null,
                'source_tag' => 'en:durum-wheat-pasta-vysshiy-sort-gost',
            ],
            [
                'name' => 'Крупы из твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'en:durum-wheat-semolinas',
            ],
            [
                'name' => 'Крупы из твёрдой пшеницы для кускуса',
                'parent_id' => null,
                'source_tag' => 'en:durum-wheat-semolinas-for-couscous',
            ],
            [
                'name' => 'Спагетти из муки твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'en:durum-wheat-spaghetti',
            ],
            [
                'name' => 'Динамит',
                'parent_id' => null,
                'source_tag' => 'en:dynamit',
            ],
            [
                'name' => 'Фруктовые дистилляты',
                'parent_id' => null,
                'source_tag' => 'en:eaux-de-vie',
            ],
            [
                'name' => 'Майонезы без яиц',
                'parent_id' => null,
                'source_tag' => 'en:egg-free-mayonnaises',
            ],
            [
                'name' => 'Яичная лапша',
                'parent_id' => null,
                'source_tag' => 'en:egg-noodles',
            ],
            [
                'name' => 'Яичные макароны',
                'parent_id' => null,
                'source_tag' => 'en:egg-pastas',
            ],
            [
                'name' => 'Яичные продукты',
                'parent_id' => null,
                'source_tag' => 'en:egg-preparations',
            ],
            [
                'name' => 'Яичный белок',
                'parent_id' => null,
                'source_tag' => 'en:egg-white',
            ],
            [
                'name' => 'Икра из баклажанов',
                'parent_id' => null,
                'source_tag' => 'en:eggplant-caviar',
            ],
            [
                'name' => 'Яйцо птицы',
                'parent_id' => null,
                'source_tag' => 'en:eggs',
            ],
            [
                'name' => 'Яйца и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:eggs-and-their-products',
            ],
            [
                'name' => 'Сироп из цветков бузины',
                'parent_id' => null,
                'source_tag' => 'en:elderflower syrup',
            ],
            [
                'name' => 'Сироп из цветков бузины без сахара',
                'parent_id' => null,
                'source_tag' => 'en:elderflower syrup sugar-free',
            ],
            [
                'name' => 'Электроника',
                'parent_id' => null,
                'source_tag' => 'en:electronics',
            ],
            [
                'name' => 'Аксессуары для электроники',
                'parent_id' => null,
                'source_tag' => 'en:electronics-accessories',
            ],
            [
                'name' => 'Сыр эмменталь',
                'parent_id' => null,
                'source_tag' => 'en:emmentaler',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:empty',
            ],
            [
                'name' => 'Энергетические батончики',
                'parent_id' => null,
                'source_tag' => 'en:energy-bars',
            ],
            [
                'name' => 'Энергетические напитки с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:energy-drink-with-sugar',
            ],
            [
                'name' => 'Энергетические напитки без сахара с искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:energy-drink-without-sugar-and-with-artificial-sweeteners',
            ],
            [
                'name' => 'Энергетические напитки',
                'parent_id' => null,
                'source_tag' => 'en:energy-drinks',
            ],
            [
                'name' => 'Десерты, муссы и сливочные пудинги',
                'parent_id' => null,
                'source_tag' => 'en:entremets-mousses-and-creamy-puddings',
            ],
            [
                'name' => 'Европейский шпрот',
                'parent_id' => null,
                'source_tag' => 'en:european-sprat',
            ],
            [
                'name' => 'Концентрированное молоко',
                'parent_id' => null,
                'source_tag' => 'en:evaporated-milks',
            ],
            [
                'name' => 'Концентрированное молоко с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:evaporated-milks-with-sugar',
            ],
            [
                'name' => 'Концентрированное молоко без сахара',
                'parent_id' => null,
                'source_tag' => 'en:evaporated-milks-without-sugar',
            ],
            [
                'name' => 'Горький шоколад',
                'parent_id' => null,
                'source_tag' => 'en:extra-fine-dark-chocolates',
            ],
            [
                'name' => 'Оливковое масло первого отжима',
                'parent_id' => null,
                'source_tag' => 'en:extra-virgin-olive-oils',
            ],
            [
                'name' => 'Экструдированные зерновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:extruded-cereals',
            ],
            [
                'name' => 'Экструдированные хлопья',
                'parent_id' => null,
                'source_tag' => 'en:extruded-flakes',
            ],
            [
                'name' => 'Средства для лица',
                'parent_id' => null,
                'source_tag' => 'en:face',
            ],
            [
                'name' => 'Капкейки',
                'parent_id' => null,
                'source_tag' => 'en:fairy-cakes',
            ],
            [
                'name' => 'Сладкий фермерский творог',
                'parent_id' => null,
                'source_tag' => 'en:farmer-cheese-sweet',
            ],
            [
                'name' => 'Продукты сельскохозяйственного производства',
                'parent_id' => null,
                'source_tag' => 'en:farming-products',
            ],
            [
                'name' => 'Жиры и масла',
                'parent_id' => null,
                'source_tag' => 'en:fats',
            ],
            [
                'name' => 'Жирная рыба',
                'parent_id' => null,
                'source_tag' => 'en:fatty-fishes',
            ],
            [
                'name' => 'Сквашенные сливки',
                'parent_id' => null,
                'source_tag' => 'en:fermented-creams',
            ],
            [
                'name' => 'Кисломолочные десерты',
                'parent_id' => null,
                'source_tag' => 'en:fermented-dairy-desserts',
            ],
            [
                'name' => 'Кисломолочные десерты с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:fermented-dairy-desserts-with-fruits',
            ],
            [
                'name' => 'Кисломолочные десерты с фруктами и подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:fermented-dairy-desserts-with-fruits-and-sweeteners',
            ],
            [
                'name' => 'Ферментированные напитки',
                'parent_id' => null,
                'source_tag' => 'en:fermented-drinks',
            ],
            [
                'name' => 'Ферментированные пищевые продукты',
                'parent_id' => null,
                'source_tag' => 'en:fermented-foods',
            ],
            [
                'name' => 'Кисломолочные напитки',
                'parent_id' => null,
                'source_tag' => 'en:fermented-milk-drinks',
            ],
            [
                'name' => 'Кисломолочные продукты',
                'parent_id' => null,
                'source_tag' => 'en:fermented-milk-products',
            ],
            [
                'name' => 'Ферментированные овощи',
                'parent_id' => null,
                'source_tag' => 'en:fermented-vegetables',
            ],
            [
                'name' => 'Праздничные продукты',
                'parent_id' => null,
                'source_tag' => 'en:festive-foods',
            ],
            [
                'name' => 'Сыры типа фета',
                'parent_id' => null,
                'source_tag' => 'en:feta-type-cheese',
            ],
            [
                'name' => 'Сыры типа фета из коровьего молока',
                'parent_id' => null,
                'source_tag' => 'en:feta-type-cheese-from-cow-s-milk',
            ],
            [
                'name' => 'Инжирные джемы',
                'parent_id' => null,
                'source_tag' => 'en:figs-jams',
            ],
            [
                'name' => 'Филе «Елена»',
                'parent_id' => null,
                'source_tag' => 'en:file-elena',
            ],
            [
                'name' => 'Печенье с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-biscuits',
            ],
            [
                'name' => 'Сухие завтраки с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-cereals',
            ],
            [
                'name' => 'Шоколад с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-chocolates',
            ],
            [
                'name' => 'Круассаны с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-croissants',
            ],
            [
                'name' => 'Тёмный шоколад с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-dark-chocolates',
            ],
            [
                'name' => 'Отсадное печенье с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-drop-cookies',
            ],
            [
                'name' => 'Молочный шоколад с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-milk-chocolates',
            ],
            [
                'name' => 'Макаронные изделия с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:filled-pasta',
            ],
            [
                'name' => 'Сухие молочные смеси для новорождённых',
                'parent_id' => null,
                'source_tag' => 'en:first-age-baby-milk-powder',
            ],
            [
                'name' => 'Рыба - мясо и яйца',
                'parent_id' => null,
                'source_tag' => 'en:fish-and-meat-and-eggs',
            ],
            [
                'name' => 'Рыбья икра',
                'parent_id' => null,
                'source_tag' => 'en:fish-eggs',
            ],
            [
                'name' => 'Рыбные филе',
                'parent_id' => null,
                'source_tag' => 'en:fish-fillets',
            ],
            [
                'name' => 'Свежеприготовленная рыба',
                'parent_id' => null,
                'source_tag' => 'en:fish-freshly-prepared',
            ],
            [
                'name' => 'Рыбья печень',
                'parent_id' => null,
                'source_tag' => 'en:fish-livers',
            ],
            [
                'name' => 'Рыбные продукты',
                'parent_id' => null,
                'source_tag' => 'en:fish-preparations',
            ],
            [
                'name' => 'Рыбные пасты',
                'parent_id' => null,
                'source_tag' => 'en:fish-spreads',
            ],
            [
                'name' => 'Рыба',
                'parent_id' => null,
                'source_tag' => 'en:fishes',
            ],
            [
                'name' => 'Рыба и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:fishes-and-their-products',
            ],
            [
                'name' => 'Фитнес',
                'parent_id' => null,
                'source_tag' => 'en:fitness',
            ],
            [
                'name' => 'Хлопья',
                'parent_id' => null,
                'source_tag' => 'en:flakes',
            ],
            [
                'name' => 'Слоёное печенье',
                'parent_id' => null,
                'source_tag' => 'en:flaky-biscuits',
            ],
            [
                'name' => 'Лепёшки',
                'parent_id' => null,
                'source_tag' => 'en:flatbreads',
            ],
            [
                'name' => 'Ароматизированный чёрный чай',
                'parent_id' => null,
                'source_tag' => 'en:flavored-black-teas',
            ],
            [
                'name' => 'Ароматизированная газированная вода',
                'parent_id' => null,
                'source_tag' => 'en:flavored-sparkling-waters',
            ],
            [
                'name' => 'Ароматизированный чай',
                'parent_id' => null,
                'source_tag' => 'en:flavored-teas',
            ],
            [
                'name' => 'Ароматизированная вода',
                'parent_id' => null,
                'source_tag' => 'en:flavored-waters',
            ],
            [
                'name' => 'Ароматизаторы',
                'parent_id' => null,
                'source_tag' => 'en:flavors',
            ],
            [
                'name' => 'Кукурузные чипсы со вкусовыми добавками',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-corn-crisps',
            ],
            [
                'name' => 'Ароматизированные кисломолочные десерты',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-fermented-dairy-desserts',
            ],
            [
                'name' => 'Ароматизированные кисломолочные десерты с сахаром и сливками',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-fermented-dairy-desserts-with-sugar-and-cream',
            ],
            [
                'name' => 'Ароматизированное молоко',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-milks',
            ],
            [
                'name' => 'Овсяные напитки со вкусовыми добавками',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-oat-based-drinks',
            ],
            [
                'name' => 'Картофельные чипсы со вкусовыми добавками',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-potato-crisps',
            ],
            [
                'name' => 'Ароматизированные сиропы',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-syrups',
            ],
            [
                'name' => 'Ароматизированные йогуртовые напитки',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-yogurt-drinks',
            ],
            [
                'name' => 'Ароматизированные йогурты',
                'parent_id' => null,
                'source_tag' => 'en:flavoured-yogurts',
            ],
            [
                'name' => 'Семена льна',
                'parent_id' => null,
                'source_tag' => 'en:flax-seeds',
            ],
            [
                'name' => 'Мука',
                'parent_id' => null,
                'source_tag' => 'en:flours',
            ],
            [
                'name' => 'Цветочный мед',
                'parent_id' => null,
                'source_tag' => 'en:flower-honeys',
            ],
            [
                'name' => 'Продукты питания',
                'parent_id' => null,
                'source_tag' => 'en:food',
            ],
            [
                'name' => 'Пищевые добавки',
                'parent_id' => null,
                'source_tag' => 'en:food-additives',
            ],
            [
                'name' => 'Четыре',
                'parent_id' => null,
                'source_tag' => 'en:four',
            ],
            [
                'name' => 'Франкфуртские сосиски',
                'parent_id' => null,
                'source_tag' => 'en:frankfurters',
            ],
            [
                'name' => 'Лиофилизированные продукты',
                'parent_id' => null,
                'source_tag' => 'en:freeze-dried-foods',
            ],
            [
                'name' => 'Кофе растворимый сублимированный',
                'parent_id' => null,
                'source_tag' => 'en:freeze-dried-instant-coffees',
            ],
            [
                'name' => 'Сублимированные растительные продукты',
                'parent_id' => null,
                'source_tag' => 'en:freeze-dried-plant-based-foods',
            ],
            [
                'name' => 'Французские сыры',
                'parent_id' => null,
                'source_tag' => 'en:french-cheeses',
            ],
            [
                'name' => 'Свежие сыры',
                'parent_id' => null,
                'source_tag' => 'en:fresh-cheeses',
            ],
            [
                'name' => 'Свежие огурцы',
                'parent_id' => null,
                'source_tag' => 'en:fresh-cucumbers',
            ],
            [
                'name' => 'Сырые яйца',
                'parent_id' => null,
                'source_tag' => 'en:fresh-eggs',
            ],
            [
                'name' => 'Свежие продукты',
                'parent_id' => null,
                'source_tag' => 'en:fresh-foods',
            ],
            [
                'name' => 'Свежий козий сыр',
                'parent_id' => null,
                'source_tag' => 'en:fresh-goat-cheese',
            ],
            [
                'name' => 'Свежие макаронные изделия',
                'parent_id' => null,
                'source_tag' => 'en:fresh-pasta',
            ],
            [
                'name' => 'Свежая паста с начинкой из сыра',
                'parent_id' => null,
                'source_tag' => 'en:fresh-pasta-stuffed-with-cheese',
            ],
            [
                'name' => 'Свежие растительные продукты',
                'parent_id' => null,
                'source_tag' => 'en:fresh-plant-based-foods',
            ],
            [
                'name' => 'Свежий гранатовый сок',
                'parent_id' => null,
                'source_tag' => 'en:fresh-pomegranate-juice',
            ],
            [
                'name' => 'Свежие томаты',
                'parent_id' => null,
                'source_tag' => 'en:fresh-tomatoes',
            ],
            [
                'name' => 'Свежие овощи',
                'parent_id' => null,
                'source_tag' => 'en:fresh-vegetables',
            ],
            [
                'name' => 'Картофель фри',
                'parent_id' => null,
                'source_tag' => 'en:fries',
            ],
            [
                'name' => 'С 3-х лет',
                'parent_id' => null,
                'source_tag' => 'en:from-3-years',
            ],
            [
                'name' => 'С 6 месяцев',
                'parent_id' => null,
                'source_tag' => 'en:from-6-months',
            ],
            [
                'name' => 'С 8 месяцев',
                'parent_id' => null,
                'source_tag' => 'en:from-8-months',
            ],
            [
                'name' => 'Замороженные ягоды',
                'parent_id' => null,
                'source_tag' => 'en:frozen-berries',
            ],
            [
                'name' => 'Замороженные зелёные бобы',
                'parent_id' => null,
                'source_tag' => 'en:frozen-broad-green-beans',
            ],
            [
                'name' => 'Замороженная брокколи',
                'parent_id' => null,
                'source_tag' => 'en:frozen-broccolis',
            ],
            [
                'name' => 'Замороженная брюссельская капуста',
                'parent_id' => null,
                'source_tag' => 'en:frozen-brussels-sprouts',
            ],
            [
                'name' => 'Замороженные соцветия цветной капусты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-cauliflower-florets',
            ],
            [
                'name' => 'Замороженные куриные наггетсы',
                'parent_id' => null,
                'source_tag' => 'en:frozen-chicken-nuggets',
            ],
            [
                'name' => 'Холодные десерты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-desserts',
            ],
            [
                'name' => 'Замороженая рыба',
                'parent_id' => null,
                'source_tag' => 'en:frozen-fishes',
            ],
            [
                'name' => 'Замороженные продукты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-foods',
            ],
            [
                'name' => 'Замороженый картофель фри',
                'parent_id' => null,
                'source_tag' => 'en:frozen-fried-potatoes',
            ],
            [
                'name' => 'Замороженный картофель фри',
                'parent_id' => null,
                'source_tag' => 'en:frozen-fries',
            ],
            [
                'name' => 'Замороженные фрукты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-fruits',
            ],
            [
                'name' => 'Замороженная стручковая фасоль',
                'parent_id' => null,
                'source_tag' => 'en:frozen-green-beans',
            ],
            [
                'name' => 'Замороженные изделия из мясного фарша',
                'parent_id' => null,
                'source_tag' => 'en:frozen-ground-meat-preparations',
            ],
            [
                'name' => 'Замороженные бобовые',
                'parent_id' => null,
                'source_tag' => 'en:frozen-legumes',
            ],
            [
                'name' => 'Замороженные мясные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-meat-preparations',
            ],
            [
                'name' => 'Замороженное мясо',
                'parent_id' => null,
                'source_tag' => 'en:frozen-meats',
            ],
            [
                'name' => 'Замороженные овощные смеси',
                'parent_id' => null,
                'source_tag' => 'en:frozen-mixed-vegetables',
            ],
            [
                'name' => 'Замороженные блины',
                'parent_id' => null,
                'source_tag' => 'en:frozen-pancakes',
            ],
            [
                'name' => 'Замороженные макаронные изделия',
                'parent_id' => null,
                'source_tag' => 'en:frozen-pasta',
            ],
            [
                'name' => 'Замороженая пицца',
                'parent_id' => null,
                'source_tag' => 'en:frozen-pizzas',
            ],
            [
                'name' => 'Замороженные пиццы и пироги',
                'parent_id' => null,
                'source_tag' => 'en:frozen-pizzas-and-pies',
            ],
            [
                'name' => 'Замороженные блюда из растений',
                'parent_id' => null,
                'source_tag' => 'en:frozen-plant-based-foods',
            ],
            [
                'name' => 'Замороженные смеси растительных продуктов',
                'parent_id' => null,
                'source_tag' => 'en:frozen-plant-based-foods-mixes',
            ],
            [
                'name' => 'Замороженные равиоли',
                'parent_id' => null,
                'source_tag' => 'en:frozen-ravioli',
            ],
            [
                'name' => 'Замороженные готовые обеды',
                'parent_id' => null,
                'source_tag' => 'en:frozen-ready-made-meals',
            ],
            [
                'name' => 'Замороженный обжаренный картофель фри',
                'parent_id' => null,
                'source_tag' => 'en:frozen-roasted-french-fries',
            ],
            [
                'name' => 'Замороженые морепродукты',
                'parent_id' => null,
                'source_tag' => 'en:frozen-seafood',
            ],
            [
                'name' => 'Замороженные супы',
                'parent_id' => null,
                'source_tag' => 'en:frozen-soups',
            ],
            [
                'name' => 'Замороженный шпинат',
                'parent_id' => null,
                'source_tag' => 'en:frozen-spinachs',
            ],
            [
                'name' => 'Замороженные палочки',
                'parent_id' => null,
                'source_tag' => 'en:frozen-sticks',
            ],
            [
                'name' => 'Замороженные овощные супы',
                'parent_id' => null,
                'source_tag' => 'en:frozen-vegetable-soups',
            ],
            [
                'name' => 'Замороженные овощи',
                'parent_id' => null,
                'source_tag' => 'en:frozen-vegetables',
            ],
            [
                'name' => 'Фруктоза',
                'parent_id' => null,
                'source_tag' => 'en:fructose',
            ],
            [
                'name' => 'Масла из плодов и плодовых косточек',
                'parent_id' => null,
                'source_tag' => 'en:fruit-and-fruit-seed-oils',
            ],
            [
                'name' => 'Фруктовые и овощные соки',
                'parent_id' => null,
                'source_tag' => 'en:fruit-and-vegetable-juices',
            ],
            [
                'name' => 'Фруктовые и овощные консервы',
                'parent_id' => null,
                'source_tag' => 'en:fruit-and-vegetable-preserves',
            ],
            [
                'name' => 'Напитки на основе фруктов',
                'parent_id' => null,
                'source_tag' => 'en:fruit-based-beverages',
            ],
            [
                'name' => 'Фруктовые напитки для детей',
                'parent_id' => null,
                'source_tag' => 'en:fruit-based-beverages-for-babies',
            ],
            [
                'name' => 'блюда из фруктов',
                'parent_id' => null,
                'source_tag' => 'en:fruit-based-foods',
            ],
            [
                'name' => 'Фруктовые продукты и напитки',
                'parent_id' => null,
                'source_tag' => 'en:fruit-based-foods-and-beverages',
            ],
            [
                'name' => 'Готовые фруктовые продукты',
                'parent_id' => null,
                'source_tag' => 'en:fruit-based-foods-prepared',
            ],
            [
                'name' => 'Фруктовые йогурты с бифидобактериями',
                'parent_id' => null,
                'source_tag' => 'en:fruit-bifidus-yogurts',
            ],
            [
                'name' => 'Творог с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:fruit-cottage-cheeses',
            ],
            [
                'name' => 'Фруктовые джемы',
                'parent_id' => null,
                'source_tag' => 'en:fruit-jams',
            ],
            [
                'name' => 'Фруктовое желе',
                'parent_id' => null,
                'source_tag' => 'en:fruit-jellies',
            ],
            [
                'name' => 'Концентраты фруктовых соков',
                'parent_id' => null,
                'source_tag' => 'en:fruit-juice-concentrates',
            ],
            [
                'name' => 'Фруктовые соки',
                'parent_id' => null,
                'source_tag' => 'en:fruit-juices',
            ],
            [
                'name' => 'Фруктовые соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:fruit-juices-from-concentrate',
            ],
            [
                'name' => 'Плодовые нектары',
                'parent_id' => null,
                'source_tag' => 'en:fruit-nectars',
            ],
            [
                'name' => 'Фруктовые пасты',
                'parent_id' => null,
                'source_tag' => 'en:fruit-pastes',
            ],
            [
                'name' => 'Фруктовые консервы',
                'parent_id' => null,
                'source_tag' => 'en:fruit-preserves',
            ],
            [
                'name' => 'Фруктовые смузи',
                'parent_id' => null,
                'source_tag' => 'en:fruit-smoothies',
            ],
            [
                'name' => 'Фруктовые газированные напитки',
                'parent_id' => null,
                'source_tag' => 'en:fruit-sodas',
            ],
            [
                'name' => 'Фруктовые прохладительные напитки',
                'parent_id' => null,
                'source_tag' => 'en:fruit-soft-drinks',
            ],
            [
                'name' => 'Фруктовые йогурты',
                'parent_id' => null,
                'source_tag' => 'en:fruit-yogurts',
            ],
            [
                'name' => 'Фрукты',
                'parent_id' => null,
                'source_tag' => 'en:fruits',
            ],
            [
                'name' => 'Продукты из фруктов или овощей',
                'parent_id' => null,
                'source_tag' => 'en:fruits-and-vegetables-based-foods',
            ],
            [
                'name' => 'Продукты из фруктов',
                'parent_id' => null,
                'source_tag' => 'en:fruits-based-foods',
            ],
            [
                'name' => 'Фруктовые десерты',
                'parent_id' => null,
                'source_tag' => 'en:fruits-desserts',
            ],
            [
                'name' => 'Фрукты в сиропе',
                'parent_id' => null,
                'source_tag' => 'en:fruits-in-syrup',
            ],
            [
                'name' => 'Фруктовое пюре без добавления сахара',
                'parent_id' => null,
                'source_tag' => 'en:fruits-puree-without-sugar-added',
            ],
            [
                'name' => 'Имбирь маринованный',
                'parent_id' => null,
                'source_tag' => 'en:gari',
            ],
            [
                'name' => 'Чеснок',
                'parent_id' => null,
                'source_tag' => 'en:garlic',
            ],
            [
                'name' => 'Чеснок и продукты из него',
                'parent_id' => null,
                'source_tag' => 'en:garlic-and-their-products',
            ],
            [
                'name' => 'Желатин',
                'parent_id' => null,
                'source_tag' => 'en:gelatin',
            ],
            [
                'name' => 'Батарейки общего назначения',
                'parent_id' => null,
                'source_tag' => 'en:general-purpose-batteries',
            ],
            [
                'name' => 'Приправы',
                'parent_id' => null,
                'source_tag' => 'en:gewürzmittel',
            ],
            [
                'name' => 'Гхи',
                'parent_id' => null,
                'source_tag' => 'en:ghee',
            ],
            [
                'name' => 'Корнишоны',
                'parent_id' => null,
                'source_tag' => 'en:gherkins',
            ],
            [
                'name' => 'Имбирь',
                'parent_id' => null,
                'source_tag' => 'en:ginger',
            ],
            [
                'name' => 'Имбирное пиво',
                'parent_id' => null,
                'source_tag' => 'en:ginger-beer',
            ],
            [
                'name' => 'Имбирное печенье и пряники',
                'parent_id' => null,
                'source_tag' => 'en:gingerbreads',
            ],
            [
                'name' => 'Глазированное печенье',
                'parent_id' => null,
                'source_tag' => 'en:glazed-cookie',
            ],
            [
                'name' => 'Глазированные творожные сырки',
                'parent_id' => null,
                'source_tag' => 'en:glazed-cottage-cheese-bars',
            ],
            [
                'name' => 'Глюкоза',
                'parent_id' => null,
                'source_tag' => 'en:glucose',
            ],
            [
                'name' => 'Сыр из козьего молока',
                'parent_id' => null,
                'source_tag' => 'en:goat-cheeses',
            ],
            [
                'name' => 'Козье молоко',
                'parent_id' => null,
                'source_tag' => 'en:goat-milks',
            ],
            [
                'name' => 'Паштеты из гусиной печени',
                'parent_id' => null,
                'source_tag' => 'en:goose-liver-pates',
            ],
            [
                'name' => 'Сыр Гауда',
                'parent_id' => null,
                'source_tag' => 'en:gouda',
            ],
            [
                'name' => 'Козинаки',
                'parent_id' => null,
                'source_tag' => 'en:gozinaki',
            ],
            [
                'name' => 'Сыр грана падано',
                'parent_id' => null,
                'source_tag' => 'en:grana-padano',
            ],
            [
                'name' => 'Сахарный песок',
                'parent_id' => null,
                'source_tag' => 'en:granulated-sugars',
            ],
            [
                'name' => 'Виноградные соки',
                'parent_id' => null,
                'source_tag' => 'en:grape-juices',
            ],
            [
                'name' => 'Грейпфрутовые напитки',
                'parent_id' => null,
                'source_tag' => 'en:grapefruit-drinks',
            ],
            [
                'name' => 'Сок грейпфрутовый',
                'parent_id' => null,
                'source_tag' => 'en:grapefruit-juices',
            ],
            [
                'name' => 'Тертый сыр',
                'parent_id' => null,
                'source_tag' => 'en:grated-cheese',
            ],
            [
                'name' => 'Тёртый сыр эмменталь',
                'parent_id' => null,
                'source_tag' => 'en:grated-emmentaler',
            ],
            [
                'name' => 'Тёртый хрен',
                'parent_id' => null,
                'source_tag' => 'en:grated-horseradish',
            ],
            [
                'name' => 'Греческие масла и жиры',
                'parent_id' => null,
                'source_tag' => 'en:greek-oils-and-fats',
            ],
            [
                'name' => 'Греческий йогурт',
                'parent_id' => null,
                'source_tag' => 'en:greek-style-yogurts',
            ],
            [
                'name' => 'Натуральные йогурты греческого типа',
                'parent_id' => null,
                'source_tag' => 'en:greek-style-yogurts-plain',
            ],
            [
                'name' => 'Стручковая фасоль',
                'parent_id' => null,
                'source_tag' => 'en:green-beans',
            ],
            [
                'name' => 'Оливки зелёные',
                'parent_id' => null,
                'source_tag' => 'en:green-olives',
            ],
            [
                'name' => 'Зелёные оливки с начинкой из перца',
                'parent_id' => null,
                'source_tag' => 'en:green-olives-stuffed-of-peppers',
            ],
            [
                'name' => 'Зелёный горошек',
                'parent_id' => null,
                'source_tag' => 'en:green-peas',
            ],
            [
                'name' => 'Зелёные соусы песто',
                'parent_id' => null,
                'source_tag' => 'en:green-pestos',
            ],
            [
                'name' => 'Зелёные оливки без косточки',
                'parent_id' => null,
                'source_tag' => 'en:green-pitted-olives',
            ],
            [
                'name' => 'Фаршированные зелёные оливки',
                'parent_id' => null,
                'source_tag' => 'en:green-stuffed-olives',
            ],
            [
                'name' => 'Зелёный чай',
                'parent_id' => null,
                'source_tag' => 'en:green-teas',
            ],
            [
                'name' => 'Крупы',
                'parent_id' => null,
                'source_tag' => 'en:groats',
            ],
            [
                'name' => 'Бакалея',
                'parent_id' => null,
                'source_tag' => 'en:groceries',
            ],
            [
                'name' => 'Молотый чёрный перец',
                'parent_id' => null,
                'source_tag' => 'en:ground-black-peppers',
            ],
            [
                'name' => 'Куриный фарш',
                'parent_id' => null,
                'source_tag' => 'en:ground-chicken-meat',
            ],
            [
                'name' => 'Кофе молотый',
                'parent_id' => null,
                'source_tag' => 'en:ground-coffees',
            ],
            [
                'name' => 'Изделия из мясного фарша',
                'parent_id' => null,
                'source_tag' => 'en:ground-meat-preparations',
            ],
            [
                'name' => 'Мясной фарш',
                'parent_id' => null,
                'source_tag' => 'en:ground-meats',
            ],
            [
                'name' => 'Молотый перец',
                'parent_id' => null,
                'source_tag' => 'en:ground-peppers',
            ],
            [
                'name' => 'Молочные смеси для детей старшего возраста',
                'parent_id' => null,
                'source_tag' => 'en:growth-milks',
            ],
            [
                'name' => 'Нектары гуавы',
                'parent_id' => null,
                'source_tag' => 'en:guava-nectars',
            ],
            [
                'name' => 'Средства для волос',
                'parent_id' => null,
                'source_tag' => 'en:hair',
            ],
            [
                'name' => 'Уход за волосами',
                'parent_id' => null,
                'source_tag' => 'en:hair-care',
            ],
            [
                'name' => 'Гели для волос',
                'parent_id' => null,
                'source_tag' => 'en:hair-gel',
            ],
            [
                'name' => 'Халяльные продукты',
                'parent_id' => null,
                'source_tag' => 'en:halol',
            ],
            [
                'name' => 'Халва',
                'parent_id' => null,
                'source_tag' => 'en:halva',
            ],
            [
                'name' => 'Пицца с ветчиной',
                'parent_id' => null,
                'source_tag' => 'en:ham-pizzas',
            ],
            [
                'name' => 'Булочки для гамбургеров',
                'parent_id' => null,
                'source_tag' => 'en:hamburger-buns',
            ],
            [
                'name' => 'Гамбургер',
                'parent_id' => null,
                'source_tag' => 'en:hamburgers',
            ],
            [
                'name' => 'Ветчина',
                'parent_id' => null,
                'source_tag' => 'en:hams',
            ],
            [
                'name' => 'Леденцы',
                'parent_id' => null,
                'source_tag' => 'en:hard-candies',
            ],
            [
                'name' => 'Варёный спрессованный сыр',
                'parent_id' => null,
                'source_tag' => 'en:hard-cheeses',
            ],
            [
                'name' => 'Крепкие алкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:hard-liquors',
            ],
            [
                'name' => 'Хозяйственные товары',
                'parent_id' => null,
                'source_tag' => 'en:hardware',
            ],
            [
                'name' => 'Картофельные оладьи хашбраун',
                'parent_id' => null,
                'source_tag' => 'en:hash-browns',
            ],
            [
                'name' => 'Напитки из фундука',
                'parent_id' => null,
                'source_tag' => 'en:hazelnut-based-drinks',
            ],
            [
                'name' => 'Пасты из лесного ореха',
                'parent_id' => null,
                'source_tag' => 'en:hazelnut-spreads',
            ],
            [
                'name' => 'Зельц',
                'parent_id' => null,
                'source_tag' => 'en:head-cheese',
            ],
            [
                'name' => 'Наушники и гарнитуры',
                'parent_id' => null,
                'source_tag' => 'en:headphones-headsets',
            ],
            [
                'name' => 'Здоровье и красота',
                'parent_id' => null,
                'source_tag' => 'en:health-beauty',
            ],
            [
                'name' => 'Товары для здоровья',
                'parent_id' => null,
                'source_tag' => 'en:health-care',
            ],
            [
                'name' => 'Радиаторы отопления',
                'parent_id' => null,
                'source_tag' => 'en:heating-radiators',
            ],
            [
                'name' => 'Травяные ликёры',
                'parent_id' => null,
                'source_tag' => 'en:herbal-liqueur',
            ],
            [
                'name' => 'Смеси для травяного чая',
                'parent_id' => null,
                'source_tag' => 'en:herbal-tea-blends',
            ],
            [
                'name' => 'Травяные чаи и настойки',
                'parent_id' => null,
                'source_tag' => 'en:herbal-teas',
            ],
            [
                'name' => 'Чай в пакетиках',
                'parent_id' => null,
                'source_tag' => 'en:herbal-teas-in-tea-bags',
            ],
            [
                'name' => 'Травы',
                'parent_id' => null,
                'source_tag' => 'en:herbs',
            ],
            [
                'name' => 'Пряные травы и специи',
                'parent_id' => null,
                'source_tag' => 'en:herbs-and-spices',
            ],
            [
                'name' => 'Сельдь',
                'parent_id' => null,
                'source_tag' => 'en:herring',
            ],
            [
                'name' => 'Хобби и творчество',
                'parent_id' => null,
                'source_tag' => 'en:hobbies-creative-arts',
            ],
            [
                'name' => 'Товары для дома и сада',
                'parent_id' => null,
                'source_tag' => 'en:home-garden',
            ],
            [
                'name' => 'Гомогенизированное молоко',
                'parent_id' => null,
                'source_tag' => 'en:homogenized-milks',
            ],
            [
                'name' => 'Цветочный мёд',
                'parent_id' => null,
                'source_tag' => 'en:honey-wildflower',
            ],
            [
                'name' => 'Мёд',
                'parent_id' => null,
                'source_tag' => 'en:honeys',
            ],
            [
                'name' => 'Горячие напитки',
                'parent_id' => null,
                'source_tag' => 'en:hot-beverages',
            ],
            [
                'name' => 'Острые соусы',
                'parent_id' => null,
                'source_tag' => 'en:hot-sauces',
            ],
            [
                'name' => 'Бытовая техника',
                'parent_id' => null,
                'source_tag' => 'en:household-appliances',
            ],
            [
                'name' => 'Бытовые чистящие средства',
                'parent_id' => null,
                'source_tag' => 'en:household-cleaning-products',
            ],
            [
                'name' => 'Товары для уборки',
                'parent_id' => null,
                'source_tag' => 'en:household-cleaning-supplies',
            ],
            [
                'name' => 'Товары для домашнего хозяйства',
                'parent_id' => null,
                'source_tag' => 'en:household-supplies',
            ],
            [
                'name' => 'Хуммус',
                'parent_id' => null,
                'source_tag' => 'en:hummus',
            ],
            [
                'name' => 'Гигиена',
                'parent_id' => null,
                'source_tag' => 'en:hygiene',
            ],
            [
                'name' => 'Мороженое в батончиках',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-bars',
            ],
            [
                'name' => 'Батончики мороженого в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-bars-coated-with-chocolate',
            ],
            [
                'name' => 'Мороженое в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-candy-chocolate-bars',
            ],
            [
                'name' => 'Мороженое в рожке',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-cones',
            ],
            [
                'name' => 'Мороженое в порционных стаканчиках',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-in-individual-cup',
            ],
            [
                'name' => 'Мороженое-сэндвичи',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-sandwiches',
            ],
            [
                'name' => 'Мороженое в контейнерах',
                'parent_id' => null,
                'source_tag' => 'en:ice-cream-tubs',
            ],
            [
                'name' => 'мороженое',
                'parent_id' => null,
                'source_tag' => 'en:ice-creams',
            ],
            [
                'name' => 'Мороженное',
                'parent_id' => null,
                'source_tag' => 'en:ice-creams-and-sorbets',
            ],
            [
                'name' => 'Холодные кофейные напитки',
                'parent_id' => null,
                'source_tag' => 'en:iced-coffees',
            ],
            [
                'name' => 'Холодные чаи',
                'parent_id' => null,
                'source_tag' => 'en:iced-teas',
            ],
            [
                'name' => 'Неправильный тип продукта',
                'parent_id' => null,
                'source_tag' => 'en:incorrect-product-type',
            ],
            [
                'name' => 'Рис Индика',
                'parent_id' => null,
                'source_tag' => 'en:indica-rices',
            ],
            [
                'name' => 'Детские молочные смеси',
                'parent_id' => null,
                'source_tag' => 'en:infant-formulas',
            ],
            [
                'name' => 'Быстрорастворимые горячие напитки',
                'parent_id' => null,
                'source_tag' => 'en:instant-beverages',
            ],
            [
                'name' => 'Цикорий растворимый',
                'parent_id' => null,
                'source_tag' => 'en:instant-chicory',
            ],
            [
                'name' => 'Растворимые шоколадные порошки',
                'parent_id' => null,
                'source_tag' => 'en:instant-chocolate-powders',
            ],
            [
                'name' => 'Растворимые заменители кофе',
                'parent_id' => null,
                'source_tag' => 'en:instant-coffee-substitutes',
            ],
            [
                'name' => 'Растворимый кофе без сахара',
                'parent_id' => null,
                'source_tag' => 'en:instant-coffee-without-sugar',
            ],
            [
                'name' => 'Растворимый кофе',
                'parent_id' => null,
                'source_tag' => 'en:instant-coffees',
            ],
            [
                'name' => 'Картофельное пюре быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'en:instant-mashed-potatoes',
            ],
            [
                'name' => 'Супы быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'en:instant-noodle-soups',
            ],
            [
                'name' => 'Лапша быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'en:instant-noodles',
            ],
            [
                'name' => 'Макаронные изделия быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'en:instant-pasta',
            ],
            [
                'name' => 'Растворимые смеси для кофе с молоком',
                'parent_id' => null,
                'source_tag' => 'en:instant-powder-for-coffee-with-milk',
            ],
            [
                'name' => 'Ирландский виски',
                'parent_id' => null,
                'source_tag' => 'en:irish-whiskey',
            ],
            [
                'name' => 'Итальянские сыры',
                'parent_id' => null,
                'source_tag' => 'en:italian-cheeses',
            ],
            [
                'name' => 'Граппа',
                'parent_id' => null,
                'source_tag' => 'en:italian-grape-marc-spirit-or-grape-marc',
            ],
            [
                'name' => 'Варенья',
                'parent_id' => null,
                'source_tag' => 'en:jams',
            ],
            [
                'name' => 'Японские пельмени',
                'parent_id' => null,
                'source_tag' => 'en:japanese-ravioli',
            ],
            [
                'name' => 'Желейные десерты',
                'parent_id' => null,
                'source_tag' => 'en:jelly-desserts',
            ],
            [
                'name' => 'Джокер',
                'parent_id' => null,
                'source_tag' => 'en:joker',
            ],
            [
                'name' => 'Соки и нектары',
                'parent_id' => null,
                'source_tag' => 'en:juices-and-nectars',
            ],
            [
                'name' => 'Каймак',
                'parent_id' => null,
                'source_tag' => 'en:kaymak',
            ],
            [
                'name' => 'Кефир',
                'parent_id' => null,
                'source_tag' => 'en:kefir',
            ],
            [
                'name' => 'Кефир 1 %',
                'parent_id' => null,
                'source_tag' => 'en:kefir-1',
            ],
            [
                'name' => 'Кефир 2.5 %',
                'parent_id' => null,
                'source_tag' => 'en:kefir-2-5',
            ],
            [
                'name' => 'Кефир 3.2 %',
                'parent_id' => null,
                'source_tag' => 'en:kefir-3-2',
            ],
            [
                'name' => 'Кефир для детского питания',
                'parent_id' => null,
                'source_tag' => 'en:kefir-for-children',
            ],
            [
                'name' => 'Кетчуп',
                'parent_id' => null,
                'source_tag' => 'en:ketchup',
            ],
            [
                'name' => 'Колбаса',
                'parent_id' => null,
                'source_tag' => 'en:kielbasa',
            ],
            [
                'name' => 'Кухонная техника',
                'parent_id' => null,
                'source_tag' => 'en:kitchen-appliances',
            ],
            [
                'name' => 'Кухонные и столовые принадлежности',
                'parent_id' => null,
                'source_tag' => 'en:kitchen-dining',
            ],
            [
                'name' => 'Кухонные инструменты и утварь',
                'parent_id' => null,
                'source_tag' => 'en:kitchen-tools-utensils',
            ],
            [
                'name' => 'Киви',
                'parent_id' => null,
                'source_tag' => 'en:kiwifruits',
            ],
            [
                'name' => 'Чайный квас',
                'parent_id' => null,
                'source_tag' => 'en:kombuchas',
            ],
            [
                'name' => 'Квас',
                'parent_id' => null,
                'source_tag' => 'en:kvass',
            ],
            [
                'name' => 'молоко безлактозное',
                'parent_id' => null,
                'source_tag' => 'en:lactose-free-milk',
            ],
            [
                'name' => 'Лагеры',
                'parent_id' => null,
                'source_tag' => 'en:lagers',
            ],
            [
                'name' => 'Пиво ламбик',
                'parent_id' => null,
                'source_tag' => 'en:lambic-beers',
            ],
            [
                'name' => 'Сгущённое молоко',
                'parent_id' => null,
                'source_tag' => 'en:lapte-condensat',
            ],
            [
                'name' => 'Средства для стирки',
                'parent_id' => null,
                'source_tag' => 'en:laundry-supplies',
            ],
            [
                'name' => 'Листовые овощи',
                'parent_id' => null,
                'source_tag' => 'en:leaf-vegetables',
            ],
            [
                'name' => 'Нежирная рыба',
                'parent_id' => null,
                'source_tag' => 'en:lean-fishes',
            ],
            [
                'name' => 'Обезжиренный творог',
                'parent_id' => null,
                'source_tag' => 'en:lean-quark',
            ],
            [
                'name' => 'Напитки из бобовых',
                'parent_id' => null,
                'source_tag' => 'en:legume-based-drinks',
            ],
            [
                'name' => 'Пасты из бобовых',
                'parent_id' => null,
                'source_tag' => 'en:legume-butters',
            ],
            [
                'name' => 'Плоды бобовых',
                'parent_id' => null,
                'source_tag' => 'en:legume-seeds',
            ],
            [
                'name' => 'Бобовые',
                'parent_id' => null,
                'source_tag' => 'en:legumes',
            ],
            [
                'name' => 'Продукты из бобовых растений',
                'parent_id' => null,
                'source_tag' => 'en:legumes-and-their-products',
            ],
            [
                'name' => 'Чёрный чай с лимоном',
                'parent_id' => null,
                'source_tag' => 'en:lemon-flavored-black-teas',
            ],
            [
                'name' => 'Лимонное желе',
                'parent_id' => null,
                'source_tag' => 'en:lemon-jellies',
            ],
            [
                'name' => 'Лимонный сок',
                'parent_id' => null,
                'source_tag' => 'en:lemon-juice',
            ],
            [
                'name' => 'Лимонные прохладительные напитки',
                'parent_id' => null,
                'source_tag' => 'en:lemon-soft-drinks',
            ],
            [
                'name' => 'Чаи с лимоном',
                'parent_id' => null,
                'source_tag' => 'en:lemon-teas',
            ],
            [
                'name' => 'Лимонад',
                'parent_id' => null,
                'source_tag' => 'en:lemonade',
            ],
            [
                'name' => 'Лимонад с ароматизированным сиропом',
                'parent_id' => null,
                'source_tag' => 'en:lemonade-with-flavoured-syrup',
            ],
            [
                'name' => 'Лимонад',
                'parent_id' => null,
                'source_tag' => 'en:lemonades',
            ],
            [
                'name' => 'Лимонады с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:lemonades-with-sugar',
            ],
            [
                'name' => 'Чечевичные пасты',
                'parent_id' => null,
                'source_tag' => 'en:lentil-spreads',
            ],
            [
                'name' => 'Чечевица',
                'parent_id' => null,
                'source_tag' => 'en:lentils',
            ],
            [
                'name' => 'Латук',
                'parent_id' => null,
                'source_tag' => 'en:lettuces',
            ],
            [
                'name' => 'Низкокалорийные фруктовые газированные напитки',
                'parent_id' => null,
                'source_tag' => 'en:light-fruit-sodas',
            ],
            [
                'name' => 'Зажигалки и спички',
                'parent_id' => null,
                'source_tag' => 'en:lighters-matches',
            ],
            [
                'name' => 'Лаймы',
                'parent_id' => null,
                'source_tag' => 'en:limes',
            ],
            [
                'name' => 'Брусника',
                'parent_id' => null,
                'source_tag' => 'en:lingonberries',
            ],
            [
                'name' => 'Лингвини',
                'parent_id' => null,
                'source_tag' => 'en:linguine',
            ],
            [
                'name' => 'Ликёры',
                'parent_id' => null,
                'source_tag' => 'en:liqueurs',
            ],
            [
                'name' => 'Ультрапастеризованные жидкие сливки жирностью 15–20 %',
                'parent_id' => null,
                'source_tag' => 'en:liquid-15-20-fat-light-cream-uht',
            ],
            [
                'name' => 'Жидкая карамель',
                'parent_id' => null,
                'source_tag' => 'en:liquid-caramel',
            ],
            [
                'name' => 'Жидкое мыло',
                'parent_id' => null,
                'source_tag' => 'en:liquid-soaps',
            ],
            [
                'name' => 'Лакричные конфеты',
                'parent_id' => null,
                'source_tag' => 'en:liquorice-candies',
            ],
            [
                'name' => 'Литовское пиво',
                'parent_id' => null,
                'source_tag' => 'en:lithuanian-beers',
            ],
            [
                'name' => 'Печёночные паштеты',
                'parent_id' => null,
                'source_tag' => 'en:liver-pates',
            ],
            [
                'name' => 'Леденец',
                'parent_id' => null,
                'source_tag' => 'en:lollipops',
            ],
            [
                'name' => 'Длиннозёрный рис',
                'parent_id' => null,
                'source_tag' => 'en:long-grain-rices',
            ],
            [
                'name' => 'Йогурты пониженной жирности',
                'parent_id' => null,
                'source_tag' => 'en:low-fat-yogurts',
            ],
            [
                'name' => 'молоко низколактозное',
                'parent_id' => null,
                'source_tag' => 'en:low-lactose-milk',
            ],
            [
                'name' => 'Орехи макадамия',
                'parent_id' => null,
                'source_tag' => 'en:macadamia-nuts',
            ],
            [
                'name' => 'Макарон — миндальное печенье',
                'parent_id' => null,
                'source_tag' => 'en:macarons',
            ],
            [
                'name' => 'Мадлен',
                'parent_id' => null,
                'source_tag' => 'en:madeleines',
            ],
            [
                'name' => 'Маковые рулеты',
                'parent_id' => null,
                'source_tag' => 'en:makowiec',
            ],
            [
                'name' => 'Мандарины',
                'parent_id' => null,
                'source_tag' => 'en:mandarin-oranges',
            ],
            [
                'name' => 'Мандарины',
                'parent_id' => null,
                'source_tag' => 'en:mandarins',
            ],
            [
                'name' => 'Нектары манго',
                'parent_id' => null,
                'source_tag' => 'en:mango-nectars',
            ],
            [
                'name' => 'Манго',
                'parent_id' => null,
                'source_tag' => 'en:mangoes',
            ],
            [
                'name' => 'Кленовые сиропы',
                'parent_id' => null,
                'source_tag' => 'en:maple-syrups',
            ],
            [
                'name' => 'Маргарины',
                'parent_id' => null,
                'source_tag' => 'en:margarines',
            ],
            [
                'name' => 'Маринады',
                'parent_id' => null,
                'source_tag' => 'en:marinades',
            ],
            [
                'name' => 'Маринованные морепродукты',
                'parent_id' => null,
                'source_tag' => 'en:marinated-seafood',
            ],
            [
                'name' => 'Мармелады',
                'parent_id' => null,
                'source_tag' => 'en:marmalades',
            ],
            [
                'name' => 'Маршмеллоу',
                'parent_id' => null,
                'source_tag' => 'en:marshmallows',
            ],
            [
                'name' => 'Маршмеллоу в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:marshmallows-coated-with-chocolate',
            ],
            [
                'name' => 'Маршмеллоу с пюре манго',
                'parent_id' => null,
                'source_tag' => 'en:marshmallows-with-mango-puree',
            ],
            [
                'name' => 'Марципан',
                'parent_id' => null,
                'source_tag' => 'en:marzipan',
            ],
            [
                'name' => 'Маскарпоне',
                'parent_id' => null,
                'source_tag' => 'en:mascarpone',
            ],
            [
                'name' => 'Пюре картофельное',
                'parent_id' => null,
                'source_tag' => 'en:mashed-potatoes',
            ],
            [
                'name' => 'Овощные пюре',
                'parent_id' => null,
                'source_tag' => 'en:mashed-vegetables',
            ],
            [
                'name' => 'Майонез',
                'parent_id' => null,
                'source_tag' => 'en:mayonnaises',
            ],
            [
                'name' => 'Соусы для блюд',
                'parent_id' => null,
                'source_tag' => 'en:meal-sauces',
            ],
            [
                'name' => 'Блюда готовые к употреблению',
                'parent_id' => null,
                'source_tag' => 'en:meals',
            ],
            [
                'name' => 'Блюда из говядины',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-beef',
            ],
            [
                'name' => 'Блюда из курицы',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-chicken',
            ],
            [
                'name' => 'Блюда с рыбой',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-fish',
            ],
            [
                'name' => 'Блюда с мясом',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-meat',
            ],
            [
                'name' => 'блюда из свинины',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-pork',
            ],
            [
                'name' => 'Мясо птицы',
                'parent_id' => null,
                'source_tag' => 'en:meals-with-poultry',
            ],
            [
                'name' => 'Измерительные весы',
                'parent_id' => null,
                'source_tag' => 'en:measuring-scales',
            ],
            [
                'name' => 'Измерительные инструменты и датчики',
                'parent_id' => null,
                'source_tag' => 'en:measuring-tools-sensors',
            ],
            [
                'name' => 'Заменители мяса',
                'parent_id' => null,
                'source_tag' => 'en:meat-alternatives',
            ],
            [
                'name' => 'Мясозаменители',
                'parent_id' => null,
                'source_tag' => 'en:meat-analogues',
            ],
            [
                'name' => 'Мясное заливное',
                'parent_id' => null,
                'source_tag' => 'en:meat-aspic',
            ],
            [
                'name' => 'Мясные соусы для макаронных изделий',
                'parent_id' => null,
                'source_tag' => 'en:meat-based-pasta-sauces',
            ],
            [
                'name' => 'Мясные соусы',
                'parent_id' => null,
                'source_tag' => 'en:meat-based-sauces',
            ],
            [
                'name' => 'Мясные котлеты',
                'parent_id' => null,
                'source_tag' => 'en:meat-patties',
            ],
            [
                'name' => 'Мясные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'en:meat-preparations',
            ],
            [
                'name' => 'Равиоли с мясом',
                'parent_id' => null,
                'source_tag' => 'en:meat-ravioli',
            ],
            [
                'name' => 'Мясо',
                'parent_id' => null,
                'source_tag' => 'en:meats',
            ],
            [
                'name' => 'Продукты из мяса',
                'parent_id' => null,
                'source_tag' => 'en:meats-and-their-products',
            ],
            [
                'name' => 'Медиапродукция',
                'parent_id' => null,
                'source_tag' => 'en:media',
            ],
            [
                'name' => 'Лекарственные средства',
                'parent_id' => null,
                'source_tag' => 'en:medicine-drugs',
            ],
            [
                'name' => 'Среднезёрный рис',
                'parent_id' => null,
                'source_tag' => 'en:medium-grain-rices',
            ],
            [
                'name' => 'Дынные нектары',
                'parent_id' => null,
                'source_tag' => 'en:melon-nectars',
            ],
            [
                'name' => 'Дынные нектары с семенами базилика',
                'parent_id' => null,
                'source_tag' => 'en:melon-nectars-with-basil-seeds',
            ],
            [
                'name' => 'Тыквина',
                'parent_id' => null,
                'source_tag' => 'en:melons',
            ],
            [
                'name' => 'Разогреваемые готовые обеды',
                'parent_id' => null,
                'source_tag' => 'en:microwave-meals',
            ],
            [
                'name' => 'Плитки молочного шоколада',
                'parent_id' => null,
                'source_tag' => 'en:milk-chocolate-bar',
            ],
            [
                'name' => 'Печенье с молочным шоколадом',
                'parent_id' => null,
                'source_tag' => 'en:milk-chocolate-biscuits',
            ],
            [
                'name' => 'Молочный шоколад',
                'parent_id' => null,
                'source_tag' => 'en:milk-chocolates',
            ],
            [
                'name' => 'Молочный шоколад с миндалём',
                'parent_id' => null,
                'source_tag' => 'en:milk-chocolates-with-almonds',
            ],
            [
                'name' => 'Молочный шоколад с фундуком',
                'parent_id' => null,
                'source_tag' => 'en:milk-chocolates-with-hazelnuts',
            ],
            [
                'name' => 'варёная сгущёнка',
                'parent_id' => null,
                'source_tag' => 'en:milk-jams',
            ],
            [
                'name' => 'Сухое молоко',
                'parent_id' => null,
                'source_tag' => 'en:milk-powders',
            ],
            [
                'name' => 'Заменители молока',
                'parent_id' => null,
                'source_tag' => 'en:milk-substitutes',
            ],
            [
                'name' => 'Молочный жир',
                'parent_id' => null,
                'source_tag' => 'en:milkfat',
            ],
            [
                'name' => 'Молоко',
                'parent_id' => null,
                'source_tag' => 'en:milks',
            ],
            [
                'name' => 'Жидкое и сухое молоко',
                'parent_id' => null,
                'source_tag' => 'en:milks-liquid-and-powder',
            ],
            [
                'name' => 'Молочные коктейли',
                'parent_id' => null,
                'source_tag' => 'en:milkshakes',
            ],
            [
                'name' => 'Просо',
                'parent_id' => null,
                'source_tag' => 'en:millet',
            ],
            [
                'name' => 'Минеральная вода',
                'parent_id' => null,
                'source_tag' => 'en:mineral-waters',
            ],
            [
                'name' => 'Мята',
                'parent_id' => null,
                'source_tag' => 'en:mint',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:mioi-uiugn',
            ],
            [
                'name' => 'Мисо',
                'parent_id' => null,
                'source_tag' => 'en:misos',
            ],
            [
                'name' => 'Мультизерновые хлопья',
                'parent_id' => null,
                'source_tag' => 'en:mixed-cereal-flakes',
            ],
            [
                'name' => 'Смеси орехов и сухофруктов',
                'parent_id' => null,
                'source_tag' => 'en:mixed-nuts-and-dried-fruits',
            ],
            [
                'name' => 'Смеси растительных напитков',
                'parent_id' => null,
                'source_tag' => 'en:mixed-plant-milks',
            ],
            [
                'name' => 'Смеси растительных масел',
                'parent_id' => null,
                'source_tag' => 'en:mixed-vegetable-oils',
            ],
            [
                'name' => 'Овощные смеси',
                'parent_id' => null,
                'source_tag' => 'en:mixed-vegetables',
            ],
            [
                'name' => 'Формование',
                'parent_id' => null,
                'source_tag' => 'en:molding',
            ],
            [
                'name' => 'Моллюски',
                'parent_id' => null,
                'source_tag' => 'en:mollusc',
            ],
            [
                'name' => 'Моцарелла',
                'parent_id' => null,
                'source_tag' => 'en:mozzarella',
            ],
            [
                'name' => 'Мюсли',
                'parent_id' => null,
                'source_tag' => 'en:mueslis',
            ],
            [
                'name' => 'Мюсли с шоколадом',
                'parent_id' => null,
                'source_tag' => 'en:mueslis-with-chocolate',
            ],
            [
                'name' => 'Мюсли с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:mueslis-with-fruits',
            ],
            [
                'name' => 'Маффины',
                'parent_id' => null,
                'source_tag' => 'en:muffins',
            ],
            [
                'name' => 'Соки шелковицы',
                'parent_id' => null,
                'source_tag' => 'en:mulberry-juices',
            ],
            [
                'name' => 'Мультифруктовые соки',
                'parent_id' => null,
                'source_tag' => 'en:multifruit-juices',
            ],
            [
                'name' => 'Мультифруктовые соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:multifruit-juices-from-concentrate',
            ],
            [
                'name' => 'Мульти-фруктовые нектары',
                'parent_id' => null,
                'source_tag' => 'en:multifruit-nectars',
            ],
            [
                'name' => 'Нарезанный многозерновой хлеб',
                'parent_id' => null,
                'source_tag' => 'en:multigrain-sliced-breads',
            ],
            [
                'name' => 'Мюсли',
                'parent_id' => null,
                'source_tag' => 'en:musely',
            ],
            [
                'name' => 'Грибы',
                'parent_id' => null,
                'source_tag' => 'en:mushrooms',
            ],
            [
                'name' => 'Грибы и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:mushrooms-and-their-products',
            ],
            [
                'name' => 'Мидии',
                'parent_id' => null,
                'source_tag' => 'en:mussels',
            ],
            [
                'name' => 'Горчица',
                'parent_id' => null,
                'source_tag' => 'en:mustards',
            ],
            [
                'name' => 'Горчица',
                'parent_id' => null,
                'source_tag' => 'en:musztarda',
            ],
            [
                'name' => 'Сарептская горчица',
                'parent_id' => null,
                'source_tag' => 'en:musztarda-sarepska',
            ],
            [
                'name' => 'Природная минеральная вода',
                'parent_id' => null,
                'source_tag' => 'en:natural-mineral-waters',
            ],
            [
                'name' => 'Натуральные заменители сахара',
                'parent_id' => null,
                'source_tag' => 'en:natural-sugar-substitutes',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'en:nni-0',
            ],
            [
                'name' => 'Нехаляльные продукты',
                'parent_id' => null,
                'source_tag' => 'en:no-halal-haram',
            ],
            [
                'name' => 'Безалкогольное пиво',
                'parent_id' => null,
                'source_tag' => 'en:non-alcoholic-beers',
            ],
            [
                'name' => 'Безалкогольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:non-alcoholic-beverages',
            ],
            [
                'name' => 'Природная негазированная минеральная вода',
                'parent_id' => null,
                'source_tag' => 'en:non-carbonated-natural-mineral-waters',
            ],
            [
                'name' => 'Немолочные десерты',
                'parent_id' => null,
                'source_tag' => 'en:non-dairy-desserts',
            ],
            [
                'name' => 'Немолочные ферментированные продукты',
                'parent_id' => null,
                'source_tag' => 'en:non-dairy-fermented-foods',
            ],
            [
                'name' => 'Немолочные йогурты',
                'parent_id' => null,
                'source_tag' => 'en:non-dairy-yogurts',
            ],
            [
                'name' => 'Непищевые продукты',
                'parent_id' => null,
                'source_tag' => 'en:non-food-products',
            ],
            [
                'name' => 'Товары вне справочника открытых данных о товарах',
                'parent_id' => null,
                'source_tag' => 'en:non-open-products-facts',
            ],
            [
                'name' => 'Масло подсолнечное нерафинированное',
                'parent_id' => null,
                'source_tag' => 'en:nonrefined-sunflower-oils',
            ],
            [
                'name' => 'Лапша',
                'parent_id' => null,
                'source_tag' => 'en:noodles',
            ],
            [
                'name' => 'Водоросли нори',
                'parent_id' => null,
                'source_tag' => 'en:nori-seaweeds',
            ],
            [
                'name' => 'нуга',
                'parent_id' => null,
                'source_tag' => 'en:nougats',
            ],
            [
                'name' => 'Ореховые батончики',
                'parent_id' => null,
                'source_tag' => 'en:nut-bars',
            ],
            [
                'name' => 'Ореховое молоко',
                'parent_id' => null,
                'source_tag' => 'en:nut-based-drinks',
            ],
            [
                'name' => 'Ореховые пасты',
                'parent_id' => null,
                'source_tag' => 'en:nut-butters',
            ],
            [
                'name' => 'Ореховые кондитерские изделия',
                'parent_id' => null,
                'source_tag' => 'en:nut-confectioneries',
            ],
            [
                'name' => 'Орехи',
                'parent_id' => null,
                'source_tag' => 'en:nuts',
            ],
            [
                'name' => 'Орехи и продукты из орехов',
                'parent_id' => null,
                'source_tag' => 'en:nuts-and-their-products',
            ],
            [
                'name' => 'Овёс',
                'parent_id' => null,
                'source_tag' => 'en:oat',
            ],
            [
                'name' => 'Овсяное молоко',
                'parent_id' => null,
                'source_tag' => 'en:oat-based-drinks',
            ],
            [
                'name' => 'Овсяные отруби',
                'parent_id' => null,
                'source_tag' => 'en:oat-brans',
            ],
            [
                'name' => 'Овсяный напиток',
                'parent_id' => null,
                'source_tag' => 'en:oatmeal drink',
            ],
            [
                'name' => 'Печенье овсяное',
                'parent_id' => null,
                'source_tag' => 'en:oatmeal-biscuits',
            ],
            [
                'name' => 'Овсяное печенье',
                'parent_id' => null,
                'source_tag' => 'en:oatmeal-cookies',
            ],
            [
                'name' => 'Пасты из масличных семян',
                'parent_id' => null,
                'source_tag' => 'en:oilseed-purees',
            ],
            [
                'name' => 'Оливковое масло',
                'parent_id' => null,
                'source_tag' => 'en:olive-oils',
            ],
            [
                'name' => 'Греческие оливковые масла',
                'parent_id' => null,
                'source_tag' => 'en:olive-oils-from-greece',
            ],
            [
                'name' => 'Продукты из оливок',
                'parent_id' => null,
                'source_tag' => 'en:olive-tree-products',
            ],
            [
                'name' => 'Оливки',
                'parent_id' => null,
                'source_tag' => 'en:olives',
            ],
            [
                'name' => 'Омлеты',
                'parent_id' => null,
                'source_tag' => 'en:omelettes',
            ],
            [
                'name' => 'Чай улун',
                'parent_id' => null,
                'source_tag' => 'en:oolong-teas',
            ],
            [
                'name' => 'Открытые данные о косметике',
                'parent_id' => null,
                'source_tag' => 'en:open-beauty-facts',
            ],
            [
                'name' => 'Открытые данные о кормах для животных',
                'parent_id' => null,
                'source_tag' => 'en:open-pet-food-facts',
            ],
            [
                'name' => 'Открытые пироги',
                'parent_id' => null,
                'source_tag' => 'en:open-pies',
            ],
            [
                'name' => 'Открытые данные о товарах',
                'parent_id' => null,
                'source_tag' => 'en:open-products-facts',
            ],
            [
                'name' => 'Апельсиновые джемы',
                'parent_id' => null,
                'source_tag' => 'en:orange-jams',
            ],
            [
                'name' => 'Апельсиновые соки',
                'parent_id' => null,
                'source_tag' => 'en:orange-juices',
            ],
            [
                'name' => 'Апельсиновые соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:orange-juices-from-concentrate',
            ],
            [
                'name' => 'Апельсиновые нектары',
                'parent_id' => null,
                'source_tag' => 'en:orange-nectars',
            ],
            [
                'name' => 'Устричные соусы',
                'parent_id' => null,
                'source_tag' => 'en:oyster-sauces',
            ],
            [
                'name' => 'Сельдь тихоокеанская',
                'parent_id' => null,
                'source_tag' => 'en:pacific-herring',
            ],
            [
                'name' => 'Фасованное пиво',
                'parent_id' => null,
                'source_tag' => 'en:packaged-beers',
            ],
            [
                'name' => 'Обезболивающие средства',
                'parent_id' => null,
                'source_tag' => 'en:pain-reliever',
            ],
            [
                'name' => 'Расходные материалы для покраски',
                'parent_id' => null,
                'source_tag' => 'en:painting-consumables',
            ],
            [
                'name' => 'Светлые эли',
                'parent_id' => null,
                'source_tag' => 'en:pale-ales',
            ],
            [
                'name' => 'Слоёное печенье «Ушки»',
                'parent_id' => null,
                'source_tag' => 'en:palmiers',
            ],
            [
                'name' => 'Жареные на сковороде блюда',
                'parent_id' => null,
                'source_tag' => 'en:pan-fried-dishes',
            ],
            [
                'name' => 'Смеси для блинов',
                'parent_id' => null,
                'source_tag' => 'en:pancake-mixes',
            ],
            [
                'name' => 'Блины',
                'parent_id' => null,
                'source_tag' => 'en:pancakes',
            ],
            [
                'name' => 'Хлеб для панини',
                'parent_id' => null,
                'source_tag' => 'en:panini-breads',
            ],
            [
                'name' => 'Бумажные и пластиковые пакеты для покупок',
                'parent_id' => null,
                'source_tag' => 'en:paper-plastic-shopping-bags',
            ],
            [
                'name' => 'Паприка',
                'parent_id' => null,
                'source_tag' => 'en:paprika',
            ],
            [
                'name' => 'Пропаренный рис',
                'parent_id' => null,
                'source_tag' => 'en:parboiled-rices',
            ],
            [
                'name' => 'Петрушка',
                'parent_id' => null,
                'source_tag' => 'en:parsley',
            ],
            [
                'name' => 'Блюда из макарон',
                'parent_id' => null,
                'source_tag' => 'en:pasta-dishes',
            ],
            [
                'name' => 'Соусы для макаронных изделий',
                'parent_id' => null,
                'source_tag' => 'en:pasta-sauces',
            ],
            [
                'name' => 'Макаронные изделия с сырной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:pasta-stuffed-with-cheese',
            ],
            [
                'name' => 'Мясные пельмени',
                'parent_id' => null,
                'source_tag' => 'en:pasta-stuffed-with-meat',
            ],
            [
                'name' => 'Макаронные изделия с овощной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:pasta-stuffed-with-vegetables',
            ],
            [
                'name' => 'Макаронные изделия',
                'parent_id' => null,
                'source_tag' => 'en:pastas',
            ],
            [
                'name' => 'Макаронные изделия и пельмени',
                'parent_id' => null,
                'source_tag' => 'en:pastas-and-dumplings',
            ],
            [
                'name' => 'Молоко пастеризованное',
                'parent_id' => null,
                'source_tag' => 'en:pasteurised-milks',
            ],
            [
                'name' => 'Пастеризованные продукты',
                'parent_id' => null,
                'source_tag' => 'en:pasteurised-products',
            ],
            [
                'name' => 'Пастила',
                'parent_id' => null,
                'source_tag' => 'en:pastila',
            ],
            [
                'name' => 'Мучные изделия',
                'parent_id' => null,
                'source_tag' => 'en:pastries',
            ],
            [
                'name' => 'Паштет',
                'parent_id' => null,
                'source_tag' => 'en:pate',
            ],
            [
                'name' => 'Персиковые джемы',
                'parent_id' => null,
                'source_tag' => 'en:peach-jams',
            ],
            [
                'name' => 'Персиковые нектары',
                'parent_id' => null,
                'source_tag' => 'en:peach-nectars',
            ],
            [
                'name' => 'Персики в сиропе',
                'parent_id' => null,
                'source_tag' => 'en:peaches-in-syrup',
            ],
            [
                'name' => 'Арахисовая паста',
                'parent_id' => null,
                'source_tag' => 'en:peanut-butters',
            ],
            [
                'name' => 'Арахис',
                'parent_id' => null,
                'source_tag' => 'en:peanuts',
            ],
            [
                'name' => 'Грушевый сидр',
                'parent_id' => null,
                'source_tag' => 'en:pear-cider',
            ],
            [
                'name' => 'Грушевые джемы',
                'parent_id' => null,
                'source_tag' => 'en:pear-jams',
            ],
            [
                'name' => 'Грушевые соки',
                'parent_id' => null,
                'source_tag' => 'en:pear-juices',
            ],
            [
                'name' => 'Грушевые соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:pear-juices-from-concentrate',
            ],
            [
                'name' => 'Грушевые нектары',
                'parent_id' => null,
                'source_tag' => 'en:pear-nectars',
            ],
            [
                'name' => 'Грушевые йогурты',
                'parent_id' => null,
                'source_tag' => 'en:pear-yogurts',
            ],
            [
                'name' => 'Перловая крупа',
                'parent_id' => null,
                'source_tag' => 'en:pearled-barley',
            ],
            [
                'name' => 'Горох посевной',
                'parent_id' => null,
                'source_tag' => 'en:peas',
            ],
            [
                'name' => 'Печенье',
                'parent_id' => null,
                'source_tag' => 'en:pechenilar',
            ],
            [
                'name' => 'пельмени',
                'parent_id' => null,
                'source_tag' => 'en:pelmeni',
            ],
            [
                'name' => 'Пенне',
                'parent_id' => null,
                'source_tag' => 'en:penne',
            ],
            [
                'name' => 'Пенне ригате',
                'parent_id' => null,
                'source_tag' => 'en:penne-rigate',
            ],
            [
                'name' => 'Перец горошком',
                'parent_id' => null,
                'source_tag' => 'en:peppercorns',
            ],
            [
                'name' => 'Перцы',
                'parent_id' => null,
                'source_tag' => 'en:peppers',
            ],
            [
                'name' => 'Парфюмерия',
                'parent_id' => null,
                'source_tag' => 'en:perfumes',
            ],
            [
                'name' => 'Перуанский кофе',
                'parent_id' => null,
                'source_tag' => 'en:peruvian-coffee',
            ],
            [
                'name' => 'Песто',
                'parent_id' => null,
                'source_tag' => 'en:pestos',
            ],
            [
                'name' => 'Корм для домашних животных',
                'parent_id' => null,
                'source_tag' => 'en:pet-food',
            ],
            [
                'name' => 'Фитококтейли',
                'parent_id' => null,
                'source_tag' => 'en:phyto-cocktail',
            ],
            [
                'name' => 'Маринованные каперсы',
                'parent_id' => null,
                'source_tag' => 'en:pickled-capers',
            ],
            [
                'name' => 'Маринованые огурцы',
                'parent_id' => null,
                'source_tag' => 'en:pickled-cucumbers',
            ],
            [
                'name' => 'Маринованные корнишоны',
                'parent_id' => null,
                'source_tag' => 'en:pickled-gherkins',
            ],
            [
                'name' => 'Маринованная сельдь',
                'parent_id' => null,
                'source_tag' => 'en:pickled-herring',
            ],
            [
                'name' => 'Маринованые овощи',
                'parent_id' => null,
                'source_tag' => 'en:pickled-vegetables',
            ],
            [
                'name' => 'Солёные или маринованные огурцы',
                'parent_id' => null,
                'source_tag' => 'en:pickles',
            ],
            [
                'name' => 'Тесто для пирогов',
                'parent_id' => null,
                'source_tag' => 'en:pie-dough',
            ],
            [
                'name' => 'Пироги',
                'parent_id' => null,
                'source_tag' => 'en:pies',
            ],
            [
                'name' => 'Ананасы в сиропе',
                'parent_id' => null,
                'source_tag' => 'en:pineapple-in-syrup',
            ],
            [
                'name' => 'Ананасовые соки',
                'parent_id' => null,
                'source_tag' => 'en:pineapple-juices',
            ],
            [
                'name' => 'Ананасовые соки из концентрата',
                'parent_id' => null,
                'source_tag' => 'en:pineapple-juices-from-concentrate',
            ],
            [
                'name' => 'Фисташки',
                'parent_id' => null,
                'source_tag' => 'en:pistachios',
            ],
            [
                'name' => 'Пита',
                'parent_id' => null,
                'source_tag' => 'en:pitas',
            ],
            [
                'name' => 'Оливки без косточки',
                'parent_id' => null,
                'source_tag' => 'en:pitted-olives',
            ],
            [
                'name' => 'Пицца',
                'parent_id' => null,
                'source_tag' => 'en:pizzas',
            ],
            [
                'name' => 'Пицца и солёные открытые пироги',
                'parent_id' => null,
                'source_tag' => 'en:pizzas-pies-and-quiches',
            ],
            [
                'name' => 'Натуральные кисломолочные десерты',
                'parent_id' => null,
                'source_tag' => 'en:plain-fermented-dairy-desserts',
            ],
            [
                'name' => 'Каши без добавок',
                'parent_id' => null,
                'source_tag' => 'en:plain-porridge',
            ],
            [
                'name' => 'Солёные снеки без вкусовых добавок',
                'parent_id' => null,
                'source_tag' => 'en:plain-salty-snacks',
            ],
            [
                'name' => 'Натуральный тофу',
                'parent_id' => null,
                'source_tag' => 'en:plain-tofu',
            ],
            [
                'name' => 'Натуральные йогурты',
                'parent_id' => null,
                'source_tag' => 'en:plain-yogurts',
            ],
            [
                'name' => 'Напитки из растений',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-beverages',
            ],
            [
                'name' => 'Растительные напитки для детей',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-beverages-for-babies',
            ],
            [
                'name' => 'Растительные сливки',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-creams',
            ],
            [
                'name' => 'Растительные сливки для приготовления блюд',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-creams-for-cooking',
            ],
            [
                'name' => 'Еда из растительного сырья',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-foods',
            ],
            [
                'name' => 'Еда и напитки из растительного сырья',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-foods-and-beverages',
            ],
            [
                'name' => 'Растительные продукты и напитки: подслащённая кокосовая вода',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-foods-and-beverages-beverages-plant-based-beverages-coconut-waters-sweetened-beverages',
            ],
            [
                'name' => 'Растительное мороженое-сэндвичи',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-ice-cream-sandwiches',
            ],
            [
                'name' => 'Растительное мороженое',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-ice-creams',
            ],
            [
                'name' => 'Растительные майонезы',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-mayonnaises',
            ],
            [
                'name' => 'Растительное молоко',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-milk-alternatives',
            ],
            [
                'name' => 'Растительные паштеты',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-pates',
            ],
            [
                'name' => 'Маринованные растительные продукты',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-pickles',
            ],
            [
                'name' => 'Растительные пасты',
                'parent_id' => null,
                'source_tag' => 'en:plant-based-spreads',
            ],
            [
                'name' => 'Сливы',
                'parent_id' => null,
                'source_tag' => 'en:plums',
            ],
            [
                'name' => 'Минтай',
                'parent_id' => null,
                'source_tag' => 'en:pollocks',
            ],
            [
                'name' => 'Сок гранатовый',
                'parent_id' => null,
                'source_tag' => 'en:pomegranate-juices',
            ],
            [
                'name' => 'Попкорн',
                'parent_id' => null,
                'source_tag' => 'en:popcorn',
            ],
            [
                'name' => 'Свинина',
                'parent_id' => null,
                'source_tag' => 'en:pork',
            ],
            [
                'name' => 'Свинина и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:pork-and-its-products',
            ],
            [
                'name' => 'Блюда из свинины',
                'parent_id' => null,
                'source_tag' => 'en:pork-meals',
            ],
            [
                'name' => 'Свиные колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'en:pork-sausages',
            ],
            [
                'name' => 'Каши',
                'parent_id' => null,
                'source_tag' => 'en:porridge',
            ],
            [
                'name' => 'Каши с фруктами',
                'parent_id' => null,
                'source_tag' => 'en:porridge-with-fruits',
            ],
            [
                'name' => 'Картофельный хлеб',
                'parent_id' => null,
                'source_tag' => 'en:potato-bread',
            ],
            [
                'name' => 'Картофельные чипсы',
                'parent_id' => null,
                'source_tag' => 'en:potato-crisps',
            ],
            [
                'name' => 'Картофельные чипсы на подсолнечном масле',
                'parent_id' => null,
                'source_tag' => 'en:potato-crisps-in-sunflower-oil',
            ],
            [
                'name' => 'Блюда из картофеля',
                'parent_id' => null,
                'source_tag' => 'en:potato-dishes',
            ],
            [
                'name' => 'Картофельные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'en:potato-preparations',
            ],
            [
                'name' => 'Картофель',
                'parent_id' => null,
                'source_tag' => 'en:potatoes',
            ],
            [
                'name' => 'Картофель и продукты из него',
                'parent_id' => null,
                'source_tag' => 'en:potatoes-and-their-products',
            ],
            [
                'name' => 'Мясо сельскохозяйственных птиц',
                'parent_id' => null,
                'source_tag' => 'en:poultries',
            ],
            [
                'name' => 'Ветчина из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'en:poultry-hams',
            ],
            [
                'name' => 'Блюда из птицы',
                'parent_id' => null,
                'source_tag' => 'en:poultry-meals',
            ],
            [
                'name' => 'Наггетсы из птицы',
                'parent_id' => null,
                'source_tag' => 'en:poultry-nuggets',
            ],
            [
                'name' => 'Колбаса из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'en:poultry-sausages',
            ],
            [
                'name' => 'Фунтовый кекс',
                'parent_id' => null,
                'source_tag' => 'en:pound-cake',
            ],
            [
                'name' => 'Питание',
                'parent_id' => null,
                'source_tag' => 'en:power',
            ],
            [
                'name' => 'Готовые алкогольные коктейли',
                'parent_id' => null,
                'source_tag' => 'en:premixed-alcoholic-beverages',
            ],
            [
                'name' => 'Продукты из рыбного мяса',
                'parent_id' => null,
                'source_tag' => 'en:preparations-made-from-fish-meat',
            ],
            [
                'name' => 'Готовые и консервированные салаты с рыбой',
                'parent_id' => null,
                'source_tag' => 'en:prepared-and-canned-salad-with-fish',
            ],
            [
                'name' => 'Готовые продукты из куриного мяса',
                'parent_id' => null,
                'source_tag' => 'en:prepared-chicken-meats',
            ],
            [
                'name' => 'Предварительно обработанные блюда',
                'parent_id' => null,
                'source_tag' => 'en:prepared-meats',
            ],
            [
                'name' => 'Готовые продукты из свинины',
                'parent_id' => null,
                'source_tag' => 'en:prepared-pork-meats',
            ],
            [
                'name' => 'Готовые продукты из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'en:prepared-poultry-meats',
            ],
            [
                'name' => 'Готовые салаты',
                'parent_id' => null,
                'source_tag' => 'en:prepared-salads',
            ],
            [
                'name' => 'Приготовленные овощи',
                'parent_id' => null,
                'source_tag' => 'en:prepared-vegetables',
            ],
            [
                'name' => 'Брецель',
                'parent_id' => null,
                'source_tag' => 'en:pretzel',
            ],
            [
                'name' => 'Печатные книги',
                'parent_id' => null,
                'source_tag' => 'en:print-books',
            ],
            [
                'name' => 'Плавленый сыр',
                'parent_id' => null,
                'source_tag' => 'en:processed-cheese',
            ],
            [
                'name' => 'Плавленый сыр в ломтиках',
                'parent_id' => null,
                'source_tag' => 'en:processed-cheese-in-slices',
            ],
            [
                'name' => 'Плавленый сыр',
                'parent_id' => null,
                'source_tag' => 'en:processed-cheeses',
            ],
            [
                'name' => 'Продукты для специального питания',
                'parent_id' => null,
                'source_tag' => 'en:products-for-specific-diets',
            ],
            [
                'name' => 'Продукты, продававшиеся до 2000 года',
                'parent_id' => null,
                'source_tag' => 'en:products-sold-before-year-2000',
            ],
            [
                'name' => 'Продукты, продававшиеся в 1980-х годах',
                'parent_id' => null,
                'source_tag' => 'en:products-sold-in-the-1980s',
            ],
            [
                'name' => 'Безглютеновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:products-without-gluten',
            ],
            [
                'name' => 'Предложенные к удалению',
                'parent_id' => null,
                'source_tag' => 'en:proposed-for-deletion',
            ],
            [
                'name' => 'Просо обыкновенное',
                'parent_id' => null,
                'source_tag' => 'en:proso-millet',
            ],
            [
                'name' => 'Протеиновые батончики',
                'parent_id' => null,
                'source_tag' => 'en:protein-bars',
            ],
            [
                'name' => 'Белковое печенье',
                'parent_id' => null,
                'source_tag' => 'en:protein-cookies',
            ],
            [
                'name' => 'Белковые энергетические батончики',
                'parent_id' => null,
                'source_tag' => 'en:protein-energy-bars',
            ],
            [
                'name' => 'Белковые порошки',
                'parent_id' => null,
                'source_tag' => 'en:protein-powders',
            ],
            [
                'name' => 'Порошки для белковых коктейлей',
                'parent_id' => null,
                'source_tag' => 'en:protein-shake-powder',
            ],
            [
                'name' => 'Белковые коктейли',
                'parent_id' => null,
                'source_tag' => 'en:protein-shakes',
            ],
            [
                'name' => 'Пряники',
                'parent_id' => null,
                'source_tag' => 'en:pryaniki',
            ],
            [
                'name' => 'Пудинги',
                'parent_id' => null,
                'source_tag' => 'en:puddings',
            ],
            [
                'name' => 'Блюда из слоёного теста',
                'parent_id' => null,
                'source_tag' => 'en:puff-pastry-meals',
            ],
            [
                'name' => 'Листы слоёного теста',
                'parent_id' => null,
                'source_tag' => 'en:puff-pastry-sheets',
            ],
            [
                'name' => 'Воздушные хлопья',
                'parent_id' => null,
                'source_tag' => 'en:puffed-cereal-cakes',
            ],
            [
                'name' => 'Воздушные зерновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:puffed-cereals',
            ],
            [
                'name' => 'Воздушные зёрна',
                'parent_id' => null,
                'source_tag' => 'en:puffed-grains',
            ],
            [
                'name' => 'Хлебцы из воздушного риса',
                'parent_id' => null,
                'source_tag' => 'en:puffed-rice-cakes',
            ],
            [
                'name' => 'Воздушные солёные снеки',
                'parent_id' => null,
                'source_tag' => 'en:puffed-salty-snacks',
            ],
            [
                'name' => 'Хлебцы из воздушного цельнозернового риса',
                'parent_id' => null,
                'source_tag' => 'en:puffed-wholegrain-rice-cakes',
            ],
            [
                'name' => 'Зернобобовые',
                'parent_id' => null,
                'source_tag' => 'en:pulses',
            ],
            [
                'name' => 'Продукты из тыквы и кабачков',
                'parent_id' => null,
                'source_tag' => 'en:pumpkin-and-squash-plant-products',
            ],
            [
                'name' => 'Семя тыквы',
                'parent_id' => null,
                'source_tag' => 'en:pumpkin-seeds',
            ],
            [
                'name' => 'Тыквенные семечки и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:pumpkin-seeds-and-their-products',
            ],
            [
                'name' => 'Натуральный томатный сок с содержанием соли 6 г/л',
                'parent_id' => null,
                'source_tag' => 'en:pure-tomato-juice-with-6-g-salt-l',
            ],
            [
                'name' => 'Чистые томатные соки',
                'parent_id' => null,
                'source_tag' => 'en:pure-tomato-juices',
            ],
            [
                'name' => 'Пюре',
                'parent_id' => null,
                'source_tag' => 'en:purees',
            ],
            [
                'name' => 'Творог',
                'parent_id' => null,
                'source_tag' => 'en:quarks',
            ],
            [
                'name' => 'Редис',
                'parent_id' => null,
                'source_tag' => 'en:radishes',
            ],
            [
                'name' => 'Изюм',
                'parent_id' => null,
                'source_tag' => 'en:raisins',
            ],
            [
                'name' => 'Малиновое варенье',
                'parent_id' => null,
                'source_tag' => 'en:raspberry-jams',
            ],
            [
                'name' => 'Рататуй',
                'parent_id' => null,
                'source_tag' => 'en:ratatouille',
            ],
            [
                'name' => 'Равиоли',
                'parent_id' => null,
                'source_tag' => 'en:ravioli',
            ],
            [
                'name' => 'Равиоли с овощами',
                'parent_id' => null,
                'source_tag' => 'en:ravioli-with-vegetables',
            ],
            [
                'name' => 'Равиоли',
                'parent_id' => null,
                'source_tag' => 'en:raviolis',
            ],
            [
                'name' => 'Сырые очищенные тыквенные семечки',
                'parent_id' => null,
                'source_tag' => 'en:raw-shelled-pumpkin-seeds',
            ],
            [
                'name' => 'Сырые неочищенные семена подсолнечника',
                'parent_id' => null,
                'source_tag' => 'en:raw-unshelled-sunflower-seeds',
            ],
            [
                'name' => 'Красная фасоль',
                'parent_id' => null,
                'source_tag' => 'en:red-beans',
            ],
            [
                'name' => 'Соки из красного винограда',
                'parent_id' => null,
                'source_tag' => 'en:red-grape-juices',
            ],
            [
                'name' => 'Красная чечевица',
                'parent_id' => null,
                'source_tag' => 'en:red-lentils',
            ],
            [
                'name' => 'Красные вина',
                'parent_id' => null,
                'source_tag' => 'en:red-wines',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное',
                'parent_id' => null,
                'source_tag' => 'en:refined-deodorized-sunflower-oils',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное',
                'parent_id' => null,
                'source_tag' => 'en:refined-sunflower-oils',
            ],
            [
                'name' => 'охлажденные продукты',
                'parent_id' => null,
                'source_tag' => 'en:refrigerated-foods',
            ],
            [
                'name' => 'Розничная торговля',
                'parent_id' => null,
                'source_tag' => 'en:retail',
            ],
            [
                'name' => 'Рисовая фасоль',
                'parent_id' => null,
                'source_tag' => 'en:rice-beans',
            ],
            [
                'name' => 'Блюда из риса',
                'parent_id' => null,
                'source_tag' => 'en:rice-dishes',
            ],
            [
                'name' => 'Рисовые макаронные изделия',
                'parent_id' => null,
                'source_tag' => 'en:rice-pasta',
            ],
            [
                'name' => 'Рис',
                'parent_id' => null,
                'source_tag' => 'en:rices',
            ],
            [
                'name' => 'Рикотта',
                'parent_id' => null,
                'source_tag' => 'en:ricotta',
            ],
            [
                'name' => 'Ригатони',
                'parent_id' => null,
                'source_tag' => 'en:rigatoni',
            ],
            [
                'name' => 'Жареные орехи кешью',
                'parent_id' => null,
                'source_tag' => 'en:roasted-cashew-nuts',
            ],
            [
                'name' => 'Обжаренные орехи',
                'parent_id' => null,
                'source_tag' => 'en:roasted-nuts',
            ],
            [
                'name' => 'Жареный арахис',
                'parent_id' => null,
                'source_tag' => 'en:roasted-peanuts',
            ],
            [
                'name' => 'Жареные очищенные семена подсолнечника',
                'parent_id' => null,
                'source_tag' => 'en:roasted-shelled-sunflower-seeds',
            ],
            [
                'name' => 'Семена подсолнечника обжаренные',
                'parent_id' => null,
                'source_tag' => 'en:roasted-sunflower-seeds',
            ],
            [
                'name' => 'Жареные неочищенные семена подсолнечника',
                'parent_id' => null,
                'source_tag' => 'en:roasted-unshelled-sunflower-seeds',
            ],
            [
                'name' => 'Плющеные хлопья',
                'parent_id' => null,
                'source_tag' => 'en:rolled-flakes',
            ],
            [
                'name' => 'Овсяные хлопья',
                'parent_id' => null,
                'source_tag' => 'en:rolled-oats',
            ],
            [
                'name' => 'Напиток из шиповника',
                'parent_id' => null,
                'source_tag' => 'en:rose-hip-drink',
            ],
            [
                'name' => 'Нектар шиповника',
                'parent_id' => null,
                'source_tag' => 'en:rose-hip-nectar',
            ],
            [
                'name' => 'Розовые сиропы',
                'parent_id' => null,
                'source_tag' => 'en:rose-syrups',
            ],
            [
                'name' => 'Розовые вина',
                'parent_id' => null,
                'source_tag' => 'en:rose-wines',
            ],
            [
                'name' => 'Ром',
                'parent_id' => null,
                'source_tag' => 'en:rums',
            ],
            [
                'name' => 'Сухари',
                'parent_id' => null,
                'source_tag' => 'en:rusks',
            ],
            [
                'name' => 'Российские сыры',
                'parent_id' => null,
                'source_tag' => 'en:russian-cheeses',
            ],
            [
                'name' => 'Русская водка',
                'parent_id' => null,
                'source_tag' => 'en:russian-vodkas',
            ],
            [
                'name' => 'Хлеб ржано-пшеничный',
                'parent_id' => null,
                'source_tag' => 'en:rye-and-wheat-breads',
            ],
            [
                'name' => 'Ржаной хлеб',
                'parent_id' => null,
                'source_tag' => 'en:rye-breads',
            ],
            [
                'name' => 'Заправки для салатов',
                'parent_id' => null,
                'source_tag' => 'en:salad-dressings',
            ],
            [
                'name' => 'Салаты',
                'parent_id' => null,
                'source_tag' => 'en:salads',
            ],
            [
                'name' => 'Салаты с рыбой',
                'parent_id' => null,
                'source_tag' => 'en:salads-with-fish',
            ],
            [
                'name' => 'Салаты с мясом',
                'parent_id' => null,
                'source_tag' => 'en:salads-with-meat',
            ],
            [
                'name' => 'Салями',
                'parent_id' => null,
                'source_tag' => 'en:salami',
            ],
            [
                'name' => 'Филе лосося',
                'parent_id' => null,
                'source_tag' => 'en:salmon-fillets',
            ],
            [
                'name' => 'Лосось',
                'parent_id' => null,
                'source_tag' => 'en:salmons',
            ],
            [
                'name' => 'Солёные орехи кешью',
                'parent_id' => null,
                'source_tag' => 'en:salted-cashews',
            ],
            [
                'name' => 'Солёные орехи',
                'parent_id' => null,
                'source_tag' => 'en:salted-nuts',
            ],
            [
                'name' => 'Солёный арахис',
                'parent_id' => null,
                'source_tag' => 'en:salted-peanuts',
            ],
            [
                'name' => 'Солёные пасты',
                'parent_id' => null,
                'source_tag' => 'en:salted-spreads',
            ],
            [
                'name' => 'Соль',
                'parent_id' => null,
                'source_tag' => 'en:salts',
            ],
            [
                'name' => 'Солёные закуски',
                'parent_id' => null,
                'source_tag' => 'en:salty-snacks',
            ],
            [
                'name' => 'Солёные крекеры с сыром',
                'parent_id' => null,
                'source_tag' => 'en:salty-snacks-crackers-garnished-with-cheese',
            ],
            [
                'name' => 'Солёные картофельные снеки',
                'parent_id' => null,
                'source_tag' => 'en:salty-snacks-made-from-potato',
            ],
            [
                'name' => 'Печенье-сэндвичи',
                'parent_id' => null,
                'source_tag' => 'en:sandwich-biscuits',
            ],
            [
                'name' => 'Бутерброды',
                'parent_id' => null,
                'source_tag' => 'en:sandwiches',
            ],
            [
                'name' => 'Сардины',
                'parent_id' => null,
                'source_tag' => 'en:sardines',
            ],
            [
                'name' => 'Сардины в масле',
                'parent_id' => null,
                'source_tag' => 'en:sardines-in-oil',
            ],
            [
                'name' => 'Саше',
                'parent_id' => null,
                'source_tag' => 'en:sashe',
            ],
            [
                'name' => 'Соусы',
                'parent_id' => null,
                'source_tag' => 'en:sauces',
            ],
            [
                'name' => 'Квашеная капуста',
                'parent_id' => null,
                'source_tag' => 'en:sauerkrauts',
            ],
            [
                'name' => 'Колбасный фарш',
                'parent_id' => null,
                'source_tag' => 'en:sausage-meat',
            ],
            [
                'name' => 'Колбасный фарш из свинины и говядины',
                'parent_id' => null,
                'source_tag' => 'en:sausage-meat-with-pork-and-beef',
            ],
            [
                'name' => 'Колбаса и сосиски',
                'parent_id' => null,
                'source_tag' => 'en:sausages',
            ],
            [
                'name' => 'Зелёный лук',
                'parent_id' => null,
                'source_tag' => 'en:scallions',
            ],
            [
                'name' => 'Шотландский виски',
                'parent_id' => null,
                'source_tag' => 'en:scotch-whisky',
            ],
            [
                'name' => 'Облепиховые нектары',
                'parent_id' => null,
                'source_tag' => 'en:sea-buckthorn-nectars',
            ],
            [
                'name' => 'Морская соль',
                'parent_id' => null,
                'source_tag' => 'en:sea-salts',
            ],
            [
                'name' => 'Рыба и морепродукты',
                'parent_id' => null,
                'source_tag' => 'en:seafood',
            ],
            [
                'name' => 'Продукты из морских водорослей',
                'parent_id' => null,
                'source_tag' => 'en:seaweed-products',
            ],
            [
                'name' => 'Морские водоросли и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:seaweeds-and-their-products',
            ],
            [
                'name' => 'Сухие молочные смеси для детей второго полугодия жизни',
                'parent_id' => null,
                'source_tag' => 'en:second-age-baby-milk-powder',
            ],
            [
                'name' => 'Зёрна',
                'parent_id' => null,
                'source_tag' => 'en:seeds',
            ],
            [
                'name' => 'Молоко 2% жирности',
                'parent_id' => null,
                'source_tag' => 'en:semi-skimmed-milks',
            ],
            [
                'name' => 'Зерновые продукты',
                'parent_id' => null,
                'source_tag' => 'en:sereals',
            ],
            [
                'name' => 'Шампуни',
                'parent_id' => null,
                'source_tag' => 'en:shampoos',
            ],
            [
                'name' => 'Шампуни для детей',
                'parent_id' => null,
                'source_tag' => 'en:shampoos-for-children',
            ],
            [
                'name' => 'Очищенные тыквенные семечки',
                'parent_id' => null,
                'source_tag' => 'en:shelled-pumpkin-seeds',
            ],
            [
                'name' => 'Очищенные семена подсолнечника',
                'parent_id' => null,
                'source_tag' => 'en:shelled-sunflower-seeds',
            ],
            [
                'name' => 'Обувь',
                'parent_id' => null,
                'source_tag' => 'en:shoes',
            ],
            [
                'name' => 'Гели для душа',
                'parent_id' => null,
                'source_tag' => 'en:shower-gels',
            ],
            [
                'name' => 'Средства для душа и ванны',
                'parent_id' => null,
                'source_tag' => 'en:showers-and-baths',
            ],
            [
                'name' => 'Измельчённые семена',
                'parent_id' => null,
                'source_tag' => 'en:shredded-seeds',
            ],
            [
                'name' => 'Креветки',
                'parent_id' => null,
                'source_tag' => 'en:shrimps',
            ],
            [
                'name' => 'Вывески',
                'parent_id' => null,
                'source_tag' => 'en:signage',
            ],
            [
                'name' => 'Простые сахарные сиропы',
                'parent_id' => null,
                'source_tag' => 'en:simple-syrups',
            ],
            [
                'name' => 'Хлеб нарезанный',
                'parent_id' => null,
                'source_tag' => 'en:sliced-breads',
            ],
            [
                'name' => 'Нарезанные сыры',
                'parent_id' => null,
                'source_tag' => 'en:sliced-cheeses',
            ],
            [
                'name' => 'Мелкие крекеры',
                'parent_id' => null,
                'source_tag' => 'en:small-crackers',
            ],
            [
                'name' => 'Мелкие огурцы',
                'parent_id' => null,
                'source_tag' => 'en:small-cucumbers',
            ],
            [
                'name' => 'Сметана',
                'parent_id' => null,
                'source_tag' => 'en:smetana',
            ],
            [
                'name' => 'Сметана жирностью 15–19 %',
                'parent_id' => null,
                'source_tag' => 'en:smetana-with-15-0-to-19-0-fat',
            ],
            [
                'name' => 'Сметана жирностью 15–34 %',
                'parent_id' => null,
                'source_tag' => 'en:smetana-with-15-0-to-34-0-fat',
            ],
            [
                'name' => 'Сметана 15%',
                'parent_id' => null,
                'source_tag' => 'en:smetana-with-15-fat',
            ],
            [
                'name' => 'Сметана от 15% до 34% жирности',
                'parent_id' => null,
                'source_tag' => 'en:smetana-with-15-to-34-fat',
            ],
            [
                'name' => 'Чечил копчёный',
                'parent_id' => null,
                'source_tag' => 'en:smoked-chechil',
            ],
            [
                'name' => 'Копчёные сыры',
                'parent_id' => null,
                'source_tag' => 'en:smoked-cheeses',
            ],
            [
                'name' => 'Копченая рыба',
                'parent_id' => null,
                'source_tag' => 'en:smoked-fishes',
            ],
            [
                'name' => 'Копчёные колбасы',
                'parent_id' => null,
                'source_tag' => 'en:smoked-sausages',
            ],
            [
                'name' => 'Смузи',
                'parent_id' => null,
                'source_tag' => 'en:smoothies',
            ],
            [
                'name' => 'Закуски',
                'parent_id' => null,
                'source_tag' => 'en:snacks',
            ],
            [
                'name' => 'Перекусы и десерты для детей',
                'parent_id' => null,
                'source_tag' => 'en:snacks-and-desserts-for-babies',
            ],
            [
                'name' => 'Мыло',
                'parent_id' => null,
                'source_tag' => 'en:soaps',
            ],
            [
                'name' => 'Лапша соба',
                'parent_id' => null,
                'source_tag' => 'en:soba',
            ],
            [
                'name' => 'Газированные безалкагольные напитки',
                'parent_id' => null,
                'source_tag' => 'en:sodas',
            ],
            [
                'name' => 'Газированные напитки с экзотическими фруктами',
                'parent_id' => null,
                'source_tag' => 'en:sodas-with-exotic-fruits',
            ],
            [
                'name' => 'Мягкие сыры',
                'parent_id' => null,
                'source_tag' => 'en:soft-cheeses',
            ],
            [
                'name' => 'Мягкие сыры с плесневой корочкой',
                'parent_id' => null,
                'source_tag' => 'en:soft-cheeses-with-bloomy-rind',
            ],
            [
                'name' => 'Освежающий напиток',
                'parent_id' => null,
                'source_tag' => 'en:soft-drinks',
            ],
            [
                'name' => 'Сорбеты',
                'parent_id' => null,
                'source_tag' => 'en:sorbets',
            ],
            [
                'name' => 'Суфле',
                'parent_id' => null,
                'source_tag' => 'en:souffle',
            ],
            [
                'name' => 'Батончики с суфле',
                'parent_id' => null,
                'source_tag' => 'en:souffle-bar',
            ],
            [
                'name' => 'Суповые смеси',
                'parent_id' => null,
                'source_tag' => 'en:soup-mixes',
            ],
            [
                'name' => 'Супы',
                'parent_id' => null,
                'source_tag' => 'en:soups',
            ],
            [
                'name' => 'Кислые сорта пива',
                'parent_id' => null,
                'source_tag' => 'en:sour-beers',
            ],
            [
                'name' => 'Сметана',
                'parent_id' => null,
                'source_tag' => 'en:sour-creams',
            ],
            [
                'name' => 'Соевое молоко',
                'parent_id' => null,
                'source_tag' => 'en:soy-based-drinks',
            ],
            [
                'name' => 'Соя',
                'parent_id' => null,
                'source_tag' => 'en:soy-beans',
            ],
            [
                'name' => 'Соевые десерты',
                'parent_id' => null,
                'source_tag' => 'en:soy-desserts',
            ],
            [
                'name' => 'Ароматизированные соевые напитки с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:soy-drinks-flavoured-with-sugar',
            ],
            [
                'name' => 'Йогурты из соевого молока',
                'parent_id' => null,
                'source_tag' => 'en:soy-milk-yogurts',
            ],
            [
                'name' => 'Соевые соусы',
                'parent_id' => null,
                'source_tag' => 'en:soy-sauces',
            ],
            [
                'name' => 'Соевые стейки',
                'parent_id' => null,
                'source_tag' => 'en:soy-steak',
            ],
            [
                'name' => 'Обогреватели',
                'parent_id' => null,
                'source_tag' => 'en:space-heaters',
            ],
            [
                'name' => 'Спагетти',
                'parent_id' => null,
                'source_tag' => 'en:spaghetti',
            ],
            [
                'name' => 'Игристые вина',
                'parent_id' => null,
                'source_tag' => 'en:sparkling-wines',
            ],
            [
                'name' => 'Специальные сорта хлеба',
                'parent_id' => null,
                'source_tag' => 'en:special-breads',
            ],
            [
                'name' => 'Специфические продукты',
                'parent_id' => null,
                'source_tag' => 'en:specific-products',
            ],
            [
                'name' => 'Смесь специй',
                'parent_id' => null,
                'source_tag' => 'en:spice-blends',
            ],
            [
                'name' => 'Смеси специй',
                'parent_id' => null,
                'source_tag' => 'en:spice-mix',
            ],
            [
                'name' => 'Специи',
                'parent_id' => null,
                'source_tag' => 'en:spices',
            ],
            [
                'name' => 'Шпинат',
                'parent_id' => null,
                'source_tag' => 'en:spinachs',
            ],
            [
                'name' => 'Бисквиты',
                'parent_id' => null,
                'source_tag' => 'en:sponge-cakes',
            ],
            [
                'name' => 'Жировые спреды',
                'parent_id' => null,
                'source_tag' => 'en:spreadable-fats',
            ],
            [
                'name' => 'Намазки',
                'parent_id' => null,
                'source_tag' => 'en:spreads',
            ],
            [
                'name' => 'Ключевая вода',
                'parent_id' => null,
                'source_tag' => 'en:spring-waters',
            ],
            [
                'name' => 'Коктейли спритц',
                'parent_id' => null,
                'source_tag' => 'en:spritz-cocktails',
            ],
            [
                'name' => 'Икра из кабачков',
                'parent_id' => null,
                'source_tag' => 'en:squash-caviar',
            ],
            [
                'name' => 'Яблочные соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-apple-juices',
            ],
            [
                'name' => 'Морковные соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-carrot-juices',
            ],
            [
                'name' => 'Свежевыжатые соки',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-fruit-juices',
            ],
            [
                'name' => 'Грейпфрутовые соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-grapefruit-juices',
            ],
            [
                'name' => 'Соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-juices',
            ],
            [
                'name' => 'Апельсиновые соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-orange-juices',
            ],
            [
                'name' => 'Гранатовые соки прямого отжима',
                'parent_id' => null,
                'source_tag' => 'en:squeezed-pomegranate-juices',
            ],
            [
                'name' => 'Кальмары',
                'parent_id' => null,
                'source_tag' => 'en:squid',
            ],
            [
                'name' => 'Соусы шрирача',
                'parent_id' => null,
                'source_tag' => 'en:sriracha-sauces',
            ],
            [
                'name' => 'Формованные картофельные чипсы в стопках',
                'parent_id' => null,
                'source_tag' => 'en:stacked-extruded-potato-crisps',
            ],
            [
                'name' => 'Крахмалы',
                'parent_id' => null,
                'source_tag' => 'en:starches',
            ],
            [
                'name' => 'Стевия и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:stevia-and-their-products',
            ],
            [
                'name' => 'Подсластители из стевии',
                'parent_id' => null,
                'source_tag' => 'en:stevia-sweetener',
            ],
            [
                'name' => 'Тушёные блюда',
                'parent_id' => null,
                'source_tag' => 'en:stews',
            ],
            [
                'name' => 'Печенье-палочки в шоколаде',
                'parent_id' => null,
                'source_tag' => 'en:stick-biscuits-covered-with-chocolate',
            ],
            [
                'name' => 'Негазированные фруктовые напитки с сахаром и содержанием сока 10–50 %',
                'parent_id' => null,
                'source_tag' => 'en:still-fruit-soft-drink-with-sugar-and-with-10-50-of-fruit-juice',
            ],
            [
                'name' => 'Негазированные фруктовые прохладительные напитки',
                'parent_id' => null,
                'source_tag' => 'en:still-fruit-soft-drinks',
            ],
            [
                'name' => 'Негазированные прохладительные напитки',
                'parent_id' => null,
                'source_tag' => 'en:still-soft-drinks',
            ],
            [
                'name' => 'Стауты',
                'parent_id' => null,
                'source_tag' => 'en:stouts',
            ],
            [
                'name' => 'Протёртые томаты',
                'parent_id' => null,
                'source_tag' => 'en:strained-tomatoes',
            ],
            [
                'name' => 'Клубничные чизкейки',
                'parent_id' => null,
                'source_tag' => 'en:strawberry-cheesecakes',
            ],
            [
                'name' => 'Клубничное мороженое в рожке',
                'parent_id' => null,
                'source_tag' => 'en:strawberry-ice-cream-cone',
            ],
            [
                'name' => 'Клубничные джемы',
                'parent_id' => null,
                'source_tag' => 'en:strawberry-jams',
            ],
            [
                'name' => 'Вытяжные сыры',
                'parent_id' => null,
                'source_tag' => 'en:stretched-curd-cheeses',
            ],
            [
                'name' => 'Сыры-косички',
                'parent_id' => null,
                'source_tag' => 'en:string-cheeses',
            ],
            [
                'name' => 'Штрудели',
                'parent_id' => null,
                'source_tag' => 'en:strudels',
            ],
            [
                'name' => 'Оливки с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:stuffed-olives',
            ],
            [
                'name' => 'Макаронные изделия с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:stuffed-pastas',
            ],
            [
                'name' => 'Вафли с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:stuffed-wafers',
            ],
            [
                'name' => 'Вафли с начинкой',
                'parent_id' => null,
                'source_tag' => 'en:stuffed-waffles',
            ],
            [
                'name' => 'Без сахара',
                'parent_id' => null,
                'source_tag' => 'en:sugar-free',
            ],
            [
                'name' => 'Жевательная резинка без сахара',
                'parent_id' => null,
                'source_tag' => 'en:sugar-free-chewing-gum',
            ],
            [
                'name' => 'Заменители сахара',
                'parent_id' => null,
                'source_tag' => 'en:sugar-substitutes',
            ],
            [
                'name' => 'Конфеты без сахара',
                'parent_id' => null,
                'source_tag' => 'en:sugarfree-candies',
            ],
            [
                'name' => 'Сахар',
                'parent_id' => null,
                'source_tag' => 'en:sugars',
            ],
            [
                'name' => 'Подсолнечная халва',
                'parent_id' => null,
                'source_tag' => 'en:sunflower-halva',
            ],
            [
                'name' => 'Майонезы на подсолнечном масле',
                'parent_id' => null,
                'source_tag' => 'en:sunflower-oil-mayonnaises',
            ],
            [
                'name' => 'Масло подсолнечное',
                'parent_id' => null,
                'source_tag' => 'en:sunflower-oils',
            ],
            [
                'name' => 'Семена подсолнечника',
                'parent_id' => null,
                'source_tag' => 'en:sunflower-seeds',
            ],
            [
                'name' => 'Семена подсолнечника и продукты из них',
                'parent_id' => null,
                'source_tag' => 'en:sunflower-seeds-and-their-products',
            ],
            [
                'name' => 'Сурими',
                'parent_id' => null,
                'source_tag' => 'en:surimi',
            ],
            [
                'name' => 'Суши и маки',
                'parent_id' => null,
                'source_tag' => 'en:sushi-and-maki',
            ],
            [
                'name' => 'Суши',
                'parent_id' => null,
                'source_tag' => 'en:sushis',
            ],
            [
                'name' => 'Сушки',
                'parent_id' => null,
                'source_tag' => 'en:sushki',
            ],
            [
                'name' => 'Сладкие соусы чили',
                'parent_id' => null,
                'source_tag' => 'en:sweet-chili-sauces',
            ],
            [
                'name' => 'Сладкая кукуруза',
                'parent_id' => null,
                'source_tag' => 'en:sweet-corn',
            ],
            [
                'name' => 'Масло сладко-сливочное',
                'parent_id' => null,
                'source_tag' => 'en:sweet-cream-butters',
            ],
            [
                'name' => 'Сладкие муссы',
                'parent_id' => null,
                'source_tag' => 'en:sweet-mousses',
            ],
            [
                'name' => 'Сладкая выпечка и пироги',
                'parent_id' => null,
                'source_tag' => 'en:sweet-pastries-and-pies',
            ],
            [
                'name' => 'Сладкий перец',
                'parent_id' => null,
                'source_tag' => 'en:sweet-peppers',
            ],
            [
                'name' => 'Сладкие пироги',
                'parent_id' => null,
                'source_tag' => 'en:sweet-pies',
            ],
            [
                'name' => 'Сладкие закуски',
                'parent_id' => null,
                'source_tag' => 'en:sweet-snacks',
            ],
            [
                'name' => 'Сладкие намазки',
                'parent_id' => null,
                'source_tag' => 'en:sweet-spreads',
            ],
            [
                'name' => 'Напитки с добавлением сахара',
                'parent_id' => null,
                'source_tag' => 'en:sweetened-beverages',
            ],
            [
                'name' => 'Подслащённые соевые напитки без вкусовых добавок',
                'parent_id' => null,
                'source_tag' => 'en:sweetened-plain-soy-based-drinks',
            ],
            [
                'name' => 'Подсластители и заменители сахара',
                'parent_id' => null,
                'source_tag' => 'en:sweeteners',
            ],
            [
                'name' => 'Сиропы',
                'parent_id' => null,
                'source_tag' => 'en:syrups',
            ],
            [
                'name' => 'Сладкие снеки',
                'parent_id' => null,
                'source_tag' => 'en:süßer-snack',
            ],
            [
                'name' => 'Тапенада',
                'parent_id' => null,
                'source_tag' => 'en:tapenades',
            ],
            [
                'name' => 'эстрагон',
                'parent_id' => null,
                'source_tag' => 'en:tarragon',
            ],
            [
                'name' => 'Соусы тартар',
                'parent_id' => null,
                'source_tag' => 'en:tartare-sauces',
            ],
            [
                'name' => 'Печенье-тарталетки с шоколадом',
                'parent_id' => null,
                'source_tag' => 'en:tartlet-biscuits-with-chocolate',
            ],
            [
                'name' => 'Печенье-тарталетки с фруктовой начинкой',
                'parent_id' => null,
                'source_tag' => 'en:tartlet-biscuits-with-fruit-preparation',
            ],
            [
                'name' => 'Тарталетки',
                'parent_id' => null,
                'source_tag' => 'en:tartlets',
            ],
            [
                'name' => 'Чай в пакетиках',
                'parent_id' => null,
                'source_tag' => 'en:tea-bags',
            ],
            [
                'name' => 'Напитки на основе чая',
                'parent_id' => null,
                'source_tag' => 'en:tea-based-beverages',
            ],
            [
                'name' => 'Чайные капсулы',
                'parent_id' => null,
                'source_tag' => 'en:tea-capsules',
            ],
            [
                'name' => 'Листовой чай',
                'parent_id' => null,
                'source_tag' => 'en:tea-leaves',
            ],
            [
                'name' => 'Чай',
                'parent_id' => null,
                'source_tag' => 'en:teas',
            ],
            [
                'name' => 'Чаи с бергамотом',
                'parent_id' => null,
                'source_tag' => 'en:teas-with-bergamot',
            ],
            [
                'name' => 'Тестовая категория',
                'parent_id' => null,
                'source_tag' => 'en:test',
            ],
            [
                'name' => 'Загустители',
                'parent_id' => null,
                'source_tag' => 'en:thickeners',
            ],
            [
                'name' => 'Пицца «Три сыра»',
                'parent_id' => null,
                'source_tag' => 'en:three-cheese-pizza',
            ],
            [
                'name' => 'Чай с чабрецом в пакетиках',
                'parent_id' => null,
                'source_tag' => 'en:thyme-tea-bags',
            ],
            [
                'name' => 'Тирамису',
                'parent_id' => null,
                'source_tag' => 'en:tiramisu',
            ],
            [
                'name' => 'Тосты',
                'parent_id' => null,
                'source_tag' => 'en:toasts',
            ],
            [
                'name' => 'Табачные изделия',
                'parent_id' => null,
                'source_tag' => 'en:tobacco-products',
            ],
            [
                'name' => 'Тофу',
                'parent_id' => null,
                'source_tag' => 'en:tofu',
            ],
            [
                'name' => 'Паста из тофу',
                'parent_id' => null,
                'source_tag' => 'en:tofu-paste',
            ],
            [
                'name' => 'Туалетная бумага',
                'parent_id' => null,
                'source_tag' => 'en:toilet-paper',
            ],
            [
                'name' => 'Томатный сок',
                'parent_id' => null,
                'source_tag' => 'en:tomato-juices',
            ],
            [
                'name' => 'Томатный кетчуп',
                'parent_id' => null,
                'source_tag' => 'en:tomato-ketchup',
            ],
            [
                'name' => 'Томатные пасты',
                'parent_id' => null,
                'source_tag' => 'en:tomato-pastes',
            ],
            [
                'name' => 'Томатная мякоть',
                'parent_id' => null,
                'source_tag' => 'en:tomato-pulps',
            ],
            [
                'name' => 'Томатные соусы',
                'parent_id' => null,
                'source_tag' => 'en:tomato-sauces',
            ],
            [
                'name' => 'Помидоры',
                'parent_id' => null,
                'source_tag' => 'en:tomatoes',
            ],
            [
                'name' => 'Помидоры и продукты из помидор',
                'parent_id' => null,
                'source_tag' => 'en:tomatoes-and-their-products',
            ],
            [
                'name' => 'Тоник с сахаром и искусственными подсластителями',
                'parent_id' => null,
                'source_tag' => 'en:tonic-drink-with-sugar-and-artificial-sweeteners',
            ],
            [
                'name' => 'Тоник',
                'parent_id' => null,
                'source_tag' => 'en:tonic-water',
            ],
            [
                'name' => 'Инструменты',
                'parent_id' => null,
                'source_tag' => 'en:tools',
            ],
            [
                'name' => 'Зубные пасты',
                'parent_id' => null,
                'source_tag' => 'en:toothpastes',
            ],
            [
                'name' => 'Топпинги',
                'parent_id' => null,
                'source_tag' => 'en:toppings',
            ],
            [
                'name' => 'Тропические фрукты',
                'parent_id' => null,
                'source_tag' => 'en:tropical-fruits',
            ],
            [
                'name' => 'Пряники тульские',
                'parent_id' => null,
                'source_tag' => 'en:tula-gingerbread',
            ],
            [
                'name' => 'Филе тунца',
                'parent_id' => null,
                'source_tag' => 'en:tuna-fillets',
            ],
            [
                'name' => 'Тунец в масле',
                'parent_id' => null,
                'source_tag' => 'en:tuna-in-olive-oil',
            ],
            [
                'name' => 'Тунец',
                'parent_id' => null,
                'source_tag' => 'en:tunas',
            ],
            [
                'name' => 'Тунец в рассоле',
                'parent_id' => null,
                'source_tag' => 'en:tunas-in-brine',
            ],
            [
                'name' => 'Консервированный тунец в масле',
                'parent_id' => null,
                'source_tag' => 'en:tunas-in-oil',
            ],
            [
                'name' => 'Фарш из индейки',
                'parent_id' => null,
                'source_tag' => 'en:turkey stuffing',
            ],
            [
                'name' => 'Индейка и продукты из неё',
                'parent_id' => null,
                'source_tag' => 'en:turkey-and-its-products',
            ],
            [
                'name' => 'Полуфабрикаты из индейки',
                'parent_id' => null,
                'source_tag' => 'en:turkey-preparations',
            ],
            [
                'name' => 'Колбасные изделия из индейки',
                'parent_id' => null,
                'source_tag' => 'en:turkey-sausages',
            ],
            [
                'name' => 'Индейка',
                'parent_id' => null,
                'source_tag' => 'en:turkeys',
            ],
            [
                'name' => 'Куркума',
                'parent_id' => null,
                'source_tag' => 'en:turmeric',
            ],
            [
                'name' => 'Творог',
                'parent_id' => null,
                'source_tag' => 'en:tvorog',
            ],
            [
                'name' => 'Ультрапастеризованные сливки',
                'parent_id' => null,
                'source_tag' => 'en:uht-creams',
            ],
            [
                'name' => 'Молоко ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'en:uht-milks',
            ],
            [
                'name' => 'Хлеб украинский',
                'parent_id' => null,
                'source_tag' => 'en:ukrainian-bread',
            ],
            [
                'name' => 'Прессованные неварёные сыры',
                'parent_id' => null,
                'source_tag' => 'en:uncooked-pressed-cheeses',
            ],
            [
                'name' => 'Несквашенные сливки',
                'parent_id' => null,
                'source_tag' => 'en:unfermented-creams',
            ],
            [
                'name' => 'Пресный хлеб',
                'parent_id' => null,
                'source_tag' => 'en:unleavened-breads',
            ],
            [
                'name' => 'Неочищенный арахис',
                'parent_id' => null,
                'source_tag' => 'en:unshelled-peanuts',
            ],
            [
                'name' => 'Ядра семян подсолнечника очищенные',
                'parent_id' => null,
                'source_tag' => 'en:unshelled-sunflower-seeds',
            ],
            [
                'name' => 'Напитки без добавления сахара',
                'parent_id' => null,
                'source_tag' => 'en:unsweetened-beverages',
            ],
            [
                'name' => 'Ванильное мороженое в батончиках',
                'parent_id' => null,
                'source_tag' => 'en:vanilla-ice-cream-bars',
            ],
            [
                'name' => 'Вареники',
                'parent_id' => null,
                'source_tag' => 'en:vareniki',
            ],
            [
                'name' => 'Наборы из продуктов пищевых',
                'parent_id' => null,
                'source_tag' => 'en:variety-packs',
            ],
            [
                'name' => 'Лаки и отделочные покрытия',
                'parent_id' => null,
                'source_tag' => 'en:varnishes-finishes',
            ],
            [
                'name' => 'Телятина',
                'parent_id' => null,
                'source_tag' => 'en:veal-meat',
            ],
            [
                'name' => 'Веганские продукты',
                'parent_id' => null,
                'source_tag' => 'en:vegan-products',
            ],
            [
                'name' => 'Веганские соусы',
                'parent_id' => null,
                'source_tag' => 'en:vegan-sauces',
            ],
            [
                'name' => 'Веганские овощные пасты',
                'parent_id' => null,
                'source_tag' => 'en:vegan-vegetable-spreads',
            ],
            [
                'name' => 'Овощные напитки',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-based-beverages',
            ],
            [
                'name' => 'Овощные продукты и напитки',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-based-foods-and-beverages',
            ],
            [
                'name' => 'Растительные жиры',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-fats',
            ],
            [
                'name' => 'Овощные гёдза',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-gyoza',
            ],
            [
                'name' => 'Овощные соки',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-juices',
            ],
            [
                'name' => 'Масло растительное',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-oils',
            ],
            [
                'name' => 'Овощные соусы',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-sauces',
            ],
            [
                'name' => 'Овощные супы',
                'parent_id' => null,
                'source_tag' => 'en:vegetable-soups',
            ],
            [
                'name' => 'Овощи',
                'parent_id' => null,
                'source_tag' => 'en:vegetables',
            ],
            [
                'name' => 'блюда из овощей',
                'parent_id' => null,
                'source_tag' => 'en:vegetables-based-foods',
            ],
            [
                'name' => 'Вегетарианские котлеты',
                'parent_id' => null,
                'source_tag' => 'en:vegetarian-patties',
            ],
            [
                'name' => 'Вегетарианская пицца',
                'parent_id' => null,
                'source_tag' => 'en:vegetarian-pizzas',
            ],
            [
                'name' => 'Вегетарианские соусы',
                'parent_id' => null,
                'source_tag' => 'en:vegetarian-sauces',
            ],
            [
                'name' => 'Вермут',
                'parent_id' => null,
                'source_tag' => 'en:vermouth',
            ],
            [
                'name' => 'Изделия из слоёного теста',
                'parent_id' => null,
                'source_tag' => 'en:viennoiseries',
            ],
            [
                'name' => 'Винегреты',
                'parent_id' => null,
                'source_tag' => 'en:vinaigrettes',
            ],
            [
                'name' => 'Уксусы',
                'parent_id' => null,
                'source_tag' => 'en:vinegars',
            ],
            [
                'name' => 'Оливковые масла первого отжима',
                'parent_id' => null,
                'source_tag' => 'en:virgin-olive-oils',
            ],
            [
                'name' => 'Витамины',
                'parent_id' => null,
                'source_tag' => 'en:vitamin-supplements',
            ],
            [
                'name' => 'Витаминизированная вода',
                'parent_id' => null,
                'source_tag' => 'en:vitamin-waters',
            ],
            [
                'name' => 'Витамины',
                'parent_id' => null,
                'source_tag' => 'en:vitamins',
            ],
            [
                'name' => 'Водка',
                'parent_id' => null,
                'source_tag' => 'en:vodka',
            ],
            [
                'name' => 'Вафли',
                'parent_id' => null,
                'source_tag' => 'en:wafers',
            ],
            [
                'name' => 'Вафли',
                'parent_id' => null,
                'source_tag' => 'en:waffles',
            ],
            [
                'name' => 'Грецкие орехи',
                'parent_id' => null,
                'source_tag' => 'en:walnuts',
            ],
            [
                'name' => 'Фильтры для воды',
                'parent_id' => null,
                'source_tag' => 'en:water-filters',
            ],
            [
                'name' => 'Арбуз',
                'parent_id' => null,
                'source_tag' => 'en:watermelons',
            ],
            [
                'name' => 'Вода',
                'parent_id' => null,
                'source_tag' => 'en:waters',
            ],
            [
                'name' => 'Влажный корм для кошек',
                'parent_id' => null,
                'source_tag' => 'en:wet-cat-food',
            ],
            [
                'name' => 'Влажный корм для домашних животных',
                'parent_id' => null,
                'source_tag' => 'en:wet-pet-food',
            ],
            [
                'name' => 'Пшеничное пиво',
                'parent_id' => null,
                'source_tag' => 'en:wheat-beers',
            ],
            [
                'name' => 'Пшеничные отруби',
                'parent_id' => null,
                'source_tag' => 'en:wheat-brans',
            ],
            [
                'name' => 'Мука пшеничная хлебопекарная',
                'parent_id' => null,
                'source_tag' => 'en:wheat-bread-flour',
            ],
            [
                'name' => 'Пшеничный хлеб',
                'parent_id' => null,
                'source_tag' => 'en:wheat-breads',
            ],
            [
                'name' => 'Пшеничные крекеры',
                'parent_id' => null,
                'source_tag' => 'en:wheat-crackers',
            ],
            [
                'name' => 'Пшеничные лепёшки',
                'parent_id' => null,
                'source_tag' => 'en:wheat-flatbreads',
            ],
            [
                'name' => 'Мука пшеничная',
                'parent_id' => null,
                'source_tag' => 'en:wheat-flours',
            ],
            [
                'name' => 'Пшеничная крупа',
                'parent_id' => null,
                'source_tag' => 'en:wheat-groats',
            ],
            [
                'name' => 'Манная крупа',
                'parent_id' => null,
                'source_tag' => 'en:wheat-semolinas',
            ],
            [
                'name' => 'Взбитые сливки',
                'parent_id' => null,
                'source_tag' => 'en:whipped-creams',
            ],
            [
                'name' => 'Виски',
                'parent_id' => null,
                'source_tag' => 'en:whisky',
            ],
            [
                'name' => 'Белая фасоль',
                'parent_id' => null,
                'source_tag' => 'en:white-beans',
            ],
            [
                'name' => 'Белый хлеб',
                'parent_id' => null,
                'source_tag' => 'en:white-breads',
            ],
            [
                'name' => 'Белый шоколад',
                'parent_id' => null,
                'source_tag' => 'en:white-chocolates',
            ],
            [
                'name' => 'Белый шоколад с фундуком',
                'parent_id' => null,
                'source_tag' => 'en:white-chocolates-with-hazelnuts',
            ],
            [
                'name' => 'Белый рис',
                'parent_id' => null,
                'source_tag' => 'en:white-rices',
            ],
            [
                'name' => 'Белое вино',
                'parent_id' => null,
                'source_tag' => 'en:white-wines',
            ],
            [
                'name' => 'Целые маслины',
                'parent_id' => null,
                'source_tag' => 'en:whole-black-olives',
            ],
            [
                'name' => 'Цельная гвоздика',
                'parent_id' => null,
                'source_tag' => 'en:whole-cloves',
            ],
            [
                'name' => 'Цельное сгущённое молоко с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:whole-condensed-milk-with-sugar',
            ],
            [
                'name' => 'Финики с косточкой',
                'parent_id' => null,
                'source_tag' => 'en:whole-dates',
            ],
            [
                'name' => 'Целые зелёные оливки',
                'parent_id' => null,
                'source_tag' => 'en:whole-green-olives',
            ],
            [
                'name' => 'Йогурты из цельного молока',
                'parent_id' => null,
                'source_tag' => 'en:whole-milk-yogurts',
            ],
            [
                'name' => 'Цельное молоко',
                'parent_id' => null,
                'source_tag' => 'en:whole-milks',
            ],
            [
                'name' => 'Целые оливки',
                'parent_id' => null,
                'source_tag' => 'en:whole-olives',
            ],
            [
                'name' => 'Цельное пастеризованное молоко',
                'parent_id' => null,
                'source_tag' => 'en:whole-pasteurised-milks',
            ],
            [
                'name' => 'Цельнозерновые пшеничные бейглы',
                'parent_id' => null,
                'source_tag' => 'en:whole-wheat-bagels',
            ],
            [
                'name' => 'Цельнозерновая пшеничная мука',
                'parent_id' => null,
                'source_tag' => 'en:whole-wheat-flours',
            ],
            [
                'name' => 'Цельнозерновые пшеничные спагетти',
                'parent_id' => null,
                'source_tag' => 'en:whole-wheat-spaghetti',
            ],
            [
                'name' => 'Цельнозерновой хлеб',
                'parent_id' => null,
                'source_tag' => 'en:wholemeal-breads',
            ],
            [
                'name' => 'Напитки на основе вина',
                'parent_id' => null,
                'source_tag' => 'en:wine-based-drinks',
            ],
            [
                'name' => 'Вина',
                'parent_id' => null,
                'source_tag' => 'en:wines',
            ],
            [
                'name' => 'Французские вина',
                'parent_id' => null,
                'source_tag' => 'en:wines-from-france',
            ],
            [
                'name' => 'Итальянские вина',
                'parent_id' => null,
                'source_tag' => 'en:wines-from-italy',
            ],
            [
                'name' => 'Испанские вина',
                'parent_id' => null,
                'source_tag' => 'en:wines-from-spain',
            ],
            [
                'name' => 'Ароматизированная вода',
                'parent_id' => null,
                'source_tag' => 'en:woda smakowa',
            ],
            [
                'name' => 'Вустерские соусы',
                'parent_id' => null,
                'source_tag' => 'en:worcestershire-sauces',
            ],
            [
                'name' => 'Роллы в лепёшке',
                'parent_id' => null,
                'source_tag' => 'en:wraps',
            ],
            [
                'name' => 'Дубли с ошибочным штрихкодом',
                'parent_id' => null,
                'source_tag' => 'en:wrong-barcode-duplicates',
            ],
            [
                'name' => 'Дрожжи',
                'parent_id' => null,
                'source_tag' => 'en:yeast',
            ],
            [
                'name' => 'Питьевые йогурты',
                'parent_id' => null,
                'source_tag' => 'en:yogurt-drinks',
            ],
            [
                'name' => 'Йогуртовые напитки с сахаром',
                'parent_id' => null,
                'source_tag' => 'en:yogurt-drinks-with-sugar',
            ],
            [
                'name' => 'Йогурты с фруктами и сахаром',
                'parent_id' => null,
                'source_tag' => 'en:yogurt-with-fruits-and-sugar',
            ],
            [
                'name' => 'Йогурт',
                'parent_id' => null,
                'source_tag' => 'en:yogurts',
            ],
            [
                'name' => 'Кабачки',
                'parent_id' => null,
                'source_tag' => 'en:zucchini',
            ],
            [
                'name' => 'Блины',
                'parent_id' => null,
                'source_tag' => 'en:Блины',
            ],
            [
                'name' => 'Вторые блюда',
                'parent_id' => null,
                'source_tag' => 'en:Вторые блюда',
            ],
            [
                'name' => 'Десерт',
                'parent_id' => null,
                'source_tag' => 'en:Десерт',
            ],
            [
                'name' => 'Желе',
                'parent_id' => null,
                'source_tag' => 'en:Желе',
            ],
            [
                'name' => 'Изделия хлебобулочные бараночные',
                'parent_id' => null,
                'source_tag' => 'en:Изделия хлебобулочные бараночные',
            ],
            [
                'name' => 'Йогурт',
                'parent_id' => null,
                'source_tag' => 'en:Йогурт',
            ],
            [
                'name' => 'Конфеты',
                'parent_id' => null,
                'source_tag' => 'en:Конфеты',
            ],
            [
                'name' => 'Крупы',
                'parent_id' => null,
                'source_tag' => 'en:Крупы',
            ],
            [
                'name' => 'Молочные',
                'parent_id' => null,
                'source_tag' => 'en:Молочные',
            ],
            [
                'name' => 'Напитки',
                'parent_id' => null,
                'source_tag' => 'en:Напитки',
            ],
            [
                'name' => 'Напитки без добавления сахара',
                'parent_id' => null,
                'source_tag' => 'en:Напитки без добавления сахара',
            ],
            [
                'name' => 'Напиток соевый обогащенный кальцием и витаминами',
                'parent_id' => null,
                'source_tag' => 'en:Напиток соевый обогащенный кальцием и витаминами',
            ],
            [
                'name' => 'Соевый напиток, обогащённый кальцием и витаминами',
                'parent_id' => null,
                'source_tag' => 'en:Напій соєвий збагачений кальцієм та вітамінами',
            ],
            [
                'name' => 'Паста',
                'parent_id' => null,
                'source_tag' => 'en:Паста',
            ],
            [
                'name' => 'Печенье',
                'parent_id' => null,
                'source_tag' => 'en:Печенье',
            ],
            [
                'name' => 'Печенье злаковое',
                'parent_id' => null,
                'source_tag' => 'en:Печенье злаковое',
            ],
            [
                'name' => 'Печенье витаминизированное молочное',
                'parent_id' => null,
                'source_tag' => 'en:Печенье-витаминизированное-молочное',
            ],
            [
                'name' => 'Рис',
                'parent_id' => null,
                'source_tag' => 'en:Рис',
            ],
            [
                'name' => 'Сладкие снеки',
                'parent_id' => null,
                'source_tag' => 'en:Сладкие снеки',
            ],
            [
                'name' => 'Снеки',
                'parent_id' => null,
                'source_tag' => 'en:Снеки',
            ],
            [
                'name' => 'Соус Сацебели',
                'parent_id' => null,
                'source_tag' => 'en:Соус Сацебели',
            ],
            [
                'name' => 'Сухие завтраки',
                'parent_id' => null,
                'source_tag' => 'en:Сухі сніданки',
            ],
            [
                'name' => 'Сыр',
                'parent_id' => null,
                'source_tag' => 'en:Сыр',
            ],
            [
                'name' => 'Сырники',
                'parent_id' => null,
                'source_tag' => 'en:Сырники',
            ],
            [
                'name' => 'Хлеб',
                'parent_id' => null,
                'source_tag' => 'en:Хлеб',
            ],
            [
                'name' => 'Хлопья',
                'parent_id' => null,
                'source_tag' => 'en:Хлопья',
            ],
            [
                'name' => 'Хлопья овсяные',
                'parent_id' => null,
                'source_tag' => 'en:Хлопья овсяные',
            ],
            [
                'name' => 'Холодец',
                'parent_id' => null,
                'source_tag' => 'en:Холодец',
            ],
            [
                'name' => 'Чипсы нори',
                'parent_id' => null,
                'source_tag' => 'en:Чипсы нори',
            ],
            [
                'name' => 'Бад',
                'parent_id' => null,
                'source_tag' => 'en:бад',
            ],
            [
                'name' => 'Батон нарезной классика из пшеничной муки высшего сорта нарезанный упакованный',
                'parent_id' => null,
                'source_tag' => 'en:батон-нарезной-классика-из-пшеничной-муки-высшего-сорта-нарезанный-упакованный',
            ],
            [
                'name' => 'Вафли с ароматом топлёного молока',
                'parent_id' => null,
                'source_tag' => 'en:вафли-с-ароматом-топлёного-молока',
            ],
            [
                'name' => 'Вермишель',
                'parent_id' => null,
                'source_tag' => 'en:вермишель',
            ],
            [
                'name' => 'Ветчина из бедра индейки',
                'parent_id' => null,
                'source_tag' => 'en:ветчина-из-бедра-индейки',
            ],
            [
                'name' => 'Вино',
                'parent_id' => null,
                'source_tag' => 'en:вино',
            ],
            [
                'name' => 'Вино столовое сухое красное',
                'parent_id' => null,
                'source_tag' => 'en:вино-столовое-сухое-красное',
            ],
            [
                'name' => 'Вода',
                'parent_id' => null,
                'source_tag' => 'en:вода',
            ],
            [
                'name' => 'Готовая еда',
                'parent_id' => null,
                'source_tag' => 'en:готовая-еда',
            ],
            [
                'name' => 'Диетические продукты',
                'parent_id' => null,
                'source_tag' => 'en:диетические-продукты',
            ],
            [
                'name' => 'Еда',
                'parent_id' => null,
                'source_tag' => 'en:еда',
            ],
            [
                'name' => 'Изделия вафельные вафли',
                'parent_id' => null,
                'source_tag' => 'en:изделия-вафельные-вафли',
            ],
            [
                'name' => 'Изделия вафельные вафли с ароматом топлёного молока',
                'parent_id' => null,
                'source_tag' => 'en:изделия-вафельные-вафли-с-ароматом-топлёного-молока',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт перья гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'en:изделия-макаронные-группа-а-высший-сорт-перья-гост-31743-2012',
            ],
            [
                'name' => 'Изделия хлебобулочные сдобные',
                'parent_id' => null,
                'source_tag' => 'en:изделия-хлебобулочные-сдобные',
            ],
            [
                'name' => 'Йогурт',
                'parent_id' => null,
                'source_tag' => 'en:йогурт',
            ],
            [
                'name' => 'Книга',
                'parent_id' => null,
                'source_tag' => 'en:книга',
            ],
            [
                'name' => 'Корм консервированный полнорационный',
                'parent_id' => null,
                'source_tag' => 'en:корм консервированный полнорационный',
            ],
            [
                'name' => 'Котлеты',
                'parent_id' => null,
                'source_tag' => 'en:котлеты',
            ],
            [
                'name' => 'Кофе молотый в растворимом',
                'parent_id' => null,
                'source_tag' => 'en:кофе-молотый-в-растворимом',
            ],
            [
                'name' => 'Крупа',
                'parent_id' => null,
                'source_tag' => 'en:крупа',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное вымороженное гост 1129 2013 первый сорт',
                'parent_id' => null,
                'source_tag' => 'en:масло-подсолнечное-рафинированное-дезодорированное-вымороженное-гост-1129-2013-первый-сорт',
            ],
            [
                'name' => 'Молоко нормализованное',
                'parent_id' => null,
                'source_tag' => 'en:молоко-нормализованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 32 ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'en:молоко-питьевое-с-массовой-долей-жира-32-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное ультравысокотемпературно обработанное',
                'parent_id' => null,
                'source_tag' => 'en:молоко-питьевое-ультрапастеризованное-ультравысокотемпературно-обработанное',
            ],
            [
                'name' => 'Мясо',
                'parent_id' => null,
                'source_tag' => 'en:мясо',
            ],
            [
                'name' => 'Напиток безалкогольный из растительного сырья молоко соевое гост 28188 2014',
                'parent_id' => null,
                'source_tag' => 'en:напиток-безалкогольный-из-растительного-сырья-молоко-соевое-гост-28188-2014',
            ],
            [
                'name' => 'Незнаю',
                'parent_id' => null,
                'source_tag' => 'en:незнаю',
            ],
            [
                'name' => 'Нектар из смеси фруктов, обогащённый провитамином А, для детей от 3 лет',
                'parent_id' => null,
                'source_tag' => 'en:нектар-из-смеси-фруктов-обогащенный-провитамином-a-для-питания-детей-с-3-х-лет',
            ],
            [
                'name' => 'Пельмени',
                'parent_id' => null,
                'source_tag' => 'en:пельмени',
            ],
            [
                'name' => 'Пиво',
                'parent_id' => null,
                'source_tag' => 'en:пиво',
            ],
            [
                'name' => 'Продовольственные товары',
                'parent_id' => null,
                'source_tag' => 'en:продовольственные-товары',
            ],
            [
                'name' => 'Пюре фруктовое',
                'parent_id' => null,
                'source_tag' => 'en:пюре-фруктовое',
            ],
            [
                'name' => 'Рулет бисквитный',
                'parent_id' => null,
                'source_tag' => 'en:рулет-бисквитный',
            ],
            [
                'name' => 'Руский',
                'parent_id' => null,
                'source_tag' => 'en:руский',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'en:сhocolate',
            ],
            [
                'name' => 'Сметана',
                'parent_id' => null,
                'source_tag' => 'en:сметана',
            ],
            [
                'name' => 'Сок',
                'parent_id' => null,
                'source_tag' => 'en:сок',
            ],
            [
                'name' => 'Сок алоэ',
                'parent_id' => null,
                'source_tag' => 'en:сок-алоэ',
            ],
            [
                'name' => 'Соус',
                'parent_id' => null,
                'source_tag' => 'en:соус',
            ],
            [
                'name' => 'Соусы',
                'parent_id' => null,
                'source_tag' => 'en:соусы',
            ],
            [
                'name' => 'Спред растительно жировой',
                'parent_id' => null,
                'source_tag' => 'en:спред-растительно-жировой',
            ],
            [
                'name' => 'Сухари сливочные',
                'parent_id' => null,
                'source_tag' => 'en:сухари-сливочные',
            ],
            [
                'name' => 'Сухарики из чёрного хлеба с ароматом краба',
                'parent_id' => null,
                'source_tag' => 'en:сухарики-из-чёрного-хлеба-с-ароматом-краба',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом ветчины с сыром',
                'parent_id' => null,
                'source_tag' => 'en:сухарики-ржаные-со-вкусом-ветчины-с-сыром',
            ],
            [
                'name' => 'Творожный сырок',
                'parent_id' => null,
                'source_tag' => 'en:творожный-сырок',
            ],
            [
                'name' => 'Фруктовые соки и нектары',
                'parent_id' => null,
                'source_tag' => 'en:фруктовые-соки-и-нектары',
            ],
            [
                'name' => 'Халва подсолнечная без добавлений неглазированная',
                'parent_id' => null,
                'source_tag' => 'en:халва-подсолнечная-без-добавлений-неглазированная',
            ],
            [
                'name' => 'Чипсы из натурального картофеля со вкусом краба',
                'parent_id' => null,
                'source_tag' => 'en:чипсы-из-натурального-картофеля-со-вкусом-краба',
            ],
            [
                'name' => 'Шоколад молочный с цельным фундуком',
                'parent_id' => null,
                'source_tag' => 'en:шоколад-молочный-с-цельным-фундуком',
            ],
            [
                'name' => 'Шоколад тёмный с шоколадной начинкой',
                'parent_id' => null,
                'source_tag' => 'en:шоколад-тёмный-с-шоколадной-начинкой',
            ],
            [
                'name' => 'Ьыл',
                'parent_id' => null,
                'source_tag' => 'en:ьыл',
            ],
            [
                'name' => 'Шоколад с массовой долей какао 55 %',
                'parent_id' => null,
                'source_tag' => 'en:შოკოლადი კაკაოს მასური წილი 55%',
            ],
            [
                'name' => 'Зерновые мюсли',
                'parent_id' => null,
                'source_tag' => 'es:Cereales-muesly',
            ],
            [
                'name' => 'Сухарики из чёрного хлеба со вкусом икры',
                'parent_id' => null,
                'source_tag' => 'es:Picotostes de pan moreno con sabor a caviar',
            ],
            [
                'name' => 'Пищевые добавки',
                'parent_id' => null,
                'source_tag' => 'es:Suplementación',
            ],
            [
                'name' => 'Каперсы',
                'parent_id' => null,
                'source_tag' => 'es:каперсы',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'et:Šokolaad',
            ],
            [
                'name' => '5 г/100 мл',
                'parent_id' => null,
                'source_tag' => 'fr:5g/100ml',
            ],
            [
                'name' => '9 %',
                'parent_id' => null,
                'source_tag' => 'fr:9 %',
            ],
            [
                'name' => 'Сушёные растительные продукты',
                'parent_id' => null,
                'source_tag' => 'fr:Aliments à base de plantes séchés',
            ],
            [
                'name' => 'Животные',
                'parent_id' => null,
                'source_tag' => 'fr:Animaux',
            ],
            [
                'name' => 'Средства против выпадения волос',
                'parent_id' => null,
                'source_tag' => 'fr:Anti-chute cheveux',
            ],
            [
                'name' => 'Российское пиво',
                'parent_id' => null,
                'source_tag' => 'fr:Bières russes',
            ],
            [
                'name' => 'Фруктовые напитки с содержанием сахара не более 2',
                'parent_id' => null,
                'source_tag' => 'fr:Boissons aux fruits a teneur en sucres < ou = 2',
            ],
            [
                'name' => 'Зубные пасты',
                'parent_id' => null,
                'source_tag' => 'fr:Dentifrices',
            ],
            [
                'name' => 'Фруктовые десерты в мягкой упаковке',
                'parent_id' => null,
                'source_tag' => 'fr:Dessert-de-fruits-en-gourde',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'fr:Deu',
            ],
            [
                'name' => 'Копчёные шпроты',
                'parent_id' => null,
                'source_tag' => 'fr:Sprats fumés',
            ],
            [
                'name' => 'Берёзовый сок',
                'parent_id' => null,
                'source_tag' => 'fr:Sève de bouleau',
            ],
            [
                'name' => 'Шоколадные батончики с орехами',
                'parent_id' => null,
                'source_tag' => 'fr:barres-chocolatees-aux-fruits-oleagineux',
            ],
            [
                'name' => 'Куриные грудки, обжаренные на вертеле',
                'parent_id' => null,
                'source_tag' => 'fr:blancs-de-poulet-roti-a-la-broche',
            ],
            [
                'name' => 'Варёные колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'fr:charcuteries-cuites',
            ],
            [
                'name' => 'Различные колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'fr:charcuteries-diverses',
            ],
            [
                'name' => 'Средства для укладки волос',
                'parent_id' => null,
                'source_tag' => 'fr:coiffants',
            ],
            [
                'name' => 'Средства для ручного мытья посуды',
                'parent_id' => null,
                'source_tag' => 'fr:hand-dishwashing-detergents',
            ],
            [
                'name' => 'Чистящие средства для твёрдых поверхностей',
                'parent_id' => null,
                'source_tag' => 'fr:hard-surface-cleaning-products',
            ],
            [
                'name' => 'Средства для стирки',
                'parent_id' => null,
                'source_tag' => 'fr:laundry-detergents',
            ],
            [
                'name' => 'Виноградные выжимки',
                'parent_id' => null,
                'source_tag' => 'fr:marc',
            ],
            [
                'name' => 'Пасты для намазывания',
                'parent_id' => null,
                'source_tag' => 'fr:pates-a-tartiner',
            ],
            [
                'name' => 'Жареные блюда по-деревенски',
                'parent_id' => null,
                'source_tag' => 'fr:poelees-campagnardes',
            ],
            [
                'name' => 'Пиво пшеничное нефильтрованное',
                'parent_id' => null,
                'source_tag' => 'fr:Пиво пшеничное нефильтрованное',
            ],
            [
                'name' => 'Пудинг пастеризованный со взбитыми сливками «Гранд десерт. Двойной шоколад». Массовая доля жира 4',
                'parent_id' => null,
                'source_tag' => 'fr:Пудинг пастеризованный со взбитыми сливками «Гранд десерт. Двойной шоколад». Массовая доля жира 4',
            ],
            [
                'name' => 'Сухарики ржаные',
                'parent_id' => null,
                'source_tag' => 'he:Сухарики ржаные',
            ],
            [
                'name' => 'Мясная нарезка',
                'parent_id' => null,
                'source_tag' => 'hu:Felvágott',
            ],
            [
                'name' => 'Сухарики из чёрного хлеба со вкусом икры',
                'parent_id' => null,
                'source_tag' => 'it:Crostini di pane nero con gusto di caviale',
            ],
            [
                'name' => 'Колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'it:Insaccati',
            ],
            [
                'name' => 'Сладкий соус с острым перцем чили',
                'parent_id' => null,
                'source_tag' => 'it:Salsa dolce al peperoncino piccante',
            ],
            [
                'name' => 'Сладкие соусы чили',
                'parent_id' => null,
                'source_tag' => 'it:Salse-sweet-chili',
            ],
            [
                'name' => 'Кампанелле',
                'parent_id' => null,
                'source_tag' => 'it:campanelle',
            ],
            [
                'name' => 'Пирожные с кремом',
                'parent_id' => null,
                'source_tag' => 'it:cream-cakes',
            ],
            [
                'name' => 'Граппа',
                'parent_id' => null,
                'source_tag' => 'it:grappa',
            ],
            [
                'name' => 'Лапша в стаканчике',
                'parent_id' => null,
                'source_tag' => 'ja:カップ麺',
            ],
            [
                'name' => 'Продукты питания',
                'parent_id' => null,
                'source_tag' => 'ka:food',
            ],
            [
                'name' => 'Прохладительный напиток',
                'parent_id' => null,
                'source_tag' => 'lt:Gaivusis gėrimas',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'lt:Šokoladas',
            ],
            [
                'name' => 'Шоколад с фундуком',
                'parent_id' => null,
                'source_tag' => 'lt:Šokoladas su lazdyno riešutais',
            ],
            [
                'name' => 'Масла',
                'parent_id' => null,
                'source_tag' => 'lv:Eļļas',
            ],
            [
                'name' => 'Шоколад',
                'parent_id' => null,
                'source_tag' => 'nl:Chocolade',
            ],
            [
                'name' => 'Печенье, шоколад и конфеты',
                'parent_id' => null,
                'source_tag' => 'nl:Koeken/Chocolade/Snoep',
            ],
            [
                'name' => 'Воздушные снеки',
                'parent_id' => null,
                'source_tag' => 'pl:Chrupki',
            ],
            [
                'name' => 'Содержит кофеин',
                'parent_id' => null,
                'source_tag' => 'pl:Contains caffeine',
            ],
            [
                'name' => 'Продукты глубокой заморозки',
                'parent_id' => null,
                'source_tag' => 'pl:Produkt głęboko mrożony',
            ],
            [
                'name' => 'Клюквенный джем',
                'parent_id' => null,
                'source_tag' => 'pl:dżem-żurawinowy',
            ],
            [
                'name' => 'Белковые продукты',
                'parent_id' => null,
                'source_tag' => 'pt:Proteica',
            ],
            [
                'name' => 'Картофельные чипсы',
                'parent_id' => null,
                'source_tag' => 'ro:chipsuri-cartofi',
            ],
            [
                'name' => 'Веганское масло',
                'parent_id' => null,
                'source_tag' => 'ro:unt vegan',
            ],
            [
                'name' => '0',
                'parent_id' => null,
                'source_tag' => 'ru:0',
            ],
            [
                'name' => '0001',
                'parent_id' => null,
                'source_tag' => 'ru:0001',
            ],
            [
                'name' => '01 11 79',
                'parent_id' => null,
                'source_tag' => 'ru:01-11-79',
            ],
            [
                'name' => '1',
                'parent_id' => null,
                'source_tag' => 'ru:1',
            ],
            [
                'name' => '1 процента для питания детей старше 8 месяцев',
                'parent_id' => null,
                'source_tag' => 'ru:1-процента-для-питания-детей-старше-8-месяцев',
            ],
            [
                'name' => '100',
                'parent_id' => null,
                'source_tag' => 'ru:100',
            ],
            [
                'name' => '100 % натуральный растворимый кофе в гранулах',
                'parent_id' => null,
                'source_tag' => 'ru:100 % натуральный растворимый кофе в гранулах',
            ],
            [
                'name' => '2',
                'parent_id' => null,
                'source_tag' => 'ru:2',
            ],
            [
                'name' => '2 гост 31450 2013',
                'parent_id' => null,
                'source_tag' => 'ru:2-гост-31450-2013',
            ],
            [
                'name' => '2 гост 31454 2012',
                'parent_id' => null,
                'source_tag' => 'ru:2-гост-31454-2012',
            ],
            [
                'name' => '2 для питания детей дошкольного и школьного возраста',
                'parent_id' => null,
                'source_tag' => 'ru:2-для-питания-детей-дошкольного-и-школьного-возраста',
            ],
            [
                'name' => '2 до 4',
                'parent_id' => null,
                'source_tag' => 'ru:2-до-4',
            ],
            [
                'name' => '2 стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:2-стерилизованное',
            ],
            [
                'name' => '2 топлёное ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:2-топлёное-ультрапастеризованное',
            ],
            [
                'name' => '4 пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:4-пастеризованное',
            ],
            [
                'name' => '490',
                'parent_id' => null,
                'source_tag' => 'ru:490',
            ],
            [
                'name' => '4 % до 4',
                'parent_id' => null,
                'source_tag' => 'ru:4 % до 4',
            ],
            [
                'name' => '5',
                'parent_id' => null,
                'source_tag' => 'ru:5',
            ],
            [
                'name' => '5 в сухом веществе 68',
                'parent_id' => null,
                'source_tag' => 'ru:5-в-сухом-веществе-68',
            ],
            [
                'name' => '5 высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:5-высший-сорт',
            ],
            [
                'name' => '5 высший сорт гост 32261 2013',
                'parent_id' => null,
                'source_tag' => 'ru:5-высший-сорт-гост-32261-2013',
            ],
            [
                'name' => '5 гост 31450 2013',
                'parent_id' => null,
                'source_tag' => 'ru:5-гост-31450-2013',
            ],
            [
                'name' => '5 гост 31688 2012',
                'parent_id' => null,
                'source_tag' => 'ru:5-гост-31688-2012',
            ],
            [
                'name' => '5 гост 32261 2013 высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:5-гост-32261-2013-высший-сорт',
            ],
            [
                'name' => '5 гост р 52253 2004',
                'parent_id' => null,
                'source_tag' => 'ru:5-гост-р-52253-2004',
            ],
            [
                'name' => '5 гост р 54540 2011',
                'parent_id' => null,
                'source_tag' => 'ru:5-гост-р-54540-2011',
            ],
            [
                'name' => '5 до 4 пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:5-до-4-пастеризованное',
            ],
            [
                'name' => '5 жирности высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:5-жирности-высший-сорт',
            ],
            [
                'name' => '5 злаков',
                'parent_id' => null,
                'source_tag' => 'ru:5-злаков',
            ],
            [
                'name' => '5 с фруктовым наполнителем клубника',
                'parent_id' => null,
                'source_tag' => 'ru:5-с-фруктовым-наполнителем-клубника',
            ],
            [
                'name' => '5 сладкий',
                'parent_id' => null,
                'source_tag' => 'ru:5-сладкий',
            ],
            [
                'name' => '5 стб 1890 2008',
                'parent_id' => null,
                'source_tag' => 'ru:5-стб-1890-2008',
            ],
            [
                'name' => '5 термостатная',
                'parent_id' => null,
                'source_tag' => 'ru:5-термостатная',
            ],
            [
                'name' => '5 топлёное ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:5-топлёное-ультрапастеризованное',
            ],
            [
                'name' => '5 ультрапастеризованное гост 31450 2013',
                'parent_id' => null,
                'source_tag' => 'ru:5-ультрапастеризованное-гост-31450-2013',
            ],
            [
                'name' => '5 %',
                'parent_id' => null,
                'source_tag' => 'ru:5 %',
            ],
            [
                'name' => '5 % ГОСТ 31688 2012',
                'parent_id' => null,
                'source_tag' => 'ru:5 % ГОСТ 31688-2012',
            ],
            [
                'name' => '5 % до 4',
                'parent_id' => null,
                'source_tag' => 'ru:5 % до 4',
            ],
            [
                'name' => '5 %. ТИ БУ 400046241.163–2015',
                'parent_id' => null,
                'source_tag' => 'ru:5 %. ТИ BY 400046241.163 - 2015',
            ],
            [
                'name' => '5 %; ГОСТ 31688 2012',
                'parent_id' => null,
                'source_tag' => 'ru:5 %; ГОСТ 31688-2012',
            ],
            [
                'name' => '5 %;высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:5 %;высший сорт',
            ],
            [
                'name' => '6',
                'parent_id' => null,
                'source_tag' => 'ru:6',
            ],
            [
                'name' => '6 без пищевых продуктов и пищевых добавок',
                'parent_id' => null,
                'source_tag' => 'ru:6-без-пищевых-продуктов-и-пищевых-добавок',
            ],
            [
                'name' => '6 %',
                'parent_id' => null,
                'source_tag' => 'ru:6 %',
            ],
            [
                'name' => '7',
                'parent_id' => null,
                'source_tag' => 'ru:7',
            ],
            [
                'name' => '7 без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:7-без-сахара',
            ],
            [
                'name' => '8',
                'parent_id' => null,
                'source_tag' => 'ru:8',
            ],
            [
                'name' => '8 гост 31453 2013',
                'parent_id' => null,
                'source_tag' => 'ru:8-гост-31453-2013',
            ],
            [
                'name' => '8 ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:8-ультрапастеризованное',
            ],
            [
                'name' => '9',
                'parent_id' => null,
                'source_tag' => 'ru:9',
            ],
            [
                'name' => '9 % и драже',
                'parent_id' => null,
                'source_tag' => 'ru:9 % и драже',
            ],
            [
                'name' => '9 % и драже Хрустящие шарики с ягодным вкусом',
                'parent_id' => null,
                'source_tag' => 'ru:9 % и драже Хрустящие шарики с ягодным вкусом',
            ],
            [
                'name' => '9 % и хрустящие шарики в шоколаде',
                'parent_id' => null,
                'source_tag' => 'ru:9 % и хрустящие шарики в шоколаде',
            ],
            [
                'name' => 'Ассорти козинаков. Восточные сладости карамельного типа',
                'parent_id' => null,
                'source_tag' => 'ru:Assorted gozinaki. Eastern confections of caramel type',
            ],
            [
                'name' => 'Кондитерские изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Confectionaries',
            ],
            [
                'name' => 'Замороженные продукты',
                'parent_id' => null,
                'source_tag' => 'ru:Freeze food',
            ],
            [
                'name' => 'Кофе «Ин-Фи»',
                'parent_id' => null,
                'source_tag' => 'ru:In-Fi coffee',
            ],
            [
                'name' => 'Кетогенные продукты',
                'parent_id' => null,
                'source_tag' => 'ru:Keto',
            ],
            [
                'name' => 'Кетобургеры',
                'parent_id' => null,
                'source_tag' => 'ru:Ketoburger',
            ],
            [
                'name' => 'Пастеризованное пиво лагер',
                'parent_id' => null,
                'source_tag' => 'ru:Lager Beer; pasteurized',
            ],
            [
                'name' => 'Молочный шоколад',
                'parent_id' => null,
                'source_tag' => 'ru:Milchschokolade',
            ],
            [
                'name' => 'Натуральный цикорий',
                'parent_id' => null,
                'source_tag' => 'ru:Natural chicory',
            ],
            [
                'name' => 'Пепси, 2 л',
                'parent_id' => null,
                'source_tag' => 'ru:PEPSI 2 LITR',
            ],
            [
                'name' => 'Рамен',
                'parent_id' => null,
                'source_tag' => 'ru:Ramen',
            ],
            [
                'name' => 'Молотый кофе арабика средней обжарки',
                'parent_id' => null,
                'source_tag' => 'ru:Roasted fine ground coffee arabica medium roast',
            ],
            [
                'name' => 'Стронг Энерджи',
                'parent_id' => null,
                'source_tag' => 'ru:STROHG ENPRGY',
            ],
            [
                'name' => 'Смартфуд',
                'parent_id' => null,
                'source_tag' => 'ru:Smartfood',
            ],
            [
                'name' => 'Тоник',
                'parent_id' => null,
                'source_tag' => 'ru:Tonic',
            ],
            [
                'name' => 'Актимуно',
                'parent_id' => null,
                'source_tag' => 'ru:actimuno',
            ],
            [
                'name' => 'Все категории',
                'parent_id' => null,
                'source_tag' => 'ru:all',
            ],
            [
                'name' => 'Атлантический лосось',
                'parent_id' => null,
                'source_tag' => 'ru:atlantic-salmon',
            ],
            [
                'name' => 'Бафс',
                'parent_id' => null,
                'source_tag' => 'ru:bafs',
            ],
            [
                'name' => 'Бахром',
                'parent_id' => null,
                'source_tag' => 'ru:bahrom',
            ],
            [
                'name' => 'Хлебобулочные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:bakery',
            ],
            [
                'name' => 'Выпечка',
                'parent_id' => null,
                'source_tag' => 'ru:baking',
            ],
            [
                'name' => 'Баранки',
                'parent_id' => null,
                'source_tag' => 'ru:baranki',
            ],
            [
                'name' => 'Хлебные чипсы со вкусом бекона',
                'parent_id' => null,
                'source_tag' => 'ru:brotchips-mit-bacon-aroma',
            ],
            [
                'name' => 'Плавленый сыр чеддер для бургеров с массовой долей жира в сухом веществе 45 %',
                'parent_id' => null,
                'source_tag' => 'ru:burger-сыр-плавленый-чеддер-массовая-доля-жира-в-сухом-веществе-45',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'ru:c',
            ],
            [
                'name' => 'Тёмный шоколад с миндалём и содержанием какао 75 %',
                'parent_id' => null,
                'source_tag' => 'ru:chocolat-noir-aux-amandes-75-cacao',
            ],
            [
                'name' => 'Консервы',
                'parent_id' => null,
                'source_tag' => 'ru:conservation',
            ],
            [
                'name' => 'Сухие завтраки из кукурузы',
                'parent_id' => null,
                'source_tag' => 'ru:corn-based-cereal',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'ru:csdgfdvddxsdxg',
            ],
            [
                'name' => 'Соусы для спагетти и салата',
                'parent_id' => null,
                'source_tag' => 'ru:cоусы-для-спагетти-и-салата',
            ],
            [
                'name' => 'Томатные соусы с баклажаном и чесноком',
                'parent_id' => null,
                'source_tag' => 'ru:cоусы-томатные-с-баклажаном-и-чесноком',
            ],
            [
                'name' => 'Лимонная кислота (Е330)',
                'parent_id' => null,
                'source_tag' => 'ru:e330',
            ],
            [
                'name' => 'Энтеральное питание',
                'parent_id' => null,
                'source_tag' => 'ru:enteral-nutrition',
            ],
            [
                'name' => 'Пищевые добавки',
                'parent_id' => null,
                'source_tag' => 'ru:food-supplements',
            ],
            [
                'name' => 'Свежий хлеб',
                'parent_id' => null,
                'source_tag' => 'ru:fresh-bread',
            ],
            [
                'name' => 'Гейнеры',
                'parent_id' => null,
                'source_tag' => 'ru:gainer',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'ru:gxhcychcycftdtyft',
            ],
            [
                'name' => 'Кобылье молоко',
                'parent_id' => null,
                'source_tag' => 'ru:horse-milk',
            ],
            [
                'name' => 'Универсальная приправа «ВкусВилл»',
                'parent_id' => null,
                'source_tag' => 'ru:https-vkusvill-ru-goods-priprava-universalnaya-html',
            ],
            [
                'name' => 'Кофе «Ин-Фи»',
                'parent_id' => null,
                'source_tag' => 'ru:in-fi-coffees',
            ],
            [
                'name' => 'Сок',
                'parent_id' => null,
                'source_tag' => 'ru:juice',
            ],
            [
                'name' => 'Соки',
                'parent_id' => null,
                'source_tag' => 'ru:juices',
            ],
            [
                'name' => 'Какао',
                'parent_id' => null,
                'source_tag' => 'ru:kakao',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'ru:l2-028',
            ],
            [
                'name' => 'Грибы рода млечник',
                'parent_id' => null,
                'source_tag' => 'ru:lactarius',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'ru:mavbe',
            ],
            [
                'name' => 'Молочные коктейли',
                'parent_id' => null,
                'source_tag' => 'ru:milk-coctail',
            ],
            [
                'name' => 'Молочные продукты',
                'parent_id' => null,
                'source_tag' => 'ru:milky-products',
            ],
            [
                'name' => 'Суп в кружке',
                'parent_id' => null,
                'source_tag' => 'ru:mug-soup',
            ],
            [
                'name' => 'Вафли',
                'parent_id' => null,
                'source_tag' => 'ru:obleas',
            ],
            [
                'name' => 'Открытые данные о кормах для животных',
                'parent_id' => null,
                'source_tag' => 'ru:openpetfoodfacts',
            ],
            [
                'name' => 'Прочее',
                'parent_id' => null,
                'source_tag' => 'ru:other',
            ],
            [
                'name' => 'Макаронные изделия высшего сорта из твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'ru:pasta-di-semola-di-grano-duro-premium',
            ],
            [
                'name' => 'Арахисовая паста',
                'parent_id' => null,
                'source_tag' => 'ru:peanut-batter',
            ],
            [
                'name' => 'Песикока',
                'parent_id' => null,
                'source_tag' => 'ru:pesicoca',
            ],
            [
                'name' => 'Консервы',
                'parent_id' => null,
                'source_tag' => 'ru:preserves',
            ],
            [
                'name' => 'Профитроли',
                'parent_id' => null,
                'source_tag' => 'ru:profiteroles',
            ],
            [
                'name' => 'Белковое печенье',
                'parent_id' => null,
                'source_tag' => 'ru:protein-coockie',
            ],
            [
                'name' => 'Красная катана',
                'parent_id' => null,
                'source_tag' => 'ru:red-katana',
            ],
            [
                'name' => 'Королевская еда',
                'parent_id' => null,
                'source_tag' => 'ru:royal-food',
            ],
            [
                'name' => 'Смартфуд',
                'parent_id' => null,
                'source_tag' => 'ru:smart-food',
            ],
            [
                'name' => 'Смартфуд',
                'parent_id' => null,
                'source_tag' => 'ru:smartfood',
            ],
            [
                'name' => 'Копчёная рыба семейства сельдевых',
                'parent_id' => null,
                'source_tag' => 'ru:smoked-clupeidae',
            ],
            [
                'name' => 'Чипсы со вкусом сметаны и лука',
                'parent_id' => null,
                'source_tag' => 'ru:sour-cream-and-onion-crisps',
            ],
            [
                'name' => 'Спагетти из твёрдой пшеницы',
                'parent_id' => null,
                'source_tag' => 'ru:spaghetti-di-grano-duro',
            ],
            [
                'name' => 'Суперфуды',
                'parent_id' => null,
                'source_tag' => 'ru:superfoods',
            ],
            [
                'name' => 'Сваля',
                'parent_id' => null,
                'source_tag' => 'ru:svalya',
            ],
            [
                'name' => 'Сгущённое молоко с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:sweetened-condensed-milk',
            ],
            [
                'name' => 'Томаты аррабьята',
                'parent_id' => null,
                'source_tag' => 'ru:tomaten-arrabbiata',
            ],
            [
                'name' => 'Тунец',
                'parent_id' => null,
                'source_tag' => 'ru:tuna-fish',
            ],
            [
                'name' => 'Сыворотка и фруктовые соки',
                'parent_id' => null,
                'source_tag' => 'ru:whey-and-fruit-juices',
            ],
            [
                'name' => 'Восточные сладости карамельного типа',
                'parent_id' => null,
                'source_tag' => 'ru:Östliche Süßwaren nach Art von Karamelle',
            ],
            [
                'name' => 'Чипсы',
                'parent_id' => null,
                'source_tag' => 'ru:çips',
            ],
            [
                'name' => 'Агуша биокефирная без добавления сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Агуша биокефирная без добавления сахара',
            ],
            [
                'name' => 'Альбумин',
                'parent_id' => null,
                'source_tag' => 'ru:Альбумин',
            ],
            [
                'name' => 'Ананасовый сок',
                'parent_id' => null,
                'source_tag' => 'ru:Ананасовый сок',
            ],
            [
                'name' => 'Английский завтрак',
                'parent_id' => null,
                'source_tag' => 'ru:Английский завтрак',
            ],
            [
                'name' => 'Антисептик',
                'parent_id' => null,
                'source_tag' => 'ru:Антисептик',
            ],
            [
                'name' => 'Апельсиновый джем',
                'parent_id' => null,
                'source_tag' => 'ru:Апельсиновый джем',
            ],
            [
                'name' => 'Бакалея',
                'parent_id' => null,
                'source_tag' => 'ru:Бакалея',
            ],
            [
                'name' => 'Бальзамы',
                'parent_id' => null,
                'source_tag' => 'ru:Бальзамы',
            ],
            [
                'name' => 'Батон нарезной',
                'parent_id' => null,
                'source_tag' => 'ru:Батон нарезной',
            ],
            [
                'name' => 'Батончик',
                'parent_id' => null,
                'source_tag' => 'ru:Батончик',
            ],
            [
                'name' => 'Без категории',
                'parent_id' => null,
                'source_tag' => 'ru:Без категории',
            ],
            [
                'name' => 'Безалкогольные напитки брожения',
                'parent_id' => null,
                'source_tag' => 'ru:Безалкогольные напитки брожения',
            ],
            [
                'name' => 'Безглютеновые напитки',
                'parent_id' => null,
                'source_tag' => 'ru:Безглютеновые напитки',
            ],
            [
                'name' => 'Безлактозный йогурт',
                'parent_id' => null,
                'source_tag' => 'ru:Безлактозный йогурт',
            ],
            [
                'name' => 'Белки',
                'parent_id' => null,
                'source_tag' => 'ru:Белки',
            ],
            [
                'name' => 'Белковый напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Белковый напиток',
            ],
            [
                'name' => 'Белый йогурт',
                'parent_id' => null,
                'source_tag' => 'ru:Белый йогурт',
            ],
            [
                'name' => 'Биокефирный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Биокефирный-продукт',
            ],
            [
                'name' => 'Бисквитный торт',
                'parent_id' => null,
                'source_tag' => 'ru:Бисквитный торт',
            ],
            [
                'name' => 'Биточ',
                'parent_id' => null,
                'source_tag' => 'ru:Биточ',
            ],
            [
                'name' => 'Биточки с гречкой и овощами',
                'parent_id' => null,
                'source_tag' => 'ru:Биточки с гречкой и овощами',
            ],
            [
                'name' => 'Блинчики с творогом. Полуфабрикаты замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:Блинчики с творогом. Полуфабрикаты замороженные',
            ],
            [
                'name' => 'Борщ с курицей',
                'parent_id' => null,
                'source_tag' => 'ru:Борщ с курицей',
            ],
            [
                'name' => 'Боул',
                'parent_id' => null,
                'source_tag' => 'ru:Боул',
            ],
            [
                'name' => 'Булки',
                'parent_id' => null,
                'source_tag' => 'ru:Булки',
            ],
            [
                'name' => 'Булочные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Булочные-изделия',
            ],
            [
                'name' => 'Бульонные кубики',
                'parent_id' => null,
                'source_tag' => 'ru:Бульонные кубики',
            ],
            [
                'name' => 'Бутилированная вода',
                'parent_id' => null,
                'source_tag' => 'ru:Бутилированная вода',
            ],
            [
                'name' => 'Быстрозамороженная овощная смесь с рисом',
                'parent_id' => null,
                'source_tag' => 'ru:Быстрозамороженная овощная смесь с рисом',
            ],
            [
                'name' => 'В',
                'parent_id' => null,
                'source_tag' => 'ru:В',
            ],
            [
                'name' => 'Вареники',
                'parent_id' => null,
                'source_tag' => 'ru:Вареники',
            ],
            [
                'name' => 'Варенье',
                'parent_id' => null,
                'source_tag' => 'ru:Варенье',
            ],
            [
                'name' => 'Варенье клубничное',
                'parent_id' => null,
                'source_tag' => 'ru:Варенье клубничное',
            ],
            [
                'name' => 'Вафельная трубочка со сгущёнкой',
                'parent_id' => null,
                'source_tag' => 'ru:Вафельная трубочка со сгущёнкой',
            ],
            [
                'name' => 'Вафельные батончики',
                'parent_id' => null,
                'source_tag' => 'ru:Вафельные батончики',
            ],
            [
                'name' => 'Вафли шоколадные',
                'parent_id' => null,
                'source_tag' => 'ru:Вафли шоколадные',
            ],
            [
                'name' => 'Витаминная вода',
                'parent_id' => null,
                'source_tag' => 'ru:Витаминная вода',
            ],
            [
                'name' => 'Влажные салфетки',
                'parent_id' => null,
                'source_tag' => 'ru:Влажные салфетки',
            ],
            [
                'name' => 'Вода минеральная природная питьевая лечебно столовая газированная',
                'parent_id' => null,
                'source_tag' => 'ru:Вода минеральная природная питьевая лечебно-столовая газированная',
            ],
            [
                'name' => 'Восточные сладости типа карамели',
                'parent_id' => null,
                'source_tag' => 'ru:Восточные сладости типа карамели',
            ],
            [
                'name' => 'Выпечка',
                'parent_id' => null,
                'source_tag' => 'ru:Выпечка',
            ],
            [
                'name' => 'Вяленые томаты',
                'parent_id' => null,
                'source_tag' => 'ru:Вяленые томаты',
            ],
            [
                'name' => 'Витамины',
                'parent_id' => null,
                'source_tag' => 'ru:Вітаміни',
            ],
            [
                'name' => 'Газировка',
                'parent_id' => null,
                'source_tag' => 'ru:Газировка',
            ],
            [
                'name' => 'Галеты',
                'parent_id' => null,
                'source_tag' => 'ru:Галеты',
            ],
            [
                'name' => 'Галеты «Классические»',
                'parent_id' => null,
                'source_tag' => 'ru:Галеты «Классические»',
            ],
            [
                'name' => 'Гель для душа',
                'parent_id' => null,
                'source_tag' => 'ru:Гель для душа',
            ],
            [
                'name' => 'Гель для душа с очищающими массирующими микрочастицами',
                'parent_id' => null,
                'source_tag' => 'ru:Гель для душа с очищающими массирующими микрочастицами',
            ],
            [
                'name' => 'Гель для лица',
                'parent_id' => null,
                'source_tag' => 'ru:Гель для лица',
            ],
            [
                'name' => 'Гель для тела',
                'parent_id' => null,
                'source_tag' => 'ru:Гель для тела',
            ],
            [
                'name' => 'Гематоген',
                'parent_id' => null,
                'source_tag' => 'ru:Гематоген',
            ],
            [
                'name' => 'Гипогликемия',
                'parent_id' => null,
                'source_tag' => 'ru:Гипогликемия',
            ],
            [
                'name' => 'Голубика быстрозамороженная',
                'parent_id' => null,
                'source_tag' => 'ru:Голубика быстрозамороженная',
            ],
            [
                'name' => 'Горбуша натуральная консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:Горбуша натуральная консервированная',
            ],
            [
                'name' => 'Горох',
                'parent_id' => null,
                'source_tag' => 'ru:Горох',
            ],
            [
                'name' => 'Горький шоколад без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Горький шоколад без сахара',
            ],
            [
                'name' => 'Готовая еда',
                'parent_id' => null,
                'source_tag' => 'ru:Готовая еда',
            ],
            [
                'name' => 'Готовая еда',
                'parent_id' => null,
                'source_tag' => 'ru:Готовая-еда',
            ],
            [
                'name' => 'Готовое овощное блюдо',
                'parent_id' => null,
                'source_tag' => 'ru:Готовое овощное блюдо',
            ],
            [
                'name' => 'Готовое первое блюдо',
                'parent_id' => null,
                'source_tag' => 'ru:Готовое первое блюдо',
            ],
            [
                'name' => 'Готовые завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:Готовые завтраки',
            ],
            [
                'name' => 'Готовый шоколадный завтрак',
                'parent_id' => null,
                'source_tag' => 'ru:Готовый шоколадный завтрак',
            ],
            [
                'name' => 'Дамплинги',
                'parent_id' => null,
                'source_tag' => 'ru:Дамплинги',
            ],
            [
                'name' => 'Дегидратированный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Дегидратированный продукт',
            ],
            [
                'name' => 'Дезинфицирующее средство',
                'parent_id' => null,
                'source_tag' => 'ru:Дезинфицирующее средство',
            ],
            [
                'name' => 'Десерт мороженое',
                'parent_id' => null,
                'source_tag' => 'ru:Десерт мороженое',
            ],
            [
                'name' => 'Десертные джемы',
                'parent_id' => null,
                'source_tag' => 'ru:Десертные джемы',
            ],
            [
                'name' => 'Джем',
                'parent_id' => null,
                'source_tag' => 'ru:Джем',
            ],
            [
                'name' => 'Джемы',
                'parent_id' => null,
                'source_tag' => 'ru:Джемы',
            ],
            [
                'name' => 'Добавка',
                'parent_id' => null,
                'source_tag' => 'ru:Добавка',
            ],
            [
                'name' => 'Драже',
                'parent_id' => null,
                'source_tag' => 'ru:Драже',
            ],
            [
                'name' => 'Драже с карамельным корпусом глазированное шоколадной глазурью',
                'parent_id' => null,
                'source_tag' => 'ru:Драже с карамельным корпусом глазированное шоколадной глазурью',
            ],
            [
                'name' => 'Дрожжи хлебопекарные сухие быстродействующие',
                'parent_id' => null,
                'source_tag' => 'ru:Дрожжи хлебопекарные сухие быстродействующие',
            ],
            [
                'name' => 'Дыня',
                'parent_id' => null,
                'source_tag' => 'ru:Дыня',
            ],
            [
                'name' => 'Еда',
                'parent_id' => null,
                'source_tag' => 'ru:Еда',
            ],
            [
                'name' => 'Жареный арахис',
                'parent_id' => null,
                'source_tag' => 'ru:Жареный арахис',
            ],
            [
                'name' => 'Жевательная резинка без сахара со вкусом манго',
                'parent_id' => null,
                'source_tag' => 'ru:Жевательная резинка без сахара со вкусом манго',
            ],
            [
                'name' => 'Жевательный мармелад',
                'parent_id' => null,
                'source_tag' => 'ru:Жевательный мармелад',
            ],
            [
                'name' => 'Желе',
                'parent_id' => null,
                'source_tag' => 'ru:Желе',
            ],
            [
                'name' => 'Желудочки куриные',
                'parent_id' => null,
                'source_tag' => 'ru:Желудочки куриные',
            ],
            [
                'name' => 'Жиры',
                'parent_id' => null,
                'source_tag' => 'ru:Жиры',
            ],
            [
                'name' => 'Завтраки готовые',
                'parent_id' => null,
                'source_tag' => 'ru:Завтраки готовые',
            ],
            [
                'name' => 'Заморожен',
                'parent_id' => null,
                'source_tag' => 'ru:Заморожен',
            ],
            [
                'name' => 'Замороженные ягоды',
                'parent_id' => null,
                'source_tag' => 'ru:Замороженные ягоды',
            ],
            [
                'name' => 'Заправка для борща',
                'parent_id' => null,
                'source_tag' => 'ru:Заправка для борща',
            ],
            [
                'name' => 'Зеленый чай',
                'parent_id' => null,
                'source_tag' => 'ru:Зеленый чай',
            ],
            [
                'name' => 'Зефир',
                'parent_id' => null,
                'source_tag' => 'ru:Зефир',
            ],
            [
                'name' => 'Злаки',
                'parent_id' => null,
                'source_tag' => 'ru:Злаки',
            ],
            [
                'name' => 'Злаковые завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:Злаковые-завтраки',
            ],
            [
                'name' => 'Злаковый батончик',
                'parent_id' => null,
                'source_tag' => 'ru:Злаковый батончик',
            ],
            [
                'name' => 'Изделие булочное',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие булочное',
            ],
            [
                'name' => 'Изделие колбасное варёное категории В',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие колбасное варёное категории В',
            ],
            [
                'name' => 'Изделие хлебобулочное',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие хлебобулочное',
            ],
            [
                'name' => 'Изделие хлебобулочное бараночное',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие хлебобулочное бараночное',
            ],
            [
                'name' => 'Изделие хлебобулочное из ржаной и смеси ржаной и пшеничной муки Хлеб крестьянский подовый в упаковке (нарезанная часть изделия)',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие хлебобулочное из ржаной и смеси ржаной и пшеничной муки Хлеб крестьянский подовый в упаковке (нарезанная часть изделия)',
            ],
            [
                'name' => 'Изделие хлебобулочное национальное «Лепёшка тортилья» пшеничная',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие хлебобулочное национальное «Лепёшка тортилья» пшеничная',
            ],
            [
                'name' => 'Изделие хлебобулочное национальное «Лепёшка тортилья» пшеничная. ТУ 10.72.19 567 37676459 2017.',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие хлебобулочное национальное «Лепёшка тортилья» пшеничная. ТУ 10.72.19-567-37676459-2017.',
            ],
            [
                'name' => 'Изделие мучное кулинарное охлажденное',
                'parent_id' => null,
                'source_tag' => 'ru:Изделие-мучное-кулинарное-охлажденное',
            ],
            [
                'name' => 'Изделия бисквитные',
                'parent_id' => null,
                'source_tag' => 'ru:Изделия бисквитные',
            ],
            [
                'name' => 'Изделия макаронные. Группа А высший сорт ГОСТ 31743.',
                'parent_id' => null,
                'source_tag' => 'ru:Изделия макаронные. Группа А высший сорт ГОСТ 31743.',
            ],
            [
                'name' => 'Изделия макаронные. Группа А высший сорт ГОСТ 31743. Соломка.',
                'parent_id' => null,
                'source_tag' => 'ru:Изделия макаронные. Группа А высший сорт ГОСТ 31743. Соломка.',
            ],
            [
                'name' => 'Изделия медицинские полимерные для лабораторных исследований',
                'parent_id' => null,
                'source_tag' => 'ru:Изделия медицинские полимерные для лабораторных исследований',
            ],
            [
                'name' => 'Икра',
                'parent_id' => null,
                'source_tag' => 'ru:Икра',
            ],
            [
                'name' => 'Икра из баклажанов по домашнему стерилизованная',
                'parent_id' => null,
                'source_tag' => 'ru:Икра из баклажанов по-домашнему стерилизованная',
            ],
            [
                'name' => 'Икра из кабачков обжаренных',
                'parent_id' => null,
                'source_tag' => 'ru:Икра из кабачков обжаренных',
            ],
            [
                'name' => 'Икра из обжаренных кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:Икра из обжаренных кабачков',
            ],
            [
                'name' => 'Икра красная',
                'parent_id' => null,
                'source_tag' => 'ru:Икра красная',
            ],
            [
                'name' => 'Имитация икры',
                'parent_id' => null,
                'source_tag' => 'ru:Имитация икры',
            ],
            [
                'name' => 'Ирис',
                'parent_id' => null,
                'source_tag' => 'ru:Ирис',
            ],
            [
                'name' => 'Йогурт «Даниссимо Фантазия» с массовой долей жира 6',
                'parent_id' => null,
                'source_tag' => 'ru:Йогурт «Даниссимо Фантазия» с массовой долей жира 6',
            ],
            [
                'name' => 'Йогурт без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Йогурт без сахара',
            ],
            [
                'name' => 'Йогурт питьевой',
                'parent_id' => null,
                'source_tag' => 'ru:Йогурт питьевой',
            ],
            [
                'name' => 'Йогурт с массовой долей жира 6',
                'parent_id' => null,
                'source_tag' => 'ru:Йогурт с массовой долей жира 6',
            ],
            [
                'name' => 'Йогурты',
                'parent_id' => null,
                'source_tag' => 'ru:Йогурты',
            ],
            [
                'name' => 'К чаю хлебцы в шоколаде',
                'parent_id' => null,
                'source_tag' => 'ru:К чаю хлебцы в шоколаде',
            ],
            [
                'name' => 'Кабачковая',
                'parent_id' => null,
                'source_tag' => 'ru:Кабачковая',
            ],
            [
                'name' => 'Какао',
                'parent_id' => null,
                'source_tag' => 'ru:Какао',
            ],
            [
                'name' => 'Капкейки',
                'parent_id' => null,
                'source_tag' => 'ru:Капкейки',
            ],
            [
                'name' => 'Капли глазные',
                'parent_id' => null,
                'source_tag' => 'ru:Капли глазные',
            ],
            [
                'name' => 'Капуста',
                'parent_id' => null,
                'source_tag' => 'ru:Капуста',
            ],
            [
                'name' => 'Карамель леденцовая',
                'parent_id' => null,
                'source_tag' => 'ru:Карамель леденцовая',
            ],
            [
                'name' => 'Кармель леденцовая',
                'parent_id' => null,
                'source_tag' => 'ru:Кармель леденцовая',
            ],
            [
                'name' => 'Картофельное пюре быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:Картофельное пюре быстрого приготовления',
            ],
            [
                'name' => 'Картофельные чипсы со вкусом сыра',
                'parent_id' => null,
                'source_tag' => 'ru:Картофельные чипсы со вкусом сыра',
            ],
            [
                'name' => 'Карты географические',
                'parent_id' => null,
                'source_tag' => 'ru:Карты географические',
            ],
            [
                'name' => 'Каша',
                'parent_id' => null,
                'source_tag' => 'ru:Каша',
            ],
            [
                'name' => 'Каша быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:Каша быстрого приготовления',
            ],
            [
                'name' => 'Каша овсяная без варки',
                'parent_id' => null,
                'source_tag' => 'ru:Каша-овсяная-без-варки',
            ],
            [
                'name' => 'Каши',
                'parent_id' => null,
                'source_tag' => 'ru:Каши',
            ],
            [
                'name' => 'Каши быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:Каши быстрого приготовления',
            ],
            [
                'name' => 'Квас брожения. Напиток безалкогольный пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:Квас брожения. Напиток безалкогольный пастеризованный',
            ],
            [
                'name' => 'Кексы',
                'parent_id' => null,
                'source_tag' => 'ru:Кексы',
            ],
            [
                'name' => 'Кетчуп лечо первой категории по гост 32063 2013',
                'parent_id' => null,
                'source_tag' => 'ru:Кетчуп-лечо-первой-категории-по-гост-32063-2013',
            ],
            [
                'name' => 'Киноа',
                'parent_id' => null,
                'source_tag' => 'ru:Киноа',
            ],
            [
                'name' => 'Кисели',
                'parent_id' => null,
                'source_tag' => 'ru:Кисели',
            ],
            [
                'name' => 'Кисель',
                'parent_id' => null,
                'source_tag' => 'ru:Кисель',
            ],
            [
                'name' => 'Кисло молочная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:Кисло-молочная продукция',
            ],
            [
                'name' => 'Кисломолочные продукты творог',
                'parent_id' => null,
                'source_tag' => 'ru:Кисломолочные продукты творог',
            ],
            [
                'name' => 'Кисломолочный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Кисломолочный напиток',
            ],
            [
                'name' => 'Кисломолочный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Кисломолочный продукт',
            ],
            [
                'name' => 'Китайская еда',
                'parent_id' => null,
                'source_tag' => 'ru:Китайская еда',
            ],
            [
                'name' => 'Козинак арахисовый. Восточные сладости типа карамели.',
                'parent_id' => null,
                'source_tag' => 'ru:Козинак арахисовый. Восточные сладости типа карамели.',
            ],
            [
                'name' => 'Козинак ассорти. Восточные сладости типа карамели',
                'parent_id' => null,
                'source_tag' => 'ru:Козинак ассорти. Восточные сладости типа карамели',
            ],
            [
                'name' => 'Колбаса',
                'parent_id' => null,
                'source_tag' => 'ru:Колбаса',
            ],
            [
                'name' => 'Колбаса докторская',
                'parent_id' => null,
                'source_tag' => 'ru:Колбаса докторская',
            ],
            [
                'name' => 'Колбаски охотничьи',
                'parent_id' => null,
                'source_tag' => 'ru:Колбаски охотничьи',
            ],
            [
                'name' => 'Колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Колбасные изделия',
            ],
            [
                'name' => 'Консервированные томаты',
                'parent_id' => null,
                'source_tag' => 'ru:Консервированные-томаты',
            ],
            [
                'name' => 'Консервированые',
                'parent_id' => null,
                'source_tag' => 'ru:Консервированые',
            ],
            [
                'name' => 'Консервы из копчёной рыбы',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы из копчёной рыбы',
            ],
            [
                'name' => 'Консервы из огурцов',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы из огурцов',
            ],
            [
                'name' => 'Консервы из огурцов пастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы из огурцов пастеризованные',
            ],
            [
                'name' => 'Консервы кусковые мясные стерилизованные свинина тушеная высший сорт. ГОСТ 32125 2013',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы кусковые мясные стерилизованные свинина тушеная высший сорт. ГОСТ 32125-2013',
            ],
            [
                'name' => 'Консервы овощные. Кукуруза сахарная в зёрнах',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы овощные. Кукуруза сахарная в зёрнах',
            ],
            [
                'name' => 'Консервы овощные. Кукуруза сахарная в зёрнах стерилизованная. Первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы овощные. Кукуруза сахарная в зёрнах стерилизованная. Первый сорт',
            ],
            [
                'name' => 'Консервы рыбные',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы рыбные',
            ],
            [
                'name' => 'Консервы рыбные Горбуша натуральная',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы рыбные Горбуша натуральная',
            ],
            [
                'name' => 'Консервы. Икра овощная. Икра из кабачков (обжаренных)',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы. Икра овощная. Икра из кабачков (обжаренных)',
            ],
            [
                'name' => 'Консервы. Икра овощная. Икра из кабачков обжаренных. Стерилизованная.',
                'parent_id' => null,
                'source_tag' => 'ru:Консервы. Икра овощная. Икра из кабачков обжаренных. Стерилизованная.',
            ],
            [
                'name' => 'Конфета',
                'parent_id' => null,
                'source_tag' => 'ru:Конфета',
            ],
            [
                'name' => 'Конфеты Красный октябрь Украли сахар Батончики',
                'parent_id' => null,
                'source_tag' => 'ru:Конфеты Красный октябрь Украли сахар Батончики',
            ],
            [
                'name' => 'Конфеты вафельные глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:Конфеты вафельные глазированные',
            ],
            [
                'name' => 'Конфеты глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:Конфеты глазированные',
            ],
            [
                'name' => 'Конфитюр малина',
                'parent_id' => null,
                'source_tag' => 'ru:Конфитюр малина',
            ],
            [
                'name' => 'Конфитюр фруктово ягодный',
                'parent_id' => null,
                'source_tag' => 'ru:Конфитюр фруктово-ягодный',
            ],
            [
                'name' => 'Конфитюр фруктово ягодный. Конфитюр малина. Продукт пастеризован.',
                'parent_id' => null,
                'source_tag' => 'ru:Конфитюр фруктово-ягодный. Конфитюр малина. Продукт пастеризован.',
            ],
            [
                'name' => 'Концентрат пищевой',
                'parent_id' => null,
                'source_tag' => 'ru:Концентрат пищевой',
            ],
            [
                'name' => 'Концентраты пищевые',
                'parent_id' => null,
                'source_tag' => 'ru:Концентраты пищевые',
            ],
            [
                'name' => 'Коньяк',
                'parent_id' => null,
                'source_tag' => 'ru:Коньяк',
            ],
            [
                'name' => 'Копчёное мясо и птица',
                'parent_id' => null,
                'source_tag' => 'ru:Копчёное мясо и птица',
            ],
            [
                'name' => 'Корнишоны маринованные',
                'parent_id' => null,
                'source_tag' => 'ru:Корнишоны маринованные',
            ],
            [
                'name' => 'Котлета',
                'parent_id' => null,
                'source_tag' => 'ru:Котлета',
            ],
            [
                'name' => 'Котлеты',
                'parent_id' => null,
                'source_tag' => 'ru:Котлеты',
            ],
            [
                'name' => 'Котлеты из говядины',
                'parent_id' => null,
                'source_tag' => 'ru:Котлеты из говядины',
            ],
            [
                'name' => 'Кофе молотый для турки',
                'parent_id' => null,
                'source_tag' => 'ru:Кофе молотый для турки',
            ],
            [
                'name' => 'Кофе растворимый гранулированный',
                'parent_id' => null,
                'source_tag' => 'ru:Кофе растворимый гранулированный',
            ],
            [
                'name' => 'Кофейный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Кофейный напиток',
            ],
            [
                'name' => 'Крабовые палочки охлажденные',
                'parent_id' => null,
                'source_tag' => 'ru:Крабовые палочки охлажденные',
            ],
            [
                'name' => 'Крабовый салат',
                'parent_id' => null,
                'source_tag' => 'ru:Крабовый салат',
            ],
            [
                'name' => 'Крекер',
                'parent_id' => null,
                'source_tag' => 'ru:Крекер',
            ],
            [
                'name' => 'Крекеры',
                'parent_id' => null,
                'source_tag' => 'ru:Крекеры',
            ],
            [
                'name' => 'Крем',
                'parent_id' => null,
                'source_tag' => 'ru:Крем',
            ],
            [
                'name' => 'Крем для рук',
                'parent_id' => null,
                'source_tag' => 'ru:Крем для рук',
            ],
            [
                'name' => 'Крем взбитый',
                'parent_id' => null,
                'source_tag' => 'ru:Крем-взбитый',
            ],
            [
                'name' => 'Кремы и зубная паста',
                'parent_id' => null,
                'source_tag' => 'ru:Кремы и зубная паста',
            ],
            [
                'name' => 'Крендель',
                'parent_id' => null,
                'source_tag' => 'ru:Крендель',
            ],
            [
                'name' => 'Круасан',
                'parent_id' => null,
                'source_tag' => 'ru:Круасан',
            ],
            [
                'name' => 'Круассаны',
                'parent_id' => null,
                'source_tag' => 'ru:Круассаны',
            ],
            [
                'name' => 'Крупа',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа',
            ],
            [
                'name' => 'Крупа гречневая ядрица «Экстра»',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа гречневая ядрица «Экстра»',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся (пропаренная) ГОСТ Р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа гречневая ядрица быстроразваривающаяся (пропаренная) ГОСТ Р 55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся «Экстра»',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа гречневая ядрица быстроразваривающаяся «Экстра»',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся калиброванная в пакетиках для варки',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа гречневая ядрица быстроразваривающаяся калиброванная в пакетиках для варки',
            ],
            [
                'name' => 'Крупа манная. Марка «М»',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа манная. Марка «М»',
            ],
            [
                'name' => 'Крупа пшено шлифованное',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа пшено шлифованное',
            ],
            [
                'name' => 'Крупа пшено шлифованное очищенное в пакетиках для варки',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа пшено шлифованное очищенное в пакетиках для варки',
            ],
            [
                'name' => 'Крупа рисовая',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа рисовая',
            ],
            [
                'name' => 'Крупа рисовая шлифованная',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа рисовая шлифованная',
            ],
            [
                'name' => 'Крупа рисовая шлифованная. ГОСТ 6292 93.',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа рисовая шлифованная. ГОСТ 6292-93.',
            ],
            [
                'name' => 'Крупа ядрица гречневая быстроразваривающаяся пропаренная',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа ядрица гречневая быстроразваривающаяся пропаренная',
            ],
            [
                'name' => 'Крупа ядрица гречневая высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:Крупа ядрица гречневая высший сорт',
            ],
            [
                'name' => 'Кукуруза',
                'parent_id' => null,
                'source_tag' => 'ru:Кукуруза',
            ],
            [
                'name' => 'Кукуруза сладкая в зернах в вакуумной упаковке. Консервы натуральные стерилизованные.',
                'parent_id' => null,
                'source_tag' => 'ru:Кукуруза сладкая в зернах в вакуумной упаковке. Консервы натуральные стерилизованные.',
            ],
            [
                'name' => 'Кукурузные палочки',
                'parent_id' => null,
                'source_tag' => 'ru:Кукурузные палочки',
            ],
            [
                'name' => 'Кулинарное блюдо охлажденное',
                'parent_id' => null,
                'source_tag' => 'ru:Кулинарное блюдо охлажденное',
            ],
            [
                'name' => 'Кулинарные изделия охлажденные',
                'parent_id' => null,
                'source_tag' => 'ru:Кулинарные изделия охлажденные',
            ],
            [
                'name' => 'Куриная печень',
                'parent_id' => null,
                'source_tag' => 'ru:Куриная печень',
            ],
            [
                'name' => 'Куриные ножки',
                'parent_id' => null,
                'source_tag' => 'ru:Куриные ножки',
            ],
            [
                'name' => 'Куриный бульон',
                'parent_id' => null,
                'source_tag' => 'ru:Куриный бульон',
            ],
            [
                'name' => 'Лаваш',
                'parent_id' => null,
                'source_tag' => 'ru:Лаваш',
            ],
            [
                'name' => 'Лагер',
                'parent_id' => null,
                'source_tag' => 'ru:Лагер',
            ],
            [
                'name' => 'Лебедянь молоко',
                'parent_id' => null,
                'source_tag' => 'ru:Лебедянь молоко',
            ],
            [
                'name' => 'Лекарства',
                'parent_id' => null,
                'source_tag' => 'ru:Лекарства',
            ],
            [
                'name' => 'Ликёр',
                'parent_id' => null,
                'source_tag' => 'ru:Ликёр',
            ],
            [
                'name' => 'Лопата',
                'parent_id' => null,
                'source_tag' => 'ru:Лопата',
            ],
            [
                'name' => 'Лён',
                'parent_id' => null,
                'source_tag' => 'ru:Лён',
            ],
            [
                'name' => 'Майонез «Провансаль» ГОСТ 31761 2012',
                'parent_id' => null,
                'source_tag' => 'ru:Майонез «Провансаль» ГОСТ 31761-2012',
            ],
            [
                'name' => 'Майонез на перепелиных яйцах 67 %',
                'parent_id' => null,
                'source_tag' => 'ru:Майонез на перепелиных яйцах 67 %',
            ],
            [
                'name' => 'Майонезный соус',
                'parent_id' => null,
                'source_tag' => 'ru:Майонезный соус',
            ],
            [
                'name' => 'Макаронные изделия группы А высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:Макаронные изделия группы А высший сорт',
            ],
            [
                'name' => 'Макароные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Макароные изделия',
            ],
            [
                'name' => 'Маринады овощные',
                'parent_id' => null,
                'source_tag' => 'ru:Маринады овощные',
            ],
            [
                'name' => 'Маринованные мясо',
                'parent_id' => null,
                'source_tag' => 'ru:Маринованные мясо',
            ],
            [
                'name' => 'Маринованные огурцы',
                'parent_id' => null,
                'source_tag' => 'ru:Маринованные огурцы',
            ],
            [
                'name' => 'Мармелад',
                'parent_id' => null,
                'source_tag' => 'ru:Мармелад',
            ],
            [
                'name' => 'Масло льняное',
                'parent_id' => null,
                'source_tag' => 'ru:Масло льняное',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное «первый сорт»',
                'parent_id' => null,
                'source_tag' => 'ru:Масло подсолнечное рафинированное дезодорированное «первый сорт»',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное Высший сорт. Вымороженное.',
                'parent_id' => null,
                'source_tag' => 'ru:Масло подсолнечное рафинированное дезодорированное Высший сорт. Вымороженное.',
            ],
            [
                'name' => 'Масло сладкосливочное; несолёное; массовая доля жира 72',
                'parent_id' => null,
                'source_tag' => 'ru:Масло сладкосливочное; несолёное; массовая доля жира 72',
            ],
            [
                'name' => 'Масло сливочное "Крестьянское"',
                'parent_id' => null,
                'source_tag' => 'ru:Масло сливочное &quot;Крестьянское&quot;',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное с массовой долей жира от 80 % до 85 %',
                'parent_id' => null,
                'source_tag' => 'ru:Масло сливочное сладко-сливочное с массовой долей жира от 80 % до 85 %',
            ],
            [
                'name' => 'Масло подсолнечное с добавлением оливкового',
                'parent_id' => null,
                'source_tag' => 'ru:Масло-подсолнечное-с-добавлением-оливкового',
            ],
            [
                'name' => 'Мини круассаны с кремом "какао"',
                'parent_id' => null,
                'source_tag' => 'ru:Мини круассаны с кремом &quot;какао&quot;',
            ],
            [
                'name' => 'Минимальная вода',
                'parent_id' => null,
                'source_tag' => 'ru:Минимальная вода',
            ],
            [
                'name' => 'Молоко безлактозное 1',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко безлактозное 1',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира от 3',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко питьевое с массовой долей жира от 3',
            ],
            [
                'name' => 'Молоко питьевое цельное пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко питьевое цельное пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое цельное пастеризованное отборное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко питьевое цельное пастеризованное отборное',
            ],
            [
                'name' => 'Молоко питьевое цельное пастеризованное с массовой долей жира от 3',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко питьевое цельное пастеризованное с массовой долей жира от 3',
            ],
            [
                'name' => 'Молоко сгущенное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко сгущенное',
            ],
            [
                'name' => 'Молоко сгущеное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко сгущеное',
            ],
            [
                'name' => 'Молоко сухое',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко сухое',
            ],
            [
                'name' => 'Молоко цельное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное',
            ],
            [
                'name' => 'Молоко цельное отборное питьевое пастеризованное 3',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное отборное питьевое пастеризованное 3',
            ],
            [
                'name' => 'Молоко цельное отборное питьевое пастеризованное; массовая доля жира от 3',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное отборное питьевое пастеризованное; массовая доля жира от 3',
            ],
            [
                'name' => 'Молоко цельное сгущенное с сахаром 8',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное сгущенное с сахаром 8',
            ],
            [
                'name' => 'Молоко цельное сгущенное с сахаром ГОСТ 31688 2012',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное сгущенное с сахаром ГОСТ 31688-2012',
            ],
            [
                'name' => 'Молоко цельное сгущенное с сахаром. Массовая доля жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко цельное сгущенное с сахаром. Массовая доля жира 8',
            ],
            [
                'name' => 'Молоко 2 5',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко-2-5',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное ультравысокотемпературно обработанное',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко-питьевое-ультрапастеризованное-ультравысокотемпературно-обработанное',
            ],
            [
                'name' => 'Молоко цельное сгущеное с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:Молоко-цельное-сгущеное-с-сахаром',
            ],
            [
                'name' => 'Молочная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:Молочная-продукция',
            ],
            [
                'name' => 'Молочный коктейль',
                'parent_id' => null,
                'source_tag' => 'ru:Молочный коктейль',
            ],
            [
                'name' => 'Молочный напитог',
                'parent_id' => null,
                'source_tag' => 'ru:Молочный напитог',
            ],
            [
                'name' => 'Молочный продукт(десерт)',
                'parent_id' => null,
                'source_tag' => 'ru:Молочный продукт(десерт)',
            ],
            [
                'name' => 'Молочный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Молочный-продукт',
            ],
            [
                'name' => 'Мороженое в виде батончика',
                'parent_id' => null,
                'source_tag' => 'ru:Мороженое-в-виде-батончика',
            ],
            [
                'name' => 'Мороженое молочное с нежной мякотью кокоса кокосовым молоком и кусочками печенья покрытое глазурью',
                'parent_id' => null,
                'source_tag' => 'ru:Мороженое-молочное-с-нежной-мякотью-кокоса-кокосовым-молоком-и-кусочками-печенья-покрытое-глазурью',
            ],
            [
                'name' => 'Мука грецкого ореха',
                'parent_id' => null,
                'source_tag' => 'ru:Мука грецкого ореха',
            ],
            [
                'name' => 'Мука льняная',
                'parent_id' => null,
                'source_tag' => 'ru:Мука льняная',
            ],
            [
                'name' => 'Мука чёрного тмина',
                'parent_id' => null,
                'source_tag' => 'ru:Мука чёрного тмина',
            ],
            [
                'name' => 'Мусс',
                'parent_id' => null,
                'source_tag' => 'ru:Мусс',
            ],
            [
                'name' => 'Мучное',
                'parent_id' => null,
                'source_tag' => 'ru:Мучное',
            ],
            [
                'name' => 'Мучное изделие',
                'parent_id' => null,
                'source_tag' => 'ru:Мучное изделие',
            ],
            [
                'name' => 'Мыло туалетное марки «Ординарное»',
                'parent_id' => null,
                'source_tag' => 'ru:Мыло туалетное марки «Ординарное»',
            ],
            [
                'name' => 'Мыло туалетное с антибактериальным эффектом',
                'parent_id' => null,
                'source_tag' => 'ru:Мыло туалетное с антибактериальным эффектом',
            ],
            [
                'name' => 'Мыло туалетное твердое клубника марка "Ординарное"',
                'parent_id' => null,
                'source_tag' => 'ru:Мыло туалетное твердое клубника марка &quot;Ординарное&quot;',
            ],
            [
                'name' => 'Мюнхенские колбаски',
                'parent_id' => null,
                'source_tag' => 'ru:Мюнхенские колбаски',
            ],
            [
                'name' => 'Мясной продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Мясной продукт',
            ],
            [
                'name' => 'Мясные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Мясные изделия',
            ],
            [
                'name' => 'Мясо цыпленка',
                'parent_id' => null,
                'source_tag' => 'ru:Мясо цыпленка',
            ],
            [
                'name' => 'Напитки моментального приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:Напитки моментального приготовления',
            ],
            [
                'name' => 'Напитки сокосодержащие фруктовые и фруктово овощные для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:Напитки сокосодержащие фруктовые и фруктово-овощные для детского питания',
            ],
            [
                'name' => 'Напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток',
            ],
            [
                'name' => 'Напиток кокосовый',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток кокосовый',
            ],
            [
                'name' => 'Напиток овсяный',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток овсяный',
            ],
            [
                'name' => 'Напиток соевый ультрапастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток соевый ультрапастеризованный',
            ],
            [
                'name' => 'Напиток сывороточно молочный',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток сывороточно-молочный',
            ],
            [
                'name' => 'Напиток гречневый классический лайт 1',
                'parent_id' => null,
                'source_tag' => 'ru:Напиток-гречневый-классический-лайт-1',
            ],
            [
                'name' => 'Нарезка мясная',
                'parent_id' => null,
                'source_tag' => 'ru:Нарезка мясная',
            ],
            [
                'name' => 'Натуральные рыбные консервы',
                'parent_id' => null,
                'source_tag' => 'ru:Натуральные рыбные консервы',
            ],
            [
                'name' => 'Негазированные напитки',
                'parent_id' => null,
                'source_tag' => 'ru:Негазированные напитки',
            ],
            [
                'name' => 'Нектар',
                'parent_id' => null,
                'source_tag' => 'ru:Нектар',
            ],
            [
                'name' => 'Нектар бананово клубничный',
                'parent_id' => null,
                'source_tag' => 'ru:Нектар бананово-клубничный',
            ],
            [
                'name' => 'Нектар из смеси фруктов, обогащённый витамином А',
                'parent_id' => null,
                'source_tag' => 'ru:Нектар из смеси фруктов обогащённый витамином A',
            ],
            [
                'name' => 'Нефильтрованное пиво',
                'parent_id' => null,
                'source_tag' => 'ru:Нефильтрованное пиво',
            ],
            [
                'name' => 'Нори',
                'parent_id' => null,
                'source_tag' => 'ru:Нори',
            ],
            [
                'name' => 'Норм',
                'parent_id' => null,
                'source_tag' => 'ru:Норм',
            ],
            [
                'name' => 'ОКП 91 62',
                'parent_id' => null,
                'source_tag' => 'ru:ОКП 91 62',
            ],
            [
                'name' => 'ОКПД2 10.39.18',
                'parent_id' => null,
                'source_tag' => 'ru:ОКПД2 10.39.18',
            ],
            [
                'name' => 'ОКПД2 10.72.19',
                'parent_id' => null,
                'source_tag' => 'ru:ОКПД2 10.72.19',
            ],
            [
                'name' => 'Облепиха быстрозамороженная',
                'parent_id' => null,
                'source_tag' => 'ru:Облепиха быстрозамороженная',
            ],
            [
                'name' => 'Обогащенный пробиотическими микроорганизмами с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:Обогащенный-пробиотическими-микроорганизмами-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Овощи (кроме картофеля) консервированные с уксусной кислотой',
                'parent_id' => null,
                'source_tag' => 'ru:Овощи (кроме картофеля) консервированные с уксусной кислотой',
            ],
            [
                'name' => 'Овощная смесь',
                'parent_id' => null,
                'source_tag' => 'ru:Овощная смесь',
            ],
            [
                'name' => 'Овощной плов',
                'parent_id' => null,
                'source_tag' => 'ru:Овощной плов',
            ],
            [
                'name' => 'Овсянка',
                'parent_id' => null,
                'source_tag' => 'ru:Овсянка',
            ],
            [
                'name' => 'Овсяные отруби',
                'parent_id' => null,
                'source_tag' => 'ru:Овсяные отруби',
            ],
            [
                'name' => 'Овсяные хлопья Экстра',
                'parent_id' => null,
                'source_tag' => 'ru:Овсяные хлопья Экстра',
            ],
            [
                'name' => 'Овсяный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Овсяный напиток',
            ],
            [
                'name' => 'Огурцы маринованные',
                'parent_id' => null,
                'source_tag' => 'ru:Огурцы маринованные',
            ],
            [
                'name' => 'Один штук',
                'parent_id' => null,
                'source_tag' => 'ru:Один штук',
            ],
            [
                'name' => 'Окорочок цыпленка варёной копчёный',
                'parent_id' => null,
                'source_tag' => 'ru:Окорочок цыпленка варёной копчёный',
            ],
            [
                'name' => 'Оладьи',
                'parent_id' => null,
                'source_tag' => 'ru:Оладьи',
            ],
            [
                'name' => 'Омлет',
                'parent_id' => null,
                'source_tag' => 'ru:Омлет',
            ],
            [
                'name' => 'Органические',
                'parent_id' => null,
                'source_tag' => 'ru:Органические',
            ],
            [
                'name' => 'Освежающие леденцы',
                'parent_id' => null,
                'source_tag' => 'ru:Освежающие леденцы',
            ],
            [
                'name' => 'Отруби',
                'parent_id' => null,
                'source_tag' => 'ru:Отруби',
            ],
            [
                'name' => 'Отруби пшеничные',
                'parent_id' => null,
                'source_tag' => 'ru:Отруби пшеничные',
            ],
            [
                'name' => 'Отруби ржаные',
                'parent_id' => null,
                'source_tag' => 'ru:Отруби ржаные',
            ],
            [
                'name' => 'П',
                'parent_id' => null,
                'source_tag' => 'ru:П',
            ],
            [
                'name' => 'Паста',
                'parent_id' => null,
                'source_tag' => 'ru:Паста',
            ],
            [
                'name' => 'Паста с антарктическим крилем',
                'parent_id' => null,
                'source_tag' => 'ru:Паста с антарктическим крилем',
            ],
            [
                'name' => 'Паста томатная',
                'parent_id' => null,
                'source_tag' => 'ru:Паста томатная',
            ],
            [
                'name' => 'Паста шоколадная',
                'parent_id' => null,
                'source_tag' => 'ru:Паста шоколадная',
            ],
            [
                'name' => 'Пастеризованное пиво',
                'parent_id' => null,
                'source_tag' => 'ru:Пастеризованное пиво',
            ],
            [
                'name' => 'Пастила',
                'parent_id' => null,
                'source_tag' => 'ru:Пастила',
            ],
            [
                'name' => 'Пасты томатные',
                'parent_id' => null,
                'source_tag' => 'ru:Пасты-томатные',
            ],
            [
                'name' => 'Пеперони',
                'parent_id' => null,
                'source_tag' => 'ru:Пеперони',
            ],
            [
                'name' => 'Перекус',
                'parent_id' => null,
                'source_tag' => 'ru:Перекус',
            ],
            [
                'name' => 'Перечня икра',
                'parent_id' => null,
                'source_tag' => 'ru:Перечня икра',
            ],
            [
                'name' => 'Перловые крупы',
                'parent_id' => null,
                'source_tag' => 'ru:Перловые крупы',
            ],
            [
                'name' => 'Персики консервированные',
                'parent_id' => null,
                'source_tag' => 'ru:Персики консервированные',
            ],
            [
                'name' => 'Печень',
                'parent_id' => null,
                'source_tag' => 'ru:Печень',
            ],
            [
                'name' => 'Печень свиная',
                'parent_id' => null,
                'source_tag' => 'ru:Печень свиная',
            ],
            [
                'name' => 'Печенье затяжное',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье затяжное',
            ],
            [
                'name' => 'Печенье злаковое',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье злаковое',
            ],
            [
                'name' => 'Печенье протеиновое',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье протеиновое',
            ],
            [
                'name' => 'Печенье с клубничным кремом',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье с клубничным кремом',
            ],
            [
                'name' => 'Печенье сахарное',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье сахарное',
            ],
            [
                'name' => 'Печенье сдобное',
                'parent_id' => null,
                'source_tag' => 'ru:Печенье сдобное',
            ],
            [
                'name' => 'Пиво тёмное пастеризованное фильтрованное',
                'parent_id' => null,
                'source_tag' => 'ru:Пиво тёмное пастеризованное фильтрованное',
            ],
            [
                'name' => 'Пиво безалкогольное',
                'parent_id' => null,
                'source_tag' => 'ru:Пиво-безалкогольное',
            ],
            [
                'name' => 'Пирожное эклер с творожной начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:Пирожное эклер с творожной начинкой',
            ],
            [
                'name' => 'Питание спортсменов',
                'parent_id' => null,
                'source_tag' => 'ru:Питание спортсменов',
            ],
            [
                'name' => 'Пищевая добавка',
                'parent_id' => null,
                'source_tag' => 'ru:Пищевая добавка',
            ],
            [
                'name' => 'Пищевая рыбная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:Пищевая рыбная продукция',
            ],
            [
                'name' => 'Пищя',
                'parent_id' => null,
                'source_tag' => 'ru:Пищя',
            ],
            [
                'name' => 'Пластиковый стаканчик',
                'parent_id' => null,
                'source_tag' => 'ru:Пластиковый стаканчик',
            ],
            [
                'name' => 'Плов',
                'parent_id' => null,
                'source_tag' => 'ru:Плов',
            ],
            [
                'name' => 'Пломбир',
                'parent_id' => null,
                'source_tag' => 'ru:Пломбир',
            ],
            [
                'name' => 'Подсластитель',
                'parent_id' => null,
                'source_tag' => 'ru:Подсластитель',
            ],
            [
                'name' => 'Подсолнечные семечки жареные солёные',
                'parent_id' => null,
                'source_tag' => 'ru:Подсолнечные-семечки-жареные-солёные',
            ],
            [
                'name' => 'Подушечки',
                'parent_id' => null,
                'source_tag' => 'ru:Подушечки',
            ],
            [
                'name' => 'Полу фабрикат',
                'parent_id' => null,
                'source_tag' => 'ru:Полу фабрикат',
            ],
            [
                'name' => 'Полуфабрикат',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикат',
            ],
            [
                'name' => 'Полуфабрикат из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикат из мяса птицы',
            ],
            [
                'name' => 'Полуфабрикат мясной фрикадельки',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикат мясной фрикадельки',
            ],
            [
                'name' => 'Полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты',
            ],
            [
                'name' => 'Полуфабрикаты из мяса и птицы',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты из мяса и птицы',
            ],
            [
                'name' => 'Полуфабрикаты из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты из мяса птицы',
            ],
            [
                'name' => 'Полуфабрикаты мясной',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты мясной',
            ],
            [
                'name' => 'Полуфабрикаты рыбные',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты рыбные',
            ],
            [
                'name' => 'Полуфабрикаты хлебобулочные замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:Полуфабрикаты хлебобулочные замороженные',
            ],
            [
                'name' => 'Правильное питание',
                'parent_id' => null,
                'source_tag' => 'ru:Правильное-питание',
            ],
            [
                'name' => 'Пресервы Креветки очищенные в рассоле',
                'parent_id' => null,
                'source_tag' => 'ru:Пресервы Креветки очищенные в рассоле',
            ],
            [
                'name' => 'Приправа',
                'parent_id' => null,
                'source_tag' => 'ru:Приправа',
            ],
            [
                'name' => 'Продукт из мяса птицы варёный Ветчина «С индейкой». Охлаждённый продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Продукт из мяса птицы варёный Ветчина «С индейкой». Охлаждённый продукт',
            ],
            [
                'name' => 'Продукт творожный',
                'parent_id' => null,
                'source_tag' => 'ru:Продукт творожный',
            ],
            [
                'name' => 'Продукт творожный с клубникой и земляникой; массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:Продукт творожный с клубникой и земляникой; массовая доля жира 3',
            ],
            [
                'name' => 'Продукт творожный с персиком и абрикосом с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:Продукт творожный с персиком и абрикосом с массовой долей жира 3',
            ],
            [
                'name' => 'Продукты',
                'parent_id' => null,
                'source_tag' => 'ru:Продукты',
            ],
            [
                'name' => 'Продукты замороженные и быстрозамороженные (кроме картофеля)',
                'parent_id' => null,
                'source_tag' => 'ru:Продукты замороженные и быстрозамороженные (кроме картофеля)',
            ],
            [
                'name' => 'Протеин',
                'parent_id' => null,
                'source_tag' => 'ru:Протеин',
            ],
            [
                'name' => 'Протеиновые порошки',
                'parent_id' => null,
                'source_tag' => 'ru:Протеиновые порошки',
            ],
            [
                'name' => 'Протеиновый батончик',
                'parent_id' => null,
                'source_tag' => 'ru:Протеиновый батончик',
            ],
            [
                'name' => 'Протеиновый коктейль',
                'parent_id' => null,
                'source_tag' => 'ru:Протеиновый коктейль',
            ],
            [
                'name' => 'Протеиновый напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Протеиновый напиток',
            ],
            [
                'name' => 'Протеиновый шоколад',
                'parent_id' => null,
                'source_tag' => 'ru:Протеиновый шоколад',
            ],
            [
                'name' => 'Протертая мякоть томатов',
                'parent_id' => null,
                'source_tag' => 'ru:Протертая-мякоть-томатов',
            ],
            [
                'name' => 'Пряники тульские с фруктовой начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:Пряники тульские с фруктовой начинкой',
            ],
            [
                'name' => 'Пудинг молочный ультрапастеризованный шоколадный',
                'parent_id' => null,
                'source_tag' => 'ru:Пудинг молочный ультрапастеризованный шоколадный',
            ],
            [
                'name' => 'Пшено',
                'parent_id' => null,
                'source_tag' => 'ru:Пшено',
            ],
            [
                'name' => 'Разрыхлитель',
                'parent_id' => null,
                'source_tag' => 'ru:Разрыхлитель',
            ],
            [
                'name' => 'Разрыхлитель теста',
                'parent_id' => null,
                'source_tag' => 'ru:Разрыхлитель теста',
            ],
            [
                'name' => 'Рахат лукум',
                'parent_id' => null,
                'source_tag' => 'ru:Рахат лукум',
            ],
            [
                'name' => 'Рис отборный длиннозёрный очищенный шлифованный в пакетиках для варки',
                'parent_id' => null,
                'source_tag' => 'ru:Рис отборный длиннозёрный очищенный шлифованный в пакетиках для варки',
            ],
            [
                'name' => 'Рисовые хлопья',
                'parent_id' => null,
                'source_tag' => 'ru:Рисовые-хлопья',
            ],
            [
                'name' => 'Рожки',
                'parent_id' => null,
                'source_tag' => 'ru:Рожки',
            ],
            [
                'name' => 'Рулет бисквитный',
                'parent_id' => null,
                'source_tag' => 'ru:Рулет бисквитный',
            ],
            [
                'name' => 'Бисквитный рулет «Бамболео» с варёной сгущёнкой',
                'parent_id' => null,
                'source_tag' => 'ru:Рулет бисквитный Bamboleo с вареной сгущенкой',
            ],
            [
                'name' => 'Рулет бисквитный «Клубничный» СТО 46063520 001 2017',
                'parent_id' => null,
                'source_tag' => 'ru:Рулет бисквитный «Клубничный» СТО 46063520-001-2017',
            ],
            [
                'name' => 'Рулет бисквитный СТО 46063520 001 2017',
                'parent_id' => null,
                'source_tag' => 'ru:Рулет бисквитный СТО 46063520-001-2017',
            ],
            [
                'name' => 'Русские бады',
                'parent_id' => null,
                'source_tag' => 'ru:Русские-бады',
            ],
            [
                'name' => 'Рыбий жир',
                'parent_id' => null,
                'source_tag' => 'ru:Рыбий жир',
            ],
            [
                'name' => 'Рыбные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:Рыбные полуфабрикаты',
            ],
            [
                'name' => 'Ряженка',
                'parent_id' => null,
                'source_tag' => 'ru:Ряженка',
            ],
            [
                'name' => 'Сайра',
                'parent_id' => null,
                'source_tag' => 'ru:Сайра',
            ],
            [
                'name' => 'Салат с курицей и шампиньонамм пятёрочка кафе',
                'parent_id' => null,
                'source_tag' => 'ru:Салат-с-курицей-и-шампиньонамм-пятёрочка-кафе',
            ],
            [
                'name' => 'Салаты',
                'parent_id' => null,
                'source_tag' => 'ru:Салаты',
            ],
            [
                'name' => 'Свекла',
                'parent_id' => null,
                'source_tag' => 'ru:Свекла',
            ],
            [
                'name' => 'Светлое пиво',
                'parent_id' => null,
                'source_tag' => 'ru:Светлое пиво',
            ],
            [
                'name' => 'Свиная грудинка',
                'parent_id' => null,
                'source_tag' => 'ru:Свиная грудинка',
            ],
            [
                'name' => 'Свиная печень',
                'parent_id' => null,
                'source_tag' => 'ru:Свиная печень',
            ],
            [
                'name' => 'Сгущенка',
                'parent_id' => null,
                'source_tag' => 'ru:Сгущенка',
            ],
            [
                'name' => 'Сгущенное молоко',
                'parent_id' => null,
                'source_tag' => 'ru:Сгущенное молоко',
            ],
            [
                'name' => 'Сгущеное молоко',
                'parent_id' => null,
                'source_tag' => 'ru:Сгущеное молоко',
            ],
            [
                'name' => 'Сгущёнка с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:Сгущёнка с сахаром',
            ],
            [
                'name' => 'Сгущённое молоко',
                'parent_id' => null,
                'source_tag' => 'ru:Сгущённое молоко',
            ],
            [
                'name' => 'Сельдь филе холодного копчения',
                'parent_id' => null,
                'source_tag' => 'ru:Сельдь филе холодного копчения',
            ],
            [
                'name' => 'Семена льняные',
                'parent_id' => null,
                'source_tag' => 'ru:Семена льняные',
            ],
            [
                'name' => 'Семена расторопши',
                'parent_id' => null,
                'source_tag' => 'ru:Семена расторопши',
            ],
            [
                'name' => 'Семена тыквы',
                'parent_id' => null,
                'source_tag' => 'ru:Семена тыквы',
            ],
            [
                'name' => 'Семечки жареные солёные',
                'parent_id' => null,
                'source_tag' => 'ru:Семечки-жареные-солёные',
            ],
            [
                'name' => 'Сендвич с курицей',
                'parent_id' => null,
                'source_tag' => 'ru:Сендвич с курицей',
            ],
            [
                'name' => 'Сервелат',
                'parent_id' => null,
                'source_tag' => 'ru:Сервелат',
            ],
            [
                'name' => 'Сильногазированный безалкогольный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:Сильногазированный безалкогольный напиток',
            ],
            [
                'name' => 'Сироп',
                'parent_id' => null,
                'source_tag' => 'ru:Сироп',
            ],
            [
                'name' => 'Скумбрия',
                'parent_id' => null,
                'source_tag' => 'ru:Скумбрия',
            ],
            [
                'name' => 'Скумбрия консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:Скумбрия консервированная',
            ],
            [
                'name' => 'Сладкая сдоба',
                'parent_id' => null,
                'source_tag' => 'ru:Сладкая сдоба',
            ],
            [
                'name' => 'Сладкое',
                'parent_id' => null,
                'source_tag' => 'ru:Сладкое',
            ],
            [
                'name' => 'Сладости мучные',
                'parent_id' => null,
                'source_tag' => 'ru:Сладости мучные',
            ],
            [
                'name' => 'Сливки',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки',
            ],
            [
                'name' => 'Сливки 10 %',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки 10 %',
            ],
            [
                'name' => 'Сливки питьевые 10 %',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки питьевые 10 %',
            ],
            [
                'name' => 'Сливки питьевые с массовой долей жира от 10 % до 19 %',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки питьевые с массовой долей жира от 10 % до 19 %',
            ],
            [
                'name' => 'Сливки питьевые с массовой долей жира от 10 % до 19 % стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки питьевые с массовой долей жира от 10 % до 19 % стерилизованные',
            ],
            [
                'name' => 'Сливки питьевые стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки питьевые стерилизованные',
            ],
            [
                'name' => 'Сливки питьевые стерилизованные 10 %',
                'parent_id' => null,
                'source_tag' => 'ru:Сливки питьевые стерилизованные 10 %',
            ],
            [
                'name' => 'Смесь трав и овощей',
                'parent_id' => null,
                'source_tag' => 'ru:Смесь трав и овощей',
            ],
            [
                'name' => 'Смузи',
                'parent_id' => null,
                'source_tag' => 'ru:Смузи',
            ],
            [
                'name' => 'Снеки',
                'parent_id' => null,
                'source_tag' => 'ru:Снеки',
            ],
            [
                'name' => 'Снэки',
                'parent_id' => null,
                'source_tag' => 'ru:Снэки',
            ],
            [
                'name' => 'Сода пищевая',
                'parent_id' => null,
                'source_tag' => 'ru:Сода пищевая',
            ],
            [
                'name' => 'Сок',
                'parent_id' => null,
                'source_tag' => 'ru:Сок',
            ],
            [
                'name' => 'Сок апельсиновый',
                'parent_id' => null,
                'source_tag' => 'ru:Сок апельсиновый',
            ],
            [
                'name' => 'Сок восстановленный осветленый',
                'parent_id' => null,
                'source_tag' => 'ru:Сок восстановленный осветленый',
            ],
            [
                'name' => 'Сок персик яблоко',
                'parent_id' => null,
                'source_tag' => 'ru:Сок персик-яблоко',
            ],
            [
                'name' => 'Сок яблоко виноград для детей старше 6 и месяцев',
                'parent_id' => null,
                'source_tag' => 'ru:Сок яблоко-виноград для детей старше 6-и месяцев',
            ],
            [
                'name' => 'Сок яблочно грушевый',
                'parent_id' => null,
                'source_tag' => 'ru:Сок яблочно-грушевый',
            ],
            [
                'name' => 'Сок яблочный',
                'parent_id' => null,
                'source_tag' => 'ru:Сок яблочный',
            ],
            [
                'name' => 'Сосиски',
                'parent_id' => null,
                'source_tag' => 'ru:Сосиски',
            ],
            [
                'name' => 'Сосиски варёные',
                'parent_id' => null,
                'source_tag' => 'ru:Сосиски варёные',
            ],
            [
                'name' => 'Сосиски и колбаса',
                'parent_id' => null,
                'source_tag' => 'ru:Сосиски и колбаса',
            ],
            [
                'name' => 'Сосиски сливочные',
                'parent_id' => null,
                'source_tag' => 'ru:Сосиски сливочные',
            ],
            [
                'name' => 'Соус майонезный',
                'parent_id' => null,
                'source_tag' => 'ru:Соус майонезный',
            ],
            [
                'name' => 'Соус майонезный «Сырный» ГОСТ 31761 2012',
                'parent_id' => null,
                'source_tag' => 'ru:Соус майонезный «Сырный» ГОСТ 31761-2012',
            ],
            [
                'name' => 'Соус майонезный лёгкий с массовой долей жира 25 %',
                'parent_id' => null,
                'source_tag' => 'ru:Соус майонезный лёгкий с массовой долей жира 25 %',
            ],
            [
                'name' => 'Соус соевый. ТУ 9162 002 93651115 06',
                'parent_id' => null,
                'source_tag' => 'ru:Соус соевый. ТУ 9162-002-93651115-06',
            ],
            [
                'name' => 'Спортивное питание',
                'parent_id' => null,
                'source_tag' => 'ru:Спортивное питание',
            ],
            [
                'name' => 'Справочники',
                'parent_id' => null,
                'source_tag' => 'ru:Справочники',
            ],
            [
                'name' => 'Средства личной гигиены',
                'parent_id' => null,
                'source_tag' => 'ru:Средства личной гигиены',
            ],
            [
                'name' => 'Средство для мытья посуды',
                'parent_id' => null,
                'source_tag' => 'ru:Средство для мытья посуды',
            ],
            [
                'name' => 'Стерилизованное варенье клубничное',
                'parent_id' => null,
                'source_tag' => 'ru:Стерилизованное варенье клубничное',
            ],
            [
                'name' => 'Сублимированный кофе',
                'parent_id' => null,
                'source_tag' => 'ru:Сублимированный кофе',
            ],
            [
                'name' => 'Субпродукты',
                'parent_id' => null,
                'source_tag' => 'ru:Субпродукты',
            ],
            [
                'name' => 'Суп охлажденный',
                'parent_id' => null,
                'source_tag' => 'ru:Суп охлажденный',
            ],
            [
                'name' => 'Сухарики',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом курицы',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики ржаные со вкусом курицы',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом охотничьих колбасок',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики ржаные со вкусом охотничьих колбасок',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом холодца с хреном',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики ржаные со вкусом холодца с хреном',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом чёрной икры',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики ржаные со вкусом чёрной икры',
            ],
            [
                'name' => 'Сухарики ржаные',
                'parent_id' => null,
                'source_tag' => 'ru:Сухарики-ржаные',
            ],
            [
                'name' => 'Сухие завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:Сухие завтраки',
            ],
            [
                'name' => 'Сухие завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:Сухие-завтраки',
            ],
            [
                'name' => 'Сухой завтрак в виде зерновых шариков',
                'parent_id' => null,
                'source_tag' => 'ru:Сухой завтрак в виде зерновых шариков',
            ],
            [
                'name' => 'Сухой яичный белок',
                'parent_id' => null,
                'source_tag' => 'ru:Сухой яичный белок',
            ],
            [
                'name' => 'Сухофрукты',
                'parent_id' => null,
                'source_tag' => 'ru:Сухофрукты',
            ],
            [
                'name' => 'Сушёно вяленая пищевая рыбная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:Сушёно-вяленая пищевая рыбная продукция',
            ],
            [
                'name' => 'Сывороточный протеин',
                'parent_id' => null,
                'source_tag' => 'ru:Сывороточный протеин',
            ],
            [
                'name' => 'Сыр',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр',
            ],
            [
                'name' => 'Сыр Рикотта',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр Рикотта',
            ],
            [
                'name' => 'Сыр в палочках',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр в палочках',
            ],
            [
                'name' => 'Сыр плавленный',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр плавленный',
            ],
            [
                'name' => 'Сыр плавленый',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр плавленый',
            ],
            [
                'name' => 'Сыр творожный',
                'parent_id' => null,
                'source_tag' => 'ru:Сыр творожный',
            ],
            [
                'name' => 'Сырки',
                'parent_id' => null,
                'source_tag' => 'ru:Сырки',
            ],
            [
                'name' => 'Сырники',
                'parent_id' => null,
                'source_tag' => 'ru:Сырники',
            ],
            [
                'name' => 'Сырок',
                'parent_id' => null,
                'source_tag' => 'ru:Сырок',
            ],
            [
                'name' => 'Сырок глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:Сырок глазированный',
            ],
            [
                'name' => 'Сырок творожный',
                'parent_id' => null,
                'source_tag' => 'ru:Сырок творожный',
            ],
            [
                'name' => 'Сырок творожный глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:Сырок творожный глазированный',
            ],
            [
                'name' => 'Сыры плавленые пастообразные шоколадные',
                'parent_id' => null,
                'source_tag' => 'ru:Сыры-плавленые-пастообразные-шоколадные',
            ],
            [
                'name' => 'Сэндвич',
                'parent_id' => null,
                'source_tag' => 'ru:Сэндвич',
            ],
            [
                'name' => 'Сэндвич с курицей',
                'parent_id' => null,
                'source_tag' => 'ru:Сэндвич с курицей',
            ],
            [
                'name' => 'ТУ 10.72.19 567 37676459 2017 Изделия хлебобулочные национальные длительного хранения',
                'parent_id' => null,
                'source_tag' => 'ru:ТУ 10.72.19-567-37676459-2017 Изделия хлебобулочные национальные длительного хранения',
            ],
            [
                'name' => 'Тараллини',
                'parent_id' => null,
                'source_tag' => 'ru:Тараллини',
            ],
            [
                'name' => 'Тархун',
                'parent_id' => null,
                'source_tag' => 'ru:Тархун',
            ],
            [
                'name' => 'Творог 5 %',
                'parent_id' => null,
                'source_tag' => 'ru:Творог 5 %',
            ],
            [
                'name' => 'Творог «мягкий Нежный» обезжиренный',
                'parent_id' => null,
                'source_tag' => 'ru:Творог «мягкий Нежный» обезжиренный',
            ],
            [
                'name' => 'Творог зернёный',
                'parent_id' => null,
                'source_tag' => 'ru:Творог зернёный',
            ],
            [
                'name' => 'Творог мягкий',
                'parent_id' => null,
                'source_tag' => 'ru:Творог мягкий',
            ],
            [
                'name' => 'Творог обезжиренный',
                'parent_id' => null,
                'source_tag' => 'ru:Творог обезжиренный',
            ],
            [
                'name' => 'Творог с клубникой',
                'parent_id' => null,
                'source_tag' => 'ru:Творог с клубникой',
            ],
            [
                'name' => 'Творожная масса',
                'parent_id' => null,
                'source_tag' => 'ru:Творожная-масса',
            ],
            [
                'name' => 'Творожный десерт',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный десерт',
            ],
            [
                'name' => 'Творожный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный продукт',
            ],
            [
                'name' => 'Творожный сыр',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный сыр',
            ],
            [
                'name' => 'Творожный сыр сливочный',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный сыр сливочный',
            ],
            [
                'name' => 'Творожный сыр сливочный с массовой долей жира в сухом веществе не менее 60 %',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный сыр сливочный с массовой долей жира в сухом веществе не менее 60 %',
            ],
            [
                'name' => 'Творожный сыр',
                'parent_id' => null,
                'source_tag' => 'ru:Творожный-сыр',
            ],
            [
                'name' => 'Текстурированный белок',
                'parent_id' => null,
                'source_tag' => 'ru:Текстурированный белок',
            ],
            [
                'name' => 'Томат вяленый',
                'parent_id' => null,
                'source_tag' => 'ru:Томат вяленый',
            ],
            [
                'name' => 'Томатная паста',
                'parent_id' => null,
                'source_tag' => 'ru:Томатная паста',
            ],
            [
                'name' => 'Томаты',
                'parent_id' => null,
                'source_tag' => 'ru:Томаты',
            ],
            [
                'name' => 'Топинг',
                'parent_id' => null,
                'source_tag' => 'ru:Топинг',
            ],
            [
                'name' => 'Торт',
                'parent_id' => null,
                'source_tag' => 'ru:Торт',
            ],
            [
                'name' => 'Трюфель без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Трюфель без сахара',
            ],
            [
                'name' => 'Туалетная бумага',
                'parent_id' => null,
                'source_tag' => 'ru:Туалетная бумага',
            ],
            [
                'name' => 'Туалетное мыло с экстрактом оливы и увлажняющим молочком',
                'parent_id' => null,
                'source_tag' => 'ru:Туалетное мыло с экстрактом оливы и увлажняющим молочком',
            ],
            [
                'name' => 'Тыквенные семечки',
                'parent_id' => null,
                'source_tag' => 'ru:Тыквенные семечки',
            ],
            [
                'name' => 'Уксус натуральный яблочный',
                'parent_id' => null,
                'source_tag' => 'ru:Уксус натуральный яблочный',
            ],
            [
                'name' => 'Уход за полостью рта',
                'parent_id' => null,
                'source_tag' => 'ru:Уход-за-полостью-рта',
            ],
            [
                'name' => 'Фасоль консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:Фасоль консервированная',
            ],
            [
                'name' => 'Фастфуд',
                'parent_id' => null,
                'source_tag' => 'ru:Фастфуд',
            ],
            [
                'name' => 'Филе трески с картофелем',
                'parent_id' => null,
                'source_tag' => 'ru:Филе трески с картофелем',
            ],
            [
                'name' => 'Французскийкрекеры с кунжутом выпекается в печи',
                'parent_id' => null,
                'source_tag' => 'ru:Французскийкрекеры с кунжутом выпекается в печи',
            ],
            [
                'name' => 'Фруктовая конфета',
                'parent_id' => null,
                'source_tag' => 'ru:Фруктовая конфета',
            ],
            [
                'name' => 'Фруктовое пюре',
                'parent_id' => null,
                'source_tag' => 'ru:Фруктовое-пюре',
            ],
            [
                'name' => 'Фруктовые консервы',
                'parent_id' => null,
                'source_tag' => 'ru:Фруктовые консервы',
            ],
            [
                'name' => 'Фруктовые соки и нектары',
                'parent_id' => null,
                'source_tag' => 'ru:Фруктовые соки и нектары',
            ],
            [
                'name' => 'Фруктовый лёд',
                'parent_id' => null,
                'source_tag' => 'ru:Фруктовый лёд',
            ],
            [
                'name' => 'Хинкали',
                'parent_id' => null,
                'source_tag' => 'ru:Хинкали',
            ],
            [
                'name' => 'Хлеб Дарницкий формовой в упаковке (нарезанная часть изделия); ГОСТ 26983 2015',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб Дарницкий формовой в упаковке (нарезанная часть изделия); ГОСТ 26983-2015',
            ],
            [
                'name' => 'Хлеб бородинский',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб бородинский',
            ],
            [
                'name' => 'Хлеб бородинский в упаковке (нарезанная часть изделия)',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб бородинский в упаковке (нарезанная часть изделия)',
            ],
            [
                'name' => 'Хлеб бородинский заварной с кориандром',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб бородинский заварной с кориандром',
            ],
            [
                'name' => 'Хлеб бородинский формовой в упаковке (нарезанная часть изделия)',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб бородинский формовой в упаковке (нарезанная часть изделия)',
            ],
            [
                'name' => 'Хлеб зерновой',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб зерновой',
            ],
            [
                'name' => 'Хлеб зерновой формовой',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб зерновой формовой',
            ],
            [
                'name' => 'Хлеб из пшеничной муки',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб из пшеничной муки',
            ],
            [
                'name' => 'Хлеб пшенично ржаной по ГОСТ 2077 84',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб пшенично-ржаной по ГОСТ 2077-84',
            ],
            [
                'name' => 'Хлеб тостовый',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб тостовый',
            ],
            [
                'name' => 'Хлеб пшеничный',
                'parent_id' => null,
                'source_tag' => 'ru:Хлеб-пшеничный',
            ],
            [
                'name' => 'Хлебобулочные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебобулочные изделия',
            ],
            [
                'name' => 'Хлебобулочные изделия длительного хранения',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебобулочные изделия длительного хранения',
            ],
            [
                'name' => 'Хлебцы',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы',
            ],
            [
                'name' => 'Хлебцы гречневые запеченые вкусвилл',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы гречневые запеченые вкусвилл',
            ],
            [
                'name' => 'Хлебцы рисовые',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы рисовые',
            ],
            [
                'name' => 'Хлебцы хрустящие',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы хрустящие',
            ],
            [
                'name' => 'Хлебцы хрустящие без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы хрустящие без сахара',
            ],
            [
                'name' => 'Хлебцы хрустящие сладкие',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы хрустящие сладкие',
            ],
            [
                'name' => 'Хлебцы хрустящие сладкие без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:Хлебцы хрустящие сладкие без сахара',
            ],
            [
                'name' => 'Хлопья 5 злаков',
                'parent_id' => null,
                'source_tag' => 'ru:Хлопья 5 злаков',
            ],
            [
                'name' => 'Хлопья овсяные «Геркулес»',
                'parent_id' => null,
                'source_tag' => 'ru:Хлопья овсяные «Геркулес»',
            ],
            [
                'name' => 'Хлопья овсяные «Геркулес» быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:Хлопья овсяные «Геркулес» быстрого приготовления',
            ],
            [
                'name' => 'Хлопья овсяные из целой крупы',
                'parent_id' => null,
                'source_tag' => 'ru:Хлопья овсяные из целой крупы',
            ],
            [
                'name' => 'Хозтовары',
                'parent_id' => null,
                'source_tag' => 'ru:Хозтовары',
            ],
            [
                'name' => 'Холодный чай',
                'parent_id' => null,
                'source_tag' => 'ru:Холодный чай',
            ],
            [
                'name' => 'Хумус',
                'parent_id' => null,
                'source_tag' => 'ru:Хумус',
            ],
            [
                'name' => 'Цейлонский',
                'parent_id' => null,
                'source_tag' => 'ru:Цейлонский',
            ],
            [
                'name' => 'Цельное сгущенное молоко с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:Цельное сгущенное молоко с сахаром',
            ],
            [
                'name' => 'Цельное сгущенное молоко с сахаром; массовая доля жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:Цельное сгущенное молоко с сахаром; массовая доля жира 8',
            ],
            [
                'name' => 'Цикорий',
                'parent_id' => null,
                'source_tag' => 'ru:Цикорий',
            ],
            [
                'name' => 'Цикорий натуральный растворимый сублимированный',
                'parent_id' => null,
                'source_tag' => 'ru:Цикорий натуральный растворимый сублимированный',
            ],
            [
                'name' => 'Цикорий отборный',
                'parent_id' => null,
                'source_tag' => 'ru:Цикорий отборный',
            ],
            [
                'name' => 'Цикорий растворимый гранулированный классический',
                'parent_id' => null,
                'source_tag' => 'ru:Цикорий растворимый гранулированный классический',
            ],
            [
                'name' => 'Цифровые фоторамки',
                'parent_id' => null,
                'source_tag' => 'ru:Цифровые фоторамки',
            ],
            [
                'name' => 'Чай чёрный байховый',
                'parent_id' => null,
                'source_tag' => 'ru:Чай чёрный байховый',
            ],
            [
                'name' => 'Чай чёрный байховый с ягодами и ароматом малины в пакетиках для разовой заварки',
                'parent_id' => null,
                'source_tag' => 'ru:Чай чёрный байховый с ягодами и ароматом малины в пакетиках для разовой заварки',
            ],
            [
                'name' => 'Чай листовой',
                'parent_id' => null,
                'source_tag' => 'ru:Чай-листовой',
            ],
            [
                'name' => 'Чебурек замороженный',
                'parent_id' => null,
                'source_tag' => 'ru:Чебурек замороженный',
            ],
            [
                'name' => 'Чебуреки',
                'parent_id' => null,
                'source_tag' => 'ru:Чебуреки',
            ],
            [
                'name' => 'Чечевица красная',
                'parent_id' => null,
                'source_tag' => 'ru:Чечевица красная',
            ],
            [
                'name' => 'Чипсы «Доктор Дизель»',
                'parent_id' => null,
                'source_tag' => 'ru:Чипсы dr. Diesel',
            ],
            [
                'name' => 'Чипсы Нори',
                'parent_id' => null,
                'source_tag' => 'ru:Чипсы Нори',
            ],
            [
                'name' => 'Чипсы картофельные',
                'parent_id' => null,
                'source_tag' => 'ru:Чипсы картофельные',
            ],
            [
                'name' => 'Чипсы со вкусом бекона',
                'parent_id' => null,
                'source_tag' => 'ru:Чипсы со вкусом бекона',
            ],
            [
                'name' => 'Чистейшая вода озера Байкал с глубины 430 метров.',
                'parent_id' => null,
                'source_tag' => 'ru:Чистейшая вода озера Байкал с глубины 430 метров.',
            ],
            [
                'name' => 'Шампиньоны замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:Шампиньоны замороженные',
            ],
            [
                'name' => 'Шаурма',
                'parent_id' => null,
                'source_tag' => 'ru:Шаурма',
            ],
            [
                'name' => 'Шоколад молочный и белый пористый',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколад молочный и белый пористый',
            ],
            [
                'name' => 'Шоколад молочный с начинкой со вкусом ванили и кусочками печенья',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколад молочный с начинкой со вкусом ванили и кусочками печенья',
            ],
            [
                'name' => 'Шоколад молочный с фундуком и изюмом',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколад молочный с фундуком и изюмом',
            ],
            [
                'name' => 'Шоколад особый',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколад особый',
            ],
            [
                'name' => 'Шоколад тёмный',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколад тёмный',
            ],
            [
                'name' => 'Шоколадная паста',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколадная паста',
            ],
            [
                'name' => 'Шоколадная плитка с миндалём и вафлями дроблёными',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколадная плитка с миндалём и вафлями дроблёными',
            ],
            [
                'name' => 'Шоколадный батончик',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколадный батончик',
            ],
            [
                'name' => 'Шоколадный батончик «Сникерс Лесной орех» с жареным арахисом',
                'parent_id' => null,
                'source_tag' => 'ru:Шоколадный батончик &quot;SNIKERS&quot; &quot;Лесной орех&quot; с жаренымарахисом',
            ],
            [
                'name' => 'Шпроты в масле из салаки',
                'parent_id' => null,
                'source_tag' => 'ru:Шпроты в масле из салаки',
            ],
            [
                'name' => 'Энергетик',
                'parent_id' => null,
                'source_tag' => 'ru:Энергетик',
            ],
            [
                'name' => 'Яблочная пастила',
                'parent_id' => null,
                'source_tag' => 'ru:Яблочная пастила',
            ],
            [
                'name' => 'Яблочно черносмородиновый сок',
                'parent_id' => null,
                'source_tag' => 'ru:Яблочно-черносмородиновый сок',
            ],
            [
                'name' => 'Яблочный уксус',
                'parent_id' => null,
                'source_tag' => 'ru:Яблочный уксус',
            ],
            [
                'name' => 'Яблочный сок восстановленный осветленный для питания детей с 3 х лет',
                'parent_id' => null,
                'source_tag' => 'ru:Яблочный-сок-восстановленный-осветленный-для-питания-детей-с-3-х-лет',
            ],
            [
                'name' => 'Ява',
                'parent_id' => null,
                'source_tag' => 'ru:Ява',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые отборные по ГОСТ 31654 2012',
                'parent_id' => null,
                'source_tag' => 'ru:Яйца куриные пищевые столовые отборные по ГОСТ 31654-2012',
            ],
            [
                'name' => 'Яйцо куриное отборное',
                'parent_id' => null,
                'source_tag' => 'ru:Яйцо куриное отборное',
            ],
            [
                'name' => 'Ячневая крупа',
                'parent_id' => null,
                'source_tag' => 'ru:Ячневая крупа',
            ],
            [
                'name' => 'Аджика',
                'parent_id' => null,
                'source_tag' => 'ru:аджика',
            ],
            [
                'name' => 'Алкоголь',
                'parent_id' => null,
                'source_tag' => 'ru:алкоголь',
            ],
            [
                'name' => 'Алтайский мёд',
                'parent_id' => null,
                'source_tag' => 'ru:алтайский-мёд',
            ],
            [
                'name' => 'Алтайский мёд разнотравье',
                'parent_id' => null,
                'source_tag' => 'ru:алтайский-мёд-разнотравье',
            ],
            [
                'name' => 'Ананасы кольца в сиропе фрукты очищенные консервированные',
                'parent_id' => null,
                'source_tag' => 'ru:ананасы-кольца-в-сиропе-фрукты-очищенные-консервированные',
            ],
            [
                'name' => 'Ананасы консервированные',
                'parent_id' => null,
                'source_tag' => 'ru:ананасы-консервированные',
            ],
            [
                'name' => 'Ананасы кусочки в легком сиропе консервы пастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:ананасы-кусочки-в-легком-сиропе-консервы-пастеризованные',
            ],
            [
                'name' => 'Анона',
                'parent_id' => null,
                'source_tag' => 'ru:анона',
            ],
            [
                'name' => 'Анчоус европейский неразделанный обжаренный в масле',
                'parent_id' => null,
                'source_tag' => 'ru:анчоус-европейский-неразделанный-обжаренный-в-масле',
            ],
            [
                'name' => 'Аоалал',
                'parent_id' => null,
                'source_tag' => 'ru:аоалал',
            ],
            [
                'name' => 'Аппетаизеры',
                'parent_id' => null,
                'source_tag' => 'ru:аппетаизеры',
            ],
            [
                'name' => 'Арахис в сахарной глазури',
                'parent_id' => null,
                'source_tag' => 'ru:арахис-в-сахарной-глазури',
            ],
            [
                'name' => 'Арахисовая паста кремовая',
                'parent_id' => null,
                'source_tag' => 'ru:арахисовая-паста-кремовая',
            ],
            [
                'name' => 'Арахисовая паста мягкая',
                'parent_id' => null,
                'source_tag' => 'ru:арахисовая-паста-мягкая',
            ],
            [
                'name' => 'Арахисовая смесь с фруктами',
                'parent_id' => null,
                'source_tag' => 'ru:арахисовая-смесь-с-фруктами',
            ],
            [
                'name' => 'Ароматизатор ванилин гост 16599',
                'parent_id' => null,
                'source_tag' => 'ru:ароматизатор-ванилин-гост-16599',
            ],
            [
                'name' => 'Ароматизатор пищевой',
                'parent_id' => null,
                'source_tag' => 'ru:ароматизатор-пищевой',
            ],
            [
                'name' => 'Артезианская вода',
                'parent_id' => null,
                'source_tag' => 'ru:артезианская-вода',
            ],
            [
                'name' => 'Атлантическая сельдь крупная жирная специального посола',
                'parent_id' => null,
                'source_tag' => 'ru:атлантическая-сельдь-крупная-жирная-специального-посола',
            ],
            [
                'name' => 'Ацидофилин',
                'parent_id' => null,
                'source_tag' => 'ru:ацидофилин',
            ],
            [
                'name' => 'Ацидофилин термостатный',
                'parent_id' => null,
                'source_tag' => 'ru:ацидофилин-термостатный',
            ],
            [
                'name' => 'Баггетсы',
                'parent_id' => null,
                'source_tag' => 'ru:баггетсы',
            ],
            [
                'name' => 'Баклажаны по сычуаньски',
                'parent_id' => null,
                'source_tag' => 'ru:баклажаны-по-сычуаньски',
            ],
            [
                'name' => 'Балык свиной с к',
                'parent_id' => null,
                'source_tag' => 'ru:балык-свиной-с-к',
            ],
            [
                'name' => 'Бальзам гост 7190 93',
                'parent_id' => null,
                'source_tag' => 'ru:бальзам-гост-7190-93',
            ],
            [
                'name' => 'Бальзамы',
                'parent_id' => null,
                'source_tag' => 'ru:бальзамы',
            ],
            [
                'name' => 'Батон',
                'parent_id' => null,
                'source_tag' => 'ru:батон',
            ],
            [
                'name' => 'Батон белого хлеба',
                'parent_id' => null,
                'source_tag' => 'ru:батон-белого-хлеба',
            ],
            [
                'name' => 'Батон восточный',
                'parent_id' => null,
                'source_tag' => 'ru:батон-восточный',
            ],
            [
                'name' => 'Батон из пшеничной муки высшего сорта с пшеничными отрубями нарезанный упакованный изделие булочное',
                'parent_id' => null,
                'source_tag' => 'ru:батон-из-пшеничной-муки-высшего-сорта-с-пшеничными-отрубями-нарезанный-упакованный-изделие-булочное',
            ],
            [
                'name' => 'Батон нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Батон нарезной',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной',
            ],
            [
                'name' => 'Батон нарезной в нарезке',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-в-нарезке',
            ],
            [
                'name' => 'Батон нарезной в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-в-упаковке',
            ],
            [
                'name' => 'Батон нарезной из муки высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-из-муки-высшего-сорта',
            ],
            [
                'name' => 'Батон нарезной из пшеничной муки высшего сорта в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-из-пшеничной-муки-высшего-сорта-в-упаковке',
            ],
            [
                'name' => 'Батон нарезной классика из пшеничной муки высшего сорта упакованный',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-классика-из-пшеничной-муки-высшего-сорта-упакованный',
            ],
            [
                'name' => 'Батон нарезной нарезанный из муки высшего сорта гост 27844 88',
                'parent_id' => null,
                'source_tag' => 'ru:батон-нарезной-нарезанный-из-муки-высшего-сорта-гост-27844-88',
            ],
            [
                'name' => 'Батон обеденный нарезной высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:батон-обеденный-нарезной-высший-сорт',
            ],
            [
                'name' => 'Батон отрубной с семенами льна нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:батон-отрубной-с-семенами-льна-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Батон подмосковный',
                'parent_id' => null,
                'source_tag' => 'ru:батон-подмосковный',
            ],
            [
                'name' => 'Батончик',
                'parent_id' => null,
                'source_tag' => 'ru:батончик',
            ],
            [
                'name' => 'Батончик «Байт» с лесным орехом и шоколадом',
                'parent_id' => null,
                'source_tag' => 'ru:батончик-bite-лесной-орех-шоколад',
            ],
            [
                'name' => 'Батончик мюсли',
                'parent_id' => null,
                'source_tag' => 'ru:батончик-мюсли',
            ],
            [
                'name' => 'Батончик низкоуглеводный',
                'parent_id' => null,
                'source_tag' => 'ru:батончик-низкоуглеводный',
            ],
            [
                'name' => 'Батончики протеиновые',
                'parent_id' => null,
                'source_tag' => 'ru:батончики-протеиновые',
            ],
            [
                'name' => 'Батоны нарезные нарезанные в упаковке высший сорт гост 27844 88',
                'parent_id' => null,
                'source_tag' => 'ru:батоны-нарезные-нарезанные-в-упаковке-высший-сорт-гост-27844-88',
            ],
            [
                'name' => 'Бедро куриное',
                'parent_id' => null,
                'source_tag' => 'ru:бедро-куриное',
            ],
            [
                'name' => 'Без глютена',
                'parent_id' => null,
                'source_tag' => 'ru:без глютена',
            ],
            [
                'name' => 'Без добавления сахара',
                'parent_id' => null,
                'source_tag' => 'ru:без-добавления-сахара',
            ],
            [
                'name' => 'Без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:без-сахара',
            ],
            [
                'name' => 'Безалкогольное пиво',
                'parent_id' => null,
                'source_tag' => 'ru:безалкогольное-пиво',
            ],
            [
                'name' => 'Безалкогольный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:безалкогольный-напиток',
            ],
            [
                'name' => 'Бездрожжевое слоёное тесто',
                'parent_id' => null,
                'source_tag' => 'ru:бездрожжевое-слоёное-тесто',
            ],
            [
                'name' => 'Беляши',
                'parent_id' => null,
                'source_tag' => 'ru:беляши',
            ],
            [
                'name' => 'Берёзовый сок',
                'parent_id' => null,
                'source_tag' => 'ru:берёзовый-сок',
            ],
            [
                'name' => 'Беспроводные наушники',
                'parent_id' => null,
                'source_tag' => 'ru:беспроводные-наушники',
            ],
            [
                'name' => 'Билет',
                'parent_id' => null,
                'source_tag' => 'ru:билет',
            ],
            [
                'name' => 'Биойогурт',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурт',
            ],
            [
                'name' => 'Термостатный биойогурт с бифидобактериями «Актирегулярис» жирностью 3 %',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурт-термостатный-обогащенный-бифидобактериями-actiregularis-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Биойогурт фруктово-ягодный',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурт-фруктово-ягодный',
            ],
            [
                'name' => 'Биойогурт фруктово ягодный 2',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурт-фруктово-ягодный-2',
            ],
            [
                'name' => 'Биойогурт фруктово ягодный с массовой долей жира 2 северные ягоды гост 31981 2013',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурт-фруктово-ягодный-с-массовой-долей-жира-2-северные-ягоды-гост-31981-2013',
            ],
            [
                'name' => 'Биойогурты с киви и мюсли',
                'parent_id' => null,
                'source_tag' => 'ru:биойогурты-с-киви-и-мюсли',
            ],
            [
                'name' => 'Биокефир',
                'parent_id' => null,
                'source_tag' => 'ru:биокефир',
            ],
            [
                'name' => 'Биопродукт кисломолочный кефирный обогащённый бифидобактериями; массовая доля жира 1 %',
                'parent_id' => null,
                'source_tag' => 'ru:биопродукт-кисломолочный-кефирный-обогащённый-бифидобактериями;-массовая-доля-жира-1 %',
            ],
            [
                'name' => 'Биохлеб',
                'parent_id' => null,
                'source_tag' => 'ru:биохлеб',
            ],
            [
                'name' => 'Бисквит протеиновый',
                'parent_id' => null,
                'source_tag' => 'ru:бисквит-протеиновый',
            ],
            [
                'name' => 'Бисквитный торт',
                'parent_id' => null,
                'source_tag' => 'ru:бисквитный-торт',
            ],
            [
                'name' => 'Биточки со свининой и пряностями',
                'parent_id' => null,
                'source_tag' => 'ru:биточки-со-свининой-и-пряностями',
            ],
            [
                'name' => 'Блинчики фаршированные быстрозамороженные с клубникой',
                'parent_id' => null,
                'source_tag' => 'ru:блинчики-фаршированные-быстрозамороженные-с-клубникой',
            ],
            [
                'name' => 'Блины с ветчиной и сыром',
                'parent_id' => null,
                'source_tag' => 'ru:блины-с-ветчиной-и-сыром',
            ],
            [
                'name' => 'Бородинские хлебцы',
                'parent_id' => null,
                'source_tag' => 'ru:бородинские-хлебцы',
            ],
            [
                'name' => 'Бородинский хлеб',
                'parent_id' => null,
                'source_tag' => 'ru:бородинский-хлеб',
            ],
            [
                'name' => 'Брой',
                'parent_id' => null,
                'source_tag' => 'ru:брой',
            ],
            [
                'name' => 'Брусники и морошки',
                'parent_id' => null,
                'source_tag' => 'ru:брусники-и-морошки',
            ],
            [
                'name' => 'Брынзовый сыр',
                'parent_id' => null,
                'source_tag' => 'ru:брынзовый-сыр',
            ],
            [
                'name' => 'Булка',
                'parent_id' => null,
                'source_tag' => 'ru:булка',
            ],
            [
                'name' => 'Булки',
                'parent_id' => null,
                'source_tag' => 'ru:булки',
            ],
            [
                'name' => 'Булочки',
                'parent_id' => null,
                'source_tag' => 'ru:булочки',
            ],
            [
                'name' => 'Булочное изделие',
                'parent_id' => null,
                'source_tag' => 'ru:булочное-изделие',
            ],
            [
                'name' => 'Булочные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:булочные-изделия',
            ],
            [
                'name' => 'Бульон сухой со вкусом курицы',
                'parent_id' => null,
                'source_tag' => 'ru:бульон-сухой-со-вкусом-курицы',
            ],
            [
                'name' => 'Бульонные кубики бульон с курицей обогащенный железом брикетированный',
                'parent_id' => null,
                'source_tag' => 'ru:бульонные-кубики-бульон-с-курицей-обогащенный-железом-брикетированный',
            ],
            [
                'name' => 'Бульонные кубики куриные',
                'parent_id' => null,
                'source_tag' => 'ru:бульонные-кубики-куриные',
            ],
            [
                'name' => 'Буритос',
                'parent_id' => null,
                'source_tag' => 'ru:буритос',
            ],
            [
                'name' => 'Быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:быстрого-приготовления',
            ],
            [
                'name' => 'Бычки',
                'parent_id' => null,
                'source_tag' => 'ru:бычки',
            ],
            [
                'name' => 'Бычки в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:бычки-в-томатном-соусе',
            ],
            [
                'name' => 'Бычки консервированные',
                'parent_id' => null,
                'source_tag' => 'ru:бычки-консервированные',
            ],
            [
                'name' => 'Бычки консервированные в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:бычки-консервированные-в-томатном-соусе',
            ],
            [
                'name' => 'В с',
                'parent_id' => null,
                'source_tag' => 'ru:в-с',
            ],
            [
                'name' => 'Ванилин',
                'parent_id' => null,
                'source_tag' => 'ru:ванилин',
            ],
            [
                'name' => 'Ванилин кристаллический',
                'parent_id' => null,
                'source_tag' => 'ru:ванилин-кристаллический',
            ],
            [
                'name' => 'Ванильное мороженое с заменителем молочного жира в вафельном стаканчике',
                'parent_id' => null,
                'source_tag' => 'ru:ванильное-мороженое-с-заменителем-молочного-жира-в-вафельном-стаканчике',
            ],
            [
                'name' => 'Варенец',
                'parent_id' => null,
                'source_tag' => 'ru:варенец',
            ],
            [
                'name' => 'Варенец термостатный',
                'parent_id' => null,
                'source_tag' => 'ru:варенец-термостатный',
            ],
            [
                'name' => 'Варенец термостатный 2',
                'parent_id' => null,
                'source_tag' => 'ru:варенец-термостатный-2',
            ],
            [
                'name' => 'Вареники',
                'parent_id' => null,
                'source_tag' => 'ru:вареники',
            ],
            [
                'name' => 'Вареники с картофелем и грибами',
                'parent_id' => null,
                'source_tag' => 'ru:вареники-с-картофелем-и-грибами',
            ],
            [
                'name' => 'Вареники с картофельным пюре вв',
                'parent_id' => null,
                'source_tag' => 'ru:вареники-с-картофельным-пюре-вв',
            ],
            [
                'name' => 'Вареники с картошкой и грибами',
                'parent_id' => null,
                'source_tag' => 'ru:вареники-с-картошкой-и-грибами',
            ],
            [
                'name' => 'Вареное колбасное изделие мясной продукт сосиски венские к о термо шт 400г',
                'parent_id' => null,
                'source_tag' => 'ru:вареное-колбасное-изделие-мясной-продукт-сосиски-венские-к-о-термо-шт-400г',
            ],
            [
                'name' => 'Варенье',
                'parent_id' => null,
                'source_tag' => 'ru:варенье',
            ],
            [
                'name' => 'Варенье абрикосовое',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-абрикосовое',
            ],
            [
                'name' => 'Варенье бруснично апельсиновое',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-бруснично-апельсиновое',
            ],
            [
                'name' => 'Варенье бруснично апельсиновое домашнее стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-бруснично-апельсиновое-домашнее-стерилизованное',
            ],
            [
                'name' => 'Варенье из белой черешни',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-белой-черешни',
            ],
            [
                'name' => 'Варенье из белой черешни стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-белой-черешни-стерилизованное',
            ],
            [
                'name' => 'Варенье из грецких орехов',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-грецких-орехов',
            ],
            [
                'name' => 'Варенье из грецких орехов высшего сорта стерилизованное гост 7061 88',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-грецких-орехов-высшего-сорта-стерилизованное-гост-7061-88',
            ],
            [
                'name' => 'Варенье из грецкого ореха',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-грецкого-ореха',
            ],
            [
                'name' => 'Варенье из грецкого ореха стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-грецкого-ореха-стерилизованное',
            ],
            [
                'name' => 'Варенье из клубники',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-из-клубники',
            ],
            [
                'name' => 'Варенье инжирное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-инжирное',
            ],
            [
                'name' => 'Варенье инжирное стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-инжирное-стерилизованное',
            ],
            [
                'name' => 'Варенье клубничное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-клубничное',
            ],
            [
                'name' => 'Варенье клюквенное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-клюквенное',
            ],
            [
                'name' => 'Варенье клюквенное стерилизованное высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-клюквенное-стерилизованное-высший-сорт',
            ],
            [
                'name' => 'Варенье клюквенное стерилизованное сорт высший',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-клюквенное-стерилизованное-сорт-высший',
            ],
            [
                'name' => 'Варенье малиновое',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-малиновое',
            ],
            [
                'name' => 'Варенье по домашнему из малины стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-по-домашнему-из-малины-стерилизованное',
            ],
            [
                'name' => 'Варенье черничное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-черничное',
            ],
            [
                'name' => 'Варенье черничное стерилизованное',
                'parent_id' => null,
                'source_tag' => 'ru:варенье-черничное-стерилизованное',
            ],
            [
                'name' => 'Вафельная конфета',
                'parent_id' => null,
                'source_tag' => 'ru:вафельная-конфета',
            ],
            [
                'name' => 'Вафли мягкие',
                'parent_id' => null,
                'source_tag' => 'ru:вафли-мягкие',
            ],
            [
                'name' => 'Вафли с жировой начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:вафли-с-жировой-начинкой',
            ],
            [
                'name' => 'Вафли с шоколадной начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:вафли-с-шоколадной-начинкой',
            ],
            [
                'name' => 'Веган',
                'parent_id' => null,
                'source_tag' => 'ru:веган',
            ],
            [
                'name' => 'Венские вафли со взбитыми сливками и вишней',
                'parent_id' => null,
                'source_tag' => 'ru:венские-вафли-со-взбитыми-сливками-и-вишней',
            ],
            [
                'name' => 'Венские сосиски',
                'parent_id' => null,
                'source_tag' => 'ru:венские-сосиски',
            ],
            [
                'name' => 'Вермишель',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель',
            ],
            [
                'name' => 'Вермишель быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель-быстрого-приготовления',
            ],
            [
                'name' => 'Вермишель длинная из пшеничной хлебопекарной муки высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель-длинная-из-пшеничной-хлебопекарной-муки-высшего-сорта',
            ],
            [
                'name' => 'Вермишель изделия макаронные группа в высший сорт гост р 51865',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель-изделия-макаронные-группа-в-высший-сорт-гост-р-51865',
            ],
            [
                'name' => 'Вермишель короткая группы в высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель-короткая-группы-в-высшего-сорта',
            ],
            [
                'name' => 'Вермишель короткая изготовленная из пшеничной хлебопекарной муки высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:вермишель-короткая-изготовленная-из-пшеничной-хлебопекарной-муки-высшего-сорта',
            ],
            [
                'name' => 'Ветчина варёная',
                'parent_id' => null,
                'source_tag' => 'ru:ветчина-варёная',
            ],
            [
                'name' => 'Ветчина варёная охлаждённая',
                'parent_id' => null,
                'source_tag' => 'ru:ветчина-варёная-охлаждённая',
            ],
            [
                'name' => 'Вино белое столовое полусладкое',
                'parent_id' => null,
                'source_tag' => 'ru:вино-белое-столовое-полусладкое',
            ],
            [
                'name' => 'Вино сортовое белое полусладкое',
                'parent_id' => null,
                'source_tag' => 'ru:вино-сортовое-белое-полусладкое',
            ],
            [
                'name' => 'Вино столовое белое полусладкое',
                'parent_id' => null,
                'source_tag' => 'ru:вино-столовое-белое-полусладкое',
            ],
            [
                'name' => 'Вино столовое белое полусладкое белые цветы',
                'parent_id' => null,
                'source_tag' => 'ru:вино-столовое-белое-полусладкое-белые-цветы',
            ],
            [
                'name' => 'Вино столовое полусладкое белое',
                'parent_id' => null,
                'source_tag' => 'ru:вино-столовое-полусладкое-белое',
            ],
            [
                'name' => 'Вино столовое полусладкое красное',
                'parent_id' => null,
                'source_tag' => 'ru:вино-столовое-полусладкое-красное',
            ],
            [
                'name' => 'Вино столовое сладкое красное',
                'parent_id' => null,
                'source_tag' => 'ru:вино-столовое-сладкое-красное',
            ],
            [
                'name' => 'Вино сухое красное',
                'parent_id' => null,
                'source_tag' => 'ru:вино-сухое-красное',
            ],
            [
                'name' => 'Вишнёвый сок',
                'parent_id' => null,
                'source_tag' => 'ru:вишнёвый-сок',
            ],
            [
                'name' => 'Вкусно полезно',
                'parent_id' => null,
                'source_tag' => 'ru:вкусно-полезно',
            ],
            [
                'name' => 'Вода минеральная питьевая лечебно столовая газированная природная',
                'parent_id' => null,
                'source_tag' => 'ru:вода-минеральная-питьевая-лечебно-столовая-газированная-природная',
            ],
            [
                'name' => 'Вода минеральная питьевая природная лечебно столовая',
                'parent_id' => null,
                'source_tag' => 'ru:вода-минеральная-питьевая-природная-лечебно-столовая',
            ],
            [
                'name' => 'Вода очищенная артезианская',
                'parent_id' => null,
                'source_tag' => 'ru:вода-очищенная-артезианская',
            ],
            [
                'name' => 'Вода питьевая газированная',
                'parent_id' => null,
                'source_tag' => 'ru:вода-питьевая-газированная',
            ],
            [
                'name' => 'Вода питьевая газированная первой категории',
                'parent_id' => null,
                'source_tag' => 'ru:вода-питьевая-газированная-первой-категории',
            ],
            [
                'name' => 'Вода питьевая негазированная',
                'parent_id' => null,
                'source_tag' => 'ru:вода-питьевая-негазированная',
            ],
            [
                'name' => 'Вода питьевая первой категории негазированная',
                'parent_id' => null,
                'source_tag' => 'ru:вода-питьевая-первой-категории-негазированная',
            ],
            [
                'name' => 'Водки особые',
                'parent_id' => null,
                'source_tag' => 'ru:водки-особые',
            ],
            [
                'name' => 'Восстановленные соки',
                'parent_id' => null,
                'source_tag' => 'ru:восстановленные-соки',
            ],
            [
                'name' => 'Восточные сладости',
                'parent_id' => null,
                'source_tag' => 'ru:восточные-сладости',
            ],
            [
                'name' => 'Восточные сладости мучные',
                'parent_id' => null,
                'source_tag' => 'ru:восточные-сладости-мучные',
            ],
            [
                'name' => 'Восточные сладости типа карамели козинак подсолнечный',
                'parent_id' => null,
                'source_tag' => 'ru:восточные-сладости-типа-карамели-козинак-подсолнечный',
            ],
            [
                'name' => 'Восточные сладости типа мягких конфет',
                'parent_id' => null,
                'source_tag' => 'ru:восточные-сладости-типа-мягких-конфет',
            ],
            [
                'name' => 'Выпечка',
                'parent_id' => null,
                'source_tag' => 'ru:выпечка',
            ],
            [
                'name' => 'Вяленая курица',
                'parent_id' => null,
                'source_tag' => 'ru:вяленая-курица',
            ],
            [
                'name' => 'Вяленые томаты',
                'parent_id' => null,
                'source_tag' => 'ru:вяленые-томаты',
            ],
            [
                'name' => 'Газированные напитки с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:газированные-напитки-с-сахаром',
            ],
            [
                'name' => 'Газировка',
                'parent_id' => null,
                'source_tag' => 'ru:газировка',
            ],
            [
                'name' => 'Газировки',
                'parent_id' => null,
                'source_tag' => 'ru:газировки',
            ],
            [
                'name' => 'Галеты',
                'parent_id' => null,
                'source_tag' => 'ru:галеты',
            ],
            [
                'name' => 'Гарниры',
                'parent_id' => null,
                'source_tag' => 'ru:гарниры',
            ],
            [
                'name' => 'Гатыг',
                'parent_id' => null,
                'source_tag' => 'ru:гатыг',
            ],
            [
                'name' => 'Гвоздика целая',
                'parent_id' => null,
                'source_tag' => 'ru:гвоздика-целая',
            ],
            [
                'name' => 'Гггг',
                'parent_id' => null,
                'source_tag' => 'ru:гггг',
            ],
            [
                'name' => 'Гематоген',
                'parent_id' => null,
                'source_tag' => 'ru:гематоген',
            ],
            [
                'name' => 'Геркулес',
                'parent_id' => null,
                'source_tag' => 'ru:геркулес',
            ],
            [
                'name' => 'Геркулес классический',
                'parent_id' => null,
                'source_tag' => 'ru:геркулес-классический',
            ],
            [
                'name' => 'Главсуп',
                'parent_id' => null,
                'source_tag' => 'ru:главсуп',
            ],
            [
                'name' => 'Глазированные конфеты',
                'parent_id' => null,
                'source_tag' => 'ru:глазированные-конфеты',
            ],
            [
                'name' => 'Глазированный творожный сырок',
                'parent_id' => null,
                'source_tag' => 'ru:глазированный-творожный-сырок',
            ],
            [
                'name' => 'Глазурь шоколадная',
                'parent_id' => null,
                'source_tag' => 'ru:глазурь-шоколадная',
            ],
            [
                'name' => 'Говядина с сердцем',
                'parent_id' => null,
                'source_tag' => 'ru:говядина-с-сердцем',
            ],
            [
                'name' => 'Говядина с языком',
                'parent_id' => null,
                'source_tag' => 'ru:говядина-с-языком',
            ],
            [
                'name' => 'Говядина тушеная',
                'parent_id' => null,
                'source_tag' => 'ru:говядина-тушеная',
            ],
            [
                'name' => 'Говядина тушёная',
                'parent_id' => null,
                'source_tag' => 'ru:говядина-тушёная',
            ],
            [
                'name' => 'Горбуша дальневосточная натуральная консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:горбуша-дальневосточная-натуральная-консервированная',
            ],
            [
                'name' => 'Горбуша филе ломтики слабосолёные',
                'parent_id' => null,
                'source_tag' => 'ru:горбуша-филе-ломтики-слабосолёные',
            ],
            [
                'name' => 'Горох',
                'parent_id' => null,
                'source_tag' => 'ru:горох',
            ],
            [
                'name' => 'Горох колотый шлифованный 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:горох-колотый-шлифованный-1-сорт',
            ],
            [
                'name' => 'Горошек зеленый',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зеленый',
            ],
            [
                'name' => 'Горошек зеленый из мозговых сортов консервы стерилизованные консервы натуральные',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зеленый-из-мозговых-сортов-консервы-стерилизованные-консервы-натуральные',
            ],
            [
                'name' => 'Горошек зеленый салатный',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зеленый-салатный',
            ],
            [
                'name' => 'Горошек зелёный',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зелёный',
            ],
            [
                'name' => 'Горошек зелёный консервированный стерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зелёный-консервированный-стерилизованный',
            ],
            [
                'name' => 'Горошек зелёный консервы натуральные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зелёный-консервы-натуральные-стерилизованные',
            ],
            [
                'name' => 'Горошек зелёный салатный',
                'parent_id' => null,
                'source_tag' => 'ru:горошек-зелёный-салатный',
            ],
            [
                'name' => 'Горчица готовая',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-готовая',
            ],
            [
                'name' => 'Горчица пищевая готовая',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-пищевая-готовая',
            ],
            [
                'name' => 'Горчица пищевая русская',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-пищевая-русская',
            ],
            [
                'name' => 'Горчица русская',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-русская',
            ],
            [
                'name' => 'Горчица русская жгучая',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-русская-жгучая',
            ],
            [
                'name' => 'Горчица русская жгучая ту 10 84 12 017 4689 6390 2017',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-русская-жгучая-ту-10-84-12-017-4689-6390-2017',
            ],
            [
                'name' => 'Горчица столовая',
                'parent_id' => null,
                'source_tag' => 'ru:горчица-столовая',
            ],
            [
                'name' => 'Горький шоколад 70',
                'parent_id' => null,
                'source_tag' => 'ru:горький-шоколад-70',
            ],
            [
                'name' => 'Горький шоколад без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:горький-шоколад-без-сахара',
            ],
            [
                'name' => 'Горький шоколад с 70 содержанием какао продуктов',
                'parent_id' => null,
                'source_tag' => 'ru:горький-шоколад-с-70-содержанием-какао-продуктов',
            ],
            [
                'name' => 'Горький шоколад с добавлениями',
                'parent_id' => null,
                'source_tag' => 'ru:горький-шоколад-с-добавлениями',
            ],
            [
                'name' => 'Горький шоколад с миндалём 75 какао',
                'parent_id' => null,
                'source_tag' => 'ru:горький-шоколад-с-миндалём-75-какао',
            ],
            [
                'name' => 'Гост 15810 2014',
                'parent_id' => null,
                'source_tag' => 'ru:гост-15810-2014',
            ],
            [
                'name' => 'Гост р 53972 2010 овощи соленые и кавшеные',
                'parent_id' => null,
                'source_tag' => 'ru:гост-р-53972-2010-овощи-соленые-и-кавшеные',
            ],
            [
                'name' => 'Готовая еда',
                'parent_id' => null,
                'source_tag' => 'ru:готовая еда',
            ],
            [
                'name' => 'Готовая еда',
                'parent_id' => null,
                'source_tag' => 'ru:готовая-еда',
            ],
            [
                'name' => 'Готовая кулинария',
                'parent_id' => null,
                'source_tag' => 'ru:готовая-кулинария',
            ],
            [
                'name' => 'Готовые блюда из яиц',
                'parent_id' => null,
                'source_tag' => 'ru:готовые-блюда-из-яиц',
            ],
            [
                'name' => 'Готовые блюда из яиц омлет с курицей и сыром',
                'parent_id' => null,
                'source_tag' => 'ru:готовые-блюда-из-яиц-омлет-с-курицей-и-сыром',
            ],
            [
                'name' => 'Готовые завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:готовые-завтраки',
            ],
            [
                'name' => 'Готовый завтрак',
                'parent_id' => null,
                'source_tag' => 'ru:готовый-завтрак',
            ],
            [
                'name' => 'Гочица',
                'parent_id' => null,
                'source_tag' => 'ru:гочица',
            ],
            [
                'name' => 'Грамоты',
                'parent_id' => null,
                'source_tag' => 'ru:грамоты',
            ],
            [
                'name' => 'Гречневые шарики с натуральным медом',
                'parent_id' => null,
                'source_tag' => 'ru:гречневые-шарики-с-натуральным-медом',
            ],
            [
                'name' => 'Грибы солёные',
                'parent_id' => null,
                'source_tag' => 'ru:грибы-солёные',
            ],
            [
                'name' => 'Грузди маринованные целые консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:грузди-маринованные-целые-консервы-стерилизованные',
            ],
            [
                'name' => 'Декстроза',
                'parent_id' => null,
                'source_tag' => 'ru:декстроза',
            ],
            [
                'name' => 'Десерт глазированный с растительным жиром с какао и арахисом',
                'parent_id' => null,
                'source_tag' => 'ru:десерт-глазированный-с-растительным-жиром-с-какао-и-арахисом',
            ],
            [
                'name' => 'Десерт растворимый какао напиток',
                'parent_id' => null,
                'source_tag' => 'ru:десерт-растворимый-какао-напиток',
            ],
            [
                'name' => 'Десертный хлеб',
                'parent_id' => null,
                'source_tag' => 'ru:десертный-хлеб',
            ],
            [
                'name' => 'Десертный хлеб с клюквой и семенами подсолнечника',
                'parent_id' => null,
                'source_tag' => 'ru:десертный-хлеб-с-клюквой-и-семенами-подсолнечника',
            ],
            [
                'name' => 'Детский прикорм',
                'parent_id' => null,
                'source_tag' => 'ru:детский-прикорм',
            ],
            [
                'name' => 'Детское п такие цыплёнок говядина фрутоняня',
                'parent_id' => null,
                'source_tag' => 'ru:детское-п-такие-цыплёнок-говядина-фрутоняня',
            ],
            [
                'name' => 'Джем',
                'parent_id' => null,
                'source_tag' => 'ru:джем',
            ],
            [
                'name' => 'Джем абрикосовый ту 9163 018 05091131 2006 нестерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:джем-абрикосовый-ту-9163-018-05091131-2006-нестерилизованный',
            ],
            [
                'name' => 'Джем апельсиновый',
                'parent_id' => null,
                'source_tag' => 'ru:джем-апельсиновый',
            ],
            [
                'name' => 'Джем домашний персиковый нестерилизованный ту 9163 012 13286995 03',
                'parent_id' => null,
                'source_tag' => 'ru:джем-домашний-персиковый-нестерилизованный-ту-9163-012-13286995-03',
            ],
            [
                'name' => 'Джем из инжира',
                'parent_id' => null,
                'source_tag' => 'ru:джем-из-инжира',
            ],
            [
                'name' => 'Джем из инжира с цедрой лимона',
                'parent_id' => null,
                'source_tag' => 'ru:джем-из-инжира-с-цедрой-лимона',
            ],
            [
                'name' => 'Джем из инжира с цедрой лимона стерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:джем-из-инжира-с-цедрой-лимона-стерилизованный',
            ],
            [
                'name' => 'Джем из инжира с цедрой лимона стерилизованный ту ам 04988155 7961 2017',
                'parent_id' => null,
                'source_tag' => 'ru:джем-из-инжира-с-цедрой-лимона-стерилизованный-ту-ам-04988155-7961-2017',
            ],
            [
                'name' => 'Джем персик и манго нестерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:джем-персик-и-манго-нестерилизованный',
            ],
            [
                'name' => 'Джем персик и манго нестерилизованный сто 33875274 001 2010',
                'parent_id' => null,
                'source_tag' => 'ru:джем-персик-и-манго-нестерилизованный-сто-33875274-001-2010',
            ],
            [
                'name' => 'Джем черничный',
                'parent_id' => null,
                'source_tag' => 'ru:джем-черничный',
            ],
            [
                'name' => 'Джем черничный ту 9163 012 13286995 03',
                'parent_id' => null,
                'source_tag' => 'ru:джем-черничный-ту-9163-012-13286995-03',
            ],
            [
                'name' => 'Диетические сладости',
                'parent_id' => null,
                'source_tag' => 'ru:диетические-сладости',
            ],
            [
                'name' => 'Диетическое',
                'parent_id' => null,
                'source_tag' => 'ru:диетическое',
            ],
            [
                'name' => 'Длинные форматы макаронных изделий',
                'parent_id' => null,
                'source_tag' => 'ru:длинные-форматы-макаронных-изделий',
            ],
            [
                'name' => 'Для ванных комнат',
                'parent_id' => null,
                'source_tag' => 'ru:для-ванных-комнат',
            ],
            [
                'name' => 'Для выпечки',
                'parent_id' => null,
                'source_tag' => 'ru:для-выпечки',
            ],
            [
                'name' => 'Добавка вкусовая',
                'parent_id' => null,
                'source_tag' => 'ru:добавка-вкусовая',
            ],
            [
                'name' => 'Драже',
                'parent_id' => null,
                'source_tag' => 'ru:драже',
            ],
            [
                'name' => 'Драже обогащенное профилактическое с йодом',
                'parent_id' => null,
                'source_tag' => 'ru:драже-обогащенное-профилактическое-с-йодом',
            ],
            [
                'name' => 'Обогащённое профилактическое драже с черникой и витамином А',
                'parent_id' => null,
                'source_tag' => 'ru:драже-обогащенное-профилактическое-с-черникой-и-витамином-a',
            ],
            [
                'name' => 'Драже с корпусом из сушеных ягод винограда газированное шоколадной глазурью',
                'parent_id' => null,
                'source_tag' => 'ru:драже-с-корпусом-из-сушеных-ягод-винограда-газированное-шоколадной-глазурью',
            ],
            [
                'name' => 'Дрожжи быстродействующие сухие',
                'parent_id' => null,
                'source_tag' => 'ru:дрожжи-быстродействующие-сухие',
            ],
            [
                'name' => 'Дрожжи хлебопекарные сухие быстродействующие',
                'parent_id' => null,
                'source_tag' => 'ru:дрожжи-хлебопекарные-сухие-быстродействующие',
            ],
            [
                'name' => 'Дрожжи хлебопекарные сухие быстродействующие для сдобы',
                'parent_id' => null,
                'source_tag' => 'ru:дрожжи-хлебопекарные-сухие-быстродействующие-для-сдобы',
            ],
            [
                'name' => 'Дрожжи хлебопекарные сухие быстродействующие для сдобы с ароматом ванили',
                'parent_id' => null,
                'source_tag' => 'ru:дрожжи-хлебопекарные-сухие-быстродействующие-для-сдобы-с-ароматом-ванили',
            ],
            [
                'name' => 'Душистый перец горошком',
                'parent_id' => null,
                'source_tag' => 'ru:душистый-перец-горошком',
            ],
            [
                'name' => 'Еда',
                'parent_id' => null,
                'source_tag' => 'ru:еда',
            ],
            [
                'name' => 'Конфеты «Эм-энд-Эмс»',
                'parent_id' => null,
                'source_tag' => 'ru:еда-m-m-s',
            ],
            [
                'name' => 'Ееккк',
                'parent_id' => null,
                'source_tag' => 'ru:ееккк',
            ],
            [
                'name' => 'Жвачка',
                'parent_id' => null,
                'source_tag' => 'ru:жвачка',
            ],
            [
                'name' => 'Желатин говяжий пищевой быстрорастворимый',
                'parent_id' => null,
                'source_tag' => 'ru:желатин-говяжий-пищевой-быстрорастворимый',
            ],
            [
                'name' => 'Желатин пищевой быстрорастворимый',
                'parent_id' => null,
                'source_tag' => 'ru:желатин-пищевой-быстрорастворимый',
            ],
            [
                'name' => 'Желе',
                'parent_id' => null,
                'source_tag' => 'ru:желе',
            ],
            [
                'name' => 'Желе из цитрусовых',
                'parent_id' => null,
                'source_tag' => 'ru:желе-из-цитрусовых',
            ],
            [
                'name' => 'Желе с соком лимона пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:желе-с-соком-лимона-пастеризованное',
            ],
            [
                'name' => 'Желе с соком яблока пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:желе-с-соком-яблока-пастеризованное',
            ],
            [
                'name' => 'Жидкий белок',
                'parent_id' => null,
                'source_tag' => 'ru:жидкий-белок',
            ],
            [
                'name' => 'Жидкий дым',
                'parent_id' => null,
                'source_tag' => 'ru:жидкий-дым',
            ],
            [
                'name' => 'Жиры',
                'parent_id' => null,
                'source_tag' => 'ru:жиры',
            ],
            [
                'name' => 'Жыр',
                'parent_id' => null,
                'source_tag' => 'ru:жыр',
            ],
            [
                'name' => 'Заварной хлеб формовой с клюквой и семенами подсолнечника',
                'parent_id' => null,
                'source_tag' => 'ru:заварной-хлеб-формовой-с-клюквой-и-семенами-подсолнечника',
            ],
            [
                'name' => 'Завтрак',
                'parent_id' => null,
                'source_tag' => 'ru:завтрак',
            ],
            [
                'name' => 'Завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:завтраки',
            ],
            [
                'name' => 'Завтраки готовые',
                'parent_id' => null,
                'source_tag' => 'ru:завтраки-готовые',
            ],
            [
                'name' => 'Завтраки готовые гречневые шарики с медом',
                'parent_id' => null,
                'source_tag' => 'ru:завтраки-готовые-гречневые-шарики-с-медом',
            ],
            [
                'name' => 'Завтраки сухие',
                'parent_id' => null,
                'source_tag' => 'ru:завтраки-сухие',
            ],
            [
                'name' => 'Закваска',
                'parent_id' => null,
                'source_tag' => 'ru:закваска',
            ],
            [
                'name' => 'Закуска',
                'parent_id' => null,
                'source_tag' => 'ru:закуска',
            ],
            [
                'name' => 'Закуска овощная',
                'parent_id' => null,
                'source_tag' => 'ru:закуска-овощная',
            ],
            [
                'name' => 'Заливное из курицы',
                'parent_id' => null,
                'source_tag' => 'ru:заливное-из-курицы',
            ],
            [
                'name' => 'Замороженные готовые блюда',
                'parent_id' => null,
                'source_tag' => 'ru:замороженные-готовые-блюда',
            ],
            [
                'name' => 'Заморозка',
                'parent_id' => null,
                'source_tag' => 'ru:заморозка',
            ],
            [
                'name' => 'Запеканка',
                'parent_id' => null,
                'source_tag' => 'ru:запеканка',
            ],
            [
                'name' => 'Записная книжка',
                'parent_id' => null,
                'source_tag' => 'ru:записная-книжка',
            ],
            [
                'name' => 'Здоровое питание',
                'parent_id' => null,
                'source_tag' => 'ru:здоровое-питание',
            ],
            [
                'name' => 'Зеленая точка',
                'parent_id' => null,
                'source_tag' => 'ru:зеленая-точка',
            ],
            [
                'name' => 'Зелень петрушки',
                'parent_id' => null,
                'source_tag' => 'ru:зелень-петрушки',
            ],
            [
                'name' => 'Зелень пряная пищевая сушеная фасованная',
                'parent_id' => null,
                'source_tag' => 'ru:зелень-пряная-пищевая-сушеная-фасованная',
            ],
            [
                'name' => 'Зелень укропа',
                'parent_id' => null,
                'source_tag' => 'ru:зелень-укропа',
            ],
            [
                'name' => 'Зельц мясное колбасное изделие из свиных языков',
                'parent_id' => null,
                'source_tag' => 'ru:зельц-мясное-колбасное-изделие-из-свиных-языков',
            ],
            [
                'name' => 'Зелёная линия',
                'parent_id' => null,
                'source_tag' => 'ru:зелёная-линия',
            ],
            [
                'name' => 'Зеф',
                'parent_id' => null,
                'source_tag' => 'ru:зеф',
            ],
            [
                'name' => 'Зефир',
                'parent_id' => null,
                'source_tag' => 'ru:зефир',
            ],
            [
                'name' => 'Зефир глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:зефир-глазированный',
            ],
            [
                'name' => 'Зефир с ароматом крем брюле',
                'parent_id' => null,
                'source_tag' => 'ru:зефир-с-ароматом-крем-брюле',
            ],
            [
                'name' => 'Злаковая полоска с клюквой',
                'parent_id' => null,
                'source_tag' => 'ru:злаковая-полоска-с-клюквой',
            ],
            [
                'name' => 'Злаковий батончик з журавлиною',
                'parent_id' => null,
                'source_tag' => 'ru:злаковий-батончик-з-журавлиною',
            ],
            [
                'name' => 'Зондовое питание',
                'parent_id' => null,
                'source_tag' => 'ru:зондовое-питание',
            ],
            [
                'name' => 'Изделие колбасное варёное из мяса кур колбаса охлаждённый продукт',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-колбасное-варёное-из-мяса-кур-колбаса-охлаждённый-продукт',
            ],
            [
                'name' => 'Изделие колбасное полукопченое',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-колбасное-полукопченое',
            ],
            [
                'name' => 'Изделие макаронное группа в высший сорт яичная лапша',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-макаронное-группа-в-высший-сорт-яичная-лапша',
            ],
            [
                'name' => 'Изделие сдобное хлебобулочное',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-сдобное-хлебобулочное',
            ],
            [
                'name' => 'Изделие хлебобулочное',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное',
            ],
            [
                'name' => 'Изделие хлебобулочное из пшеничной муки хлеб пита',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-пшеничной-муки-хлеб-пита',
            ],
            [
                'name' => 'Изделие хлебобулочное из пшеничной муки хлеб пита ту 10 71 11 017 96274334 2018',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-пшеничной-муки-хлеб-пита-ту-10-71-11-017-96274334-2018',
            ],
            [
                'name' => 'Изделие хлебобулочное из пшеничной хлебопекарной муки высшего сорта хлеб экстра формовой нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-пшеничной-хлебопекарной-муки-высшего-сорта-хлеб-экстра-формовой-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Изделие хлебобулочное из пшеничной хлебопекарной муки первого сорта хлеб пикантный новый подовый нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-пшеничной-хлебопекарной-муки-первого-сорта-хлеб-пикантный-новый-подовый-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Изделие хлебобулочное из ржаной и смеси ржаной и пшеничной муки',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-ржаной-и-смеси-ржаной-и-пшеничной-муки',
            ],
            [
                'name' => 'Изделие хлебобулочное из смеси муки ржаной хлебопекарной обдирной и муки пшеничной хлебопекарной 1 сорта',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-смеси-муки-ржаной-хлебопекарной-обдирной-и-муки-пшеничной-хлебопекарной-1-сорта',
            ],
            [
                'name' => 'Изделие хлебобулочное из смеси муки ржаной хлебопекарной обдирной и муки пшеничной хлебопекарной 1 сорта лаваш ржаной в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-смеси-муки-ржаной-хлебопекарной-обдирной-и-муки-пшеничной-хлебопекарной-1-сорта-лаваш-ржаной-в-упаковке',
            ],
            [
                'name' => 'Изделие хлебобулочное из смеси ржаной и пшеничной муки формовые упакованные нарезанные',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-смеси-ржаной-и-пшеничной-муки-формовые-упакованные-нарезанные',
            ],
            [
                'name' => 'Изделие хлебобулочное из смеси ржаной и пшеничной муки формовые упакованные нарезанные хлебушек заварной с сухофруктами',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-из-смеси-ржаной-и-пшеничной-муки-формовые-упакованные-нарезанные-хлебушек-заварной-с-сухофруктами',
            ],
            [
                'name' => 'Изделие хлебобулочное лаваш оригинальный',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-лаваш-оригинальный',
            ],
            [
                'name' => 'Изделие хлебобулочное сдобное',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-сдобное',
            ],
            [
                'name' => 'Изделие хлебобулочное сдобное плюшка московская',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-сдобное-плюшка-московская',
            ],
            [
                'name' => 'Изделие хлебобулочное сдобное рулет любава коломенская с маком ту 9116 024 68861009 11',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-сдобное-рулет-любава-коломенская-с-маком-ту-9116-024-68861009-11',
            ],
            [
                'name' => 'Изделие хлебобулочное сдобное рулет с маком',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-сдобное-рулет-с-маком',
            ],
            [
                'name' => 'Изделие хлебобулочное слоеное',
                'parent_id' => null,
                'source_tag' => 'ru:изделие-хлебобулочное-слоеное',
            ],
            [
                'name' => 'Изделия бараночные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-бараночные',
            ],
            [
                'name' => 'Изделия булочные батоны нарезные нарезанные в упаковке из муки пшеничной высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-булочные-батоны-нарезные-нарезанные-в-упаковке-из-муки-пшеничной-высшего-сорта',
            ],
            [
                'name' => 'Изделия булочные батоны нарезные нарезанные в упаковке из муки пшеничной высшего сорта гост 27844 88',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-булочные-батоны-нарезные-нарезанные-в-упаковке-из-муки-пшеничной-высшего-сорта-гост-27844-88',
            ],
            [
                'name' => 'Изделия колбасные вареные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-колбасные-вареные',
            ],
            [
                'name' => 'Изделия кондитерские',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-кондитерские',
            ],
            [
                'name' => 'Изделия кондитерские мучные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-кондитерские-мучные',
            ],
            [
                'name' => 'Изделия кондитерские мучные печенье сдобное овсяное с клюквой',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-кондитерские-мучные-печенье-сдобное-овсяное-с-клюквой',
            ],
            [
                'name' => 'Изделия кондитерские мучные торт замороженный',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-кондитерские-мучные-торт-замороженный',
            ],
            [
                'name' => 'Изделия макаронные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные',
            ],
            [
                'name' => 'Изделия макаронные быстрого приготовления с пищевыми компонентами лапша быстрого приготовления со вкусом курицы',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-быстрого-приготовления-с-пищевыми-компонентами-лапша-быстрого-приготовления-со-вкусом-курицы',
            ],
            [
                'name' => 'Изделия макаронные вермишель категория в',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-вермишель-категория-в',
            ],
            [
                'name' => 'Макаронные изделия группы А высшего сорта, ГОСТ Р 51865–2010',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-a-высший-сорт-гост-р-51865-2010',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт вермишель паутинка гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-вермишель-паутинка-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт гост 31743',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-гост-31743',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт гост 31743 2017 вермишель длинная спагетти',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-гост-31743-2017-вермишель-длинная-спагетти',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт перья гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-перья-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт рожки гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-рожки-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа а высший сорт спираль гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-а-высший-сорт-спираль-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа в высший сорт вермишель длинная спагетти',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-в-высший-сорт-вермишель-длинная-спагетти',
            ],
            [
                'name' => 'Изделия макаронные группа в высший сорт нитевидные вермишель длинная спагетти гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-в-высший-сорт-нитевидные-вермишель-длинная-спагетти-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные группа в высший сорт трубчатые перья гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-группа-в-высший-сорт-трубчатые-перья-гост-31743-2012',
            ],
            [
                'name' => 'Изделия макаронные длинные группа а высший сорт гост 31743',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-длинные-группа-а-высший-сорт-гост-31743',
            ],
            [
                'name' => 'Изделия макаронные цельнозерновые',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-макаронные-цельнозерновые',
            ],
            [
                'name' => 'Изделия пищевые цельнозерновые без муки с цикорием в нарезке',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-пищевые-цельнозерновые-без-муки-с-цикорием-в-нарезке',
            ],
            [
                'name' => 'Изделия пряничные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-пряничные',
            ],
            [
                'name' => 'Изделия сдобные из пшеничной муки высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-сдобные-из-пшеничной-муки-высшего-сорта',
            ],
            [
                'name' => 'Изделия сдобные из пшеничной муки высшего сорта массой от 0 08 до 0 3 кг',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-сдобные-из-пшеничной-муки-высшего-сорта-массой-от-0-08-до-0-3-кг',
            ],
            [
                'name' => 'Изделия сдобные хлебобулочные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-сдобные-хлебобулочные',
            ],
            [
                'name' => 'Изделия хлебобулочные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные',
            ],
            [
                'name' => 'Изделия хлебобулочные бараночные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-бараночные',
            ],
            [
                'name' => 'Изделия хлебобулочные здравое зерно хлеб тостовый к завтраку нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-здравое-зерно-хлеб-тостовый-к-завтраку-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Изделия хлебобулочные из пшеничной муки',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-из-пшеничной-муки',
            ],
            [
                'name' => 'Изделия хлебобулочные из пшеничной муки лаваш армянский',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-из-пшеничной-муки-лаваш-армянский',
            ],
            [
                'name' => 'Изделия хлебобулочные из пшеничной муки плетенка с маком в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-из-пшеничной-муки-плетенка-с-маком-в-упаковке',
            ],
            [
                'name' => 'Изделия хлебобулочные из пшеничной хлебопекарной муки высшего сорта нарезанные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-из-пшеничной-хлебопекарной-муки-высшего-сорта-нарезанные',
            ],
            [
                'name' => 'Изделия хлебобулочные из смеси ржаной и пшеничной муки упакованные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-из-смеси-ржаной-и-пшеничной-муки-упакованные',
            ],
            [
                'name' => 'Изделия хлебобулочные пониженной влажности',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-пониженной-влажности',
            ],
            [
                'name' => 'Изделия хлебобулочные пониженной влажности палочки хрустящие с маком',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-пониженной-влажности-палочки-хрустящие-с-маком',
            ],
            [
                'name' => 'Изделия хлебобулочные сдобные рулеты и рулетики медведковские',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сдобные-рулеты-и-рулетики-медведковские',
            ],
            [
                'name' => 'Изделия хлебобулочные сдобные рулеты и рулетики медведковские ту 9116 302 36530682 2006',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сдобные-рулеты-и-рулетики-медведковские-ту-9116-302-36530682-2006',
            ],
            [
                'name' => 'Изделия хлебобулочные сдобные с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сдобные-с-начинкой',
            ],
            [
                'name' => 'Изделия хлебобулочные сдобные с начинкой венские вафли со взбитыми сливками и вишней ту 9116 001 30378701 11',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сдобные-с-начинкой-венские-вафли-со-взбитыми-сливками-и-вишней-ту-9116-001-30378701-11',
            ],
            [
                'name' => 'Изделия хлебобулочные сухарные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сухарные',
            ],
            [
                'name' => 'Изделия хлебобулочные сухарные изюмные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сухарные-изюмные',
            ],
            [
                'name' => 'Изделия хлебобулочные сухарные с ванилином',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сухарные-с-ванилином',
            ],
            [
                'name' => 'Изделия хлебобулочные сухарные с изюмом гост р 54645 2011',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сухарные-с-изюмом-гост-р-54645-2011',
            ],
            [
                'name' => 'Изделия хлебобулочные сухарные чайные',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-сухарные-чайные',
            ],
            [
                'name' => 'Изделия хлебобулочные тарталетки лукошко',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-тарталетки-лукошко',
            ],
            [
                'name' => 'Изделия хлебобулочные тарталетки лукошко ту 10 72 19 001 36212781 2019',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-тарталетки-лукошко-ту-10-72-19-001-36212781-2019',
            ],
            [
                'name' => 'Изделия хлебобулочные хлебцы зерновые',
                'parent_id' => null,
                'source_tag' => 'ru:изделия-хлебобулочные-хлебцы-зерновые',
            ],
            [
                'name' => 'Измельчённые семена',
                'parent_id' => null,
                'source_tag' => 'ru:измельчённые-семена',
            ],
            [
                'name' => 'Израильская лепёшка с сыром ту 9196 001 0154704911 2007',
                'parent_id' => null,
                'source_tag' => 'ru:израильская-лепёшка-с-сыром-ту-9196-001-0154704911-2007',
            ],
            [
                'name' => 'Изюм в шоколадной глазури',
                'parent_id' => null,
                'source_tag' => 'ru:изюм-в-шоколадной-глазури',
            ],
            [
                'name' => 'Икорное рыбное изделие икра деликатесная',
                'parent_id' => null,
                'source_tag' => 'ru:икорное-рыбное-изделие-икра-деликатесная',
            ],
            [
                'name' => 'Икра',
                'parent_id' => null,
                'source_tag' => 'ru:икра',
            ],
            [
                'name' => 'Икра из баклажанов консервированная стерилизованная',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-баклажанов-консервированная-стерилизованная',
            ],
            [
                'name' => 'Икра из кабачков уваренных',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-кабачков-уваренных',
            ],
            [
                'name' => 'Икра из кабачков экстра',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-кабачков-экстра',
            ],
            [
                'name' => 'Икра из молодых кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-молодых-кабачков',
            ],
            [
                'name' => 'Икра из морских водорослей со вкусом осетровой икры со сливочным кремом',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-морских-водорослей-со-вкусом-осетровой-икры-со-сливочным-кремом',
            ],
            [
                'name' => 'Икра из обжаренных кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-обжаренных-кабачков',
            ],
            [
                'name' => 'Икра из уваренных кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:икра-из-уваренных-кабачков',
            ],
            [
                'name' => 'Икра имитированная',
                'parent_id' => null,
                'source_tag' => 'ru:икра-имитированная',
            ],
            [
                'name' => 'Икра имитированная осетровая со сливочным кремом',
                'parent_id' => null,
                'source_tag' => 'ru:икра-имитированная-осетровая-со-сливочным-кремом',
            ],
            [
                'name' => 'Икра кабачковая для питания детей дошкольного и школьного возраста',
                'parent_id' => null,
                'source_tag' => 'ru:икра-кабачковая-для-питания-детей-дошкольного-и-школьного-возраста',
            ],
            [
                'name' => 'Икра лососевая',
                'parent_id' => null,
                'source_tag' => 'ru:икра-лососевая',
            ],
            [
                'name' => 'Икра лососевая зернистая',
                'parent_id' => null,
                'source_tag' => 'ru:икра-лососевая-зернистая',
            ],
            [
                'name' => 'Икра лососевая зернистая 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:икра-лососевая-зернистая-1-сорт',
            ],
            [
                'name' => 'Икра лососевая зернистая соленая',
                'parent_id' => null,
                'source_tag' => 'ru:икра-лососевая-зернистая-соленая',
            ],
            [
                'name' => 'Икра мойвы',
                'parent_id' => null,
                'source_tag' => 'ru:икра-мойвы',
            ],
            [
                'name' => 'икра овощная',
                'parent_id' => null,
                'source_tag' => 'ru:икра-овощная',
            ],
            [
                'name' => 'Икра овощная из кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:икра-овощная-из-кабачков',
            ],
            [
                'name' => 'Икра рыбная',
                'parent_id' => null,
                'source_tag' => 'ru:икра-рыбная',
            ],
            [
                'name' => 'Икра трески',
                'parent_id' => null,
                'source_tag' => 'ru:икра-трески',
            ],
            [
                'name' => 'Имам баялды',
                'parent_id' => null,
                'source_tag' => 'ru:имам-баялды',
            ],
            [
                'name' => 'Имбирь маринованный розовый',
                'parent_id' => null,
                'source_tag' => 'ru:имбирь-маринованный-розовый',
            ],
            [
                'name' => 'Имитированная икра',
                'parent_id' => null,
                'source_tag' => 'ru:имитированная-икра',
            ],
            [
                'name' => 'Имитированная икра красная',
                'parent_id' => null,
                'source_tag' => 'ru:имитированная-икра-красная',
            ],
            [
                'name' => 'Имитированная пищевая рыбная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:имитированная-пищевая-рыбная-продукция',
            ],
            [
                'name' => 'Ирис с какао на сгущённом молоке',
                'parent_id' => null,
                'source_tag' => 'ru:ирис-с-какао-на-сгущённом-молоке',
            ],
            [
                'name' => 'Итальянский томатный соус для приготовления блюд с ароматными травами',
                'parent_id' => null,
                'source_tag' => 'ru:итальянский-томатный-соус-для-приготовления-блюд-с-ароматными-травами',
            ],
            [
                'name' => 'Йогурт греческий Простоквашино',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт греческий Простоквашино',
            ],
            [
                'name' => 'Йогурт 2',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-2',
            ],
            [
                'name' => 'Йогурт вишнёвый',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-вишнёвый',
            ],
            [
                'name' => 'Йогурт массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-массовая-доля-жира-3',
            ],
            [
                'name' => 'Йогурт питьевой',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-питьевой',
            ],
            [
                'name' => 'Йогурт с наполнителем',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-с-наполнителем',
            ],
            [
                'name' => 'Йогурт со злаками фруктовый',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-со-злаками-фруктовый',
            ],
            [
                'name' => 'Йогурт фруктово-ягодный',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-фруктово-ягодный',
            ],
            [
                'name' => 'Йогурт фруктово ягодный с массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-фруктово-ягодный-с-массовой-долей-жира-2',
            ],
            [
                'name' => 'Йогурт фруктово ягодный с массовой долей жира 2 вишня черешня гост 31981 2013',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-фруктово-ягодный-с-массовой-долей-жира-2-вишня-черешня-гост-31981-2013',
            ],
            [
                'name' => 'Йогурт фруктово ягодный с массовой долей жира 2 клубника земляника гост 31981 2013',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-фруктово-ягодный-с-массовой-долей-жира-2-клубника-земляника-гост-31981-2013',
            ],
            [
                'name' => 'Йогурт фруктовый',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-фруктовый',
            ],
            [
                'name' => 'Йогурт яблоко корица',
                'parent_id' => null,
                'source_tag' => 'ru:йогурт-яблоко-корица',
            ],
            [
                'name' => 'Йогурты питьевые',
                'parent_id' => null,
                'source_tag' => 'ru:йогурты-питьевые',
            ],
            [
                'name' => 'Йогурты питьевые обогащённые бифидобактериями массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:йогурты-питьевые-обогащённые-бифидобактериями-массовой-долей-жира-2',
            ],
            [
                'name' => 'Кавказский лаваш',
                'parent_id' => null,
                'source_tag' => 'ru:кавказский-лаваш',
            ],
            [
                'name' => 'Кагор',
                'parent_id' => null,
                'source_tag' => 'ru:кагор',
            ],
            [
                'name' => 'Какао',
                'parent_id' => null,
                'source_tag' => 'ru:какао',
            ],
            [
                'name' => 'Какао напиток быстро растворимый',
                'parent_id' => null,
                'source_tag' => 'ru:какао-напиток-быстро-растворимый',
            ],
            [
                'name' => 'Какао напиток быстро растворимый обогащенный витаминами и минеральными веществами',
                'parent_id' => null,
                'source_tag' => 'ru:какао-напиток-быстро-растворимый-обогащенный-витаминами-и-минеральными-веществами',
            ],
            [
                'name' => 'Какао напиток растворимый',
                'parent_id' => null,
                'source_tag' => 'ru:какао-напиток-растворимый',
            ],
            [
                'name' => 'Какао напиток растворимый ту 10 82 14 007 044211520 2017',
                'parent_id' => null,
                'source_tag' => 'ru:какао-напиток-растворимый-ту-10-82-14-007-044211520-2017',
            ],
            [
                'name' => 'Кальасы',
                'parent_id' => null,
                'source_tag' => 'ru:кальасы',
            ],
            [
                'name' => 'Капеллини',
                'parent_id' => null,
                'source_tag' => 'ru:капеллини',
            ],
            [
                'name' => 'Каперсы',
                'parent_id' => null,
                'source_tag' => 'ru:каперсы',
            ],
            [
                'name' => 'Капуста белокочанная 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-белокочанная-1-сорт',
            ],
            [
                'name' => 'Капуста брокколи быстрозамороженная',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-брокколи-быстрозамороженная',
            ],
            [
                'name' => 'Капуста квашеная',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-квашеная',
            ],
            [
                'name' => 'Капуста квашеная по деревенски',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-квашеная-по-деревенски',
            ],
            [
                'name' => 'Капуста квашеная с морковью',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-квашеная-с-морковью',
            ],
            [
                'name' => 'Капуста квашеная шинкованная с клюквой',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-квашеная-шинкованная-с-клюквой',
            ],
            [
                'name' => 'Капуста квашеная шинкованная с морковью',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-квашеная-шинкованная-с-морковью',
            ],
            [
                'name' => 'Капуста шинкованная квашеная с морковью по старорусским традициям',
                'parent_id' => null,
                'source_tag' => 'ru:капуста-шинкованная-квашеная-с-морковью-по-старорусским-традициям',
            ],
            [
                'name' => 'Карамель леденцовая монпансье',
                'parent_id' => null,
                'source_tag' => 'ru:карамель-леденцовая-монпансье',
            ],
            [
                'name' => 'Карамелью и ногой',
                'parent_id' => null,
                'source_tag' => 'ru:карамелью и ногой',
            ],
            [
                'name' => 'Картофель мытый фасованный ботанический сорт коломба',
                'parent_id' => null,
                'source_tag' => 'ru:картофель-мытый-фасованный-ботанический-сорт-коломба',
            ],
            [
                'name' => 'Картофель мытый фасованный ботанический сорт коломба гост 7176 2017',
                'parent_id' => null,
                'source_tag' => 'ru:картофель-мытый-фасованный-ботанический-сорт-коломба-гост-7176-2017',
            ],
            [
                'name' => 'Картофель хрустящий',
                'parent_id' => null,
                'source_tag' => 'ru:картофель-хрустящий',
            ],
            [
                'name' => 'Картофель хрустящий со вкусом сыра',
                'parent_id' => null,
                'source_tag' => 'ru:картофель-хрустящий-со-вкусом-сыра',
            ],
            [
                'name' => 'Картофель хрустящий со вкусом чили и стейка',
                'parent_id' => null,
                'source_tag' => 'ru:картофель-хрустящий-со-вкусом-чили-и-стейка',
            ],
            [
                'name' => 'Картофельные',
                'parent_id' => null,
                'source_tag' => 'ru:картофельные',
            ],
            [
                'name' => 'Картофельные наггетсы',
                'parent_id' => null,
                'source_tag' => 'ru:картофельные-наггетсы',
            ],
            [
                'name' => 'Картофельные чипсы со вкусом сметаны и лука',
                'parent_id' => null,
                'source_tag' => 'ru:картофельные-чипсы-со-вкусом-сметаны-и-лука',
            ],
            [
                'name' => 'Картофельный хлеб с луком',
                'parent_id' => null,
                'source_tag' => 'ru:картофельный-хлеб-с-луком',
            ],
            [
                'name' => 'Категории в',
                'parent_id' => null,
                'source_tag' => 'ru:категории-в',
            ],
            [
                'name' => 'Кахет',
                'parent_id' => null,
                'source_tag' => 'ru:кахет',
            ],
            [
                'name' => 'Каша',
                'parent_id' => null,
                'source_tag' => 'ru:каша',
            ],
            [
                'name' => 'Каша без варки',
                'parent_id' => null,
                'source_tag' => 'ru:каша-без-варки',
            ],
            [
                'name' => 'Каша быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:каша-быстрого-приготовления',
            ],
            [
                'name' => 'Каша овсяная',
                'parent_id' => null,
                'source_tag' => 'ru:каша-овсяная',
            ],
            [
                'name' => 'Каша овсяная с добавками',
                'parent_id' => null,
                'source_tag' => 'ru:каша-овсяная-с-добавками',
            ],
            [
                'name' => 'Каша овсяная с яблоком',
                'parent_id' => null,
                'source_tag' => 'ru:каша-овсяная-с-яблоком',
            ],
            [
                'name' => 'Каши быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:каши быстрого приготовления',
            ],
            [
                'name' => 'Квас настоящий двойного брожения',
                'parent_id' => null,
                'source_tag' => 'ru:квас-настоящий-двойного-брожения',
            ],
            [
                'name' => 'Квас пастеризованный фильтрованный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-пастеризованный-фильтрованный',
            ],
            [
                'name' => 'Квас фильтрованный пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-фильтрованный-пастеризованный',
            ],
            [
                'name' => 'Квас фильтрованный пастеризованный натурального брожения',
                'parent_id' => null,
                'source_tag' => 'ru:квас-фильтрованный-пастеризованный-натурального-брожения',
            ],
            [
                'name' => 'Квас фильтрованный пастеризованный хлебный натурального брожения',
                'parent_id' => null,
                'source_tag' => 'ru:квас-фильтрованный-пастеризованный-хлебный-натурального-брожения',
            ],
            [
                'name' => 'Квас хлебный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-хлебный',
            ],
            [
                'name' => 'Квас хлебный пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-хлебный-пастеризованный',
            ],
            [
                'name' => 'Квас хлебный фильтрованный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-хлебный-фильтрованный',
            ],
            [
                'name' => 'Квас хлебный фильтрованный и пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:квас-хлебный-фильтрованный-и-пастеризованный',
            ],
            [
                'name' => 'Квашеная капуста с морковью',
                'parent_id' => null,
                'source_tag' => 'ru:квашеная-капуста-с-морковью',
            ],
            [
                'name' => 'Кедровый орех',
                'parent_id' => null,
                'source_tag' => 'ru:кедровый-орех',
            ],
            [
                'name' => 'Кекс',
                'parent_id' => null,
                'source_tag' => 'ru:кекс',
            ],
            [
                'name' => 'Кексы',
                'parent_id' => null,
                'source_tag' => 'ru:кексы',
            ],
            [
                'name' => 'Кета натуральная консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:кета-натуральная-консервированная',
            ],
            [
                'name' => 'Кетчуп для гриля и шашлыка первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-для-гриля-и-шашлыка-первая-категория',
            ],
            [
                'name' => 'Кетчуп для стейка',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-для-стейка',
            ],
            [
                'name' => 'Кетчуп лечо первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-лечо-первая-категория',
            ],
            [
                'name' => 'Кетчуп лечо первая категория гост 32063 2013',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-лечо-первая-категория-гост-32063-2013',
            ],
            [
                'name' => 'Кетчуп неаполитанский',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-неаполитанский',
            ],
            [
                'name' => 'Кетчуп неаполитанский первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-неаполитанский-первая-категория',
            ],
            [
                'name' => 'Кетчуп с кусочками помидоров черри первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-с-кусочками-помидоров-черри-первая-категория',
            ],
            [
                'name' => 'Кетчуп с чесноком и пряностями',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-с-чесноком-и-пряностями',
            ],
            [
                'name' => 'Кетчуп томатный',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный',
            ],
            [
                'name' => 'Кетчуп томатный гост 32063 2013 первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-гост-32063-2013-первая-категория',
            ],
            [
                'name' => 'Кетчуп томатный первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-первая-категория',
            ],
            [
                'name' => 'Кетчуп томатный первой категории',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-первой-категории',
            ],
            [
                'name' => 'Кетчуп томатный первой категории гост 32063 2013',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-первой-категории-гост-32063-2013',
            ],
            [
                'name' => 'Кетчуп томатный первой категории с чесноком',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-первой-категории-с-чесноком',
            ],
            [
                'name' => 'Кетчуп томатный первой категории с чесноком гост 32063 2013',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-томатный-первой-категории-с-чесноком-гост-32063-2013',
            ],
            [
                'name' => 'Кетчуп чили первая категория гост 32063 2013',
                'parent_id' => null,
                'source_tag' => 'ru:кетчуп-чили-первая-категория-гост-32063-2013',
            ],
            [
                'name' => 'Кефир 3',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-3',
            ],
            [
                'name' => 'Кефир 4',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-4',
            ],
            [
                'name' => 'Кефир без пищевых продуктов и пищевых добавок',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-без-пищевых-продуктов-и-пищевых-добавок',
            ],
            [
                'name' => 'Кефир из козьего молока',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-из-козьего-молока',
            ],
            [
                'name' => 'Кефир массовая доля жира 1 гост 31454 2012',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-массовая-доля-жира-1-гост-31454-2012',
            ],
            [
                'name' => 'Кефир на живой закваске 1',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-на-живой-закваске-1',
            ],
            [
                'name' => 'Кефир на кефирных грибках 1',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-на-кефирных-грибках-1',
            ],
            [
                'name' => 'Кефир на кефирных грибках 3',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-на-кефирных-грибках-3',
            ],
            [
                'name' => 'Кефир термостатный 3',
                'parent_id' => null,
                'source_tag' => 'ru:кефир-термостатный-3',
            ],
            [
                'name' => 'Кешью ядра жареный солёный',
                'parent_id' => null,
                'source_tag' => 'ru:кешью-ядра-жареный-солёный',
            ],
            [
                'name' => 'Килька балтийская неразделанная в томатном соусе гост 16978',
                'parent_id' => null,
                'source_tag' => 'ru:килька-балтийская-неразделанная-в-томатном-соусе-гост-16978',
            ],
            [
                'name' => 'Килька балтийская пряного посола',
                'parent_id' => null,
                'source_tag' => 'ru:килька-балтийская-пряного-посола',
            ],
            [
                'name' => 'Килька черноморская неразделанная в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:килька-черноморская-неразделанная-в-томатном-соусе',
            ],
            [
                'name' => 'Кисель',
                'parent_id' => null,
                'source_tag' => 'ru:кисель',
            ],
            [
                'name' => 'Кисель брикетированный клюквенный',
                'parent_id' => null,
                'source_tag' => 'ru:кисель брикетированный клюквенный',
            ],
            [
                'name' => 'Кисломолочная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:кисломолочная-продукция',
            ],
            [
                'name' => 'Кисломолочные',
                'parent_id' => null,
                'source_tag' => 'ru:кисломолочные',
            ],
            [
                'name' => 'Кисломолочный',
                'parent_id' => null,
                'source_tag' => 'ru:кисломолочный',
            ],
            [
                'name' => 'Кисломолочный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:кисломолочный-напиток',
            ],
            [
                'name' => 'Кисломолочный напиток тан массовая доля жира 0',
                'parent_id' => null,
                'source_tag' => 'ru:кисломолочный-напиток-тан-массовая-доля-жира-0',
            ],
            [
                'name' => 'Кислота лимонная пищевая',
                'parent_id' => null,
                'source_tag' => 'ru:кислота-лимонная-пищевая',
            ],
            [
                'name' => 'Китайский зеленый крупнолистовой байховый чай',
                'parent_id' => null,
                'source_tag' => 'ru:китайский-зеленый-крупнолистовой-байховый-чай',
            ],
            [
                'name' => 'Кк',
                'parent_id' => null,
                'source_tag' => 'ru:кк',
            ],
            [
                'name' => 'Классический майонез 67',
                'parent_id' => null,
                'source_tag' => 'ru:классический-майонез-67',
            ],
            [
                'name' => 'Клинский',
                'parent_id' => null,
                'source_tag' => 'ru:клинский',
            ],
            [
                'name' => 'Клюква протёртая с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:клюква-протёртая-с-сахаром',
            ],
            [
                'name' => 'Клюквы',
                'parent_id' => null,
                'source_tag' => 'ru:клюквы',
            ],
            [
                'name' => 'Козинак',
                'parent_id' => null,
                'source_tag' => 'ru:козинак',
            ],
            [
                'name' => 'Козинак арахисовый восточные сладости типа карамели',
                'parent_id' => null,
                'source_tag' => 'ru:козинак-арахисовый-восточные-сладости-типа-карамели',
            ],
            [
                'name' => 'Козинак подсолнечный',
                'parent_id' => null,
                'source_tag' => 'ru:козинак-подсолнечный',
            ],
            [
                'name' => 'Козинак подсолнечный восточные сладости типа карамели',
                'parent_id' => null,
                'source_tag' => 'ru:козинак-подсолнечный-восточные-сладости-типа-карамели',
            ],
            [
                'name' => 'Кокосовая вода',
                'parent_id' => null,
                'source_tag' => 'ru:кокосовая-вода',
            ],
            [
                'name' => 'Кокосовая стружка',
                'parent_id' => null,
                'source_tag' => 'ru:кокосовая-стружка',
            ],
            [
                'name' => 'Коктейль молочный',
                'parent_id' => null,
                'source_tag' => 'ru:коктейль-молочный',
            ],
            [
                'name' => 'Коктейль молочный пастеризованный шоколадный',
                'parent_id' => null,
                'source_tag' => 'ru:коктейль-молочный-пастеризованный-шоколадный',
            ],
            [
                'name' => 'Колбаса',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса',
            ],
            [
                'name' => 'Колбаса варёная',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-варёная',
            ],
            [
                'name' => 'Колбаса ветчинная п к крио продукт мясной колбасное изделие полукопченое',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-ветчинная-п-к-крио-продукт-мясной-колбасное-изделие-полукопченое',
            ],
            [
                'name' => 'Колбаса ливерная',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-ливерная',
            ],
            [
                'name' => 'Колбаса полукопченая',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-полукопченая',
            ],
            [
                'name' => 'Колбаса полукопчёная',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-полукопчёная',
            ],
            [
                'name' => 'Колбаса сырокопченая из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-сырокопченая-из-мяса-птицы',
            ],
            [
                'name' => 'Колбаса сырокопчёная',
                'parent_id' => null,
                'source_tag' => 'ru:колбаса-сырокопчёная',
            ],
            [
                'name' => 'Колбаски',
                'parent_id' => null,
                'source_tag' => 'ru:колбаски',
            ],
            [
                'name' => 'Колбаски полукопченые',
                'parent_id' => null,
                'source_tag' => 'ru:колбаски-полукопченые',
            ],
            [
                'name' => 'Колбасное изделие',
                'parent_id' => null,
                'source_tag' => 'ru:колбасное-изделие',
            ],
            [
                'name' => 'Колбасное изделие из термически обработанных ингредиентов',
                'parent_id' => null,
                'source_tag' => 'ru:колбасное-изделие-из-термически-обработанных-ингредиентов',
            ],
            [
                'name' => 'Колбасное изделие сырокопченое из мяса кур',
                'parent_id' => null,
                'source_tag' => 'ru:колбасное-изделие-сырокопченое-из-мяса-кур',
            ],
            [
                'name' => 'Колбасные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:колбасные изделия',
            ],
            [
                'name' => 'Колбасные изделия варёно копченые',
                'parent_id' => null,
                'source_tag' => 'ru:колбасные-изделия-варёно-копченые',
            ],
            [
                'name' => 'Колбасные изделия сырокопчёные',
                'parent_id' => null,
                'source_tag' => 'ru:колбасные-изделия-сырокопчёные',
            ],
            [
                'name' => 'Колбасы',
                'parent_id' => null,
                'source_tag' => 'ru:колбасы',
            ],
            [
                'name' => 'Колумбийская арабика',
                'parent_id' => null,
                'source_tag' => 'ru:колумбийская-арабика',
            ],
            [
                'name' => 'Компот из вишни',
                'parent_id' => null,
                'source_tag' => 'ru:компот-из-вишни',
            ],
            [
                'name' => 'Компотная смесь',
                'parent_id' => null,
                'source_tag' => 'ru:компотная-смесь',
            ],
            [
                'name' => 'Кондитерское',
                'parent_id' => null,
                'source_tag' => 'ru:кондитерское',
            ],
            [
                'name' => 'Конитюр',
                'parent_id' => null,
                'source_tag' => 'ru:конитюр',
            ],
            [
                'name' => 'Консервация',
                'parent_id' => null,
                'source_tag' => 'ru:консервация',
            ],
            [
                'name' => 'Консервированные каперсы',
                'parent_id' => null,
                'source_tag' => 'ru:консервированные-каперсы',
            ],
            [
                'name' => 'Консервированные персики',
                'parent_id' => null,
                'source_tag' => 'ru:консервированные-персики',
            ],
            [
                'name' => 'Консервированные персики в сиропе',
                'parent_id' => null,
                'source_tag' => 'ru:консервированные-персики-в-сиропе',
            ],
            [
                'name' => 'Консервированные продукты',
                'parent_id' => null,
                'source_tag' => 'ru:консервированные-продукты',
            ],
            [
                'name' => 'Консервированный зелёный горошек из мозговых сортов',
                'parent_id' => null,
                'source_tag' => 'ru:консервированный-зелёный-горошек-из-мозговых-сортов',
            ],
            [
                'name' => 'Консервы из печени рыб стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы из печени рыб стерилизованные',
            ],
            [
                'name' => 'Консервы закусочные из обжаренных овощей рататуй по домашнему',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-закусочные-из-обжаренных-овощей-рататуй-по-домашнему',
            ],
            [
                'name' => 'Консервы закусочные из резаных овощей',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-закусочные-из-резаных-овощей',
            ],
            [
                'name' => 'Консервы из запеченных баклажанов стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-запеченных-баклажанов-стерилизованные',
            ],
            [
                'name' => 'Консервы из запеченных баклажанов стерилизованные икра баклажанная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-запеченных-баклажанов-стерилизованные-икра-баклажанная',
            ],
            [
                'name' => 'Консервы из зерновой фасоли',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-зерновой-фасоли',
            ],
            [
                'name' => 'Консервы из зерновой фасоли консервы стерилизованные фасоль натуральная красная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-зерновой-фасоли-консервы-стерилизованные-фасоль-натуральная-красная',
            ],
            [
                'name' => 'Консервы из зерновой фасоли фасоль белая в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-зерновой-фасоли-фасоль-белая-в-томатном-соусе',
            ],
            [
                'name' => 'Консервы из кальмара обезглавленного без кожицы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-кальмара-обезглавленного-без-кожицы-стерилизованные',
            ],
            [
                'name' => 'Консервы из огурцов',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-огурцов',
            ],
            [
                'name' => 'Консервы из свинины',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-свинины',
            ],
            [
                'name' => 'Консервы из фасоли',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли',
            ],
            [
                'name' => 'Консервы из фасоли стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-стерилизованные',
            ],
            [
                'name' => 'Консервы из фасоли стерилизованные фасоль в томатном соусе белая',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-стерилизованные-фасоль-в-томатном-соусе-белая',
            ],
            [
                'name' => 'Консервы из фасоли стерилизованные фасоль красная натуральная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-стерилизованные-фасоль-красная-натуральная',
            ],
            [
                'name' => 'Консервы из фасоли фасоль в томатном соусе белая',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-в-томатном-соусе-белая',
            ],
            [
                'name' => 'Консервы из фасоли фасоль в томатном соусе белая гост р 54679 2011',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-в-томатном-соусе-белая-гост-р-54679-2011',
            ],
            [
                'name' => 'Консервы из фасоли фасоль красная натуральная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-красная-натуральная',
            ],
            [
                'name' => 'Консервы из фасоли фасоль красная натуральная стерилизованная гост р 54679 2011',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-красная-натуральная-стерилизованная-гост-р-54679-2011',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная белая',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-белая',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная белая консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-белая-консервы-стерилизованные',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная белая консервы стерилизованные гост р 54679 2011',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-белая-консервы-стерилизованные-гост-р-54679-2011',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная красная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-красная',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная красная консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-красная-консервы-стерилизованные',
            ],
            [
                'name' => 'Консервы из фасоли фасоль натуральная красная консервы стерилизованные гост р 54679 2011',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-из-фасоли-фасоль-натуральная-красная-консервы-стерилизованные-гост-р-54679-2011',
            ],
            [
                'name' => 'Консервы икра из баклажанов консервы стерилизованные из обжаренных овощей гост р 51926 2002',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-баклажанов-консервы-стерилизованные-из-обжаренных-овощей-гост-р-51926-2002',
            ],
            [
                'name' => 'Консервы икра из баклажанов обжаренных',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-баклажанов-обжаренных',
            ],
            [
                'name' => 'Консервы икра из кабачков консервы из уваренных кабачков стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-кабачков-консервы-из-уваренных-кабачков-стерилизованные',
            ],
            [
                'name' => 'Консервы икра из кабачков продукт из уваренных кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-кабачков-продукт-из-уваренных-кабачков',
            ],
            [
                'name' => 'Консервы икра из кабачков продукт из уваренных кабачков стерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-кабачков-продукт-из-уваренных-кабачков-стерилизованный',
            ],
            [
                'name' => 'Консервы икра из кабачков продукт из уваренных кабачков стерилизованный сорт высший гост 2654 2017',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-из-кабачков-продукт-из-уваренных-кабачков-стерилизованный-сорт-высший-гост-2654-2017',
            ],
            [
                'name' => 'Консервы икра овощная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-овощная',
            ],
            [
                'name' => 'Консервы икра овощная икра из кабачков обжаренных',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-икра-овощная-икра-из-кабачков-обжаренных',
            ],
            [
                'name' => 'Консервы кусковые',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-кусковые',
            ],
            [
                'name' => 'Консервы кусковые мясные стерилизованные говядина тушеная высший сорт гост 32125 2013',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-кусковые-мясные-стерилизованные-говядина-тушеная-высший-сорт-гост-32125-2013',
            ],
            [
                'name' => 'Консервы лечо',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-лечо',
            ],
            [
                'name' => 'Консервы лососевые натуральные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-лососевые-натуральные',
            ],
            [
                'name' => 'Консервированные стерилизованные маслины без косточек, ТУ БУ 809000581.004–2010',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-маслины-без-косточки-консервированные-стерилизованные-ту-by-809000581-004-2010',
            ],
            [
                'name' => 'Консервы молочные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-молочные',
            ],
            [
                'name' => 'Консервы мясные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные',
            ],
            [
                'name' => 'Консервы мясные для прикорма детей первого года жизни говядина гомогенизированные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-для-прикорма-детей-первого-года-жизни-говядина-гомогенизированные-стерилизованные',
            ],
            [
                'name' => 'Консервы мясные класс а пюре мясное детское для питания детей раннего возраста говядина с печенью пюреобразные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-класс-а-пюре-мясное-детское-для-питания-детей-раннего-возраста-говядина-с-печенью-пюреобразные-стерилизованные',
            ],
            [
                'name' => 'Консервы мясные кусковые стерилизованные говядина тушеная высший сорт гост 32125 2013',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-кусковые-стерилизованные-говядина-тушеная-высший-сорт-гост-32125-2013',
            ],
            [
                'name' => 'Консервы мясные кусковые стерилизованные гост 32125 2013',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-кусковые-стерилизованные-гост-32125-2013',
            ],
            [
                'name' => 'Консервы мясные кусковые стерилизованные свинина тушеная высший сорт гост 32125',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-кусковые-стерилизованные-свинина-тушеная-высший-сорт-гост-32125',
            ],
            [
                'name' => 'Консервы мясные стерилизованные кусковые свинина',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясные-стерилизованные-кусковые-свинина',
            ],
            [
                'name' => 'Консервы мясорастительные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясорастительные',
            ],
            [
                'name' => 'Консервы мясосодержащие',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-мясосодержащие',
            ],
            [
                'name' => 'Консервы натуральные горошек зеленый из мозговых сортов стерилизованный высший сорт гост р 54050 2010',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-горошек-зеленый-из-мозговых-сортов-стерилизованный-высший-сорт-гост-р-54050-2010',
            ],
            [
                'name' => 'Консервы натуральные горошек зелёный из мозговых сортов высший сорт стерилизованный гост р 54050 2010',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-горошек-зелёный-из-мозговых-сортов-высший-сорт-стерилизованный-гост-р-54050-2010',
            ],
            [
                'name' => 'Консервы натуральные горошек консервированный ту 9161 001 93822137 2014',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-горошек-консервированный-ту-9161-001-93822137-2014',
            ],
            [
                'name' => 'Консервы натуральные кукуруза сахарная в зернах в вакуумной упаковке гост р 53958 2010 сорт высший',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-кукуруза-сахарная-в-зернах-в-вакуумной-упаковке-гост-р-53958-2010-сорт-высший',
            ],
            [
                'name' => 'Консервы натуральные кукуруза сахарная в зёрнах в вакуумной упаковке высший сорт стерилизованная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-кукуруза-сахарная-в-зёрнах-в-вакуумной-упаковке-высший-сорт-стерилизованная',
            ],
            [
                'name' => 'Консервы натуральные стерилизованные горошек зеленый из мозговых сортов высший сорт гост р 54050 2010',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-стерилизованные-горошек-зеленый-из-мозговых-сортов-высший-сорт-гост-р-54050-2010',
            ],
            [
                'name' => 'Консервы натуральные стерилизованные горошек зелёный из мозговых сортов высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-стерилизованные-горошек-зелёный-из-мозговых-сортов-высший-сорт',
            ],
            [
                'name' => 'Консервы натуральные стерилизованные консервы горошек зеленый высший сорт гост р 54050 2010',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-стерилизованные-консервы-горошек-зеленый-высший-сорт-гост-р-54050-2010',
            ],
            [
                'name' => 'Консервы натуральные стерилизованные кукуруза сахарная в зернах в вакуумной упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-натуральные-стерилизованные-кукуруза-сахарная-в-зернах-в-вакуумной-упаковке',
            ],
            [
                'name' => 'Консервы нут',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-нут',
            ],
            [
                'name' => 'Консервы нут продукт стерилизованный',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-нут-продукт-стерилизованный',
            ],
            [
                'name' => 'Консервы нут продукт стерилизованный ту 10 39 17 010 31786750 2018',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-нут-продукт-стерилизованный-ту-10-39-17-010-31786750-2018',
            ],
            [
                'name' => 'Консервы овощи протертые',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощи-протертые',
            ],
            [
                'name' => 'Консервы овощные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные',
            ],
            [
                'name' => 'Консервы овощные из зерновой фасоли',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-из-зерновой-фасоли',
            ],
            [
                'name' => 'Консервы овощные из зерновой фасоли стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-из-зерновой-фасоли-стерилизованные',
            ],
            [
                'name' => 'Консервы овощные из зерновой фасоли стерилизованные красная фасоль в собственном соку',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-из-зерновой-фасоли-стерилизованные-красная-фасоль-в-собственном-соку',
            ],
            [
                'name' => 'Консервы овощные огурчики валдайские маринованные купеческие стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-огурчики-валдайские-маринованные-купеческие-стерилизованные',
            ],
            [
                'name' => 'Консервы овощные оливки зелёные без косточки сорта халкидики',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-оливки-зелёные-без-косточки-сорта-халкидики',
            ],
            [
                'name' => 'Консервы овощные оливки зелёные сорта халкидики фаршированные красным перцем',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-оливки-зелёные-сорта-халкидики-фаршированные-красным-перцем',
            ],
            [
                'name' => 'Консервы овощные пастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-пастеризованные',
            ],
            [
                'name' => 'Консервы овощные стерилизованные чечевица натуральная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-стерилизованные-чечевица-натуральная',
            ],
            [
                'name' => 'Консервы овощные фасоль натуральная красная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-фасоль-натуральная-красная',
            ],
            [
                'name' => 'Консервы овощные фасоль натуральная красная консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-овощные-фасоль-натуральная-красная-консервы-стерилизованные',
            ],
            [
                'name' => 'Консервы рыбные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-стерилизованные',
            ],
            [
                'name' => 'Консервы рыбные стерилизованные бычки обжаренные в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-стерилизованные-бычки-обжаренные-в-томатном-соусе',
            ],
            [
                'name' => 'Консервы рыбные стерилизованные гост 7452 2014 тунец натуральный',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-стерилизованные-гост-7452-2014-тунец-натуральный',
            ],
            [
                'name' => 'Консервы рыбные стерилизованные килька черноморская неразделанная в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-стерилизованные-килька-черноморская-неразделанная-в-томатном-соусе',
            ],
            [
                'name' => 'Консервы рыбные тунец бланшированный в масле',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-тунец-бланшированный-в-масле',
            ],
            [
                'name' => 'Консервы рыбные тунец рубленый в собственном соку консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-рыбные-тунец-рубленый-в-собственном-соку-консервы-стерилизованные',
            ],
            [
                'name' => 'Консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные',
            ],
            [
                'name' => 'Консервы стерилизованные горошек зеленый',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-горошек-зеленый',
            ],
            [
                'name' => 'Консервы стерилизованные горошек зеленый ту 9161 001 03227371 07',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-горошек-зеленый-ту-9161-001-03227371-07',
            ],
            [
                'name' => 'Консервы стерилизованные из обжаренных овощей икра из кабачков',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-из-обжаренных-овощей-икра-из-кабачков',
            ],
            [
                'name' => 'Консервы стерилизованные икра из кабачков обжаренных',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-икра-из-кабачков-обжаренных',
            ],
            [
                'name' => 'Консервы стерилизованные консервы из зерновой фасоли',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-консервы-из-зерновой-фасоли',
            ],
            [
                'name' => 'Консервы стерилизованные консервы из зерновой фасоли фасоль белая в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-консервы-из-зерновой-фасоли-фасоль-белая-в-томатном-соусе',
            ],
            [
                'name' => 'Консервы стерилизованные нут в пряном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-нут-в-пряном-соусе',
            ],
            [
                'name' => 'Консервы стерилизованные фасоль натуральная красная',
                'parent_id' => null,
                'source_tag' => 'ru:консервы-стерилизованные-фасоль-натуральная-красная',
            ],
            [
                'name' => 'Конфеты без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-без-сахара',
            ],
            [
                'name' => 'Конфеты без сахара с корпусом пралине покрытые шоколадной глазурью',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-без-сахара-с-корпусом-пралине-покрытые-шоколадной-глазурью',
            ],
            [
                'name' => 'Конфеты в коробках',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-в-коробках',
            ],
            [
                'name' => 'Конфеты глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-глазированные',
            ],
            [
                'name' => 'Конфеты со вкусом шоколада',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-со-вкусом-шоколада',
            ],
            [
                'name' => 'Конфеты со сливочной начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-со-сливочной-начинкой',
            ],
            [
                'name' => 'Конфеты типа птичье молоко',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-типа-птичье-молоко',
            ],
            [
                'name' => 'Конфеты шоколадные с молочными и фруктовыми корпусами',
                'parent_id' => null,
                'source_tag' => 'ru:конфеты-шоколадные-с-молочными-и-фруктовыми-корпусами',
            ],
            [
                'name' => 'Конфитюр',
                'parent_id' => null,
                'source_tag' => 'ru:конфитюр',
            ],
            [
                'name' => 'Концентрат квасного сусла содержание сухих веществ 30',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-квасного-сусла-содержание-сухих-веществ-30',
            ],
            [
                'name' => 'Концентрат пищевой обеденное блюдо',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-обеденное-блюдо',
            ],
            [
                'name' => 'Концентрат пищевой первого обеденного блюда с добавками',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-первого-обеденного-блюда-с-добавками',
            ],
            [
                'name' => 'Концентрат пищевой первое обеденное блюдо суп гороховый с беконом',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-первое-обеденное-блюдо-суп-гороховый-с-беконом',
            ],
            [
                'name' => 'Концентрат пищевой первое обеденное блюдо суп куриный',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-первое-обеденное-блюдо-суп-куриный',
            ],
            [
                'name' => 'Концентрат пищевой первое обеденное блюдо суп харчо по кавказски',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-первое-обеденное-блюдо-суп-харчо-по-кавказски',
            ],
            [
                'name' => 'Концентрат пищевой разрыхлитель теста',
                'parent_id' => null,
                'source_tag' => 'ru:концентрат-пищевой-разрыхлитель-теста',
            ],
            [
                'name' => 'Концентраты пищевые первых обеденных блюд',
                'parent_id' => null,
                'source_tag' => 'ru:концентраты-пищевые-первых-обеденных-блюд',
            ],
            [
                'name' => 'Концентраты пищевые первых обеденных блюд быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:концентраты-пищевые-первых-обеденных-блюд-быстрого-приготовления',
            ],
            [
                'name' => 'Коньяк',
                'parent_id' => null,
                'source_tag' => 'ru:коньяк',
            ],
            [
                'name' => 'Коржик',
                'parent_id' => null,
                'source_tag' => 'ru:коржик',
            ],
            [
                'name' => 'Коржик восточный',
                'parent_id' => null,
                'source_tag' => 'ru:коржик-восточный',
            ],
            [
                'name' => 'Коржик молочный',
                'parent_id' => null,
                'source_tag' => 'ru:коржик-молочный',
            ],
            [
                'name' => 'Корица',
                'parent_id' => null,
                'source_tag' => 'ru:корица',
            ],
            [
                'name' => 'Корица молотая',
                'parent_id' => null,
                'source_tag' => 'ru:корица-молотая',
            ],
            [
                'name' => 'Корнишоны маринованные',
                'parent_id' => null,
                'source_tag' => 'ru:корнишоны-маринованные',
            ],
            [
                'name' => 'Косметика',
                'parent_id' => null,
                'source_tag' => 'ru:косметика',
            ],
            [
                'name' => 'Кота',
                'parent_id' => null,
                'source_tag' => 'ru:кота',
            ],
            [
                'name' => 'Котлета',
                'parent_id' => null,
                'source_tag' => 'ru:котлета',
            ],
            [
                'name' => 'Котлета из индейки',
                'parent_id' => null,
                'source_tag' => 'ru:котлета-из-индейки',
            ],
            [
                'name' => 'Котлета из индейки на пару',
                'parent_id' => null,
                'source_tag' => 'ru:котлета-из-индейки-на-пару',
            ],
            [
                'name' => 'Котлета куриная',
                'parent_id' => null,
                'source_tag' => 'ru:котлета-куриная',
            ],
            [
                'name' => 'Котлеты',
                'parent_id' => null,
                'source_tag' => 'ru:котлеты',
            ],
            [
                'name' => 'Котлеты из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'ru:котлеты-из-мяса-птицы',
            ],
            [
                'name' => 'Котлеты капустные',
                'parent_id' => null,
                'source_tag' => 'ru:котлеты-капустные',
            ],
            [
                'name' => 'Котлеты куриные',
                'parent_id' => null,
                'source_tag' => 'ru:котлеты-куриные',
            ],
            [
                'name' => 'Кофе 3 в 1',
                'parent_id' => null,
                'source_tag' => 'ru:кофе-3-в-1',
            ],
            [
                'name' => 'Кофе «Монарх» 3 в 1 со вкусом малинового рафа',
                'parent_id' => null,
                'source_tag' => 'ru:кофе-3-в-1-monarch-малиновый-раф',
            ],
            [
                'name' => 'Кофе в зернах',
                'parent_id' => null,
                'source_tag' => 'ru:кофе-в-зернах',
            ],
            [
                'name' => 'Кофе растворимый гранулированный',
                'parent_id' => null,
                'source_tag' => 'ru:кофе-растворимый-гранулированный',
            ],
            [
                'name' => 'Кофейный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:кофейный-напиток',
            ],
            [
                'name' => 'Крабовая крошка',
                'parent_id' => null,
                'source_tag' => 'ru:крабовая-крошка',
            ],
            [
                'name' => 'Крабовое мясо имитация из сурими охлаждённое',
                'parent_id' => null,
                'source_tag' => 'ru:крабовое-мясо-имитация-из-сурими-охлаждённое',
            ],
            [
                'name' => 'Крабовые палочки замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:крабовые-палочки-замороженные',
            ],
            [
                'name' => 'Крабовые палочки охлаждённые',
                'parent_id' => null,
                'source_tag' => 'ru:крабовые-палочки-охлаждённые',
            ],
            [
                'name' => 'Красная фасоль в собственном соку',
                'parent_id' => null,
                'source_tag' => 'ru:красная-фасоль-в-собственном-соку',
            ],
            [
                'name' => 'Красное вино',
                'parent_id' => null,
                'source_tag' => 'ru:красное-вино',
            ],
            [
                'name' => 'Красный перец острый молотый',
                'parent_id' => null,
                'source_tag' => 'ru:красный-перец-острый-молотый',
            ],
            [
                'name' => 'Крахмал картофельный',
                'parent_id' => null,
                'source_tag' => 'ru:крахмал-картофельный',
            ],
            [
                'name' => 'Крекер',
                'parent_id' => null,
                'source_tag' => 'ru:крекер',
            ],
            [
                'name' => 'Крекер гост 14033',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-гост-14033',
            ],
            [
                'name' => 'Крекер забавные животные гост 14033',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-забавные-животные-гост-14033',
            ],
            [
                'name' => 'Крекер ржанои',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-ржанои',
            ],
            [
                'name' => 'Крекер ржанои с паприкои и перцем чили',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-ржанои-с-паприкои-и-перцем-чили',
            ],
            [
                'name' => 'Крекер ржанои с паприкои и перцем чили ту 9132 046 21728013 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-ржанои-с-паприкои-и-перцем-чили-ту-9132-046-21728013-2012',
            ],
            [
                'name' => 'Крекер ржанои с чесноком и каиенским перцем',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-ржанои-с-чесноком-и-каиенским-перцем',
            ],
            [
                'name' => 'Крекер ржанои с чесноком и каиенским перцем ту 9132 046 21728013 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-ржанои-с-чесноком-и-каиенским-перцем-ту-9132-046-21728013-2012',
            ],
            [
                'name' => 'Крекер с отрубями',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-с-отрубями',
            ],
            [
                'name' => 'Крекер с сыром',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-с-сыром',
            ],
            [
                'name' => 'Крекер сухое печенье из пшеничнои муки высшего сорта неглазированное с луком и сыром',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-сухое-печенье-из-пшеничнои-муки-высшего-сорта-неглазированное-с-луком-и-сыром',
            ],
            [
                'name' => 'Крекер сухое печенье классическии',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-сухое-печенье-классическии',
            ],
            [
                'name' => 'Крекер сухое печенье крендель малыи соленыи',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-сухое-печенье-крендель-малыи-соленыи',
            ],
            [
                'name' => 'Крекер сухое печенье крендель малыи соленыи ту 9132 003 80375903 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-сухое-печенье-крендель-малыи-соленыи-ту-9132-003-80375903-2012',
            ],
            [
                'name' => 'Крекер сухое печенье французскии хрустящии с кунжутом',
                'parent_id' => null,
                'source_tag' => 'ru:крекер-сухое-печенье-французскии-хрустящии-с-кунжутом',
            ],
            [
                'name' => 'Крекеры',
                'parent_id' => null,
                'source_tag' => 'ru:крекеры',
            ],
            [
                'name' => 'Крем для рук',
                'parent_id' => null,
                'source_tag' => 'ru:крем для рук',
            ],
            [
                'name' => 'Крендельки',
                'parent_id' => null,
                'source_tag' => 'ru:крендельки',
            ],
            [
                'name' => 'Крепкий и ароматный английский чай',
                'parent_id' => null,
                'source_tag' => 'ru:крепкий-и-ароматный-английский-чай',
            ],
            [
                'name' => 'Крепкий чёрный цейлонский чай',
                'parent_id' => null,
                'source_tag' => 'ru:крепкий-чёрный-цейлонский-чай',
            ],
            [
                'name' => 'Круассан',
                'parent_id' => null,
                'source_tag' => 'ru:круассан',
            ],
            [
                'name' => 'Круассаны',
                'parent_id' => null,
                'source_tag' => 'ru:круассаны',
            ],
            [
                'name' => 'Крупа',
                'parent_id' => null,
                'source_tag' => 'ru:крупа',
            ],
            [
                'name' => 'Крупа гречневая гост 5550 74',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-гост-5550-74',
            ],
            [
                'name' => 'Крупа гречневая продел быстроразваривающийся пропаренный гост р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-продел-быстроразваривающийся-пропаренный-гост-р-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-высший-сорт',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся гост р 55290 2012 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-гост-р-55290-2012-1-сорт',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся первый сорт гост р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-первый-сорт-гост-р-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся пропаренная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-пропаренная',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся пропаренная гост 55290 2012 высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-пропаренная-гост-55290-2012-высший-сорт',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся пропаренная гост р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-пропаренная-гост-р-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся пропаренная первый сорт гост 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-пропаренная-первый-сорт-гост-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразваривающаяся пропаренная первый сорт гост р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразваривающаяся-пропаренная-первый-сорт-гост-р-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица быстроразвивающаяся в пакетиках для варки гост р 55290 2012',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-быстроразвивающаяся-в-пакетиках-для-варки-гост-р-55290-2012',
            ],
            [
                'name' => 'Крупа гречневая ядрица гост 55290 2012 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-гост-55290-2012-1-сорт',
            ],
            [
                'name' => 'Крупа гречневая ядрица экстра',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-гречневая-ядрица-экстра',
            ],
            [
                'name' => 'Крупа кукурузная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-кукурузная',
            ],
            [
                'name' => 'Крупа кукурузная шлифованная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-кукурузная-шлифованная',
            ],
            [
                'name' => 'Крупа кукурузная шлифованная № 4',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-кукурузная-шлифованная-№-4',
            ],
            [
                'name' => 'Крупа манная м',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-манная-м',
            ],
            [
                'name' => 'Крупа манная марка м гост 7022 97',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-манная-марка-м-гост-7022-97',
            ],
            [
                'name' => 'Крупа манная марка т из твердых сортов пшеницы гост 7022 97',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-манная-марка-т-из-твердых-сортов-пшеницы-гост-7022-97',
            ],
            [
                'name' => 'Крупа манная марки м',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-манная-марки-м',
            ],
            [
                'name' => 'Крупа пшеничная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-пшеничная',
            ],
            [
                'name' => 'Крупа пшено шлифованное 1 сорта по гост 572 60',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-пшено-шлифованное-1-сорта-по-гост-572-60',
            ],
            [
                'name' => 'Крупа пшено шлифованное гост 572 60 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-пшено-шлифованное-гост-572-60-1-сорт',
            ],
            [
                'name' => 'Крупа пшено шлифованное сорт высший гост 572 6',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-пшено-шлифованное-сорт-высший-гост-572-6',
            ],
            [
                'name' => 'Крупа рис длиннозёрный шлифованный сорт 2 гост 6292 93',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рис-длиннозёрный-шлифованный-сорт-2-гост-6292-93',
            ],
            [
                'name' => 'Крупа рис круглозерный шлифованный первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рис-круглозерный-шлифованный-первый-сорт',
            ],
            [
                'name' => 'Крупа рисовая',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая',
            ],
            [
                'name' => 'Крупа рисовая фасованная белый круглозёрный рис кубань первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-фасованная-белый-круглозёрный-рис-кубань-первый-сорт',
            ],
            [
                'name' => 'Крупа рисовая шлифованная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная',
            ],
            [
                'name' => 'Крупа рисовая шлифованная гост 6292 93',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная-гост-6292-93',
            ],
            [
                'name' => 'Крупа рисовая шлифованная обработанная паром первый сорт ту 9294 001 33150217 96',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная-обработанная-паром-первый-сорт-ту-9294-001-33150217-96',
            ],
            [
                'name' => 'Крупа рисовая шлифованная обработанная паром рис золотистый длиннозёрный в пакетиках для варки',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная-обработанная-паром-рис-золотистый-длиннозёрный-в-пакетиках-для-варки',
            ],
            [
                'name' => 'Крупа рисовая шлифованная пропаренная',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная-пропаренная',
            ],
            [
                'name' => 'Крупа рисовая шлифованная рис среднезёрный первый сорт гост 6292 93',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-рисовая-шлифованная-рис-среднезёрный-первый-сорт-гост-6292-93',
            ],
            [
                'name' => 'Крупа ячменная перловая',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-ячменная-перловая',
            ],
            [
                'name' => 'Крупа ячменная перловая гост 5784 60',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-ячменная-перловая-гост-5784-60',
            ],
            [
                'name' => 'Крупа ячменная перловая номер 1 гост 5784 60',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-ячменная-перловая-номер-1-гост-5784-60',
            ],
            [
                'name' => 'Крупа ячменная перловая № 2',
                'parent_id' => null,
                'source_tag' => 'ru:крупа-ячменная-перловая-№-2',
            ],
            [
                'name' => 'Крупы пшено шлифованое',
                'parent_id' => null,
                'source_tag' => 'ru:крупы-пшено-шлифованое',
            ],
            [
                'name' => 'Крылышки',
                'parent_id' => null,
                'source_tag' => 'ru:крылышки',
            ],
            [
                'name' => 'Крылышки маринованные барбекю',
                'parent_id' => null,
                'source_tag' => 'ru:крылышки-маринованные-барбекю',
            ],
            [
                'name' => 'Кукуруза',
                'parent_id' => null,
                'source_tag' => 'ru:кукуруза',
            ],
            [
                'name' => 'Кукуруза сахарная',
                'parent_id' => null,
                'source_tag' => 'ru:кукуруза-сахарная',
            ],
            [
                'name' => 'Кукуруза сахарная в зернах в вакуумной упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:кукуруза-сахарная-в-зернах-в-вакуумной-упаковке',
            ],
            [
                'name' => 'Кукуруза сахарная консервы натуральные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:кукуруза-сахарная-консервы-натуральные-стерилизованные',
            ],
            [
                'name' => 'Кукуруза сладкая в зернах в вакуумной упаковке консервы натуральные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:кукуруза-сладкая-в-зернах-в-вакуумной-упаковке-консервы-натуральные-стерилизованные',
            ],
            [
                'name' => 'Кукурузная каша',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузная-каша',
            ],
            [
                'name' => 'Кукурузная крупа',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузная-крупа',
            ],
            [
                'name' => 'Кукурузные палочки',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузные-палочки',
            ],
            [
                'name' => 'Кукурузные палочки в сахарной пудре',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузные-палочки-в-сахарной-пудре',
            ],
            [
                'name' => 'Кукурузные сушки',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузные-сушки',
            ],
            [
                'name' => 'Кукурузные шарики',
                'parent_id' => null,
                'source_tag' => 'ru:кукурузные-шарики',
            ],
            [
                'name' => 'Кулинарные изделия мясосодержащие',
                'parent_id' => null,
                'source_tag' => 'ru:кулинарные изделия мясосодержащие',
            ],
            [
                'name' => 'Кулич',
                'parent_id' => null,
                'source_tag' => 'ru:кулич',
            ],
            [
                'name' => 'Куличи пасхальные',
                'parent_id' => null,
                'source_tag' => 'ru:куличи-пасхальные',
            ],
            [
                'name' => 'Культуры зернобобовые',
                'parent_id' => null,
                'source_tag' => 'ru:культуры-зернобобовые',
            ],
            [
                'name' => 'Кумыс',
                'parent_id' => null,
                'source_tag' => 'ru:кумыс',
            ],
            [
                'name' => 'Кунж',
                'parent_id' => null,
                'source_tag' => 'ru:кунж',
            ],
            [
                'name' => 'Кунжут чёрный семена',
                'parent_id' => null,
                'source_tag' => 'ru:кунжут-чёрный-семена',
            ],
            [
                'name' => 'Кур',
                'parent_id' => null,
                'source_tag' => 'ru:кур',
            ],
            [
                'name' => 'Куриные котлеты',
                'parent_id' => null,
                'source_tag' => 'ru:куриные-котлеты',
            ],
            [
                'name' => 'Куриные крылышки',
                'parent_id' => null,
                'source_tag' => 'ru:куриные-крылышки',
            ],
            [
                'name' => 'Куриные крылышки гриль',
                'parent_id' => null,
                'source_tag' => 'ru:куриные-крылышки-гриль',
            ],
            [
                'name' => 'Куриные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:куриные-полуфабрикаты',
            ],
            [
                'name' => 'Куриный бульон дегидратированный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:куриный-бульон-дегидратированный-продукт',
            ],
            [
                'name' => 'Курица с овощами',
                'parent_id' => null,
                'source_tag' => 'ru:курица-с-овощами',
            ],
            [
                'name' => 'Куски сельди',
                'parent_id' => null,
                'source_tag' => 'ru:куски-сельди',
            ],
            [
                'name' => 'Лаваш',
                'parent_id' => null,
                'source_tag' => 'ru:лаваш',
            ],
            [
                'name' => 'Лаваш армянский',
                'parent_id' => null,
                'source_tag' => 'ru:лаваш-армянский',
            ],
            [
                'name' => 'Лавровый лист',
                'parent_id' => null,
                'source_tag' => 'ru:лавровый-лист',
            ],
            [
                'name' => 'Лакомство для собак',
                'parent_id' => null,
                'source_tag' => 'ru:лакомство-для-собак',
            ],
            [
                'name' => 'Лапша быстрого приготовления по домашнему',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-быстрого-приготовления-по-домашнему',
            ],
            [
                'name' => 'Лапша быстрого приготовления по домашнему с говядиной',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-быстрого-приготовления-по-домашнему-с-говядиной',
            ],
            [
                'name' => 'Лапша группы а высшего сорта бешбармачная',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-группы-а-высшего-сорта-бешбармачная',
            ],
            [
                'name' => 'Лапша группы а высшего сорта лагманная',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-группы-а-высшего-сорта-лагманная',
            ],
            [
                'name' => 'Лапша группы в высшего сорта яичная',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-группы-в-высшего-сорта-яичная',
            ],
            [
                'name' => 'Лапша лагманная',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-лагманная',
            ],
            [
                'name' => 'Лапша яичная',
                'parent_id' => null,
                'source_tag' => 'ru:лапша-яичная',
            ],
            [
                'name' => 'Леденцы',
                'parent_id' => null,
                'source_tag' => 'ru:леденцы',
            ],
            [
                'name' => 'Леденцы барбарис',
                'parent_id' => null,
                'source_tag' => 'ru:леденцы-барбарис',
            ],
            [
                'name' => 'Лекарства',
                'parent_id' => null,
                'source_tag' => 'ru:лекарства',
            ],
            [
                'name' => 'Лепешка пита в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:лепешка-пита-в-упаковке',
            ],
            [
                'name' => 'Ливерная колбаса',
                'parent_id' => null,
                'source_tag' => 'ru:ливерная-колбаса',
            ],
            [
                'name' => 'Лосось атлантический суповой набор охлаждённый',
                'parent_id' => null,
                'source_tag' => 'ru:лосось-атлантический-суповой-набор-охлаждённый',
            ],
            [
                'name' => 'Лошадинное молоко',
                'parent_id' => null,
                'source_tag' => 'ru:лошадинное-молоко',
            ],
            [
                'name' => 'Лук зелёный',
                'parent_id' => null,
                'source_tag' => 'ru:лук-зелёный',
            ],
            [
                'name' => 'Луковые кольца',
                'parent_id' => null,
                'source_tag' => 'ru:луковые-кольца',
            ],
            [
                'name' => 'Мазайки',
                'parent_id' => null,
                'source_tag' => 'ru:мазайки',
            ],
            [
                'name' => 'Майонез 67',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-67',
            ],
            [
                'name' => 'Майонез высококалорийный провансаль гост 31761 2012 тр тс 024 2011 технический регламент на масложировую продукцию',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-высококалорийный-провансаль-гост-31761-2012-тр-тс-024-2011-технический-регламент-на-масложировую-продукцию',
            ],
            [
                'name' => 'Майонез живой провансаль 67',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-живой-провансаль-67',
            ],
            [
                'name' => 'Майонез низкокалорийный 35',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-низкокалорийный-35',
            ],
            [
                'name' => 'Майонез провансаль ежк',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-провансаль-ежк',
            ],
            [
                'name' => 'Майонез провансаль оливковый',
                'parent_id' => null,
                'source_tag' => 'ru:майонез-провансаль-оливковый',
            ],
            [
                'name' => 'Майонезный соус',
                'parent_id' => null,
                'source_tag' => 'ru:майонезный-соус',
            ],
            [
                'name' => 'Майонезный соус лёгкий массовая доля жира 15',
                'parent_id' => null,
                'source_tag' => 'ru:майонезный-соус-лёгкий-массовая-доля-жира-15',
            ],
            [
                'name' => 'Майонезный соус лёгкий массовая доля жира 15 гост 31761 2012',
                'parent_id' => null,
                'source_tag' => 'ru:майонезный-соус-лёгкий-массовая-доля-жира-15-гост-31761-2012',
            ],
            [
                'name' => 'Майонезный соус массовая доля жира 15',
                'parent_id' => null,
                'source_tag' => 'ru:майонезный-соус-массовая-доля-жира-15',
            ],
            [
                'name' => 'Макарон',
                'parent_id' => null,
                'source_tag' => 'ru:макарон',
            ],
            [
                'name' => 'Макаронные изделия высшего сорта группы в вермишель гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-высшего-сорта-группы-в-вермишель-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия гост 31743 2012 группа а высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-гост-31743-2012-группа-а-высший-сорт',
            ],
            [
                'name' => 'Макаронные изделия гост 31743 2012 группа а высший сорт мука из твердой пшеницы',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-гост-31743-2012-группа-а-высший-сорт-мука-из-твердой-пшеницы',
            ],
            [
                'name' => 'Макаронные изделия гост 31743 2012 группа а высший сорт спагетти',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-гост-31743-2012-группа-а-высший-сорт-спагетти',
            ],
            [
                'name' => 'Макаронные изделия группы Б высшего сорта, ГОСТ 31743–2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-b-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группа а высший сорт головоломки гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-а-высший-сорт-головоломки-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группа а высший сорт гост 31743 2012 перья',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-а-высший-сорт-гост-31743-2012-перья',
            ],
            [
                'name' => 'Макаронные изделия группа а высший сорт завитки гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-а-высший-сорт-завитки-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группа а высший сорт спагетти гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-а-высший-сорт-спагетти-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группа в высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группа-в-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группы а высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группы-а-высший-сорт',
            ],
            [
                'name' => 'Макаронные изделия группы в высшего сорта спагетти гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группы-в-высшего-сорта-спагетти-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия группы в высшего сорта спирали гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-группы-в-высшего-сорта-спирали-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия из муки пшеничной общего назначения',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-из-муки-пшеничной-общего-назначения',
            ],
            [
                'name' => 'Макаронные изделия капеллини из твёрдой пшеницы группы А высшего сорта, ГОСТ 31743–2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-из-твердых-сортов-пшеницы-группы-а-высшего-сорта-капеллини-capellini-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия из твердых сортов пшеницы лапша группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-из-твердых-сортов-пшеницы-лапша-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Макаронные изделия из твердых сортов пшеницы спирали группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:макаронные-изделия-из-твердых-сортов-пшеницы-спирали-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Макароны из красной чечевицы',
                'parent_id' => null,
                'source_tag' => 'ru:макароны-из-красной-чечевицы',
            ],
            [
                'name' => 'Макароны цельнозерновые',
                'parent_id' => null,
                'source_tag' => 'ru:макароны-цельнозерновые',
            ],
            [
                'name' => 'Манго',
                'parent_id' => null,
                'source_tag' => 'ru:манго',
            ],
            [
                'name' => 'Фасованные мандарины, 1 кг, код товара 34592, первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:мандарины-фасованные-1кг-plu-34592-товарный-сорт-1',
            ],
            [
                'name' => 'Манная крупа',
                'parent_id' => null,
                'source_tag' => 'ru:манная-крупа',
            ],
            [
                'name' => 'Манная крупа марки м',
                'parent_id' => null,
                'source_tag' => 'ru:манная-крупа-марки-м',
            ],
            [
                'name' => 'Маринованные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:маринованные-изделия',
            ],
            [
                'name' => 'Мармелад',
                'parent_id' => null,
                'source_tag' => 'ru:мармелад',
            ],
            [
                'name' => 'Маслины целые с косточками',
                'parent_id' => null,
                'source_tag' => 'ru:маслины-целые-с-косточками',
            ],
            [
                'name' => 'Маслины чёрные целые с косточками',
                'parent_id' => null,
                'source_tag' => 'ru:маслины-чёрные-целые-с-косточками',
            ],
            [
                'name' => 'Масло ильинское растительно сливочное 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-ильинское-растительно-сливочное-82',
            ],
            [
                'name' => 'Масло крестьянское сладкосливочное несолёное массовая доля жира 72',
                'parent_id' => null,
                'source_tag' => 'ru:масло-крестьянское-сладкосливочное-несолёное-массовая-доля-жира-72',
            ],
            [
                'name' => 'Масло подсолнечное марки рафинированное дезодорированное вымороженное высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-марки-рафинированное-дезодорированное-вымороженное-высший-сорт',
            ],
            [
                'name' => 'Масло подсолнечное марки рафинированное дезодорированное вымороженное высший сорт гост 1129 2013',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-марки-рафинированное-дезодорированное-вымороженное-высший-сорт-гост-1129-2013',
            ],
            [
                'name' => 'Масло подсолнечное нерафинированное вымороженное первый сорт гост 1129 2013',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-нерафинированное-вымороженное-первый-сорт-гост-1129-2013',
            ],
            [
                'name' => 'Масло подсолнечное нерафинированное высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-нерафинированное-высший-сорт',
            ],
            [
                'name' => 'Масло подсолнечное нерафинированное первый сорт вымороженное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-нерафинированное-первый-сорт-вымороженное',
            ],
            [
                'name' => 'Масло подсолнечное нерафинированное первый сорт гост 1129 2013',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-нерафинированное-первый-сорт-гост-1129-2013',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное вымороженное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-рафинированное-дезодорированное-вымороженное',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное вымороженное 1 сорт гост 1129 2013',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-рафинированное-дезодорированное-вымороженное-1-сорт-гост-1129-2013',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное вымороженное высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-рафинированное-дезодорированное-вымороженное-высший-сорт',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное вымороженное первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-рафинированное-дезодорированное-вымороженное-первый-сорт',
            ],
            [
                'name' => 'Масло подсолнечное рафинированное дезодорированное первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:масло-подсолнечное-рафинированное-дезодорированное-первый-сорт',
            ],
            [
                'name' => 'Масло растительное нерафинированное целительное смесь кукурузного горчичного и тыквенного масел',
                'parent_id' => null,
                'source_tag' => 'ru:масло-растительное-нерафинированное-целительное-смесь-кукурузного-горчичного-и-тыквенного-масел',
            ],
            [
                'name' => 'Масло растительное рапсово подсолнечное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-растительное-рапсово-подсолнечное',
            ],
            [
                'name' => 'Масло растительное рапсово подсолнечное рафинированное дезодорированное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-растительное-рапсово-подсолнечное-рафинированное-дезодорированное',
            ],
            [
                'name' => 'Масло растительное рафинированное дезодорированное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-растительное-рафинированное-дезодорированное',
            ],
            [
                'name' => 'Масло растительное смесь подсолнечно оливковая',
                'parent_id' => null,
                'source_tag' => 'ru:масло-растительное-смесь-подсолнечно-оливковая',
            ],
            [
                'name' => 'Масло сладко сливочное 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-82',
            ],
            [
                'name' => 'Масло сладко сливочное несоленое',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-несоленое',
            ],
            [
                'name' => 'Масло сладко сливочное несоленое 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-несоленое-82',
            ],
            [
                'name' => 'Масло сладко сливочное несоленое массовая доля жира 72',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-несоленое-массовая-доля-жира-72',
            ],
            [
                'name' => 'Масло сладко сливочное несоленое с массовой долей жира 61 5',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-несоленое-с-массовой-долей-жира-61-5',
            ],
            [
                'name' => 'Масло сладко сливочное традиционное несоленое высший сорт массовая доля жира 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сладко-сливочное-традиционное-несоленое-высший-сорт-массовая-доля-жира-82',
            ],
            [
                'name' => 'Масло сливочное 72',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-72',
            ],
            [
                'name' => 'Масло сливочное из пастеризованных сливок',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-из-пастеризованных-сливок',
            ],
            [
                'name' => 'Масло сливочное крестьянское высший сорт гост 32261 2013 массовая доля жира 72',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-крестьянское-высший-сорт-гост-32261-2013-массовая-доля-жира-72',
            ],
            [
                'name' => 'Масло сливочное крестьянское массовая доля жира 72',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-крестьянское-массовая-доля-жира-72',
            ],
            [
                'name' => 'Масло сливочное массовой долей жира 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-массовой-долей-жира-82',
            ],
            [
                'name' => 'Масло сливочное несоленое массовая доля жира 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-несоленое-массовая-доля-жира-82',
            ],
            [
                'name' => 'Масло сливочное несолёное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-несолёное',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное крестьянское несоленое',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-сладко-сливочное-крестьянское-несоленое',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное несоленое традиционное с массовой долей жира 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-сладко-сливочное-несоленое-традиционное-с-массовой-долей-жира-82',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное несолёное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-сладко-сливочное-несолёное',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное с массовой долей жира от 50 до 79',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-сладко-сливочное-с-массовой-долей-жира-от-50-до-79',
            ],
            [
                'name' => 'Масло сливочное сладко сливочное с массовой долей жира от 80 до 85',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-сладко-сливочное-с-массовой-долей-жира-от-80-до-85',
            ],
            [
                'name' => 'Масло сливочное традиционное из свежих сливок массовая доля жира 82',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-традиционное-из-свежих-сливок-массовая-доля-жира-82',
            ],
            [
                'name' => 'Масло сливочное шоколадное массовая доля жира 62',
                'parent_id' => null,
                'source_tag' => 'ru:масло-сливочное-шоколадное-массовая-доля-жира-62',
            ],
            [
                'name' => 'Масло топленое массовая доля жира 99 гост 32262 2013',
                'parent_id' => null,
                'source_tag' => 'ru:масло-топленое-массовая-доля-жира-99-гост-32262-2013',
            ],
            [
                'name' => 'Масло шоколадное',
                'parent_id' => null,
                'source_tag' => 'ru:масло-шоколадное',
            ],
            [
                'name' => 'Масса творожная',
                'parent_id' => null,
                'source_tag' => 'ru:масса-творожная',
            ],
            [
                'name' => 'Масса творожная особая с изюмом',
                'parent_id' => null,
                'source_tag' => 'ru:масса-творожная-особая-с-изюмом',
            ],
            [
                'name' => 'Масса творожная особая с изюмом 23 гост 31680 2012',
                'parent_id' => null,
                'source_tag' => 'ru:масса-творожная-особая-с-изюмом-23-гост-31680-2012',
            ],
            [
                'name' => 'Масса творожная с варёной сгущёнкой',
                'parent_id' => null,
                'source_tag' => 'ru:масса-творожная-с-варёной-сгущёнкой',
            ],
            [
                'name' => 'Масса творожная с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:масса-творожная-с-начинкой',
            ],
            [
                'name' => 'Массовая доля жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:массовая-доля-жира-8',
            ],
            [
                'name' => 'Маффин',
                'parent_id' => null,
                'source_tag' => 'ru:маффин',
            ],
            [
                'name' => 'Маффины',
                'parent_id' => null,
                'source_tag' => 'ru:маффины',
            ],
            [
                'name' => 'Мацони',
                'parent_id' => null,
                'source_tag' => 'ru:мацони',
            ],
            [
                'name' => 'Мед',
                'parent_id' => null,
                'source_tag' => 'ru:мед',
            ],
            [
                'name' => 'Мед цветочный',
                'parent_id' => null,
                'source_tag' => 'ru:мед-цветочный',
            ],
            [
                'name' => 'Медведь любимый',
                'parent_id' => null,
                'source_tag' => 'ru:медведь-любимый',
            ],
            [
                'name' => 'Медовуха',
                'parent_id' => null,
                'source_tag' => 'ru:медовуха',
            ],
            [
                'name' => 'Меренга',
                'parent_id' => null,
                'source_tag' => 'ru:меренга',
            ],
            [
                'name' => 'Мираторг',
                'parent_id' => null,
                'source_tag' => 'ru:мираторг',
            ],
            [
                'name' => 'Можно',
                'parent_id' => null,
                'source_tag' => 'ru:можно',
            ],
            [
                'name' => 'Мои',
                'parent_id' => null,
                'source_tag' => 'ru:мои',
            ],
            [
                'name' => 'Молоко 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-1',
            ],
            [
                'name' => 'Молоко 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-2',
            ],
            [
                'name' => 'Молоко 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-3',
            ],
            [
                'name' => 'Молоко для питания детей дошкольного и школьного возраста',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-для-питания-детей-дошкольного-и-школьного-возраста',
            ],
            [
                'name' => 'Молоко для питания детей дошкольного и школьного возраста 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-для-питания-детей-дошкольного-и-школьного-возраста-3',
            ],
            [
                'name' => 'Молоко кобылицы',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-кобылицы',
            ],
            [
                'name' => 'Молоко концентрированное стерилизованное экстра с массовой долей жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-концентрированное-стерилизованное-экстра-с-массовой-долей-жира-8',
            ],
            [
                'name' => 'Молоко нормализованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-нормализованное',
            ],
            [
                'name' => 'Молоко пастеризованное питьевое 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-пастеризованное-питьевое-2',
            ],
            [
                'name' => 'Молоко питьевое',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое',
            ],
            [
                'name' => 'Молоко питьевое 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-2',
            ],
            [
                'name' => 'Молоко питьевое низколактозное ультрапастеризованное с массовой долей жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-низколактозное-ультрапастеризованное-с-массовой-долей-жира-1',
            ],
            [
                'name' => 'Молоко питьевое пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое пастеризованное с массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-пастеризованное-с-массовой-долей-жира-2',
            ],
            [
                'name' => 'Молоко питьевое пастеризованное с массовой долей жира 2 5',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-пастеризованное-с-массовой-долей-жира-2-5',
            ],
            [
                'name' => 'Молоко питьевое пастеризованное с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-пастеризованное-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-1',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 1.5% пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-1-5-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 1.5 % ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-1-5-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 1 пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-1-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-2',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 2.5% пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-2-5-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 2.5 % ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-2-5-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3.2% пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3-2-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3.2 % ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3-2-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3.5% пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3-5-пастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3.5 % ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3-5-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира 3.6 % ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-3-6-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира от 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-от-1',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира от 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-от-3',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира от 4 7 до 7',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-от-4-7-до-7',
            ],
            [
                'name' => 'Молоко питьевое с массовой долей жира от 4 7 до 7 ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-с-массовой-долей-жира-от-4-7-до-7-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое стерилизованное с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-стерилизованное-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое топлёное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-топлёное',
            ],
            [
                'name' => 'Молоко питьевое топлёное 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-топлёное-3',
            ],
            [
                'name' => 'Молоко питьевое топлёное 4',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-топлёное-4',
            ],
            [
                'name' => 'Молоко питьевое топлёное массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-топлёное-массовая-доля-жира-3',
            ],
            [
                'name' => 'Молоко питьевое топлёное с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-топлёное-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное гост 31450 2013 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-гост-31450-2013-1',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное гост 31450 2013 массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-гост-31450-2013-массовая-доля-жира-3',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное массовая доля жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-массовая-доля-жира-1',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное массовая доля жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-массовая-доля-жира-2',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-массовая-доля-жира-3',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное с массовой долей жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-с-массовой-долей-жира-1',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное с массовой долей жира 6',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-с-массовой-долей-жира-6',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное с массоой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-с-массоой-долей-жира-3',
            ],
            [
                'name' => 'Молоко питьевое ультрапастеризованное ультравысокотемпературно обработанное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-ультрапастеризованное-ультравысокотемпературно-обработанное',
            ],
            [
                'name' => 'Молоко питьевое цельное пастеризованное с массовой долей жира от 3 4 до 6',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-питьевое-цельное-пастеризованное-с-массовой-долей-жира-от-3-4-до-6',
            ],
            [
                'name' => 'Молоко сгущенное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-сгущенное',
            ],
            [
                'name' => 'Молоко сгущённое с сахаром варёное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-сгущённое-с-сахаром-варёное',
            ],
            [
                'name' => 'Молоко сухое обезжиренное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-сухое-обезжиренное',
            ],
            [
                'name' => 'Молоко топлёное питьевое 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-топлёное-питьевое-3',
            ],
            [
                'name' => 'Молоко ультрапастеризованное 2',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-ультрапастеризованное-2',
            ],
            [
                'name' => 'Молоко цельное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное',
            ],
            [
                'name' => 'Молоко цельное отборное питьевое пастеризованное с массовой долей жира от 3',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-отборное-питьевое-пастеризованное-с-массовой-долей-жира-от-3',
            ],
            [
                'name' => 'Молоко цельное питьевое пастеризованное с массовой долей жира от 3 6 до 4',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-питьевое-пастеризованное-с-массовой-долей-жира-от-3-6-до-4',
            ],
            [
                'name' => 'Молоко цельное сгущенное',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-сгущенное',
            ],
            [
                'name' => 'Молоко цельное сгущенное с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-сгущенное-с-сахаром',
            ],
            [
                'name' => 'Молоко цельное сгущенное с сахаром гост 31688 2012 массовая доля жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-сгущенное-с-сахаром-гост-31688-2012-массовая-доля-жира-8',
            ],
            [
                'name' => 'Молоко цельное сгущённое с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-сгущённое-с-сахаром',
            ],
            [
                'name' => 'Молоко цельное сгущённое с сахаром массовая доля жира 8',
                'parent_id' => null,
                'source_tag' => 'ru:молоко-цельное-сгущённое-с-сахаром-массовая-доля-жира-8',
            ],
            [
                'name' => 'Молотый растворимый кофе',
                'parent_id' => null,
                'source_tag' => 'ru:молотый-растворимый-кофе',
            ],
            [
                'name' => 'Молочка',
                'parent_id' => null,
                'source_tag' => 'ru:молочка',
            ],
            [
                'name' => 'Молочна продукция',
                'parent_id' => null,
                'source_tag' => 'ru:молочна-продукция',
            ],
            [
                'name' => 'Молочная',
                'parent_id' => null,
                'source_tag' => 'ru:молочная',
            ],
            [
                'name' => 'Молочная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:молочная продукция',
            ],
            [
                'name' => 'Молочная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:молочная-продукция',
            ],
            [
                'name' => 'Молочное',
                'parent_id' => null,
                'source_tag' => 'ru:молочное',
            ],
            [
                'name' => 'Молочные коктейли',
                'parent_id' => null,
                'source_tag' => 'ru:молочные-коктейли',
            ],
            [
                'name' => 'Молочные сосиски',
                'parent_id' => null,
                'source_tag' => 'ru:молочные-сосиски',
            ],
            [
                'name' => 'Молочный десерт',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-десерт',
            ],
            [
                'name' => 'Молочный и белый шоколад с начинкой с кокосовой стружкой и вафлей',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-и-белый-шоколад-с-начинкой-с-кокосовой-стружкой-и-вафлей',
            ],
            [
                'name' => 'Молочный коктейль',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-коктейль',
            ],
            [
                'name' => 'Молочный коктейль с клубникой',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-коктейль-с-клубникой',
            ],
            [
                'name' => 'Молочный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-напиток',
            ],
            [
                'name' => 'Молочный напиток с фруктовым соком',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-напиток-с-фруктовым-соком',
            ],
            [
                'name' => 'Молочный шоколад с добавлением кофе',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-шоколад-с-добавлением-кофе',
            ],
            [
                'name' => 'Молочный шоколад с изюмом и фундуком',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-шоколад-с-изюмом-и-фундуком',
            ],
            [
                'name' => 'Молочный шоколад с фундуком в карамели дрбленвм миндалем и дробленым пеканом',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-шоколад-с-фундуком-в-карамели-дрбленвм-миндалем-и-дробленым-пеканом',
            ],
            [
                'name' => 'Молочный шоколад с хрустящей вафлей',
                'parent_id' => null,
                'source_tag' => 'ru:молочный-шоколад-с-хрустящей-вафлей',
            ],
            [
                'name' => 'Моментальная овсяная каша',
                'parent_id' => null,
                'source_tag' => 'ru:моментальная-овсяная-каша',
            ],
            [
                'name' => 'Монпасье',
                'parent_id' => null,
                'source_tag' => 'ru:монпасье',
            ],
            [
                'name' => 'Морепродукты',
                'parent_id' => null,
                'source_tag' => 'ru:морепродукты',
            ],
            [
                'name' => 'Морковные котлеты',
                'parent_id' => null,
                'source_tag' => 'ru:морковные-котлеты',
            ],
            [
                'name' => 'Морковь по корейски',
                'parent_id' => null,
                'source_tag' => 'ru:морковь-по-корейски',
            ],
            [
                'name' => 'Мороженое в вафельном стаканчике',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-в-вафельном-стаканчике',
            ],
            [
                'name' => 'Мороженое пломбир',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир',
            ],
            [
                'name' => 'Мороженое пломбир ванильный в сахарном вафельном рожке с шоколадной глазурью',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир-ванильный-в-сахарном-вафельном-рожке-с-шоколадной-глазурью',
            ],
            [
                'name' => 'Мороженое пломбир ванильный во взбитой шоколадной глазури массовая доля жира в молочной части продукта 12',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир-ванильный-во-взбитой-шоколадной-глазури-массовая-доля-жира-в-молочной-части-продукта-12',
            ],
            [
                'name' => 'Мороженое пломбир с ароматом фисташки в вафельном рожке',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир-с-ароматом-фисташки-в-вафельном-рожке',
            ],
            [
                'name' => 'Мороженое пломбир с фисташковой пастой',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир-с-фисташковой-пастой',
            ],
            [
                'name' => 'Мороженое пломбир шоколадный с кусочками шоколада',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-пломбир-шоколадный-с-кусочками-шоколада',
            ],
            [
                'name' => 'Мороженое с заменителем молочного жира шоколадное в вафельном стаканчике',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-с-заменителем-молочного-жира-шоколадное-в-вафельном-стаканчике',
            ],
            [
                'name' => 'Мороженое эскимо пломбир ванильный в шоколадной глазури',
                'parent_id' => null,
                'source_tag' => 'ru:мороженое-эскимо-пломбир-ванильный-в-шоколадной-глазури',
            ],
            [
                'name' => 'Морс',
                'parent_id' => null,
                'source_tag' => 'ru:морс',
            ],
            [
                'name' => 'Морс из винограда',
                'parent_id' => null,
                'source_tag' => 'ru:морс-из-винограда',
            ],
            [
                'name' => 'Морская капуста',
                'parent_id' => null,
                'source_tag' => 'ru:морская капуста',
            ],
            [
                'name' => 'Морская капуста',
                'parent_id' => null,
                'source_tag' => 'ru:морская-капуста',
            ],
            [
                'name' => 'Морская капуста в кунжутном масле',
                'parent_id' => null,
                'source_tag' => 'ru:морская-капуста-в-кунжутном-масле',
            ],
            [
                'name' => 'Мсясо',
                'parent_id' => null,
                'source_tag' => 'ru:мсясо',
            ],
            [
                'name' => 'Мука пшеничная хлебопекарная высшего сорта гост р 52189 2003',
                'parent_id' => null,
                'source_tag' => 'ru:мука-пшеничная-хлебопекарная-высшего-сорта-гост-р-52189-2003',
            ],
            [
                'name' => 'Мука пшеничная хлебопекарная высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:мука-пшеничная-хлебопекарная-высший-сорт',
            ],
            [
                'name' => 'Мука пшеничная хлебопекарная высший сорт гост р 52189 2003',
                'parent_id' => null,
                'source_tag' => 'ru:мука-пшеничная-хлебопекарная-высший-сорт-гост-р-52189-2003',
            ],
            [
                'name' => 'Мука пшеничная хлебопекарная сорт экстра гост р 52189 2003',
                'parent_id' => null,
                'source_tag' => 'ru:мука-пшеничная-хлебопекарная-сорт-экстра-гост-р-52189-2003',
            ],
            [
                'name' => 'Мука пшеничная цельнозерновая тонкого помола',
                'parent_id' => null,
                'source_tag' => 'ru:мука-пшеничная-цельнозерновая-тонкого-помола',
            ],
            [
                'name' => 'Мультизлаковая каша',
                'parent_id' => null,
                'source_tag' => 'ru:мультизлаковая-каша',
            ],
            [
                'name' => 'Мусс яблочный',
                'parent_id' => null,
                'source_tag' => 'ru:мусс-яблочный',
            ],
            [
                'name' => 'Мучное',
                'parent_id' => null,
                'source_tag' => 'ru:мучное',
            ],
            [
                'name' => 'Мучные восточные сладости',
                'parent_id' => null,
                'source_tag' => 'ru:мучные-восточные-сладости',
            ],
            [
                'name' => 'Мучные кондитерские изделия',
                'parent_id' => null,
                'source_tag' => 'ru:мучные-кондитерские-изделия',
            ],
            [
                'name' => 'Мягкие вафли',
                'parent_id' => null,
                'source_tag' => 'ru:мягкие-вафли',
            ],
            [
                'name' => 'Мягкие вафли с суфле и карамелью',
                'parent_id' => null,
                'source_tag' => 'ru:мягкие-вафли-с-суфле-и-карамелью',
            ],
            [
                'name' => 'Мягкий творог',
                'parent_id' => null,
                'source_tag' => 'ru:мягкий творог',
            ],
            [
                'name' => 'Мягкий брынзовый сыр',
                'parent_id' => null,
                'source_tag' => 'ru:мягкий-брынзовый-сыр',
            ],
            [
                'name' => 'Мягкий брынзовый сыр с массовой долей жира в пересчёте на сухое вещество 45',
                'parent_id' => null,
                'source_tag' => 'ru:мягкий-брынзовый-сыр-с-массовой-долей-жира-в-пересчёте-на-сухое-вещество-45',
            ],
            [
                'name' => 'Мягкий сыр',
                'parent_id' => null,
                'source_tag' => 'ru:мягкий-сыр',
            ],
            [
                'name' => 'Мягкий творог',
                'parent_id' => null,
                'source_tag' => 'ru:мягкий-творог',
            ],
            [
                'name' => 'Мясной продукт',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт',
            ],
            [
                'name' => 'Мясной продукт из свинины вареный категории а ветчина для завтрака в у 290 гр гост 31790 2012',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-из-свинины-вареный-категории-а-ветчина-для-завтрака-в-у-290-гр-гост-31790-2012',
            ],
            [
                'name' => 'Мясной продукт изделие колбасное вареное сосиски со сливками ту 9213 013 31868363 05',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-изделие-колбасное-вареное-сосиски-со-сливками-ту-9213-013-31868363-05',
            ],
            [
                'name' => 'Мясной продукт колбасное изделие варено копченое колбаса варено копченая',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-колбасное-изделие-варено-копченое-колбаса-варено-копченая',
            ],
            [
                'name' => 'Мясной продукт колбасное изделие варено копченое сервелат мускатный колбаса в к в у охл',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-колбасное-изделие-варено-копченое-сервелат-мускатный-колбаса-в-к-в-у-охл',
            ],
            [
                'name' => 'Мясной продукт колбасное изделие вареное колбаса докторская стародворская',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-колбасное-изделие-вареное-колбаса-докторская-стародворская',
            ],
            [
                'name' => 'Мясной продукт продукт из свинины свинина ароматная копчено вареная охлажденная вакуум 1 2',
                'parent_id' => null,
                'source_tag' => 'ru:мясной-продукт-продукт-из-свинины-свинина-ароматная-копчено-вареная-охлажденная-вакуум-1-2',
            ],
            [
                'name' => 'Мясные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:мясные-изделия',
            ],
            [
                'name' => 'Мясные консервы',
                'parent_id' => null,
                'source_tag' => 'ru:мясные-консервы',
            ],
            [
                'name' => 'Мясные полуфабрикаты в тесте',
                'parent_id' => null,
                'source_tag' => 'ru:мясные-полуфабрикаты-в-тесте',
            ],
            [
                'name' => 'Мясные продукты',
                'parent_id' => null,
                'source_tag' => 'ru:мясные-продукты',
            ],
            [
                'name' => 'Мясные чипсы',
                'parent_id' => null,
                'source_tag' => 'ru:мясные-чипсы',
            ],
            [
                'name' => 'Мясо содержащие полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:мясо содержащие полуфабрикаты',
            ],
            [
                'name' => 'Мясо индейки',
                'parent_id' => null,
                'source_tag' => 'ru:мясо-индейки',
            ],
            [
                'name' => 'Мёд натуральный цветочный луговой',
                'parent_id' => null,
                'source_tag' => 'ru:мёд-натуральный-цветочный-луговой',
            ],
            [
                'name' => 'Мёд натуральный цветочный фасованный',
                'parent_id' => null,
                'source_tag' => 'ru:мёд-натуральный-цветочный-фасованный',
            ],
            [
                'name' => 'Мёд разнотравье',
                'parent_id' => null,
                'source_tag' => 'ru:мёд-разнотравье',
            ],
            [
                'name' => 'Мёд с женьшенем',
                'parent_id' => null,
                'source_tag' => 'ru:мёд-с-женьшенем',
            ],
            [
                'name' => 'Мёд с цветочной пыльцой',
                'parent_id' => null,
                'source_tag' => 'ru:мёд-с-цветочной-пыльцой',
            ],
            [
                'name' => 'Наггетсы рыбные',
                'parent_id' => null,
                'source_tag' => 'ru:наггетсы-рыбные',
            ],
            [
                'name' => 'Напитки винные',
                'parent_id' => null,
                'source_tag' => 'ru:напитки-винные',
            ],
            [
                'name' => 'Напитки кисломолочные фруктовые с массовой долей жира не более 9',
                'parent_id' => null,
                'source_tag' => 'ru:напитки-кисломолочные-фруктовые-с-массовой-долей-жира-не-более-9',
            ],
            [
                'name' => 'Напитки сокосодержащие фруктовые и фруктово овощные для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:напитки-сокосодержащие-фруктовые-и-фруктово-овощные-для-детского-питания',
            ],
            [
                'name' => 'Напитки сокосодержащие цитрусовые для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:напитки-сокосодержащие-цитрусовые-для-детского-питания',
            ],
            [
                'name' => 'Напиток',
                'parent_id' => null,
                'source_tag' => 'ru:напиток',
            ],
            [
                'name' => 'Напиток безалкогольный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный',
            ],
            [
                'name' => 'Напиток безалкогольный на ароматизаторах сильногазированный со вкусом тархуна тархун',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный-на-ароматизаторах-сильногазированный-со-вкусом-тархуна-тархун',
            ],
            [
                'name' => 'Напиток безалкогольный сильногазированный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный-сильногазированный',
            ],
            [
                'name' => 'Сильногазированный безалкогольный напиток «Фрустайл» со вкусом лимона и лайма',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный-сильногазированный-frustyle-со-вкусом-лемон-лайм',
            ],
            [
                'name' => 'Напиток безалкогольный сильногазированный ароматизированный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный-сильногазированный-ароматизированный',
            ],
            [
                'name' => 'Напиток безалкогольный сильногазированный со вкусом ананаса и груши',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-безалкогольный-сильногазированный-со-вкусом-ананаса-и-груши',
            ],
            [
                'name' => 'Напиток быстрорастворимый',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-быстрорастворимый',
            ],
            [
                'name' => 'Напиток газированный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-газированный',
            ],
            [
                'name' => 'Напиток кисломолочный айран с массовой долей жира 0',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-кисломолочный-айран-с-массовой-долей-жира-0',
            ],
            [
                'name' => 'Напиток кисломолочный с соком и пюре обогащённый пробиотическими микроорганизмами витаминами и минеральными веществами массовая доля жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-кисломолочный-с-соком-и-пюре-обогащённый-пробиотическими-микроорганизмами-витаминами-и-минеральными-веществами-массовая-доля-жира-1',
            ],
            [
                'name' => 'Напиток кисломолочный тан с массовой долей жира 0',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-кисломолочный-тан-с-массовой-долей-жира-0',
            ],
            [
                'name' => 'Напиток клисломолочный на основе пахты массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-клисломолочный-на-основе-пахты-массовой-долей-жира-2',
            ],
            [
                'name' => 'Напиток растворимый порошкообразный из цикория',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-растворимый-порошкообразный-из-цикория',
            ],
            [
                'name' => 'Напиток сильногазированный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сильногазированный',
            ],
            [
                'name' => 'Напиток сокосодержащий из шиповника',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сокосодержащий-из-шиповника',
            ],
            [
                'name' => 'Напиток сывороточно молочный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточно-молочный',
            ],
            [
                'name' => 'Напиток сывороточно молочный с соком',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточно-молочный-с-соком',
            ],
            [
                'name' => 'Напиток сывороточный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный с соком',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный-с-соком',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный с соком апельсина и манго',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный-с-соком-апельсина-и-манго',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный с соком арбуза и дыни',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный-с-соком-арбуза-и-дыни',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный с соком яблока граната лайма',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный-с-соком-яблока-граната-лайма',
            ],
            [
                'name' => 'Напиток сывороточный пастеризованный с соком яблока клубники малины',
                'parent_id' => null,
                'source_tag' => 'ru:напиток-сывороточный-пастеризованный-с-соком-яблока-клубники-малины',
            ],
            [
                'name' => 'Настойка горькая на солодовом спирте',
                'parent_id' => null,
                'source_tag' => 'ru:настойка-горькая-на-солодовом-спирте',
            ],
            [
                'name' => 'Натуральное мыло',
                'parent_id' => null,
                'source_tag' => 'ru:натуральное-мыло',
            ],
            [
                'name' => 'Натуральные рыбные консервы с добавлением масла стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:натуральные-рыбные-консервы-с-добавлением-масла-стерилизованные',
            ],
            [
                'name' => 'Национальное кондитерское изделие чак чак',
                'parent_id' => null,
                'source_tag' => 'ru:национальное-кондитерское-изделие-чак-чак',
            ],
            [
                'name' => 'Не требующие варки',
                'parent_id' => null,
                'source_tag' => 'ru:не требующие варки',
            ],
            [
                'name' => 'Не знаю',
                'parent_id' => null,
                'source_tag' => 'ru:не-знаю',
            ],
            [
                'name' => 'Не требующее варки моментальная овсяная каша',
                'parent_id' => null,
                'source_tag' => 'ru:не-требующее-варки-моментальная-овсяная-каша',
            ],
            [
                'name' => 'Не требующее варки моментальная овсяная каша с яблоками',
                'parent_id' => null,
                'source_tag' => 'ru:не-требующее-варки-моментальная-овсяная-каша-с-яблоками',
            ],
            [
                'name' => 'Негазированная питьевая артезианская вода',
                'parent_id' => null,
                'source_tag' => 'ru:негазированная-питьевая-артезианская-вода',
            ],
            [
                'name' => 'Нектар',
                'parent_id' => null,
                'source_tag' => 'ru:нектар',
            ],
            [
                'name' => 'Нектар апельсиновый для питания детей дошкольного и школьного возраста от 3 х лет и старше',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-апельсиновый-для-питания-детей-дошкольного-и-школьного-возраста-от-3-х-лет-и-старше',
            ],
            [
                'name' => 'Нектар грейпфрутово лимонный для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-грейпфрутово-лимонный-для-детского-питания',
            ],
            [
                'name' => 'Нектар грушевый',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-грушевый',
            ],
            [
                'name' => 'Нектар из апельсина грейпфрута мандарина лимона и лайма для питания детей с 3 х лет',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-из-апельсина-грейпфрута-мандарина-лимона-и-лайма-для-питания-детей-с-3-х-лет',
            ],
            [
                'name' => 'Нектар из смеси цитрусовых фруктов с экстрактом ацеролы обогащённый с мякотью для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-из-смеси-цитрусовых-фруктов-с-экстрактом-ацеролы-обогащённый-с-мякотью-для-детского-питания',
            ],
            [
                'name' => 'Нектар мультифруктовый с мякотью для детского питания продукт предназначен для питания детей дошкольного и школьного возраста старше 3 х лет гомогенизированный',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-мультифруктовый-с-мякотью-для-детского-питания-продукт-предназначен-для-питания-детей-дошкольного-и-школьного-возраста-старше-3-х-лет-гомогенизированный',
            ],
            [
                'name' => 'Нектар персиково яблочный с мякотью гомогенизированный для питания детей с 3 х лет',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-персиково-яблочный-с-мякотью-гомогенизированный-для-питания-детей-с-3-х-лет',
            ],
            [
                'name' => 'Нектар персиково яблочный с мякотью для детского питания продукт предназначен для питания детей дошкольного возраста старше 3 х лет гомогенизированный',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-персиково-яблочный-с-мякотью-для-детского-питания-продукт-предназначен-для-питания-детей-дошкольного-возраста-старше-3-х-лет-гомогенизированный',
            ],
            [
                'name' => 'Нектар с мякотью',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-с-мякотью',
            ],
            [
                'name' => 'Нектар яблочно морковный',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-яблочно-морковный',
            ],
            [
                'name' => 'Нектар яблочно тыквенный',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-яблочно-тыквенный',
            ],
            [
                'name' => 'Нектар яблочный осветленный для детского питания детей дошкольного и школьного возраста от 3 х лет и старше',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-яблочный-осветленный-для-детского-питания-детей-дошкольного-и-школьного-возраста-от-3-х-лет-и-старше',
            ],
            [
                'name' => 'Нектар яблочный осветлённый',
                'parent_id' => null,
                'source_tag' => 'ru:нектар-яблочный-осветлённый',
            ],
            [
                'name' => 'Нектары фруктовые и фруктово овощные для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектары-фруктовые-и-фруктово-овощные-для-детского-питания',
            ],
            [
                'name' => 'Нектары яблочно виноградные осветлённые для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектары-яблочно-виноградные-осветлённые-для-детского-питания',
            ],
            [
                'name' => 'Нектары яблочные для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектары-яблочные-для-детского-питания',
            ],
            [
                'name' => 'Нектары яблочные осветлённые для детского питания',
                'parent_id' => null,
                'source_tag' => 'ru:нектары-яблочные-осветлённые-для-детского-питания',
            ],
            [
                'name' => 'Нут в пряном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:нут-в-пряном-соусе',
            ],
            [
                'name' => 'Нут продовольственный гост 8758 76',
                'parent_id' => null,
                'source_tag' => 'ru:нут-продовольственный-гост-8758-76',
            ],
            [
                'name' => 'Оаоалаововошвочо',
                'parent_id' => null,
                'source_tag' => 'ru:оаоалаововошвочо',
            ],
            [
                'name' => 'Обжаренная килька в томатном соусе консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:обжаренная-килька-в-томатном-соусе-консервированная',
            ],
            [
                'name' => 'Обогащенный витаминами и минеральными веществами',
                'parent_id' => null,
                'source_tag' => 'ru:обогащенный-витаминами-и-минеральными-веществами',
            ],
            [
                'name' => 'Обогащённый кальцием',
                'parent_id' => null,
                'source_tag' => 'ru:обогащённый кальцием',
            ],
            [
                'name' => 'Овощи бобовые сушеные',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-бобовые-сушеные',
            ],
            [
                'name' => 'Овощи быстрозамороженные капуста брокколи',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-быстрозамороженные-капуста-брокколи',
            ],
            [
                'name' => 'Овощи быстрозамороженные капуста цветная',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-быстрозамороженные-капуста-цветная',
            ],
            [
                'name' => 'Овощи для жарки быстрозамороженные',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-для-жарки-быстрозамороженные',
            ],
            [
                'name' => 'Овощи квашеные',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-квашеные',
            ],
            [
                'name' => 'Овощи квашеные капуста квашенная по деревенски',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-квашеные-капуста-квашенная-по-деревенски',
            ],
            [
                'name' => 'Овощи кроме картофеля и грибы консервированные без уксуса или уксусной кислоты прочие кроме готовых овощных блюд',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-кроме-картофеля-и-грибы-консервированные-без-уксуса-или-уксусной-кислоты-прочие-кроме-готовых-овощных-блюд',
            ],
            [
                'name' => 'Овощи сушеные резаные',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-сушеные-резаные',
            ],
            [
                'name' => 'Овощи сушеные резаные зелень петрушки',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-сушеные-резаные-зелень-петрушки',
            ],
            [
                'name' => 'Овощи сушеные резаные зелень укропа',
                'parent_id' => null,
                'source_tag' => 'ru:овощи-сушеные-резаные-зелень-укропа',
            ],
            [
                'name' => 'Овощная смесь',
                'parent_id' => null,
                'source_tag' => 'ru:овощная-смесь',
            ],
            [
                'name' => 'Овощная смесь быстрозамороженная',
                'parent_id' => null,
                'source_tag' => 'ru:овощная-смесь-быстрозамороженная',
            ],
            [
                'name' => 'Овощные консервы',
                'parent_id' => null,
                'source_tag' => 'ru:овощные-консервы',
            ],
            [
                'name' => 'Овощные котлеты капустные',
                'parent_id' => null,
                'source_tag' => 'ru:овощные-котлеты-капустные',
            ],
            [
                'name' => 'Овсяная каша',
                'parent_id' => null,
                'source_tag' => 'ru:овсяная-каша',
            ],
            [
                'name' => 'Овсяная каша быстрого приготовления с клубникой',
                'parent_id' => null,
                'source_tag' => 'ru:овсяная-каша-быстрого-приготовления-с-клубникой',
            ],
            [
                'name' => 'Овсяная каша моментального приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:овсяная-каша-моментального-приготовления',
            ],
            [
                'name' => 'Овсяная каша с абрикосом быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:овсяная-каша-с-абрикосом-быстрого-приготовления',
            ],
            [
                'name' => 'Овсяной десерт',
                'parent_id' => null,
                'source_tag' => 'ru:овсяной-десерт',
            ],
            [
                'name' => 'Овсяные хлопья геркулес',
                'parent_id' => null,
                'source_tag' => 'ru:овсяные-хлопья-геркулес',
            ],
            [
                'name' => 'Огурцы гладкие',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-гладкие',
            ],
            [
                'name' => 'Огурцы короткоплодные колючие',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-короткоплодные-колючие',
            ],
            [
                'name' => 'Огурцы малосольные',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-малосольные',
            ],
            [
                'name' => 'Огурцы маринованные',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-маринованные',
            ],
            [
                'name' => 'Огурцы маринованные деликатесные',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-маринованные-деликатесные',
            ],
            [
                'name' => 'Огурцы солёные бочковые по домашнему',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-солёные-бочковые-по-домашнему',
            ],
            [
                'name' => 'Огурцы среднеплодные круглое лето 600 г',
                'parent_id' => null,
                'source_tag' => 'ru:огурцы-среднеплодные-круглое-лето-600-г',
            ],
            [
                'name' => 'Огурчики домашние консервированные премиум',
                'parent_id' => null,
                'source_tag' => 'ru:огурчики-домашние-консервированные-премиум',
            ],
            [
                'name' => 'Окорок',
                'parent_id' => null,
                'source_tag' => 'ru:окорок',
            ],
            [
                'name' => 'Окп 91 16',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-16',
            ],
            [
                'name' => 'Окп 91 1767',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-1767',
            ],
            [
                'name' => 'Окп 91 30',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-30',
            ],
            [
                'name' => 'Окп 91 31',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-31',
            ],
            [
                'name' => 'Окп 91 32',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-32',
            ],
            [
                'name' => 'Окп 91 46',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-46',
            ],
            [
                'name' => 'Окп 91 61',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-61',
            ],
            [
                'name' => 'Окп 91 65',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-65',
            ],
            [
                'name' => 'Окп 91 96',
                'parent_id' => null,
                'source_tag' => 'ru:окп-91-96',
            ],
            [
                'name' => 'Окп 92 2230',
                'parent_id' => null,
                'source_tag' => 'ru:окп-92-2230',
            ],
            [
                'name' => 'Окп 97 21',
                'parent_id' => null,
                'source_tag' => 'ru:окп-97-21',
            ],
            [
                'name' => 'Окпд 10 71 11',
                'parent_id' => null,
                'source_tag' => 'ru:окпд-10-71-11',
            ],
            [
                'name' => 'Окпд 15 51 52 221',
                'parent_id' => null,
                'source_tag' => 'ru:окпд-15-51-52-221',
            ],
            [
                'name' => 'Окпд 15 84 22 192',
                'parent_id' => null,
                'source_tag' => 'ru:окпд-15-84-22-192',
            ],
            [
                'name' => 'Окпд2 10 51 52 119',
                'parent_id' => null,
                'source_tag' => 'ru:окпд2-10-51-52-119',
            ],
            [
                'name' => 'Окпд2 10 72 19',
                'parent_id' => null,
                'source_tag' => 'ru:окпд2-10-72-19',
            ],
            [
                'name' => 'Окпд2 10 82 14',
                'parent_id' => null,
                'source_tag' => 'ru:окпд2-10-82-14',
            ],
            [
                'name' => 'Окпд2 10 84 12',
                'parent_id' => null,
                'source_tag' => 'ru:окпд2-10-84-12',
            ],
            [
                'name' => 'Окунь морской замороженный потрошённый обезглавленный',
                'parent_id' => null,
                'source_tag' => 'ru:окунь-морской-замороженный-потрошённый-обезглавленный',
            ],
            [
                'name' => 'Оладьи',
                'parent_id' => null,
                'source_tag' => 'ru:оладьи',
            ],
            [
                'name' => 'Оливк',
                'parent_id' => null,
                'source_tag' => 'ru:оливк',
            ],
            [
                'name' => 'Оливки без косточки консервированные',
                'parent_id' => null,
                'source_tag' => 'ru:оливки-без-косточки-консервированные',
            ],
            [
                'name' => 'Оливки с косточкой',
                'parent_id' => null,
                'source_tag' => 'ru:оливки-с-косточкой',
            ],
            [
                'name' => 'Оливки фаршированные чесноком',
                'parent_id' => null,
                'source_tag' => 'ru:оливки-фаршированные-чесноком',
            ],
            [
                'name' => 'Омлет',
                'parent_id' => null,
                'source_tag' => 'ru:омлет',
            ],
            [
                'name' => 'Омлет с курицей и сыром',
                'parent_id' => null,
                'source_tag' => 'ru:омлет-с-курицей-и-сыром',
            ],
            [
                'name' => 'Онигири',
                'parent_id' => null,
                'source_tag' => 'ru:онигири',
            ],
            [
                'name' => 'Опята',
                'parent_id' => null,
                'source_tag' => 'ru:опята',
            ],
            [
                'name' => 'Орахис',
                'parent_id' => null,
                'source_tag' => 'ru:орахис',
            ],
            [
                'name' => 'Орехи жареные фасованные',
                'parent_id' => null,
                'source_tag' => 'ru:орехи-жареные-фасованные',
            ],
            [
                'name' => 'Освежитель воздуха',
                'parent_id' => null,
                'source_tag' => 'ru:освежитель воздуха',
            ],
            [
                'name' => 'Освяная каша без варки',
                'parent_id' => null,
                'source_tag' => 'ru:освяная-каша-без-варки',
            ],
            [
                'name' => 'Основа для пиццы',
                'parent_id' => null,
                'source_tag' => 'ru:основа-для-пиццы',
            ],
            [
                'name' => 'Основные блюда',
                'parent_id' => null,
                'source_tag' => 'ru:основные-блюда',
            ],
            [
                'name' => 'Острые приправы',
                'parent_id' => null,
                'source_tag' => 'ru:острые-приправы',
            ],
            [
                'name' => 'Отборные семечки подсолнечника жареные по домашнему солёные',
                'parent_id' => null,
                'source_tag' => 'ru:отборные-семечки-подсолнечника-жареные-по-домашнему-солёные',
            ],
            [
                'name' => 'Отруби',
                'parent_id' => null,
                'source_tag' => 'ru:отруби',
            ],
            [
                'name' => 'Отруби льняные',
                'parent_id' => null,
                'source_tag' => 'ru:отруби-льняные',
            ],
            [
                'name' => 'Отруби пшеничные',
                'parent_id' => null,
                'source_tag' => 'ru:отруби-пшеничные',
            ],
            [
                'name' => 'Охлаждённые',
                'parent_id' => null,
                'source_tag' => 'ru:охлаждённые',
            ],
            [
                'name' => 'Палочки крабовые имитация замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:палочки-крабовые-имитация-замороженные',
            ],
            [
                'name' => 'Палочки кукурузные',
                'parent_id' => null,
                'source_tag' => 'ru:палочки-кукурузные',
            ],
            [
                'name' => 'Палочки кукурузные сладкие',
                'parent_id' => null,
                'source_tag' => 'ru:палочки-кукурузные-сладкие',
            ],
            [
                'name' => 'Палочки хрустящие с маком',
                'parent_id' => null,
                'source_tag' => 'ru:палочки-хрустящие-с-маком',
            ],
            [
                'name' => 'Панкейки',
                'parent_id' => null,
                'source_tag' => 'ru:панкейки',
            ],
            [
                'name' => 'Паприка молотая',
                'parent_id' => null,
                'source_tag' => 'ru:паприка-молотая',
            ],
            [
                'name' => 'Паприка молотая фасованная',
                'parent_id' => null,
                'source_tag' => 'ru:паприка-молотая-фасованная',
            ],
            [
                'name' => 'Паста',
                'parent_id' => null,
                'source_tag' => 'ru:паста',
            ],
            [
                'name' => 'Паста арахисовая',
                'parent_id' => null,
                'source_tag' => 'ru:паста-арахисовая',
            ],
            [
                'name' => 'Паста арахисовая мягкая',
                'parent_id' => null,
                'source_tag' => 'ru:паста-арахисовая-мягкая',
            ],
            [
                'name' => 'Паста ореховая',
                'parent_id' => null,
                'source_tag' => 'ru:паста-ореховая',
            ],
            [
                'name' => 'Паста соевая',
                'parent_id' => null,
                'source_tag' => 'ru:паста-соевая',
            ],
            [
                'name' => 'Паста творожная',
                'parent_id' => null,
                'source_tag' => 'ru:паста-творожная',
            ],
            [
                'name' => 'Паста томатная',
                'parent_id' => null,
                'source_tag' => 'ru:паста-томатная',
            ],
            [
                'name' => 'Паста шоколадная',
                'parent_id' => null,
                'source_tag' => 'ru:паста-шоколадная',
            ],
            [
                'name' => 'Пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:пастеризованное',
            ],
            [
                'name' => 'Пастеризованное светлое пиво',
                'parent_id' => null,
                'source_tag' => 'ru:пастеризованное-светлое-пиво',
            ],
            [
                'name' => 'Пастила',
                'parent_id' => null,
                'source_tag' => 'ru:пастила',
            ],
            [
                'name' => 'Пастила без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:пастила-без-сахара',
            ],
            [
                'name' => 'Пастила натуральная яблочно вишневая',
                'parent_id' => null,
                'source_tag' => 'ru:пастила-натуральная-яблочно-вишневая',
            ],
            [
                'name' => 'Пастила натуральная яблочно грушевая',
                'parent_id' => null,
                'source_tag' => 'ru:пастила-натуральная-яблочно-грушевая',
            ],
            [
                'name' => 'Пастила с кусочками мармелада',
                'parent_id' => null,
                'source_tag' => 'ru:пастила-с-кусочками-мармелада',
            ],
            [
                'name' => 'Пастилки от кашля',
                'parent_id' => null,
                'source_tag' => 'ru:пастилки-от-кашля',
            ],
            [
                'name' => 'Пастрама',
                'parent_id' => null,
                'source_tag' => 'ru:пастрама',
            ],
            [
                'name' => 'Паштет из куриной печени',
                'parent_id' => null,
                'source_tag' => 'ru:паштет-из-куриной-печени',
            ],
            [
                'name' => 'Паштет печёночный',
                'parent_id' => null,
                'source_tag' => 'ru:паштет-печёночный',
            ],
            [
                'name' => 'Паштет шпротный',
                'parent_id' => null,
                'source_tag' => 'ru:паштет-шпротный',
            ],
            [
                'name' => 'Паштеты',
                'parent_id' => null,
                'source_tag' => 'ru:паштеты',
            ],
            [
                'name' => 'Пельмени',
                'parent_id' => null,
                'source_tag' => 'ru:пельмени',
            ],
            [
                'name' => 'Пельмени полуфабрикаты в тесте с мясной начинкой категории б замороженные фасованные ту 9214 007 14709771 08',
                'parent_id' => null,
                'source_tag' => 'ru:пельмени-полуфабрикаты-в-тесте-с-мясной-начинкой-категории-б-замороженные-фасованные-ту-9214-007-14709771-08',
            ],
            [
                'name' => 'Перекус',
                'parent_id' => null,
                'source_tag' => 'ru:перекус',
            ],
            [
                'name' => 'Перекус сочный клубника',
                'parent_id' => null,
                'source_tag' => 'ru:перекус-сочный-клубника',
            ],
            [
                'name' => 'Перец',
                'parent_id' => null,
                'source_tag' => 'ru:перец',
            ],
            [
                'name' => 'Перец белый',
                'parent_id' => null,
                'source_tag' => 'ru:перец-белый',
            ],
            [
                'name' => 'Перец душистый',
                'parent_id' => null,
                'source_tag' => 'ru:перец-душистый',
            ],
            [
                'name' => 'Перец приправа',
                'parent_id' => null,
                'source_tag' => 'ru:перец-приправа',
            ],
            [
                'name' => 'Перец чёрный горошком',
                'parent_id' => null,
                'source_tag' => 'ru:перец-чёрный-горошком',
            ],
            [
                'name' => 'Перец чёрный молотый',
                'parent_id' => null,
                'source_tag' => 'ru:перец-чёрный-молотый',
            ],
            [
                'name' => 'Персиковый',
                'parent_id' => null,
                'source_tag' => 'ru:персиковый',
            ],
            [
                'name' => 'Перья изделия макаронные группы в гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:перья-изделия-макаронные-группы-в-гост-31743-2012',
            ],
            [
                'name' => 'Перья №54 макаронные изделия группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:перья-№54-макаронные-изделия-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Печень',
                'parent_id' => null,
                'source_tag' => 'ru:печень',
            ],
            [
                'name' => 'Печень трески натуральная гост 13272 2009',
                'parent_id' => null,
                'source_tag' => 'ru:печень-трески-натуральная-гост-13272-2009',
            ],
            [
                'name' => 'Печень трески по мурмански консервы рыбные стерилизованные гост 13272 2009 продукт готов к употреблению',
                'parent_id' => null,
                'source_tag' => 'ru:печень-трески-по-мурмански-консервы-рыбные-стерилизованные-гост-13272-2009-продукт-готов-к-употреблению',
            ],
            [
                'name' => 'Печенье витаминизированное земляничное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-витаминизированное-земляничное',
            ],
            [
                'name' => 'Печенье витаминизированное традиционное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-витаминизированное-традиционное',
            ],
            [
                'name' => 'Печенье витаминизированное традиционное юбилейное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-витаминизированное-традиционное-юбилейное',
            ],
            [
                'name' => 'Печенье затяжное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-затяжное',
            ],
            [
                'name' => 'Печенье овсяное постное гост 24901 2014',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-овсяное-постное-гост-24901-2014',
            ],
            [
                'name' => 'Печенье овсяное с клюквой',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-овсяное-с-клюквой',
            ],
            [
                'name' => 'Печенье овсяное сдобное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-овсяное-сдобное',
            ],
            [
                'name' => 'Печенье сахарное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное',
            ],
            [
                'name' => 'Печенье сахарное вкус топленое молоко',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-вкус-топленое-молоко',
            ],
            [
                'name' => 'Печенье сахарное злаковое из 5 видов муки с добавлением семечек подсолнечника',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-злаковое-из-5-видов-муки-с-добавлением-семечек-подсолнечника',
            ],
            [
                'name' => 'Печенье сахарное злаковое из 5 видов муки с добавлением семечек подсолнечника ту 9131 042 21728013 2012',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-злаковое-из-5-видов-муки-с-добавлением-семечек-подсолнечника-ту-9131-042-21728013-2012',
            ],
            [
                'name' => 'Печенье сахарное на кокосовом масле',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-на-кокосовом-масле',
            ],
            [
                'name' => 'Печенье сахарное на кокосовом масле ту 9131 042 21728013 2012',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-на-кокосовом-масле-ту-9131-042-21728013-2012',
            ],
            [
                'name' => 'Печенье сахарное с карамелью',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-с-карамелью',
            ],
            [
                'name' => 'Печенье сахарное сгущенное молоко',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сахарное-сгущенное-молоко',
            ],
            [
                'name' => 'Печенье сдобное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сдобное',
            ],
            [
                'name' => 'Печенье сдобное овсяное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сдобное-овсяное',
            ],
            [
                'name' => 'Печенье сдобное с ароматом крем брюле',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сдобное-с-ароматом-крем-брюле',
            ],
            [
                'name' => 'Печенье сладкое',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-сладкое',
            ],
            [
                'name' => 'Печенье творожное',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-творожное',
            ],
            [
                'name' => 'Шоколадное печенье, томлённое в печи, без пальмового масла',
                'parent_id' => null,
                'source_tag' => 'ru:печенье-шоколадное-томлëное-в-печи-без-пальмового-масла',
            ],
            [
                'name' => 'Печенья',
                'parent_id' => null,
                'source_tag' => 'ru:печенья',
            ],
            [
                'name' => 'Пиво безалкогольное',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-безалкогольное',
            ],
            [
                'name' => 'Пиво светлое',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-светлое',
            ],
            [
                'name' => 'Пиво светлое 8',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-светлое-8',
            ],
            [
                'name' => 'Пиво светлое пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-светлое-пастеризованное',
            ],
            [
                'name' => 'Пиво светлое пастеризованное фильтрованное',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-светлое-пастеризованное-фильтрованное',
            ],
            [
                'name' => 'Пиво светлое фильтрованное пастеризованное',
                'parent_id' => null,
                'source_tag' => 'ru:пиво-светлое-фильтрованное-пастеризованное',
            ],
            [
                'name' => 'Пирог',
                'parent_id' => null,
                'source_tag' => 'ru:пирог',
            ],
            [
                'name' => 'Пирожки',
                'parent_id' => null,
                'source_tag' => 'ru:пирожки',
            ],
            [
                'name' => 'Пирожки с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:пирожки-с-начинкой',
            ],
            [
                'name' => 'Пирожки с повидлом',
                'parent_id' => null,
                'source_tag' => 'ru:пирожки-с-повидлом',
            ],
            [
                'name' => 'Пирожные',
                'parent_id' => null,
                'source_tag' => 'ru:пирожные',
            ],
            [
                'name' => 'Пирожок с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:пирожок-с-начинкой',
            ],
            [
                'name' => 'Питьевой йогурт',
                'parent_id' => null,
                'source_tag' => 'ru:питьевой-йогурт',
            ],
            [
                'name' => 'Питьевой йогут',
                'parent_id' => null,
                'source_tag' => 'ru:питьевой-йогут',
            ],
            [
                'name' => 'Пищевая рыбная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:пищевая-рыбная-продукция',
            ],
            [
                'name' => 'Пищевой продукт',
                'parent_id' => null,
                'source_tag' => 'ru:пищевой-продукт',
            ],
            [
                'name' => 'Пищевые дрожжи',
                'parent_id' => null,
                'source_tag' => 'ru:пищевые-дрожжи',
            ],
            [
                'name' => 'Плавленные сыры с массовой долей жира в сухом веществе 55',
                'parent_id' => null,
                'source_tag' => 'ru:плавленные-сыры-с-массовой-долей-жира-в-сухом-веществе-55',
            ],
            [
                'name' => 'Плавленый сыр сливочный пастообразный массовая доля жира в сухом веществе 50 сто 00436246 010 2015',
                'parent_id' => null,
                'source_tag' => 'ru:плавленый-сыр-сливочный-пастообразный-массовая-доля-жира-в-сухом-веществе-50-сто-00436246-010-2015',
            ],
            [
                'name' => 'Плавленый сырный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:плавленый-сырный-продукт',
            ],
            [
                'name' => 'Плетенка с маком',
                'parent_id' => null,
                'source_tag' => 'ru:плетенка-с-маком',
            ],
            [
                'name' => 'Плитка кондитерская молочная',
                'parent_id' => null,
                'source_tag' => 'ru:плитка-кондитерская-молочная',
            ],
            [
                'name' => 'Плитка кондитерская пористая молочная',
                'parent_id' => null,
                'source_tag' => 'ru:плитка-кондитерская-пористая-молочная',
            ],
            [
                'name' => 'Плитка тёмного шоколада',
                'parent_id' => null,
                'source_tag' => 'ru:плитка-тёмного-шоколада',
            ],
            [
                'name' => 'Плитка тёмного шоколада с миндалём',
                'parent_id' => null,
                'source_tag' => 'ru:плитка-тёмного-шоколада-с-миндалём',
            ],
            [
                'name' => 'Пломбир',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир',
            ],
            [
                'name' => 'Пломбир в вафельном стаканчике',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир-в-вафельном-стаканчике',
            ],
            [
                'name' => 'Пломбир в рожке',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир-в-рожке',
            ],
            [
                'name' => 'Пломбир в сахарном рожке',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир-в-сахарном-рожке',
            ],
            [
                'name' => 'Пломбир ванильный',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир-ванильный',
            ],
            [
                'name' => 'Пломбир шоколадный в вафельном стаканчике',
                'parent_id' => null,
                'source_tag' => 'ru:пломбир-шоколадный-в-вафельном-стаканчике',
            ],
            [
                'name' => 'Плюшка',
                'parent_id' => null,
                'source_tag' => 'ru:плюшка',
            ],
            [
                'name' => 'Плюшки московские по гост 24557 89',
                'parent_id' => null,
                'source_tag' => 'ru:плюшки-московские-по-гост-24557-89',
            ],
            [
                'name' => 'Повидло',
                'parent_id' => null,
                'source_tag' => 'ru:повидло',
            ],
            [
                'name' => 'Повидло яблочное',
                'parent_id' => null,
                'source_tag' => 'ru:повидло-яблочное',
            ],
            [
                'name' => 'Подсластители',
                'parent_id' => null,
                'source_tag' => 'ru:подсластители',
            ],
            [
                'name' => 'Подсластители на основе цикламата натрия и сахарина натрия',
                'parent_id' => null,
                'source_tag' => 'ru:подсластители-на-основе-цикламата-натрия-и-сахарина-натрия',
            ],
            [
                'name' => 'Подушечки',
                'parent_id' => null,
                'source_tag' => 'ru:подушечки',
            ],
            [
                'name' => 'Покрытые молочным шоколадом',
                'parent_id' => null,
                'source_tag' => 'ru:покрытые молочным шоколадом',
            ],
            [
                'name' => 'Полезная еда',
                'parent_id' => null,
                'source_tag' => 'ru:полезная-еда',
            ],
            [
                'name' => 'Полезное',
                'parent_id' => null,
                'source_tag' => 'ru:полезное',
            ],
            [
                'name' => 'Полезные сладости',
                'parent_id' => null,
                'source_tag' => 'ru:полезные-сладости',
            ],
            [
                'name' => 'Полезный перекус',
                'parent_id' => null,
                'source_tag' => 'ru:полезный-перекус',
            ],
            [
                'name' => 'Полуфабрикат',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат',
            ],
            [
                'name' => 'Полуфабрикат из мяса цыплят броллеров кусковой мясокостный',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-из-мяса-цыплят-броллеров-кусковой-мясокостный',
            ],
            [
                'name' => 'Полуфабрикат мясной',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной',
            ],
            [
                'name' => 'Полуфабрикат мясной в тесте',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной-в-тесте',
            ],
            [
                'name' => 'Охлаждённый рубленый неформованный полуфабрикат из говядины «Блэк Ангус», категория Б',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной-из-говядины-black-angus-рубленый-неформованный-охлажденный-категории-б',
            ],
            [
                'name' => 'Полуфабрикат мясной из говядины рубленый неформованный охлажденный категории б',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной-из-говядины-рубленый-неформованный-охлажденный-категории-б',
            ],
            [
                'name' => 'Полуфабрикат мясной крупнокусковой мясокостный',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной-крупнокусковой-мясокостный',
            ],
            [
                'name' => 'Полуфабрикат мясной рубленый категории б охлаждённый',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-мясной-рубленый-категории-б-охлаждённый',
            ],
            [
                'name' => 'Полуфабрикат наггетсы куриные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-наггетсы-куриные',
            ],
            [
                'name' => 'Полуфабрикат рубленый',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикат-рубленый',
            ],
            [
                'name' => 'Полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты',
            ],
            [
                'name' => 'Полуфабрикаты мясосодержащие в тесте',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты мясосодержащие в тесте',
            ],
            [
                'name' => 'Полуфабрикаты в тесте из мяса птицы формованные замороженные фасованные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-в-тесте-из-мяса-птицы-формованные-замороженные-фасованные',
            ],
            [
                'name' => 'Полуфабрикаты в тесте с мясной начинкой формованные фасованные категории в замороженные пельмени',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-в-тесте-с-мясной-начинкой-формованные-фасованные-категории-в-замороженные-пельмени',
            ],
            [
                'name' => 'Полуфабрикаты замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-замороженные',
            ],
            [
                'name' => 'Полуфабрикаты из мяса',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-из-мяса',
            ],
            [
                'name' => 'Полуфабрикаты из мяса птицы',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-из-мяса-птицы',
            ],
            [
                'name' => 'Полуфабрикаты из мяса цыплят бройлеров рубленые формованные панированные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-из-мяса-цыплят-бройлеров-рубленые-формованные-панированные',
            ],
            [
                'name' => 'Полуфабрикаты из рыбы',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-из-рыбы',
            ],
            [
                'name' => 'Полуфабрикаты из соевых продуктов замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-из-соевых-продуктов-замороженные',
            ],
            [
                'name' => 'Полуфабрикаты мясосодержащие в тесте категории в замороженные',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-мясосодержащие-в-тесте-категории-в-замороженные',
            ],
            [
                'name' => 'Полуфабрикаты мясосодержащие в тесте категории в замороженные хинкали',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-мясосодержащие-в-тесте-категории-в-замороженные-хинкали',
            ],
            [
                'name' => 'Полуфабрикаты натуральные мясокостные из мяса цыплят бройлеров в маринаде цыпленок табака лоток охл фреш',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-натуральные-мясокостные-из-мяса-цыплят-бройлеров-в-маринаде-цыпленок-табака-лоток-охл-фреш',
            ],
            [
                'name' => 'Полуфабрикаты рубленые из мяса цб охл зразы филейные с сыром 4л охл фреш',
                'parent_id' => null,
                'source_tag' => 'ru:полуфабрикаты-рубленые-из-мяса-цб-охл-зразы-филейные-с-сыром-4л-охл-фреш',
            ],
            [
                'name' => 'Порошок какао с добавками сахара или других подслащивающих веществ',
                'parent_id' => null,
                'source_tag' => 'ru:порошок-какао-с-добавками-сахара-или-других-подслащивающих-веществ',
            ],
            [
                'name' => 'Португальское оливковое масло',
                'parent_id' => null,
                'source_tag' => 'ru:португальское-оливковое-масло',
            ],
            [
                'name' => 'Правильные сладости',
                'parent_id' => null,
                'source_tag' => 'ru:правильные-сладости',
            ],
            [
                'name' => 'Пресервы',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы',
            ],
            [
                'name' => 'Пресервы атлантическая сельдь специального посола',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-атлантическая-сельдь-специального-посола',
            ],
            [
                'name' => 'Пресервы из икры икра мойвы в майонезном соусе с лососем',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-из-икры-икра-мойвы-в-майонезном-соусе-с-лососем',
            ],
            [
                'name' => 'Пресервы из разделанной рыбы сельдь филе кусочки в масле',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-из-разделанной-рыбы-сельдь-филе-кусочки-в-масле',
            ],
            [
                'name' => 'Пресервы рыбные',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-рыбные',
            ],
            [
                'name' => 'Пресервы рыбные сельдь атлантическая филе по царски в масле упаковано под вакуумом',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-рыбные-сельдь-атлантическая-филе-по-царски-в-масле-упаковано-под-вакуумом',
            ],
            [
                'name' => 'Пресервы рыбные сельдь матье с укропом филе кусочки',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-рыбные-сельдь-матье-с-укропом-филе-кусочки',
            ],
            [
                'name' => 'Пресервы рыбные сельдь тихоокеанская специального посола',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-рыбные-сельдь-тихоокеанская-специального-посола',
            ],
            [
                'name' => 'Пресервы рыбные треска филе ломтики в масле',
                'parent_id' => null,
                'source_tag' => 'ru:пресервы-рыбные-треска-филе-ломтики-в-масле',
            ],
            [
                'name' => 'Приправа',
                'parent_id' => null,
                'source_tag' => 'ru:приправа',
            ],
            [
                'name' => 'Приправа для моркови по корейски',
                'parent_id' => null,
                'source_tag' => 'ru:приправа-для-моркови-по-корейски',
            ],
            [
                'name' => 'Приправа для плова',
                'parent_id' => null,
                'source_tag' => 'ru:приправа-для-плова',
            ],
            [
                'name' => 'Приправы для гриля',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-гриля',
            ],
            [
                'name' => 'Приправы для куриного бульона',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-куриного-бульона',
            ],
            [
                'name' => 'Приправы для отбивных',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-отбивных',
            ],
            [
                'name' => 'Приправы для плова',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-плова',
            ],
            [
                'name' => 'Приправы для стейков',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-стейков',
            ],
            [
                'name' => 'Приправы для шашлыка',
                'parent_id' => null,
                'source_tag' => 'ru:приправы-для-шашлыка',
            ],
            [
                'name' => 'Продукт варено копченый из мяса индейки охлажденный',
                'parent_id' => null,
                'source_tag' => 'ru:продукт варено-копченый из мяса индейки охлажденный',
            ],
            [
                'name' => 'Продукт белково жировой плавленый колбасный копченый',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-белково-жировой-плавленый-колбасный-копченый',
            ],
            [
                'name' => 'Продукт зерновой для быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-зерновой-для-быстрого-приготовления',
            ],
            [
                'name' => 'Продукт из творога',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-из-творога',
            ],
            [
                'name' => 'Продукт йогуртовый',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-йогуртовый',
            ],
            [
                'name' => 'Продукт кисломолочный мацони с массовой долей жира 4',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-кисломолочный-мацони-с-массовой-долей-жира-4',
            ],
            [
                'name' => 'Продукт плавленый',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-плавленый',
            ],
            [
                'name' => 'Продукт плавленый с сыром ломтевой',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-плавленый-с-сыром-ломтевой',
            ],
            [
                'name' => 'Продукт соевый тофу копчёный',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-соевый-тофу-копчёный',
            ],
            [
                'name' => 'Продукт творожный двухслойный с наполнителем тирамису даниссимо массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-двухслойный-с-наполнителем-тирамису-даниссимо-массовая-доля-жира-5',
            ],
            [
                'name' => 'Продукт творожный двухслойный с наполнителем тирамису массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-двухслойный-с-наполнителем-тирамису-массовая-доля-жира-5',
            ],
            [
                'name' => 'Продукт творожный двухслойный с наполнителем черничный чизкейк даниссимо массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-двухслойный-с-наполнителем-черничный-чизкейк-даниссимо-массовая-доля-жира-5',
            ],
            [
                'name' => 'Продукт творожный двухслойный с наполнителем черничный чизкейк массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-двухслойный-с-наполнителем-черничный-чизкейк-массовая-доля-жира-5',
            ],
            [
                'name' => 'Продукт творожный масса домашняя с черникой с заменителем молочного жира с массовой долей жира 23 молочного жира 50 от общего',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-масса-домашняя-с-черникой-с-заменителем-молочного-жира-с-массовой-долей-жира-23-молочного-жира-50-от-общего',
            ],
            [
                'name' => 'Продукт творожный мдж 5',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-мдж-5',
            ],
            [
                'name' => 'Продукт творожный молокосодержащий сладкий с заменителем молочного жира паста с курагой массовая доля жира 23 в том числе массовая доля молочного жира в жировой массе продукта не менее 1',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-молокосодержащий-сладкий-с-заменителем-молочного-жира-паста-с-курагой-массовая-доля-жира-23-в-том-числе-массовая-доля-молочного-жира-в-жировой-массе-продукта-не-менее-1',
            ],
            [
                'name' => 'Продукт творожный с грушей и бананом массовая доля жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-с-грушей-и-бананом-массовая-доля-жира-3',
            ],
            [
                'name' => 'Продукт творожный с заменителем молочного жира с массовой долей жира 23 молочного жира 50 от общего',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-творожный-с-заменителем-молочного-жира-с-массовой-долей-жира-23-молочного-жира-50-от-общего',
            ],
            [
                'name' => 'Продукт экструзионной технологии сухой',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-экструзионной-технологии-сухой',
            ],
            [
                'name' => 'Продукт экструзионной технологии сухой снеки хрустящие глазированные шоколадным сиропом шарики',
                'parent_id' => null,
                'source_tag' => 'ru:продукт-экструзионной-технологии-сухой-снеки-хрустящие-глазированные-шоколадным-сиропом-шарики',
            ],
            [
                'name' => 'Продукты быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-быстрого-приготовления',
            ],
            [
                'name' => 'Продукты замороженные и быстрозамороженные кроме картофеля',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-замороженные-и-быстрозамороженные-кроме-картофеля',
            ],
            [
                'name' => 'Продукты из кукурузы и других видов зерна и отходы их производства',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-из-кукурузы-и-других-видов-зерна-и-отходы-их-производства',
            ],
            [
                'name' => 'Продукты йогуртные пастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-йогуртные-пастеризованные',
            ],
            [
                'name' => 'Продукты йогуртные пастеризованные с соком лесных ягод',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-йогуртные-пастеризованные-с-соком-лесных-ягод',
            ],
            [
                'name' => 'Продукты кисломолочные',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-кисломолочные',
            ],
            [
                'name' => 'Продукты кисломолочные кроме сметаны и творога',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-кисломолочные-кроме-сметаны-и-творога',
            ],
            [
                'name' => 'Продукты питания',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-питания',
            ],
            [
                'name' => 'Продукты рыбные холодного копчения',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-рыбные-холодного-копчения',
            ],
            [
                'name' => 'Продукты убоя цыплят бройлеров',
                'parent_id' => null,
                'source_tag' => 'ru:продукты-убоя-цыплят-бройлеров',
            ],
            [
                'name' => 'Простокваша',
                'parent_id' => null,
                'source_tag' => 'ru:простокваша',
            ],
            [
                'name' => 'Простокваша массовой долей жира 2',
                'parent_id' => null,
                'source_tag' => 'ru:простокваша-массовой-долей-жира-2',
            ],
            [
                'name' => 'Протеин',
                'parent_id' => null,
                'source_tag' => 'ru:протеин',
            ],
            [
                'name' => 'Протеиновое печенье',
                'parent_id' => null,
                'source_tag' => 'ru:протеиновое-печенье',
            ],
            [
                'name' => 'Протеиновое пирожное',
                'parent_id' => null,
                'source_tag' => 'ru:протеиновое-пирожное',
            ],
            [
                'name' => 'Протеиновые сладости',
                'parent_id' => null,
                'source_tag' => 'ru:протеиновые-сладости',
            ],
            [
                'name' => 'Протеиновый батончик',
                'parent_id' => null,
                'source_tag' => 'ru:протеиновый-батончик',
            ],
            [
                'name' => 'Протеиновый щербет',
                'parent_id' => null,
                'source_tag' => 'ru:протеиновый-щербет',
            ],
            [
                'name' => 'Пряники глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-глазированные',
            ],
            [
                'name' => 'Пряники днепровские',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-днепровские',
            ],
            [
                'name' => 'Пряники заварные',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-заварные',
            ],
            [
                'name' => 'Пряники медовые',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-медовые',
            ],
            [
                'name' => 'Пряники с искусственным мёдом',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-с-искусственным-мёдом',
            ],
            [
                'name' => 'Пряники сырцовые глазированные с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:пряники-сырцовые-глазированные-с-начинкой',
            ],
            [
                'name' => 'Пряности пищевкусовые',
                'parent_id' => null,
                'source_tag' => 'ru:пряности-пищевкусовые',
            ],
            [
                'name' => 'Пряности пищевкусовые универсальная',
                'parent_id' => null,
                'source_tag' => 'ru:пряности-пищевкусовые-универсальная',
            ],
            [
                'name' => 'Пряность',
                'parent_id' => null,
                'source_tag' => 'ru:пряность',
            ],
            [
                'name' => 'Пудинг карамельный',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-карамельный',
            ],
            [
                'name' => 'Пудинг молочный ультрапастеризованный ванильный со сливочным муссом гранд десерт ваниль массовая доля жира 4',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-молочный-ультрапастеризованный-ванильный-со-сливочным-муссом-гранд-десерт-ваниль-массовая-доля-жира-4',
            ],
            [
                'name' => 'Пудинг молочный ультрапастеризованный со вкусом ореха с мдж 3',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-молочный-ультрапастеризованный-со-вкусом-ореха-с-мдж-3',
            ],
            [
                'name' => 'Пудинг пастеризованный со взбитыми сливками гранд десерт двойной орех массовая доля жира 4',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-пастеризованный-со-взбитыми-сливками-гранд-десерт-двойной-орех-массовая-доля-жира-4',
            ],
            [
                'name' => 'Пудинг с ванильным вкусом',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-с-ванильным-вкусом',
            ],
            [
                'name' => 'Пудинг шоколадный',
                'parent_id' => null,
                'source_tag' => 'ru:пудинг-шоколадный',
            ],
            [
                'name' => 'Пустила с кусочками мармелада',
                'parent_id' => null,
                'source_tag' => 'ru:пустила-с-кусочками-мармелада',
            ],
            [
                'name' => 'Пшено',
                'parent_id' => null,
                'source_tag' => 'ru:пшено',
            ],
            [
                'name' => 'Пшено шлифованное',
                'parent_id' => null,
                'source_tag' => 'ru:пшено-шлифованное',
            ],
            [
                'name' => 'Пшено шлифованное первого сорта',
                'parent_id' => null,
                'source_tag' => 'ru:пшено-шлифованное-первого-сорта',
            ],
            [
                'name' => 'Пшено шлифованное ту 9294 001 45848897 99 сорт первый',
                'parent_id' => null,
                'source_tag' => 'ru:пшено-шлифованное-ту-9294-001-45848897-99-сорт-первый',
            ],
            [
                'name' => 'Пщпщищ ш838228',
                'parent_id' => null,
                'source_tag' => 'ru:пщпщищ-ш838228',
            ],
            [
                'name' => 'Пюре быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:пюре-быстрого-приготовления',
            ],
            [
                'name' => 'Пюре гороховое',
                'parent_id' => null,
                'source_tag' => 'ru:пюре-гороховое',
            ],
            [
                'name' => 'Разрыхлитель для теста',
                'parent_id' => null,
                'source_tag' => 'ru:разрыхлитель-для-теста',
            ],
            [
                'name' => 'Разрыхлитель теста',
                'parent_id' => null,
                'source_tag' => 'ru:разрыхлитель-теста',
            ],
            [
                'name' => 'Рапсовое масло',
                'parent_id' => null,
                'source_tag' => 'ru:рапсовое-масло',
            ],
            [
                'name' => 'Растворимый какао',
                'parent_id' => null,
                'source_tag' => 'ru:растворимый-какао',
            ],
            [
                'name' => 'Растительный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:растительный-напиток',
            ],
            [
                'name' => 'Рататуй по домашнему',
                'parent_id' => null,
                'source_tag' => 'ru:рататуй-по-домашнему',
            ],
            [
                'name' => 'Ржано пшеничные хлеба',
                'parent_id' => null,
                'source_tag' => 'ru:ржано-пшеничные-хлеба',
            ],
            [
                'name' => 'Рис акита комачи 1 кг',
                'parent_id' => null,
                'source_tag' => 'ru:рис-акита-комачи-1-кг',
            ],
            [
                'name' => 'Рис длиннозёрный',
                'parent_id' => null,
                'source_tag' => 'ru:рис-длиннозёрный',
            ],
            [
                'name' => 'Рис круглозерный шлифованный',
                'parent_id' => null,
                'source_tag' => 'ru:рис-круглозерный-шлифованный',
            ],
            [
                'name' => 'Рис круглозёрный',
                'parent_id' => null,
                'source_tag' => 'ru:рис-круглозёрный',
            ],
            [
                'name' => 'Рис круглозёрный очищенный шлифованный в пакетиках для варки',
                'parent_id' => null,
                'source_tag' => 'ru:рис-круглозёрный-очищенный-шлифованный-в-пакетиках-для-варки',
            ],
            [
                'name' => 'Рис круглозёрный шлифованный',
                'parent_id' => null,
                'source_tag' => 'ru:рис-круглозёрный-шлифованный',
            ],
            [
                'name' => 'Рис пропаренный длиннозерный 1 сорт ту 9294 001 55456767 05',
                'parent_id' => null,
                'source_tag' => 'ru:рис-пропаренный-длиннозерный-1-сорт-ту-9294-001-55456767-05',
            ],
            [
                'name' => 'Рисовые крупы',
                'parent_id' => null,
                'source_tag' => 'ru:рисовые-крупы',
            ],
            [
                'name' => 'Рожки витые №46 макаронные изделия группа а высший сорт гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:рожки-витые-№46-макаронные-изделия-группа-а-высший-сорт-гост-31743-2012',
            ],
            [
                'name' => 'Рулет',
                'parent_id' => null,
                'source_tag' => 'ru:рулет',
            ],
            [
                'name' => 'Рулет бисквитный с кремом и фруктово ягодной начинкой черника',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-бисквитный-с-кремом-и-фруктово-ягодной-начинкой-черника',
            ],
            [
                'name' => 'Рулет бисквитный с кремом и фруктово ягодной начинкой черника ту 9130 007 56859912 2011',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-бисквитный-с-кремом-и-фруктово-ягодной-начинкой-черника-ту-9130-007-56859912-2011',
            ],
            [
                'name' => 'Рулет бисквитный черничный',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-бисквитный-черничный',
            ],
            [
                'name' => 'Рулет из морского языка с чесноком г к сто 7836673 104 14',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-из-морского-языка-с-чесноком-г-к-сто-7836673-104-14',
            ],
            [
                'name' => 'Рулет с маком',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-с-маком',
            ],
            [
                'name' => 'Рулет сдобный с маком',
                'parent_id' => null,
                'source_tag' => 'ru:рулет-сдобный-с-маком',
            ],
            [
                'name' => 'Рулеты бисквитные',
                'parent_id' => null,
                'source_tag' => 'ru:рулеты-бисквитные',
            ],
            [
                'name' => 'Рулеты слоёные с маком в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:рулеты-слоёные-с-маком-в-упаковке',
            ],
            [
                'name' => 'Рыба замороженная разделанная обезглавленная минтай',
                'parent_id' => null,
                'source_tag' => 'ru:рыба-замороженная-разделанная-обезглавленная-минтай',
            ],
            [
                'name' => 'Рыба мороженая',
                'parent_id' => null,
                'source_tag' => 'ru:рыба-мороженая',
            ],
            [
                'name' => 'Рыба мороженая окунь морской разделанная потрошенная обезглавленная замороженный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:рыба-мороженая-окунь-морской-разделанная-потрошенная-обезглавленная-замороженный-продукт',
            ],
            [
                'name' => 'Рыбная продукция',
                'parent_id' => null,
                'source_tag' => 'ru:рыбная-продукция',
            ],
            [
                'name' => 'Рыбные консервы стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-консервы-стерилизованные',
            ],
            [
                'name' => 'Рыбные консервы стерилизованные анчоус европейский неразделанный обжаренный в масле',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-консервы-стерилизованные-анчоус-европейский-неразделанный-обжаренный-в-масле',
            ],
            [
                'name' => 'Рыбные наггетсы',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-наггетсы',
            ],
            [
                'name' => 'Рыбные полуфабриканты',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-полуфабриканты',
            ],
            [
                'name' => 'Рыбные полуфабрикаты',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-полуфабрикаты',
            ],
            [
                'name' => 'Рыбные треугольники',
                'parent_id' => null,
                'source_tag' => 'ru:рыбные-треугольники',
            ],
            [
                'name' => 'Рыбный полуфабрикат',
                'parent_id' => null,
                'source_tag' => 'ru:рыбный-полуфабрикат',
            ],
            [
                'name' => 'Рыбный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:рыбный-продукт',
            ],
            [
                'name' => 'Рыр российский',
                'parent_id' => null,
                'source_tag' => 'ru:рыр-российский',
            ],
            [
                'name' => 'Ряженка',
                'parent_id' => null,
                'source_tag' => 'ru:ряженка',
            ],
            [
                'name' => 'Ряженка с массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:ряженка-с-массовой-долей-жира-3',
            ],
            [
                'name' => 'Ряженка с массовой долей жира 4',
                'parent_id' => null,
                'source_tag' => 'ru:ряженка-с-массовой-долей-жира-4',
            ],
            [
                'name' => 'С',
                'parent_id' => null,
                'source_tag' => 'ru:с',
            ],
            [
                'name' => 'Сайра',
                'parent_id' => null,
                'source_tag' => 'ru:сайра',
            ],
            [
                'name' => 'Сайра с добавлением масла тихоокеанская натуральная консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:сайра-с-добавлением-масла-тихоокеанская-натуральная-консервированная',
            ],
            [
                'name' => 'Сайра тихоокеанская',
                'parent_id' => null,
                'source_tag' => 'ru:сайра-тихоокеанская',
            ],
            [
                'name' => 'Сайра тихоокеанская натуральная консервированная',
                'parent_id' => null,
                'source_tag' => 'ru:сайра-тихоокеанская-натуральная-консервированная',
            ],
            [
                'name' => 'Сайра тихоокеанская натуральная с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:сайра-тихоокеанская-натуральная-с-добавлением-масла',
            ],
            [
                'name' => 'Сайра тихоокеанская с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:сайра-тихоокеанская-с-добавлением-масла',
            ],
            [
                'name' => 'Салат из морской капусты',
                'parent_id' => null,
                'source_tag' => 'ru:салат-из-морской-капусты',
            ],
            [
                'name' => 'Салат латук',
                'parent_id' => null,
                'source_tag' => 'ru:салат-латук',
            ],
            [
                'name' => 'Салат латук премиум',
                'parent_id' => null,
                'source_tag' => 'ru:салат-латук-премиум',
            ],
            [
                'name' => 'Салат листовой сорта афицион',
                'parent_id' => null,
                'source_tag' => 'ru:салат-листовой-сорта-афицион',
            ],
            [
                'name' => 'Салаты',
                'parent_id' => null,
                'source_tag' => 'ru:салаты',
            ],
            [
                'name' => 'Сало',
                'parent_id' => null,
                'source_tag' => 'ru:сало',
            ],
            [
                'name' => 'Салфетки',
                'parent_id' => null,
                'source_tag' => 'ru:салфетки',
            ],
            [
                'name' => 'Сардельки',
                'parent_id' => null,
                'source_tag' => 'ru:сардельки',
            ],
            [
                'name' => 'Сардельки говяжьи',
                'parent_id' => null,
                'source_tag' => 'ru:сардельки-говяжьи',
            ],
            [
                'name' => 'Сардина',
                'parent_id' => null,
                'source_tag' => 'ru:сардина',
            ],
            [
                'name' => 'Сардина атлантическая натуральная с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:сардина-атлантическая-натуральная-с-добавлением-масла',
            ],
            [
                'name' => 'Сардина атлантическая натуральная с добавлением масла консервы рыбные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:сардина-атлантическая-натуральная-с-добавлением-масла-консервы-рыбные-стерилизованные',
            ],
            [
                'name' => 'Сахар белый кристаллический категории тс2 свекловичный',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-белый-кристаллический-категории-тс2-свекловичный',
            ],
            [
                'name' => 'Сахар белый кристаллический свекловичный категории тс2',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-белый-кристаллический-свекловичный-категории-тс2',
            ],
            [
                'name' => 'Сахар белый кристаллический свекловичный категории тс2 гост 33222 2015',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-белый-кристаллический-свекловичный-категории-тс2-гост-33222-2015',
            ],
            [
                'name' => 'Сахар белый кусковой',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-белый-кусковой',
            ],
            [
                'name' => 'Сахар белый кусковой категории тс2 свекловичный или из тростникового сахара сырца гост 33222 2015',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-белый-кусковой-категории-тс2-свекловичный-или-из-тростникового-сахара-сырца-гост-33222-2015',
            ],
            [
                'name' => 'Сахар песок',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-песок',
            ],
            [
                'name' => 'Сахар подсластитель',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-подсластитель',
            ],
            [
                'name' => 'Сахар прессованный',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-прессованный',
            ],
            [
                'name' => 'Сахар свекловичный',
                'parent_id' => null,
                'source_tag' => 'ru:сахар-свекловичный',
            ],
            [
                'name' => 'Сахарное печенье',
                'parent_id' => null,
                'source_tag' => 'ru:сахарное-печенье',
            ],
            [
                'name' => 'Сахарный песок',
                'parent_id' => null,
                'source_tag' => 'ru:сахарный-песок',
            ],
            [
                'name' => 'Сахарозаменитель',
                'parent_id' => null,
                'source_tag' => 'ru:сахарозаменитель',
            ],
            [
                'name' => 'Свиная тушенка',
                'parent_id' => null,
                'source_tag' => 'ru:свиная-тушенка',
            ],
            [
                'name' => 'Своё',
                'parent_id' => null,
                'source_tag' => 'ru:своё',
            ],
            [
                'name' => 'Сгущенка кокосовая',
                'parent_id' => null,
                'source_tag' => 'ru:сгущенка-кокосовая',
            ],
            [
                'name' => 'Сгущенное молоко',
                'parent_id' => null,
                'source_tag' => 'ru:сгущенное-молоко',
            ],
            [
                'name' => 'Сгущёнка',
                'parent_id' => null,
                'source_tag' => 'ru:сгущёнка',
            ],
            [
                'name' => 'Сгущённое молоко с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:сгущённое-молоко-с-сахаром',
            ],
            [
                'name' => 'Сгущённые сливки',
                'parent_id' => null,
                'source_tag' => 'ru:сгущённые-сливки',
            ],
            [
                'name' => 'Сгущённые сливки с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:сгущённые-сливки-с-сахаром',
            ],
            [
                'name' => 'Сдоба',
                'parent_id' => null,
                'source_tag' => 'ru:сдоба',
            ],
            [
                'name' => 'Сдоба венская',
                'parent_id' => null,
                'source_tag' => 'ru:сдоба-венская',
            ],
            [
                'name' => 'Сдобное овсяное печенье',
                'parent_id' => null,
                'source_tag' => 'ru:сдобное-овсяное-печенье',
            ],
            [
                'name' => 'Сдобное печенье',
                'parent_id' => null,
                'source_tag' => 'ru:сдобное-печенье',
            ],
            [
                'name' => 'Сдобное хлебобулочное изделие',
                'parent_id' => null,
                'source_tag' => 'ru:сдобное-хлебобулочное-изделие',
            ],
            [
                'name' => 'Сдобы',
                'parent_id' => null,
                'source_tag' => 'ru:сдобы',
            ],
            [
                'name' => 'Се',
                'parent_id' => null,
                'source_tag' => 'ru:се',
            ],
            [
                'name' => 'Селедь',
                'parent_id' => null,
                'source_tag' => 'ru:селедь',
            ],
            [
                'name' => 'Селить атлантическое филе кусочки слабосоленая в масле',
                'parent_id' => null,
                'source_tag' => 'ru:селить-атлантическое-филе-кусочки-слабосоленая-в-масле',
            ],
            [
                'name' => 'Сельдь атлантическая филе кусочки в масле',
                'parent_id' => null,
                'source_tag' => 'ru:сельдь-атлантическая-филе-кусочки-в-масле',
            ],
            [
                'name' => 'Сельдь пряного посола',
                'parent_id' => null,
                'source_tag' => 'ru:сельдь-пряного-посола',
            ],
            [
                'name' => 'Сельдь тихоокеанская натуральная с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:сельдь-тихоокеанская-натуральная-с-добавлением-масла',
            ],
            [
                'name' => 'Сельдь филе кусочки в масле',
                'parent_id' => null,
                'source_tag' => 'ru:сельдь-филе-кусочки-в-масле',
            ],
            [
                'name' => 'Семена льна',
                'parent_id' => null,
                'source_tag' => 'ru:семена-льна',
            ],
            [
                'name' => 'Семена подсолнечника обжаренные ту 9146 001 75878915 2011',
                'parent_id' => null,
                'source_tag' => 'ru:семена-подсолнечника-обжаренные-ту-9146-001-75878915-2011',
            ],
            [
                'name' => 'Семена тыквы столовой нечищенные необжаренные',
                'parent_id' => null,
                'source_tag' => 'ru:семена-тыквы-столовой-нечищенные-необжаренные',
            ],
            [
                'name' => 'Семечки',
                'parent_id' => null,
                'source_tag' => 'ru:семечки',
            ],
            [
                'name' => 'Сервелат',
                'parent_id' => null,
                'source_tag' => 'ru:сервелат',
            ],
            [
                'name' => 'Сильногазированный безалкогольный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:сильногазированный-безалкогольный-напиток',
            ],
            [
                'name' => 'Сильногазированный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:сильногазированный-напиток',
            ],
            [
                'name' => 'Синтетическая чёрная икра',
                'parent_id' => null,
                'source_tag' => 'ru:синтетическая-чёрная-икра',
            ],
            [
                'name' => 'Сироп',
                'parent_id' => null,
                'source_tag' => 'ru:сироп',
            ],
            [
                'name' => 'Сироп гипофри',
                'parent_id' => null,
                'source_tag' => 'ru:сироп-гипофри',
            ],
            [
                'name' => 'Сироп шиповника',
                'parent_id' => null,
                'source_tag' => 'ru:сироп-шиповника',
            ],
            [
                'name' => 'Скумбрия атлантическая гост 13865 2000 натуральная с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:скумбрия-атлантическая-гост-13865-2000-натуральная-с-добавлением-масла',
            ],
            [
                'name' => 'Скумбрия атлантическая кусочки холодного копчения 1 сорта',
                'parent_id' => null,
                'source_tag' => 'ru:скумбрия-атлантическая-кусочки-холодного-копчения-1-сорта',
            ],
            [
                'name' => 'Скумбрия атлантическая натуральная консервированная с добавлением масла',
                'parent_id' => null,
                'source_tag' => 'ru:скумбрия-атлантическая-натуральная-консервированная-с-добавлением-масла',
            ],
            [
                'name' => 'Сладкие крекеры',
                'parent_id' => null,
                'source_tag' => 'ru:сладкие-крекеры',
            ],
            [
                'name' => 'Сладкие кукурузные палочки',
                'parent_id' => null,
                'source_tag' => 'ru:сладкие-кукурузные-палочки',
            ],
            [
                'name' => 'Сладкий',
                'parent_id' => null,
                'source_tag' => 'ru:сладкий',
            ],
            [
                'name' => 'Сладкий кукуруз',
                'parent_id' => null,
                'source_tag' => 'ru:сладкий кукуруз',
            ],
            [
                'name' => 'Сладкое',
                'parent_id' => null,
                'source_tag' => 'ru:сладкое',
            ],
            [
                'name' => 'Сладости восточные',
                'parent_id' => null,
                'source_tag' => 'ru:сладости-восточные',
            ],
            [
                'name' => 'Сладости восточные типа карамели',
                'parent_id' => null,
                'source_tag' => 'ru:сладости-восточные-типа-карамели',
            ],
            [
                'name' => 'Сливки',
                'parent_id' => null,
                'source_tag' => 'ru:сливки',
            ],
            [
                'name' => 'Сливки питьевые ультра пастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:сливки питьевые ультра-пастеризованные',
            ],
            [
                'name' => 'Сливки 10',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-10',
            ],
            [
                'name' => 'Сливки безлактозные',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-безлактозные',
            ],
            [
                'name' => 'Сливки взбитые ультрапастеризованные с ароматом ванили',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-взбитые-ультрапастеризованные-с-ароматом-ванили',
            ],
            [
                'name' => 'Сливки питьевые 10',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-10',
            ],
            [
                'name' => 'Сливки питьевые с массовой долей жира от 10 до 19',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-с-массовой-долей-жира-от-10-до-19',
            ],
            [
                'name' => 'Сливки питьевые с массовой долей жира от 10 до 19 ультапастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-с-массовой-долей-жира-от-10-до-19-ультапастеризованные',
            ],
            [
                'name' => 'Сливки питьевые ультрапастеризованные',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-ультрапастеризованные',
            ],
            [
                'name' => 'Сливки питьевые ультрапастеризованные 10',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-ультрапастеризованные-10',
            ],
            [
                'name' => 'Сливки питьевые ультрапастеризованные с массовой долей жира 10 гост 31451 2013',
                'parent_id' => null,
                'source_tag' => 'ru:сливки-питьевые-ультрапастеризованные-с-массовой-долей-жира-10-гост-31451-2013',
            ],
            [
                'name' => 'Сливочные сосиски',
                'parent_id' => null,
                'source_tag' => 'ru:сливочные-сосиски',
            ],
            [
                'name' => 'Слоеные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:слоеные-изделия',
            ],
            [
                'name' => 'Слойка',
                'parent_id' => null,
                'source_tag' => 'ru:слойка',
            ],
            [
                'name' => 'Слойка с сыром',
                'parent_id' => null,
                'source_tag' => 'ru:слойка-с-сыром',
            ],
            [
                'name' => 'Смеси для приготовления кулинарных изделий',
                'parent_id' => null,
                'source_tag' => 'ru:смеси-для-приготовления-кулинарных-изделий',
            ],
            [
                'name' => 'Смеси для приготовления кулинарных изделий приправы',
                'parent_id' => null,
                'source_tag' => 'ru:смеси-для-приготовления-кулинарных-изделий-приправы',
            ],
            [
                'name' => 'Смеси для приготовления кулинарных изделий приправы смесь для приготовления блюда вкусные картофельные дольки',
                'parent_id' => null,
                'source_tag' => 'ru:смеси-для-приготовления-кулинарных-изделий-приправы-смесь-для-приготовления-блюда-вкусные-картофельные-дольки',
            ],
            [
                'name' => 'Смеси овощные быстрозамороженные',
                'parent_id' => null,
                'source_tag' => 'ru:смеси-овощные-быстрозамороженные',
            ],
            [
                'name' => 'Смесь',
                'parent_id' => null,
                'source_tag' => 'ru:смесь',
            ],
            [
                'name' => 'Смесь для выпечки',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-для-выпечки',
            ],
            [
                'name' => 'Смесь из сушеных орехов и фруктов',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-из-сушеных-орехов-и-фруктов',
            ],
            [
                'name' => 'Смесь кисломолочная последующая адаптированная на основе частично гидролизованных белков обогащенная пробиотическими культурами и нуклеотидами для питания детей старше 6 ти месяцев',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-кисломолочная-последующая-адаптированная-на-основе-частично-гидролизованных-белков-обогащенная-пробиотическими-культурами-и-нуклеотидами-для-питания-детей-старше-6-ти-месяцев',
            ],
            [
                'name' => 'Смесь овощная быстрозамороженная',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-овощная-быстрозамороженная',
            ],
            [
                'name' => 'Смесь овощная быстрозамороженная овощной суп',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-овощная-быстрозамороженная-овощной-суп',
            ],
            [
                'name' => 'Смесь орехово фруктовая',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-орехово-фруктовая',
            ],
            [
                'name' => 'Смесь фруктов сушеных арахиса цукатов ядер орехов',
                'parent_id' => null,
                'source_tag' => 'ru:смесь-фруктов-сушеных-арахиса-цукатов-ядер-орехов',
            ],
            [
                'name' => 'Сметана 19',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-19',
            ],
            [
                'name' => 'Сметана 20',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-20',
            ],
            [
                'name' => 'Сметана 20 жирности',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-20-жирности',
            ],
            [
                'name' => 'Сметана 30',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-30',
            ],
            [
                'name' => 'Сметана массовая доля жира 15 гост 31452 2012',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-массовая-доля-жира-15-гост-31452-2012',
            ],
            [
                'name' => 'Сметана массовой долей жира 15',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-массовой-долей-жира-15',
            ],
            [
                'name' => 'Сметана отборная с массовой долей жира от 19 до 25',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-отборная-с-массовой-долей-жира-от-19-до-25',
            ],
            [
                'name' => 'Сметана с м д ж 20',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-с-м-д-ж-20',
            ],
            [
                'name' => 'Сметана с массовой долей жира 10',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-с-массовой-долей-жира-10',
            ],
            [
                'name' => 'Сметана с массовой долей жира 20',
                'parent_id' => null,
                'source_tag' => 'ru:сметана-с-массовой-долей-жира-20',
            ],
            [
                'name' => 'Снежок 2',
                'parent_id' => null,
                'source_tag' => 'ru:снежок-2',
            ],
            [
                'name' => 'Снек',
                'parent_id' => null,
                'source_tag' => 'ru:снек',
            ],
            [
                'name' => 'Снеки',
                'parent_id' => null,
                'source_tag' => 'ru:снеки',
            ],
            [
                'name' => 'Снеки хрустящие глазированные шоколадным сиропом',
                'parent_id' => null,
                'source_tag' => 'ru:снеки-хрустящие-глазированные-шоколадным-сиропом',
            ],
            [
                'name' => 'Снеки хрустящие глазированные шоколадным сиропом шарики',
                'parent_id' => null,
                'source_tag' => 'ru:снеки-хрустящие-глазированные-шоколадным-сиропом-шарики',
            ],
            [
                'name' => 'Снэк',
                'parent_id' => null,
                'source_tag' => 'ru:снэк',
            ],
            [
                'name' => 'Снэки',
                'parent_id' => null,
                'source_tag' => 'ru:снэки',
            ],
            [
                'name' => 'Сода пищевая гост 2156 76',
                'parent_id' => null,
                'source_tag' => 'ru:сода-пищевая-гост-2156-76',
            ],
            [
                'name' => 'Соевые кусочки',
                'parent_id' => null,
                'source_tag' => 'ru:соевые-кусочки',
            ],
            [
                'name' => 'Соевые соусы для суши',
                'parent_id' => null,
                'source_tag' => 'ru:соевые-соусы-для-суши',
            ],
            [
                'name' => 'Соевые соусы естественного брожения',
                'parent_id' => null,
                'source_tag' => 'ru:соевые-соусы-естественного-брожения',
            ],
            [
                'name' => 'Сок',
                'parent_id' => null,
                'source_tag' => 'ru:сок',
            ],
            [
                'name' => 'Сок апельсиновый',
                'parent_id' => null,
                'source_tag' => 'ru:сок-апельсиновый',
            ],
            [
                'name' => 'Сок апельсиновый пастеризованный',
                'parent_id' => null,
                'source_tag' => 'ru:сок-апельсиновый-пастеризованный',
            ],
            [
                'name' => 'Сок гавайский микс',
                'parent_id' => null,
                'source_tag' => 'ru:сок-гавайский-микс',
            ],
            [
                'name' => 'Сок гранатовый пастеризованный осветленный восстановленный из концентрированного сока',
                'parent_id' => null,
                'source_tag' => 'ru:сок-гранатовый-пастеризованный-осветленный-восстановленный-из-концентрированного-сока',
            ],
            [
                'name' => 'Сок гранатовый прямого отжима',
                'parent_id' => null,
                'source_tag' => 'ru:сок-гранатовый-прямого-отжима',
            ],
            [
                'name' => 'Сок гранатовый прямого отжима неосветлённый',
                'parent_id' => null,
                'source_tag' => 'ru:сок-гранатовый-прямого-отжима-неосветлённый',
            ],
            [
                'name' => 'Сок лимона',
                'parent_id' => null,
                'source_tag' => 'ru:сок-лимона',
            ],
            [
                'name' => 'Сок морковный восстановленный с мякотью',
                'parent_id' => null,
                'source_tag' => 'ru:сок-морковный-восстановленный-с-мякотью',
            ],
            [
                'name' => 'Сок морковный восстановленный с мякотью гомогенизированный',
                'parent_id' => null,
                'source_tag' => 'ru:сок-морковный-восстановленный-с-мякотью-гомогенизированный',
            ],
            [
                'name' => 'Сок морковный восстановленный с мякотью гомогенизированный гост 32100 2013',
                'parent_id' => null,
                'source_tag' => 'ru:сок-морковный-восстановленный-с-мякотью-гомогенизированный-гост-32100-2013',
            ],
            [
                'name' => 'Сок овощной восстановленный',
                'parent_id' => null,
                'source_tag' => 'ru:сок-овощной-восстановленный',
            ],
            [
                'name' => 'Сок овощной восстановленный с солью',
                'parent_id' => null,
                'source_tag' => 'ru:сок-овощной-восстановленный-с-солью',
            ],
            [
                'name' => 'Сок томатный',
                'parent_id' => null,
                'source_tag' => 'ru:сок-томатный',
            ],
            [
                'name' => 'Сок томатный восстановленный с мякотью с солью и сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:сок-томатный-восстановленный-с-мякотью-с-солью-и-сахаром',
            ],
            [
                'name' => 'Сок яблочный',
                'parent_id' => null,
                'source_tag' => 'ru:сок-яблочный',
            ],
            [
                'name' => 'Соки',
                'parent_id' => null,
                'source_tag' => 'ru:соки',
            ],
            [
                'name' => 'Соления',
                'parent_id' => null,
                'source_tag' => 'ru:соления',
            ],
            [
                'name' => 'Соленое печенье',
                'parent_id' => null,
                'source_tag' => 'ru:соленое-печенье',
            ],
            [
                'name' => 'Соленые закуски',
                'parent_id' => null,
                'source_tag' => 'ru:соленые-закуски',
            ],
            [
                'name' => 'Соленья',
                'parent_id' => null,
                'source_tag' => 'ru:соленья',
            ],
            [
                'name' => 'Соломка и хлебные палочки из пшеничной муки высшего сорта фасованные',
                'parent_id' => null,
                'source_tag' => 'ru:соломка-и-хлебные-палочки-из-пшеничной-муки-высшего-сорта-фасованные',
            ],
            [
                'name' => 'Соль поваренная пищевая каменная молотая без добавок',
                'parent_id' => null,
                'source_tag' => 'ru:соль-поваренная-пищевая-каменная-молотая-без-добавок',
            ],
            [
                'name' => 'Соль поваренная пищевая каменная молотая для засолки и консервирования продуктов сорт высший помол № 1',
                'parent_id' => null,
                'source_tag' => 'ru:соль-поваренная-пищевая-каменная-молотая-для-засолки-и-консервирования-продуктов-сорт-высший-помол-№-1',
            ],
            [
                'name' => 'Соль поваренная пищевая молотая высший сорт помол № 1',
                'parent_id' => null,
                'source_tag' => 'ru:соль-поваренная-пищевая-молотая-высший-сорт-помол-№-1',
            ],
            [
                'name' => 'Соль поваренная пищевая молотая гост р 51574 2000 произведено из соли каменной ту 9192 002 00352851 04 сорт высший помол № 3',
                'parent_id' => null,
                'source_tag' => 'ru:соль-поваренная-пищевая-молотая-гост-р-51574-2000-произведено-из-соли-каменной-ту-9192-002-00352851-04-сорт-высший-помол-№-3',
            ],
            [
                'name' => 'Солёные огурцы',
                'parent_id' => null,
                'source_tag' => 'ru:солёные-огурцы',
            ],
            [
                'name' => 'Сорт второй',
                'parent_id' => null,
                'source_tag' => 'ru:сорт-второй',
            ],
            [
                'name' => 'Сосиски',
                'parent_id' => null,
                'source_tag' => 'ru:сосиски',
            ],
            [
                'name' => 'Сосиски сливочные',
                'parent_id' => null,
                'source_tag' => 'ru:сосиски-сливочные',
            ],
            [
                'name' => 'Сосиски сливочные по черкизовски пмо шт 0 65 кг з а охл',
                'parent_id' => null,
                'source_tag' => 'ru:сосиски-сливочные-по-черкизовски-пмо-шт-0-65-кг-з-а-охл',
            ],
            [
                'name' => 'Соус майонезный',
                'parent_id' => null,
                'source_tag' => 'ru:соус-майонезный',
            ],
            [
                'name' => 'Соус майонезный с зернами горчицы гост 31761 2012',
                'parent_id' => null,
                'source_tag' => 'ru:соус-майонезный-с-зернами-горчицы-гост-31761-2012',
            ],
            [
                'name' => 'Соус майонезный сырный гост 31761 2012',
                'parent_id' => null,
                'source_tag' => 'ru:соус-майонезный-сырный-гост-31761-2012',
            ],
            [
                'name' => 'Соус на основе растительных масел',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел',
            ],
            [
                'name' => 'Соус на основе растительных масел гост 31755',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-гост-31755',
            ],
            [
                'name' => 'Соус на основе растительных масел сырный',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-сырный',
            ],
            [
                'name' => 'Соус на основе растительных масел цезарь хайнц',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-цезарь-хайнц',
            ],
            [
                'name' => 'Соус на основе растительных масел чесночный гост 31755',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-чесночный-гост-31755',
            ],
            [
                'name' => 'Соус на основе растительных масел чесночный классический',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-чесночный-классический',
            ],
            [
                'name' => 'Соус на основе растительных масел чесночный массовая доля жира 60 гост 31755 2012',
                'parent_id' => null,
                'source_tag' => 'ru:соус-на-основе-растительных-масел-чесночный-массовая-доля-жира-60-гост-31755-2012',
            ],
            [
                'name' => 'Соус соевый ту 9162 002 93651115 06',
                'parent_id' => null,
                'source_tag' => 'ru:соус-соевый-ту-9162-002-93651115-06',
            ],
            [
                'name' => 'Соус терияки',
                'parent_id' => null,
                'source_tag' => 'ru:соус-терияки',
            ],
            [
                'name' => 'Соус томатный сальса',
                'parent_id' => null,
                'source_tag' => 'ru:соус-томатный-сальса',
            ],
            [
                'name' => 'Соусы для суши',
                'parent_id' => null,
                'source_tag' => 'ru:соусы-для-суши',
            ],
            [
                'name' => 'Соусы на основе растительных масел 31755 2012',
                'parent_id' => null,
                'source_tag' => 'ru:соусы-на-основе-растительных-масел-31755-2012',
            ],
            [
                'name' => 'Соусы приправы и пряности смешанные мука и порошок горчичные горчица готовая',
                'parent_id' => null,
                'source_tag' => 'ru:соусы-приправы-и-пряности-смешанные-мука-и-порошок-горчичные-горчица-готовая',
            ],
            [
                'name' => 'Соусы столовые острый соус сладкий чили',
                'parent_id' => null,
                'source_tag' => 'ru:соусы-столовые-острый-соус-сладкий-чили',
            ],
            [
                'name' => 'Спагетти группа в высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:спагетти-группа-в-высший-сорт',
            ],
            [
                'name' => 'Спагетти группы в высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:спагетти-группы-в-высшего-сорта',
            ],
            [
                'name' => 'Спагетти изделия макаронные группы в гост 31743 2012',
                'parent_id' => null,
                'source_tag' => 'ru:спагетти-изделия-макаронные-группы-в-гост-31743-2012',
            ],
            [
                'name' => 'Спаржа по корейски',
                'parent_id' => null,
                'source_tag' => 'ru:спаржа-по-корейски',
            ],
            [
                'name' => 'Специи и приправы',
                'parent_id' => null,
                'source_tag' => 'ru:специи-и-приправы',
            ],
            [
                'name' => 'Спортивное питание',
                'parent_id' => null,
                'source_tag' => 'ru:спортивное-питание',
            ],
            [
                'name' => 'Спортивнон питание',
                'parent_id' => null,
                'source_tag' => 'ru:спортивнон-питание',
            ],
            [
                'name' => 'Спортпит',
                'parent_id' => null,
                'source_tag' => 'ru:спортпит',
            ],
            [
                'name' => 'Спп хлеб жатва подов',
                'parent_id' => null,
                'source_tag' => 'ru:спп-хлеб-жатва-подов',
            ],
            [
                'name' => 'Спреды',
                'parent_id' => null,
                'source_tag' => 'ru:спреды',
            ],
            [
                'name' => 'Средства гигиены',
                'parent_id' => null,
                'source_tag' => 'ru:средства-гигиены',
            ],
            [
                'name' => 'Стейк',
                'parent_id' => null,
                'source_tag' => 'ru:стейк',
            ],
            [
                'name' => 'Стейк из рыбы',
                'parent_id' => null,
                'source_tag' => 'ru:стейк-из-рыбы',
            ],
            [
                'name' => 'Стрипсы куриные',
                'parent_id' => null,
                'source_tag' => 'ru:стрипсы-куриные',
            ],
            [
                'name' => 'Сулини',
                'parent_id' => null,
                'source_tag' => 'ru:сулини',
            ],
            [
                'name' => 'Суп грибной с овощами',
                'parent_id' => null,
                'source_tag' => 'ru:суп-грибной-с-овощами',
            ],
            [
                'name' => 'Суп мгновенного приготовления крем суп 2 в 1 гороховый по голландски',
                'parent_id' => null,
                'source_tag' => 'ru:суп-мгновенного-приготовления-крем-суп-2-в-1-гороховый-по-голландски',
            ],
            [
                'name' => 'Суп с вермишелью со вкусом курицы',
                'parent_id' => null,
                'source_tag' => 'ru:суп-с-вермишелью-со-вкусом-курицы',
            ],
            [
                'name' => 'Супы и бульоны куриные',
                'parent_id' => null,
                'source_tag' => 'ru:супы-и-бульоны-куриные',
            ],
            [
                'name' => 'Суфле',
                'parent_id' => null,
                'source_tag' => 'ru:суфле',
            ],
            [
                'name' => 'Суфле молочное',
                'parent_id' => null,
                'source_tag' => 'ru:суфле-молочное',
            ],
            [
                'name' => 'Сухари ржаные со вкусом сыра и сёмги',
                'parent_id' => null,
                'source_tag' => 'ru:сухари ржаные со вкусом сыра и сёмги',
            ],
            [
                'name' => 'Сухари ванильные',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-ванильные',
            ],
            [
                'name' => 'Сухари ореховые',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-ореховые',
            ],
            [
                'name' => 'Сухари панировочные',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-панировочные',
            ],
            [
                'name' => 'Сухари пермские',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-пермские',
            ],
            [
                'name' => 'Сухари с ванилином',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-с-ванилином',
            ],
            [
                'name' => 'Сухари с изюмом',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-с-изюмом',
            ],
            [
                'name' => 'Сухари с орехами',
                'parent_id' => null,
                'source_tag' => 'ru:сухари-с-орехами',
            ],
            [
                'name' => 'Сухарики',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики',
            ],
            [
                'name' => 'Сухарики пшеничные',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики-пшеничные',
            ],
            [
                'name' => 'Сухарики пшеничные с прованскими травами',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики-пшеничные-с-прованскими-травами',
            ],
            [
                'name' => 'Сухарики пшеничные со вкусом бекона',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики-пшеничные-со-вкусом-бекона',
            ],
            [
                'name' => 'Сухарики ржано пшеничный со вкусом сыра и семги',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики-ржано-пшеничный-со-вкусом-сыра-и-семги',
            ],
            [
                'name' => 'Сухарики ржаные со вкусом сыра',
                'parent_id' => null,
                'source_tag' => 'ru:сухарики-ржаные-со-вкусом-сыра',
            ],
            [
                'name' => 'Сухие завтраки',
                'parent_id' => null,
                'source_tag' => 'ru:сухие-завтраки',
            ],
            [
                'name' => 'Сухое молоко',
                'parent_id' => null,
                'source_tag' => 'ru:сухое-молоко',
            ],
            [
                'name' => 'Сухой завтрак шарики кукурузные',
                'parent_id' => null,
                'source_tag' => 'ru:сухой-завтрак-шарики-кукурузные',
            ],
            [
                'name' => 'Сухой суп',
                'parent_id' => null,
                'source_tag' => 'ru:сухой-суп',
            ],
            [
                'name' => 'Сухофрукты',
                'parent_id' => null,
                'source_tag' => 'ru:сухофрукты',
            ],
            [
                'name' => 'Сушеные ягоды',
                'parent_id' => null,
                'source_tag' => 'ru:сушеные-ягоды',
            ],
            [
                'name' => 'Сушки с ароматом ванилина',
                'parent_id' => null,
                'source_tag' => 'ru:сушки-с-ароматом-ванилина',
            ],
            [
                'name' => 'Сушёные фрукты',
                'parent_id' => null,
                'source_tag' => 'ru:сушёные-фрукты',
            ],
            [
                'name' => 'Сыворотка',
                'parent_id' => null,
                'source_tag' => 'ru:сыворотка',
            ],
            [
                'name' => 'Сыр',
                'parent_id' => null,
                'source_tag' => 'ru:сыр',
            ],
            [
                'name' => 'Сыр творожный из коровьего молока',
                'parent_id' => null,
                'source_tag' => 'ru:сыр творожный из коровьего молока',
            ],
            [
                'name' => 'Сыр адыгейский массовая доля жира в пересчете на сухое вещество 45',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-адыгейский-массовая-доля-жира-в-пересчете-на-сухое-вещество-45',
            ],
            [
                'name' => 'Сыр брест литовск классический массовой долей жира в сухом веществе 45 фасованный нарезка брусок',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-брест-литовск-классический-массовой-долей-жира-в-сухом-веществе-45-фасованный-нарезка-брусок',
            ],
            [
                'name' => 'Сыр голландский 45 брус',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-голландский-45-брус',
            ],
            [
                'name' => 'Сыр голландский фасованный',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-голландский-фасованный',
            ],
            [
                'name' => 'Сыр маскарпоне',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-маскарпоне',
            ],
            [
                'name' => 'Сыр плавленый',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый',
            ],
            [
                'name' => 'Сыр плавленый ассорти',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-ассорти',
            ],
            [
                'name' => 'Сыр плавленый колбасный копченый с массовой долей жира в сухом веществе 40',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-колбасный-копченый-с-массовой-долей-жира-в-сухом-веществе-40',
            ],
            [
                'name' => 'Сыр плавленый маасдам президент',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-маасдам-президент',
            ],
            [
                'name' => 'Сыр плавленый пастообразный с грибами массовая доля жира в пересчете на сухое вещество 44',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-пастообразный-с-грибами-массовая-доля-жира-в-пересчете-на-сухое-вещество-44',
            ],
            [
                'name' => 'Сыр плавленый с массовой долей жира в сухом веществе 60',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-с-массовой-долей-жира-в-сухом-веществе-60',
            ],
            [
                'name' => 'Сыр плавленый сливочный',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-сливочный',
            ],
            [
                'name' => 'Сыр плавленый сливочный с грибами массовая доля жира в сухом веществе 60',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-сливочный-с-грибами-массовая-доля-жира-в-сухом-веществе-60',
            ],
            [
                'name' => 'Сыр плавленый янтарь массовая доля жира в сухом веществе 60',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-плавленый-янтарь-массовая-доля-жира-в-сухом-веществе-60',
            ],
            [
                'name' => 'Сыр полутвердый российский фасованный с массовой долей жира в сухом вещества 50',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-полутвердый-российский-фасованный-с-массовой-долей-жира-в-сухом-вещества-50',
            ],
            [
                'name' => 'Сыр полутвёрдый фасованный российский',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-полутвёрдый-фасованный-российский',
            ],
            [
                'name' => 'Сыр рассольный жирный',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-рассольный-жирный',
            ],
            [
                'name' => 'Сыр рассольный из коровьего молока',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-рассольный-из-коровьего-молока',
            ],
            [
                'name' => 'Сыр российский',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-российский',
            ],
            [
                'name' => 'Сыр российский молодой 50',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-российский-молодой-50',
            ],
            [
                'name' => 'Сыр сливочный',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-сливочный',
            ],
            [
                'name' => 'Сыр творожный с массовой долей жира в сухом веществе 60',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-творожный-с-массовой-долей-жира-в-сухом-веществе-60',
            ],
            [
                'name' => 'Сыр творожный сливочный массовая доля жира 23',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-творожный-сливочный-массовая-доля-жира-23',
            ],
            [
                'name' => 'Сыр тильзитер',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-тильзитер',
            ],
            [
                'name' => 'Сыр фасованный пошехонский массовая доля жира в сухом веществе 45',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-фасованный-пошехонский-массовая-доля-жира-в-сухом-веществе-45',
            ],
            [
                'name' => 'Сыр фасованный российский 50',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-фасованный-российский-50',
            ],
            [
                'name' => 'Сыр фасованный российский 50 по гост 32260 2013',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-фасованный-российский-50-по-гост-32260-2013',
            ],
            [
                'name' => 'Сыр фасованный сливочный с массовой долей жира в сухом веществе 50',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-фасованный-сливочный-с-массовой-долей-жира-в-сухом-веществе-50',
            ],
            [
                'name' => 'Сыр фета',
                'parent_id' => null,
                'source_tag' => 'ru:сыр-фета',
            ],
            [
                'name' => 'Сырки',
                'parent_id' => null,
                'source_tag' => 'ru:сырки',
            ],
            [
                'name' => 'Сырки глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные',
            ],
            [
                'name' => 'Сырки глазированные 23',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные-23',
            ],
            [
                'name' => 'Сырки глазированные ванильные',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные-ванильные',
            ],
            [
                'name' => 'Сырки глазированные с варёной сгущёнкой',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные-с-варёной-сгущёнкой',
            ],
            [
                'name' => 'Сырки глазированные с кокосом',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные-с-кокосом',
            ],
            [
                'name' => 'Сырки глазированные со вкусом ванили и варёной сгущёнки',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-глазированные-со-вкусом-ванили-и-варёной-сгущёнки',
            ],
            [
                'name' => 'Сырки творожные',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-творожные',
            ],
            [
                'name' => 'Сырки творожные глазированные',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-творожные-глазированные',
            ],
            [
                'name' => 'Сырки творожные глазированные с варёной сгущёнкой',
                'parent_id' => null,
                'source_tag' => 'ru:сырки-творожные-глазированные-с-варёной-сгущёнкой',
            ],
            [
                'name' => 'Сырники',
                'parent_id' => null,
                'source_tag' => 'ru:сырники',
            ],
            [
                'name' => 'Сырные наггетсы',
                'parent_id' => null,
                'source_tag' => 'ru:сырные-наггетсы',
            ],
            [
                'name' => 'Сырные палочки',
                'parent_id' => null,
                'source_tag' => 'ru:сырные-палочки',
            ],
            [
                'name' => 'Сырный маг',
                'parent_id' => null,
                'source_tag' => 'ru:сырный-маг',
            ],
            [
                'name' => 'Сырный пирог',
                'parent_id' => null,
                'source_tag' => 'ru:сырный-пирог',
            ],
            [
                'name' => 'Сырный соус',
                'parent_id' => null,
                'source_tag' => 'ru:сырный-соус',
            ],
            [
                'name' => 'Сырок',
                'parent_id' => null,
                'source_tag' => 'ru:сырок',
            ],
            [
                'name' => 'Сырок глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:сырок глазированный',
            ],
            [
                'name' => 'Сырок творожный',
                'parent_id' => null,
                'source_tag' => 'ru:сырок-творожный',
            ],
            [
                'name' => 'Сырок творожный глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:сырок-творожный-глазированный',
            ],
            [
                'name' => 'Сырок творожный глазированный светаево',
                'parent_id' => null,
                'source_tag' => 'ru:сырок-творожный-глазированный-светаево',
            ],
            [
                'name' => 'Сырок творожный картошка глазированный',
                'parent_id' => null,
                'source_tag' => 'ru:сырок-творожный-картошка-глазированный',
            ],
            [
                'name' => 'Сыры мягкие',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-мягкие',
            ],
            [
                'name' => 'Сыры плавленые',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-плавленые',
            ],
            [
                'name' => 'Сыры плавленые пастообразные',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-плавленые-пастообразные',
            ],
            [
                'name' => 'Сыры рассольные',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-рассольные',
            ],
            [
                'name' => 'Сыры с мдж в сухом веществе 50',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-с-мдж-в-сухом-веществе-50',
            ],
            [
                'name' => 'Сыры твёрдые сычужные',
                'parent_id' => null,
                'source_tag' => 'ru:сыры-твёрдые-сычужные',
            ],
            [
                'name' => 'Сытное',
                'parent_id' => null,
                'source_tag' => 'ru:сытное',
            ],
            [
                'name' => 'Сэндвич',
                'parent_id' => null,
                'source_tag' => 'ru:сэндвич',
            ],
            [
                'name' => 'Табачные стики',
                'parent_id' => null,
                'source_tag' => 'ru:табачные-стики',
            ],
            [
                'name' => 'Таблетки от гипогликемии',
                'parent_id' => null,
                'source_tag' => 'ru:таблетки-от-гипогликемии',
            ],
            [
                'name' => 'Тара',
                'parent_id' => null,
                'source_tag' => 'ru:тара',
            ],
            [
                'name' => 'Тарталетки',
                'parent_id' => null,
                'source_tag' => 'ru:тарталетки',
            ],
            [
                'name' => 'Тарталетки лукошко',
                'parent_id' => null,
                'source_tag' => 'ru:тарталетки-лукошко',
            ],
            [
                'name' => 'Творог 1',
                'parent_id' => null,
                'source_tag' => 'ru:творог-1',
            ],
            [
                'name' => 'Творог 18',
                'parent_id' => null,
                'source_tag' => 'ru:творог-18',
            ],
            [
                'name' => 'Творог 4',
                'parent_id' => null,
                'source_tag' => 'ru:творог-4',
            ],
            [
                'name' => 'Творог 5',
                'parent_id' => null,
                'source_tag' => 'ru:творог-5',
            ],
            [
                'name' => 'Творог 9',
                'parent_id' => null,
                'source_tag' => 'ru:творог-9',
            ],
            [
                'name' => 'Творог гост 31453 2013 массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:творог-гост-31453-2013-массовая-доля-жира-5',
            ],
            [
                'name' => 'Творог детский',
                'parent_id' => null,
                'source_tag' => 'ru:творог-детский',
            ],
            [
                'name' => 'Творог детский 4',
                'parent_id' => null,
                'source_tag' => 'ru:творог-детский-4',
            ],
            [
                'name' => 'Творог зерненый массовой долей жира 3',
                'parent_id' => null,
                'source_tag' => 'ru:творог-зерненый-массовой-долей-жира-3',
            ],
            [
                'name' => 'Творог массовой долей жира 1',
                'parent_id' => null,
                'source_tag' => 'ru:творог-массовой-долей-жира-1',
            ],
            [
                'name' => 'Творог мягкий массовая доля жира 4',
                'parent_id' => null,
                'source_tag' => 'ru:творог-мягкий-массовая-доля-жира-4',
            ],
            [
                'name' => 'Творог мягкий массовая доля жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:творог-мягкий-массовая-доля-жира-5',
            ],
            [
                'name' => 'Творог мягкий обезжиренный',
                'parent_id' => null,
                'source_tag' => 'ru:творог-мягкий-обезжиренный',
            ],
            [
                'name' => 'Творог обезжиренный',
                'parent_id' => null,
                'source_tag' => 'ru:творог-обезжиренный',
            ],
            [
                'name' => 'Творог обезжиренный 0',
                'parent_id' => null,
                'source_tag' => 'ru:творог-обезжиренный-0',
            ],
            [
                'name' => 'Творог обезжиренный массовая доля жира 0',
                'parent_id' => null,
                'source_tag' => 'ru:творог-обезжиренный-массовая-доля-жира-0',
            ],
            [
                'name' => 'Творог обезжиренный массовая доля жира менее 1',
                'parent_id' => null,
                'source_tag' => 'ru:творог-обезжиренный-массовая-доля-жира-менее-1',
            ],
            [
                'name' => 'Творог обезжиренный с жирностью 0',
                'parent_id' => null,
                'source_tag' => 'ru:творог-обезжиренный-с-жирностью-0',
            ],
            [
                'name' => 'Творог с изюмом',
                'parent_id' => null,
                'source_tag' => 'ru:творог-с-изюмом',
            ],
            [
                'name' => 'Творог с м д ж 9',
                'parent_id' => null,
                'source_tag' => 'ru:творог-с-м-д-ж-9',
            ],
            [
                'name' => 'Творог с массовой долей жира 5',
                'parent_id' => null,
                'source_tag' => 'ru:творог-с-массовой-долей-жира-5',
            ],
            [
                'name' => 'Творог с массовой долей жира 9',
                'parent_id' => null,
                'source_tag' => 'ru:творог-с-массовой-долей-жира-9',
            ],
            [
                'name' => 'Творожная масса',
                'parent_id' => null,
                'source_tag' => 'ru:творожная-масса',
            ],
            [
                'name' => 'Творожная масса с наполнителем',
                'parent_id' => null,
                'source_tag' => 'ru:творожная-масса-с-наполнителем',
            ],
            [
                'name' => 'Творожная масса с сахаром',
                'parent_id' => null,
                'source_tag' => 'ru:творожная-масса-с-сахаром',
            ],
            [
                'name' => 'Творожная масса с сахаром и ароматом ванили',
                'parent_id' => null,
                'source_tag' => 'ru:творожная-масса-с-сахаром-и-ароматом-ванили',
            ],
            [
                'name' => 'Творожные десерты',
                'parent_id' => null,
                'source_tag' => 'ru:творожные-десерты',
            ],
            [
                'name' => 'Творожные сырки',
                'parent_id' => null,
                'source_tag' => 'ru:творожные-сырки',
            ],
            [
                'name' => 'Творожный сыр',
                'parent_id' => null,
                'source_tag' => 'ru:творожный сыр',
            ],
            [
                'name' => 'Творожный десерт',
                'parent_id' => null,
                'source_tag' => 'ru:творожный-десерт',
            ],
            [
                'name' => 'Творожный продукт',
                'parent_id' => null,
                'source_tag' => 'ru:творожный-продукт',
            ],
            [
                'name' => 'Творожный сыр',
                'parent_id' => null,
                'source_tag' => 'ru:творожный-сыр',
            ],
            [
                'name' => 'Творожный сыр сливочный',
                'parent_id' => null,
                'source_tag' => 'ru:творожный-сыр-сливочный',
            ],
            [
                'name' => 'Телевизор',
                'parent_id' => null,
                'source_tag' => 'ru:телевизор',
            ],
            [
                'name' => 'Темный шоколад и белый шоколад с цедрой апельсина',
                'parent_id' => null,
                'source_tag' => 'ru:темный-шоколад-и-белый-шоколад-с-цедрой-апельсина',
            ],
            [
                'name' => 'Терияки',
                'parent_id' => null,
                'source_tag' => 'ru:терияки',
            ],
            [
                'name' => 'Тесто',
                'parent_id' => null,
                'source_tag' => 'ru:тесто',
            ],
            [
                'name' => 'Тесто быстрозамороженное слоеное бездрожжевое',
                'parent_id' => null,
                'source_tag' => 'ru:тесто-быстрозамороженное-слоеное-бездрожжевое',
            ],
            [
                'name' => 'Тесто дрожжевое быстрозамороженное',
                'parent_id' => null,
                'source_tag' => 'ru:тесто-дрожжевое-быстрозамороженное',
            ],
            [
                'name' => 'Тесто слоёное дрожжевое замороженное',
                'parent_id' => null,
                'source_tag' => 'ru:тесто-слоёное-дрожжевое-замороженное',
            ],
            [
                'name' => 'Товары рыбные в расфасовке',
                'parent_id' => null,
                'source_tag' => 'ru:товары-рыбные-в-расфасовке',
            ],
            [
                'name' => 'Только разогреть',
                'parent_id' => null,
                'source_tag' => 'ru:только разогреть',
            ],
            [
                'name' => 'Томатная паста',
                'parent_id' => null,
                'source_tag' => 'ru:томатная-паста',
            ],
            [
                'name' => 'Томатная паста массовая доля сухого вещества 18 20',
                'parent_id' => null,
                'source_tag' => 'ru:томатная-паста-массовая-доля-сухого-вещества-18-20',
            ],
            [
                'name' => 'Томатная паста стерилизованная массовая доля растворимых сухих веществ 25 гост р 54678 2011',
                'parent_id' => null,
                'source_tag' => 'ru:томатная-паста-стерилизованная-массовая-доля-растворимых-сухих-веществ-25-гост-р-54678-2011',
            ],
            [
                'name' => 'Томаты',
                'parent_id' => null,
                'source_tag' => 'ru:томаты',
            ],
            [
                'name' => 'Томаты в томатном соке',
                'parent_id' => null,
                'source_tag' => 'ru:томаты-в-томатном-соке',
            ],
            [
                'name' => 'Томаты маринованные консервы овощные стерилизованные сорт первый',
                'parent_id' => null,
                'source_tag' => 'ru:томаты-маринованные-консервы-овощные-стерилизованные-сорт-первый',
            ],
            [
                'name' => 'Томаты неочищенные в томатном соке',
                'parent_id' => null,
                'source_tag' => 'ru:томаты-неочищенные-в-томатном-соке',
            ],
            [
                'name' => 'Томаты свежие',
                'parent_id' => null,
                'source_tag' => 'ru:томаты-свежие',
            ],
            [
                'name' => 'Томаты свежие розовые',
                'parent_id' => null,
                'source_tag' => 'ru:томаты-свежие-розовые',
            ],
            [
                'name' => 'Топпинги',
                'parent_id' => null,
                'source_tag' => 'ru:топпинги',
            ],
            [
                'name' => 'Торт',
                'parent_id' => null,
                'source_tag' => 'ru:торт',
            ],
            [
                'name' => 'Торт вафельный',
                'parent_id' => null,
                'source_tag' => 'ru:торт вафельный',
            ],
            [
                'name' => 'Торт вафельный глазированный шоколадно пралиновый',
                'parent_id' => null,
                'source_tag' => 'ru:торт-вафельный-глазированный-шоколадно-пралиновый',
            ],
            [
                'name' => 'Торт замороженный',
                'parent_id' => null,
                'source_tag' => 'ru:торт-замороженный',
            ],
            [
                'name' => 'Торты',
                'parent_id' => null,
                'source_tag' => 'ru:торты',
            ],
            [
                'name' => 'Торты бисквитно кремовый',
                'parent_id' => null,
                'source_tag' => 'ru:торты-бисквитно-кремовый',
            ],
            [
                'name' => 'Торты бисквитные',
                'parent_id' => null,
                'source_tag' => 'ru:торты-бисквитные',
            ],
            [
                'name' => 'Торты бисквитные типа птичье молоко',
                'parent_id' => null,
                'source_tag' => 'ru:торты-бисквитные-типа-птичье-молоко',
            ],
            [
                'name' => 'Тофу копчёный',
                'parent_id' => null,
                'source_tag' => 'ru:тофу-копчёный',
            ],
            [
                'name' => 'Травяной чай',
                'parent_id' => null,
                'source_tag' => 'ru:травяной-чай',
            ],
            [
                'name' => 'Треска малосоленая филе ломтики в масле',
                'parent_id' => null,
                'source_tag' => 'ru:треска-малосоленая-филе-ломтики-в-масле',
            ],
            [
                'name' => 'Тресковые треугольники',
                'parent_id' => null,
                'source_tag' => 'ru:тресковые-треугольники',
            ],
            [
                'name' => 'Трубач консервированный',
                'parent_id' => null,
                'source_tag' => 'ru:трубач-консервированный',
            ],
            [
                'name' => 'Туалетная бумага',
                'parent_id' => null,
                'source_tag' => 'ru:туалетная-бумага',
            ],
            [
                'name' => 'Тунец в масле для салатов',
                'parent_id' => null,
                'source_tag' => 'ru:тунец-в-масле-для-салатов',
            ],
            [
                'name' => 'Тунец филе в масле',
                'parent_id' => null,
                'source_tag' => 'ru:тунец-филе-в-масле',
            ],
            [
                'name' => 'Тушеная капуста с мясом',
                'parent_id' => null,
                'source_tag' => 'ru:тушеная-капуста-с-мясом',
            ],
            [
                'name' => 'Тушенка',
                'parent_id' => null,
                'source_tag' => 'ru:тушенка',
            ],
            [
                'name' => 'Тушка цыпленка бройлера потрошеная первый сорт',
                'parent_id' => null,
                'source_tag' => 'ru:тушка-цыпленка-бройлера-потрошеная-первый-сорт',
            ],
            [
                'name' => 'Тушёнка',
                'parent_id' => null,
                'source_tag' => 'ru:тушёнка',
            ],
            [
                'name' => 'Тёмный ром',
                'parent_id' => null,
                'source_tag' => 'ru:тёмный-ром',
            ],
            [
                'name' => 'Укроп',
                'parent_id' => null,
                'source_tag' => 'ru:укроп',
            ],
            [
                'name' => 'Урбеч',
                'parent_id' => null,
                'source_tag' => 'ru:урбеч',
            ],
            [
                'name' => 'Фарш',
                'parent_id' => null,
                'source_tag' => 'ru:фарш',
            ],
            [
                'name' => 'Фарш говяжий полуфабрикат мясной рубленый категория б охлаждённый',
                'parent_id' => null,
                'source_tag' => 'ru:фарш-говяжий-полуфабрикат-мясной-рубленый-категория-б-охлаждённый',
            ],
            [
                'name' => 'Фасоль',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль',
            ],
            [
                'name' => 'Фасоль белая в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-белая-в-томатном-соусе',
            ],
            [
                'name' => 'Фасоль в томатном соусе',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-в-томатном-соусе',
            ],
            [
                'name' => 'Фасоль в томатном соусе белая',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-в-томатном-соусе-белая',
            ],
            [
                'name' => 'Фасоль красная',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-красная',
            ],
            [
                'name' => 'Фасоль красная натуральная',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-красная-натуральная',
            ],
            [
                'name' => 'Фасоль красная натуральная гост р 54679 2011',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-красная-натуральная-гост-р-54679-2011',
            ],
            [
                'name' => 'Фасоль натуральная красная',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-натуральная-красная',
            ],
            [
                'name' => 'Фасоль темно красная кидни',
                'parent_id' => null,
                'source_tag' => 'ru:фасоль-темно-красная-кидни',
            ],
            [
                'name' => 'Фаст фуд',
                'parent_id' => null,
                'source_tag' => 'ru:фаст-фуд',
            ],
            [
                'name' => 'Фастфуд',
                'parent_id' => null,
                'source_tag' => 'ru:фастфуд',
            ],
            [
                'name' => 'Филе бедра',
                'parent_id' => null,
                'source_tag' => 'ru:филе-бедра',
            ],
            [
                'name' => 'Филе птицы',
                'parent_id' => null,
                'source_tag' => 'ru:филе-птицы',
            ],
            [
                'name' => 'Финики отборные',
                'parent_id' => null,
                'source_tag' => 'ru:финики-отборные',
            ],
            [
                'name' => 'Финики отборные с косточкой 1 сорт',
                'parent_id' => null,
                'source_tag' => 'ru:финики-отборные-с-косточкой-1-сорт',
            ],
            [
                'name' => 'Форель',
                'parent_id' => null,
                'source_tag' => 'ru:форель',
            ],
            [
                'name' => 'Французские тарталетки из несладкого песочного теста',
                'parent_id' => null,
                'source_tag' => 'ru:французские-тарталетки-из-несладкого-песочного-теста',
            ],
            [
                'name' => 'Фруктовые консервы',
                'parent_id' => null,
                'source_tag' => 'ru:фруктовые-консервы',
            ],
            [
                'name' => 'Фруктовые палочки',
                'parent_id' => null,
                'source_tag' => 'ru:фруктовые-палочки',
            ],
            [
                'name' => 'Фруктовые пасты',
                'parent_id' => null,
                'source_tag' => 'ru:фруктовые-пасты',
            ],
            [
                'name' => 'Фруктовые соки и нектары',
                'parent_id' => null,
                'source_tag' => 'ru:фруктовые-соки-и-нектары',
            ],
            [
                'name' => 'Фруктовый нектар',
                'parent_id' => null,
                'source_tag' => 'ru:фруктовый-нектар',
            ],
            [
                'name' => 'Фундуком',
                'parent_id' => null,
                'source_tag' => 'ru:фундуком',
            ],
            [
                'name' => 'Фунчоза',
                'parent_id' => null,
                'source_tag' => 'ru:фунчоза',
            ],
            [
                'name' => 'Хала',
                'parent_id' => null,
                'source_tag' => 'ru:хала',
            ],
            [
                'name' => 'Хала с кунжутом',
                'parent_id' => null,
                'source_tag' => 'ru:хала-с-кунжутом',
            ],
            [
                'name' => 'Халва подсолнечная с арахисом',
                'parent_id' => null,
                'source_tag' => 'ru:халва-подсолнечная-с-арахисом',
            ],
            [
                'name' => 'Хачапури',
                'parent_id' => null,
                'source_tag' => 'ru:хачапури',
            ],
            [
                'name' => 'Хинкали',
                'parent_id' => null,
                'source_tag' => 'ru:хинкали',
            ],
            [
                'name' => 'Хлеб подовый в упковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб подовый в упковке',
            ],
            [
                'name' => 'Хлеб ароматный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-ароматный-в-упаковке',
            ],
            [
                'name' => 'Хлеб бездрозжевой ремесленный',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-бездрозжевой-ремесленный',
            ],
            [
                'name' => 'Хлеб белый из пшеничной муки высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-белый-из-пшеничной-муки-высшего-сорта',
            ],
            [
                'name' => 'Хлеб белый из пшеничной муки высшего сорта в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-белый-из-пшеничной-муки-высшего-сорта-в-упаковке',
            ],
            [
                'name' => 'Хлеб белый из пшеничной муки высшего сорта подовый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-белый-из-пшеничной-муки-высшего-сорта-подовый',
            ],
            [
                'name' => 'Хлеб белый монастырский',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-белый-монастырский',
            ],
            [
                'name' => 'Хлеб богородский ржано пшеничный формовой нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-богородский-ржано-пшеничный-формовой-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Хлеб бородинский',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-бородинский',
            ],
            [
                'name' => 'Хлеб бородинский новый формовой в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-бородинский-новый-формовой-в-упаковке',
            ],
            [
                'name' => 'Хлеб вафельный',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-вафельный',
            ],
            [
                'name' => 'Хлеб горчичный',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-горчичный',
            ],
            [
                'name' => 'Хлеб дарницкий формовой в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-дарницкий-формовой-в-упаковке',
            ],
            [
                'name' => 'Хлеб дарницкий формовой в упаковке нарезанная часть изделия',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-дарницкий-формовой-в-упаковке-нарезанная-часть-изделия',
            ],
            [
                'name' => 'Хлеб дарницкий формовой нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-дарницкий-формовой-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Хлеб дарницкий формовой упакованный',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-дарницкий-формовой-упакованный',
            ],
            [
                'name' => 'Хлеб злаковый с морковью',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-злаковый-с-морковью',
            ],
            [
                'name' => 'Хлеб и хлебобулочные изделия недлительного хранения',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-и-хлебобулочные-изделия-недлительного-хранения',
            ],
            [
                'name' => 'Хлеб из пшеничной муки',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-из-пшеничной-муки',
            ],
            [
                'name' => 'Хлеб из смеси ржаной и пшеничной муки хлеб столичный подовый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-из-смеси-ржаной-и-пшеничной-муки-хлеб-столичный-подовый',
            ],
            [
                'name' => 'Хлеб обеденный нарезной',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-обеденный-нарезной',
            ],
            [
                'name' => 'Хлеб пита в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-пита-в-упаковке',
            ],
            [
                'name' => 'Хлеб пшеничный из муки второго сорта',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-пшеничный-из-муки-второго-сорта',
            ],
            [
                'name' => 'Хлеб ржано пшеничный подовый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-ржано-пшеничный-подовый',
            ],
            [
                'name' => 'Хлеб ржано пшеничный формовой',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-ржано-пшеничный-формовой',
            ],
            [
                'name' => 'Хлеб ржаной цельнозерновой',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-ржаной-цельнозерновой',
            ],
            [
                'name' => 'Хлеб с отрубями',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-с-отрубями',
            ],
            [
                'name' => 'Хлеб с ржаными зёрнами и хлопьями',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-с-ржаными-зёрнами-и-хлопьями',
            ],
            [
                'name' => 'Хлеб столичный',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-столичный',
            ],
            [
                'name' => 'Хлеб столичный нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-столичный-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Хлеб столичный подовый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-столичный-подовый',
            ],
            [
                'name' => 'Хлеб столичный подовый нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-столичный-подовый-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Хлеб тостовый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-тостовый',
            ],
            [
                'name' => 'Хлеб тостовый нарезанный в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-тостовый-нарезанный-в-упаковке',
            ],
            [
                'name' => 'Хлеб украинский новый',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-украинский-новый',
            ],
            [
                'name' => 'Хлеб украинский новый формовой',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-украинский-новый-формовой',
            ],
            [
                'name' => 'Хлеб украинский новый формовой в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-украинский-новый-формовой-в-упаковке',
            ],
            [
                'name' => 'Хлеб украинский рж пш',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-украинский-рж-пш',
            ],
            [
                'name' => 'Хлеб украинский формовой в упаковке',
                'parent_id' => null,
                'source_tag' => 'ru:хлеб-украинский-формовой-в-упаковке',
            ],
            [
                'name' => 'Хлебобулочное изделие',
                'parent_id' => null,
                'source_tag' => 'ru:хлебобулочное-изделие',
            ],
            [
                'name' => 'Хлебобулочное изделие бутерхлеб зерновой',
                'parent_id' => null,
                'source_tag' => 'ru:хлебобулочное-изделие-бутерхлеб-зерновой',
            ],
            [
                'name' => 'Хлебобулочные',
                'parent_id' => null,
                'source_tag' => 'ru:хлебобулочные',
            ],
            [
                'name' => 'Хлебобулочные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:хлебобулочные-изделия',
            ],
            [
                'name' => 'Хлебопекарные изделия',
                'parent_id' => null,
                'source_tag' => 'ru:хлебопекарные изделия',
            ],
            [
                'name' => 'Хлебушек заварной с сухофруктами',
                'parent_id' => null,
                'source_tag' => 'ru:хлебушек-заварной-с-сухофруктами',
            ],
            [
                'name' => 'Хлебцы',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы',
            ],
            [
                'name' => 'Хлебцы мультизлаковые',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы мультизлаковые',
            ],
            [
                'name' => 'Хлебцы ржаные',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы ржаные',
            ],
            [
                'name' => 'Хлебцы цельнозерновые',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы цельнозерновые',
            ],
            [
                'name' => 'Хлебцы вафельные ржаные',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-вафельные-ржаные',
            ],
            [
                'name' => 'Хлебцы хрустящие',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие',
            ],
            [
                'name' => 'Хлебцы хрустящие без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие-без-сахара',
            ],
            [
                'name' => 'Хлебцы хрустящие бородинские запеченные',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие-бородинские-запеченные',
            ],
            [
                'name' => 'Хлебцы хрустящие любительские',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие-любительские',
            ],
            [
                'name' => 'Хлебцы хрустящие сладкие',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие-сладкие',
            ],
            [
                'name' => 'Хлебцы хрустящие сладкие без сахара',
                'parent_id' => null,
                'source_tag' => 'ru:хлебцы-хрустящие-сладкие-без-сахара',
            ],
            [
                'name' => 'Хлопья гречневые',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-гречневые',
            ],
            [
                'name' => 'Хлопья зерновые',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-зерновые',
            ],
            [
                'name' => 'Хлопья овсяные быстроразваривающиеся 3 минуты варки',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-быстроразваривающиеся-3-минуты-варки',
            ],
            [
                'name' => 'Хлопья овсяные геркулес',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-геркулес',
            ],
            [
                'name' => 'Хлопья овсяные геркулес быстрого приготовления',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-геркулес-быстрого-приготовления',
            ],
            [
                'name' => 'Хлопья овсяные геркулес классический',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-геркулес-классический',
            ],
            [
                'name' => 'Хлопья овсяные не требующие варки',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-не-требующие-варки',
            ],
            [
                'name' => 'Хлопья овсяные цельнозерновые',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-цельнозерновые',
            ],
            [
                'name' => 'Хлопья овсяные экстра',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-экстра',
            ],
            [
                'name' => 'Хлопья овсяные экстра №2 из крупы овсяной высшего сорта',
                'parent_id' => null,
                'source_tag' => 'ru:хлопья-овсяные-экстра-№2-из-крупы-овсяной-высшего-сорта',
            ],
            [
                'name' => 'Хлор',
                'parent_id' => null,
                'source_tag' => 'ru:хлор',
            ],
            [
                'name' => 'Холодный чай',
                'parent_id' => null,
                'source_tag' => 'ru:холодный-чай',
            ],
            [
                'name' => 'Цветочный мед натуральный',
                'parent_id' => null,
                'source_tag' => 'ru:цветочный-мед-натуральный',
            ],
            [
                'name' => 'Цветочный мёд',
                'parent_id' => null,
                'source_tag' => 'ru:цветочный-мёд',
            ],
            [
                'name' => 'Цейлонский чёрный чай из крупного листа',
                'parent_id' => null,
                'source_tag' => 'ru:цейлонский-чёрный-чай-из-крупного-листа',
            ],
            [
                'name' => 'Цельное сухое молоко',
                'parent_id' => null,
                'source_tag' => 'ru:цельное-сухое-молоко',
            ],
            [
                'name' => 'Цельнозерновые чипсы',
                'parent_id' => null,
                'source_tag' => 'ru:цельнозерновые-чипсы',
            ],
            [
                'name' => 'Цикорий',
                'parent_id' => null,
                'source_tag' => 'ru:цикорий',
            ],
            [
                'name' => 'Цикорий натуральный растворимый порошкообразный',
                'parent_id' => null,
                'source_tag' => 'ru:цикорий-натуральный-растворимый-порошкообразный',
            ],
            [
                'name' => 'Цикорий порошкообразный растворимый классический',
                'parent_id' => null,
                'source_tag' => 'ru:цикорий-порошкообразный-растворимый-классический',
            ],
            [
                'name' => 'Цикорий растворимый порошкообразный',
                'parent_id' => null,
                'source_tag' => 'ru:цикорий-растворимый-порошкообразный',
            ],
            [
                'name' => 'Цикорий растворимый сливочный',
                'parent_id' => null,
                'source_tag' => 'ru:цикорий-растворимый-сливочный',
            ],
            [
                'name' => 'Цыпленок по азиатски',
                'parent_id' => null,
                'source_tag' => 'ru:цыпленок-по-азиатски',
            ],
            [
                'name' => 'Чай акбар чёрный байховый мелкий классическая серия',
                'parent_id' => null,
                'source_tag' => 'ru:чай-акбар-чёрный-байховый-мелкий-классическая-серия',
            ],
            [
                'name' => 'Чай ароматизированный',
                'parent_id' => null,
                'source_tag' => 'ru:чай-ароматизированный',
            ],
            [
                'name' => 'Чай зеленый байховый мелколистовой',
                'parent_id' => null,
                'source_tag' => 'ru:чай-зеленый-байховый-мелколистовой',
            ],
            [
                'name' => 'Чай зеленый в пакетиках',
                'parent_id' => null,
                'source_tag' => 'ru:чай-зеленый-в-пакетиках',
            ],
            [
                'name' => 'Чай черный байховый',
                'parent_id' => null,
                'source_tag' => 'ru:чай-черный-байховый',
            ],
            [
                'name' => 'Чай черный байховый с ароматом бергамота и лимона пакетированный',
                'parent_id' => null,
                'source_tag' => 'ru:чай-черный-байховый-с-ароматом-бергамота-и-лимона-пакетированный',
            ],
            [
                'name' => 'Чай чёрный байховый',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый',
            ],
            [
                'name' => 'Чай чёрный байховый высший сорт',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый-высший-сорт',
            ],
            [
                'name' => 'Чай чёрный байховый индийский для разовой заварки',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый-индийский-для-разовой-заварки',
            ],
            [
                'name' => 'Чай чёрный байховый листовой',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый-листовой',
            ],
            [
                'name' => 'Чай чёрный байховый мелкий в пакетиках',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый-мелкий-в-пакетиках',
            ],
            [
                'name' => 'Чай чёрный байховый цейлонский крупнолистовой стандарт рекое',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-байховый-цейлонский-крупнолистовой-стандарт-рекое',
            ],
            [
                'name' => 'Чай чёрный крупнолистовой цейлонский',
                'parent_id' => null,
                'source_tag' => 'ru:чай-чёрный-крупнолистовой-цейлонский',
            ],
            [
                'name' => 'Чайный напиток',
                'parent_id' => null,
                'source_tag' => 'ru:чайный-напиток',
            ],
            [
                'name' => 'Чак чак',
                'parent_id' => null,
                'source_tag' => 'ru:чак-чак',
            ],
            [
                'name' => 'Чанах',
                'parent_id' => null,
                'source_tag' => 'ru:чанах',
            ],
            [
                'name' => 'Чебупели',
                'parent_id' => null,
                'source_tag' => 'ru:чебупели',
            ],
            [
                'name' => 'Чебурек',
                'parent_id' => null,
                'source_tag' => 'ru:чебурек',
            ],
            [
                'name' => 'Чебуреки',
                'parent_id' => null,
                'source_tag' => 'ru:чебуреки',
            ],
            [
                'name' => 'Черные маслины без косточки в рассоле консервированные стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:черные-маслины-без-косточки-в-рассоле-консервированные-стерилизованные',
            ],
            [
                'name' => 'Черный шоколад',
                'parent_id' => null,
                'source_tag' => 'ru:черный-шоколад',
            ],
            [
                'name' => 'Чеснок свежий',
                'parent_id' => null,
                'source_tag' => 'ru:чеснок-свежий',
            ],
            [
                'name' => 'Чечевица красная продовольственная тип 4',
                'parent_id' => null,
                'source_tag' => 'ru:чечевица-красная-продовольственная-тип-4',
            ],
            [
                'name' => 'Чиа',
                'parent_id' => null,
                'source_tag' => 'ru:чиа',
            ],
            [
                'name' => 'Чиабатта',
                'parent_id' => null,
                'source_tag' => 'ru:чиабатта',
            ],
            [
                'name' => 'Чипсы из натурального картофеля со вкусом краба',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-из-натурального-картофеля-со-вкусом-краба',
            ],
            [
                'name' => 'Чипсы из натурального картофеля со вкусом сметаны и зелени',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-из-натурального-картофеля-со-вкусом-сметаны-и-зелени',
            ],
            [
                'name' => 'Чипсы картофельные',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-картофельные',
            ],
            [
                'name' => 'Чипсы картофельные натуральные со вкусом сметаны и лука',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-картофельные-натуральные-со-вкусом-сметаны-и-лука',
            ],
            [
                'name' => 'Чипсы картофельные рифлёные со вкусом сметаны и лука',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-картофельные-рифлёные-со-вкусом-сметаны-и-лука',
            ],
            [
                'name' => 'Чипсы мясные',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-мясные',
            ],
            [
                'name' => 'Чипсы цельнозерновые кукурузно рисовые с оливковым маслом и розмарином',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-цельнозерновые-кукурузно-рисовые-с-оливковым-маслом-и-розмарином',
            ],
            [
                'name' => 'Чипсы цельнозерновые кукурузно рисовые с паприкой и чили',
                'parent_id' => null,
                'source_tag' => 'ru:чипсы-цельнозерновые-кукурузно-рисовые-с-паприкой-и-чили',
            ],
            [
                'name' => 'Чистая негазированная питьевая вода из артезианских скважин',
                'parent_id' => null,
                'source_tag' => 'ru:чистая-негазированная-питьевая-вода-из-артезианских-скважин',
            ],
            [
                'name' => 'Чёрная соль',
                'parent_id' => null,
                'source_tag' => 'ru:чёрная соль',
            ],
            [
                'name' => 'Чёрные маслины без косточки стерилизованные',
                'parent_id' => null,
                'source_tag' => 'ru:чёрные-маслины-без-косточки-стерилизованные',
            ],
            [
                'name' => 'Шампунь',
                'parent_id' => null,
                'source_tag' => 'ru:шампунь',
            ],
            [
                'name' => 'Шаурма с курицей',
                'parent_id' => null,
                'source_tag' => 'ru:шаурма-с-курицей',
            ],
            [
                'name' => 'Шикалад с орео',
                'parent_id' => null,
                'source_tag' => 'ru:шикалад-с-орео',
            ],
            [
                'name' => 'Шоколад белый с малиновой крошкой',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-белый-с-малиновой-крошкой',
            ],
            [
                'name' => 'Шоколад горький',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький',
            ],
            [
                'name' => 'Шоколад горький 55',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-55',
            ],
            [
                'name' => 'Шоколад горький 72 какао',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-72-какао',
            ],
            [
                'name' => 'Шоколад горький десертный 72',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-десертный-72',
            ],
            [
                'name' => 'Шоколад горький десертный с начинкой трюфельный элит',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-десертный-с-начинкой-трюфельный-элит',
            ],
            [
                'name' => 'Шоколад горький десертный с шоколадной начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-десертный-с-шоколадной-начинкой',
            ],
            [
                'name' => 'Шоколад горький классический 55',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-классический-55',
            ],
            [
                'name' => 'Шоколад горький пористый',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-пористый',
            ],
            [
                'name' => 'Шоколад горький с начинкой миндаль и трюфельный крем',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-горький-с-начинкой-миндаль-и-трюфельный-крем',
            ],
            [
                'name' => 'Шоколад десертный горький 68',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-десертный-горький-68',
            ],
            [
                'name' => 'Шоколад из тёмного и белого шоколада',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-из-тёмного-и-белого-шоколада',
            ],
            [
                'name' => 'Шоколад молочный пористый',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-пористый',
            ],
            [
                'name' => 'Шоколад молочный с крупными добавлениями с печеньем и карамелью',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-с-крупными-добавлениями-с-печеньем-и-карамелью',
            ],
            [
                'name' => 'Шоколад молочный с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-с-начинкой',
            ],
            [
                'name' => 'Шоколад молочный с солёным миндалём и карамелью',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-с-солёным-миндалём-и-карамелью',
            ],
            [
                'name' => 'Шоколад молочный с фундуком',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-с-фундуком',
            ],
            [
                'name' => 'Шоколад молочный с фундуком и изюмом',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-молочный-с-фундуком-и-изюмом',
            ],
            [
                'name' => 'Шоколад пористый',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-пористый',
            ],
            [
                'name' => 'Шоколад пористый молочный',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-пористый-молочный',
            ],
            [
                'name' => 'Шоколад с добавками',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-с-добавками',
            ],
            [
                'name' => 'Шоколад с наполнителями',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-с-наполнителями',
            ],
            [
                'name' => 'Шоколад темный десертный с тонкоизмельченными добавлениями с морской солью',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-темный-десертный-с-тонкоизмельченными-добавлениями-с-морской-солью',
            ],
            [
                'name' => 'Шоколад темный с фундуком',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-темный-с-фундуком',
            ],
            [
                'name' => 'Шоколад тёмный',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-тёмный',
            ],
            [
                'name' => 'Шоколад тёмный пористый',
                'parent_id' => null,
                'source_tag' => 'ru:шоколад-тёмный-пористый',
            ],
            [
                'name' => 'Шоколадные конфеты с начинкой',
                'parent_id' => null,
                'source_tag' => 'ru:шоколадные-конфеты-с-начинкой',
            ],
            [
                'name' => 'Шоколадный батончик',
                'parent_id' => null,
                'source_tag' => 'ru:шоколадный-батончик',
            ],
            [
                'name' => 'Шпинат свежезамороженный',
                'parent_id' => null,
                'source_tag' => 'ru:шпинат-свежезамороженный',
            ],
            [
                'name' => 'Шпроты',
                'parent_id' => null,
                'source_tag' => 'ru:шпроты',
            ],
            [
                'name' => 'Шпроты в масле',
                'parent_id' => null,
                'source_tag' => 'ru:шпроты-в-масле',
            ],
            [
                'name' => 'Шпроты из салаки в масле',
                'parent_id' => null,
                'source_tag' => 'ru:шпроты-из-салаки-в-масле',
            ],
            [
                'name' => 'Щербет',
                'parent_id' => null,
                'source_tag' => 'ru:щербет',
            ],
            [
                'name' => 'Щербет с арахисом',
                'parent_id' => null,
                'source_tag' => 'ru:щербет-с-арахисом',
            ],
            [
                'name' => 'Ьлзз',
                'parent_id' => null,
                'source_tag' => 'ru:ьлзз',
            ],
            [
                'name' => 'Ьорроа',
                'parent_id' => null,
                'source_tag' => 'ru:ьорроа',
            ],
            [
                'name' => 'Эдам',
                'parent_id' => null,
                'source_tag' => 'ru:эдам',
            ],
            [
                'name' => 'Это продукт ласковое лето',
                'parent_id' => null,
                'source_tag' => 'ru:это продукт ласковое лето',
            ],
            [
                'name' => 'Яблочно виноградный нектар осветлённый',
                'parent_id' => null,
                'source_tag' => 'ru:яблочно-виноградный-нектар-осветлённый',
            ],
            [
                'name' => 'Яблочно морковные нектары',
                'parent_id' => null,
                'source_tag' => 'ru:яблочно-морковные-нектары',
            ],
            [
                'name' => 'Яблочно персиковый сок',
                'parent_id' => null,
                'source_tag' => 'ru:яблочно-персиковый-сок',
            ],
            [
                'name' => 'Ягодный пирог',
                'parent_id' => null,
                'source_tag' => 'ru:ягодный-пирог',
            ],
            [
                'name' => 'Ягоды быстрозамороженные брусника',
                'parent_id' => null,
                'source_tag' => 'ru:ягоды-быстрозамороженные-брусника',
            ],
            [
                'name' => 'Ягоды быстрозамороженные клюква',
                'parent_id' => null,
                'source_tag' => 'ru:ягоды-быстрозамороженные-клюква',
            ],
            [
                'name' => 'Ягоды быстрозамороженные клюква ту 9165 002 27970301 2014',
                'parent_id' => null,
                'source_tag' => 'ru:ягоды-быстрозамороженные-клюква-ту-9165-002-27970301-2014',
            ],
            [
                'name' => 'Ядра арахиса жареные соленые',
                'parent_id' => null,
                'source_tag' => 'ru:ядра-арахиса-жареные-соленые',
            ],
            [
                'name' => 'Ядра подсолнечного семени необжаренные',
                'parent_id' => null,
                'source_tag' => 'ru:ядра-подсолнечного-семени-необжаренные',
            ],
            [
                'name' => 'Ядра семян подсолнечника жареные',
                'parent_id' => null,
                'source_tag' => 'ru:ядра-семян-подсолнечника-жареные',
            ],
            [
                'name' => 'Ядра семян подсолнечника очищенные жареные цельные',
                'parent_id' => null,
                'source_tag' => 'ru:ядра-семян-подсолнечника-очищенные-жареные-цельные',
            ],
            [
                'name' => 'Ядра фундука жареные',
                'parent_id' => null,
                'source_tag' => 'ru:ядра-фундука-жареные',
            ],
            [
                'name' => 'Яичная лапша',
                'parent_id' => null,
                'source_tag' => 'ru:яичная-лапша',
            ],
            [
                'name' => 'Яичный белок',
                'parent_id' => null,
                'source_tag' => 'ru:яичный-белок',
            ],
            [
                'name' => 'Яйц',
                'parent_id' => null,
                'source_tag' => 'ru:яйц',
            ],
            [
                'name' => 'Яйца куриные пищевые с0',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-с0',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые 1 категории по гост 31654 2012',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-1-категории-по-гост-31654-2012',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые гост 31654 2012',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-гост-31654-2012',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые гост 31654 2012 с0',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-гост-31654-2012-с0',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые деревенские первой категории',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-деревенские-первой-категории',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые категория первая',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-категория-первая',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые категория с2',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-категория-с2',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые первая категория',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-первая-категория',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые первая категория гост 31654 2012',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-первая-категория-гост-31654-2012',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые первой категории',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-первой-категории',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые первой категории с1',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-первой-категории-с1',
            ],
            [
                'name' => 'Яйца куриные пищевые столовые с1',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-пищевые-столовые-с1',
            ],
            [
                'name' => 'Яйца куриные столовые пищевые с2',
                'parent_id' => null,
                'source_tag' => 'ru:яйца-куриные-столовые-пищевые-с2',
            ],
            [
                'name' => 'Яйцо 1 ой категории куриное пищевое столовое',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-1-ой-категории-куриное-пищевое-столовое',
            ],
            [
                'name' => 'Яйцо куриное',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное',
            ],
            [
                'name' => 'Яйцо куриное пищевое со',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-пищевое-со',
            ],
            [
                'name' => 'Яйцо куриное пищевое столовое категория вторая',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-пищевое-столовое-категория-вторая',
            ],
            [
                'name' => 'Яйцо куриное с1',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-с1',
            ],
            [
                'name' => 'Яйцо куриное с2',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-с2',
            ],
            [
                'name' => 'Яйцо куриное столовое',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-столовое',
            ],
            [
                'name' => 'Яйцо куриное столовое пищевое 1 категория',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-столовое-пищевое-1-категория',
            ],
            [
                'name' => 'Яйцо куриное столовое пищевое первой категории',
                'parent_id' => null,
                'source_tag' => 'ru:яйцо-куриное-столовое-пищевое-первой-категории',
            ],
            [
                'name' => 'Япония',
                'parent_id' => null,
                'source_tag' => 'ru:япония',
            ],
            [
                'name' => 'Сок',
                'parent_id' => null,
                'source_tag' => 'sk:džus',
            ],
            [
                'name' => 'Горох',
                'parent_id' => null,
                'source_tag' => 'sk:hrasok',
            ],
            [
                'name' => 'Сосиски',
                'parent_id' => null,
                'source_tag' => 'sk:parky',
            ],
            [
                'name' => 'Доширак',
                'parent_id' => null,
                'source_tag' => 'tr:Доширак',
            ],
            [
                'name' => 'Лапша',
                'parent_id' => null,
                'source_tag' => 'tr:Лапша',
            ],
            [
                'name' => 'Неуточнённая категория',
                'parent_id' => null,
                'source_tag' => 'uk:a',
            ],
            [
                'name' => 'Мятные конфеты без сахара',
                'parent_id' => null,
                'source_tag' => 'uk:sugar free mints',
            ],
            [
                'name' => 'Сладкая кукуруза',
                'parent_id' => null,
                'source_tag' => 'uk:Кукурудза цукрова',
            ],
            [
                'name' => 'Конфеты',
                'parent_id' => null,
                'source_tag' => 'uk:Цукерки',
            ],
            [
                'name' => 'Кефир',
                'parent_id' => null,
                'source_tag' => 'uk:кефір',
            ],
            [
                'name' => 'Кисломолочные продукты',
                'parent_id' => null,
                'source_tag' => 'uk:кисломолочні-продукти',
            ],
            [
                'name' => 'Молоко',
                'parent_id' => null,
                'source_tag' => 'uk:молоко',
            ],
            [
                'name' => 'Ливерная колбаса',
                'parent_id' => null,
                'source_tag' => 'xx:liverwurst',
            ],
            [
                'name' => 'тофу',
                'parent_id' => null,
                'source_tag' => 'xx:tofu',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['source_tag' => $category['source_tag']],
                ['name' => $category['name'], 'parent_id' => $category['parent_id']],
            );
        }
    }
}
