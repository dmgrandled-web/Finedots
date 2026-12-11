# private/ (local only, never committed)

Configuration and secrets for running both applications locally. Git ignores everything in
this folder except this README.

- `finedots-cms.php`: local settings read by the website (`public_html/`) and the WMS (`wms/`):
  database `fd_cms_dev`, `'enabled' => true`, `'public_enabled' => true`,
  `'wms_base_url' => 'http://127.0.0.1:8001'`, `'public_site_url' => 'http://127.0.0.1:8000'`.
  Templates: `docs/cms/wms-private-config.example.php` and `docs/cms/finedots-cms.example.php`.
- `cms-cache/`: the website's content cache (created automatically).

On Hostinger the website and the WMS (public_html/wms/) share
`/home/u809267209/domains/finedots.in/private/`, outside public_html
(see `docs/cms/WMS-DEPLOYMENT.md`). Never put real credentials in Git.
