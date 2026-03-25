<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Order;
use App\Models\Fest;

return new class extends Migration
{
    public function up()
    {
        // 1. Исправляем старые записи без festival_id
        $defaultFest = Fest::first(); // берём первый существующий фестиваль

        if($defaultFest) {
            Order::whereNull('festival_id')
                 ->orWhere('festival_id', 0)
                 ->update(['festival_id' => $defaultFest->id]);
        }

        // 2. Делаем колонку festival_id обязательной
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('festival_id')->nullable(false)->change();
        });
    }

    public function down()
    {
        // Откат: разрешаем NULL
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('festival_id')->nullable()->change();
        });
    }
};