# Experience FTR

Experience FTR is a focused Laravel portfolio micro-project that calculates developer experience from a single start date.

The app accepts a coding start date, validates that it is not in the future, and returns a clean experience breakdown showing years, months, days, total months, and the dates used for the calculation.

## Project Purpose

This project exists to demonstrate a small but well-structured Laravel application with:

- a single-purpose user interface
- request validation for date input
- a dedicated service class for reusable business logic
- a simple result model for presenting a readable experience breakdown
- feature and unit tests that cover the main behavior

## What The App Does

Users open the calculator page, choose the date they started coding, and submit the form.

The application then:

- validates the submitted start date
- compares it against the current date
- calculates elapsed years, months, and days
- derives a total month count
- renders the result back on the same page

## Technical Overview

- Laravel 13
- PHP 8.5
- Tailwind CSS 4
- Pest 4 for testing

Core application flow:

- `GET /` renders the calculator screen
- `POST /` validates the start date and computes the experience breakdown
- `App\Services\ExperienceCalculator` contains the calculation logic
- `App\Http\Requests\CalculateExperienceRequest` handles request validation

## Running The Project

Install dependencies and start the local development workflow:

```bash
composer install
npm install
composer run dev
```

If you prefer, the frontend assets can also be built separately with:

```bash
npm run build
```

## Running Tests

```bash
php artisan test --compact
```

## Why This Project Matters

This repository is intentionally small. Its purpose is not to be a large product, but to show clean Laravel structure, separation of concerns, and a polished single-screen user experience around one concrete task.
