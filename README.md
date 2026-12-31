# PhotoID: Shopify Metafield Manager

![PhotoID: Shopify Metafield Manager](Gemini_Generated_Image_5d527ceafe7e6b9b.jpeg)

A Shopify app built with Laravel that adds a required agreement checkbox to the cart and works with shop metafields through the Shopify Admin API.

**[Open live demo](https://mohsin-azhar024.github.io/Portfolio-Moshin-Azhar/demo-photoid.html)** (simulated shop that runs in the browser, no Shopify account needed)

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![Shopify](https://img.shields.io/badge/Shopify-App-7AB55C?logo=shopify&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Storefront-F7DF1E?logo=javascript&logoColor=black)

## Overview

Some shops need customers to confirm a condition before they pay. This project combines an embedded Laravel app with a theme extension: the storefront script asks for the confirmation, and the backend creates, reads and updates JSON metafields of the shop.

## Features

- Agreement checkbox inserted into the cart page or cart drawer
- Checkout is paused until the customer agrees
- Popup with Save and Cancel if the box is not ticked, then checkout continues automatically
- Metafield create, read and update through the Shopify Admin REST API
- App routes protected by Shopify authentication (`verify.shopify` middleware)

## How it works

```mermaid
flowchart TD
    A[Customer clicks checkout] --> B{Checkbox ticked?}
    B -- Yes --> C[Shopify checkout]
    B -- No --> D[Agreement popup]
    D -- Agree and save --> C
    D -- Cancel --> E[Back to cart]
```

## App routes

| Route | Purpose |
| --- | --- |
| `/` | App home inside the Shopify admin |
| `/metafields` | Create a JSON metafield in the `photoId` namespace with an example value, unless it already exists |
| `/getmetafields` | Read the metafield and show it in the app |
| `/updateMetafieldData?m_id=...&name=...` | Check both values and update the metafield of the current shop |

## Where to look in the code

| Path | Purpose |
| --- | --- |
| `app/Http/Controllers/PhotoidController.php` | Metafield logic and Shopify API calls |
| `extensions/photoid-ext/assets/party-button.js` | Cart checkbox, popup and checkout control |
| `extensions/photoid-ext/blocks/` | Theme app extension block |
| `routes/web.php` | Protected app routes |
| `tests/Feature/MetafieldTest.php` | Tests for reading, creating and updating the metafield |

## Getting started

You need PHP 8.1 or newer, Composer, Node.js, a database, and a Shopify Partner account with a development store.

```bash
git clone https://github.com/Mohsin-Azhar024/PhotoID-Custom-Shopify-Metafield-Manager.git
cd PhotoID-Custom-Shopify-Metafield-Manager
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Add your database settings and Shopify app credentials to `.env`, then run:

```bash
php artisan migrate
php artisan serve
```

Never commit real API credentials.

## Tests

```bash
php artisan test
```

The tests use a simulated Shopify API, so no shop and no credentials are needed.

## Status

This is a development version. The next step is a settings form so that merchants can edit the metafield values.

## Author

**Malik Mohsin Azhar**
M.Sc. Digital Sciences student, TH Köln
GitHub: [Mohsin-Azhar024](https://github.com/Mohsin-Azhar024)
