<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Round Name</label>
        <div class="col-md-9">
            <input id="round_name" type="text" name="round[name]" value="{{ $round->name or old('round.name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} required>
        </div>
    </div>



    <div class="form-group col-md-6">
        <label class="col-md-3" for="round">Vendor</label>
        
        <div class="col-md-9">

            {{-- <select id="vendor" class="form-control select2-custom" name="round[vendor_id]" {{ $disabled ? 'disabled' : ''}}>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($round) and !$disabled)
                    <!-- In case the user changes the offer and submits with validation error -->
                    @if (old('offer.vendor_id'))
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ old('offer.vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->user->first_name . ' ' . $vendor->user->last_name }}</option>
                        @endforeach
                    <!-- In case the user doesn't change the vendor and submits with validation error -->
                    @else
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ $round->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->user->first_name . ' ' . $vendor->user->last_name }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($round) and $disabled)
                    <option value="{{ $round->vendor_id }}" selected>{{ $round->vendor ? ($round->vendor->user->first_name . ' ' . $round->vendor->user->last_name) : 'None' }}</option>
                <!-- The Create Page -->
                @else
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ $vendor->id == old('round.vendor_id') ? 'selected' : '' }}>{{ $vendor->user->first_name . ' ' . $vendor->user->last_name }}</option>
                    @endforeach
                @endif
            </select> --}}
            <simple-vendor-select 
                name="round[vendor_id]" 
                initial_disabled="{{$disabled ? 'disabled' : ''}}" 
                :company-id="{{auth()->user()->companyChoice->company_id}}"
                @if(isset($round)):initial_round="{{json_encode($round->load('vendor'))}}"@endif
                >
            </simple-vendor-select>
        </div>
    </div>




    @if ($disabled and isset($round))
        @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
            <div class="form-group col-md-6">
                <label class="col-md-3" for="name">Total Value</label>
                <div class="col-md-9">
                    <input id="total_value" type="text" name="round[total_value]" value="{{ $round->total_value or old('round.total_value')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="name">Vendor Value</label>
                <div class="col-md-9">
                    <input id="vendor_value" type="text" name="round[vendor_value]" value="{{ $round->vendor_value or old('round.vendor_value')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
                </div>
            </div>
        @endif

        @if (isset($round->subcontractor))
        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">Vendor Subcontractors</label>
            <div class="col-md-9">
                <input id="subcontractors" type="text" name="" value="{{ $round->subcontractor->user ? $round->subcontractor->user->full_name() : '' }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>
        @endif
    @endif

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 1</label>
        <div class="col-md-9">
            <input id="line_1" type="text" name="address[address_line_1]" value="{{ $round->address->address_line_1 or old('address.address_line_1')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 2</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[address_line_2]" value="{{ $round->address->address_line_2 or old('address.address_line_2')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Suburb</label>
        <div class="col-md-9">
            <input id="suburb" type="text" name="address[suburb]" value="{{ $round->address->suburb or old('address.suburb')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Postcode</label>
        <div class="col-md-9">
            <input id="postcode" type="text" name="address[postcode]" value="{{ $round->address->postcode or old('address.postcode')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">State</label>
        <div class="col-md-9">
            <input id="state" type="text" name="address[state]" value="{{ $round->address->state or old('address.state')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country</label>
        <div class="col-md-9">
            <select id="country_code" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}} required>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($round) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('address.country_code'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $round->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($round) and $disabled)
                    <option value="{{ $round->address->country_code }}" selected>{{ $round->address->country }}</option>
                <!-- The Create Page -->
                @else
                    @foreach($countries as $code => $country)
                        <option value="{{ $code }}" {{ $code == old('address.country_code') ? 'selected' : '' }}>{{ $country }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="day">Day</label>
        <div class="col-md-9">
            <select id="day" class="form-control select2" name="round[day]" required @if($disabled) disabled @endif>
                <option value="0" @if(isset($round) && empty($round->day) ) selected @endif> No day selected</option>
                <option value="1" @if(isset($round) && $round->day === 1) selected @endif>Monday</option>
                <option value="2" @if(isset($round) && $round->day === 2) selected @endif>Tuesday</option>
                <option value="3" @if(isset($round) && $round->day === 3) selected @endif>Wednesday</option>
                <option value="4" @if(isset($round) && $round->day === 4) selected @endif>Thursday</option>
                <option value="5" @if(isset($round) && $round->day === 5) selected @endif>Friday</option>
                <option value="6" @if(isset($round) && $round->day === 6) selected @endif>Saturday</option>
                <option value="7" @if(isset($round) && $round->day === 7) selected @endif>Sunday</option>
            </select>
        </div>
    </div>

    <div class="form-group col-md-12">
        <div class="col-md-12 text-right">
            @if (!$disabled)
            <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
            <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
            @endif
        </div>
    </div>
</form>
