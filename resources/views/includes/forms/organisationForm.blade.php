<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Organisation Name</label>
        <div class="col-md-9">
            <input id="name" type="text" name="organisation[name]" value="{{ $organisation->name or old('name')}}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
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
