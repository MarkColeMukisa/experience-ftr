# Project Development Cycle

This document explains how the project was put together based on the current codebase, what happens during the full request cycle, and why the date calculation is implemented with calendar-aware logic instead of a raw subtraction like `now() - $startDate`.

## Important note

This is an explanation inferred from the finished code, tests, and structure in the repository. Where I describe the order in which things likely came first, that is an informed reconstruction from the implementation.

## What the project is

This project is a small Laravel application whose only job is to calculate developer experience from a single start date.

The user gives the app a `start_date`, and the app returns:

- years
- months
- days
- total months
- the normalized start date used
- the normalized current date used

That makes it a good example of a focused Laravel app with:

- one screen
- one business rule
- one service class for the calculation
- one request class for validation
- tests around both the calculation itself and the page behavior

## What likely came first

The cleanest reading of this codebase is that the development flow was probably this:

1. Define the project goal.
2. Decide the input and output.
3. Isolate the calculation into a service.
4. Add a lightweight value object for the result.
5. Add request validation so the input is always safe.
6. Wire the service into a controller and route.
7. Render the result in a single Blade page.
8. Add tests to lock the behavior.
9. Polish the UI and presentation.

That order matches the structure of the app well because the UI is thin, while the calculation logic is kept reusable and independently testable.

## Step 1: define the job of the app

The first important decision was to keep the app very narrow:

- input: one date
- process: compare that date to today
- output: a human-readable experience breakdown

This matters because once the project is framed that way, the architecture becomes obvious. There is no need for a database model, no complex workflow, and no API layer. The calculation is the center of the project.

## Step 2: decide what should be calculated

The app does not only return "number of days since start date". It returns a calendar-style experience breakdown:

- `6 years, 2 months`
- `74 total months`
- `10 days` as the remaining day portion

That means the calculation is not just "find seconds between two timestamps". It is "find the elapsed calendar period between two dates".

That distinction is the reason the implementation does not use a naive subtraction.

## Step 3: isolate business logic in a service

The core logic lives in [app/Services/ExperienceCalculator.php](C:\laravel\experience-ftr\app\Services\ExperienceCalculator.php).

That was the correct early move because it keeps the controller small and makes the rule reusable and testable without going through HTTP.

The service does three key things:

1. Normalize the start date to the start of its day.
2. Normalize the current date to the start of its day.
3. Use Carbon's calendar diff to get years, months, and days.

The important lines are conceptually:

```php
$normalizedStartDate = CarbonImmutable::instance($startDate)->startOfDay();
$normalizedCurrentDate = CarbonImmutable::instance($currentDate ?? now())->startOfDay();

$difference = $normalizedStartDate->diff($normalizedCurrentDate);
```

This is calendar math, not raw timestamp math.

## Step 4: return a structured result, not loose arrays

Instead of returning an array from the service, the app returns an `ExperienceBreakdown` object in [app/Support/ExperienceBreakdown.php](C:\laravel\experience-ftr\app\Support\ExperienceBreakdown.php).

That likely came soon after the service, because once you know the app needs years, months, days, total months, and display strings, a value object becomes cleaner than passing scattered variables around.

This class does two useful jobs:

- stores the calculated values
- formats the human-readable period through `formattedPeriod()`

That is why the Blade view can stay simple and just call:

```php
$experience?->formattedPeriod()
```

instead of rebuilding formatting rules in the template.

## Step 5: validate before calculating

The request validation lives in [app/Http/Requests/CalculateExperienceRequest.php](C:\laravel\experience-ftr\app\Http\Requests\CalculateExperienceRequest.php).

This likely came before or alongside the controller wiring, because the app should reject invalid dates before the service runs.

The validation rules enforce that:

- `start_date` is required
- it matches `Y-m-d`
- it must be before or equal to today

That last rule is important because experience cannot start in the future.

## Step 6: wire the HTTP flow

The routes in [routes/web.php](C:\laravel\experience-ftr\routes\web.php) define a very small request cycle:

- `GET /` shows the form
- `POST /` validates input and computes the result

The controller in [app/Http/Controllers/ExperienceCalculatorController.php](C:\laravel\experience-ftr\app\Http\Controllers\ExperienceCalculatorController.php) keeps the flow thin:

- `index()` renders an empty calculator state
- `store()` receives a validated request, parses the date, calls the service, and returns the same view with results

This is a deliberate Laravel pattern:

- validation stays in the form request
- business logic stays in the service
- the controller only coordinates

## Step 7: render one focused UI

The Blade page in [resources/views/experience-calculator.blade.php](C:\laravel\experience-ftr\resources\views\experience-calculator.blade.php) appears to have come after the core backend shape was settled.

That is a sensible order because the UI depends on knowing:

- which values exist
- how errors are shown
- what the result object exposes

The page does three jobs:

1. collect the start date
2. submit it to the POST route
3. display the returned breakdown

The UI is intentionally presentation-only. It does not calculate anything itself.

## Step 8: lock behavior with tests

Two test layers show the intended development discipline.

### Unit tests

[tests/Unit/ExperienceCalculatorTest.php](C:\laravel\experience-ftr\tests\Unit\ExperienceCalculatorTest.php) tests the service directly.

That is where the exact calculation contract is pinned:

- `2020-01-15` to `2026-03-25` becomes `6 years, 2 months, 10 days`
- total months become `74`
- short durations fall back to days like `5 days`

These tests prove the business rule independent of the UI.

### Feature tests

[tests/Feature/ExperienceCalculatorPageTest.php](C:\laravel\experience-ftr\tests\Feature\ExperienceCalculatorPageTest.php) tests the web flow.

Those tests verify that:

- the page loads
- a valid date produces the expected rendered output
- a future date is rejected

