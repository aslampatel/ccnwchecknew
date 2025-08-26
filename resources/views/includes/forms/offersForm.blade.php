<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Round Name</label>
        <div class="col-md-9">
            <input id="name" type="text" name="round[name]" value="{{ $round->name or old('offer.name') }}" class="form-control" disabled>
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="round">Vendors</label>
        <div class="col-md-9">
            <vendor-select name="offer[vendor_ids][]" :company-id="{{auth()->user()->companyChoice->company_id}}" />
        </div>
    </div>

    <div class="form-group col-md-6">
        <label class="col-md-3" for="name">Round Notes</label>
        <div class="col-md-9">
            <textarea id="notes" type="text" name="round[notes]" value="{{ $round->notes or old('offer.notes') }}" class="form-control"></textarea>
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
