<div align="center">

<img src="https://img.shields.io/badge/TELEGRAM-BOTLAR-2CA5E0?style=for-the-badge&logo=telegram&logoColor=white" alt="Telegram Botlar" height="44" />

# 🤖 TELEGRAM BOTLAR — KOD ARXIVI

### 134 Production-Grade Telegram Bot Source Files

[![Files](https://img.shields.io/badge/Files-134-2EA043?style=flat-square)](./)
[![Bots](https://img.shields.io/badge/Bots-130%2B-2CA5E0?style=flat-square)](./)
[![Size](https://img.shields.io/badge/Size-~8.3%20MB-F5A623?style=flat-square)](./)
[![PHP](https://img.shields.io/badge/PHP-95%25-777BB4?style=flat-square&logo=php&logoColor=white)](./)
[![License](https://img.shields.io/badge/License-NONE-red?style=flat-square)](./LICENSE)
[![Status](https://img.shields.io/badge/Status-Read--Only-red?style=flat-square)](./CONTRIBUTING.md)
[![i18n](https://img.shields.io/badge/i18n-UZ%20%7C%20EN%20%7C%20RU%20%7C%20TR-7B61FF?style=flat-square)](./)

**🇺🇿 O'zbekcha** · **🇬🇧 English** · **🇷🇺 Русский** · **🇹🇷 Türkçe**

</div>

---

> ## ⚠️ LITSENZIYA YO'Q — AVVAL O'QING
>
> **Bu repozitoriy hech qanday litsenziya ostida tarqatilmaydi.**
> **Barcha huquqlar saqlab qolingan (All Rights Reserved).**
>
> - Repo egasi (`@SudoDT`) bu **kodning muallifi EMAS** va unga egalik huquqini **talab qilmaydi**
> - Har bir fayl o'z muallifiga tegishli, manbalar **noma'lum**
> - **Tijoriy foydalanish, qayta tarqatish, o'z nomingiz bilan nashr etish — TAQIQLANGAN**
> - To'liq shartlar: **[`LICENSE`](./LICENSE)**
>
> **This repository is NOT licensed. All Rights Reserved.** The maintainer is **not** the author. Full terms: [`LICENSE`](./LICENSE)

> ## 🔴 XAVFSIZLIK OGOHLANTIRISHI
>
> Kod **tekshirilmagan** va **production uchun mo'ljallanmagan**. Barcha real tokenlar `PASTE_YOUR_..._HERE` bilan almashtirilgan. Ishlatishdan oldin **to'liq o'qing**.

---

## ⚡ 30 soniyada tushunish

> Bu repozitoriy — **130+ ta tayyor Telegram bot** manba kodining arxivi. Asosan **PHP** (95%), shuningdek JavaScript, Python va HTML.
>
> Botlar O'zbekiston bozoriga mo'ljallangan: **to'lov tizimlari** (Payme, Click, Uzum), **SMM xizmatlari**, **o'yin botlari** (Mafia, Ferma, Udar), **kontent botlari** (kino, musiqa, kitob), **AI botlar** (ChatGPT) va boshqalar.
>
> **Maqsad:** namuna sifatida o'rganish, tahlil qilish, ta'lim. **Ishlatish emas.**

---

## 📖 Mundarija

- [Nima uchun bu repo?](#-nima-uchun-bu-repo)
- [Tezkor boshlash](#-tezkor-boshlash)
- [Botlar katalogi](#-botlar-katalogi)
- [Texnik tuzilma](#-texnik-tuzilma)
- [Prompt muhandisligi](#-prompt-muhandisligi)
- [Professional ishlatish qoidalari](#-professional-ishlatish-qoidalari)
- [Litsenziya](#-litsenziya)
- [Read-Only siyosati](#-read-only-siyosati)
- [Boshqa tillar](#-other-languages)
- [Hashtaglar](#-hashtaglar)

---

## 🎯 Nima uchun bu repo?

Telegram bot dasturlashni o'rganishning eng tez yo'li — **ishlaydigan kodni o'qish**. Lekin O'zbek tilidagi, mahalliy to'lov tizimlari bilan integratsiyalashgan, real biznes mantiqiga ega botlar kodini topish qiyin.

**Bu arxiv** — aynan shu bo'shliqni to'ldiradi:

| Muammo | Bu arxiv yechimi |
|---|---|
| Telegram Bot API'ni o'rganish qiyin | 130+ real ishlaydigan namuna |
| Payme/Click/Uzum integratsiyasi hujjati kam | Ishlaydigan integratsiya kodi |
| Webhook, inline, callback tuzilishi tushunarsiz | Har xil yondashuvlar to'plami |
| Mahalliy biznes mantiqi (SMM, o'yin, savdo) | Real loyihalar kodi |
| Sessiya, holat (state) boshqaruvi | Har xil pattern'lar |

### Nimani o'rganish mumkin

```
✅ Telegram Bot API bilan ishlash (sendMessage, editMessage, callback, inline)
✅ Webhook va long-polling arxitekturasi
✅ To'lov tizimlari integratsiyasi (Payme, Click, Uzum)
✅ FSM (Finite State Machine) — ko'p bosqichli suhbatlar
✅ Ma'lumotlar bazasi bilan ishlash (MySQL, SQLite)
✅ Inline keyboard va WebApp
✅ Fayl/media bilan ishlash (rasm, video, hujjat)
✅ Admin panel va statistika
✅ Referal tizimi va balans boshqaruvi
✅ AI integratsiyasi (ChatGPT, DeepSeek)
```

---

## 🚀 Tezkor boshlash

> ⚠️ **Esda tuting:** bu kod **namuna** — to'g'ridan-to'g'ri ishga tushirmang. Avval o'qing va tahlil qiling.

### 1️⃣ Reponi klonlash

```bash
git clone https://github.com/SudoDT/telegram-botlar.git
cd telegram-botlar
```

### 2️⃣ Kerakli botni tanlash

```bash
# Barcha PHP fayllar
ls *.php

# Faqat savdo botlari
ls *Savdo*

# Faqat o'yin botlari
ls *Bot*.php | grep -Ei "mafia|ferma|udar|hamster"
```

### 3️⃣ Kodni o'rganish

```bash
# Faylni ochish
less "Mafia Bot.php"

# Token qanday olinishini ko'rish
grep -n "TOKEN\|token\|api.telegram.org" "Mafia Bot.php"

# State machine qanday ishlaydi
grep -n "step\|step==" "Vazifa Bot.php"
```

### 4️⃣ O'zingiznikini yozishda namuna sifatida

```
AI'ga ayting:
"Shu faylni o'qi: Mafia Bot.php
Va uning arxitekturasidan foydalanib, menga
'quiz-bot' nomli yangi bot skeletini yoz."
```

### ⚠️ Nima qilmaslik kerak

```bash
❌ php "Mafia Bot.php"          # Ishga tushirmang!
❌ Real tokenni kodga yozish    # PASTE_YOUR_BOT_TOKEN_HERE ni o'zgartirsangiz ham
❌ Production serverga qo'yish  # Kod tekshirilmagan
❌ Tijoriy loyihada ishlatish   # Litsenziya taqiqlaydi
```

---

## 📚 Botlar katalogi

### 💰 Savdo va to'lov (Sales & Payments)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Hamster Savdo.php` | 24 KB | Hamster Kombat akkaunt savdosi |
| `Notcoin Savdo.php` | 25 KB | Notcoin savdosi |
| `Tapswap Savdo.php` | 41 KB | TapSwap akkaunt savdosi |
| `Pubg Savdo.php` | 16 KB | PUBG UC savdosi |
| `Savdochi Bot.php` | 24 KB | Umumiy savdo boti |
| `UzMobile Bot.php` | 105 KB | UzMobile to'lov integratsiyasi |
| `SuperVertualBot.php` | 374 KB | Virtual karta/raqam xizmati (eng katta) |
| `Sarmoya Bot.php` | 81 KB | Investitsiya/sarmoya boti |
| `Invest Bot.php` | 77 KB | Investitsiya boti |
| `Pul Bot.php` | 61 KB | Pul o'tkazma/balans |
| `Pul So'm Bot.php` | 48 KB | So'mdagi balans boshqaruvi |
| `PulBot Lite.php` | 59 KB | Yengil balans boti |
| `Rubl Bot.php` | 57 KB | Rubl bilan ishlash |
| `Open Budget Bot.php` | 58 KB | Ochiq budjet/ombor |
| `buyurtma.php` | 2.4 KB | Buyurtma qabul qilish |

### 📱 SMM xizmatlari

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `AutoSMM Bot.php` | 101 KB | Avtomatik SMM xizmati |
| `MaxsusSMM Bot.php` | 96 KB | Maxsus SMM panel |
| `MaxsusSMM Lite.php` | 93 KB | SMM yengil versiyasi |
| `SpecialSMM Bot.php` | 96 KB | SMM (muqobil nusxa) |
| `SpecialSmm.php` | 147 KB | To'liq SMM tizimi |
| `Oddiy Smm.php` | 31 KB | Oddiy SMM bot |
| `Obunachi Bot.php` | 35 KB | Obunachi (subscriber) xizmati |
| `Obunachi Lite.php` | 71 KB | Obunachi yengil versiyasi |
| `Like Bot.php` | 5.7 KB | Like xizmati |
| `Like Start Bot.php` | 5.7 KB | Start like xizmati |
| `StarsMedia.php` | 29 KB | Telegram Stars media xizmati |
| `TgPost Share.php` | 28 KB | Telegram post ulashish |

### 🎮 O'yin botlari (Games)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Mafia Bot.php` | 122 KB | Mafia o'yini (ko'p o'yinchi, rollar) |
| `Ferma Bot.php` | 138 KB | Ferma o'yini (ekonomika, resurs) |
| `Udar Bot.php` | 153 KB | Udar o'yini |
| `Udar Maker Bot.php` | 120 KB | Udar bot yaratuvchi |
| `Udar Nik Bot.php` | 34 KB | Udar nikname |
| `Udar Rasm API.php` | 52 KB | Udar rasm generatori |
| `Udar SMM.php` | 113 KB | Udar SMM |
| `SXR Ishla Bot.php` | 49 KB | SXR ishlash o'yini |
| `Soat Bot.php` | 37 KB | Soat o'yini |
| `Hamster Savdo.php` | 24 KB | Hamster game savdosi |
| `Almaz Bot.php` | 48 KB | Almaz o'yini |
| `Arbuz Bot.php` | 44 KB | Arbuz o'yini |
| `USA Bot.php` | 47 KB | USA o'yini |
| `Soat Bot.php` | - | (yuqoridagi bilan bir xil) |

### 🤖 AI va ChatGPT botlari

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `ChatGPTBot.php` | 13 KB | OpenAI ChatGPT integratsiyasi |
| `New Maker.php` | 284 KB | Murakkab bot yaratuvchi (AI) |
| `MakerBot.php` | 227 KB | Bot maker |
| `Maker Bot.php` | 132 KB | Bot generator |
| `Maker.php` | 132 KB | Bot maker yadro |
| `Konstruktor Bot.php` | 132 KB | Konstruktor bot |
| `Tg Premium Bot.php` | 113 KB | Premium xizmatlar bot |
| `Promokod.php` | 11 KB | Promo kod tizimi |

### 📥 Media va yuklab olish (Media & Download)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Kino Bot.php` | 31 KB | Kino fayl yuborish |
| `Musiqa Bot.php` | 87 KB | Musiqa qidirish va yuborish |
| `VideoDown Bot.php` | 22 KB | Video yuklab olish (YouTube, Instagram) |
| `YouTubeVideo.php` | 14 KB | YouTube video yuklash |
| `Kitob Izla.php` | 35 KB | Kitob qidirish |
| `Quron Bot.php` | 33 KB | Qur'on matni/audio |
| `File Bot.php` | 6.9 KB | Fayl saqlash |
| `File Edit Bot.php` | 2.5 KB | Fayl nomini o'zgartirish |
| `TxtFileBot.php` | 9.1 KB | Matn → fayl |
| `Convertor Bot.php` | 34 KB | Fayl konvertor |
| `Gif Bot.php` | 2.2 KB | GIF qidirish |
| `Stiker Bot.php` | 22 KB | Stiker yaratish |
| `Logo Bot.php` | 84 KB | Logo generatori |
| `Pechat Bot.php` | 5.7 KB | Pechat (shtamp) qo'shish |
| `Image Text.php` | 3.3 KB | Rasmga matn yozish |
| `Orqa Fon Bot.php` | 6.6 KB | Fonni o'chirish |
| `Arabcha Maker.php` | 83 KB | Arabcha matn generatori |

### 📢 Kanallar va reklama (Channels & Ads)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Konchi Bot.php` | 121 KB | Ko'chirish (forward) bot |
| `Reklama Bot.php` | 44 KB | Reklama tarqatish |
| `Obunachi Bot.php` | 35 KB | Majburiy obuna |
| `Majbur Bot.php` | 11 KB | Majburiy a'zolik |
| `Join Hider Bot.php` | 98 KB | Yashirin qo'shilish |
| `Join Hider.php` | 98 KB | (muqobil nusxa) |
| `Konkurs Bot.php` | 13 KB | Konkurs o'tkazish |
| `Konkurs.php` | 89 KB | Konkurs to'liq tizimi |
| `Sertifikat Bot.php` | 10 KB | Sertifikat berish |
| `Pr Nak Bot.php` | 25 KB | Promo/nakrutka |
| `Special Member.php` | 112 KB | Maxsus a'zolar |

### 💬 SMS va qidiruv (SMS & Lookup)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Actual SMS.php` | 115 KB | SMS qabul qiluvchi |
| `Seen SMS.php` | 126 KB | SMS ko'rish |
| `Get ID Bot.php` | 3.2 KB | Telegram ID aniqlash |
| `id.php` | 46 KB | ID ma'lumotlari |
| `InfoBot.php` | 3.9 KB | Ma'lumot qidirish |
| `tgstat_search.php` | 5.9 KB | TGStat qidiruv |
| `Qidiruv Bot.php` | 1.9 KB | Qidiruv bot |
| `PassGuard.php` | 83 KB | Parol tekshirish |

### 🎓 Ta'lim va utilitlar (Education & Utils)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Vazifa Bot.php` | 101 KB | Uy vazifasi / FSM namunasi |
| `Online Test.php` | 24 KB | Online test tizimi |
| `Konspekt Bot.php` | 2.5 KB | Konspekt yozish |
| `Kitob Izla.php` | 35 KB | Kitob qidirish |
| `Tarjimon Bot.php` | 25 KB | Tarjimon |
| `Namoz Vaqti Bot.php` | 16 KB | Namoz vaqtlari |
| `Valyuta Kurs Bot.php` | 34 KB | Valyuta kursi |
| `ValyutaKurs Bot.php` | 34 KB | (muqobil nusxa) |
| `Yandex Bot.php` | 26 KB | Yandex qidiruv |
| `Ismga Xarf.php` | 59 KB | Ismga qarab xarf/harf tahlili |
| `Smile Bot.php` | 44 KB | Smile/emoji |
| `emoji.php` | 102 KB | Emoji bazasi |
| `unicode.php` | 1.4 KB | Unicode konvertor |
| `Teskari-so'z-bot.zip` | 2.3 KB | So'zni teskari yozish |

### 👥 Suhbat va ijtimoiy (Chat & Social)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `Suhbat Bot.php` | 44 KB | Suhbat guruhi boshqaruvi |
| `Suhbatchi Bot.php` | 44 KB | (muqobil nusxa) |
| `Suhbatdosh Bot.php` | 44 KB | (muqobil nusxa) |
| `BC Bot.php` | 47 KB | Broadcast (ommaviy xabar) |
| `MB Bot.php` | 47 KB | Mass broadcast |
| `Reyting Bot.php` | 9.0 KB | Reyting tizimi |
| `ReaksiyaBot.php` | 35 KB | Reaksiya qo'shish |
| `Sanoqchi.py` | 32 KB | Hisoblagich (Python) |
| `BirthdayTracker.zip` | 36 KB | Tug'ilgan kun kuzatuvi |

### 🎨 Bot yaratuvchilar (Bot Builders)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `New Maker.php` | 284 KB | Eng katta bot generatori |
| `MakerBot.php` | 227 KB | Bot maker |
| `Maker Bot.php` | 132 KB | Bot generator |
| `Maker.php` | 132 KB | Maker yadro |
| `Konstruktor Bot.php` | 132 KB | Konstruktor |
| `Udar Maker Bot.php` | 120 KB | Udar bot maker |
| `Tg Premium Bot.php` | 113 KB | Premium bot |
| `TgPost Share.php` | 28 KB | Post ulashish |
| `TelegramBotniBoshqarish.zip` | 10 KB | Bot boshqaruv |
| `AdPlatform.zip` | 1.5 MB | Reklama platformasi |

### 🔧 Yordamchi fayllar (Helpers)

| Fayl | Hajm | Nima qiladi |
|---|---:|---|
| `function.php` | 1.1 KB | Umumiy funksiyalar |
| `data.php` | 1.5 KB | Ma'lumotlar |
| `send.php` | 1.7 KB | Xabar yuborish |
| `clicker.php` | 2.8 KB | Clicker helper |
| `stars.php` | 3.0 KB | Telegram Stars |
| `promokod.php` | 11 KB | Promo kod |
| `maqola.php` | 1.9 KB | Maqola |
| `mkdir.php` | 857 b | Papka yaratish |
| `bgremover.zip` | 9.5 KB | Fon o'chirish |
| `Ban.zip` | 1.2 KB | Ban tizimi |
| `index.html` | 2.0 KB | Web panel |
| `google.js` | 2.1 KB | Google API helper |
| `keshlash.txt` | 2.7 KB | Keshlash eslatmasi |

---

## 🏗 Texnik tuzilma

### Til taqsimoti

| Til | Fayl | Ulush |
|---|---:|---:|
| **PHP** | 127 | ~95% |
| JavaScript | 1 | <1% |
| Python | 1 | <1% |
| HTML | 1 | <1% |
| ZIP arxivlar | 9 | — |

### Umumiy pattern — Telegram Bot API

Deyarli barcha botlar bir xil asosiy tuzilmaga ega:

```php
<?php
// 1. Token va konfiguratsiya
define('TOKEN', 'PASTE_YOUR_BOT_TOKEN_HERE');
$admin_id = 'PASTE_YOUR_ADMIN_ID_HERE';

// 2. Telegram API'ga so'rov yuborish
function bot($method, $data = []) {
    $url = "https://api.telegram.org/bot" . TOKEN . "/" . $method;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true,
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

// 3. Update'ni qabul qilish (webhook)
$update = json_decode(file_get_contents('php://input'), true);
$message = $update['message'] ?? null;
$callback = $update['callback_query'] ?? null;
$text = $message['text'] ?? '';
$chat_id = $message['chat']['id'] ?? null;
$user_id = $message['from']['id'] ?? null;

// 4. State machine (FSM) — ko'p bosqichli suhbat
$step = file_get_contents("steps/$user_id.txt");
if ($step == 'waiting_name') {
    file_put_contents("steps/$user_id.txt", 'waiting_phone');
    bot('sendMessage', ['chat_id' => $chat_id, 'text' => 'Telefon raqamingizni kiriting']);
}
```

### 4 xil arxitektura yondashuvi

| Yondashuv | Namuna fayl | Qachon ishlatiladi |
|---|---|---|
| **Webhook** | `Webhook Bot.php`, `TxtFileBot.php` | Production (tez, arzon) |
| **Long polling** | `VideoDown Bot.php` | Test / development |
| **Single-file (monolit)** | `SuperVertualBot.php` (374 KB) | Kichik loyihalar |
| **FSM (state machine)** | `Vazifa Bot.php`, `Konkurs.php` | Ko'p bosqichli suhbat |

### To'lov tizimlari integratsiyasi

```php
// Payme   — merchant API (checkout, callback)
// Click   — Prepare / Complete
// Uzum    — checkout flow
// Stars   — sendInvoice (Telegram native)
```

Namunalar: `UzMobile Bot.php`, `SuperVertualBot.php`, `StarsMedia.php`, `stars.php`

---

## 🧠 Prompt muhandisligi

Bu arxivdan **AI bilan ishlashda** to'g'ri foydalanish uchun tayyor promptlar. Har birini to'g'ridan-to'g'ri Claude / ChatGPT / Cursor / Cline'ga nusxalab qo'ying.

### Prompt 1 — Bot arxitekturasini o'rganish

```
Quyidagi Telegram bot kodini o'qi va tahlil qil:

📄 Fayl: "Mafia Bot.php"

Menga quyidagilarni tushuntir:
1. Bot qanday arxitekturada qurilgan (webhook / polling)?
2. State (holat) qanday saqlanadi?
3. Foydalanuvchi ma'lumotlari qayerda saqlanadi?
4. Asosiy funksiyalar ro'yxati
5. Qanday xavfsizlik zaifliklari bor?
6. O'rganish uchun eng qimmatli 3 ta pattern

Javobni o'zbek tilida, kod misollari bilan ber.
```

### Prompt 2 — Yangi bot yaratish (namuna asosida)

```
"Mafia Bot.php" faylini o'qi va uning arxitekturasini
namuna sifatida ol.

Menga "quiz-bot" nomli yangi bot skeletini yoz:
- Foydalanuvchi /start bosganda testni boshlaydi
- 10 ta savol ketma-ket keladi (FSM)
- Har bir javobdan keyin to'g'ri/noto'g'ri ko'rsatiladi
- Oxirida natija va reyting
- Ma'lumot SQLite'da saqlanadi

Talablar:
- PHP 8.0+
- cURL ishlatilsin
- Token environment variable'dan olinsin (kodga YOZILMASIN)
- Barcha matn o'zbek tilida
- Kod izohli bo'lsin
```

### Prompt 3 — Xavfsizlik auditi

```
Quyidagi bot kodini xavfsizlik nuqtai nazaridan tekshir:

📄 Fayl: [fayl nomi]

Tekshir:
1. SQL injection xavfi bormi? (prepared statement ishlatilganmi?)
2. Fayl yuklashda validatsiya bormi? (extension, size, mime)
3. Command injection (exec, system, shell_exec) bormi?
4. Hardcoded tokenlar yoki parollar bormi?
5. XSS xavfi (HTML chiqarishda escape qilinadimi?)
6. CSRF himoyasi bormi?
7. Rate limiting bormi?
8. Admin tekshiruvi to'g'rimi?

Har bir topilma uchun: xavf darajasi (Critical/High/Medium/Low),
tushuntirish va tuzatilgan kod.
```

### Prompt 4 — To'lov integratsiyasini o'rganish

```
"UzMobile Bot.php" va "SuperVertualBot.php" fayllarini o'qi.

Menga tushuntir:
1. To'lov qanday boshlanadi (checkout)?
2. Callback / webhook qanday qabul qilinadi?
3. To'lov holati qanday tekshiriladi?
4. Xatolar qanday hal qilinadi?
5. Idempotentlik ta'minlanganmi (ikki marta to'lov bo'lmasligi)?

Keyin menga xuddi shu pattern'da Payme integratsiyasi uchun
toza, izohli kod yoz (test muhiti uchun).
```

### Prompt 5 — Kodni zamonaviylashtirish

```
"Vazifa Bot.php" faylini o'qi. Bu eski uslubda yozilgan
(monolit, global o'zgaruvchilar, file-based state).

Uni zamonaviy arxitekturaga o'tkaz:
- PSR-12 standarti
- Namespace va autoload
- Class-based (Bot, Handler, Storage)
- PDO prepared statements
- Config class (env-based)
- Error handling (try/catch, logging)

Funksional jihatdan HECH NARSA o'zgarmasin.
```

### Prompt 6 — Hujjatlashtirish

```
Quyidagi bot faylini o'qi va to'liq hujjat yoz:

📄 [fayl nomi]

Format:
## Bot nomi
### Maqsad
### Buyruqlar
| Buyruq | Tavsif | Kim uchun |
### Foydalanuvchi oqimi (flow, matnda)
### Ma'lumotlar bazasi sxemasi
### Konfiguratsiya (qanday sozlanadi)
### Xatolar va yechimlar
```

### Prompt 7 — Test yozish

```
"Konkurs.php" faylini o'qi va quyidagilar uchun PHPUnit test yoz:

1. Konkurs yaratish validatsiyasi
2. Ishtirokchi qo'shish
3. G'olibni aniqlash algoritmi
4. Takroriy ishtirokni bloklash

Mock ishlatilsin (DB va Telegram API uchun).
Testlar o'zbek tilida nomlansin.
```

---

## 📏 Professional ishlatish qoidalari

### ✅ Qilish kerak

1. **Kodni o'qing** — har bir satrni tushunmasdan ishlatmang
2. **Namuna sifatida foydalaning** — arxitektura, pattern, yondashuv
3. **Xavfsizlikni tekshiring** — production'ga qo'yishdan oldin audit
4. **Tokenlarni himoyalang** — `.env` fayl, hech qachon kodga yozmang
5. **Muallifni hurmat qiling** — manba topsangiz, ko'rsating
6. **O'z kodingizni yozing** — o'rganilgan pattern asosida yangi kod
7. **Hujjatlashtiring** — o'zingiz yozgan kodni izohlang

### ❌ Qilmaslik kerak

1. **To'g'ridan-to'g'ri ishga tushirmaslik** — kod tekshirilmagan
2. **Tijoriy ishlatmaslik** — litsenziya taqiqlaydi
3. **O'z nomingiz bilan nashr etmaslik** — plagiat
4. **Tokenlarni commit qilmaslik** — `.gitignore` dan foydalaning
5. **Fork'ni ommaviy qilmaslik** — shaxsiy nusxada saqlang
6. **AI'ga to'liq ishonmaslik** — kodni o'zingiz tekshiring

### 🔐 Xavfsizlik checklist (production uchun)

```
[ ] Barcha tokenlar .env faylda
[ ] SQL so'rovlar prepared statement bilan
[ ] Fayl yuklashda: extension + size + mime tekshiruvi
[ ] exec / system / shell_exec ishlatilmagan
[ ] HTML chiqarishda htmlspecialchars()
[ ] Admin tekshiruvi har bir admin amalida
[ ] Rate limiting (spam himoyasi)
[ ] Xatolar foydalanuvchiga ko'rsatilmaydi (log'ga yoziladi)
[ ] HTTPS majburiy (webhook uchun)
[ ] Webhook secret token tekshiriladi
[ ] Ma'lumotlar bazasi backup'i
```

---

## ⚖️ Litsenziya

> ### 🔴 Bu repo LITSENZIYAGA EGA EMAS
>
> **Barcha huquqlar saqlab qolingan (All Rights Reserved).**

### Qisqacha jadval

| Savol | Javob |
|---|---|
| Repo egasi kod muallifimi? | ❌ **Yo'q** |
| Manbalar ma'lummi? | ❌ **Yo'q** (uchinchi shaxs arxividan) |
| Ochiq kodli litsenziya bormi? | ❌ **Yo'q** |
| Shaxsiy o'rganish mumkinmi? | ✅ **Ha** |
| Tijoriy ishlatish mumkinmi? | ❌ **Yo'q** |
| Qayta tarqatish mumkinmi? | ❌ **Yo'q** |
| O'z nomim bilan nashr etsam? | ❌ **Ta'qiqlangan** |
| Huquq egasi shikoyat qilsa? | ✅ **72 soatda o'chiriladi** |

**To'liq shartlar:** [`LICENSE`](./LICENSE) — 8 ta bo'lim, ikki tilda (UZ/EN).

### Huquq egasi bo'lsangiz

Agar bu repodagi biror fayl sizga tegishli bo'lsa va uni olib tashlashni xohlasangiz:

👉 **GitHub orqali murojaat:** https://github.com/SudoDT

Fayl **72 soat ichida** o'chiriladi, hech qanday e'tiroz bildirilmaydi.

---

## 🔒 Read-Only siyosati

> **Bu repozitoriy — faqat o'qish uchun. Hech kim tahrirlay olmaydi.**

Repo **ommaviy (public)** — hamma ko'radi, klonlaydi, yuklab oladi. Lekin **hech kim `main` branch'ga yoz olmaydi**.

| Sozlama | Holat | Ma'nosi |
|---|---|---|
| **Visibility** | 🌍 Public | Hamma ko'radi va yuklab oladi |
| **Collaborators** | ❌ Hech kim | Faqat egasi (`@SudoDT`) yozadi |
| **Force-push** | ❌ Taqiqlangan | Tarixni o'zgartirib bo'lmaydi |
| **Branch o'chirish** | ❌ Taqiqlangan | `main` o'chirilmaydi |
| **Issues** | ❌ O'chirilgan | Xato/so'rov yuborib bo'lmaydi |
| **Wiki / Projects / Discussions** | ❌ O'chirilgan | Faqat kod |

### Ruxsat etilgan ✅

- ✅ Klonlash: `git clone ...`
- ✅ Yuklab olish: `Code → Download ZIP`
- ✅ Shaxsiy nusxada o'zgartirish
- ✅ Namuna sifatida o'rganish
- ✅ Yulduzcha (⭐ Star)
- ✅ Havola bilan ulashish

### Taqiqlangan ❌

- ❌ `main` branch'ga push
- ❌ Pull Request ochish (yopiladi)
- ❌ Issue ochish (o'chirilgan)
- ❌ Collaborator sifatida qo'shilish
- ❌ Repo sozlamalarini o'zgartirish

---

## 🌍 Other Languages

### 🇬🇧 English

<details>
<summary><b>Click to expand — English description</b></summary>

**Telegram Bots — Source Code Archive**

An archive of **134 source files** for **130+ Telegram bots**, primarily PHP (~95%), targeting the Uzbek market: payment integrations (Payme, Click, Uzum, Telegram Stars), SMM services, games (Mafia, Ferma, Udar), content bots (movies, music, books), and AI bots (ChatGPT).

**Purpose:** study, analysis, and education as reference material. **Not for production use.**

> ⚠️ **NOT LICENSED — ALL RIGHTS RESERVED**
> The repository maintainer is **not** the author of this code and **does not claim ownership**. Each file belongs to its respective author; provenance is unknown. Commercial use, redistribution, and republishing under your own name are **prohibited**. Full terms: [`LICENSE`](./LICENSE).

> 🔴 **SECURITY WARNING:** The code is unaudited and not production-ready. All real tokens have been replaced with `PASTE_YOUR_..._HERE`. Read the code in full before using anything.

**What you can learn:** Telegram Bot API, webhook vs long-polling, FSM state machines, payment integrations, databases, inline keyboards, media handling, admin panels, referral systems.

**Status:** 🌍 Public · 🔒 **Read-only** — viewable and clonable, but **nobody can edit**. No collaborators, force-push and branch deletion disabled, issues/PRs closed.

**Contents:** 134 files · ~8.3 MB · PHP 95%

</details>

### 🇷🇺 Русский

<details>
<summary><b>Нажмите, чтобы раскрыть — описание на русском</b></summary>

**Telegram-боты — архив исходного кода**

Архив из **134 исходных файлов** для **более 130 Telegram-ботов**, преимущественно на PHP (~95%), ориентированных на рынок Узбекистана: платёжные интеграции (Payme, Click, Uzum, Telegram Stars), SMM-сервисы, игры (Мафия, Ферма, Удар), контент-боты (кино, музыка, книги) и AI-боты (ChatGPT).

**Назначение:** изучение, анализ и образование в качестве справочного материала. **Не для production.**

> ⚠️ **ЛИЦЕНЗИЯ ОТСУТСТВУЕТ — ВСЕ ПРАВА ЗАЩИЩЕНЫ**
> Владелец репозитория **не является** автором этого кода и **не претендует на право собственности**. Каждый файл принадлежит своему автору; источники неизвестны. Коммерческое использование, распространение и публикация под своим именем **запрещены**. Полные условия: [`LICENSE`](./LICENSE).

> 🔴 **ПРЕДУПРЕЖДЕНИЕ О БЕЗОПАСНОСТИ:** Код не проверен и не готов к production. Все реальные токены заменены на `PASTE_YOUR_..._HERE`. Перед использованием полностью прочитайте код.

**Что можно изучить:** Telegram Bot API, webhook vs long-polling, конечные автоматы (FSM), платёжные интеграции, базы данных, inline-клавиатуры, работа с медиа, админ-панели, реферальные системы.

**Статус:** 🌍 Публичный · 🔒 **Только чтение** — доступен для просмотра и клонирования, но **никто не может редактировать**. Нет соавторов, force-push и удаление ветки отключены, issues/PR закрыты.

**Содержимое:** 134 файла · ~8,3 МБ · PHP 95%

</details>

### 🇹🇷 Türkçe

<details>
<summary><b>Genişletmek için tıklayın — Türkçe açıklama</b></summary>

**Telegram Botları — Kaynak Kod Arşivi**

**130'dan fazla Telegram botu** için **134 kaynak dosyası** içeren bir arşiv; ağırlıklı olarak PHP (~%95), Özbekistan pazarına yönelik: ödeme entegrasyonları (Payme, Click, Uzum, Telegram Stars), SMM hizmetleri, oyunlar (Mafia, Ferma, Udar), içerik botları (film, müzik, kitap) ve AI botları (ChatGPT).

**Amaç:** referans materyali olarak inceleme, analiz ve eğitim. **Üretim kullanımı için değildir.**

> ⚠️ **LİSANS YOK — TÜM HAKLAR SAKLIDIR**
> Depo sahibi bu kodun **yazarı değildir** ve mülkiyet iddiasında **bulunmaz**. Her dosya ilgili yazarına aittir; kaynaklar bilinmemektedir. Ticari kullanım, yeniden dağıtım ve kendi adınıza yayınlama **yasaktır**. Tam koşullar: [`LICENSE`](./LICENSE).

> 🔴 **GÜVENLİK UYARISI:** Kod denetlenmemiştir ve üretime hazır değildir. Tüm gerçek tokenlar `PASTE_YOUR_..._HERE` ile değiştirilmiştir. Kullanmadan önce kodu tamamen okuyun.

**Neler öğrenilebilir:** Telegram Bot API, webhook vs long-polling, FSM durum makineleri, ödeme entegrasyonları, veritabanları, inline klavyeler, medya işleme, yönetim panelleri, referans sistemleri.

**Durum:** 🌍 Herkese açık · 🔒 **Salt Okunur** — görüntülenebilir ve klonlanabilir, ancak **hiç kimse düzenleyemez**. Katkıcı yok, force-push ve dal silme devre dışı, issues/PR kapalı.

**İçerik:** 134 dosya · ~8,3 MB · PHP %95

</details>

---

## 🏷 Hashtaglar

<div align="center">

**Asosiy / Core**

`#TelegramBot` `#TelegramBots` `#BotDevelopment` `#TelegramBotAPI` `#PHPBot`
`#PHP` `#PHPSource` `#SourceCode` `#CodeArchive` `#BotSource`
`#TelegramAPI` `#Webhook` `#LongPolling` `#InlineKeyboard` `#CallbackQuery`
`#FSM` `#StateMachine` `#BotArchitecture` `#BotTemplate` `#LearningPHP`

**Sohalar / Domains**

`#SMM` `#SMMBot` `#PaymentGateway` `#Payme` `#Click` `#Uzum` `#TelegramStars`
`#Ecommerce` `#OnlineShop` `#DigitalGoods` `#Balance` `#Referral` `#PromoCode`
`#GameBot` `#MafiaGame` `#FermaGame` `#OnlineGame` `#QuizBot` `#Testing`
`#AIChat` `#ChatGPT` `#OpenAI` `#DeepSeek` `#ContentBot` `#MediaBot`
`#MovieBot` `#MusicBot` `#BookBot` `#FileConverter` `#ImageBot`

**Texnik / Technical**

`#cURL` `#MySQL` `#SQLite` `#PDO` `#PreparedStatements` `#SessionManagement`
`#AdminPanel` `#Broadcast` `#Moderation` `#AntiSpam` `#Security`
`#CodeAudit` `#SecurityAudit` `#SecureCoding` `#Refactoring` `#PSR12`
`#CleanCode` `#LegacyCode` `#Modernization` `#CodeReview`

**O'zbek / Turk / Region**

`#OzbekTili` `#Uzbek` `#Uzbekistan` `#Ozbekcha` `#Turkce`
`#YapayZeka` `#SuniyIntellekt` `#Dasturlash` `#Programmalash`
`#OchiqManba` `#LocalBusiness` `#Mahalliy` `#Ozbekiston`

**Prompt / AI**

`#PromptEngineering` `#PromptDesign` `#AIAssisted` `#AIWorkflow` `#Claude`
`#ChatGPT` `#Cursor` `#Cline` `#Copilot` `#CodeGeneration` `#ContextEngineering`

**Repo**

`#AwesomeList` `#CodeCollection` `#ReferenceMaterial` `#ReadOnly`
`#NoLicense` `#AllRightsReserved` `#EducationalUse` `#DevCommunity`
`#Archive` `#TechArchive`

</div>

---

## 📊 Statistika

| Ko'rsatkich | Qiymat |
|---|---:|
| Umumiy fayl | **134** |
| Bot fayllari | ~130 |
| PHP fayllari | 127 |
| JavaScript | 1 |
| Python | 1 |
| HTML | 1 |
| ZIP arxivlar | 9 |
| Umumiy hajm | ~8.3 MB |
| Eng katta fayl | `SuperVertualBot.php` (374 KB) |
| Eng kichik fayl | `mkdir.php` (857 b) |
| O'rtacha hajm | ~62 KB |
| Kategoriyalar | 10 |

---

## 🙏 Minnatdorchilik

Bu arxivdagi barcha kod **noma'lum mualliflar** tomonidan yozilgan. Agar siz ulardan birsiz — rahmat. Kodni olib tashlashni xohlasangiz, [murojaat qiling](https://github.com/SudoDT) — **72 soat ichida** o'chiriladi.

---

<div align="center">

### ⭐ Foydali bo'lsa — yulduzcha qo'ying!

**Bu repo — o'rganish uchun, ishlatish uchun emas.**

[⬆️ Yuqoriga](#-telegram-botlar--kod-arxivi)

<sub>Curated with ❤️ by <a href="https://github.com/SudoDT">@SudoDT</a> · <b>NOT the author</b> · 2026</sub>

</div>
