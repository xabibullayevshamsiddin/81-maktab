# Topilmalar

## Maktabning 3D sahnasi (2026-12-04)
- Eski maket aslida SVG edi; mobil CSS uni yashirgan va news-hero klassi o‘z animatsiyali fonini about sahifasiga ham qo‘llagan.
- Yangi sahna Three.js geometriyasidan chiziladi. U maktab mavzusidagi badiiy maket, haqiqiy bino o‘lchovlariga asoslangan arxitektura nusxasi emas.
- Ko‘p deraza/daraxtlar material bo‘yicha birlashtirildi; render 30 fps, DPR 1.75 bilan cheklangan. Tab yashirilganda yoki maket ko‘rinmay qolganda render to‘xtaydi.
- Bundle va PNG public/temp ichida saqlanadi, faqat about sahifasida yuklanadi; PHP-only hostingda runtime CDN yoki serverda Node talab qilinmaydi. Manbalar va build tartibi docs/about-campus.md da.
- WebGL bo‘lmasa poster, kontekst tiklansa yana 3D ishlashi brauzerda tasdiqlandi. 390px mobil va 820px kenglikda gorizontal toshish yo‘q; desktop light/dark konsolida xato/ogohlantirish yo‘q.

## Donat yangilanishi
- Dastlab checkout Telegramga yo‘naltirardi; endi maxfiy chek yuklash, ariza tarixi va admin qarori orqali ishlaydi.
- Donation tarixini saqlab, yangi donation_requests jadvali orqali admin qaroriga bog‘lash.
- Cheklar shifrlangan DB maydonida saqlanadi; public media diskiga tushmaydi (Vercel bilan ham mos).
- Chek yuklanishi bilan Gemini avtomatik tahlil qiladi; foydalanuvchi yoki admin sozlamasi uni o‘chirmaydi. AI natijasi muvaffaqiyatli tugamaguncha admin tasdiqlay yoki rad eta olmaydi. AI bank tushumini tasdiqlamaydi, grant bermaydi.
- Tasdiq tranzaksiyada, bir martalik; chek hash va tasdiqlangan bank operatsiyasi raqami takrorini cheklash.
- Yangi to‘lov pastroq tarif orqali yuqori tarifni arzon uzaytira olmaydi.
- Brauzerda alohida SQLite bazasi va sun’iy chek bilan to‘liq yuborish → tasdiqlash → donor muddati oqimi tekshirildi. 390px mobil hamda desktop light/dark ko‘rinishlari tekshirildi.
- 2026-12-02 jonli Gemini ikki urinishda HTTP 503 qaytardi; xato arizani yo‘qotmadi va qo‘lda tekshirishni to‘xtatmadi. 2026-12-03 xizmat tiklangach, sun’iy chek bilan jonli ekstraksiya brauzerda o‘tdi: 15000 UZS, TEST RECIPIENT, 1234, sana va reference to‘g‘ri o‘qildi, xavf 0/100 bo‘ldi. Ariza pending holatida qoldi. Nomuvofiqlik, 503, yaroqsiz vaqt va qayta urinishlar HTTP fake bilan ham testlangan.
- Umumiy 431 testdan 430 tasi dastlab o‘tdi. Bitta eski auth testi telefon usulida emailni majburiy deb kutardi; amaldagi telefon/email tanloviga moslashtirildi. Yakuniy maqsadli 19 test va 213 assertion o‘tdi (17 donat, 2 auth route).
- 2026-12-03 avtomatik AI oqimi: 20 test va 231 assertion o‘tdi. Brauzerda yangi chek foydalanuvchi yuklashi bilanoq jonli Gemini tahlili yakunlandi; admin ochganida natija tayyor edi. Sinovdagi oluvchi ismi farqi 15/100 xavf sifatida ko‘rsatildi, ariza pending qoldi. API xatosi chekni saqlaydi, ammo muvaffaqiyatli qayta tahlilgacha admin qarorini bloklaydi.

