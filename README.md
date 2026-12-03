# Sableroom

Sableroom keeps Education Forecasting on one screen so a education team in Doha can see jobs, stock, and cash together.

![Dashboard of Sableroom](docs/screenshots/dashboard.svg)

Education Forecasting is the education desk Sableroom runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sableroom
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0395`
- Three roles: owner, lead, and floor
- Sample rows that name Sableroom and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 495 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sableroom uses Education Forecasting to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0395`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sableroom only.

## Books

### Education Forecasting

Table `b0395_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Education Forecasting record 1 · Omar Mansour Sableroom · Sableroom · 2745.00
- Education Forecasting record 2 · Layla Saleh Sableroom · Sableroom · 2769.00
- Education Forecasting record 3 · Hassan Mansour Sableroom · Sableroom · 2793.00
- Education Forecasting record 4 · Yara Saleh Sableroom · Sableroom · 2817.00

### Accounts · Education Forecasting

Table `b0395_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Learner note** (`learner_note`, text)
- **Phone** (`phone_no`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Education Forecasting party 1 · Karim Mansour Sableroom · Sableroom · 2756.00
- Education Forecasting party 2 · Hiba Saleh Sableroom · Sableroom · 2780.00
- Education Forecasting party 3 · Samir Mansour Sableroom · Sableroom · 2804.00
- Education Forecasting party 4 · Dina Saleh Sableroom · Sableroom · 2828.00

### Money · Sableroom

Table `b0395_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Education Forecasting cash 1 · Rashid Mansour Sableroom · Sableroom · 2767.00
- Education Forecasting cash 2 · Salma Saleh Sableroom · Sableroom · 2791.00
- Education Forecasting cash 3 · Farid Mansour Sableroom · Sableroom · 2815.00
- Education Forecasting cash 4 · Amira Saleh Sableroom · Sableroom · 2839.00

### Crew · Doha

Table `b0395_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Education Forecasting crew 1 · Omar Mansour Sableroom · Sableroom · 2778.00
- Education Forecasting crew 2 · Layla Saleh Sableroom · Sableroom · 2802.00
- Education Forecasting crew 3 · Hassan Mansour Sableroom · Sableroom · 2826.00
- Education Forecasting crew 4 · Yara Saleh Sableroom · Sableroom · 2850.00

### Suppliers · Education Forecasting

Table `b0395_supply`.

- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Education Forecasting supply 1 · Karim Mansour Sableroom · Sableroom · 2789.00
- Education Forecasting supply 2 · Hiba Saleh Sableroom · Sableroom · 2813.00
- Education Forecasting supply 3 · Samir Mansour Sableroom · Sableroom · 2837.00
- Education Forecasting supply 4 · Dina Saleh Sableroom · Sableroom · 2861.00

### Diary · Sableroom

Table `b0395_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Education Forecasting diary 1 · Rashid Mansour Sableroom · Sableroom · 2800.00
- Education Forecasting diary 2 · Salma Saleh Sableroom · Sableroom · 2824.00
- Education Forecasting diary 3 · Farid Mansour Sableroom · Sableroom · 2848.00
- Education Forecasting diary 4 · Amira Saleh Sableroom · Sableroom · 2872.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sableroom Owner | admin@example.com | password | Every book, settings, and users |
| Omar Mansour Sableroom | manager@education-forecasting.test | password | Money, crew, and suppliers |
| Layla Saleh Sableroom | staff@education-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Education Forecasting**. The first sample already there is “Education Forecasting record 1 · Omar Mansour Sableroom · Sableroom”.
3. The lead checks **Money · Sableroom** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Education Forecasting**.
5. The day closes with a line on **Diary · Sableroom**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sableroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sableroom uses it for the desk assistant: draft a reply, summarize **Diary · Sableroom**, or turn a education note into a customer message in the language of Qatar.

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

Sableroom uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `SABL-0395`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Education Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Education Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sableroom in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

