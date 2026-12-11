# Zoho SalesIQ deployment

## Upload

Upload `public_html/includes/footer.php` to the matching file under the FineDots domain document root:

```text
/home/ACCOUNT/domains/finedots.in/public_html/includes/footer.php
```

Replace `ACCOUNT` with the account directory shown in Hostinger File Manager. The integration uses the official FineDots SalesIQ widget code, creates its external script asynchronously, avoids loading it more than once, and skips pages with `data-no-tracking` on the `<html>` or `<body>` element.

The private `newsletter-admin.php` page and `/portal/` routes are excluded. Public sign-in, join, contact, and unsubscribe pages are not blanket-excluded.

## Configure the Zoho widget

In the FineDots Zoho SalesIQ portal, open **Setup Brand → Customize Chat Widget** for the website brand and set the native widget dock/position to **Bottom Right**. Use the SalesIQ preview and the deployed site at desktop and mobile widths to check the launcher and open chat window against the fixed Contact/WhatsApp controls and mobile navigation. Do not move or restyle the FineDots floating controls in website CSS.

Zoho documents widget customization under **Setup Brand → Customize Chat Widget** in its [SalesIQ Admin Implementation Checklist](https://www.zoho.com/salesiq/help/admin-implementation-checklist.html) and [Administrator Guide](https://www.zoho.com/salesiq/help/administrator-guide-2-0.html#setup-brand). The public guide does not specify a numeric safe-area offset. Confirm the FineDots account's native layout provides enough clearance; if it does not, resolve that in SalesIQ or with Zoho before launch. The website code intentionally does not force a position override.

## Consent and tracking

Consent handling is delegated to the account's Zoho SalesIQ privacy/consent settings, as requested. In SalesIQ portal settings, verify the **Enable GDPR** setting and its visitor consent flow before enabling the widget. Zoho describes this as obtaining consent for tracking policies in the [Administrator Guide](https://www.zoho.com/salesiq/help/administrator-guide-2-0.html).

To opt a particular page out in the future, add `data-no-tracking` to its `<html>` or `<body>` element.

## Verification

After deployment:

1. Open a public page and confirm the SalesIQ script loads once and the launcher is visible.
2. Verify desktop and mobile placement, including the open widget, against the fixed Contact/WhatsApp controls and mobile navigation.
3. Open an incognito session, start a test conversation, and confirm the visitor and conversation appear in the Zoho SalesIQ visitor/conversations views.
4. Open `newsletter-admin.php` and confirm no request to `salesiq.zohopublic.in` is made.

Do not consider the integration fully verified until the live browser checks and Zoho dashboard conversation check pass.

## Launcher greeting auto-hide

`public_html/includes/footer.php` shows the native launcher greeting ("Hey there!" / "How can we help you? 😊") once per browser session. Five seconds after the widget is ready, the greeting fades out over 300 ms and is then dismissed with Zoho's official [`$zoho.salesiq.floatbutton.coin.hidetooltip()`](https://www.zoho.com/salesiq/help/developer-section/js-api-floatbutton-coin-hide-tool-tip.html) API. On later pages in the same session the greeting stays hidden. The red launcher, its theme and the chat window are not changed; no extra requests, libraries or polling are added.

Keep the greeting enabled in **Setup Brand → Customize Chat Widget**; the website code handles hiding it. To check: open the site in a new private window, confirm the greeting shows and fades after about 5 seconds, then open another page and confirm it does not come back while the launcher still opens the chat.
