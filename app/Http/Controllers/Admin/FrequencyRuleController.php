<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\FrequencyRequests\CreateFrequency;
use App\Http\Requests\FrequencyRequests\UpdateFrequency;
use Recurr\Transformer\TextTransformer;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FrequencyRule;
use Recurr\Rule;
use Auth;
use Yajra\DataTables\DataTables;

class FrequencyRuleController extends Controller
{
    /**
     * An instance of the rule
     *
     * @var Recurr\Rule
     */
    protected $rule;

    /**
     * An instance of the text transformer
     *
     * @var Recurr\Transformer\TextTransformer
     */
    protected $textTransformer;

    /**
     * Create a new controller instance
     *
     * @param  Recurr\Rule
     * @param  Recurr\Transformer\TextTransformer
     * @return void
     */
    public function __construct(Rule $rule, TextTransformer $textTransformer)
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive']);

        // $this->middleware('can:update,client')->only('edit');

        // Store an instance of the recurrance Rule
        $this->rule = $rule;

        // Store an instance of the text transformer
        $this->textTransformer = $textTransformer;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateFrequency $request)
    {
        // Create a new frequency rule and attach to selected user company
        $frequency = FrequencyRule::create($request->input('frequency') + [
            'company_id' => Auth::user()->companyChoice->company_id,
            'text' => $this->textTransformer->transform($this->createRule($request))
        ]);

        // Redirect to the show entity page
        return redirect()->route('admin.frequencies.index')
                         ->with('success', trans('messages.rules.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFrequency $request)
    {
        // Get an instance of the frequency
        $frequency = FrequencyRule::findOrFail($request->frequencyId);

        // Update and store
        $frequency->fill($request->input('frequency') + [
            'text' => $this->textTransformer->transform($this->createRule($request))
        ])->save();

        // Redirect to the show entity page
        return redirect()->route('admin.frequencies.show', $request->frequencyId)
                         ->with('success', trans('messages.rules.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // Delete the selected frequency
        FrequencyRule::findOrFail($request->frequencyId)->delete();

        // Redirect to the show client page
        return back()->with('success', trans('messages.rules.deleted'));
    }

    /**
     * Creates a  new Recurr rule object
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Recurr\Rule;
     */
    private function createRule(Request $request)
    {
        // Create a new Rule object
        if ($request->input('frequency.freq') == 'WEEKLY'){
            return $this->rule
                    ->setStartDate(new \DateTime($request->input('frequency.start')))
                    ->setUntil(new \DateTime($request->input('frequency.end')))
                    ->setFreq($request->input('frequency.freq'))
                    ->setByDay($request->input('frequency.week_days'))
                    ->setCount(0)
                    ->setInterval($request->input('frequency.interval') ?: (integer) 1);
        }else{
            return $this->rule
                    ->setStartDate(new \DateTime($request->input('frequency.start')))
                    ->setUntil(new \DateTime($request->input('frequency.end')))
                    ->setFreq($request->input('frequency.freq'))
                    ->setCount(0)
                    ->setInterval($request->input('frequency.interval') ?: (integer) 1);
        }


    }
}