- Repozitoriy toza `main` branchida.
- Backend Laravel 10, frontend Blade, Tailwind 3 va Alpine.js; Vite kirish nuqtalari `resources/css/app.css` hamda `resources/js/app.js`.
- Faol web marshrutlari `RouteServiceProvider` orqali `routes/web/*.php` dan yuklanadi. `routes/web.php` mavjud emas.
- `public/temp` vaqtinchalik emas; asosiy CSS/JS va media shu yerda.
- `README.md` asosan Laravel standart matni; `PROJECT_OVERVIEW.md` loyiha haqida ma’lumot beradi.
- `app`, `resources`, `routes`, `public` bo‘ylab 510 fayl bor; 248 HTTP route, 47 controller, 47 model/trait, 133 migratsiya, 129 Blade view, 66 test fayli, 14 console command va 15 FormRequest ro‘yxatga olindi.
- Umumiy public maket `resources/views/components/layouts/main.blade.php` da, sahifalarning asosiy CSS/JS qismi `public/temp/css/style.css`, `site-refresh.css`, `mobile-public.css` hamda `public/temp/js/public-layout.js` da.
- Bosh sahifa o‘qituvchi kartasi `bio` va `bio_en` ni ishlatadi, lekin `HomeController::home()` o‘qituvchi query’sida ular tanlanmagan. Shu sabab tavsif ko‘rinmaydi.
- `app_asset_version` ga fayl mtime’ini qo‘shish ataylab kiritilgan commit ekan; eski testlar va izohlar faqat `APP_ASSET_VERSION` ni kutgani uchun bazaviy testlarda ikki assertion yiqilgan. Test va izohlar amaldagi xulqqa moslashtirildi.
- Umumiy maketda kontentga o‘tish havolasi yo‘q. Mobil menyu tugmasida `aria-expanded` bor, lekin navigatsiya uchun `aria-controls` yo‘q; faol nav havolalarida `aria-current` yo‘q.
- Footer telefon va email uchun qattiq yozilgan qiymatlar ishlatadi. Sayt sozlamalarida ijtimoiy havolalar topilmasa `#` havolalar chiqariladi.
- Lokal `.env` MySQL `127.0.1.17` ga bog‘langan; servis hozir ishlamayapti. Preview faqat alohida SQLite fayl bilan qilinadi.
- Izolyatsiyalangan `scratch/preview.sqlite` bazasida barcha migratsiyalar muvaffaqiyatli bajarildi. Desktop/mobil sahifa, mobil menyu va qidiruv oynasi brauzerda ishladi.
- Mehmonning birinchi kirishida 4 soniyalik xush kelibsiz oynasi `Xush kelibsiz, !` deb chiqadi va kontentni yopadi. Oyna auth foydalanuvchiga mo‘ljallangan bo‘lishi kerak.
- Inglizcha `public.layout.address` Yashnobod deydi, boshqa tillar va bosh sahifa Uchtepa deydi.
- Bosh sahifa pedagoglar kartasida `60%` oliy ma’lumotli deyiladi, yuqoridagi matnda esa 90 pedagogning barchasi oliy ma’lumotli deyiladi. Uch tarjimada 100% ga moslash kerak.
- Bosh sahifadagi ota-ona modalini yopish uchun JS `meta[name="csrf-token"]` ni qidiradi, lekin umumiy maketda bu meta yo‘q. Dismiss endpointida CSRF token yetishmaydi.
- Admin sozlamalarida `school_phone`, `school_email`, `school_address`, `social_*` kalitlari bor; public contact/footer esa ulardan foydalanmayapti.

## Kod xaritasi

