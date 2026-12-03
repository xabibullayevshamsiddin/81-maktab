# Chek orqali donat

Foydalanuvchi tarif va muddatni tanlaydi, saytdagi karta rekvizitlariga to‘laydi va JPG, PNG, WebP yoki PDF chek yuboradi. Chek saqlangach Gemini AI avtomatik tahlil qiladi; foydalanuvchi tekshiruvni o‘chira olmaydi. Ariza pending holatida qoladi. AI natijasi tayyor bo‘lgach admin bankdagi tushumni tekshiradi, summa, operatsiya raqami va Toshkent vaqtidagi to‘lov sanasini kiritadi. Tasdiqlash donor huquqini bir marta beradi; rad etish sababi foydalanuvchiga ko‘rinadi.

## Ishga tushirish

1. Odatdagi deploy bilan kodni chiqaring va **php artisan migrate --force** bajaring.
2. **php artisan optimize:clear** bilan eski route/config/view keshlarini yangilang. Deploy jarayoningiz ishlatsa, keyin config:cache, route:cache, view:cache ni bajaring.
3. Super admin sifatida /admin/donation-settings sahifasida karta raqami, karta egasi va bank nomini kiriting, **Chek orqali donat qabul qilish** ni yoqing. Rekvizitlar kodga yozilmagan; ular yo‘q bo‘lsa to‘lov formasi ochilmaydi.
4. Avtomatik AI tekshiruvi uchun server muhitida DONATION_RECEIPT_AI_KEY va DONATION_RECEIPT_AI_MODEL ni sozlang. Ular bo‘lmasa mavjud GEMINI_API_KEY va GEMINI_MODEL ishlatiladi. Model rasm/PDF va structured output qo‘llaydigan Gemini modeli bo‘lishi kerak. AI doim yoqilgan; alohida checkbox yo‘q. Kalit bo‘lmasa yangi to‘lov rekvizitlari ochilmaydi, oldin ochilgan haqiqiy shakldagi cheklar esa yo‘qotilmasdan qabul qilinadi.
5. /admin/donation-requests orqali arizalarni tekshiring. Buni admin va super_admin rollari bajaradi. O‘z arizasiga qaror berish taqiqlangan.

PHP upload_max_filesize kamida 5M, post_max_size undan katta bo‘lsin. Hostingning so‘rov hajmi limiti ham amal qiladi (masalan serverless platformalarda kichikroq bo‘lishi mumkin); config/donations.php dagi receipt_max_kb ni shu limitga moslang. Yuklash so‘rovi chekni bazada saqlagach, DB tranzaksiyasidan tashqarida AI tahlilini kutadi. AI so‘rovi 30 soniyagacha davom etishi mumkin; platforma request timeouti upload va tahlil uchun yetishi kerak. Navbat worker talab qilinmaydi.

## Ma’lumot va ruxsatlar

- donation_requests.receipt_content bazada Laravel encrypted cast orqali shifrlanadi. Fayl public diskka yoki ommaviy URLga yozilmaydi. AI ajratgan ma’lumot va bank reference ham shifrlanadi.
- APP_KEY ni saqlang va zaxiralang: uni almashtirish mavjud cheklar va tahlillarni o‘qib bo‘lmaydigan qilishi mumkin. Baza zaxiralari cheklar hamda moliyaviy ma’lumotlarni ham o‘z ichiga oladi; ularga kirish shu asosda cheklanishi kerak.
- Chekni faqat ariza egasi va admin ko‘radi. PDF yuklab olinadi; ilova sahifasi ichida bajarilmaydi. Chek/ariza javoblari private, no-store; service worker donat sahifalarini keshlamaydi.
- Bir foydalanuvchida bir vaqtda faqat bitta kutilayotgan ariza bo‘ladi. Aynan bir fayl SHA-256 orqali va tasdiqlangan bank operatsiyasi normallashtirilgan reference orqali takror ishlatilishdan himoyalanadi. Qirqilgan yoki o‘zgartirilgan nusxani faqat fayl xeshi bilan aniqlash mumkin emas; bank tekshiruvi shuning uchun majburiy.
- To‘lov narxi, oluvchi va muddat foydalanuvchiga bog‘langan shifrlangan shaklda 24 soat saqlanadi. Shu orada admin narx yoki kartani o‘zgartirsa, yuborilgan ariza foydalanuvchi ko‘rgan rekvizitlar bilan tekshiriladi. Yangi to‘lovlar o‘chirilganda oldin ochilgan haqiqiy shakldagi cheklar hali ham qabul qilinadi.
- Tasdiqlash user va ariza qatorlarini tranzaksiya ichida qulflaydi. Takror bosish ikkinchi donor to‘lovini yaratmaydi. Shu tarifni yangilash qolgan muddatga qo‘shiladi; yuqori tarif yangi muddatni tasdiqlangan kundan boshlaydi. Faol yuqori tarifni arzonroq tarif bilan uzaytirib bo‘lmaydi.
- Eski aktivatsiya yaratish va ishlatish yo‘llari olib tashlangan. Eski GET havolalar yangi sahifaga yo‘naltiradi. Tarixiy activation_keys va donations yozuvlari o‘chirilmaydi.

## AI qanday ishlaydi

