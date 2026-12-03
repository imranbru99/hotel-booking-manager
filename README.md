# Northmill

Northmill's Hotel Booking Manager is the hospitality record: a customer, a job, a price, and the person who did the work.

![Dashboard of Northmill](docs/screenshots/dashboard.svg)

Hotel Booking Manager is the hospitality desk Northmill runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northmill
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0551`
- Three roles: owner, lead, and floor
- Sample rows that name Northmill and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 651 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northmill uses Hotel Booking Manager to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0551`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northmill only.

## Books

### Hotel Booking Manager

Table `b0551_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Hotel Booking Manager record 1 · Elena Berg Northmill · Northmill · 909.00
- Hotel Booking Manager record 2 · Jonas Rossi Northmill · Northmill · 933.00
- Hotel Booking Manager record 3 · Ines Berg Northmill · Northmill · 957.00
- Hotel Booking Manager record 4 · Hugo Rossi Northmill · Northmill · 981.00

### Accounts · Hotel Booking Manager

Table `b0551_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Hotel Booking Manager party 1 · Greta Berg Northmill · Northmill · 920.00
- Hotel Booking Manager party 2 · Luca Rossi Northmill · Northmill · 944.00
- Hotel Booking Manager party 3 · Freya Berg Northmill · Northmill · 968.00
- Hotel Booking Manager party 4 · Mateo Rossi Northmill · Northmill · 992.00

### Money · Northmill

Table `b0551_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Hotel Booking Manager cash 1 · Clara Berg Northmill · Northmill · 931.00
- Hotel Booking Manager cash 2 · Soren Rossi Northmill · Northmill · 955.00
- Hotel Booking Manager cash 3 · Petra Berg Northmill · Northmill · 979.00
- Hotel Booking Manager cash 4 · Nolan Rossi Northmill · Northmill · 1003.00

### Crew · Sydney

Table `b0551_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Hotel Booking Manager crew 1 · Elena Berg Northmill · Northmill · 942.00
- Hotel Booking Manager crew 2 · Jonas Rossi Northmill · Northmill · 966.00
- Hotel Booking Manager crew 3 · Ines Berg Northmill · Northmill · 990.00
- Hotel Booking Manager crew 4 · Hugo Rossi Northmill · Northmill · 1014.00

### Suppliers · Hotel Booking Manager

Table `b0551_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Hotel Booking Manager supply 1 · Greta Berg Northmill · Northmill · 953.00
- Hotel Booking Manager supply 2 · Luca Rossi Northmill · Northmill · 977.00
- Hotel Booking Manager supply 3 · Freya Berg Northmill · Northmill · 1001.00
- Hotel Booking Manager supply 4 · Mateo Rossi Northmill · Northmill · 1025.00

### Diary · Northmill

Table `b0551_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Hotel Booking Manager diary 1 · Clara Berg Northmill · Northmill · 964.00
- Hotel Booking Manager diary 2 · Soren Rossi Northmill · Northmill · 988.00
- Hotel Booking Manager diary 3 · Petra Berg Northmill · Northmill · 1012.00
- Hotel Booking Manager diary 4 · Nolan Rossi Northmill · Northmill · 1036.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northmill Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Northmill | manager@hotel-booking-manager.test | password | Money, crew, and suppliers |
| Jonas Rossi Northmill | staff@hotel-booking-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Booking Manager**. The first sample already there is “Hotel Booking Manager record 1 · Elena Berg Northmill · Northmill”.
3. The lead checks **Money · Northmill** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Hotel Booking Manager**.
5. The day closes with a line on **Diary · Northmill**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northmill uses it for the desk assistant: draft a reply, summarize **Diary · Northmill**, or turn a hospitality note into a customer message in the language of Australia.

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

Northmill uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `NORT-0551`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Booking Manager stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Booking Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northmill in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

