<?php
/**
 * language: PHP, file: language_packs.php, target: PHP 7.4+/8.x
 * Core translation packs for countries that previously fell back to English.
 * Each pack follows site_core_translation_keys() order. Missing values fall back to English.
 */

function site_core_translation_keys(): array
{
    return [
        'Home', 'About', 'Contact', 'Services', 'Products', 'Gallery', 'News', 'Login', 'Register', 'Logout',
        'Account', 'Profile', 'Settings', 'Dashboard', 'Search', 'Submit', 'Send', 'Save', 'Cancel', 'Delete',
        'Edit', 'Add', 'Remove', 'View', 'Details', 'More', 'Back', 'Next', 'Continue', 'Confirm',
        'Yes', 'No', 'Close', 'Menu', 'Language', 'Welcome', 'Hello', 'Download', 'Upload', 'Name',
        'Email', 'Phone', 'Password', 'Message', 'Address', 'City', 'Country', 'Date', 'Price', 'Total',
        'Cart', 'Error', 'Success', 'Not found', 'Privacy Policy', 'Follow Us', 'Subscribe', 'Powered by', 'Step', 'Steps',
    ];
}

function site_add_core_pack(array &$table, string $code, string $values): void
{
    $keys = site_core_translation_keys();
    $values = array_map('trim', explode('|', $values));
    $values = array_slice($values, 0, count($keys));
    $values = array_pad($values, count($keys), '');

    $pack = [];
    foreach ($keys as $i => $key) {
        $pack[$key] = $values[$i] === '' ? $key : $values[$i];
    }

    $table[$code] = $pack;
}

function site_extra_languages(): array
{
    return [
        'lt' => 'Lietuvių', 'et' => 'Eesti', 'lv' => 'Latviešu', 'be' => 'Беларуская',
        'cs' => 'Čeština', 'sk' => 'Slovenčina', 'hu' => 'Magyar', 'sl' => 'Slovenščina',
        'hr' => 'Hrvatski', 'bs' => 'Bosanski', 'sr' => 'Српски', 'sq' => 'Shqip',
        'mk' => 'Македонски', 'bg' => 'Български', 'el' => 'Ελληνικά', 'zh' => '中文',
        'ja' => '日本語', 'ko' => '한국어', 'mn' => 'Монгол', 'ms' => 'Bahasa Melayu',
        'km' => 'ខ្មែរ', 'id' => 'Bahasa Indonesia', 'lo' => 'ລາວ', 'my' => 'မြန်မာ',
        'fil' => 'Filipino', 'th' => 'ไทย', 'vi' => 'Tiếng Việt', 'ps' => 'پښتو',
        'bn' => 'বাংলা', 'dz' => 'རྫོང་ཁ', 'si' => 'සිංහල', 'dv' => 'ދިވެހި',
        'ne' => 'नेपाली', 'ur' => 'اردو', 'kk' => 'Қазақша', 'ky' => 'Кыргызча',
        'tg' => 'Тоҷикӣ', 'tk' => 'Türkmençe', 'uz' => 'Oʻzbekcha', 'hy' => 'Հայերեն',
        'az' => 'Azərbaycanca', 'ka' => 'ქართული', 'he' => 'עברית', 'ar' => 'العربية',
        'fa' => 'فارسی', 'tr' => 'Türkçe', 'hi' => 'हिन्दी',
    ];
}

function site_language_name_aliases(): array
{
    return [
        'lithuanian' => 'lt', 'estonian' => 'et', 'latvian' => 'lv', 'belarusian' => 'be',
        'czech' => 'cs', 'slovak' => 'sk', 'hungarian' => 'hu', 'slovenian' => 'sl',
        'croatian' => 'hr', 'bosnian' => 'bs', 'serbian' => 'sr', 'albanian' => 'sq',
        'macedonian' => 'mk', 'bulgarian' => 'bg', 'greek' => 'el', 'chinese' => 'zh',
        'japanese' => 'ja', 'korean' => 'ko', 'mongolian' => 'mn', 'malay' => 'ms',
        'khmer' => 'km', 'indonesian' => 'id', 'lao' => 'lo', 'burmese' => 'my',
        'filipino' => 'fil', 'tagalog' => 'fil', 'thai' => 'th', 'vietnamese' => 'vi',
        'pashto' => 'ps', 'bengali' => 'bn', 'dzongkha' => 'dz', 'sinhala' => 'si',
        'dhivehi' => 'dv', 'nepali' => 'ne', 'urdu' => 'ur', 'kazakh' => 'kk',
        'kyrgyz' => 'ky', 'tajik' => 'tg', 'turkmen' => 'tk', 'uzbek' => 'uz',
        'armenian' => 'hy', 'azerbaijani' => 'az', 'georgian' => 'ka', 'hebrew' => 'he',
        'arabic' => 'ar', 'persian' => 'fa', 'farsi' => 'fa', 'turkish' => 'tr', 'hindi' => 'hi',
    ];
}

function site_extra_country_languages(): array
{
    $map = [
        'LT' => 'lt', 'EE' => 'et', 'LV' => 'lv', 'BY' => 'be',
        'CZ' => 'cs', 'SK' => 'sk', 'HU' => 'hu', 'SI' => 'sl',
        'HR' => 'hr', 'BA' => 'bs', 'RS' => 'sr', 'ME' => 'sr',
        'XK' => 'sq', 'KS' => 'sq', 'AL' => 'sq', 'MK' => 'mk',
        'BG' => 'bg', 'GR' => 'el',
        'CN' => 'zh', 'TW' => 'zh', 'HK' => 'zh', 'MO' => 'zh',
        'JP' => 'ja', 'KR' => 'ko', 'KP' => 'ko', 'MN' => 'mn',
        'BN' => 'ms', 'MY' => 'ms', 'ID' => 'id', 'KH' => 'km',
        'LA' => 'lo', 'MM' => 'my', 'PH' => 'fil', 'TH' => 'th', 'VN' => 'vi',
        'AF' => 'ps', 'BD' => 'bn', 'BT' => 'dz', 'LK' => 'si', 'MV' => 'dv',
        'NP' => 'ne', 'PK' => 'ur', 'IN' => 'hi',
        'KZ' => 'kk', 'KG' => 'ky', 'TJ' => 'tg', 'TM' => 'tk', 'UZ' => 'uz',
        'AM' => 'hy', 'AZ' => 'az', 'GE' => 'ka', 'IL' => 'he',
        'BH' => 'ar', 'IQ' => 'ar', 'IR' => 'fa', 'JO' => 'ar', 'KW' => 'ar',
        'LB' => 'ar', 'OM' => 'ar', 'PS' => 'ar', 'QA' => 'ar', 'SA' => 'ar',
        'SY' => 'ar', 'AE' => 'ar', 'YE' => 'ar', 'TR' => 'tr', 'CY' => 'el',
    ];

    return $map;
}

