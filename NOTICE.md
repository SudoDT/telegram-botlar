# 📢 NOTICE — Muhim ogohlantirishlar

> Bu fayl `LICENSE` va `README.md` ga **qo'shimcha**. Uchala faylni birga o'qing.

---

## 1. 🚫 LITSENZIYA YO'Q — ASOSIY HAQIQAT

```
╔══════════════════════════════════════════════════════════════════════╗
║                                                                      ║
║   BU REPOZITORIY LITSENZIYAGA EGA EMAS                               ║
║   THIS REPOSITORY IS NOT LICENSED                                    ║
║                                                                      ║
║   Barcha huquqlar saqlab qolingan / ALL RIGHTS RESERVED              ║
║                                                                      ║
║   Repo egasi kodning muallifi EMAS                                   ║
║   The maintainer is NOT the author of the code                       ║
║                                                                      ║
╚══════════════════════════════════════════════════════════════════════╝
```

**Bu nima degani:**

- Har bir fayl **o'z muallifiga** tegishli
- Fayllarning **manbasi noma'lum** (uchinchi shaxs arxividan olingan)
- **Hech kim** bu kodni tijoriy ishlatishga, qayta tarqatishga yoki o'z nomi bilan nashr etishga haqli emas
- Repo egasi bu huquqlarni **bera olmaydi** — chunki u huquq egasi emas
- Kimdir bu kodni ishlatmoqchi bo'lsa — **asl muallifni topishi** kerak

---

## 2. 🔴 XAVFSIZLIK — JUDA MUHIM

### Kod tekshirilmagan

Bu 134 fayl **hech qanday xavfsizlik auditi**dan o'tmagan. Kod:

- **Eski uslubda** yozilgan (PHP 5.x / 7.x davri)
- **xavfli funksiyalar** ishlatishi mumkin (`extract`, `eval`, `base64_decode`)
- **SQL injection** ga ochiq bo'lishi mumkin (string concatenation)
- **Command injection** xavfi bor (`exec`, `system`, `shell_exec`)
- **Fayl yuklash** validatsiyasi zaif bo'lishi mumkin
- **Backdoor** yoki qasddan qoldirilgan zaiflik bo'lishi mumkin

### Tokenlar — tozalangan ✅

Ommaviy nashrdan oldin **6 ta faylda** topilgan real maxfiy ma'lumotlar almashtirildi:

| Fayl | Topilgan | Almashtirildi |
|---|---|---|
| `ChatGPTBot.php` | Google API kaliti | `PASTE_YOUR_GOOGLE_API_KEY_HERE` |
| `ReaksiyaBot.php` | Telegram bot tokeni | `PASTE_YOUR_BOT_TOKEN_HERE` |
| `TxtFileBot.php` | Telegram bot tokeni | `PASTE_YOUR_BOT_TOKEN_HERE` |
| `Vazifa Bot.php` | Telegram bot tokeni | `PASTE_YOUR_BOT_TOKEN_HERE` |
| `YouTubeVideo.php` | YouTube API kaliti | `PASTE_YOUR_GOOGLE_API_KEY_HERE` |
| `Tg Premium Bot.php` | Telegram bot tokeni | `PASTE_YOUR_BOT_TOKEN_HERE` |

**Tekshirildi:** barcha 134 fayl + 9 ta ZIP ichidagi barcha fayllar. Qolgan maxfiy ma'lumot: **0**.

### 🔴 Agar siz tokenni topsangiz

