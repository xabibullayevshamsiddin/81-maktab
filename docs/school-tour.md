# 3D sayohat (`/maktab-3d`)

Maktab metrda, haqiqiy o‘lchamda yasalgan. Binolar joylashuvi va o‘lchami sun’iy yo‘ldosh suratidan o‘lchab olingan, tashqi ko‘rinish va xonalar bosh sahifadagi maktab videosiga (`home-hero.mp4`) qarab ishlangan. Videoda sinf xonasi yo‘q, shuning uchun sinf taxminiy.

- `resources/js/tour/layout.js`: o‘lchamlar, xonalar, kamera yuradigan yo‘l va menyudagi joylar.
- `tour/exterior.js`, `tour/interior.js`: hovli va binolar; xonalar.
- `tour/build.js`, `tour/materials.js`: devor, deraza, tom quruvchi; rang va naqshlar.
- `resources/js/school-tour.js`: yoritish, kun/shom/tun, parvoz, yurish, boshqaruv.
- `public/temp/img/tour/`: videodan kesib olingan devor rasmlari va ulashish rasmi.

O‘zgartirgandan keyin `npm run build:tour`; tayyor `public/temp/js/school-tour.js` ham Gitga kiritiladi, serverda Node kerak emas.

`/maktab-3d#gym` to‘g‘ridan-to‘g‘ri sport zaldan, `#yard-night` tungi hovlidan ochiladi. `?stats` qo‘shilsa, konsolda `document.querySelector('[data-tour]').stats()` tezlik ma’lumotini beradi.