function site_extra_country_name_languages(): array
{
    return [
        'lithuania' => 'lt', 'litwa' => 'lt', 'estonia' => 'et', 'estland' => 'et',
        'latvia' => 'lv', 'lettland' => 'lv', 'belarus' => 'be',
        'czechia' => 'cs', 'czech republic' => 'cs', 'slovakia' => 'sk',
        'hungary' => 'hu', 'ungarn' => 'hu', 'slovenia' => 'sl', 'croatia' => 'hr',
        'bosnia and herzegovina' => 'bs', 'serbia' => 'sr', 'montenegro' => 'sr',
        'kosovo' => 'sq', 'albania' => 'sq', 'north macedonia' => 'mk',
        'bulgaria' => 'bg', 'greece' => 'el',
        'china' => 'zh', 'taiwan' => 'zh', 'hong kong' => 'zh', 'macau' => 'zh',
        'japan' => 'ja', 'south korea' => 'ko', 'north korea' => 'ko', 'mongolia' => 'mn',
        'brunei' => 'ms', 'malaysia' => 'ms', 'indonesia' => 'id', 'cambodia' => 'km',
        'laos' => 'lo', 'myanmar' => 'my', 'burma' => 'my', 'philippines' => 'fil',
        'thailand' => 'th', 'vietnam' => 'vi', 'afghanistan' => 'ps',
        'bangladesh' => 'bn', 'bhutan' => 'dz', 'sri lanka' => 'si', 'maldives' => 'dv',
        'nepal' => 'ne', 'pakistan' => 'ur', 'india' => 'hi',
        'kazakhstan' => 'kk', 'kyrgyzstan' => 'ky', 'tajikistan' => 'tg',
        'turkmenistan' => 'tk', 'uzbekistan' => 'uz', 'armenia' => 'hy',
        'azerbaijan' => 'az', 'georgia' => 'ka', 'israel' => 'he',
        'bahrain' => 'ar', 'iraq' => 'ar', 'iran' => 'fa', 'jordan' => 'ar',
        'kuwait' => 'ar', 'lebanon' => 'ar', 'oman' => 'ar', 'palestine' => 'ar',
        'qatar' => 'ar', 'saudi arabia' => 'ar', 'syria' => 'ar',
        'united arab emirates' => 'ar', 'yemen' => 'ar', 'turkey' => 'tr', 'cyprus' => 'el',
    ];
}

