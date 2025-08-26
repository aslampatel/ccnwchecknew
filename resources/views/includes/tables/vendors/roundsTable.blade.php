<table class="table" id="rounds-table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Number of Jobs</th>
            <th>Status</th>

            @if (Auth::user()->hasRole(['vendor']))
                <th>Subcontractor</th>
            @endif

            @if (Auth::user()->hasRole(['owner', 'admin', 'manager', 'vendor']))
                <th>Actions</th>
            @endif

        </tr>
    </thead>
    <tbody>
        @foreach($vendor->rounds as $round)
        <tr>
            <td>{{$round->id}}</td>
            <td>
                <a href="/rounds/{{$round->id}}">{{$round->name}}</a>
                <a href="/rounds/{{$round->id}}" class="btn btn-default btn-sm capt-edit-btn">Edit</a>
            </td>
            <td>
                {{$round->address->full_address}}
            </td>
            <td>
                {{$round->number_of_jobs}}
            </td>
            <td>
                @if($round->is_cancelled)
                    <span class="label label-danger">{{$round->status}}<span></td>
                @elseif($round->is_paused)
                    <span class="label label-warning">{{$round->status}}<span></td>
                @elseif($round->is_new)
                    <span class="label label-primary">{{$round->status}}<span></td>
                @elseif ($round->is_active)
                    <span class="label label-success">{{$round->status}}<span></td>
                @endif
            </td>
            @if(auth()->user()->hasRole(['vendor']))
                <td>
                    <span class="label label-{{$round->subcontractor ? 'success' : 'default'}}">{{ $round->subcontractor && $round->subcontractor->user ? ($round->subcontractor->user->first_name .' '. $round->subcontractor->user->last_name) : 'None'}}<span>
                </td>
            @endif

            @if(auth()->user()->hasRole(['owner', 'admin','manager','vendor']))
                <td>

                    <div class="btn-group">
                        <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            @if(!auth()->user()->hasRole(['vendor']))
                                @if ($round->is_active && !$round->is_new)
                                <li><a class="resource-actions" data-toggle="modal" data-target="#pause-modal" href="/rounds/{{$round->id}}/pause">Pause</a></li>
                                
                                @elseif ($round->is_active)
                                <li><a class="resource-actions" data-toggle="modal" data-target="#deactivate-modal" href="/rounds/{{$round->id}}/deactivate">Deactivate</a></li>
                                @else
                                <li><a class="resource-actions" data-toggle="modal" data-target="#activate-modal" href="/rounds/{{$round->id}}/activate">Activate</a></li>
                                @endif
                                <li role="separator" class="divider"></li>
                                <li><a class="resource-actions" data-target="#delete-modal" data-toggle="modal" href="/rounds/{{$round->id}}/delete">Delete</a></li>
                            @else
                                <li><a class="resource-actions" data-target="#assign-modal" data-toggle="modal" href="/rounds/{{$round->id}}/assign">Assign To Subcontractor</a></li>
                            @endif
                        </ul>
                    </div>
                </td>
            @endif
        </tr>
         @endforeach
    </tbody>
</table>
