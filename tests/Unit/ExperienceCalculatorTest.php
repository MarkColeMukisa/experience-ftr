<?php

use App\Services\ExperienceCalculator;
use Carbon\CarbonImmutable;

test('it calculates a detailed experience breakdown', function () {
    $calculator = new ExperienceCalculator;

    $experience = $calculator->calculate(
        CarbonImmutable::parse('2020-01-15'),
        CarbonImmutable::parse('2026-03-25'),
    );

    expect($experience->years)->toBe(6)
        ->and($experience->months)->toBe(2)
        ->and($experience->days)->toBe(10)
        ->and($experience->totalMonths)->toBe(74)
        ->and($experience->formattedPeriod())->toBe('6 years, 2 months');
});

test('it falls back to days when the experience is less than a month', function () {
    $calculator = new ExperienceCalculator;

    $experience = $calculator->calculate(
        CarbonImmutable::parse('2026-03-20'),
        CarbonImmutable::parse('2026-03-25'),
    );

    expect($experience->years)->toBe(0)
        ->and($experience->months)->toBe(0)
        ->and($experience->days)->toBe(5)
        ->and($experience->formattedPeriod())->toBe('5 days');
});
