# 3D sayohat (`/maktab-3d`)

Maktab metrda, haqiqiy o‘lchamda yasalgan. Binolar joylashuvi va o‘lchami sun’iy yo‘ldosh suratidan o‘lchab olingan, tashqi ko‘rinish, foye, oshxona va sport zal bosh sahifadagi maktab videosiga (`home-hero.mp4`) qarab ishlangan. Faollar zali (ta’mirdan keyingi holati), sinflar, 1-qavat yo‘lagi, zinapoya va ko‘cha darvozasi maktab Telegram kanalidagi 2026-yil rasmlaridan olingan. Taxminiy qismlar: xonalarning yo‘lak bo‘ylab tartibi, eshiklardagi sinf nomlari, devordagi e’lonlar matni.

- `resources/js/tour/layout.js`: o‘lchamlar, xonalar, kamera yuradigan yo‘l va menyudagi joylar.
- `tour/exterior.js`: hovli, binolar, kirish va ko‘cha darvozasi.
- `tour/interior.js`: devorlar, foye, oshxona; `tour/hall.js`: faollar zali; `tour/gym.js`: sport zal; `tour/school.js`: yo‘lak, zinapoyalar, sinflar; `tour/fittings.js`: eshiklar va e’lon taxtalari.
- `tour/town.js`, `tour/nature.js`: atrofdagi mahalla; daraxt, buta va o‘t.
- `tour/build.js`, `tour/materials.js`: devor, deraza, tom quruvchi; rang va naqshlar.
- `resources/js/school-tour.js`: yoritish, kun/shom/tun, parvoz, yurish, boshqaruv.
- `public/temp/img/tour/`: videodan kesib olingan devor rasmlari (`mural`, `eco`, `board`), osmon (`sky-*`), daraxtlar (`tree-*`, `bush`), yuza to‘qimalari (`*-n` bo‘rtma xaritasi) va ulashish rasmi.

Osmon, daraxt va to‘qimalar Poly Haven’dan (CC0, muallifni ko‘rsatish shart emas). Asl fayllar kompyuterda: `D:/GameTools/polyhaven-campus`. Daraxtlar Blender’da 8 tomondan ikki balandlikda suratga olingan, sahnada kameraga qarab turadigan karta sifatida chiziladi: 8 ustun, yuqori qator past burchak, pastki qator baland burchak.

O‘zgartirgandan keyin `npm run build:tour`; tayyor `public/temp/js/school-tour.js` ham Gitga kiritiladi, serverda Node kerak emas.

`/maktab-3d#gym` to‘g‘ridan-to‘g‘ri sport zaldan, `#yard-night` tungi hovlidan ochiladi. `?stats` qo‘shilsa, konsolda `document.querySelector('[data-tour]').stats()` tezlik ma’lumotini beradi.
