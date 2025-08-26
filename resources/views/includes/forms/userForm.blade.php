<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-12">
        <label class="col-md-3" for="first_name">First Name</label>
        <div class="col-md-9">
            <input id="first_name" type="text" name="user[first_name]" value="{{ $user->first_name or old('user.first_name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-3" for="last_name">Last Name</label>
        <div class="col-md-9">
            <input id="last_name" type="text" name="user[last_name]" value="{{ $user->last_name or old('user.last_name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-3" for="email">Email</label>
        <div class="col-md-9">
            <input id="email" type="text" name="user[email]" value="{{ $user->email or old('user.email')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-3" for="phone">Phone</label>
        <div class="col-md-9">
            <input id="phone" type="text" name="user[phone]" value="{{ $user->phone or old('user.phone')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-3" for="role">Role</label>
        <div class="col-md-9">
            <select id="role_id" class="form-control select2" name="role_id" {{ $disabled ? 'disabled' : ''}}>
                @include('includes.forms.defaultSelectOption')
                <!-- The Edit Page -->
                @if (isset($user) and !$disabled)
                    @if($userRole->name == 'owner')
                    <option value="{{ $userRole->id }}" selected>{{ $userRole->display_name }}</option>
                    @else
                        <!-- In case the user changes the role and submits with validation error -->
                        @if (old('role_id'))
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                            @endforeach
                        <!-- In case the user doesn't change role and submits with validation error -->
                        @else
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ $userRole->id == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                            @endforeach
                        @endif
                    @endif
                <!-- The Show Page -->
                @elseif (isset($user) and $disabled)
                    <option value="{{ $userRole->id }}" selected>{{ $userRole->display_name }}</option>
                <!-- The Create Page -->
                @else
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-3" for="company_id">Company</label>
        <div class="col-md-9">
            <company-field
                :initial_companies="{{json_encode($companies)}}"
                :initial_user="{{json_encode($user)}}"
                initial_disabled="{{$disabled ? 'disabled' : ''}}"
            ></company-field>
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
