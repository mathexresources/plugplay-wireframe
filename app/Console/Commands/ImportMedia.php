<?php

namespace App\Console\Commands;

use App\Models\Guide;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Doplní k produktům a návodům ilustrace kroků, obrázek „kde se montuje“ a videa z YouTube.
 * Vyplňuje jen prázdná místa – nahrané fotky ani ručně nastavená videa nikdy nepřepíše.
 */
class ImportMedia extends Command
{
    protected $signature = 'plugplay:media {--force : Spustit znovu, i když už import proběhl}';
    protected $description = 'Doplní ilustrace montáže a videa k produktům a návodům (jen tam, kde nic není).';

    private const VERSION = '1';

    /** slug => [YouTube URL, název videa] – veřejná videa jiných autorů s podobnou montáží */
    private const PRODUCT_VIDEOS = [
        'usb-c-nabijecka-60w-misto-zapalovace' => ['https://www.youtube.com/watch?v=uAD4CVfWDtc', 'EVERY OLD BMW NEEDS THIS! (Usb Retrofit in BMW E46)'],
        'dvojita-zasuvka-usb-c-usb-a-60w' => ['https://www.youtube.com/watch?v=mXYrYX1mHCw', 'How to Replace Cigarette Lighter Socket with USB Charger Port'],
        'univerzalni-usb-c-modul-do-zaslepky' => ['https://www.youtube.com/watch?v=mXYrYX1mHCw', 'How to Replace Cigarette Lighter Socket with USB Charger Port'],
        'bluetooth-adapter-do-konektoru-cd-menice' => ['https://www.youtube.com/watch?v=kzbVP-crous', 'BEST BMW E46 Business CD Bluetooth Adapter'],
        'bluetooth-adapter-quadlock' => ['https://www.youtube.com/watch?v=YcW0MFloMeM', 'Add Bluetooth to Factory Radio Skoda Volkswagen VW Seat Audi'],
        'led-osvetleni-spz-bez-chyby' => ['https://www.youtube.com/watch?v=N5kS5SEdwB4', 'BMW E46 330CI: How to install LED number plate lights'],
        'modul-komfortniho-zavirani-oken' => ['https://www.youtube.com/watch?v=qA6Eut_GnFI', 'How to remove / change the comfort control module on VW Golf mk4'],
        'zadni-parkovaci-senzory' => ['https://www.youtube.com/watch?v=x8TZ5mlKgiY', 'How To Install Parking Radar Sensor System'],
        'couvaci-kamera-do-ramecku-spz' => ['https://www.youtube.com/watch?v=B_vKc9S9cxE', 'Backup Camera with a Rearview Mirror Display output DIY'],
        'bluetooth-monitor-baterie' => ['https://www.youtube.com/watch?v=BcNR2Gs6oQI', 'Installing a 12-volt Bluetooth Battery Monitor'],
        'obd2-bluetooth-diagnostika' => ['https://www.youtube.com/watch?v=FScXXQC9MKI', 'How to Set Up and Use a Bluetooth OBD2 Scanner'],
        'kabel-k-dcan-pro-kodovani-bmw' => ['https://www.youtube.com/watch?v=2nxEyKgcUDs', 'BMW Standard Tools – install and setup with K-DCAN cable'],
        'redukce-iso' => ['https://www.youtube.com/watch?v=efV5sydW9CI', 'Radio Installation: Skoda Octavia (1996–2004)'],
        'antenni-redukce-din-fakra' => ['https://www.youtube.com/watch?v=efV5sydW9CI', 'Radio Installation: Skoda Octavia (1996–2004)'],
        'reproduktory-165mm' => ['https://www.youtube.com/watch?v=631qI0FeZOU', 'How to Upgrade Car Stock Front Door Speakers (VW Golf mk4)'],
    ];

