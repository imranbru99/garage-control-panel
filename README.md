# Fieldbarn

Oslo is where Fieldbarn put Garage Control Panel. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Fieldbarn](docs/screenshots/dashboard.svg)

Garage Control Panel is the automotive desk Fieldbarn runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldbarn
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0758`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldbarn and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 858 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldbarn uses Garage Control Panel to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0758`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldbarn only.

## Books

### Garage Control Panel

Table `b0758_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Garage Control Panel record 1 · Elena Lind Fieldbarn · Fieldbarn · 42.00
- Garage Control Panel record 2 · Jonas Keller Fieldbarn · Fieldbarn · 66.00
- Garage Control Panel record 3 · Ines Lind Fieldbarn · Fieldbarn · 90.00
- Garage Control Panel record 4 · Hugo Keller Fieldbarn · Fieldbarn · 114.00

### Accounts · Garage Control Panel

Table `b0758_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Garage Control Panel party 1 · Greta Lind Fieldbarn · Fieldbarn · 53.00
- Garage Control Panel party 2 · Luca Keller Fieldbarn · Fieldbarn · 77.00
- Garage Control Panel party 3 · Freya Lind Fieldbarn · Fieldbarn · 101.00
- Garage Control Panel party 4 · Mateo Keller Fieldbarn · Fieldbarn · 125.00

### Money · Fieldbarn

Table `b0758_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Garage Control Panel cash 1 · Clara Lind Fieldbarn · Fieldbarn · 64.00
- Garage Control Panel cash 2 · Soren Keller Fieldbarn · Fieldbarn · 88.00
- Garage Control Panel cash 3 · Petra Lind Fieldbarn · Fieldbarn · 112.00
- Garage Control Panel cash 4 · Nolan Keller Fieldbarn · Fieldbarn · 136.00

### Crew · Oslo

Table `b0758_crew`.

- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Garage Control Panel crew 1 · Elena Lind Fieldbarn · Fieldbarn · 75.00
- Garage Control Panel crew 2 · Jonas Keller Fieldbarn · Fieldbarn · 99.00
- Garage Control Panel crew 3 · Ines Lind Fieldbarn · Fieldbarn · 123.00
- Garage Control Panel crew 4 · Hugo Keller Fieldbarn · Fieldbarn · 147.00

### Suppliers · Garage Control Panel

Table `b0758_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Garage Control Panel supply 1 · Greta Lind Fieldbarn · Fieldbarn · 86.00
- Garage Control Panel supply 2 · Luca Keller Fieldbarn · Fieldbarn · 110.00
- Garage Control Panel supply 3 · Freya Lind Fieldbarn · Fieldbarn · 134.00
- Garage Control Panel supply 4 · Mateo Keller Fieldbarn · Fieldbarn · 158.00

### Diary · Fieldbarn

Table `b0758_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Control Panel diary 1 · Clara Lind Fieldbarn · Fieldbarn · 97.00
- Garage Control Panel diary 2 · Soren Keller Fieldbarn · Fieldbarn · 121.00
- Garage Control Panel diary 3 · Petra Lind Fieldbarn · Fieldbarn · 145.00
- Garage Control Panel diary 4 · Nolan Keller Fieldbarn · Fieldbarn · 169.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldbarn Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Fieldbarn | manager@garage-control-panel.test | password | Money, crew, and suppliers |
| Jonas Keller Fieldbarn | staff@garage-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Control Panel**. The first sample already there is “Garage Control Panel record 1 · Elena Lind Fieldbarn · Fieldbarn”.
3. The lead checks **Money · Fieldbarn** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Garage Control Panel**.
5. The day closes with a line on **Diary · Fieldbarn**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldbarn uses it for the desk assistant: draft a reply, summarize **Diary · Fieldbarn**, or turn a automotive note into a customer message in the language of Norway.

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

Fieldbarn uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `FIEL-0758`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Garage Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldbarn in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

