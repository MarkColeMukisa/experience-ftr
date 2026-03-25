<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateExperienceRequest;
use App\Services\ExperienceCalculator;
use Illuminate\View\View;

class ExperienceCalculatorController extends Controller
{
    public function index(): View
    {
        return view('experience-calculator', [
            'experience' => null,
            'maxDate' => today()->toDateString(),
            'startDate' => null,
        ]);
    }

    public function store(CalculateExperienceRequest $request, ExperienceCalculator $experienceCalculator): View
    {
        $startDate = $request->date('start_date', 'Y-m-d');

        return view('experience-calculator', [
            'experience' => $experienceCalculator->calculate($startDate),
            'maxDate' => today()->toDateString(),
            'startDate' => $request->string('start_date')->toString(),
        ]);
    }
}