The feature tests also freeze time with `CarbonImmutable::setTestNow('2026-03-25')`, which is important because date-based apps become unstable if "today" is not controlled in tests.

## Full request cycle from start to finish

This is the full runtime cycle of the app:

1. The browser loads `GET /`.
2. The controller returns the calculator view with no result yet.
3. The user enters `start_date`.
4. The form submits `POST /`.
5. `CalculateExperienceRequest` validates the date.
6. The controller extracts the date from the request.
7. The controller passes that date to `ExperienceCalculator`.
8. The service normalizes both dates to `startOfDay()`.
9. The service computes the calendar difference with Carbon.
10. The service returns an `ExperienceBreakdown`.
11. The controller sends that object back to the same Blade view.
12. The page renders years, months, days, total months, and the formatted date labels.

That is the entire project cycle in one pass.

## Why it is not `now() - $startDate`

This is the most important part.

At first glance, it can look like experience should just be:

```php
now() - $startDate
```

or:

```php
now()->diffInDays($startDate)
```

But that would not represent the kind of answer this project wants to show.

### Reason 1: the app needs calendar units, not raw elapsed time

The output is in:

- years
- months
- days

Months do not have a fixed number of days. Years do not have a fixed number of days either because of leap years.

So if you subtract timestamps and then try to convert the result into years and months, you will be approximating calendar time, not measuring it correctly.

This app needs the actual calendar difference between two dates.

Example:

- from `2020-01-15` to `2026-03-25`

The app wants:

- `6 years`
- `2 months`
- `10 days`

That is not something a plain numeric subtraction naturally expresses.

### Reason 2: time-of-day should not affect experience days

If the user started on `2020-01-15`, the project treats that as a date, not a timestamp with hours, minutes, and seconds.

If you use `now()` directly without normalization, then the current clock time can change the outcome.

For example:

- start date saved as `2020-01-15 00:00:00`
- current time is `2026-03-25 08:13:00`

That introduces partial-day time data into a calculation that is supposed to be date-based.

By calling `startOfDay()` on both values, the service makes the comparison fair:

- `2020-01-15 00:00:00`
- `2026-03-25 00:00:00`

Now the answer depends only on the dates, not the hour the user submitted the form.

### Reason 3: the app is using a date input, not a datetime input

The form field is:

```html
<input type="date" name="start_date">
```

That means the user is giving only a date.

Since the input has no time component, the backend should not pretend there is one. Normalizing both values to the start of the day keeps the calculation aligned with the form's meaning.

### Reason 4: raw subtraction gives one number, but the UI needs multiple meaningful values

The UI shows:

- formatted period
- total months
- separate year, month, and day boxes
- started on
- as of

A raw subtraction gives only an undifferentiated elapsed duration unless you do extra conversion work afterward. Carbon's date diff already gives the app the structure it actually needs.

## Why `startOfDay()` is important

This line is one of the most intentional parts of the project:

```php
$normalizedCurrentDate = CarbonImmutable::instance($currentDate ?? now())->startOfDay();
```

It prevents subtle errors such as:

- different answers in the morning and evening for the same calendar date
- partial-day effects in what should be a date-only calculation
- inconsistent display when tests or local environments use different times

The same applies to the start date normalization.

## Why `CarbonImmutable` is used

The service converts both dates into `CarbonImmutable`.

That is a safe choice because:

- immutable dates reduce accidental mutation
- each operation returns a new value
- the calculation becomes easier to reason about

For a small app like this, it keeps date handling predictable.

## Why `diff()` was the right method here

The service uses:

```php
$difference = $normalizedStartDate->diff($normalizedCurrentDate);
```

That returns a calendar-aware interval object whose properties include:

- `y`
- `m`
- `d`

Those map directly to the UI and to the result object.

This is more correct for this problem than starting with a total number of days and trying to reverse-engineer years and months later.

## Why total months is calculated separately

The app computes total months as:

```php
($difference->y * 12) + $difference->m
```

That is deliberate.

The project treats "total months" as complete elapsed months, not "months plus a fraction from the day count". So:

- `6 years, 2 months, 10 days`

becomes:

- `74 total months`

not `74.33...`

That matches how people usually talk about experience.

## Why the result falls back to days for short periods

In `ExperienceBreakdown::formattedPeriod()`, if years and months are both zero, the app returns days instead.

That is why:

- `5 days`

is shown instead of:

- `0 years, 0 months`

This is a presentation decision that makes the result feel human.

## Architecture summary

Each part of the project has one responsibility:

- route: expose entry points
- form request: validate user input
- controller: coordinate the request/response flow
- service: perform the calculation
- value object: carry and format the result
- Blade view: present the result
- tests: lock behavior

That separation is probably the strongest design choice in the whole project.

## If the app had used naive subtraction

If the project had used something like:

```php
$seconds = now()->timestamp - $startDate->timestamp;
```

it would create several problems:

- it would be a timestamp problem, not a calendar problem
- converting that into years and months would be approximate
- time-of-day would leak into the result
- leap years and month lengths would complicate the math
- the code would be harder to explain and trust

For this project, that would be a weaker design.

## Final takeaway

The project appears to have been built in the right order:

1. decide the single responsibility of the app
2. define the expected output
3. isolate the calculation in a service
4. structure the result in a value object
5. validate input with a form request
6. wire a small controller and two routes
7. render a focused Blade page
8. protect everything with unit and feature tests

And the key calculation decision was also correct:

It is not `now() - $startDate` because the project is measuring calendar experience by date, not raw elapsed seconds by timestamp.

That is why it normalizes both dates to the start of the day and uses Carbon's calendar `diff()` to produce meaningful years, months, and days.
