# Grand LED — Hostinger setup

Two separate apps that share one database:

- **Customer CPQ** — the page your website links to. Public.
- **Admin panel** — lives in a hidden folder, opens only at a direct link, and
  still asks for a login. No button to it appears anywhere on the site.

Both read prices and rules from the same database and both write to it, so a
quote a customer submits shows up in the admin instantly, and any price or rule
you change in the admin applies to the CPQ instantly.

---

## What is in this folder

```
grandled/
  index.html                 <- customer CPQ page
  config.js                  <- your database keys go here (shared by both apps)
  assets/cpq.js              <- the CPQ app
  grandled-schema.sql        <- run once in Supabase to create the database
  gl-admin-x9k2/             <- the hidden admin folder (RENAME this, see step 6)
    index.html               <- admin sign-in page
    assets/admin.js          <- the admin app
```

---

## Step 1 — Create the database (once, ~10 min)

1. Sign up free at https://supabase.com and create a project.
2. Open **SQL Editor -> New query**, paste all of `grandled-schema.sql`, click **Run**.
3. Go to **Project Settings -> API** and copy two values:
   - **Project URL**  (looks like `https://abcdefgh.supabase.co`)
   - **anon public key**  (a long string starting `eyJ...`)

## Step 2 — Put your keys in config.js

Open `config.js` and paste the two values:

```js
window.GRANDLED_CONFIG = {
  url: "https://abcdefgh.supabase.co",
  anonKey: "eyJ...your-anon-key..."
};
```

The same file is used by both the CPQ and the admin — that is what wires them
together.

## Step 3 — Create your staff logins

In Supabase go to **Authentication -> Users -> Add user**. Add one account per
person (use their real `@finedots.in` email). You set and reset their passwords
here — that is the "passwords managed by admin only" behaviour, done properly.

## Step 4 — Upload to Hostinger

1. Hostinger **hPanel -> File Manager**.
2. Open `public_html`.
3. Upload the **whole `grandled` folder** into it (drag the folder in, or upload
   a zip and Extract).

Your CPQ is now live at:  `https://your-domain.com/grandled/`

## Step 5 — Add the button on your website

On your home page and in your navigation bar, add a normal link:

```html
<a href="/grandled/" class="your-button-class">Design Your LED Wall</a>
```

That is the only public entry point. It goes to the CPQ, never the admin.

## Step 6 — Lock down the admin link

The admin is in the folder `gl-admin-x9k2`. **Rename it** to your own secret word
(File Manager -> right-click -> Rename), for example `gl-office-7788`.

Your private admin link is then:

```
https://your-domain.com/grandled/gl-office-7788/
```

- There is **no link to it anywhere** on the site — it is unlisted.
- It is marked no-index, so search engines never list it.
- Even with the link, it opens a **sign-in page** — no login, no access.

Bookmark that link for your team. Do not put it on the website.

---

## Security — how client data stays safe

- The apps that reach customers contain **no customer data** — only code, prices
  and rules. A visitor downloading the page cannot see anyone's leads, because
  the leads are never sent to a customer's browser.
- The database rules (in `grandled-schema.sql`) enforce this on the server:
  - anyone may **read prices** (the CPQ needs them) and **submit a quote**,
  - only a **signed-in staff account** may read the quote list or change anything.
- The **anon key in config.js is public by design** — it is not a password. It
  only lets the app talk to the database; the rules above decide what is allowed.
  This is the standard, safe Supabase setup.
- Once `config.js` is filled in, the admin uses **real Supabase Auth**. The demo
  password in the code is ignored.

Honest note: no website's front-end code can be made literally un-viewable — any
browser can read the JavaScript it runs. What matters is that reading it gets you
nothing: no customer data, and no admin access without a real login. That is
exactly how this is built.

---

## Editing later

Each app is one source file:

- Customer CPQ: `grand-led-cpq.jsx`
- Admin panel:  `grand-led-admin.jsx`

Ask Claude to change either one, rebuild that one file, and replace just its
`.js` in `assets/`. The other app is untouched.

---

## Before you rely on it — quick check

1. Open `https://your-domain.com/grandled/` — the CPQ should load.
2. Complete a quote to the end (Reveal Prices).
3. Open your admin link, sign in, go to **Generated Quotes** — the quote from
   step 2 should be there. If it is, the wiring works.

If it is not, open the browser console (F12). "Catalog not loaded" or a 401 means
`config.js` is empty or wrong, or the SQL in step 1 did not finish.

## Demo mode (no database)

If `config.js` is left blank, both apps still run so you can show the flow — but
nothing is shared or saved, and the demo passwords work. Do not go live like
that; finish steps 1–3 first.
