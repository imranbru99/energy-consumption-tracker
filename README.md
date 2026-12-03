# Brightforge

Oslo is where Brightforge put Energy Consumption Tracker. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Brightforge](docs/screenshots/dashboard.svg)

Energy Consumption Tracker is the manufacturing desk Brightforge runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightforge
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0206`
- Three roles: owner, lead, and floor
- Sample rows that name Brightforge and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 306 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightforge uses Energy Consumption Tracker to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0206`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightforge only.

## Books

### Energy Consumption Tracker

Table `b0206_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Energy Consumption Tracker record 1 · Elena Rossi Brightforge · Brightforge · 3954.00
- Energy Consumption Tracker record 2 · Jonas Berg Brightforge · Brightforge · 3978.00
- Energy Consumption Tracker record 3 · Ines Rossi Brightforge · Brightforge · 4002.00
- Energy Consumption Tracker record 4 · Hugo Berg Brightforge · Brightforge · 4026.00

### Accounts · Energy Consumption Tracker

Table `b0206_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Energy Consumption Tracker party 1 · Greta Rossi Brightforge · Brightforge · 3965.00
- Energy Consumption Tracker party 2 · Luca Berg Brightforge · Brightforge · 3989.00
- Energy Consumption Tracker party 3 · Freya Rossi Brightforge · Brightforge · 4013.00
- Energy Consumption Tracker party 4 · Mateo Berg Brightforge · Brightforge · 4037.00

### Money · Brightforge

Table `b0206_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Energy Consumption Tracker cash 1 · Clara Rossi Brightforge · Brightforge · 3976.00
- Energy Consumption Tracker cash 2 · Soren Berg Brightforge · Brightforge · 4000.00
- Energy Consumption Tracker cash 3 · Petra Rossi Brightforge · Brightforge · 4024.00
- Energy Consumption Tracker cash 4 · Nolan Berg Brightforge · Brightforge · 4048.00

### Crew · Oslo

Table `b0206_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Energy Consumption Tracker crew 1 · Elena Rossi Brightforge · Brightforge · 3987.00
- Energy Consumption Tracker crew 2 · Jonas Berg Brightforge · Brightforge · 4011.00
- Energy Consumption Tracker crew 3 · Ines Rossi Brightforge · Brightforge · 4035.00
- Energy Consumption Tracker crew 4 · Hugo Berg Brightforge · Brightforge · 4059.00

### Suppliers · Energy Consumption Tracker

Table `b0206_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Energy Consumption Tracker supply 1 · Greta Rossi Brightforge · Brightforge · 3998.00
- Energy Consumption Tracker supply 2 · Luca Berg Brightforge · Brightforge · 4022.00
- Energy Consumption Tracker supply 3 · Freya Rossi Brightforge · Brightforge · 4046.00
- Energy Consumption Tracker supply 4 · Mateo Berg Brightforge · Brightforge · 4070.00

### Diary · Brightforge

Table `b0206_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Energy Consumption Tracker diary 1 · Clara Rossi Brightforge · Brightforge · 4009.00
- Energy Consumption Tracker diary 2 · Soren Berg Brightforge · Brightforge · 4033.00
- Energy Consumption Tracker diary 3 · Petra Rossi Brightforge · Brightforge · 4057.00
- Energy Consumption Tracker diary 4 · Nolan Berg Brightforge · Brightforge · 4081.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Brightforge | manager@energy-consumption-tracker.test | password | Money, crew, and suppliers |
| Jonas Berg Brightforge | staff@energy-consumption-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Energy Consumption Tracker**. The first sample already there is “Energy Consumption Tracker record 1 · Elena Rossi Brightforge · Brightforge”.
3. The lead checks **Money · Brightforge** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Energy Consumption Tracker**.
5. The day closes with a line on **Diary · Brightforge**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightforge uses it for the desk assistant: draft a reply, summarize **Diary · Brightforge**, or turn a manufacturing note into a customer message in the language of Norway.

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

Brightforge uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `BRIG-0206`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Energy Consumption Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Energy Consumption Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightforge in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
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

