<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryIdToTodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('todos', function (Blueprint $table) {
            //category_idを追加し、categoriesテーブルのidと紐付ける（外部キー設定）
            $table->foreignId('category_id')->after('id')->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('todos', function (Blueprint $table) {
            //ロールバック（やり直し）時のために、紐付けとカラムを削除する設定
        $table->dropForeign(['category_id']);
        $table->dropColumn('category_id');
        });
    }
}