Agar biror faylda **haqiqiy ishlaydigan token** topsangiz (bizning tekshiruvimiz o'tkazib yuborgan):

1. **Ishlatmang** — bu boshqa odamning tokeni
2. **Murojaat qiling** — GitHub orqali, biz 72 soatda o'chiramiz
3. Token egasi bo'lsangiz — **darhol o'chiring**: https://t.me/BotFather → `/revoke`

---

## 3. ⚖️ HUQUQIY MAS'ULIYAT

### Foydalanuvchi javobgar

Bu repodan foydalanadigan **har bir shaxs** quyidagilar uchun **to'liq javobgar**:

- Kodning qonuniyligi
- Kodning xavfsizligi
- Kod ishlatilishidan kelib chiqadigan har qanday zarar
- Uchinchi tomon huquqlarining buzilishi
- Ma'lumotlar yo'qolishi yoki o'g'irlanishi
- Moliyaviy yo'qotishlar

**Repo egasi hech qanday javobgarlikni o'z zimmasiga olmaydi.**

### Misol stsenariylar

| Stsenariy | Kim javobgar |
|---|---|
| Botni production'ga qo'ydingiz, hack bo'ldi | **Siz** |
| To'lov botida pul yo'qoldi | **Siz** |
| Foydalanuvchi ma'lumotlari o'g'irlandi | **Siz** |
| Kodni sotdingiz, muallif shikoyat qildi | **Siz** |
| Kod orqali qonun buzildi | **Siz** |

---

## 4. 🎯 NIMA UCHUN BU REPO MAVJUD?

Bu arxiv **uch maqsad** uchun:

### 1. Ta'lim (asosiy maqsad)

O'zbek tilida yozilgan, mahalliy bozorga mo'ljallangan Telegram botlar kodini o'rganish imkoniyati. Har bir pattern, har bir yondashuv — o'rganish materiali.

### 2. Tadqiqot

Akademik va texnik tadqiqot uchun: bot arxitekturasi, to'lov integratsiyasi pattern'lari, FSM dizayni, xavfsizlik muammolari.

### 3. Tarixiy arxiv

2020–2025 yillar oralig'ida O'zbek Telegram-bot ekosistemasi qanday rivojlanganini ko'rsatuvchi hujjat.

### Nima uchun EMAS

- ❌ **Ishlatish uchun emas** — kod tekshirilmagan
- ❌ **Sotish uchun emas** — litsenziya taqiqlaydi
- ❌ **Qayta nashr uchun emas** — plagiat
- ❌ **"Tayyor yechim" sifatida emas** — faqat namuna

---

## 5. 📋 TEXNIK ESLATMALAR

### PHP versiyasi

Kod asosan **PHP 5.6 – 7.4** davrida yozilgan. PHP 8+ da ba'zi fayllar ishlamasligi mumkin (`create_function()`, dinamik xossalar).

### Bog'liqliklar

Har bir bot o'z bog'liqliklariga ega. Umumiy:

```
- cURL     (Telegram API uchun)
- MySQL    yoki SQLite
- GD       yoki Imagick (rasm uchun)
- ffmpeg   (video uchun, ba'zilarda)
```

`composer.json` **yo'q** — bog'liqliklar qo'lda boshqariladi.

### Fayl tuzilmasi

Barcha fayllar **bitta papkada** (flat structure). Har bir fayl — mustaqil bot, global `include`/`require` yo'q.

### State (holat) boshqaruvi

Ko'p botlar **fayl-asosidagi** state ishlatadi:

```php
file_put_contents("steps/$user_id.txt", $step);
```

Bu **production uchun mos emas** — race condition va tozalash muammosi bor. O'rganish uchun yaxshi namuna, ishlatish uchun emas.

---

## 6. 🛡️ TAVSIYA ETILGAN FOYDALANISH USULI

### ❌ Noto'g'ri

```
1. Reponi yuklab oldingiz
2. Tokenni qo'ydingiz
3. Serverga joyladingiz
4. Ishga tushirdingiz
```

**Bu xavfli va litsenziyani buzadi.**

### ✅ To'g'ri

```
1. Reponi yuklab oldingiz
2. Kerakli faylni o'qidingiz
3. Arxitekturani tushundingiz
4. Pattern'ni o'zingizga moslashtirdingiz
5. O'Z kodingizni noldan yozdingiz
6. Xavfsizlikni ta'minladingiz
7. Test qildingiz
8. Ishlatdingiz
```

---

## 7. 📞 BOG'LANISH

| Sabab | Qanday |
|---|---|
| Huquq egasi sifatida o'chirish | https://github.com/SudoDT |
| Xavfsizlik muammosi | https://github.com/SudoDT |
| Litsenziya savoli | https://github.com/SudoDT |
| Texnik savol | **Javob berilmaydi** (read-only arxiv) |

---

<div align="center">

**Bu faylni o'qiganingiz uchun rahmat.**

**Endi [`LICENSE`](./LICENSE) ni ham o'qing — bu majburiy.**

</div>
