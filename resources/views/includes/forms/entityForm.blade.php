<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Entity Name</label>
        <div class="col-md-9">
            <input id="name" type="text" name="entity[name]" value="{{ $entity->name or old('entity.name') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">ABN</label>
        <div class="col-md-9">
            <input id="abn" type="text" name="entity[abn]" value="{{ $entity->abn or old('entity.abn') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Email</label>
        <div class="col-md-9">
            <input id="email" type="text" name="entity[email]" value="{{ $entity->email or old('entity.email') }}" class="form-control" {{ $disabled ? 'disabled' : ''}} />
        </div>
    </div>


    @if ( ( Route::currentRouteName() == 'admin.entities.create'
            || Route::currentRouteName() == 'admin.entities.edit'
            || Route::currentRouteName() == 'admin.entities.show' ) )
        <div class="form-group col-md-6">
            <label class="col-md-3" for="status">Client</label>
            <div class="col-md-9">
                <select id="client" class="form-control select2" name="entity[client_id]" {{ $disabled ? 'disabled' : ''}}>
                    @include('includes.forms.defaultSelectOption')
                    <!-- The Edit Page -->
                    @if (isset($entity) and !$disabled)
                        <!-- In case the user changes the client and submits with validation error -->
                        @if (old('entity.client_id'))
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('entity.client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                            @endforeach
                        <!-- In case the user doesn't change client and submits with validation error -->
                        @else
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ $entity->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                            @endforeach
                        @endif
                    <!-- The Show Page -->
                    @elseif (isset($entity) and $disabled)
                        <option value="{{ $entity->client_id }}" selected>{{ $entity->client->name }}</option>
                    <!-- The Create Page -->
                    @else
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $client->id == old('entity.client_id') ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    @endif


    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Use Seperate Entity Invoice</label>
        <div class="col-md-9">
            <input id="has_seperate_invoice" value="1" type="checkbox" name="entity[has_seperate_invoice]" value="{{ $entity->has_seperate_invoice or old('entity.has_seperate_invoice') }}" class="form-control"  {{ $disabled ? 'disabled' : ''}} @if(isset($entity)) {{ $entity->has_seperate_invoice ? 'checked' : '' }} @endif>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 1</label>
        <div class="col-md-9">
            <input id="line_1" type="text" name="address[address_line_1]" value="{{ $entity->address->address_line_1 or old('address.address_line_1') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Address Line 2</label>
        <div class="col-md-9">
            <input id="line_2" type="text" name="address[address_line_2]" value="{{ $entity->address->address_line_2 or old('address.address_line_2') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Suburb</label>
        <div class="col-md-9">
            <input id="suburb" type="text" name="address[suburb]" value="{{ $entity->address->suburb or old('address.suburb') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Postcode</label>
        <div class="col-md-9">
            <input id="postcode" type="text" name="address[postcode]" value="{{ $entity->address->postcode or old('address.postcode') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">State</label>
        <div class="col-md-9">
            <input id="state" type="text" name="address[state]" value="{{ $entity->address->state or old('address.state') }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="status">Country</label>
        <div class="col-md-9">
            <select id="country" class="form-control select2" name="address[country_code]" {{ $disabled ? 'disabled' : ''}} required>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($entity) and !$disabled)
                    <!-- In case the user changes the country and submits with validation error -->
                    @if (old('address.country_code'))
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ old('address.country_code') == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    <!-- In case the user doesn't change country and submits with validation error -->
                    @else
                        @foreach($countries as $code => $country)
                            <option value="{{ $code }}" {{ $entity->address->country_code == $code ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    @endif
                <!-- The Show Page -->
                @elseif (isset($entity) and $disabled)
                    <option value="{{ $entity->address->country_code }}" selected>{{ $entity->address->country }}</option>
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
        <label class="col-md-3" for="name">Xero Contact Id</label>
        <div class="col-md-9">
            <input id="acc_email" type="text" name="entity[xero_contact_id]" @if(isset($entity)) value="{{ $entity->xero_contact_id or old('entity.xero_contact_id') }}" @endif class="form-control" {{ $disabled ? 'disabled' : ''}}>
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
