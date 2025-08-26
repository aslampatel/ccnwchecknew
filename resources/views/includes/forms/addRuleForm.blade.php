<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group">
        <label for="recipient-email" class="control-label">Rule</label>
        <select id="rule_id" class="form-control select2" name="rule_id" {{ $disabled ? 'disabled' : ''}}>
            @include('includes.forms.defaultSelectOption')
            @if (isset($rules))
                @foreach($rules as $frequency)
                    <option value="{{ $frequency->id }}">{{ $frequency->text }}</option>
                @endforeach
            @endif

            @if (isset($rule))
                <option value="{{ $rule->id }}" selected>{{ $rule->text }}</option>
            @endif
        </select>
    </div>

    {{-- <div class="form-group">
        <label class="control-label" for="effective_from">Effective From</label>
        <input id="effective_from" type="text" name="effective_from" data-provide="datepicker" data-date-format="yyyy-mm-dd" class="form-control" value="{{ isset($rule) ? $rule->pivot->effective_from : '' }}">
    </div> --}}

    <update-rule @if(isset($rule)) :initial_rule="{{ json_encode($rule)}}" @endif>
    </update-rule>

    <div class="row">
        <div class="form-group col-md-12">
            <div class="form-group col-md-12">
                <div class="col-md-12 text-right">
                    <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
                    <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
