<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Effective From</th>
            <th>Status</th>
            @if(Auth::user()->hasRole(['owner','admin', 'manager']))
            <th>Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @if(!empty($job->frequencyRules))
            @forelse($job->frequencyRules as $rule)
                <tr>
                    <td>{{ $rule->id }}</td>
                    
                    <td>
                        {{ $rule->getRuleTextAttribute($job) }}
                    </td>
                   
                    <td>{{ $rule->pivot->effective_from }}</td>
                    
                    @if ($rule->pivot->is_active == 1)
                        <td><span class="label label-success">Active<span></td>
                    @elseif ($rule->pivot->is_active == 2)
                        <td><span class="label label-primary">Next<span></td>
                    @elseif ($rule->pivot->is_active == 0)
                        <td><span class="label label-danger">Deactivated<span></td>
                    @else
                        <td></td>
                    @endif
                    
                    @if(Auth::user()->hasRole(['owner','admin', 'manager']))
                    <td>
                        <frequency-rule-action :job="{{json_encode($job)}}" :frequency-rule="{{json_encode($rule)}}" update-link="{{ route($modifyRuleRouteName, $parameters + ['id' => $rule->pivot->id]) }}"></frequency-rule-action>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="10">
                        You have not added any frequency rules to this job!
                    </td>
                </tr>
            @endforelse
        @else
            <tr>
                <td colspan="10">
                    You have not added any frequency rules to this job!
                </td>
            </tr>
        @endif
    </tbody>
</table>
