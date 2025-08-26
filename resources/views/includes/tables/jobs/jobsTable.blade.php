@if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
<div style="margin-bottom:20px;">
    <div class="row">
        <div class="col-xs-2">
            <div class="btn-group">
                <button class="btn btn-default btn-sm dt-jobs dropdown-toggle dt-btn" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Actions<span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    <li><a data-toggle="modal" class="resource-actions"  data-toggle="modal" data-target="#pause-bulk-modal" href="{{route('admin.v2.jobs.pause')}}">Pause</a></li>
                    <li><a data-toggle="modal" class="bulk-actions" id="edit-bulk" onclick="openModal()" style="cursor:pointer;">Edit</a></li>
                    <li><a data-toggle="modal" class="bulk-actions" id="activate-bulk" data-href="{{route('admin.v2.jobs.activate')}}" href="#">Activate</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a data-toggle="modal" class="resource-actions" id="cancel-bulk"  data-target="#cancel-modal" href="{{route('admin.v2.jobs.cancel')}}">Cancel</a></li>
                </ul>
            </div>
        </div>
        <div class="col-xs-2">
            <select name="status_filter" id="status_filter" class="form-control">
                <option value="all">All</option>
                <option value="active">Active</option>
                <option value="cancelled">Cancelled</option>
                <option value="paused">Paused</option>
            </select>
        </div>    
    </div>

</div>
@endif

<table class="table" id="jobs-table">
    <thead class="capt-table-head">
        <tr>
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
                <th><input class="checkbox-all" type="checkbox" /></th>
            @endif
            <th>ID</th>
            <th>Name</th>
            @if (Auth::user()->hasRole(['client-admin']))
                <th>Entity Name</th>
            @endif
            <th width="25%">Address</th>
            <th>Type</th>
            <th>Active Frequency Rule</th>

            @if(!Auth::user()->hasRole(["vendor", 'subcontractor']))
                <th>Price</th>
            @endif
            
            {{-- <th>First Service Date</th> --}}
            {{-- <th>Service Date</th> --}}
            <th>Status</th>
            <th>Next Due Date</th>
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))

                @if(Route::currentRouteName() == 'admin.clients.entities.show')

                    @can('modify', App\Models\Entity::class)
                        <th>Actions</th>
                    @endcan

                @elseif (Route::currentRouteName() == 'admin.jobs.index')

                    @can('modify', App\Models\Job::class)
                        <th>Actions</th>
                    @endcan

                @elseif (Route::currentRouteName() == 'admin.entities.show')

                    @can('modify', App\Models\Entity::class)
                        <th>Actions</th>
                    @endcan

                @elseif (Route::currentRouteName() == 'admin.rounds.show')

                    @can('modify', App\Models\Round::class)
                        <th>Actions</th>
                    @endcan

                @endif

            @endif

            @if (Auth::user()->hasRole(['vendor']))
                <th>Round</th>
                <th>Subcontractor</th>
            @endif
            @if (Auth::user()->hasRole(['client-admin']))
                <th>Times Completed</th>
            @endif
        </tr>
    </thead>
    <tbody>

    </tbody>
</table>

