<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Setting;

/**
 * Stránky, které e-shop musí mít podle zákona (obchodní podmínky, reklamační řád, odstoupení od smlouvy,
 * ochrana osobních údajů, cookies, doprava a platba). Údaje o provozovateli se doplňují z nastavení
 * přes zástupné značky [[provozovatel]], [[adresa]], [[ico]], [[email]], [[telefon]].
 */
class LegalPages
{
    /** Obsah prvních verzí stránek – když ho nikdo neupravil, smí se přepsat novou verzí. */
    private const OLD = [
        'doprava-a-platba' => 'Zboží skladem odesíláme následující pracovní den.',
        'vraceni-a-reklamace' => 'Zboží můžeš do 30 dnů vrátit bez udání důvodu.',
        'obchodni-podminky' => 'Obchodní podmínky jsou pouze ukázkové',
        'ochrana-osobnich-udaju' => 'Osobní údaje zpracováváme jen pro vyřízení objednávky a vedení účtu.',
    ];

    public static function render(string $html): string
    {
        return strtr($html, [
            '[[provozovatel]]' => e(Setting::get('company')),
            '[[adresa]]' => e(Setting::get('company_address')),
            '[[ico]]' => e(Setting::get('company_ico')),
            '[[email]]' => e(Setting::get('shop_email')),
            '[[telefon]]' => e(Setting::get('shop_phone')),
        ]);
    }

    /** Vytvoří chybějící stránky a přepíše jen ty, které nikdo neupravoval. */
    public static function sync(): void
    {
        foreach (self::pages() as $i => [$title, $slug, $body]) {
            $page = Page::where('slug', $slug)->first();
            if (! $page) {
                Page::create(['title' => $title, 'slug' => $slug, 'group' => 'nakup', 'body' => $body, 'sort' => $i]);
            } elseif (isset(self::OLD[$slug]) && str_contains($page->body, self::OLD[$slug])) {
                $page->update(['title' => $title, 'body' => $body, 'sort' => $i]);
            }
        }
    }

    private const SCHOOL = '<div class="alert alert-warning small"><b>Tento e-shop není funkční, jedná se o školní projekt.</b> Texty ukazují, co musí skutečný e-shop zákazníkům sdělit. Objednávky se nevyřizují a nic se neplatí.</div>';

    private const SELLER = '<p><b>Prodávající:</b> [[provozovatel]], [[adresa]], IČO [[ico]]<br>E-mail: [[email]], telefon: [[telefon]]</p>';

