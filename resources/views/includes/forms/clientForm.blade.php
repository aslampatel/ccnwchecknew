<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}
    <div class="row">
        <div class="form-group col-md-12">
            <div class="form-group col-md-12">
                <div class="col-md-12 text-right">

                    @if (!$disabled)
                    <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
                    <button type="submit" class="btn btn-primary">{{ $submitButtonPrimary }}</button>
                    <button type="submit" class="btn btn-primary" name="create" value="entity">{{ $submitButtonSecondary }}</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Client Name</label>
        <div class="col-md-9">
            <input id="name" type="text" name="client[name]" @if(isset($client)) value="{{ $client->name or old('client.name') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    {{-- <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Slug (Invoice)</label>
        <div class="col-md-9">
            <input id="slug" type="text" name="client[slug]" value="{{ $client->slug or old('client.slug') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div> --}}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">ABN/Business Number</label>
        <div class="col-md-9">
            <input id="abn" type="text" name="client[abn]" @if(isset($client)) value="{{ $client->abn or old('client.abn') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 1</label>
        <div class="col-md-9">
            <input id="line_1" type="text" name="address[address_line_1]" @if(isset($client)) value="{{ $client->address->address_line_1 or old('address.address_line_1') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 2</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[address_line_2]" @if(isset($client)) value="{{ $client->address->address_line_2 or old('address.address_line_2') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Suburb</label>
        <div class="col-md-9">
            <input id="suburb" type="text" name="address[suburb]" @if(isset($client)) value="{{ $client->address->suburb or old('address.suburb') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Postcode</label>
        <div class="col-md-9">
            <input id="postcode" type="text" name="address[postcode]" @if(isset($client)) value="{{ $client->address->postcode or old('address.postcode') }} " @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">State</label>
        <div class="col-md-9">
            <input id="state" type="text" name="address[state]" @if(isset($client)) value="{{ $client->address->state or old('address.state') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country</label>
        <div class="col-md-9">
            <select id="country" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}} required>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($client) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('address.country_code'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $client->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($client) and $disabled)
                    <option value="{{ $client->address->country }}" selected>{{ $client->address->country }}</option>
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
        <label class="col-md-3" for="name">Account Email</label>
        <div class="col-md-9">
            <input id="acc_email" type="text" name="client[acc_email]" @if(isset($client)) value="{{ $client->acc_email or old('client.acc_email') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Invoice terms</label>
        <div class="col-md-9">
            <input id="invoice_terms" type="number" name="client[invoice_terms]" @if(isset($client)) value="{{ $client->invoice_terms or old('client.invoice_terms') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Proof of service</label>
        <div class="col-md-9">
            <input id="pos" value="1" type="checkbox" name="client[pos]" @if(isset($client)) value="{{ $client->pos or old('client.pos') }}" @endif class="form-control"  {{ $disabled ? 'disabled' : ''}} @if(isset($client)) {{ $client->pos ? 'checked' : '' }} @endif>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Auto Invoice</label>
        <div class="col-md-9">
            <input id="auto_invoice" value="1" type="checkbox" name="client[auto_invoice]" @if(isset($client)) value="{{ $client->auto_invoice or old('client.auto_invoice') }}" @endif class="form-control"  {{ $disabled ? 'disabled' : ''}} @if(isset($client)) {{ $client->auto_invoice ? 'checked' : '' }} @endif>
        </div>
    </div>


    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Use Seperate Entity Invoice</label>
        <div class="col-md-9">
            <input id="has_seperate_invoice" value="1" type="checkbox" name="client[has_seperate_invoice]" @if(isset($client)) value="{{ $client->has_seperate_invoice or old('client.has_seperate_invoice') }}" @endif class="form-control"  {{ $disabled ? 'disabled' : ''}} @if(isset($client)) {{ $client->has_seperate_invoice ? 'checked' : '' }} @endif>
        </div>
    </div>

    <div class="form-group col-md-6" style="display: flex; align-items:center;">
        <label class="col-md-3" for="use_fixed_rate">Invoice Send PDF</label>
        <div class="col-md-9">
            <ccnw-checkbox id="send_pdf" name="client[send_pdf]" :initial_disabled="{{ json_encode($disabled or false) }}" :initial_value="{{ json_encode( isset($client) ? ($client->send_pdf or old('client.send_pdf')) : false ) }}"></ccnw-checkbox>
        </div>
    </div>


    <div class="form-group col-md-6" style="display: flex; align-items:center;">
        <label class="col-md-3" for="use_fixed_rate">Invoice Send CSV</label>
        <div class="col-md-9">
            <ccnw-checkbox id="send_csv" name="client[send_csv]" :initial_disabled="{{ json_encode($disabled or false) }}" :initial_value="{{ json_encode( isset($client) ? ($client->send_csv or old('client.send_csv')) : false) }}"></ccnw-checkbox>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Xero Contact Id</label>
        <div class="col-md-9">
            <input id="acc_email" type="text" name="client[xero_contact_id]" @if(isset($client)) value="{{ $client->xero_contact_id or old('client.xero_contact_id') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

</form>
