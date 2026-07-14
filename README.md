# 💌 OfferBot — Telegram Dinner-Invitation Mini App

A tiny, database-free Telegram bot + Mini App (Web App). The owner presses one
button, the bot prepares a shareable **invitation post**, and whoever opens it
plays through a cute multi-step flow (dinner → time → menu → thanks). The final
result is sent back to the owner privately.

> Kichik, ma'lumotlar bazasisiz Telegram bot + Mini App. Ega bitta tugma bosadi,
> bot **taklifnoma post** tayyorlaydi, ochgan odam esa chiroyli bosqichma-bosqich
> oqimdan o'tadi (dinner → vaqt → menyu → rahmat). Natija egaga shaxsiy yuboriladi.

---

## 📸 Screenshots / Namunalar

<p align="center">
  <img src="screenshots/0.png" width="30%" />
  <img src="screenshots/1.png" width="30%" />
  <img src="screenshots/2.png" width="30%" />
</p>
<p align="center">
  <img src="screenshots/3.png" width="30%" />
  <img src="screenshots/4.png" width="30%" />
</p>

---

## ✨ Features / Imkoniyatlar

- **EN:** Multi-step Mini App, playful "only one choice works" mechanic, phone
  vibration + button animation on wrong taps, hidden (spoiler) stats, private
  result delivery to the owner. No database required.
- **UZ:** Ko'p bosqichli Mini App, "faqat bitta tanlov ishlaydi" mexanikasi,
  noto'g'ri bosishda telefon vibratsiyasi + tugma animatsiyasi, yashirin
  (spoiler) statistika, natija faqat egaga yuboriladi. Bazasi kerak emas.

---

## 🧩 Requirements / Talablar

- PHP **7.4+** with the cURL extension / cURL kengaytmasi bilan
- An **HTTPS** domain (Telegram requires https for webhooks & Mini Apps)
  / **HTTPS** domen (Telegram webhook va Mini App uchun https talab qiladi)
- A bot token from **@BotFather** / @BotFather'dan bot token

---

## 🚀 Installation

### English

1. **Upload** this folder to your web root so it is reachable at
   `https://yourdomain.com/offerbot`.
2. **Create your config** from the example and fill it in:
   ```bash
   cp config.example.php config.php
   ```
   In `config.php` set:
   - `$token` — your bot token from @BotFather
   - `BASE_URL` — public URL of this folder (e.g. `https://yourdomain.com/offerbot`)
   - `$owner_id` — your Telegram ID (get it from @userinfobot)
   - `MINIAPP_URL` — filled in step 4
3. **Set the webhook** (activates the bot):
   ```bash
   php set_webhook.php
   ```
   (or just open `https://yourdomain.com/offerbot/set_webhook.php` in a browser)
4. **Register the Mini App** in @BotFather so it opens full-screen inside Telegram:
   - Send `/newapp` → pick your bot
   - Title, description, a 640×360 photo (you can use `app/preview.png`)
   - **Web App URL:** `https://yourdomain.com/offerbot/app/`
   - **Short name:** e.g. `app`
   - This gives you a link like `https://t.me/YOUR_BOT/app` → put it into
     `MINIAPP_URL` in `config.php`.
5. **Test:** open your bot, press `/start`, then the invitation button.

### O'zbekcha

1. Ushbu papkani serveringizga **yuklang**, u `https://sizningdomen.uz/offerbot`
   manzilida ochiladigan bo'lsin.
2. Namunadan **config yarating** va to'ldiring:
   ```bash
   cp config.example.php config.php
   ```
   `config.php` ichida:
   - `$token` — @BotFather'dan bot token
   - `BASE_URL` — papkaning public manzili (masalan `https://sizningdomen.uz/offerbot`)
   - `$owner_id` — sizning Telegram ID (@userinfobot dan oling)
   - `MINIAPP_URL` — 4-qadamda to'ldiriladi
3. **Webhook o'rnating** (botni ishga tushiradi):
   ```bash
   php set_webhook.php
   ```
   (yoki brauzerda `https://sizningdomen.uz/offerbot/set_webhook.php` ni oching)
4. @BotFather'da **Mini App'ni ro'yxatdan o'tkazing** — u Telegram ichida
   to'liq ekranda ochilishi uchun:
   - `/newapp` yuboring → botingizni tanlang
   - Nomi, tavsifi, 640×360 rasm (`app/preview.png` dan foydalansangiz bo'ladi)
   - **Web App URL:** `https://sizningdomen.uz/offerbot/app/`
   - **Short name:** masalan `app`
   - Natijada `https://t.me/BOTINGIZ/app` linki chiqadi → uni `config.php` dagi
     `MINIAPP_URL` ga qo'ying.
5. **Sinang:** botni oching, `/start` bosing, so'ng taklifnoma tugmasini bosing.

---

## 🔁 How it works / Qanday ishlaydi

```
Owner → /start
      → [📮 Taklif post tayyorlash]      (button, does NOT open the web)
      → bot returns an invitation post: "💌 Taklifnoma" + [💘 Open]
      → owner shares the post (channel / person)
      → guest opens the Mini App:
           dinner? (Yes) → time (only 19:00) → menu (only Cake) → "Thank you"
      → owner privately receives: who said yes, time, dish, hidden wrong-tap count
```

- **EN:** The bot only replies to the owner (`/start` is owner-only). The Mini App
  link is public — anyone with the link can open it without starting the bot.
- **UZ:** Bot faqat egaga javob beradi (`/start` faqat egaga). Mini App linki
  ochiq — havolasi bor har kim botga start bosmasdan ochadi.

---

## 📂 Structure / Tuzilma

```
offerbot/
├── config.example.php   # config template (copy → config.php)
├── config.php           # your secrets (git-ignored)
├── set_webhook.php      # set / check the webhook
├── send_post.php        # (optional) send an invitation post to a channel/chat
├── bot/
│   └── index.php        # webhook handler (/start, prepares the post)
└── app/
    ├── index.html       # the Mini App (multi-step flow)
    ├── result.php       # receives the result → sends it to the owner
    └── preview.png      # 640×360 image for BotFather
```

---

## 🎨 Customization / Sozlash

Open `app/index.html`:
- **`GIRLFRIEND_NAME`** — the fallback name used if Telegram identity is missing.
- **`FOODS`** — the 3×3 menu; the item with `correct:true` is the only clickable one.
- The dinner question text and the time buttons are plain HTML — edit them directly.

> `app/index.html` da: `GIRLFRIEND_NAME` — Telegram ismi bo'lmasa ishlatiladigan
> nom; `FOODS` — 3×3 menyu (`correct:true` bo'lgani yagona bosiladigani); dinner
> savoli va vaqt tugmalari oddiy HTML — to'g'ridan-to'g'ri tahrirlang.

---

## 📝 Notes / Eslatmalar

- Forwarding a bot message to a private chat **removes** its inline button
  (Telegram limitation). To keep the button, post it to a **channel/group**, or
  just send the `t.me/YOUR_BOT/app` link directly.
- Bot xabarini shaxsiy chatga forward qilsangiz, inline tugma **yo'qoladi**
  (Telegram cheklovi). Tugma saqlanishi uchun **kanal/guruhga** qo'ying yoki
  `t.me/BOTINGIZ/app` linkini to'g'ridan-to'g'ri yuboring.
