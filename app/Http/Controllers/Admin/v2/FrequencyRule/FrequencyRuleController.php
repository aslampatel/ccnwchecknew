<?php

namespace App\Http\Controllers\Admin\v2\FrequencyRule;

use App\Http\Controllers\Controller;
use App\Models\FrequencyRule;
use Request;

class FrequencyRuleController extends Controller
{
    public function __construct()
    {
    }


    public function index(Request $request)
    {
        $rules =  FrequencyRule::get();
        foreach ($rules as $rule) {
            $rule->append('rule_text');
        }

        return $rules;
    }
}
