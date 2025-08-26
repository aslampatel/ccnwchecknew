<nav class="navbar-company-selection">
    <div class="container-fluid">
        <div class="col-sm-12 col-md-12 col-lg-8 col-lg-offset-2">
            <div class="row text-center primary" >
                <div class="col-sm-6 col-sm-offset-3">
                    <company-select :selected-company-id="{{json_encode($companyId)}}">
                    </company-select>
                    {{-- <form class="form-horizontal" action="{{ route('company.select') }}" method="post">
                        {{ csrf_field() }}

                        <select class="form-control companySelect2" name="company_id" multiple="" id="companySelector" search-enabled="false">
                            @if (isset($organisations))
                                @foreach($organisations as $organisation)
                                    @if ($organisation->companies->isNotEmpty())
                                    <optgroup label="{{ $organisation->name }}">
                                        @foreach($organisation->companies as $company)
                                            @if ($companyId)
                                            <option value="{{ $company->id }}" {{ $company->id == $companyId ? 'selected' : '' }}>{{ $company->name }}</option>
                                            @else
                                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>
                                    @endif
                                @endforeach
                            @endif

                            @if (!isset($organisation) && isset($company))
                                <option value="{{ $company->id }}" selected>{{ $company->name }}</option>
                            @endif

                        </select>
                        <button type="submit" class="company-switch"><i class="fa fa-exchange" aria-hidden="true"></i></button>
                    </form> --}}
                </div>
            </div>
        </div>
    </div>
</nav>