    public static function pages(): array
    {
        return [
            ['Obchodní podmínky', 'obchodni-podminky', self::SCHOOL.self::SELLER.<<<'HTML'
<p>Tyto obchodní podmínky upravují nákup zboží v e-shopu PlugPlay.cz podle zákona č. 89/2012 Sb., občanský zákoník, a zákona č. 634/1992 Sb., o ochraně spotřebitele. Kupující odesláním objednávky potvrzuje, že se s nimi seznámil.</p>
<h2 class="h5 mt-4">1. Objednávka a uzavření smlouvy</h2>
<ul>
<li>Prezentace zboží v e-shopu není závazná nabídka. Smlouva vzniká potvrzením objednávky e-mailem.</li>
<li>Před odesláním objednávky si kupující zkontroluje zboží, cenu, dopravu a platbu a může je změnit. Objednávku odešle tlačítkem „Objednat s povinností platby“.</li>
<li>Smlouva se uzavírá v češtině. Uzavřená smlouva je archivována a kupujícímu je dostupná v jeho účtu a v potvrzovacím e-mailu.</li>
</ul>
<h2 class="h5 mt-4">2. Cena a platba</h2>
<ul>
<li>Všechny ceny jsou konečné, včetně DPH. Cena dopravy a platby se zobrazí před odesláním objednávky.</li>
<li>Platit lze kartou online, převodem (QR platba) nebo na dobírku. Při platbě převodem je cena splatná do 7 dnů od objednávky.</li>
<li>Daňový doklad (fakturu) posíláme e-mailem a je ke stažení v účtu kupujícího.</li>
</ul>
<h2 class="h5 mt-4">3. Dodání</h2>
<ul>
<li>Zboží skladem odesíláme nejpozději následující pracovní den, ostatní do počtu dnů uvedeného u produktu.</li>
<li>Způsoby a ceny dopravy jsou na stránce Doprava a platba. Nebezpečí škody přechází na kupujícího převzetím zboží.</li>
<li>Při převzetí kupující zkontroluje, zda zásilka není poškozená; poškozenou zásilku nemusí převzít.</li>
</ul>
<h2 class="h5 mt-4">4. Odstoupení od smlouvy</h2>
<ul>
<li>Spotřebitel může od smlouvy odstoupit bez udání důvodu do 14 dnů od převzetí zboží (§ 1829 občanského zákoníku). PlugPlay.cz tuto lhůtu dobrovolně prodlužuje na 30 dnů.</li>
<li>Odstoupení stačí poslat e-mailem nebo přes Formulář pro odstoupení od smlouvy. Zboží vrátí kupující na své náklady do 14 dnů od odstoupení; pokud zboží nepasuje do modelu auta, který kupující zadal, hradíme vrácení my.</li>
<li>Peníze včetně nejlevnější nabízené dopravy vrátíme do 14 dnů od odstoupení, ne však dříve, než nám zboží přijde zpět. Za snížení hodnoty zboží způsobené jiným než nutným zacházením (např. poškozený konektor, odstřižené kabely) může prodávající uplatnit náhradu.</li>
</ul>
<h2 class="h5 mt-4">5. Vady zboží a reklamace</h2>
<p>Práva z vadného plnění a postup reklamace upravuje Reklamační řád. Spotřebitel může vady uplatnit do 24 měsíců od převzetí zboží.</p>
<h2 class="h5 mt-4">6. Mimosoudní řešení sporů a dozor</h2>
<p>K mimosoudnímu řešení spotřebitelských sporů je příslušná Česká obchodní inspekce (Štěpánská 15, 120 00 Praha 2, <a href="https://adr.coi.cz" target="_blank" rel="noopener">adr.coi.cz</a>). Dozor nad dodržováním povinností vykonává Česká obchodní inspekce a v rozsahu živnostenského zákona příslušný živnostenský úřad.</p>
<h2 class="h5 mt-4">7. Závěrečná ustanovení</h2>
<p>Osobní údaje zpracováváme podle zásad na stránce Ochrana osobních údajů. Tyto podmínky platí od 1. 12. 2026.</p>
HTML],
            ['Reklamační řád', 'reklamacni-rad', self::SCHOOL.self::SELLER.<<<'HTML'
<h2 class="h5 mt-3">Kdy můžeš reklamovat</h2>
<p>Prodávající odpovídá za to, že zboží při převzetí nemá vady a že se během 24 měsíců od převzetí neprojeví vada, která v něm byla už při převzetí. Vada, která se projeví do jednoho roku od převzetí, se považuje za vadu existující už při převzetí.</p>
<p>Reklamace se nevztahuje na opotřebení běžným užíváním, na poškození nesprávnou montáží v rozporu s návodem (např. zkrat, přestřižené vodiče, zapojení na jiné napětí) ani na mechanické poškození.</p>
<h2 class="h5 mt-4">Jak reklamovat</h2>
<ol>
<li>Napiš nám přes kontaktní formulář (typ „Reklamace“) nebo e-mailem na [[email]]: číslo objednávky, popis vady a ideálně fotku.</li>
<li>Pošli zboží na adresu prodávajícího, nejlépe se všemi díly a kabeláží. Na dobírku zásilky nepřebíráme.</li>
<li>Potvrzení o přijetí reklamace dostaneš e-mailem; uvádíme v něm datum, obsah reklamace a požadovaný způsob vyřízení.</li>
</ol>
<h2 class="h5 mt-4">Vyřízení</h2>
<ul>
<li>Reklamaci vyřídíme nejpozději do 30 dnů od jejího uplatnění, pokud se nedohodneme na delší lhůtě. O vyřízení tě informujeme e-mailem.</li>
<li>Můžeš požadovat opravu nebo výměnu zboží. Pokud to není možné nebo to trvá nepřiměřeně dlouho, máš nárok na přiměřenou slevu nebo na odstoupení od smlouvy.</li>
<li>U oprávněné reklamace ti uhradíme i účelně vynaložené náklady na zaslání zboží.</li>
</ul>
HTML],
            ['Vrácení zboží do 30 dnů', 'vraceni-a-reklamace', self::SCHOOL.<<<'HTML'
<p>Zákon dává spotřebiteli 14 dní na odstoupení od smlouvy bez udání důvodu. U nás máš <b>30 dní</b> od převzetí zboží.</p>
<ol>
<li>Pošli nám odstoupení – stačí e-mail na [[email]] nebo vyplněný <a href="/info/formular-pro-odstoupeni-od-smlouvy">Formulář pro odstoupení od smlouvy</a>.</li>
<li>Zboží zabal, pokud to jde, i s kabeláží a příslušenstvím, a pošli ho do 14 dnů na adresu prodávajícího.</li>
<li>Peníze vrátíme do 14 dnů od odstoupení stejným způsobem, jakým jsi platil, ne však dříve, než nám zboží dorazí.</li>
</ol>
<p><b>Nepasuje do tvého auta?</b> Pokud jsi při nákupu zadal model auta a produkt do něj nepasuje, vrácení je zdarma – pošleme ti štítek na Zásilkovnu.</p>
<p>Vadné zboží řeší <a href="/info/reklamacni-rad">Reklamační řád</a>.</p>
HTML],
            ['Formulář pro odstoupení od smlouvy', 'formular-pro-odstoupeni-od-smlouvy', self::SCHOOL.<<<'HTML'
<p>Vyplň a pošli e-mailem na [[email]] nebo přilož k vracenému zboží. Stejné údaje můžeš poslat i obyčejným e-mailem.</p>
<div class="border rounded p-3 bg-light">
<p><b>Adresát:</b> [[provozovatel]], [[adresa]], IČO [[ico]], [[email]]</p>
<p>Oznamuji, že tímto odstupuji od smlouvy o nákupu tohoto zboží:</p>
<p>Číslo objednávky: ……………………………<br>
Zboží: ……………………………………………<br>
Datum objednání / datum převzetí: ……………………………<br>
Jméno a příjmení: ……………………………<br>
Adresa: ……………………………………………<br>
E-mail a telefon: ……………………………<br>
Číslo účtu pro vrácení peněz: ……………………………</p>
<p>Datum: ……………………… Podpis (jen u listinné podoby): ………………………</p>
</div>
HTML],
            ['Doprava a platba', 'doprava-a-platba', self::SCHOOL.<<<'HTML'
<p>Zboží skladem odesíláme následující pracovní den. Všechny ceny jsou včetně DPH a celkovou cenu vidíš před odesláním objednávky.</p>
<table class="table table-sm">
<thead><tr><th>Doprava</th><th class="text-end">Cena</th></tr></thead>
<tbody>
<tr><td>Zásilkovna – výdejní místo (do 2 pracovních dnů)</td><td class="text-end">69 Kč</td></tr>
<tr><td>Zásilkovna – doručení na adresu (do 2 pracovních dnů)</td><td class="text-end">99 Kč</td></tr>
<tr><td>Osobní odběr po domluvě</td><td class="text-end">zdarma</td></tr>
</tbody></table>
<table class="table table-sm">
<thead><tr><th>Platba</th><th class="text-end">Cena</th></tr></thead>
<tbody>
<tr><td>Kartou online</td><td class="text-end">zdarma</td></tr>
<tr><td>QR platba / bankovní převod</td><td class="text-end">zdarma</td></tr>
<tr><td>Dobírka</td><td class="text-end">39 Kč</td></tr>
</tbody></table>
<p>Nad 2 500 Kč je doprava zdarma. Aktuální ceny dopravy a platby vždy uvidíš v košíku.</p>
HTML],
            ['Ochrana osobních údajů', 'ochrana-osobnich-udaju', self::SCHOOL.<<<'HTML'
<p><b>Správce osobních údajů:</b> [[provozovatel]], [[adresa]], IČO [[ico]], e-mail [[email]]. Údaje zpracováváme podle nařízení (EU) 2016/679 (GDPR) a zákona č. 110/2019 Sb.</p>
<table class="table table-sm">
<thead><tr><th>Účel</th><th>Údaje</th><th>Právní základ</th><th>Jak dlouho</th></tr></thead>
<tbody>
<tr><td>Vyřízení objednávky a doručení</td><td>jméno, e-mail, telefon, adresa nebo výdejní místo</td><td>plnění smlouvy</td><td>po dobu záruky a 3 roky po ní</td></tr>
<tr><td>Účetnictví a daně</td><td>údaje na faktuře</td><td>zákonná povinnost</td><td>10 let</td></tr>
<tr><td>Zákaznický účet a garáž</td><td>e-mail, heslo (šifrovaně), auta, plány</td><td>plnění smlouvy</td><td>do zrušení účtu</td></tr>
<tr><td>Novinky k tvému autu</td><td>e-mail, model auta</td><td>souhlas (lze kdykoli odvolat)</td><td>do odvolání souhlasu</td></tr>
<tr><td>Dotazy a reklamace</td><td>obsah zprávy, přiložená fotka</td><td>oprávněný zájem</td><td>2 roky</td></tr>
</tbody></table>
<p><b>Příjemci:</b> dopravce (Zásilkovna) kvůli doručení, poskytovatel platební brány, účetní a poskytovatel hostingu. Údaje nepředáváme mimo EU a neprodáváme je.</p>
<p><b>Tvoje práva:</b> přístup k údajům, oprava, výmaz, omezení zpracování, přenositelnost, námitka a odvolání souhlasu. Účet i s údaji můžeš zrušit sám v nastavení účtu, ostatní vyřídíme na [[email]]. Stížnost můžeš podat u Úřadu pro ochranu osobních údajů (<a href="https://uoou.gov.cz" target="_blank" rel="noopener">uoou.gov.cz</a>).</p>
<p>Informace o cookies jsou na stránce <a href="/info/cookies">Cookies</a>.</p>
HTML],
            ['Cookies', 'cookies', self::SCHOOL.<<<'HTML'
<p>E-shop používá jen <b>nezbytné cookies</b>, bez kterých nefunguje přihlášení, košík a ochrana formulářů. K nim podle zákona o elektronických komunikacích není potřeba souhlas, proto nezobrazujeme cookie lištu.</p>
<table class="table table-sm">
<thead><tr><th>Cookie</th><th>K čemu slouží</th><th>Platnost</th></tr></thead>
<tbody>
<tr><td>plugplaycz-session</td><td>košík, vybrané auto a přihlášení</td><td>2 hodiny</td></tr>
<tr><td>XSRF-TOKEN</td><td>ochrana formulářů proti podvržení</td><td>2 hodiny</td></tr>
<tr><td>remember_web_…</td><td>„Zůstat přihlášen“ (jen když ho zaškrtneš)</td><td>do odhlášení</td></tr>
</tbody></table>
<p><b>Analytické ani reklamní cookies nepoužíváme.</b> Videa z YouTube se načtou až po kliknutí na „Přehrát“ (z domény youtube-nocookie.com); teprve potom může YouTube ukládat svoje cookies podle svých pravidel. Pokud bychom v budoucnu přidali měření návštěvnosti nebo reklamní pixel, zobrazíme lištu se souhlasem.</p>
HTML],
        ];
    }
}
