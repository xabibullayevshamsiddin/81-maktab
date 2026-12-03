# 81-maktab saytini yaxshilash

## Avtomatik AI tekshiruvi (2026-12-03)
- Foydalanuvchi tanlovini olib tashlash, yuklashda tahlil va serverda qaror cheklovi: complete.
- API xatosi, to‘g‘ridan-to‘g‘ri POST, UI va jonli upload testi: complete.

## Donatni chek orqali tasdiqlash (2026-12-02)
- Audit va arxitektura: complete.
- Ariza, maxfiy chek, admin qarori va donor huquqlari: complete.
- Gemini tahlili va izohli xavf ko‘rsatkichlari: complete.
- Foydalanuvchi/admin UI va eski kalit yo‘llarini yopish: complete.
- Ruxsatlar, takroriy to‘lov, xato holatlari va brauzer tekshiruvi: complete.

## Next Step
Avtomatik AI oqimi tayyor va tekshirilgan. Git push va serverga chiqarishni foydalanuvchi o‘zi bajaradi.

## Maqsad
Mavjud sayt kodini va asosiy foydalanuvchi oqimlarini tekshirish, aniq topilgan muammolarni tuzatish, dizayn va foydalanish qulayligini yaxshilash hamda testlar bilan tasdiqlash.

## Bosqichlar
1. **Kod va ishga tushirish auditi** — complete
2. **Bosh sahifa va umumiy maket auditi** — complete
3. **Aniqlangan ustuvor muammolarni tuzatish** — complete
4. **Test va yakuniy tekshiruv** — complete

## Qarorlar
- Mavjud Laravel/Blade/Tailwind tuzilmasini saqlash.
- Faol marshrutlar `routes/web/` dan yuklanadi; `public/temp` asosiy aktivlarni saqlaydi.
- O‘zgarishlarni aniq dalilga asoslanib, ko‘rib chiqishga qulay hajmda qilish.

## Xatolar
| Xato | Urinish | Yechim |
| --- | --- | --- |
| `update_running_summary` kiritilgan labelni rad etdi | 2 | Ikki qisqa sarlavha bilan qayta chaqirildi, qabul qilindi |
| `resources/views/layouts` topilmadi | 1 | Maket `resources/views/components/layouts/main.blade.php` da topildi |
| Lokal sahifa MySQL ulanish xatosini berdi | 1 | Vizual audit uchun alohida SQLite preview bazasi tayyorlandi |
| `rg` PowerShell qo‘shtirnoq/glob xatosi | 2 | Keyingi qidiruvlarda oddiy single-quote va `-g` ishlatish |
| Preview SQLite faylini o‘chirish bloklandi | 2 | Avtomatik siyosat o‘chirishni rad etdi; fayl Git ignore ichida qoldi |

## Natija
Audit `findings.md` da. Aniqlangan public sahifa va PWA muammolari tuzatildi; to‘liq PHPUnit to‘plami va maqsadli yakuniy tekshiruvlar o‘tdi.

## Light rejim matn ranglari (2026-12-02)

- Public ichki sahifalarning hero va asosiy bo‘lim matn ranglari solishtirildi.
- `about-hero-text` oq matni light rejimdagi och fonda qolib ketgani topildi; boshqa hero va kontent matnlari bilan bir palitraga keltirildi.
- CSS parser va `git diff --check` o‘tdi. Chrome brauzer ulanishi joriy URLni aniqlay olmagani uchun vizual tekshiruv shu turn’da to‘xtadi.
