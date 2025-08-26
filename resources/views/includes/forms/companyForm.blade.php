<form clbnss="" action="{{ $formAction }}" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-12">
        <div class="col-md-12 text-right">
            @if (!$disabled)
            <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
            <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
            @endif
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Company Name</label>
        <div class="col-md-9">
            <input id="name" type="text" name="company[name]" value="{{ $company->name or old('company.name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country of Operation</label>
        <div class="col-md-9">
            <select id="country_of_operation" class="form-control select2" name="company[country]" {{ $disabled ? 'disabled' : ''}} required>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($company) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('company.country'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('company.country') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $company->getOriginal('country') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($company) and $disabled)
                    <option value="{{ $company->getOriginal('country') }}" selected>{{ $company->country }}</option>
                <!-- The Create Page -->
                @else
                    @foreach($countries as $code => $country)
                        <option value="{{ $code }}" {{ old('company.country') == $code ? 'selected' : '' }}>{{ $country }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Currency</label>
        <div class="col-md-9">
            <select id="currency" class="form-control select2" name="company[currency]" {{ $disabled ? 'disabled' : ''}}>
                @include('includes.forms.defaultSelectOption')
                @if (isset($company) and !$disabled)
                    @if (old('company.currency'))
                        @foreach($currencies as $code => $currency)
                            <option value="{{ $code }}" {{ old('company.currency') == $code ? 'selected' : '' }}>{{ $currency }}</option>
                        @endforeach
                    @else
                        @foreach($currencies as $code => $currency)
                            <option value="{{ $code }}" {{ $company->getOriginal('currency') == $code ? 'selected' : '' }}>{{ $currency }}</option>
                        @endforeach
                    @endif
                    <!-- The Show Page -->
                @elseif (isset($company) and $disabled)
                    <option value="{{ $company->getOriginal('currency') }}" selected>{{ $company->currency }}</option>
                @else
                    @foreach($currencies as $code => $currency)
                        <option value="{{ $code }}" {{ old('company.currency') == $code ? 'selected' : '' }}>{{ $currency }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">ABN/Business Number</label>
        <div class="col-md-9">
            <input id="abn" type="text" name="company[abn]" value="{{ $company->abn or old('company.abn')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Website</label>
        <div class="col-md-9">
            <input id="website" type="text" name="company[website]" value="{{ $company->website or old('company.website')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Contact Email</label>
        <div class="col-md-9">
            <input id="contact_email" type="text" name="company[contact_email]" value="{{ $company->contact_email or old('company.contact_email')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Phone</label>
        <div class="col-md-9">
            <input id="phone" type="text" name="company[phone]" value="{{ $company->phone or old('company.phone')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Fax</label>
        <div class="col-md-9">
            <input id="fax" type="text" name="company[fax]" value="{{ $company->fax or old('company.fax')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">BSB</label>
        <div class="col-md-9">
            <input id="bank_bsb" type="text" name="company[bank_bsb]" value="{{ $company->bank_bsb or old('company.bank_bsb')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>
    
    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Bank Account Number</label>
        <div class="col-md-9">
            <input id="bank_acc_no" type="text" name="company[bank_acc_no]" value="{{ $company->bank_acc_no or old('company.bank_acc_no')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 1</label>
        <div class="col-md-9">
            <input id="line_1" type="text" name="address[address_line_1]" value="{{ $company->address->address_line_1 or old('address.address_line_1')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 2</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[address_line_2]" value="{{ $company->address->address_line_2 or old('address.address_line_2')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Suburb</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[suburb]" value="{{ $company->address->suburb or old('address.suburb')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Postcode</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[postcode]" value="{{ $company->address->postcode or old('address.postcode')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">State</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[state]" value="{{ $company->address->state or old('address.state')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country</label>
        <div class="col-md-9">
            <select id="country_code" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}}>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($company) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('address.country_code'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $company->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($company) and $disabled)
                    <option value="{{ $company->address->country_code }}" selected>{{ $company->address->country }}</option>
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
        <label class="col-md-3" for="name">Tax Rate (%)</label>
        <div class="col-md-9">
            <input id="tax" type="number" name="company[tax]" value="{{ $company->tax or old('company.tax')}}" min="0" max="100" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Xero service account no.</label>
        <div class="col-md-9">
            <input id="acc_no" type="text" name="company[acc_no]" value="{{ $company->acc_no or old('company.acc_no')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div> --}}

    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Xero Consumer Key</label>
        <div class="col-md-9">
            <input id="acc_no" type="text" name="company[xero_consumer_key]" value="{{ $company->xero_consumer_key or old('company.xero_consumer_key')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div> --}}

    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Xero Consumer Password</label>
        <div class="col-md-9">
            <input id="acc_no" type="text" name="company[xero_consumer_secret]" value="{{ $company->xero_consumer_secret or old('company.xero_consumer_secret')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div> --}}

    @if(isset($company) && !\App\Models\XeroCode::first())
    <div class="form-group col-md-6">
        <div class="col-md-12">
        <a href="https://login.xero.com/identity/connect/authorize?response_type=code&client_id={{env('XERO_CLIENT_ID')}}&redirect_uri={{env('XERO_REDIRECT_URI')}}&scope={{env('XERO_SCOPES')}}&state={{rand()}}">
                Link to xero
            </a>
        </div>
    </div> 
    @endif

    @if(isset($company) && \App\Models\XeroCode::first() && !empty($xeroTenants))
    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Xero Tenant</label>
        <div class="col-md-9">
            <select name="company[xero_tenant_id]" {{ $disabled ? 'disabled' : ''}} class="form-control" id="xero_tenant_id">    
                @foreach($xeroTenants as $xeroTenant)
                    <option value="{{$xeroTenant->id}}" @if($company->xero_tenant_id == $xeroTenant->id) selected @endif >{{$xeroTenant->xero_tenant_id}}</option>
                @endforeach
            </select>
        </div>
    </div> 
    @endif

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Swift Code</label>
        <div class="col-md-9">
            <input id="swift_code" type="text" name="company[swift_code]" value="{{ $company->swift_code or old('company.swift_code')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Logo</label>
        <div class="col-md-9">
            <input id="logo" type="file" name="logo" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            @if ($disabled)
                <img class="img-responsive" src="{{ $company->logo }}">
            @endif
        </div>
    </div>
</form>
<hr />
<div class="clearfix"></div>
<div class="form-group col-md-6">
    <label class="col-md-3" for="jobTypes">Job Types</label>
    <div class="col-md-9">
        <input type="text" name="jobType" id="new-job-type" class="form-control" data-company={{$company->id}}><br/>
        <a id="add-job-type" class="btn btn-default">Add Job Type</a>
    </div>
</div>
<div class="form-group col-md-6">
    <label class="col-md-3" for="jobTypesList">Edit Job Types</label>
    <div class="col-md-9">
        <select name="jobTypesList" class="form-control" id="job-type-list" size="5">
                @foreach ($jobTypes as $jobType)
                    <option value={{$jobType->id}}>{{$jobType->job_type_name}}</option>
                @endforeach
        </select><br/>
        <a id="remove-job-type" class="btn btn-default">Remove</a>
    </div>
</div>