<bulk-edit-modal></bulk-edit-modal>
@section('scripts')
<script>
    let selectedRows = [];
    let rows = { data:[] };

    function openModal(){
        var event = new CustomEvent("open-edit-modal", {
			detail: true
        });
        
		document.dispatchEvent(event);   
    }
    $(function(){

        let columns = [
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
            { 
                data:"", 
                searchable: false,
                orderable: false,
                render: function (data, type, row, meta) {
                    return `<input type="checkbox" data-row-id="${row.id}" id="checkbox-row-${row.id}" class="checkbox-row" />`;
                }
            },
            @endif
            { "data": "id" },
            { 
                "data": "name",
                searchable: true,
                render: function(data, type, row, meta){
                    
                    let url = '{{$jobsBaseUrl}}/'+row.id;

                    return '<a href="'+url+'">'+row.name+'</a><a href="'+url+'" class="btn btn-default btn-sm capt-edit-btn">Edit</a>'
                }
            },
            { 
                "data": "address.address_line_1", 
                searchable: false,
                render: function(data, type, row, meta){
                    return row.address.full_address;
                }
            },
            { "data": "type",searchable: false },
            { 
                "data": "active_rule", searchable: false
            },
            @if(!auth()->user()->hasRole(['vendor', 'subcontractor']))
            { "data": "price", searchable: false, },
            @endif
            // { "data": "first_service_date", searchable: false, },
            // { "data": "upload_at", searchable: false, },
            { 
                "data": "status",
                searchable: false, 
                render: function(data, type, row, meta){
                    if (row.is_cancelled){
                        return '<td><span class="label label-danger">'+row.status+'<span></td>';
                    }else if (row.is_paused){
                        return '<td><span class="label label-warning">'+row.status+'<span></td>';
                    }else if (row.is_new){
                        return '<td><span class="label label-primary">'+ row.status+ '<span></td>';
                    }else if  (row.is_active){
                        return '<td><span class="label label-success">'+ row.status+'<span></td>';
                    }
                }
            },
            {
                data: "latest_records", 
                searchable: false, 
                sortable: false,
                render: (data, type, row, meta) => {
                    if (row.latest_records.length > 0) {
                        return `<td>${row.latest_records[0].due_date}</td>`
                    } else {
                        return `<td>N/A</td>`;
                    }
                }
            }
        ]

        @if (Auth::user()->hasRole(['client-admin']))
        columns.splice(2, 0, {
            searchable: false,
            data:'entity.name',
            sortable: true,
            render: function(data, type, row, meta){
                return row.entity ? row.entity.name : 'N/A';
            }
        })
        @endif

        function getActionButtons(row){
            let baseUrl = '{{$jobsBaseUrl}}/'+row.id;
            if(parseInt(row.is_active) && !row.is_new){
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#pause-modal" href="'+baseUrl+'/pause">Pause</a></li>';
            }else if(!row.is_active){
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#activate-modal" href="'+baseUrl+'/activate">Activate</a></li>';
            }

            if(!row.is_cancelled){
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#cancel-modal" href="'+baseUrl+'/cancel">Cancel</a></li>';
            }
        }

        function roleRules(){
            let it = null
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
                @if(Route::currentRouteName() == 'admin.clients.entities.show')
                    @can('modify', App\Models\Entity::class)
            it = 1;
                    @endcan

                @elseif (Route::currentRouteName() == 'admin.entities.show')

                    @can('modify', App\Models\Entity::class)
            it = 2
                    @endcan

                @elseif (Route::currentRouteName() == 'admin.jobs.index')
                    @can('modify', App\Models\Job::class)
            it=3
                    @endcan
                @elseif (Route::currentRouteName() == 'admin.rounds.show')

                    @can('modify', App\Models\Round::class)
            it =4;
                    @endcan
                @endif
            @endif

            return it;
        }
        
        function actions(row){
            let role = roleRules();
            
            if (role !== null){
                let baseUrl = '{{$jobsBaseUrl}}/'+row.id;
                
                return '<div class="btn-group" id="btn-group-'+row.id+'">'+
                    '<button class="btn btn-default btn-sm dt-jobs dropdown-toggle dt-btn" data-id="'+row.id+'"  type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+
                        'Actions<span class="caret"></span>' +
                    '</button>'+
                    '<ul class="dropdown-menu">'+
                        getActionButtons(row)+
                        '<li role="separator" class="divider"></li>'+
                        '<li><a class="resource-actions" data-toggle="modal" data-target="#delete-modal" href="'+baseUrl+'/delete">Delete</a></li>'+
                    '</ul>'+
                '</div>';
            }
            return "";

        }
        
        if (roleRules() !== null){
            columns.push({ 
                "data": "actions", 
                searchable: false, 
                orderable: false,
                render:  function(data, type, row, meta){
                    return actions(row);      
                } 
            })
        }
        

        // fill these
        @if (Auth::user()->hasRole(['vendor']))
        // remove the shitty price
        let priceIndex= columns.findIndex(function(column) {
            if (column.data == 'price') return true;
        })
        if (priceIndex >=0) columns.splice(priceIndex, 1);

        columns.push({
            data:"round_id",
            render: function(data, type, row, meta){
                return '<span class="label label-'+(row.round_id ? 'success' : 'default')+'">'+(row.round ? row.round.name : 'None')+'<span>'
            }
        })

        columns.push({
            data:"round.subcontractor.user.first_name",
            render: function(data, type, row, meta){
                return '<span class="label label-'+ ( (row.round && row.round.subcontractor && row.round.subcontractor.user) ? 'success' : 'default') +'">'+ ((row.round && row.round.subcontractor && row.round.subcontractor.user) ? (row.round.subcontractor.user.first_name + ' ' + row.round.subcontractor.user.last_name) : 'None')+ '<span>';
            }
        })
                
        @endif


        @if (Auth::user()->hasRole(['client-admin']))
        columns.push({
            data:"times_completed",
            searchable: false, 
            render: function(data, type, row, meta){
                return row.times_completed
            }
        })
        @endif

        // $.fn.dataTable.ext.errMode = 'throw';
        
        var dtable= $('#jobs-table').DataTable({
            // 'ajax': "{{ $datatableSource }}",
            'serverSide': true,
            'processing':true,
            "columns": columns,
            "ajax": {
            url: "{{ $datatableSource }}",
            data: function (d) {
                d.status =  $('#status_filter').val(),
                d.search =  $('.dataTables_filter input').val()
            }
            },
            "initComplete": function() {
            // var $searchInput  = $('.dataTables_filter input');
            var $searchInput  = $('input[type="search"]');
            var $StatusFilter = $('#status_filter');

            $StatusFilter.unbind().bind('change', function(e) {
              dtable.draw();
            });

            $searchInput.unbind().bind('keyup', function(e) {
                if(this.value.length > 3 || this.value == "") {
                    // dtable.search(this.value).draw();
                    dtable.draw();
                }
            });
        }
        }).on('xhr', function(e, settings, json ) {
            rows = json;
            selectedRows = [];
            $('.checkbox-all').prop('checked', false);

            // reset dropdown toggle again
            setTimeout(() => {
                $('.dropdown-toggle').dropdown();
            }, 200);
        });

            // $(".dataTables_filter input")
            // .unbind()
            // .bind('keyup change', function(e) {
            //     if (e.keyCode == 13 || this.value == "") {
            //         table
            //             .search(this.value)
            //             .draw();
            //     }
            // });

        

        @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
        $(document).on('change', '.checkbox-row', function(event) {
            const elem = $(this)[0];
            const rowId = $(elem).data('rowId');
            let selectedIndex = selectedRows.findIndex(selectedRow => selectedRow == rowId);
            if (selectedIndex < 0) selectedRows.push(rowId);
            else selectedRows.splice(selectedIndex, 1);
        })

        $(document).on('change', '.checkbox-all', function(event) {
            const isChecked = $(this).prop('checked');
            if (isChecked){
                selectedRows = rows.data.map(data => data.id);
                selectedRows.forEach(function (selectedRow){
                    $(`#checkbox-row-${selectedRow}`).prop('checked', true);
                });
            } else {
                selectedRows = []
                rows.data.forEach(function(row){
                    $(`#checkbox-row-${row.id}`).prop('checked', false);
                })
            }   

        });

        $('.bulk-actions').click(async function(e) {
            e.preventDefault();
            try {
                await $.ajax(
                    {
                        url: $($(this)[0]).data('href'), 
                        method: 'PUT', 
                        data : {
                            job_ids: selectedRows,
                            _token: "{{csrf_token() }}"
                        }
                    }
                );
                location.reload();
            } catch(err) {
                console.error(err);
            }
        });

        $('.pause-bulk-action').click(async function(e) {
            e.preventDefault();
            try {
                await $.ajax(
                    {
                        url: $("#pause-bulk-modal-form").attr('action'), 
                        method: 'PUT', 
                        data : {
                            job_ids: selectedRows,
                            comments: $("#pause-bulk-modal-form").find(".comments").val(),
                            start_at: $("#pause-bulk-modal-form").find(".start_at").val(),
                            end_at: $("#pause-bulk-modal-form").find(".end_at").val(),
                            _token: "{{csrf_token() }}"
                        }
                    }
                );
                location.reload();
            } catch(err) {
                var errorText = '';
				_.forEach(err.responseJSON, function (value) {
					errorText += '' + value + ' ';
				});
                Swal.fire({
    	            title: errorText,
    	            type: "success"
    	        });	
            }
        });
        
        $('.cancel-bulk-action').click(async function(e) {
            e.preventDefault();
            try {
                await $.ajax(
                    {
                        url: $("#cancel-modal-form").attr('action'), 
                        method: 'PUT', 
                        data : {
                            job_ids: selectedRows,
                            comments: $("#cancel-modal-form").find(".comments").val(),
                            _token: "{{csrf_token() }}"
                        }
                    }
                );
                location.reload();
            } catch(err) {
                var errorText = '';
				_.forEach(err.responseJSON, function (value) {
					errorText += '' + value + ' ';
				});
                Swal.fire({
    	            title: errorText,
    	            type: "success"
    	        });	
            }
        });
        @endif
    })
</script>
@endsection