    private const GUIDE_VIDEOS = [
        'usb-c-nabijecka-v-bmw-e46' => ['https://www.youtube.com/watch?v=uAD4CVfWDtc', 'EVERY OLD BMW NEEDS THIS! (Usb Retrofit in BMW E46)'],
        'usb-c-nabijecka-misto-zapalovace-obecny-navod' => ['https://www.youtube.com/watch?v=mXYrYX1mHCw', 'How to Replace Cigarette Lighter Socket with USB Charger Port'],
        'bluetooth-adapter-v-bmw-e46' => ['https://www.youtube.com/watch?v=kzbVP-crous', 'BEST BMW E46 Business CD Bluetooth Adapter'],
        'led-osvetleni-spz-v-bmw-e46' => ['https://www.youtube.com/watch?v=N5kS5SEdwB4', 'BMW E46 330CI: How to install LED number plate lights'],
        'bluetooth-quadlock-v-octavii-i' => ['https://www.youtube.com/watch?v=YcW0MFloMeM', 'Add Bluetooth to Factory Radio Skoda Volkswagen VW Seat Audi'],
        'jak-pripojit-obd2-diagnostiku' => ['https://www.youtube.com/watch?v=FScXXQC9MKI', 'How to Set Up and Use a Bluetooth OBD2 Scanner'],
    ];

    public function handle(): int
    {
        if (! $this->option('force') && Setting::get('media_import') === self::VERSION) {
            $this->info('Média už byla doplněna (spusť s --force pro opakování).');
            return self::SUCCESS;
        }
        $disk = Storage::disk('public');
        $src = resource_path('media');
        $copy = function (string $rel) use ($disk, $src): ?string {
            $file = "$src/$rel";
            if (! is_file($file)) return null;
            $dest = 'media/'.$rel;
            if (! $disk->exists($dest)) $disk->put($dest, file_get_contents($file));
            return $dest;
        };
        $stats = ['kroky' => 0, 'galerie' => 0, 'videa' => 0];

        // 1) ilustrace ke krokům návodů – jen kroky bez obrázku
        foreach (Guide::all() as $guide) {
            $steps = $guide->steps ?? []; $changed = false;
            foreach ($steps as $i => $s) {
                if (! empty($s['image'])) continue;
                if ($path = $copy("guides/{$guide->slug}-".($i + 1).'.png')) {
                    $steps[$i]['image'] = $path; $steps[$i]['illustration'] = true; $changed = true; $stats['kroky']++;
                }
            }
            if ($changed) { $guide->steps = $steps; }
            if (! $guide->video_url && isset(self::GUIDE_VIDEOS[$guide->slug])) {
                [$guide->video_url, $guide->video_title] = self::GUIDE_VIDEOS[$guide->slug]; $stats['videa']++;
            }
            $guide->save();
        }

        // 2) galerie produktů – „kde se montuje“ + pár kroků z návodu; hlavní fotku nikdy neměníme
        foreach (Product::with(['images', 'guides'])->get() as $product) {
            $existing = $product->images->pluck('path')->all();
            $add = [];
            if ($p = $copy("products/{$product->slug}-kde.png")) $add[] = [$p, 'Kde se montuje'];
            $guide = $product->guides->sortBy(fn ($g) => $g->car_model_id ? 0 : 1)->first();
            foreach (array_slice($guide?->steps ?? [], 0, 3) as $i => $s) {
                if (! empty($s['illustration']) && ! empty($s['image'])) $add[] = [$s['image'], ($i + 1).'. '.$s['title']];
            }
            $sort = (int) $product->images->max('sort');
            foreach ($add as [$path, $caption]) {
                if (in_array($path, $existing, true)) continue;
                $product->images()->create(['path' => $path, 'caption' => $caption, 'is_illustration' => true, 'sort' => ++$sort]);
                $stats['galerie']++;
            }
            if (! $product->video_url && isset(self::PRODUCT_VIDEOS[$product->slug])) {
                [$product->video_url, $product->video_title] = self::PRODUCT_VIDEOS[$product->slug];
                $product->save(); $stats['videa']++;
            }
        }

        Setting::put('media_import', self::VERSION);
        $this->info("Hotovo: ilustrací ke krokům {$stats['kroky']}, fotek do galerií {$stats['galerie']}, videí {$stats['videa']}.");
        return self::SUCCESS;
    }
}
