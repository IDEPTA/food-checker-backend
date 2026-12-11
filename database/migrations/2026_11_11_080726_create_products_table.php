<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')
                ->primary()
                ->comment('Уникальный UUID продукта');
            $table->string('barcode', 64)
                ->unique()
                ->comment('Штрихкод из поля code CSV, с сохранением ведущих нулей');
            $table->text('name')
                ->nullable()
                ->comment('Название продукта, выбранное из product_name CSV');
            $table->text('brands')
                ->nullable()
                ->comment('Бренды продукта');
            $table->text('quantity')
                ->nullable()
                ->comment('Кол-во продукта в упаковке с единицей измерения');
            $table->string('lang', 32)
                ->nullable()
                ->comment('Код основного языка карточки продукта');
            $table->text('ingredients_text')
                ->nullable()
                ->comment('Текст состава продукта на выбранном языке');
            $table->json('countries')
                ->nullable()
                ->comment('Коды стран продажи из Country enum');
            $table->json('nutriments')
                ->nullable()
                ->comment('Показатели пищевой ценности с единицами и значениями на 100 г или порцию');
            $table->string('nutrition_data_per', 32)
                ->nullable()
                ->comment('Основа исходных данных о питании: 100g или serving');
            $table->text('serving_size')
                ->nullable()
                ->comment('Размер порции с единицей измерения');
            $table->string('nutriscore_grade', 32)
                ->nullable()
                ->comment('Класс Nutri-Score: a–e, unknown или not-applicable');
            $table->smallInteger('nutriscore_score')
                ->nullable()
                ->comment('Числовой Nutri-Score источника, допускающий отрицательные значения; не оценка 0–100');
            $table->integer('nova_group')
                ->nullable()
                ->comment('Группа NOVA по степени обработки: 1–4; NULL означает отсутствие данных');
            $table->json('raw_data')
                ->nullable()
                ->comment('Все поля исходной строки CSV: ключи — заголовки колонок, значения — исходные строки');
            $table->timestamp('created_at')
                ->nullable()
                ->comment('Дата и время создания записи в нашей базе');
            $table->timestamp('updated_at')
                ->nullable()
                ->comment('Дата и время последнего обновления записи в нашей базе');
            $table->index('name');
            $table->index('brands');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
