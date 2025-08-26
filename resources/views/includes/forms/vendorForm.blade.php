<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <input id="user_id" type="hidden" name="user_id" value="{{ $vendor->user->id  or old('user.id') }}" class="form-control">
    
    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">First Name</label>
        <div class="col-md-9">
            <input id="first_name" type="text" name="user[first_name]" value="{{ $vendor->user->first_name or old('user.first_name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="subscription_type">Last Name</label>
        <div class="col-md-9">
            <input id="last_name" type="text" name="user[last_name]" value="{{ $vendor->user->last_name or old('user.last_name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="subscription_status">Email</label>
        <div class="col-md-9">
            <input id="email" type="text" name="user[email]" value="{{ $vendor->user->email or old('user.email')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="renewal_date">Phone</label>
        <div class="col-md-9">
            <input id="phone" type="text" name="user[phone]" value="{{ $vendor->user->phone or old('user.phone')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">ABN</label>
        <div class="col-md-9">
            <input id="abn" type="text" name="vendor[abn]" value="{{ $vendor->abn or old('vendor.abn')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="use_fixed_rate">Use Fixed Rate</label>
        <div class="col-md-9">
            <ccnw-checkbox id="use_fixed_rate" name="vendor[use_fixed_rate]" :initial_disabled="{{ json_encode($disabled || false) }}" :initial_value="{{ json_encode($vendor->use_fixed_rate || old('vendor.use_fixed_rate')) }}"></ccnw-checkbox>
        </div>
    </div>

    <div class="form-group col-md-6" id="fixed_rate_group">
        <label class="col-md-3" for="fixed_rate">Fixed Rate</label>
        <div class="col-md-9">
            <input id="fixed_rate" type="number" step=".01" name="vendor[fixed_rate]" value="{{ $vendor->fixed_rate or old('vendor.fixed_rate') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="business_name">Business Name</label>
        <div class="col-md-9">
            <input id="business_name" type="text" name="vendor[business_name]" value="{{ $vendor->business_name or old('vendor.business_name') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Role</label>
        <div class="col-md-9">
            <select id="role_id" class="form-control select2" name="role_id" {{ $disabled ? 'disabled' : ''}}>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($vendor->id) and !$disabled)
                    <!-- In case the user changes the role and submits with validation error -->
                    @if (old('user.role_id'))
                        @if(!empty($roles) && !empty($userRole))
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('user.role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                            @endforeach
                        @endif
                    <!-- In case the user doesn't change role and submits with validation error -->
                    @else
                        @if(!empty($roles) && !empty($userRole))
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ $userRole->id == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                            @endforeach
                        @endif
                    @endif
                <!-- The Show Page -->
                @elseif (isset($vendor->id) && $disabled && !empty($userRole))
                    <option value="{{ $userRole->id }}" selected>{{ $userRole->display_name }}</option>
                <!-- The Create Page -->
                @else
                    @if(!empty($roles) && !empty($userRole))
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('user.role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                        @endforeach
                    @endif
                @endif
            </select>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 1</label>
        <div class="col-md-9">
            <input id="line_1" type="text" name="address[address_line_1]" value="{{ $vendor->address->address_line_1 or old('address.address_line_1')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 2</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[address_line_2]" value="{{ $vendor->address->address_line_2 or old('address.address_line_2')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Suburb</label>
        <div class="col-md-9">
            <input id="suburb" type="text" name="address[suburb]" value="{{ $vendor->address->suburb or old('address.suburb')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Postcode</label>
        <div class="col-md-9">
            <input id="postcode" type="text" name="address[postcode]" value="{{ $vendor->address->postcode or old('address.postcode')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">State</label>
        <div class="col-md-9">
            <input id="state" type="text" name="address[state]" value="{{ $vendor->address->state or old('address.state')}}" class="form-control" {{ $disabled ? 'disabled' : ''}} >
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country</label>
        <div class="col-md-9">
            <select id="country_code" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}} required>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($vendor->id) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('address.country_code'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $vendor->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($vendor->id) and $disabled)
                    <option value="{{ $vendor->address->country_code }}" selected>{{ $vendor->address->country }}</option>
                <!-- The Create Page -->
                @else
                    @foreach($countries as $code => $country)
                        <option value="{{ $code }}" {{ $code == old('address.country_code') ? 'selected' : '' }}>{{ $country }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>


    @if(isset($vendor) && $vendor->chargeRates->isNotEmpty() && !$vendor->use_fixed_rate)
        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">{{ \Carbon\Carbon::now()->format('F') }} Charge Rate</label>
            <div class="col-md-7">
                <p>{{$vendor->chargeRates()->latest()->first()->rate}} %</p>
            </div>
        </div>
    @endif
    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Rate</label>
        <div class="col-md-7">
            <input id="rate" type="text" name="vendor[rate]" value="{{ $vendor->rate or old('vendor.rate')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
        <div class="col-md-2">
            %
        </div>
    </div> --}}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="rate_plus">Rate plus</label>
        <div class="col-md-7">
            <input id="rate_plus" type="text" step=".01" name="vendor[rate_plus]" value="{{ $vendor->rate_plus or old('vendor.rate_plus') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
        <div class="col-md-2">
            %
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="gst">GST</label>
        <div class="col-md-9">
            <ccnw-checkbox id="gst" name="gst" :initial_disabled="{{ json_encode($disabled || false) }}" :initial_value="{{  json_encode($vendor->gst || old('vendor.gst')) }}"></ccnw-checkbox>
        </div>
    </div>

    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Auto Accept</label>
        <div class="col-md-9">
            <input id="auto_accept" value="1" type="checkbox" name="auto_accept" value="{{ $vendor->auto_accept or old('vendor.auto_accept') }}" class="form-control"  {{ $disabled ? 'disabled' : ''}} {{ $vendor->auto_accept ? 'checked' : '' }}>
        </div>
    </div> --}}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="xero_contact_id">Xero Contact ID</label>
        <div class="col-md-9">
            <input id="xero_contact_id" type="text" name="vendor[xero_contact_id]" value="{{ $vendor->xero_contact_id or old('vendor.xero_contact_id') }}" class="form-control"  {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="use_fixed_rate">Using the app?</label>
        <div class="col-md-9">
            <ccnw-checkbox id="is_using_app" name="vendor[is_using_app]" :initial_disabled="{{ json_encode($disabled || false) }}" :initial_value="{{ json_encode($vendor->is_using_app || old('vendor.is_using_app')) }}"></ccnw-checkbox>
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

@section('scripts')
<script>
    @if(isset($vendor) && $vendor->use_fixed_rate)
    document.getElementById('fixed_rate_group').style.display = 'block'
    @else
    document.getElementById('fixed_rate_group').style.display = 'none'
    @endif
    document.addEventListener('update-checkbox-value-use_fixed_rate', (event) => {
        document.getElementById('fixed_rate_group').style.display = event.detail.value ? 'block' : 'none';
    }, false);
</script>
@endsection