function site_register_language_packs(array &$table): void
{
    site_add_core_pack($table, 'lt', 'Namai|Apie|Kontaktai|Paslaugos|Produktai|Galerija|Naujienos|Prisijungti|Registruotis|Atsijungti|Paskyra|Profilis|Nustatymai|Skydelis|Ieškoti|Pateikti|Siųsti|Išsaugoti|Atšaukti|Ištrinti|Redaguoti|Pridėti|Pašalinti|Peržiūrėti|Išsamiau|Daugiau|Atgal|Toliau|Tęsti|Patvirtinti|Taip|Ne|Uždaryti|Meniu|Kalba|Sveiki|Sveikas|Atsisiųsti|Įkelti|Vardas|El. paštas|Telefonas|Slaptažodis|Žinutė|Adresas|Miestas|Šalis|Data|Kaina|Iš viso|Krepšelis|Klaida|Sėkmė|Nerasta|Privatumo politika|Sekite mus|Prenumeruoti|Maitinama|Žingsnis|Žingsniai');
    site_add_core_pack($table, 'et', 'Avaleht|Meist|Kontakt|Teenused|Tooted|Galerii|Uudised|Logi sisse|Registreeri|Logi välja|Konto|Profiil|Seaded|Juhtpaneel|Otsi|Esita|Saada|Salvesta|Loobu|Kustuta|Muuda|Lisa|Eemalda|Vaata|Üksikasjad|Rohkem|Tagasi|Järgmine|Jätka|Kinnita|Jah|Ei|Sulge|Menüü|Keel|Tere tulemast|Tere|Laadi alla|Üles laadida|Nimi|E-post|Telefon|Parool|Sõnum|Aadress|Linn|Riik|Kuupäev|Hind|Kokku|Ostukorv|Viga|Õnnestus|Ei leitud|Privaatsuspoliitika|Jälgi meid|Tellimine|Loodud|Samm|Sammud');
    site_add_core_pack($table, 'lv', 'Sākums|Par mums|Kontakti|Pakalpojumi|Produkti|Galerija|Ziņas|Pieslēgties|Reģistrēties|Izlogoties|Konts|Profils|Iestatījumi|Panelis|Meklēt|Iesniegt|Sūtīt|Saglabāt|Atcelt|Dzēst|Rediģēt|Pievienot|Noņemt|Skatīt|Detaļas|Vairāk|Atpakaļ|Tālāk|Turpināt|Apstiprināt|Jā|Nē|Aizvērt|Izvēlne|Valoda|Laipni lūdzam|Sveiki|Lejupielādēt|Augšupielādēt|Vārds|E-pasts|Tālrunis|Parole|Ziņa|Adrese|Pilsēta|Valsts|Datums|Cena|Kopā|Grozs|Kļūda|Veiksmīgi|Nav atrasts|Privātuma politika|Sekojiet mums|Abonēt|Darbināts|Solis|Soļi');
    site_add_core_pack($table, 'be', 'Галоўная|Пра нас|Кантакты|Паслугі|Прадукты|Галерэя|Навіны|Увайсці|Рэгістрацыя|Выйсці|Уліковы запіс|Профіль|Налады|Панэль|Пошук|Адправіць|Даслаць|Захаваць|Скасаваць|Выдаліць|Рэдагаваць|Дадаць|Прыбраць|Глядзець|Падрабязнасці|Больш|Назад|Далей|Працягнуць|Пацвердзіць|Так|Не|Закрыць|Меню|Мова|Вітаем|Вітаю|Спампаваць|Загрузіць|Імя|Электронная пошта|Тэлефон|Пароль|Паведамленне|Адрас|Горад|Краіна|Дата|Цана|Усяго|Кошык|Памылка|Поспех|Не знойдзена|Палітыка прыватнасці|Следуйце за намі|Падпісацца|Працуе на|Крок|Крокі');
    site_add_core_pack($table, 'cs', 'Domů|O nás|Kontakt|Služby|Produkty|Galerie|Novinky|Přihlásit se|Registrovat se|Odhlásit se|Účet|Profil|Nastavení|Panel|Hledat|Odeslat|Poslat|Uložit|Zrušit|Smazat|Upravit|Přidat|Odebrat|Zobrazit|Podrobnosti|Více|Zpět|Další|Pokračovat|Potvrdit|Ano|Ne|Zavřít|Nabídka|Jazyk|Vítejte|Ahoj|Stáhnout|Nahrát|Jméno|E-mail|Telefon|Heslo|Zpráva|Adresa|Město|Země|Datum|Cena|Celkem|Košík|Chyba|Úspěch|Nenalezeno|Zásady ochrany osobních údajů|Sledujte nás|Odebírat|Běží na|Krok|Kroky');
    site_add_core_pack($table, 'sk', 'Domov|O nás|Kontakt|Služby|Produkty|Galéria|Novinky|Prihlásiť sa|Registrovať sa|Odhlásiť sa|Účet|Profil|Nastavenia|Panel|Hľadať|Odoslať|Poslať|Uložiť|Zrušiť|Vymazať|Upraviť|Pridať|Odobrať|Zobraziť|Podrobnosti|Viac|Späť|Ďalej|Pokračovať|Potvrdiť|Áno|Nie|Zavrieť|Ponuka|Jazyk|Vitajte|Ahoj|Stiahnuť|Nahrať|Meno|E-mail|Telefón|Heslo|Správa|Adresa|Mesto|Krajina|Dátum|Cena|Celkom|Košík|Chyba|Úspech|Nenájdené|Zásady ochrany osobných údajov|Sledujte nás|Odoberať|Beží na|Krok|Kroky');
    site_add_core_pack($table, 'hu', 'Kezdőlap|Rólunk|Kapcsolat|Szolgáltatások|Termékek|Galéria|Hírek|Bejelentkezés|Regisztráció|Kijelentkezés|Fiók|Profil|Beállítások|Vezérlőpult|Keresés|Küldés|Elküldés|Mentés|Mégse|Törlés|Szerkesztés|Hozzáadás|Eltávolítás|Megtekintés|Részletek|Több|Vissza|Tovább|Folytatás|Megerősítés|Igen|Nem|Bezárás|Menü|Nyelv|Üdvözöljük|Helló|Letöltés|Feltöltés|Név|E-mail|Telefon|Jelszó|Üzenet|Cím|Város|Ország|Dátum|Ár|Összesen|Kosár|Hiba|Siker|Nem található|Adatvédelmi irányelvek|Kövess minket|Feliratkozás|Üzemelteti|Lépés|Lépések');
    site_add_core_pack($table, 'sl', 'Domov|O nas|Kontakt|Storitve|Izdelki|Galerija|Novice|Prijava|Registracija|Odjava|Račun|Profil|Nastavitve|Nadzorna plošča|Iskanje|Oddaj|Pošlji|Shrani|Prekliči|Izbriši|Uredi|Dodaj|Odstrani|Ogled|Podrobnosti|Več|Nazaj|Naprej|Nadaljuj|Potrdi|Da|Ne|Zapri|Meni|Jezik|Dobrodošli|Pozdravljeni|Prenesi|Naloži|Ime|E-pošta|Telefon|Geslo|Sporočilo|Naslov|Mesto|Država|Datum|Cena|Skupaj|Košarica|Napaka|Uspeh|Ni najdeno|Pravilnik o zasebnosti|Sledite nam|Naroči se|Poganja|Korak|Koraki');
    site_add_core_pack($table, 'hr', 'Početna|O nama|Kontakt|Usluge|Proizvodi|Galerija|Novosti|Prijava|Registracija|Odjava|Račun|Profil|Postavke|Nadzorna ploča|Pretraga|Pošalji|Šalji|Spremi|Odustani|Izbriši|Uredi|Dodaj|Ukloni|Pogledaj|Detalji|Više|Natrag|Dalje|Nastavi|Potvrdi|Da|Ne|Zatvori|Izbornik|Jezik|Dobrodošli|Bok|Preuzmi|Učitaj|Ime|E-pošta|Telefon|Lozinka|Poruka|Adresa|Grad|Zemlja|Datum|Cijena|Ukupno|Košarica|Greška|Uspjeh|Nije pronađeno|Politika privatnosti|Pratite nas|Pretplati se|Pokreće|Korak|Koraci');
    site_add_core_pack($table, 'bs', 'Početna|O nama|Kontakt|Usluge|Proizvodi|Galerija|Novosti|Prijava|Registracija|Odjava|Račun|Profil|Postavke|Kontrolna tabla|Pretraga|Pošalji|Šalji|Sačuvaj|Otkaži|Izbriši|Uredi|Dodaj|Ukloni|Pogledaj|Detalji|Više|Nazad|Dalje|Nastavi|Potvrdi|Da|Ne|Zatvori|Meni|Jezik|Dobrodošli|Zdravo|Preuzmi|Učitaj|Ime|E-pošta|Telefon|Lozinka|Poruka|Adresa|Grad|Zemlja|Datum|Cijena|Ukupno|Korpa|Greška|Uspjeh|Nije pronađeno|Politika privatnosti|Pratite nas|Pretplati se|Pokreće|Korak|Koraci');
    site_add_core_pack($table, 'sr', 'Početna|O nama|Kontakt|Usluge|Proizvodi|Galerija|Novosti|Prijava|Registracija|Odjava|Nalog|Profil|Podešavanja|Kontrolna tabla|Pretraga|Pošalji|Šalji|Sačuvaj|Otkaži|Izbriši|Uredi|Dodaj|Ukloni|Pogledaj|Detalji|Više|Nazad|Dalje|Nastavi|Potvrdi|Da|Ne|Zatvori|Meni|Jezik|Dobrodošli|Zdravo|Preuzmi|Učitaj|Ime|E-pošta|Telefon|Lozinka|Poruka|Adresa|Grad|Zemlja|Datum|Cena|Ukupno|Korpa|Greška|Uspeh|Nije pronađeno|Politika privatnosti|Pratite nas|Pretplati se|Pokreće|Korak|Koraci');
    site_add_core_pack($table, 'sq', 'Fillimi|Rreth nesh|Kontakt|Shërbimet|Produktet|Galeria|Lajme|Hyr|Regjistrohu|Dil|Llogaria|Profili|Cilësimet|Paneli|Kërko|Dërgo|Dërgo|Ruaj|Anulo|Fshij|Ndrysho|Shto|Hiq|Shiko|Detajet|Më shumë|Prapa|Tjetër|Vazhdo|Konfirmo|Po|Jo|Mbyll|Meny|Gjuha|Mirë se vini|Përshëndetje|Shkarko|Ngarko|Emri|Email|Telefoni|Fjalëkalimi|Mesazhi|Adresa|Qyteti|Vendi|Data|Çmimi|Gjithsej|Shporta|Gabim|Sukses|Nuk u gjet|Politika e privatësisë|Na ndiqni|Abonohu|Fuqizuar nga|Hapi|Hapat');
    site_add_core_pack($table, 'mk', 'Почетна|За нас|Контакт|Услуги|Производи|Галерија|Вести|Најава|Регистрација|Одјава|Сметка|Профил|Поставки|Контролна табла|Пребарување|Испрати|Прати|Зачувај|Откажи|Избриши|Уреди|Додај|Отстрани|Прегледај|Детали|Повеќе|Назад|Следно|Продолжи|Потврди|Да|Не|Затвори|Мени|Јазик|Добредојдовте|Здраво|Преземи|Качи|Име|Е-пошта|Телефон|Лозинка|Порака|Адреса|Град|Земја|Датум|Цена|Вкупно|Кошница|Грешка|Успех|Не е пронајдено|Политика на приватност|Следете нè|Претплатете се|Напојувано од|Чекор|Чекори');
    site_add_core_pack($table, 'bg', 'Начало|За нас|Контакт|Услуги|Продукти|Галерия|Новини|Вход|Регистрация|Изход|Акаунт|Профил|Настройки|Табло|Търсене|Изпрати|Прати|Запази|Отказ|Изтрий|Редактирай|Добави|Премахни|Преглед|Детайли|Още|Назад|Напред|Продължи|Потвърди|Да|Не|Затвори|Меню|Език|Добре дошли|Здравей|Изтегли|Качи|Име|Имейл|Телефон|Парола|Съобщение|Адрес|Град|Държава|Дата|Цена|Общо|Количка|Грешка|Успех|Не е намерено|Политика за поверителност|Следвайте ни|Абонирайте се|Работи с|Стъпка|Стъпки');
    site_add_core_pack($table, 'el', 'Αρχική|Σχετικά|Επικοινωνία|Υπηρεσίες|Προϊόντα|Γκαλερί|Νέα|Σύνδεση|Εγγραφή|Αποσύνδεση|Λογαριασμός|Προφίλ|Ρυθμίσεις|Πίνακας|Αναζήτηση|Υποβολή|Αποστολή|Αποθήκευση|Ακύρωση|Διαγραφή|Επεξεργασία|Προσθήκη|Αφαίρεση|Προβολή|Λεπτομέρειες|Περισσότερα|Πίσω|Επόμενο|Συνέχεια|Επιβεβαίωση|Ναι|Όχι|Κλείσιμο|Μενού|Γλώσσα|Καλώς ήρθατε|Γεια|Λήψη|Μεταφόρτωση|Όνομα|Email|Τηλέφωνο|Κωδικός|Μήνυμα|Διεύθυνση|Πόλη|Χώρα|Ημερομηνία|Τιμή|Σύνολο|Καλάθι|Σφάλμα|Επιτυχία|Δεν βρέθηκε|Πολιτική απορρήτου|Ακολουθήστε μας|Εγγραφή στο newsletter|Τροφοδοτείται από|Βήμα|Βήματα');
    site_add_core_pack($table, 'zh', '首页|关于|联系|服务|产品|图库|新闻|登录|注册|退出|账户|个人资料|设置|仪表盘|搜索|提交|发送|保存|取消|删除|编辑|添加|移除|查看|详情|更多|返回|下一步|继续|确认|是|否|关闭|菜单|语言|欢迎|你好|下载|上传|姓名|邮箱|电话|密码|消息|地址|城市|国家|日期|价格|总计|购物车|错误|成功|未找到|隐私政策|关注我们|订阅|技术支持|步骤|步骤列表');
    site_add_core_pack($table, 'ja', 'ホーム|概要|お問い合わせ|サービス|製品|ギャラリー|ニュース|ログイン|登録|ログアウト|アカウント|プロフィール|設定|ダッシュボード|検索|送信|送る|保存|キャンセル|削除|編集|追加|除去|表示|詳細|もっと見る|戻る|次へ|続ける|確認|はい|いいえ|閉じる|メニュー|言語|ようこそ|こんにちは|ダウンロード|アップロード|名前|メール|電話|パスワード|メッセージ|住所|都市|国|日付|価格|合計|カート|エラー|成功|見つかりません|プライバシーポリシー|フォローする|購読|提供元|ステップ|ステップ一覧');
    site_add_core_pack($table, 'ko', '홈|소개|문의|서비스|제품|갤러리|뉴스|로그인|회원가입|로그아웃|계정|프로필|설정|대시보드|검색|제출|보내기|저장|취소|삭제|편집|추가|제거|보기|상세정보|더보기|뒤로|다음|계속|확인|예|아니요|닫기|메뉴|언어|환영합니다|안녕하세요|다운로드|업로드|이름|이메일|전화|비밀번호|메시지|주소|도시|국가|날짜|가격|합계|장바구니|오류|성공|찾을 수 없음|개인정보 처리방침|팔로우하기|구독|제공|단계|단계들');
    site_add_core_pack($table, 'mn', 'Нүүр|Бидний тухай|Холбоо барих|Үйлчилгээ|Бүтээгдэхүүн|Галерей|Мэдээ|Нэвтрэх|Бүртгүүлэх|Гарах|Данс|Профайл|Тохиргоо|Самбар|Хайх|Илгээх|Дамжуулах|Хадгалах|Цуцлах|Устгах|Засах|Нэмэх|Хасах|Харах|Дэлгэрэнгүй|Илүү|Буцах|Дараагийн|Үргэлжлүүлэх|Баталгаажуулах|Тийм|Үгүй|Хаах|Цэс|Хэл|Тавтай морил|Сайн байна уу|Талах|Байршуулах|Нэр|Имэйл|Утас|Нууц үг|Мессеж|Хаяг|Хот|Улс|Огноо|Үнэ|Нийт|Сагс|Алдаа|Амжилт|Олдсонгүй|Нууцлалын бодлого|Биднийг дагаарай|Захиалах|Ажиллуулсан|Алхам|Алхамууд');
    site_add_core_pack($table, 'ms', 'Utama|Perihal|Hubungi|Perkhidmatan|Produk|Galeri|Berita|Log masuk|Daftar|Log keluar|Akaun|Profil|Tetapan|Papan pemuka|Cari|Hantar|Sampaikan|Simpan|Batal|Padam|Sunting|Tambah|Buang|Lihat|Butiran|Lagi|Kembali|Seterusnya|Teruskan|Sahkan|Ya|Tidak|Tutup|Menu|Bahasa|Selamat datang|Hi|Muat turun|Muat naik|Nama|E-mel|Telefon|Kata laluan|Mesej|Alamat|Bandar|Negara|Tarikh|Harga|Jumlah|Bakul|Ralat|Berjaya|Tidak dijumpai|Dasar privasi|Ikuti kami|Langgan|Dikuasakan oleh|Langkah|Langkah-langkah');
    site_add_core_pack($table, 'km', 'ទំព័រដើម|អំពី|ទំនាក់ទំនង|សេវាកម្ម|ផលិតផល|វិចិត្រសាល|ព័ត៌មាន|ចូល|ចុះឈ្មោះ|ចាកចេញ|គណនី|ប្រវត្តិរូប|ការកំណត់|ផ្ទាំងគ្រប់គ្រង|ស្វែងរក|ដាក់ស្នើ|ផ្ញើ|រក្សាទុក|បោះបង់|លុប|កែសម្រួល|បន្ថែម|ដកចេញ|មើល|ព័ត៌មានលម្អិត|ច្រើនទៀត|ត្រឡប់ក្រោយ|បន្ទាប់|បន្ត|បញ្ជាក់|បាទ|ទេ|បិទ|ម៉ឺនុយ|ភាសា|សូមស្វាគមន៍|សួស្តី|ទាញយក|ផ្ទុកឡើង|ឈ្មោះ|អ៊ីមែល|ទូរស័ព្ទ|ពាក្យសម្ងាត់|សារ|អាសយដ្ឋាន|ទីក្រុង|ប្រទេស|កាលបរិច្ឆេទ|តម្លៃ|សរុប|កន្ត្រក|កំហុស|ជោគជ័យ|រកមិនឃើញ|គោលការណ៍ឯកជនភាព|តាមដានពួកយើង|ជាវ|ដំណើរការដោយ|ជំហាន|ជំហាន');
    site_add_core_pack($table, 'id', 'Beranda|Tentang|Kontak|Layanan|Produk|Galeri|Berita|Masuk|Daftar|Keluar|Akun|Profil|Pengaturan|Dasbor|Cari|Kirim|Sampaikan|Simpan|Batal|Hapus|Edit|Tambah|Singkirkan|Lihat|Detail|Lainnya|Kembali|Berikutnya|Lanjutkan|Konfirmasi|Ya|Tidak|Tutup|Menu|Bahasa|Selamat datang|Halo|Unduh|Unggah|Nama|Email|Telepon|Kata sandi|Pesan|Alamat|Kota|Negara|Tanggal|Harga|Total|Keranjang|Kesalahan|Berhasil|Tidak ditemukan|Kebijakan privasi|Ikuti kami|Berlangganan|Didukung oleh|Langkah|Langkah-langkah');
    site_add_core_pack($table, 'lo', 'ໜ້າຫຼັກ|ກ່ຽວກັບ|ຕິດຕໍ່|ບໍລິການ|ຜະລິດຕະພັນ|ແກເລີຣີ|ຂ່າວ|ເຂົ້າສູ່ລະບົບ|ລົງທະບຽນ|ອອກຈາກລະບົບ|ບັນຊີ|ໂປຣໄຟລ໌|ການຕັ້ງຄ່າ|ແຜງຄວບຄຸມ|ຄົ້ນຫາ|ສົ່ງ|ສົ່ງຂໍ້ຄວາມ|ບັນທຶກ|ຍົກເລີກ|ລຶບ|ແກ້ໄຂ|ເພີ່ມ|ເອົາອອກ|ເບິ່ງ|ລາຍລະອຽດ|ເພີ່ມເຕີມ|ກັບຄືນ|ຕໍ່ໄປ|ສືບຕໍ່|ຢືນຢັນ|ແມ່ນ|ບໍ່ແມ່ນ|ປິດ|ເມນູ|ພາສາ|ຍິນດີຕ້ອນຮັບ|ສະບາຍດີ|ດາວໂຫຼດ|ອັບໂຫຼດ|ຊື່|ອີເມວ|ໂທລະສັບ|ລະຫັດຜ່ານ|ຂໍ້ຄວາມ|ທີ່ຢູ່|ເມືອງ|ປະເທດ|ວັນທີ|ລາຄາ|ລວມ|ກະຕ່າ|ຂໍ້ຜິດພາດ|ສຳເລັດ|ບໍ່ພົບ|ນະໂຍບາຍຄວາມເປັນສ່ວນຕົວ|ຕິດຕາມພວກເຮົາ|ສະໝັກສະມາຊິກ|ດຳເນີນງານໂດຍ|ຂັ້ນຕອນ|ຂັ້ນຕອນ');
    site_add_core_pack($table, 'my', 'မူရင်းစာမျက်နှာ|ကျွန်တော်တို့အကြောင်း|ဆက်သွယ်ရန်|ဝန်ဆောင်မှုများ|ထုတ်ကုန်များ|ပုံစံတူပြခန်း|သတင်းများ|ဝင်ရောက်ရန်|မှတ်ပုံတင်ရန်|ထွက်ရန်|အကောင့်|ပရိုဖိုင်|ဆက်တင်များ|ဒက်ရှ်ဘုတ်|ရှာဖွေရန်|တင်သွင်းရန်|ပို့ရန်|သိမ်းရန်|ပယ်ဖျက်ရန်|ဖျက်ရန်|တည်းဖြတ်ရန်|ထည့်ရန်|ဖယ်ရှားရန်|ကြည့်ရန်|အသေးစိတ်|ပိုမို|နောက်သို့|နောက်တစ်ခု|ဆက်လက်ရန်|အတည်ပြုရန်|ဟုတ်ပါတယ်|မဟုတ်ပါ|ပိတ်ရန်|မီနူး|ဘာသာစကား|ကြိုဆိုပါတယ်|မင်္ဂလာပါ|ဒေါင်းလုဒ်လုပ်ရန်|အပ်လုဒ်လုပ်ရန်|အမည်|အီးမေးလ်|ဖုန်း|စကားဝှက်|မက်ဆေ့ချ်|လိပ်စာ|မြို့|နိုင်ငံ|ရက်စွဲ|ဈေးနှုန်း|စုစုပေါင်း|ဈေးခြင်းတောင်း|အမှား|အောင်မြင်သည်|မတွေ့ပါ|ကိုယ်ရေးကိုယ်တာမူဝါဒ|ကျွန်တော်တို့ကို လိုက်ပါပါ|စာရင်းသွင်းပါ|ပံ့ပိုးသူ|အဆင့်|အဆင့်များ');
    site_add_core_pack($table, 'fil', 'Tahanan|Tungkol|Makipag-ugnayan|Mga Serbisyo|Mga Produkto|Galerya|Balita|Mag-login|Magparehistro|Mag-logout|Account|Profile|Mga Setting|Dashboard|Maghanap|Isumite|Ipadala|I-save|Kanselahin|Burahin|I-edit|Idagdag|Tanggalin|Tingnan|Mga Detalye|Higit pa|Bumalik|Susunod|Magpatuloy|Kumpirmahin|Oo|Hindi|Isara|Menu|Wika|Maligayang pagdating|Kamusta|I-download|I-upload|Pangalan|Email|Telepono|Password|Mensahe|Address|Lungsod|Bansa|Petsa|Presyo|Kabuuan|Cart|Error|Tagumpay|Hindi natagpuan|Patakaran sa Privacy|Sundan kami|Mag-subscribe|Pinapagana ng|Hakbang|Mga Hakbang');
    site_add_core_pack($table, 'th', 'หน้าแรก|เกี่ยวกับ|ติดต่อ|บริการ|สินค้า|แกลเลอรี|ข่าว|เข้าสู่ระบบ|ลงทะเบียน|ออกจากระบบ|บัญชี|โปรไฟล์|ตั้งค่า|แดชบอร์ด|ค้นหา|ส่ง|ส่งข้อความ|บันทึก|ยกเลิก|ลบ|แก้ไข|เพิ่ม|ลบออก|ดู|รายละเอียด|เพิ่มเติม|ย้อนกลับ|ถัดไป|ดำเนินการต่อ|ยืนยัน|ใช่|ไม่|ปิด|เมนู|ภาษา|ยินดีต้อนรับ|สวัสดี|ดาวน์โหลด|อัปโหลด|ชื่อ|อีเมล|โทรศัพท์|รหัสผ่าน|ข้อความ|ที่อยู่|เมือง|ประเทศ|วันที่|ราคา|รวม|ตะกร้า|ข้อผิดพลาด|สำเร็จ|ไม่พบ|นโยบายความเป็นส่วนตัว|ติดตามเรา|สมัครสมาชิก|ขับเคลื่อนโดย|ขั้นตอน|ขั้นตอนทั้งหมด');
    site_add_core_pack($table, 'vi', 'Trang chủ|Giới thiệu|Liên hệ|Dịch vụ|Sản phẩm|Thư viện ảnh|Tin tức|Đăng nhập|Đăng ký|Đăng xuất|Tài khoản|Hồ sơ|Cài đặt|Bảng điều khiển|Tìm kiếm|Gửi|Gửi đi|Lưu|Hủy|Xóa|Sửa|Thêm|Loại bỏ|Xem|Chi tiết|Xem thêm|Quay lại|Tiếp theo|Tiếp tục|Xác nhận|Có|Không|Đóng|Menu|Ngôn ngữ|Chào mừng|Xin chào|Tải xuống|Tải lên|Tên|Email|Điện thoại|Mật khẩu|Tin nhắn|Địa chỉ|Thành phố|Quốc gia|Ngày|Giá|Tổng|Giỏ hàng|Lỗi|Thành công|Không tìm thấy|Chính sách quyền riêng tư|Theo dõi chúng tôi|Đăng ký nhận tin|Được cung cấp bởi|Bước|Các bước');
    site_add_core_pack($table, 'ps', 'کورپاڼه|په اړه|اړیکه|خدمات|محصولات|انځورګري|خبرونه|ننوتل|ثبت نام|وتل|حساب|پروفایل|تنظیمات|ډشبورډ|لټون|سپارل|لېږل|خوندي کول|لغوه کول|ړنګول|سمول|اضافه کول|لرې کول|کتل|جزئیات|نور|بېرته|راتلونکی|دوام|تایید|هو|نه|تړل|مینو|ژبه|ښه راغلاست|سلام|ډاونلوډ|اپلوډ|نوم|برېښنالیک|تېلېفون|پټنوم|پیغام|پته|ښار|هېواد|نېټه|بیه|ټول|کارټ|تېروتنه|بریالیتوب|ونه موندل شو|د محرمیت تګلاره|موږ تعقیب کړئ|ګډون|لخوا چلول شوی|ګام|ګامونه');
    site_add_core_pack($table, 'bn', 'হোম|সম্পর্কে|যোগাযোগ|পরিষেবা|পণ্য|গ্যালারি|সংবাদ|লগইন|নিবন্ধন|লগআউট|অ্যাকাউন্ট|প্রোফাইল|সেটিংস|ড্যাশবোর্ড|খুঁজুন|জমা দিন|পাঠান|সংরক্ষণ|বাতিল|মুছুন|সম্পাদনা|যোগ করুন|সরান|দেখুন|বিশদ|আরও|ফিরে যান|পরবর্তী|চালিয়ে যান|নিশ্চিত করুন|হ্যাঁ|না|বন্ধ করুন|মেনু|ভাষা|স্বাগতম|নমস্কার|ডাউনলোড|আপলোড|নাম|ইমেইল|ফোন|পাসওয়ার্ড|বার্তা|ঠিকানা|শহর|দেশ|তারিখ|দাম|মোট|কার্ট|ত্রুটি|সফল|পাওয়া যায়নি|গোপনীয়তা নীতি|আমাদের অনুসরণ করুন|সাবস্ক্রাইব|দ্বারা চালিত|ধাপ|ধাপসমূহ');
    site_add_core_pack($table, 'dz', 'འགོ་ཚུགས།|ང་ཚོའི་སྐོར།|འབྲེལ་བ།|ཞབས་ཞུ།|ཐོན་རིམ།|པར་ཁང་།|གསར་འགྱུར།|ནང་འཛུལ།|ཐོ་འགོད།|ཕྱིར་འཐོན།|མངོན་ཚོད།|རང་གཟུགས།|སྒྲིག་ཆས།|བཅོས་སྐྱོང་པང་།|འཚོལ་ཞིབ།|འབུལ།|སྐུར།|སྲུང་སྐྱོབ།|དོར།|བསུར།|བཟོ་བཅོས།|ཁ་སྣོན།|བསལ།|ལྟ་སྐུལ།|རྒྱས་ཤེས།|མང་རོགས།|ཕྱིར་ལོག|རྗེས་མ།|མུ་མཐུད།|ཆ་འཇོག|ཡོད།|མེད།|བསྡུ།|མེ་ནུ།|སྐད་ཡིག|ཡོངས་འདུ།|བཀྲ་ཤིས་བདེ་ལེགས།|འཕྱོར་ལེན།|འཕྱོར་སྤེལ།|མིང་།|གློག་འཕྲིན།|ཁ་པར།|གསང་ཨང་།|འཕྲིན།|ས་ཁ།|གྲོང་ཁྱེར།|རྒྱལ་ཁབ།|ཚེས་གྲངས།|གོང་ཚད།|བསྡོམས།|ཉོ་སྒམ།|ནོར་འཁྲུལ།|འགྲུབ་ཡོད།|མི་འདུག|གསང་དོན་སྲིད་ཇུས།|ང་ཚོར་བསྡུ་རོགས།|ཡིག་ཆ་འབུལ།|འདེགས་སྐྱོང་བྱེད་མཁན།|གོ་རིམ།|གོ་རིམ་དག།');
    site_add_core_pack($table, 'si', 'මුල් පිටුව|අප ගැන|අමතන්න|සේවා|නිෂ්පාදන|ගැලරිය|පුවත්|පිවිසෙන්න|ලියාපදිංචි වෙන්න|පිටවෙන්න|ගිණුම|පැතිකඩ|සැකසුම්|උපකරණ පුවරුව|සොයන්න|ඉදිරිපත් කරන්න|යවන්න|සුරකින්න|අවලංගු කරන්න|මකන්න|සංස්කරණය|එකතු කරන්න|ඉවත් කරන්න|බලන්න|විස්තර|තවත්|ආපසු|ඊළඟ|ඉදිරියට|තහවුරු කරන්න|ඔව්|නැත|වසා දමන්න|මෙනුව|භාෂාව|සාදරයෙන් පිළිගනිමු|ආයුබෝවන්|බාගත කරන්න|උඩුගත කරන්න|නම|විද්‍යුත් තැපෑල|දුරකථනය|මුරපදය|පණිවිඩය|ලිපිනය|නගරය|රට|දිනය|මිල|එකතුව|කරත්තය|දෝෂය|සාර්ථකයි|හමු නොවීය|පෞද්ගලිකත්ව ප්‍රතිපත්තිය|අපව අනුගමනය කරන්න|දායක වෙන්න|බල ගැන්වූයේ|පියවර|පියවර');
    site_add_core_pack($table, 'dv', 'މައި ޞަފްޙާ|އަޅުގަނޑު|ގުޅާލާ|ޚިދުމަތް||ޕިކްޗަރ||ލޮގިން|ރެޖިސްޓަރ|ލޮގް އައުޓް|އެކައުންޓް|ޕްރޮފައިލް|ސެޓިންގް|ޑެޝްބޯޑް||ސަބްމިޓް|ފަރާތ|ސޭވް|ކެންސަލް|ޑިލީޓް|އެޑިޓް|އެޑް|ރިމޫވް|ވިއު|ޑިޓޭލް|މޯ|ބެކް|ނެކްސް|ކޮންޓިއު|ކަންފައިމް|ޔޫސް|ނޯ|ކްލޯސް|މެނޫ|ބަސް|ވެލްކަމް|ހެލޯ|ޑައުންލޯޑް|އަޕްލޯޑް|ނަނ|އީމެއިލް|ފޯން|ޕާސްވަރޑް|މެސެޖް|އެޑްރެސް|ސިޓީ|ކަންޓްރީ|ދަތި|ޕްރައިސް|ޓޯޓަލް|ކާޓް|އެރަރ|ސަކްސެސް|ނޮޓް ފައުންޑް|ޕްރައިވެސީ ޕޮލިސީ|ފޮލޯ އަސ|ސަބްސްކްރައިބް|ޕަވަރޑް ބައި|ސްޓެޕް|ސްޓެޕްސް');
    site_add_core_pack($table, 'ne', 'गृहपृष्ठ|हाम्रो बारेमा|सम्पर्क|सेवाहरू|उत्पादनहरू|ग्यालरी|समाचार|लगइन|दर्ता|लगआउट|खाता|प्रोफाइल|सेटिङहरू|ड्यासबोर्ड|खोज्नुहोस्|पेश गर्नुहोस्|पठाउनुहोस्|सुरक्षित गर्नुहोस्|रद्द गर्नुहोस्|मेटाउनुहोस्|सम्पादन गर्नुहोस्|थप्नुहोस्|हटाउनुहोस्|हेर्नुहोस्|विवरण|थप|फर्किनुहोस्|अर्को|जारी राख्नुहोस्|पुष्टि गर्नुहोस्|हो|होइन|बन्द गर्नुहोस्|मेनु|भाषा|स्वागत छ|नमस्ते|डाउनलोड|अपलोड|नाम|इमेल|फोन|पासवर्ड|सन्देश|ठेगाना|शहर|देश|मिति|मूल्य|कुल|कार्ट|त्रुटि|सफल|भेटिएन|गोपनीयता नीति|हामीलाई पछ्याउनुहोस्|सदस्यता लिनुहोस्|द्वारा संचालित|चरण|चरणहरू');
    site_add_core_pack($table, 'ur', 'ہوم|ہمارے بارے میں|رابطہ|خدمات|مصنوعات|گیلری|خبریں|لاگ ان|رجسٹر|لاگ آؤٹ|اکاؤنٹ|پروفائل|ترتیبات|ڈیش بورڈ|تلاش|جمع کروائیں|بھیجیں|محفوظ کریں|منسوخ کریں|حذف کریں|ترمیم کریں|شامل کریں|ہٹائیں|دیکھیں|تفصیلات|مزید|واپس|اگلا|جاری رکھیں|تصدیق کریں|ہاں|نہیں|بند کریں|مینو|زبان|خوش آمدید|السلام علیکم|ڈاؤن لوڈ|اپ لوڈ|نام|ای میل|فون|پاس ورڈ|پیغام|پتہ|شہر|ملک|تاریخ|قیمت|کل|کارٹ|خرابی|کامیابی|نہیں ملا|رازداری کی پالیسی|ہمیں فالو کریں|سبسکرائب کریں|کے ذریعے|قدم|اقدامات');
    site_add_core_pack($table, 'kk', 'Басты бет|Біз туралы|Байланыс|Қызметтер|Өнімдер|Галерея|Жаңалықтар|Кіру|Тіркелу|Шығу|Тіркелгі|Профиль|Реттеулер|Басқару тақтасы|Іздеу|Жіберу|Жолдау|Сақтау|Болдырмау|Өшіру|Өңдеу|Қосу|Алып тастау|Көру|Мәліметтер|Көбірек|Артқа|Келесі|Жалғастыру|Растау|Иә|Жоқ|Жабу|Мәзір|Тіл|Қош келдіңіз|Сәлем|Жүктеп алу|Жүктеу|Аты|Email|Телефон|Құпия сөз|Хабарлама|Мекенжай|Қала|Ел|Күні|Бағасы|Барлығы|Себет|Қате|Сәтті|Табылмады|Құпиялылық саясаты|Бізге жазылыңыз|Жазылу|негізінде|Қадам|Қадамдар');
    site_add_core_pack($table, 'ky', 'Башкы бет|Биз жөнүндө|Байланыш|Кызматтар|Продукциялар|Галерея|Жаңылыктар|Кирүү|Катталуу|Чыгуу|Эсеп|Профиль|Жөндөөлөр|Башкаруу панели|Издөө|Жөнөтүү|Жолдоо|Сактоо|Жокко чыгаруу|Өчүрүү|Түзөтүү|Кошуу|Алып салуу|Көрүү|Чоо-жайы|Дагы|Артка|Кийинки|Улантуу|Ырастоо|Ооба|Жок|Жабуу|Меню|Тил|Кош келиңиз|Салам|Жүктөп алуу|Жүктөө|Аты|Email|Телефон|Сыр сөз|Билдирүү|Дарек|Шаар|Өлкө|Дата|Баасы|Бардыгы|Себет|Ката|Ийгилик|Табылбады|Купуялуулук саясаты|Бизди ээрчиңиз|Жазылуу|тарабынан|Кадам|Кадамдар');
    site_add_core_pack($table, 'tg', 'Саҳифаи асосӣ|Дар бораи мо|Тамос|Хизматрасонӣ|Маҳсулот|Галерея|Ахбор|Ворид шудан|Бақайдгирӣ|Баромадан|Ҳисоб|Профил|Танзимот|Панели идоракунӣ|Ҷустуҷӯ|Пешниҳод|Фиристодан|Захира кардан|Бекор кардан|Нест кардан|Таҳрир кардан|Илова кардан|Хориҷ кардан|Дидан|Тафсилот|Бисёр|Бозгашт|Оянда|идома додан|Тасдиқ кардан|Ҳа|Не|Пӯшидан|Меню|Забон|Хуш омадед|Салом|Зеркашӣ|Бор кардан|Ном|Почтаи электронӣ|Телефон|Парол|Паём|Суроға|Шаҳр|Кишвар|Сана|Нарх|Ҷамъ|Сабад|Хато|Муваффақият|Ёфт нашуд|Сиёсати махфият|Моро пайгирӣ кунед|Обуна шудан|тавассути|Қадам|Қадамҳо');
    site_add_core_pack($table, 'tk', 'Baş sahypa|Biz barada|Habarlaşyň|Hyzmatlar|Önümler|Galereýa|Habarlar|Giriş|Hasaba alyň|Çykyş|Hasap|Profil|Sazlamalar|Dolandyryş paneli|Gözleg|Tabşyryň|Iberiň|Saklaň|Ýatyryň|Pozuň|Redaktirläň|Goşuň|Aýyryň|Görüň|Jikme-jiklikler|Köp|Yza|Indiki|Dowam et|Tassyklaň|Hawa|Ýok|Ýapyň|Menýu|Dil|Hoş geldiňiz|Salam|Göçürip alyň|Ýükläň|Ady|E-poçta|Telefon|Parol|Habar|Salgy|Şäher|Ýurt|Sene|Baha|Jemi|Sebet|Ýalňyşlyk|Üstünlik|Tapylmady|Gizlinlik syýasaty|Bizi yzarlaň|Abuna boluň|tarapyndan|Ädim|Ädimler');
    site_add_core_pack($table, 'uz', 'Bosh sahifa|Biz haqimizda|Aloqa|Xizmatlar|Mahsulotlar|Galereya|Yangiliklar|Kirish|Ro‘yxatdan o‘tish|Chiqish|Hisob|Profil|Sozlamalar|Boshqaruv paneli|Qidiruv|Yuborish|Jo‘natish|Saqlash|Bekor qilish|O‘chirish|Tahrirlash|Qo‘shish|Olib tashlash|Ko‘rish|Tafsilotlar|Ko‘proq|Orqaga|Keyingi|Davom etish|Tasdiqlash|Ha|Yo‘q|Yopish|Menyu|Til|Xush kelibsiz|Assalomu alaykum|Yuklab olish|Yuklash|Ism|Email|Telefon|Parol|Xabar|Manzil|Shahar|Mamlakat|Sana|Narx|Jami|Savat|Xato|Muvaffaqiyat|Topilmadi|Maxfiylik siyosati|Bizni kuzating|Obuna bo‘lish|tomonidan|Qadam|Qadamlar');
    site_add_core_pack($table, 'hy', 'Գլխավոր|Մեր մասին|Կապ|Ծառայություններ|Ապրանքներ|Պատկերասրահ|Լուրեր|Մուտք|Գրանցում|Ելք|Հաշիվ|Պրոֆիլ|Կարգավորումներ|Վահանակ|Որոնում|Ուղարկել|Հաղորդել|Պահպանել|Չեղարկել|Ջնջել|Խմբագրել|Ավելացնել|Հեռացնել|Դիտել|Մանրամասներ|Ավելին|Հետ|Հաջորդ|Շարունակել|Հաստատել|Այո|Ոչ|Փակել|Մենյու|Լեզու|Բարի գալուստ|Բարև|Ներբեռնել|Վերբեռնել|Անուն|Էլ. փոստ|Հեռախոս|Գաղտնաբառ|Հաղորդագրություն|Հասցե|Քաղաք|Երկիր|Ամսաթիվ|Գին|Ընդամենը|Զամբյուղ|Սխալ|Հաջողություն|Չգտնվեց|Գաղտնիության քաղաքականություն|Հետևեք մեզ|Բաժանորդագրվել|աշխատեցվում է|Քայլ|Քայլեր');
    site_add_core_pack($table, 'az', 'Əsas səhifə|Haqqımızda|Əlaqə|Xidmətlər|Məhsullar|Qalereya|Xəbərlər|Giriş|Qeydiyyat|Çıxış|Hesab|Profil|Parametrlər|İdarə paneli|Axtarış|Göndər|Çatdır|Saxla|Ləğv et|Sil|Redaktə et|Əlavə et|Çıxar|Bax|Təfərrüatlar|Daha çox|Geri|Sonrakı|Davam et|Təsdiqlə|Bəli|Xeyr|Bağla|Menyu|Dil|Xoş gəlmisiniz|Salam|Endir|Yüklə|Ad|E-poçt|Telefon|Parol|Mesaj|Ünvan|Şəhər|Ölkə|Tarix|Qiymət|Cəmi|Səbət|Xəta|Uğur|Tapılmadı|Məxfilik siyasəti|Bizi izləyin|Abunə olun|tərəfindən|Addım|Addımlar');
    site_add_core_pack($table, 'ka', 'მთავარი|ჩვენზე|კონტაქტი|სერვისები|პროდუქტები|გალერეა|სიახლეები|შესვლა|რეგისტრაცია|გასვლა|ანგარიში|პროფილი|პარამეტრები|პანელი|ძიება|გაგზავნა|გადაცემა|შენახვა|გაუქმება|წაშლა|რედაქტირება|დამატება|ამოღება|ნახვა|დეტალები|მეტი|უკან|შემდეგი|გაგრძელება|დადასტურება|დიახ|არა|დახურვა|მენიუ|ენა|მოგესალმებით|გამარჯობა|ჩამოტვირთვა|ატვირთვა|სახელი|ელ. ფოსტა|ტელეფონი|პაროლი|შეტყობინება|მისამართი|ქალაქი|ქვეყანა|თარიღი|ფასი|სულ|კალათა|შეცდომა|წარმატება|არ მოიძებნა|კონფიდენციალურობის პოლიტიკა|მოგვყვეთ|გამოწერა|მუშაობს|ნაბიჯი|ნაბიჯები');
    site_add_core_pack($table, 'he', 'בית|אודות|צור קשר|שירותים|מוצרים|גלריה|חדשות|התחברות|הרשמה|התנתקות|חשבון|פרופיל|הגדרות|לוח בקרה|חיפוש|שליחה|שלח|שמור|ביטול|מחיקה|עריכה|הוספה|הסרה|צפייה|פרטים|עוד|חזרה|הבא|המשך|אישור|כן|לא|סגירה|תפריט|שפה|ברוך הבא|שלום|הורדה|העלאה|שם|אימייל|טלפון|סיסמה|הודעה|כתובת|עיר|מדינה|תאריך|מחיר|סה"כ|עגלה|שגיאה|הצלחה|לא נמצא|מדיניות פרטיות|עקבו אחרינו|הרשמה לניוזלטר|מופעל על ידי|שלב|שלבים');
    site_add_core_pack($table, 'ar', 'الرئيسية|من نحن|اتصل بنا|الخدمات|المنتجات|المعرض|الأخبار|تسجيل الدخول|التسجيل|تسجيل الخروج|الحساب|الملف الشخصي|الإعدادات|لوحة التحكم|البحث|إرسال|أرسل|حفظ|إلغاء|حذف|تعديل|إضافة|إزالة|عرض|التفاصيل|المزيد|رجوع|التالي|متابعة|تأكيد|نعم|لا|إغلاق|القائمة|اللغة|مرحبا بكم|مرحبا|تنزيل|رفع|الاسم|البريد الإلكتروني|الهاتف|كلمة المرور|رسالة|العنوان|المدينة|الدولة|التاريخ|السعر|الإجمالي|السلة|خطأ|نجاح|غير موجود|سياسة الخصوصية|تابعنا|اشترك|مدعوم من|خطوة|خطوات');
    site_add_core_pack($table, 'fa', 'خانه|درباره ما|تماس|خدمات|محصولات|گالری|اخبار|ورود|ثبت نام|خروج|حساب|نمایه|تنظیمات|داشبورد|جستجو|ارسال|بفرست|ذخیره|لغو|حذف|ویرایش|اضافه کردن|حذف کردن|مشاهده|جزئیات|بیشتر|بازگشت|بعدی|ادامه|تایید|بله|خیر|بستن|منو|زبان|خوش آمدید|سلام|دانلود|آپلود|نام|ایمیل|تلفن|رمز عبور|پیام|آدرس|شهر|کشور|تاریخ|قیمت|مجموع|سبد خرید|خطا|موفقیت|یافت نشد|سیاست حریم خصوصی|ما را دنبال کنید|مشترک شوید|ارائه شده توسط|گام|گام‌ها');
    site_add_core_pack($table, 'tr', 'Ana sayfa|Hakkımızda|İletişim|Hizmetler|Ürünler|Galeri|Haberler|Giriş yap|Kayıt ol|Çıkış yap|Hesap|Profil|Ayarlar|Kontrol paneli|Ara|Gönder|İlet|Kaydet|İptal|Sil|Düzenle|Ekle|Kaldır|Görüntüle|Detaylar|Daha fazla|Geri|Sonraki|Devam et|Onayla|Evet|Hayır|Kapat|Menü|Dil|Hoş geldiniz|Merhaba|İndir|Yükle|Ad|E-posta|Telefon|Şifre|Mesaj|Adres|Şehir|Ülke|Tarih|Fiyat|Toplam|Sepet|Hata|Başarı|Bulunamadı|Gizlilik politikası|Bizi takip edin|Abone ol|Tarafından destekleniyor|Adım|Adımlar');
    site_add_core_pack($table, 'hi', 'होम|हमारे बारे में|संपर्क|सेवाएँ|उत्पाद|गैलरी|समाचार|लॉगिन|पंजीकरण|लॉगआउट|खाता|प्रोफ़ाइल|सेटिंग्स|डैशबोर्ड|खोजें|जमा करें|भेजें|सहेजें|रद्द करें|हटाएँ|संपादित करें|जोड़ें|निकालें|देखें|विवरण|और|वापस|अगला|जारी रखें|पुष्टि करें|हाँ|नहीं|बंद करें|मेन्यू|भाषा|आपका स्वागत है|नमस्ते|डाउनलोड|अपलोड|नाम|ईमेल|फ़ोन|पासवर्ड|संदेश|पता|शहर|देश|तारीख|कीमत|कुल|कार्ट|त्रुटि|सफल|नहीं मिला|गोपनीयता नीति|हमें फ़ॉलो करें|सदस्यता लें|द्वारा संचालित|चरण|चरण');

}