Yuklash shaklida chek Google Gemini orqali avtomatik tahlil qilinishi ochiq yozilgan. Foydalanuvchi AI tekshiruvini tanlamaydi. Yuklash POST so‘rovi saqlangan chekni avtomatik tahlil qiladi. Eski ai_consent/ai_consented_at ustunlari tarix uchun saqlangan, yangi oqim ularga bog‘liq emas va ularni majburan true qilib yozmaydi. Eski donation_receipt_ai_enabled sozlamasi ham tekshiruvni o‘chirmaydi.

Admin tasdiqlash va rad etish amallari faqat ai_status=completed va tahlil natijasi mavjud bo‘lganda ishlaydi. Cheklov sahifada ham, tranzaksiyadagi server tekshiruvida ham bor; to‘g‘ridan-to‘g‘ri POST bilan chetlab o‘tib bo‘lmaydi. Avvalgi tahlilsiz arizalar uchun admin **Qayta tahlil qilish** orqali natija oladi, undan keyin qaror beradi.

AI chekda yozilgan summa, valyuta, oluvchi ismi, karta oxirgi 4 raqami, vaqt, operatsiya raqami va holatini ajratadi. Chek ichidagi buyruqlar ishonchsiz kirish sifatida ko‘riladi; javob qat’iy schema va server validatsiyasidan o‘tadi. Xom AI javobi va chek API loglariga yozilmaydi.

**Tekshiruv xavfi** qoidalarga asoslangan 0–100 ball: summa/karta farqi, eski yoki kelajakdagi sana, muvaffaqiyatsiz holat, o‘qilmagan maydonlar va takroriy reference baholanadi. Bu kalibrlangan firibgarlik ehtimoli, bank tasdig‘i yoki chek haqiqiyligi kafolati emas. AI haqiqiy karta egasini bankdan topa olmaydi. Hech qanday AI natijasi avtomatik donor huquqini bermaydi.

API xatosi, vaqt tugashi yoki yaroqsiz JSON bo‘lsa ariza pending holatida qoladi, AI holati failed bo‘ladi va xavf balli ko‘rsatilmaydi. Chek qayta yuklanishi yoki yana to‘lov qilinishi shart emas. Admin **Qayta tahlil qilish** tugmasi bilan urinadi; tahlil muvaffaqiyatli tugamaguncha qaror berish yopiq.

Xatolar logda donation.receipt_analysis_failed nomi bilan faqat ariza IDsi, xato turi va HTTP kodi orqali qayd etiladi. API kaliti, chek va tashqi xizmat javobining mazmuni logga yozilmaydi. 503 bo‘lsa keyin qayta urinib ko‘ring; 401/403 bo‘lsa serverdagi kalit va ruxsatlarni tekshiring. Xizmat tiklanmaguncha ariza saqlanadi va qaror kutadi.

API shartnomasi: [Gemini generateContent](https://aistudio.google.com/api-reference/generate-content), [structured output](https://aistudio.google.com/docs/structured-output).

## Tekshirish

**php vendor/bin/phpunit tests/Feature/DonationReceiptTest.php**

Testlar haqiqiy bank yoki AI xizmatiga ulanmaydi; Gemini javoblari test uchun beriladi. Ruxsatlar, maxfiylik, narxni o‘zgartirish, fayl turi/hajmi, bir chekni qayta yuborish, bank reference dublikati, takroriy tasdiqlash, tarif muddatlari, avtomatik AI, xato/qayta urinish, AI tugamasdan qaror berishni bloklash va eski kalit yo‘llari tekshiriladi.

2026-12-02 dastlabki versiyada: 17 donat testi (175 assertion) o‘tdi. Brauzerda sun’iy chek bilan yuborish, admin tasdiqlashi, donor muddati va mobil/light/dark ko‘rinish tekshirildi. Bu versiyadagi AI xatosida qo‘lda tasdiqlash imkoniyati yangi majburiy AI oqimida olib tashlangan.

2026-12-03: jonli Gemini bilan yangi sun’iy chek tahlili muvaffaqiyatli yakunlandi. Admin panelida 15 000 UZS, oluvchi, karta oxirgi 4 raqami, to‘lov sanasi va operatsiya raqami to‘g‘ri ko‘rindi; mos maydonlar uchun xavf 0/100 chiqdi. AI natijasidan keyin ariza pending holatida qoldi. Barcha sinov ma’lumotlari faqat alohida lokal SQLite bazasida; haqiqiy bank to‘lovi bajarilmadi.

2026-12-03 avtomatik AI oqimi yakuniy tekshiruvi: **20 test, 231 assertion o‘tdi**. Brauzerda yana bir yangi sun’iy chek yuklandi; checkbox yoki admin tahlil tugmasisiz Gemini taxminan 17 soniyada natija berdi. Admin arizani ochganida tahlil tayyor edi. Sinov rekvizitidagi oluvchi nomi bilan chekdagi nom farqi 15/100 xavf sifatida izohlandi. Ariza pending holatida qoldi; AI o‘zi tasdiqlamadi. AI xatosida chek saqlanishi, muvaffaqiyatli qayta tahlilgacha tasdiqlash/rad etish bloklanishi va to‘g‘ridan-to‘g‘ri POST orqali cheklovni chetlab bo‘lmasligi testlarda tasdiqlandi. Blade view cache ham muvaffaqiyatli yaratildi.
