# For Little People — Project Guide

## Overview
**For Little People** (`https://forlittlepeople.co.za`) is a South African children's book publisher and animation studio founded by **Thabisile Sambo**.

- **Canonical Local Working Folder**: `G:\My Drive\01_Six Impossible Things\Projects\For Little People\Wordpress` (all local work, builds, and Git commits must run strictly inside this folder; do not create or write files under `c:\Users\asus\git\for little people`).

The repository contains both:
1. **Custom WordPress + WooCommerce Theme** (`wp-theme/for-little-people/`): Production WordPress theme with 1-click WooCommerce store setup (`inc/flp-store-setup.php`) and official **PayFast Payment Gateway for WooCommerce** integration.
2. **Standalone Static Preview** (`index.html`, `flp-assets/`, `server.js`): Reference source and local Node preview server (`PORT=3008`).

## Store & Pricing Rules
- **Currency**: South African Rand (`ZAR`, `R`)
- **Book Prices (VAT Included — never add VAT on top)**:
  - *The Perfect Christmas* (`FLP-CHRISTMAS`): **R 280.00**
  - *I am Beautiful and So Are You!* (`FLP-BEAUTIFUL`): **R 260.00**
  - *The Story of a Hundred Dresses* (`FLP-DRESSES`): **R 260.00**
  - *The Story of Bumble the Bee* (`FLP-BUMBLE`): **R 260.00**
  - *Complete 4-Book Collector's Bundle* (`FLP-BUNDLE`): **R 940.00** (regular R 1,060.00)
- **Shipping**: Flat-rate Nationwide Courier Delivery across South Africa (`ZA`) at **R 50.00 (VAT Included)**.
- **Order Notification Recipients**: `admin@forlittlepeople.co.za`, `tsoanelomodise@gmail.com`, `tricia.modise@gmail.com`.
- **Google Tag Manager**: `GTM-PZ4CPRC8`.

## Key Commands
- **Start local preview server**: `npm start` (serves on `http://localhost:3008`)
- **Rebuild WordPress theme ZIP**: `npm run build:theme` (regenerates `wp-theme/for-little-people/`, `woocommerce-products-import.csv`, and `for-little-people-theme.zip` with POSIX forward slashes and live timestamps)

## Security & Secrets
- Never commit live PayFast Merchant Keys, Passphrases, or WordPress admin passwords into the repository. Store credentials in WordPress Admin (**WooCommerce → Settings → Payments → PayFast**) or Antigravity **Project Settings → Environment** secrets.
