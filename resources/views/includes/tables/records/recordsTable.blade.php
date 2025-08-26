<records-table 
    :job="{{json_encode($job)}}" 
    :is-vendor="{{json_encode(auth()->user()->hasRole(['vendor']))}}"
    link-trail="{{$showRouteName}}"
    :is-admin="{{ json_encode(auth()->user()->hasRole(['owner', 'admin', 'manager'])) }}"
    @if(!empty($client->all()) ) :client="{{json_encode($client)}}" @endif
    @if(!empty($entity->all())) :entity="{{json_encode($entity)}}" @endif
    @if(!empty($round->all())) :round="{{json_encode($round)}}" @endif
>
</records-table>