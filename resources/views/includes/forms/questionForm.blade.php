<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Question one</label>
        <div class="col-md-9">
            <input type="text" name="question_one" value="{{ $questions->question_one }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Question two</label>
        <div class="col-md-9">
            <input type="text" name="question_two" value="{{ $questions->question_two }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Question three</label>
        <div class="col-md-9">
            <input type="text" name="question_three" value="{{ $questions->question_three }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Question four</label>
        <div class="col-md-9">
            <input type="text" name="question_four" value="{{ $questions->question_four }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-3" for="name">Question five</label>
        <div class="col-md-9">
            <input type="text" name="question_five" value="{{ $questions->question_five }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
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
