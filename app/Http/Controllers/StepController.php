<?php

namespace App\Http\Controllers;

use App\Models\Step;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StepController extends Controller
{
    public function update(Step $step)
    {
        $step->update(['completed' => ! $step->completed]);

        return back();
    }
}
