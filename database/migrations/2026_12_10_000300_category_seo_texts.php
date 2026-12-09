<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Popisy podkategorií s klíčovými slovy (title, meta description a text pod výpisem) – jen kde popis chybí. */
return new class extends Migration
{
    public function up(): void
    {
        $texts = [
            'usb-c-nabijecky' => 'USB-C nabíječka do auta místo zapalovače nebo do autozásuvky 12 V. Rychlonabíječky do auta s výkonem 30 až 60 W nabijí telefon i notebook. U každé nabíječky uvádíme, do kterých modelů pasuje – Octavia I, Golf IV, BMW E46 a další.',
            'bezdratove-nabijecky' => 'Bezdrátová nabíječka do auta Qi na míru odkládací schránce. Telefon položíš a nabíjí se – bez kabelů a bez vrtání.',
            'autozasuvky-a-rozbocovace' => 'Autozásuvky 12 V, rozbočovače a USB zásuvky do auta. Víc nabíjení pro celou posádku, i se zobrazením napětí baterie.',
        ];
        foreach ($texts as $slug => $text) {
            DB::table('categories')->where('slug', $slug)->where(fn ($q) => $q->whereNull('description')->orWhere('description', ''))->update(['description' => $text]);
        }
    }

    public function down(): void {}
};
