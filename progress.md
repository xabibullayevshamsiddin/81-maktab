# Jarayon

## Donat qayta ishlanishi
- Toza ishchi daraxtdan boshlandi. Mavjud donor huquqlari, narxlar va kalit yo‘llari o‘rganildi.
- Gemini rasm/PDF va JSON schema rasmiy hujjatlari tekshirildi.

## 2026-12-02
- Loyiha ro‘yxati, texnologiyalar, marshrut tuzilmasi va ishchi daraxt holati ko‘rildi.
- `redesign-existing-projects` va `planning-with-files` ko‘rsatmalari o‘qildi.
- Hozirgi bosqich: kod va ishga tushirish auditi.
- Bazaviy `php artisan test` ishga tushirildi; dastlabki ikki xato asset versiyasi testlarida, qolgan testlar davom etmoqda.
- Lokal HTTP ishga tushdi, ammo MySQL servis mavjud emasligi sabab sahifa chizilmadi; server to‘xtatildi.
- Kod auditi yakunlandi; umumiy maket va bosh sahifa auditi davom etmoqda.
- SQLite preview bazasi yaratilib migratsiya qilindi; `.env` va MySQL ma’lumotlari o‘zgarmadi.
- Brauzerda desktop, 390px mobil, mobil menyu va qidiruv ko‘rildi. Bosh sahifa va maket auditi yakunlandi.
- Tuzatish bosqichi boshlandi.
- Bazaviy to‘liq test natijasi: 365 ta o‘tdi, 2 ta aktiv versiyasi testi yiqildi (1005 assertion, 373 soniya).
- Controller, helper, tarjimalar, bosh sahifa, kontakt va umumiy maketga maqsadli tuzatishlar kiritildi.
- `site-refresh.css` dagi yopilmagan qoida tuzatildi; barcha public CSS parserdan, JS fayllar sintaksis tekshiruvidan o‘tdi.
- Desktop, 390px mobil va 820px planshet preview tekshirildi; planshetda gorizontal toshib chiqish yo‘q.
- PWA `private`/`no-store`/`no-cache` javoblarni keshlamasligi uchun tuzatildi; 4 holatli Node tekshiruvi o‘tdi.
- Maqsadli PHPUnit testlari: 34 ta (helper va bosh sahifa) hamda 25 ta (public/locale/teacher) o‘tdi; Blade view cache muvaffaqiyatli yaratildi.
- Yakuniy to‘liq PHPUnit to‘plami ishga tushirildi.
- Shu paytda boshqa ish jarayoni tablet CSS o‘zgarishlarini commit qilgani ko‘rildi; mavjud commit saqlandi. Avvalgi asset versiyasi commitidagi mtime niyatiga mos ravishda helper xulqi saqlanib, test/izohlar yangilandi.
- To‘liq PHPUnit natijasi: 369 passed, 1014 assertions, 347.56 soniya. Aktiv versiyasi testlari qayta ishga tushirildi: 17 passed, 28 assertions.
- `node --check public/sw.js`, `php artisan view:cache` va `git diff --check` muvaffaqiyatli; diff check faqat CRLF ogohlantirishini berdi.
- Preview server to‘xtatildi. Izolyatsiyalangan `scratch/preview.sqlite` faylini o‘chirish avtomatik siyosat tomonidan bloklandi; 647168 baytli fayl Git ignore ichida qoldi.
- Yangi so‘rov: light rejimda public sahifalarning hero, bo‘lim sarlavhasi va asosiy tavsif ranglari `public/temp/css/light-mode-fixes.css` da birxillashtirildi. CSS parser o‘tdi. Chrome UI ulanishi URLni aniqlay olmadi, shuning uchun browser screenshot bilan yakuniy tasdiq bajarilmadi.
