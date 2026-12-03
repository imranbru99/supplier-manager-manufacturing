# Velvethouse

Supplier Manager Manufacturing at Velvethouse is how a Riyadh plant opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Velvethouse](docs/screenshots/dashboard.svg)

Supplier Manager Manufacturing is the manufacturing desk Velvethouse runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvethouse
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0164`
- Three roles: owner, lead, and floor
- Sample rows that name Velvethouse and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 264 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvethouse uses Supplier Manager Manufacturing to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0164`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvethouse only.

## Books

### Supplier Manager Manufacturing

Table `b0164_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Supplier Manager Manufacturing record 1 · Omar Hassan Velvethouse · Velvethouse · 3156.00
- Supplier Manager Manufacturing record 2 · Layla Aziz Velvethouse · Velvethouse · 3180.00
- Supplier Manager Manufacturing record 3 · Hassan Hassan Velvethouse · Velvethouse · 3204.00
- Supplier Manager Manufacturing record 4 · Yara Aziz Velvethouse · Velvethouse · 3228.00

### Accounts · Supplier Manager Manufacturing

Table `b0164_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Channel** (`channel_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Supplier Manager Manufacturing party 1 · Karim Hassan Velvethouse · Velvethouse · 3167.00
- Supplier Manager Manufacturing party 2 · Hiba Aziz Velvethouse · Velvethouse · 3191.00
- Supplier Manager Manufacturing party 3 · Samir Hassan Velvethouse · Velvethouse · 3215.00
- Supplier Manager Manufacturing party 4 · Dina Aziz Velvethouse · Velvethouse · 3239.00

### Money · Velvethouse

Table `b0164_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Supplier Manager Manufacturing cash 1 · Rashid Hassan Velvethouse · Velvethouse · 3178.00
- Supplier Manager Manufacturing cash 2 · Salma Aziz Velvethouse · Velvethouse · 3202.00
- Supplier Manager Manufacturing cash 3 · Farid Hassan Velvethouse · Velvethouse · 3226.00
- Supplier Manager Manufacturing cash 4 · Amira Aziz Velvethouse · Velvethouse · 3250.00

### Crew · Riyadh

Table `b0164_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Supplier Manager Manufacturing crew 1 · Omar Hassan Velvethouse · Velvethouse · 3189.00
- Supplier Manager Manufacturing crew 2 · Layla Aziz Velvethouse · Velvethouse · 3213.00
- Supplier Manager Manufacturing crew 3 · Hassan Hassan Velvethouse · Velvethouse · 3237.00
- Supplier Manager Manufacturing crew 4 · Yara Aziz Velvethouse · Velvethouse · 3261.00

### Suppliers · Supplier Manager Manufacturing

Table `b0164_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Supplier Manager Manufacturing supply 1 · Karim Hassan Velvethouse · Velvethouse · 3200.00
- Supplier Manager Manufacturing supply 2 · Hiba Aziz Velvethouse · Velvethouse · 3224.00
- Supplier Manager Manufacturing supply 3 · Samir Hassan Velvethouse · Velvethouse · 3248.00
- Supplier Manager Manufacturing supply 4 · Dina Aziz Velvethouse · Velvethouse · 3272.00

### Diary · Velvethouse

Table `b0164_diary`.

- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Supplier Manager Manufacturing diary 1 · Rashid Hassan Velvethouse · Velvethouse · 3211.00
- Supplier Manager Manufacturing diary 2 · Salma Aziz Velvethouse · Velvethouse · 3235.00
- Supplier Manager Manufacturing diary 3 · Farid Hassan Velvethouse · Velvethouse · 3259.00
- Supplier Manager Manufacturing diary 4 · Amira Aziz Velvethouse · Velvethouse · 3283.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvethouse Owner | admin@example.com | password | Every book, settings, and users |
| Omar Hassan Velvethouse | manager@supplier-manager-manufacturing.test | password | Money, crew, and suppliers |
| Layla Aziz Velvethouse | staff@supplier-manager-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Manufacturing**. The first sample already there is “Supplier Manager Manufacturing record 1 · Omar Hassan Velvethouse · Velvethouse”.
3. The lead checks **Money · Velvethouse** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Supplier Manager Manufacturing**.
5. The day closes with a line on **Diary · Velvethouse**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvethouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvethouse uses it for the desk assistant: draft a reply, summarize **Diary · Velvethouse**, or turn a manufacturing note into a customer message in the language of Saudi Arabia.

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

Velvethouse uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `VELV-0164`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvethouse in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

