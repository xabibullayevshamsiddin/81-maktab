# About sahifasidagi 3D maket

Maket 81-IDUM mavzusidagi badiiy talqin: o‘quv binosi, hovli, daraxtlar, basketbol maydonchasi va O‘zbekiston bayrog‘i. Bu haqiqiy bino o‘lchovlaridan tayyorlangan arxitektura modeli emas. Maktab statistikasi va boshqa sahifa ma’lumotlari tarjima fayllaridan olinadi.

## Tahrirlash

- `resources/js/campus-model.js`: geometriya, materiallar, yozuvlar va bayroq.
- `resources/js/about-campus.js`: kamera, boshqaruv, yoritish, animatsiya va fallback.
- `resources/views/components/school-campus.blade.php`: semantik HTML va tarjima qilingan boshqaruvlar.
- `public/temp/css/about-campus.css`: about hero, ranglar, mobil joylashuv va fokus.
- `resources/lang/{uz,en,ru}/public.php`: `about.campus_*` matnlari.

## Yig‘ish

Bog‘liqliklar `npm ci` bilan o‘rnatiladi. Maket manbasi o‘zgarganda:

```sh
npm run build:campus
```

Oddiy `npm run build` ham shu bosqichni bajaradi. Vite `public/temp/js/about-campus.js` ni yaratadi; `scripts/build-campus-poster.mjs` xuddi shu geometriyadan 960×800 PNG tayyorlaydi va Three.js MIT litsenziyasini nusxalaydi. Poster yaratish uchun brauzer, WebGL yoki tashqi xizmat kerak emas.

Quyidagi tayyor fayllar manbalar bilan birga Gitga kiritiladi:

- `public/temp/js/about-campus.js`
- `public/temp/js/about-campus.LICENSE.txt`
- `public/temp/img/about-campus.png`

Blade fayllarni versiya parametri bilan faqat `/about` sahifasiga ulaydi. PHP hosting tayyor aktivlarni xizmat qiladi; serverda Node yoki runtime CDN talab qilinmaydi.

## Xulq va tekshiruv

- Chap/o‘ng tugmalar yoki gorizontal surish kamerani aylantiradi; Home boshlang‘ich burchakni qaytaradi. Aylantirish avtomatik harakatni pauza qiladi; play uni davom ettiradi.
- `prefers-reduced-motion` yoqilganida sahna pauzada boshlanadi. Yashirin tab va ko‘rinmayotgan sahna render qilinmaydi; faol render 30 fps, DPR ko‘pi bilan 1.75.
- JavaScript/WebGL tayyor bo‘lguncha PNG ko‘rinadi. WebGL konteksti yo‘qolsa poster qaytadi; tiklansa interaktiv sahna yana ochiladi. Boshqaruvlar faqat 3D tayyor bo‘lganda ko‘rsatiladi.
- 2026-12-04: desktop light/dark, 390px mobil, 820px kenglik, boshqaruvlar, kamaytirilgan harakat, WebGL yo‘qligi va kontekstni tiklash lokal brauzerda tekshirildi.
- Tegishli mavjud PHPUnit to‘plami: `HomePageTest|PublicPagesTest|SeoMetaTest|LocalizationTest`, 50 test / 167 assertion muvaffaqiyatli.
