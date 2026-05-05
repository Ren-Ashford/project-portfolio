<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->integer('qty_good')->default(0)->after('quantity');
            $table->integer('qty_minor_damage')->default(0)->after('qty_good');
            $table->integer('qty_severe_damage')->default(0)->after('qty_minor_damage');
            $table->integer('qty_lost')->default(0)->after('qty_severe_damage');
        });

        // Transfer data
        $items = DB::table('items')->get();
        foreach ($items as $item) {
            if ($item->condition === 'baik') {
                DB::table('items')->where('id', $item->id)->update(['qty_good' => $item->quantity]);
            } elseif ($item->condition === 'rusak ringan') {
                DB::table('items')->where('id', $item->id)->update(['qty_minor_damage' => $item->quantity]);
            } elseif ($item->condition === 'rusak berat') {
                DB::table('items')->where('id', $item->id)->update(['qty_severe_damage' => $item->quantity]);
            } elseif ($item->condition === 'hilang') {
                DB::table('items')->where('id', $item->id)->update(['qty_lost' => $item->quantity]);
            }
        }

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('condition');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->enum('condition', ['baik', 'rusak ringan', 'rusak berat', 'hilang'])->default('baik');
        });

        $items = DB::table('items')->get();
        foreach ($items as $item) {
            $condition = 'baik';
            if ($item->qty_minor_damage > $item->qty_good) $condition = 'rusak ringan';
            if ($item->qty_severe_damage > $item->qty_good) $condition = 'rusak berat';
            if ($item->qty_lost > $item->qty_good) $condition = 'hilang';
            DB::table('items')->where('id', $item->id)->update(['condition' => $condition]);
        }

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['qty_good', 'qty_minor_damage', 'qty_severe_damage', 'qty_lost']);
        });
    }
};
