# Summitfield

Agency Payroll at Summitfield is how a Paris office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Summitfield](docs/screenshots/dashboard.svg)

Agency Payroll is the professional services desk Summitfield runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitfield
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0660`
- Three roles: owner, lead, and floor
- Sample rows that name Summitfield and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 760 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitfield uses Agency Payroll to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0660`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitfield only.

## Books

### Agency Payroll

Table `b0660_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Deductions** (`deduction_amt`, decimal)
- **Billable** (`billable`, bool)
- **Window start** (`window_start`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Agency Payroll record 1 · Elena Horvat Summitfield · Summitfield · 2980.00
- Agency Payroll record 2 · Jonas Silva Summitfield · Summitfield · 3004.00
- Agency Payroll record 3 · Ines Horvat Summitfield · Summitfield · 3028.00
- Agency Payroll record 4 · Hugo Silva Summitfield · Summitfield · 3052.00

### Accounts · Agency Payroll

Table `b0660_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Agency Payroll party 1 · Greta Horvat Summitfield · Summitfield · 2991.00
- Agency Payroll party 2 · Luca Silva Summitfield · Summitfield · 3015.00
- Agency Payroll party 3 · Freya Horvat Summitfield · Summitfield · 3039.00
- Agency Payroll party 4 · Mateo Silva Summitfield · Summitfield · 3063.00

### Money · Summitfield

Table `b0660_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Agency Payroll cash 1 · Clara Horvat Summitfield · Summitfield · 3002.00
- Agency Payroll cash 2 · Soren Silva Summitfield · Summitfield · 3026.00
- Agency Payroll cash 3 · Petra Horvat Summitfield · Summitfield · 3050.00
- Agency Payroll cash 4 · Nolan Silva Summitfield · Summitfield · 3074.00

### Crew · Paris

Table `b0660_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Agency Payroll crew 1 · Elena Horvat Summitfield · Summitfield · 3013.00
- Agency Payroll crew 2 · Jonas Silva Summitfield · Summitfield · 3037.00
- Agency Payroll crew 3 · Ines Horvat Summitfield · Summitfield · 3061.00
- Agency Payroll crew 4 · Hugo Silva Summitfield · Summitfield · 3085.00

### Suppliers · Agency Payroll

Table `b0660_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)

Sample rows already loaded:

- Agency Payroll supply 1 · Greta Horvat Summitfield · Summitfield · 3024.00
- Agency Payroll supply 2 · Luca Silva Summitfield · Summitfield · 3048.00
- Agency Payroll supply 3 · Freya Horvat Summitfield · Summitfield · 3072.00
- Agency Payroll supply 4 · Mateo Silva Summitfield · Summitfield · 3096.00

### Diary · Summitfield

Table `b0660_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Agency Payroll diary 1 · Clara Horvat Summitfield · Summitfield · 3035.00
- Agency Payroll diary 2 · Soren Silva Summitfield · Summitfield · 3059.00
- Agency Payroll diary 3 · Petra Horvat Summitfield · Summitfield · 3083.00
- Agency Payroll diary 4 · Nolan Silva Summitfield · Summitfield · 3107.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitfield Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Summitfield | manager@agency-payroll.test | password | Money, crew, and suppliers |
| Jonas Silva Summitfield | staff@agency-payroll.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Payroll**. The first sample already there is “Agency Payroll record 1 · Elena Horvat Summitfield · Summitfield”.
3. The lead checks **Money · Summitfield** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Agency Payroll**.
5. The day closes with a line on **Diary · Summitfield**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitfield uses it for the desk assistant: draft a reply, summarize **Diary · Summitfield**, or turn a professional services note into a customer message in the language of France.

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

Summitfield uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `SUMM-0660`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Payroll stay readable in the local script. A post, a knowledge article, or a record title from **Agency Payroll** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitfield in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

