# Cleardock

Cleardock in Bangkok: For wholesale in Bangkok, Cleardock uses Route Planner Wholesale instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Cleardock](docs/screenshots/dashboard.svg)

Route Planner Wholesale is the wholesale desk Cleardock runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cleardock
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0824`
- Three roles: owner, lead, and floor
- Sample rows that name Cleardock and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 924 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cleardock uses Route Planner Wholesale to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0824`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cleardock only.

## Books

### Route Planner Wholesale

Table `b0824_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Route Planner Wholesale record 1 · Hana Chen Cleardock · Cleardock · 1296.00
- Route Planner Wholesale record 2 · Kenji Wong Cleardock · Cleardock · 1320.00
- Route Planner Wholesale record 3 · Mei Chen Cleardock · Cleardock · 1344.00
- Route Planner Wholesale record 4 · Sora Wong Cleardock · Cleardock · 1368.00

### Accounts · Route Planner Wholesale

Table `b0824_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Route Planner Wholesale party 1 · Minh Chen Cleardock · Cleardock · 1307.00
- Route Planner Wholesale party 2 · Aya Wong Cleardock · Cleardock · 1331.00
- Route Planner Wholesale party 3 · Wei Chen Cleardock · Cleardock · 1355.00
- Route Planner Wholesale party 4 · Haruto Wong Cleardock · Cleardock · 1379.00

### Money · Cleardock

Table `b0824_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Route Planner Wholesale cash 1 · Linh Chen Cleardock · Cleardock · 1318.00
- Route Planner Wholesale cash 2 · Jiwoo Wong Cleardock · Cleardock · 1342.00
- Route Planner Wholesale cash 3 · An Chen Cleardock · Cleardock · 1366.00
- Route Planner Wholesale cash 4 · Riku Wong Cleardock · Cleardock · 1390.00

### Crew · Bangkok

Table `b0824_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Route Planner Wholesale crew 1 · Hana Chen Cleardock · Cleardock · 1329.00
- Route Planner Wholesale crew 2 · Kenji Wong Cleardock · Cleardock · 1353.00
- Route Planner Wholesale crew 3 · Mei Chen Cleardock · Cleardock · 1377.00
- Route Planner Wholesale crew 4 · Sora Wong Cleardock · Cleardock · 1401.00

### Suppliers · Route Planner Wholesale

Table `b0824_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Route Planner Wholesale supply 1 · Minh Chen Cleardock · Cleardock · 1340.00
- Route Planner Wholesale supply 2 · Aya Wong Cleardock · Cleardock · 1364.00
- Route Planner Wholesale supply 3 · Wei Chen Cleardock · Cleardock · 1388.00
- Route Planner Wholesale supply 4 · Haruto Wong Cleardock · Cleardock · 1412.00

### Diary · Cleardock

Table `b0824_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Route Planner Wholesale diary 1 · Linh Chen Cleardock · Cleardock · 1351.00
- Route Planner Wholesale diary 2 · Jiwoo Wong Cleardock · Cleardock · 1375.00
- Route Planner Wholesale diary 3 · An Chen Cleardock · Cleardock · 1399.00
- Route Planner Wholesale diary 4 · Riku Wong Cleardock · Cleardock · 1423.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cleardock Owner | admin@example.com | password | Every book, settings, and users |
| Hana Chen Cleardock | manager@route-planner-wholesale.test | password | Money, crew, and suppliers |
| Kenji Wong Cleardock | staff@route-planner-wholesale.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Route Planner Wholesale**. The first sample already there is “Route Planner Wholesale record 1 · Hana Chen Cleardock · Cleardock”.
3. The lead checks **Money · Cleardock** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Route Planner Wholesale**.
5. The day closes with a line on **Diary · Cleardock**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cleardock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cleardock uses it for the desk assistant: draft a reply, summarize **Diary · Cleardock**, or turn a wholesale note into a customer message in the language of Thailand.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Cleardock uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `CLEA-0824`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Route Planner Wholesale stay readable in the local script. A post, a knowledge article, or a record title from **Route Planner Wholesale** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cleardock in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

