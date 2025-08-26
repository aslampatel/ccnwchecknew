<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}
    <!--<div class="row">-->
    <div class="col-md-12">
        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">Name</label>
            <div class="col-md-9">
                <input id="name" type="text" name="job[name]" value="{{ $job->name or old('job.name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} required>
            </div>
        </div>

        <div class="form-group col-md-6">
            <label class="col-md-3" for="type">Type</label>
            <div class="col-md-9">
                {{-- always show primary instance --}}

                <job-type :types="{{json_encode($types)}}" 
                    name="job[type_code][primary]" 
                    initial_disabled="{{$disabled ? 'disabled': ''}}" 
                    @if(isset($job)):initial_job="{{json_encode($job)}}"@endif
                >
                </job-type>
            </div>
        </div>  

        <div class="form-group col-md-6">
            <label class="col-md-3" >GC or WC</label>
            <div class="col-md-9">
                <select class="form-control select2" id="job_code" name="job[job_code]" {{ $disabled ? 'disabled' : ''}}>
                    @foreach($jobcode as $key => $job_code_val)

                    <option value="{{$job_code_val->job_code}}" @if(isset($job->job_code) && $job_code_val->job_code == $job->job_code) selected @endif>{{$job_code_val->job_code}}</option>
                   @endforeach
                </select>
            </div>
        </div>


        <div class="form-group col-md-6">
            <label class="col-md-3" for="is_credit_note">Credit Note</label>
            <div class="col-md-9">
                <is-credit-note @if(isset($job)):initial_job="{{json_encode($job)}}"@endif initial_disabled="{{ $disabled ? 'disabled' : ''}}" name="job[is_credit_note]"></is-credit-note>
            </div>
        </div>

        
     
        @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">Price</label>
            <div class="col-md-9">
                <price-field name="job[price]" initial_disabled="{{ $disabled ? 'disabled' : ''}}" @if(isset($job)):initial_job="{{json_encode($job)}}"@endif></price-field>
            </div>
        </div>

        <fixed-price-checkbox @if(isset($job)) :initial_job="{{json_encode($job)}}" @endif initial_disabled="{{ $disabled ? 'disabled' : ''}}">
        </fixed-price-checkbox>
        @endif

        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">First Service Date</label>
            <div class="col-md-9">
                {{-- <input id="first_service" type="date" name="job[first_service_date]" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ $job->first_service_date or old('job.first_service_date')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} required> --}}
                <first-date-service initial_date="{{ $job->first_service_date or old('job.first_service_date')}}" :initial_disabled="{{ json_encode($disabled)}}" name="job[first_service_date]" element-id="first_service_date"></first-date-service>
            </div>
        </div>

        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">Last Service Date</label>
            <div class="col-md-9">
                <first-date-service initial_date="{{ $job->last_service_date or old('job.last_service_date')}}" :initial_disabled="{{ json_encode($disabled)}}" name="job[last_service_date]" element-id="last_service_date"></first-date-service>
            </div>
        </div>

        @if (
                (
                    Route::currentRouteName() == 'admin.rounds.jobs.create' ||
                    Route::currentRouteName() == 'admin.rounds.jobs.edit' ||
                    Route::currentRouteName() == 'admin.rounds.jobs.show'
                )
                or
                (
                    Route::currentRouteName() == 'admin.jobs.create' ||
                    Route::currentRouteName() == 'admin.jobs.edit' ||
                    Route::currentRouteName() == 'admin.jobs.show'
                )
            )
        <div class="form-group col-md-6">
            <label class="col-md-3" for="entity">Client Entity</label>
            <div class="col-md-9">
                <select id="entity" class="form-control select2" name="job[entity_id]" {{ $disabled ? 'disabled' : ''}} required>
                    @include('includes.forms.defaultSelectOption')
                    <!-- The Edit Page -->
                    @if (isset($job) and !$disabled)
                        <!-- In case the user changes the job and submits with validation error -->
                        @if (old('job.entity_id'))
                            @foreach($clients as $client)
                                @if ($client->entities->isNotEmpty())
                                    <optgroup label="{{ $client->name }}">
                                        @foreach($client->entities as $entity)
                                            <option value="{{ $entity->id }}" {{ $entity->id ==  old('job.entity_id') ? 'selected' : '' }}>{{ $entity->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        <!-- In case the user doesn't change the frequency and submits with validation error -->
                        @else
                            @foreach($clients as $client)
                                @if ($client->entities->isNotEmpty())
                                    <optgroup label="{{ $client->name }}">
                                        @foreach($client->entities as $entity)
                                            <option value="{{ $entity->id }}" {{ $entity->id == $job->entity_id ? 'selected' : '' }}>{{ $entity->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        @endif
                    <!-- The Show Page -->
                    @elseif (isset($job) and $disabled)
                        @if ($job->entity_id)
                        <option value="{{ $job->entity_id }}" selected>{{ $job->entity->name }}</option>
                        @endif
                    <!-- The Create Page -->
                    @else
                        @foreach($clients as $client)
                            @if ($client->entities->isNotEmpty())
                                <optgroup label="{{ $client->name }}">
                                    @foreach($client->entities as $entity)
                                        <option value="{{ $entity->id }}" {{ old('job.entity_id') == $entity->id ? 'selected' : '' }}>{{ $entity->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
        @endif

        {{-- anyone can see but only client user not --}}
        @if (isset($job->id) && !Auth::user()->hasRole(["client-admin", "client-reviewer", 'vendor', 'subcontractor']))
            <div class="form-group col-md-6">
                <label class="col-md-3" >Auto Complete</label>
                <div class="col-md-9">
                    <autocomplete @if(isset($job)):initial_job="{{json_encode($job)}}"@endif name="job[auto_complete]" initial_disabled="{{$disabled? 'disabled': ''}}">
                    </autocomplete>
                </div>
            </div>
        @endif

        <div class="form-group col-md-6">
            <label class="col-md-3">Store Code</label>
            <div class="col-md-9">
                <input id="store_code" type="text" name="job[store_code]" value="{{ $job->store_code or old('job.store_code')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} />
            </div>
        </div>

        @if (Route::currentRouteName() === 'admin.jobs.create' ||
             Route::currentRouteName() === 'admin.clients.entities.jobs.create' ||
             Route::currentRouteName() === 'admin.entities.jobs.create' ||
             Route::currentRouteName() === 'admin.rounds.jobs.create'
         )

        
        <div class="form-group col-md-6">
            {{-- primary frequency rule --}}
            <label class="col-md-3" for="entity">Frequency Rule</label>
            <div class="col-md-9">
                <select id="rule" class="form-control select2" name="{{'rule[rule_id][primary]'}}" {{ $disabled ? 'disabled' : ''}}>
                    @include('includes.forms.defaultSelectOption')
                    <!-- The Create Page -->
                    @if (!isset($job))
                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}" {{ old('rule.rule_id') == $rule->id ? 'selected' : '' }}>{{ $rule->text }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="form-group col-md-6">
            <label class="col-md-3" >Auto Complete</label>
            <div class="col-md-9">
                <select class="form-control select2" id="auto_complete_select" name="job[auto_complete]">
                    <option value="1" >On</option>
                    <option value="0" selected >Off</option>
                </select>
            </div>
        </div>

        <!-- Nhi hide things -->
        <div class="form-group col-md-6" style="display:none">
            <div class="form-group">
                <label class="col-md-3" for="effective_from">Rule Effective From</label>
                <div class="col-md-9">
                    <input id="effective_from" type="text" name="rule[effective_from]" data-provide="datepicker" data-date-format="yyyy-mm-dd" class="form-control" value="{{ Carbon\Carbon::yesterday()->toDateString() }}" required>
                </div>
            </div>
        </div>

    @elseif (Route::currentRouteName() === 'admin.jobs.edit' ||
             Route::currentRouteName() === 'admin.clients.entities.jobs.edit' ||
             Route::currentRouteName() === 'admin.entities.jobs.edit' ||
             Route::currentRouteName() === 'admin.rounds.jobs.edit'
         )
        @if (isset($job) && $job->frequencyRules()->latest('effective_from')->first())
            <input hidden name="rule[effective_from]" value="{{ $job->frequencyRules()->latest('effective_from')->first()->id  }}">
        @endif
    @endif

    @if (
            (
                Route::currentRouteName() == 'admin.clients.entities.jobs.create' ||
                Route::currentRouteName() == 'admin.clients.entities.jobs.edit' ||
                Route::currentRouteName() == 'admin.clients.entities.jobs.show'
            )
            or
            (
                Route::currentRouteName() == 'admin.jobs.create' ||
                Route::currentRouteName() == 'admin.jobs.edit' ||
                Route::currentRouteName() == 'admin.jobs.show'
            )
            or
            (
                Route::currentRouteName() == 'admin.entities.jobs.create' ||
                Route::currentRouteName() == 'admin.entities.jobs.edit' ||
                Route::currentRouteName() == 'admin.entities.jobs.show'
            )
        )


        <!-- EDIT PAGE -->
        @if (isset($job) && !$disabled)
            <div class="form-group col-md-6" id="rounds">
                <label class="col-md-3" for="round_select">Round</label>
                <div class="col-md-9">
                    <select id="round_select" class="form-control select2" name="job[round_id]" {{ $disabled ? 'disabled' : ''}} required>
                        @include('includes.forms.defaultSelectOption')
                        <!-- The Edit Page -->
                        @if (isset($job) and !$disabled)
                            <!-- In case the user changes the job and submits with validation error -->
                            @if (old('job.round_id'))
                                @foreach($rounds as $round)
                                    <option value="{{ $round->id }}" {{ $round->id ==  old('job.round_id') ? 'selected' : '' }} 
                                    data-vendor-is-using-app="{{ $round->vendor ? $round->vendor->is_using_app: 1 }}">{{ $round->name }}</option>
                                @endforeach
                            <!-- In case the user doesn't change the frequency and submits with validation error -->
                            @else
                                @foreach($rounds as $round)
                                    <option value="{{ $round->id }}" {{ $round->id == $job->round_id ? 'selected' : '' }} 
                                    data-vendor-is-using-app="{{ $round->vendor ? $round->vendor->is_using_app: 1 }}">{{ $round->name }}</option>
                                @endforeach
                            @endif
                        @endif
                    </select>
                </div>
            </div>

            <div class="form-group col-md-6" id="store_email">
            <label class="col-md-3" for="round_select">Store Email</label>
            <div class="col-md-9">
            <input id="email" type="text" name="job[email]" value="{{ $job->email }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>


        @endif

        <!-- CREATE PAGE -->
        @if (!isset($job))
        <div class="form-group col-md-6" id="rounds">
            <label class="col-md-3" for="round_select">Round</label>
            <div class="col-md-9">
                <select id="round_select" class="form-control select2" data-required="true" name="job[round_id]" {{ $disabled ? 'disabled' : ''}} required>
                    @include('includes.forms.defaultSelectOption')
                    @foreach($rounds as $round)
                        <option value="{{ $round->id }}" {{ old('job.round_id') == $round->id ? 'selected' : '' }} 
                        data-vendor-is-using-app="{{ $round->vendor ? $round->vendor->is_using_app: 1 }}">{{ $round->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group col-md-6" id="store_email">
            <label class="col-md-3" for="round_select">Store Email</label>
            <div class="col-md-9">
            <input id="email" type="email" name="" value="{{old('job.email')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>

        @endif
    @endif

    <!-- SHOW PAGE -->
    @if ($disabled)
        @if (Auth::user()->hasRole(['client-admin']))
            <div class="form-group col-md-6">
                <label class="col-md-3" for="round_select">Frequency</label>
                <div class="col-md-9">
                    @if(!empty($job->activeRule))
                    <p>@if($job->activeRule[0]->interval > 1) {{ $job->activeRule[0]->interval }} @endif {{ $job->activeRule[0]->freq }}</p>
                    @else
                        <p>Frequency: No current active rule.</p>
                    @endif
                </div>
            </div>       
        @else
            @if ($job->round_id)
                @if (!Auth::user()->hasRole(['client-admin']))
                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="round_select">Round</label>
                        <div class="col-md-9">
                            <select id="round_select" class="form-control select2" name="job[round_id]" {{ $disabled ? 'disabled' : ''}}>
                                @include('includes.forms.defaultSelectOption')
                                @if (isset($job) and $disabled)
                                    @if (isset($job->round->id))
                                        <option value="{{ $job->round_id }}" selected>{{ $job->round->name }}</option>
                                    @endif
                                @endif
                            </select>
                        </div>
                    </div>
                @endif
            @endif
        @endif


        @if ($job->vendor_id && !Auth::user()->hasRole(["client-admin", "client-reviewer"]))
        <div class="form-group col-md-6">
            <label class="col-md-3" for="vendor_select">Vendor</label>
            <div class="col-md-9">
                <select id="vendor_select" class="form-control select2" name="job[vendor_id]" {{ $disabled ? 'disabled' : ''}}>
                    @include('includes.forms.defaultSelectOption')
                    @if (isset($job) and $disabled)
                        @if ($job->vendor_id)
                        <option value="{{ $job->vendor_id }}" selected>{{ $job->vendor->user->first_name . ' ' . $job->vendor->user->last_name }}</option>
                        @endif
                    @endif
                </select>
            </div>
        </div>
        <!-- Email View -->

        <div class="form-group col-md-6" id="store_email">
            <label class="col-md-3" for="round_select">Store Email</label>
            <div class="col-md-9">
            <input id="email" type="text" name="job[email]"  value="{{ $job->email }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>
        @endif      
    @endif

    </div> <!-- comment out for 27th form update -->
    <!--</div> comment out for 27th form update --><!-- end row -->

    @if(auth()->user()->hasRole(['owner', 'admin', 'manager']))
    <div class="col-md-12">
        <sale-form @if(isset($job) && isset($job->id)):initial_job="{{json_encode($job)}}"@endif initial_disabled="{{$disabled ? 'disabled': ''}}"></sale-form>   
    </div>
    
    @endif

    <div class="col-md-12">
        <div class="form-group">
            <h2 class="capt-form-subheading">Address</h2><!-- was <legend> -->
            <div class="form-group col-md-6">
                <label class="col-md-3" for="line_1">Address Line 1</label>
                <div class="col-md-9">
                    <input id="line_1" type="text" name="address[address_line_1]" value="{{ $job->address->address_line_1 or old('address.address_line_1')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="line_2">Address Line 2</label>
                <div class="col-md-9">
                    <input id="line_2" type="text" name="address[address_line_2]" value="{{ $job->address->address_line_2 or old('address.address_line_2')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="suburb">Suburb</label>
                <div class="col-md-9">
                    <input id="suburb" type="text" name="address[suburb]" value="{{ $job->address->suburb or old('address.suburb')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="postcode">Postcode</label>
                <div class="col-md-9">
                    <input id="postcode" type="text" name="address[postcode]" value="{{ $job->address->postcode or old('address.postcode')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="state">State</label>
                <div class="col-md-9">
                    <input id="state" type="text" name="address[state]" value="{{ $job->address->state or old('address.state')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="country">Country</label>
                <div class="col-md-9">
                    <select id="country" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}} required>
                        @include('includes.forms.defaultSelectOption')
                        <!-- The Edit Page -->
                        @if (isset($job) && !$disabled)
                            <!-- In case the user changes the country and submits with validation error -->
                            @if (old('address.country_code'))
                                @foreach($countries as $code => $country)
                                    <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                                @endforeach
                            <!-- In case the user doesn't change country and submits with validation error -->
                            @else
                                @foreach($countries as $code => $country)
                                    <option value="{{ $code }}" {{ $job->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                                @endforeach
                            @endif
                        <!-- The Show Page -->
                        @elseif (isset($job) && $disabled)
                            <option value="{{ $job->address->country_code }}" selected>{{ $job->address->country }}</option>
                        <!-- The Create Page -->
                        @elseif(isset($client))
                            @foreach($countries as $code => $country)
                                <option value="{{ $code }}" {{ $code == $client->address &&  $client->address->country_code ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        @elseif(isset($entity))
                            @foreach($countries as $code => $country)
                                <option value="{{ $code }}" {{ $code == $entity->address && $entity->address->country_code ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-12">
            <div class="col-md-12 text-right">
                @if (!$disabled)
                <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
                <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
                @endif
            </div>
        </div>
    </div>
</form>

@section('scripts')
<script>
$('#round_select').on('select2:select', function (e) {
    let vendorIsUsingApp = e.params.data.element.dataset.vendorIsUsingApp;
    $('#auto_complete_select').select2("val", vendorIsUsingApp == 1 ? "0" : "1");
});
</script>
@endsection