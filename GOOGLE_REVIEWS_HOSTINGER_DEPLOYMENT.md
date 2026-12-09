# FineDots Google Reviews — Hostinger Deployment

Follow these steps to deploy the server-side Google Places API (New) integration. The API key must remain in a private PHP file outside `public_html`. No database is required.

## 1. Rotate and restrict the API key

The key previously shared during development should be considered exposed. Revoke or rotate it, then use a new key:

1. In Google Cloud Console, select the project associated with the FineDots listing.
2. Enable **Places API (New)** and configure billing.
3. Create an API key restricted to **Places API (New)**.
4. For application restrictions, allow the Hostinger account's server outbound IP address. Do not use an HTTP-referrer restriction for a PHP server request. Ask Hostinger support for the stable outbound IP if it is not shown in hPanel.
5. Set a suitable quota and billing alerts. Requests requesting reviews may be billed at a higher Places API SKU; check current Google pricing before enabling production traffic.

Never put the key in a URL, HTML, JavaScript, a public repository, or a command that will be saved in shell history.

## 2. Upload the website integration files

Upload the following files from the local project to these exact paths under the domain's document root:

| Local project file | Hostinger destination |
| --- | --- |
| `public_html/public_html/.htaccess` | `public_html/.htaccess` |
| `public_html/public_html/index.php` | `public_html/index.php` |
| `public_html/public_html/api/google-reviews.php` | `public_html/api/google-reviews.php` |
| `public_html/public_html/includes/google-places-reviews.php` | `public_html/includes/google-places-reviews.php` |
| `public_html/public_html/assets/js/google-reviews.js` | `public_html/assets/js/google-reviews.js` |
| `public_html/public_html/assets/css/site.css` | `public_html/assets/css/site.css` |
| `public_html/public_html/assets/css/site.min.css` | `public_html/assets/css/site.min.css` |

For the FineDots domain, these are normally inside:

```text
/home/ACCOUNT/domains/finedots.in/public_html/
```

Replace `ACCOUNT` with the account directory shown in Hostinger File Manager. Keep the directory structure intact. The CSS source and compiled stylesheet are both listed so the deployed source and production build remain in sync; the homepage loads `site.min.css`.

Do **not** upload `private-config/google-places.php.example` into `public_html`. It is only a template.

## 3. Create the private configuration file

### Exact filename and location

Create this directory beside `public_html`, not inside it:

```text
/home/ACCOUNT/domains/finedots.in/private/
```

Create the exact PHP filename:

```text
/home/ACCOUNT/domains/finedots.in/private/google-places.php
```

By default, the PHP backend resolves this path relative to `public_html/includes`. The configuration loader rejects files inside the document root. If your account uses a different path, set the PHP environment variable `FINEDOTS_GOOGLE_PLACES_CONFIG` to the absolute path of `google-places.php`.

### Complete PHP template

Copy this content into `google-places.php` and replace both placeholders:

```php
<?php

return [
    'api_key' => 'REPLACE_WITH_GOOGLE_PLACES_API_KEY',
    'place_id' => 'REPLACE_WITH_GOOGLE_PLACE_ID',
];
```

Use the newly rotated server API key for `api_key`. For `place_id`, use the FineDots Place ID:

```text
ChIJO_TBWLPxqzsRBdm2n-Ot_0o
```

The loader checks that the Place ID matches this listing and rejects placeholder or empty API keys. The local template is at `private-config/google-places.php.example`.

### Permissions and PHP requirements

