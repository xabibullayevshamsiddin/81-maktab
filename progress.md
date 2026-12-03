# Jarayon

## Majburiy avtomatik AI (2026-12-03)
- Foydalanuvchi so‘roviga ko‘ra AI tanlovi va adminning AI yoqish/o‘chirish sozlamasi olib tashlandi. Checkout’da Google Gemini orqali avtomatik tahlil haqida izoh bor.
- Upload chekni avval bazaga saqlaydi, keyin tranzaksiyadan tashqarida AI tahlil qiladi. AI xatosida chek yo‘qolmaydi.
- AI tugamaguncha tasdiqlash va rad etish UI hamda serverda yopiq. Qayta tahlil tugagach yakuniy bank tekshiruvi admin zimmasida qoladi.
- Avvalgi ai_consent ma’lumotlari tarix uchun saqlanadi; yangi oqim ularni so‘ramaydi va rozilik qaydini sun’iy o‘zgartirmaydi.
- Yakuniy DonationReceiptTest: 20 test, 231 assertion muvaffaqiyatli. Donat muddati va donor huquqlarining yana 21 testi oldingi qo‘shma ishga tushirishda o‘tdi. Blade view cache va git diff --check ham o‘tdi.
- Brauzerda yangi sun’iy chek yuklanganda AI hech qanday checkbox yoki admin tahlil tugmasisiz taxminan 17 soniyada yakunlandi. Admin sahifasida summa, oluvchi, karta oxirgi raqamlari, vaqt va reference tayyor turdi; sinovdagi oluvchi ismi farqi xavfga 15/100 ball qo‘shdi. Ariza pending holatida qoldi. Faqat lokal SQLite va sun’iy chek ishlatildi; haqiqiy to‘lov hamda push/deploy bajarilmadi.

## Donat qayta ishlanishi
- Toza ishchi daraxtdan boshlandi. Mavjud donor huquqlari, narxlar va kalit yo‘llari o‘rganildi.
- Gemini rasm/PDF va JSON schema rasmiy hujjatlari tekshirildi.
- Yangi donation_requests migratsiyasi, shifrlangan chek saqlash, narx/oluvchi nusxasi, admin ko‘rib chiqishi va bir martalik donor huquqi tayyorlandi.
- Aktivatsiya yaratish/ishlatish controllerlari va ko‘rinishlari olib tashlandi; eski GET havolalar yangi oqimga yo‘naltirildi. Uch tildagi eskirgan Telegram/kod matnlari tozalandi.
- Dastlabki versiyada AI foydalanuvchining ixtiyoriy roziligidan keyin admin so‘rovi bilan ishlagan; 2026-12-03 dagi so‘rov bilan bu avtomatik majburiy tekshiruvga almashtirildi. Chek maydonlari va izohli 0–100 xavf ko‘rsatkichi bor; AI hech qachon o‘zi to‘lovni tasdiqlamaydi.
- Brauzerda sun’iy chek yuborildi, admin tasdiqladi, foydalanuvchi donor muddati ochilganini ko‘rdi. Muddat tanlash narxni o‘zgartirishi, light/dark va 390px mobil ko‘rinish tekshirildi. Faqat izolyatsiyalangan sinov bazasi ishlatildi.
- Jonli Gemini ikki marta HTTP 503 qaytardi. Maxfiy ma’lumotsiz diagnostika qo‘shildi; qo‘lda tasdiqlash muvaffaqiyatli ishladi. Tashqi xizmat muvaffaqiyatli javobini bu muhitda ko‘rsatib bo‘lmadi.
- Donat testlari: 17 passed / 175 assertions. Yakuniy donat + auth route tekshiruvi: 19 passed / 213 assertions. Dastlabki umumiy 431 testdagi yagona eski auth assertioni tuzatilib qayta tekshirildi; to‘liq to‘plam qayta ishga tushirilmadi.
- Blade view cache, CSS parser, JS va PHP sintaksisi, git diff --check o‘tdi. Ishga tushirish tartibi docs/donation-receipts.md da. Push/deploy bajarilmadi.
- 2026-12-03 davomida Gemini ulanishi HTTP 200 qaytardi. Alohida SQLite bazasida yangi sun’iy chek yaratilib, haqiqiy admin UI orqali Gemini tahlili bajarildi: summa, oluvchi, karta oxirgi 4 raqami, sana, reference to‘g‘ri; xavf 0/100, status pending. Jonli AI javobi ham tasdiqlandi. Lokal 8009 preview’da AI natijasi ko‘rish uchun ochiq qoldirildi.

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
