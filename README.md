# Beaconfield

Addis Ababa is where Beaconfield put Professional Document Templates. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Beaconfield](docs/screenshots/dashboard.svg)

Professional Document Templates is the professional services desk Beaconfield runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconfield
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0678`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconfield and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 778 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconfield uses Professional Document Templates to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0678`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconfield only.

## Books

### Professional Document Templates

Table `b0678_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Professional Document Templates record 1 · Amara Bello Beaconfield · Beaconfield · 3322.00
- Professional Document Templates record 2 · Chika Diallo Beaconfield · Beaconfield · 3346.00
- Professional Document Templates record 3 · Kwame Bello Beaconfield · Beaconfield · 3370.00
- Professional Document Templates record 4 · Amina Diallo Beaconfield · Beaconfield · 3394.00

### Accounts · Professional Document Templates

Table `b0678_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Document Templates party 1 · Jelani Bello Beaconfield · Beaconfield · 3333.00
- Professional Document Templates party 2 · Zuri Diallo Beaconfield · Beaconfield · 3357.00
- Professional Document Templates party 3 · Kofi Bello Beaconfield · Beaconfield · 3381.00
- Professional Document Templates party 4 · Ayo Diallo Beaconfield · Beaconfield · 3405.00

### Money · Beaconfield

Table `b0678_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Professional Document Templates cash 1 · Imani Bello Beaconfield · Beaconfield · 3344.00
- Professional Document Templates cash 2 · Thabo Diallo Beaconfield · Beaconfield · 3368.00
- Professional Document Templates cash 3 · Nia Bello Beaconfield · Beaconfield · 3392.00
- Professional Document Templates cash 4 · Sefu Diallo Beaconfield · Beaconfield · 3416.00

### Crew · Addis Ababa

Table `b0678_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Professional Document Templates crew 1 · Amara Bello Beaconfield · Beaconfield · 3355.00
- Professional Document Templates crew 2 · Chika Diallo Beaconfield · Beaconfield · 3379.00
- Professional Document Templates crew 3 · Kwame Bello Beaconfield · Beaconfield · 3403.00
- Professional Document Templates crew 4 · Amina Diallo Beaconfield · Beaconfield · 3427.00

### Suppliers · Professional Document Templates

Table `b0678_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Professional Document Templates supply 1 · Jelani Bello Beaconfield · Beaconfield · 3366.00
- Professional Document Templates supply 2 · Zuri Diallo Beaconfield · Beaconfield · 3390.00
- Professional Document Templates supply 3 · Kofi Bello Beaconfield · Beaconfield · 3414.00
- Professional Document Templates supply 4 · Ayo Diallo Beaconfield · Beaconfield · 3438.00

### Diary · Beaconfield

Table `b0678_diary`.

- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Document Templates diary 1 · Imani Bello Beaconfield · Beaconfield · 3377.00
- Professional Document Templates diary 2 · Thabo Diallo Beaconfield · Beaconfield · 3401.00
- Professional Document Templates diary 3 · Nia Bello Beaconfield · Beaconfield · 3425.00
- Professional Document Templates diary 4 · Sefu Diallo Beaconfield · Beaconfield · 3449.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconfield Owner | admin@example.com | password | Every book, settings, and users |
| Amara Bello Beaconfield | manager@professional-document-templates.test | password | Money, crew, and suppliers |
| Chika Diallo Beaconfield | staff@professional-document-templates.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Document Templates**. The first sample already there is “Professional Document Templates record 1 · Amara Bello Beaconfield · Beaconfield”.
3. The lead checks **Money · Beaconfield** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Professional Document Templates**.
5. The day closes with a line on **Diary · Beaconfield**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconfield uses it for the desk assistant: draft a reply, summarize **Diary · Beaconfield**, or turn a professional services note into a customer message in the language of Ethiopia.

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

Beaconfield uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `BEAC-0678`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Document Templates stay readable in the local script. A post, a knowledge article, or a record title from **Professional Document Templates** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconfield in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

