# Beaconforge

Safety Checklist Construction at Beaconforge is how a Manila site opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Beaconforge](docs/screenshots/dashboard.svg)

Safety Checklist Construction is the construction desk Beaconforge runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconforge
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0228`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconforge and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 328 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconforge uses Safety Checklist Construction to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0228`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconforge only.

## Books

### Safety Checklist Construction

Table `b0228_record`.

- **Checklist** (`checklist_name`, string)
- **Site** (`site_name`, string)
- **Checked at** (`checked_at`, datetime)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Safety Checklist Construction record 1 · Hana Kim Beaconforge · Beaconforge · 4372.00
- Safety Checklist Construction record 2 · Kenji Park Beaconforge · Beaconforge · 4396.00
- Safety Checklist Construction record 3 · Mei Kim Beaconforge · Beaconforge · 4420.00
- Safety Checklist Construction record 4 · Sora Park Beaconforge · Beaconforge · 4444.00

### Accounts · Safety Checklist Construction

Table `b0228_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Safety Checklist Construction party 1 · Minh Kim Beaconforge · Beaconforge · 4383.00
- Safety Checklist Construction party 2 · Aya Park Beaconforge · Beaconforge · 4407.00
- Safety Checklist Construction party 3 · Wei Kim Beaconforge · Beaconforge · 4431.00
- Safety Checklist Construction party 4 · Haruto Park Beaconforge · Beaconforge · 4455.00

### Money · Beaconforge

Table `b0228_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Safety Checklist Construction cash 1 · Linh Kim Beaconforge · Beaconforge · 4394.00
- Safety Checklist Construction cash 2 · Jiwoo Park Beaconforge · Beaconforge · 4418.00
- Safety Checklist Construction cash 3 · An Kim Beaconforge · Beaconforge · 4442.00
- Safety Checklist Construction cash 4 · Riku Park Beaconforge · Beaconforge · 4466.00

### Crew · Manila

Table `b0228_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Safety Checklist Construction crew 1 · Hana Kim Beaconforge · Beaconforge · 4405.00
- Safety Checklist Construction crew 2 · Kenji Park Beaconforge · Beaconforge · 4429.00
- Safety Checklist Construction crew 3 · Mei Kim Beaconforge · Beaconforge · 4453.00
- Safety Checklist Construction crew 4 · Sora Park Beaconforge · Beaconforge · 4477.00

### Suppliers · Safety Checklist Construction

Table `b0228_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Safety Checklist Construction supply 1 · Minh Kim Beaconforge · Beaconforge · 4416.00
- Safety Checklist Construction supply 2 · Aya Park Beaconforge · Beaconforge · 4440.00
- Safety Checklist Construction supply 3 · Wei Kim Beaconforge · Beaconforge · 4464.00
- Safety Checklist Construction supply 4 · Haruto Park Beaconforge · Beaconforge · 4488.00

### Diary · Beaconforge

Table `b0228_diary`.

- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Safety Checklist Construction diary 1 · Linh Kim Beaconforge · Beaconforge · 4427.00
- Safety Checklist Construction diary 2 · Jiwoo Park Beaconforge · Beaconforge · 4451.00
- Safety Checklist Construction diary 3 · An Kim Beaconforge · Beaconforge · 4475.00
- Safety Checklist Construction diary 4 · Riku Park Beaconforge · Beaconforge · 4499.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconforge Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Beaconforge | manager@safety-checklist-construction.test | password | Money, crew, and suppliers |
| Kenji Park Beaconforge | staff@safety-checklist-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Safety Checklist Construction**. The first sample already there is “Safety Checklist Construction record 1 · Hana Kim Beaconforge · Beaconforge”.
3. The lead checks **Money · Beaconforge** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Safety Checklist Construction**.
5. The day closes with a line on **Diary · Beaconforge**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconforge uses it for the desk assistant: draft a reply, summarize **Diary · Beaconforge**, or turn a construction note into a customer message in the language of Philippines.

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

Beaconforge uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `BEAC-0228`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Safety Checklist Construction stay readable in the local script. A post, a knowledge article, or a record title from **Safety Checklist Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconforge in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

