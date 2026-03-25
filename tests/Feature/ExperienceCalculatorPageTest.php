<?php

use Carbon\CarbonImmutable;

beforeEach(function () {
    CarbonImmutable::setTestNow('2026-03-25');
});

test('the calculator page loads successfully', function () {
    $response = $this->get('/');

    $response->assertSuccessful()
        ->assertSee('Dev Experience Calculator')
        ->assertSee('Calculate developer experience');
});

test('the calculator computes the experience for a valid start date', function () {
    $response = $this->post('/', [
        'start_date' => '2020-01-15',
    ]);

    $response->assertSuccessful()
        ->assertSee('6 years, 2 months')
        ->assertSee('74')
        ->assertSee('Jan 15, 2020')
        ->assertSee('Mar 25, 2026');
});

test('the calculator rejects a future start date', function () {
    $response = $this->from('/')->post('/', [
        'start_date' => now()->addDay()->toDateString(),
    ]);

    $response->assertRedirect('/')
        ->assertSessionHasErrors(['start_date']);
});