- `routes/web/public.php`: maktab, yangiliklar, ustozlar, kurslar, taqvim, aloqa, qidiruv; `HomeController` va alohida public controllerlar.
- `routes/web/auth.php`: login, ro‘yxatdan o‘tish, Telegram tasdiqlash, parol tiklash; throttle qo‘yilgan.
- `routes/web/member.php`: profil, chat, imtihon, ota-ona bog‘lanishi; `auth`, `active`, `role` va `page.lock` middleware’lari.
- `routes/web/admin.php`: foydalanuvchi, kontent, imtihon, kurs va sozlamalar; rol bo‘yicha guruhlangan.
- `routes/web/ai.php`: autentifikatsiyalangan, throttle qilingan AI chat; `SiteAiController` va `app/Services/Ai`.
- `routes/web/telegram.php`: bot webhook; `TelegramWebhookController` URL siri bilan tekshiradi, xizmatlar `app/Services/Telegram*` da.
- `app/Console/Kernel.php`: sinf ko‘chirish, Telegram, donor muddati, zaxira va hisobot jadvallari.
- `app/Http/Kernel.php`: umumiy va web middleware zanjiri; canonical host, sessiya, locale, CSRF, sinf tanlash, tashriflar va zaxira.
- `SiteSetting` modeli 5 daqiqalik kesh bilan sozlamalarni beradi. Vite kirish nuqtalari `resources/css/app.css` va `resources/js/app.js`, public UI esa ko‘p hollarda `public/temp` aktivlarini bevosita oladi.

## Yakuniy topilmalar

- `site-refresh.css` da yopilmagan CSS qoidasi undan keyingi qoidalarni buzgan; tuzatildi. Barcha 16 CSS fayli parserdan o‘tdi.
- Mehmonning 4 soniyalik bo‘sh nomli welcome oynasi, ustoz bio query’si, eskirgan kontakt va `#` ijtimoiy havolalar, noto‘g‘ri tasodifiy hisoblagich tuzatildi. Asset versiyasi uchun ataylab kiritilgan production mtime xulqi saqlandi, testlar yangilandi.
- Tarjima ziddiyatlari, mobil banner va sarlavha, klaviatura fokusi, skip link, nav ARIA atributlari, CSRF meta tuzatildi.
- Yangilangan CSS uchun PWA kesh versiyasi oshirildi. Service worker endi serverning `private`, `no-store` va `no-cache` ko‘rsatmalariga amal qiladi; shaxsiylashtirilgan HTML offline keshga yozilmaydi. Reduced motion tanlanganda bosh sahifa videosi va parallax to‘xtaydi.

## Keyingi texnik qarz

- Offline rejim faqat server keshlashga ruxsat bergan sahifalar va statik aktivlarda ishlaydi. `private`/`no-store` javoblar tarmoqsiz paytda `offline.html` ga tushadi.
- Umumiy Blade maketi taxminan 2,5 ming qator, `public/temp/css/style.css` 16 mingdan ortiq qator. Inline JS/CSS va katta stylesheetlarni qismlarga ajratish keyingi ishlarni yengillashtiradi.
- Lokal MySQL servisi mavjud emas. UI izolyatsiyalangan SQLite preview bazasida tekshirildi; ishlab turgan MySQL ma’lumotlari bilan qo‘lda tekshiruv qilinmadi.
- Telefon fallbacki va ijtimoiy URLlar repozitoriyda avvaldan yozilgan qiymatlardan olindi; admin ularning amaldagi to‘g‘riligini tekshirishi kerak.

## Tekshiruv natijasi

- To‘liq PHPUnit: 369 test, 1014 assertion — hammasi o‘tdi. So‘nggi asset versiyasi test/izoh moslashuvidan keyin tegishli 17 test va 28 assertion alohida qayta o‘tdi.
- Blade view cache yaratildi; 16 CSS fayli parserdan, public JS fayllari `node --check` dan o‘tdi. Service worker kesh qoidasining to‘rtta holati Node VM da tekshirildi.
- Izolyatsiyalangan previewda desktop, 390px mobil va 820px planshet bosh sahifalari, kontakt sahifasi, mobil menyu, qidiruv va klaviatura skip link ko‘rildi. 820px da gorizontal toshib chiqish yo‘q.
- Ishlab turgan MySQL bazasi mavjud bo‘lmagani uchun haqiqiy ma’lumotlar bilan qo‘lda admin/member oqimlari tekshirilmadi.