- Set `google-places.php` to permission `600` when PHP runs as the file owner. If Hostinger's PHP process needs group access, use `640` with a restricted group.
- Restrict the `private` directory (typically `700` or `750`, according to Hostinger's ownership model). Do not use world-writable permissions.
- Use PHP 8.0 or newer.
- Enable the PHP **cURL** extension and **sessions**. JSON support and OpenSSL/TLS certificate verification must also be available; JSON is normally included with supported PHP builds.
- cURL verifies HTTPS certificates and only requests the HTTPS Places endpoint. Do not disable certificate checks to work around a TLS error.

## 4. Test the production endpoint

Open this URL once, or request it without adding any credentials:

```text
https://www.finedots.in/api/google-reviews.php
```

Wait at least 10 seconds between repeated requests from the same session because the endpoint applies a per-session request limit.

A successful request returns HTTP `200` and JSON with this shape. Values below are illustrative placeholders, not actual FineDots reviews:

```json
{
  "ok": true,
  "rating": 4.7,
  "review_count": 123,
  "place_name": "FineDots",
  "google_maps_uri": "https://www.google.com/maps/place/...",
  "reviews": [
    {
      "author_name": "Google-provided author name",
      "author_uri": "https://www.google.com/maps/contrib/...",
      "author_photo_uri": null,
      "text": "Google-provided review text",
      "rating": 5,
      "publish_time": "2026-01-15T10:00:00Z",
      "relative_publish_time": "..."
    }
  ],
  "reviews_uri": "https://www.google.com/maps/...",
  "write_review_uri": "https://www.google.com/maps/..."
}
```

Google may return fewer than five reviews. `author_photo_uri` and `google_maps_uri` can be `null` when Google does not supply a valid URL. The public endpoint returns only the generic error message on failure; it never includes the API key or raw upstream response.

After the endpoint succeeds, open the homepage and scroll toward **CLIENT TRUST**. Confirm the cards, rating/count and Google links render. In browser DevTools, verify that `/api/google-reviews.php` is requested as the section approaches the viewport and that no API key appears in HTML or browser requests. Purge Hostinger/CDN cache if uploaded files do not appear current.

## 5. Check Hostinger error logs

The PHP backend writes sanitized diagnostics with PHP `error_log()`. In hPanel, open the domain's **Logs / Error logs** area (the exact menu label can vary). If that view is unavailable, inspect the domain's PHP error log through File Manager or ask Hostinger support where PHP-FPM logs are stored for the account.

Search for lines beginning with:

```text
FineDots Google reviews
```

The code logs configuration existence/readability/validation failures; cURL availability and transport error number/message; Google upstream HTTP status, Google error status/code and a sanitized message; and malformed JSON or missing rating fields. It intentionally does not log the API key, request headers, or the full upstream response. Redact private account paths before sharing logs.

## 6. Troubleshooting by HTTP status

The public PHP endpoint does not pass Google error responses directly to the browser. Most Google API failures are logged privately and returned to the browser as HTTP `502`. Therefore, distinguish the status shown by the endpoint from the upstream Google HTTP status in the PHP error log.

| Observed status | Meaning and actions |
| --- | --- |
| **400** | If returned by Google and recorded in the PHP log, inspect the sanitized Google message. `INVALID_ARGUMENT` usually points to a malformed Place ID, field mask, or request. Confirm the Place ID is exactly `ChIJO_TBWLPxqzsRBdm2n-Ot_0o`, the `X-Goog-FieldMask` is present, and the deployed helper is current. The PHP endpoint normally maps this upstream failure to public HTTP `502`. |
| **403** | Google denied the request. Check that Places API (New) is enabled in the key's project, billing is active, the key is current, the key's API restriction allows Places API (New), and its IP restriction includes Hostinger's actual outbound IP. A server key restricted to website referrers will not authorize PHP cURL. The PHP endpoint normally returns `502`; use the logged Google status/message to identify the cause. |
| **404** | A direct request to `/api/google-reviews.php` returning 404 means the PHP endpoint was not uploaded to the active domain document root, or the URL/domain path is wrong. If Google returned 404 upstream, check the Place ID and Google project/listing. Upstream errors are normally mapped to public `502` and recorded in the PHP log. |
| **429** | The PHP endpoint itself returns `429` if the same session requests reviews again within 10 seconds; wait and retry. If the private log instead reports Google's `RESOURCE_EXHAUSTED` / upstream 429, check Google Cloud quota, billing, usage spikes and any project rate limits. The upstream failure is normally returned publicly as `502`. |
| **500** | Usually a PHP fatal error, incompatible PHP version, or a Hostinger server failure. Check Hostinger's PHP error log for the fatal and confirm PHP 8.0+, correct upload paths, file permissions, and enabled cURL/session extensions. Run PHP lint on the uploaded PHP files if SSH is available. The integration's handled configuration/cURL failures return `503`, and handled upstream failures return `502`; a public 500 may occur before the handler can produce its JSON response. |

Also interpret these statuses from the integration itself:

- **200** — request succeeded. Verify `ok: true` and real Google data in the JSON.
- **502** — Google returned an error, cURL could not connect, the response was invalid JSON, or required rating fields were missing. Check the sanitized PHP log for the upstream status or cURL error.
- **503** — check the log for missing, unreadable, invalid or misplaced private configuration; missing PHP cURL; cURL setup failure; or rate-limit session startup failure.
- **405** — the endpoint accepts GET only.

If configuration errors appear, verify the exact filename and location first. If the log reports an upstream API status, address the Google Cloud issue indicated by its status/code. Never solve a connectivity problem by putting the key in frontend code or weakening TLS verification.

## 7. Request and data handling

- The browser loads reviews lazily when the Client Trust section nears the viewport, and makes one request per page view.
- The PHP endpoint makes one Places API (New) Place Details request with the field mask `displayName,rating,userRatingCount,reviews,googleMapsUri,googleMapsLinks.reviewsUri,googleMapsLinks.writeAReviewUri` and returns at most five reviews.
- Review content is not persisted or cached by this integration. Do not add a database, file cache, local storage, or service-worker cache for Google review content.
- Google attribution and reviewer attribution are retained. Follow Google's [Places API policies](https://developers.google.com/maps/documentation/places/web-service/policies) and [Place Details (New) documentation](https://developers.google.com/maps/documentation/places/web-service/place-details).
