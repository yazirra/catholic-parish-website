# WordPress theme

Production theme for this parish site:

```
wordpress/st-parish/
```

Install via zip upload or by copying `st-parish/` into `wp-content/themes/`.

See **[docs/WORDPRESS.md](../docs/WORDPRESS.md)** for setup, Customizer branding, bulletin PDFs, and local WordPress / VS Code notes.

Build zip:

```bash
cd wordpress
zip -r st-parish-wordpress-theme.zip st-parish -x "*.DS_Store"
```
