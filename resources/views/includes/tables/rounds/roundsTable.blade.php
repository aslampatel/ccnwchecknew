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
    </tbody>
</table>

@section('scripts')
<script>
    function unassignSubcontractor(roundId){
        $.ajax({
            url: `/rounds/${roundId}/unassign`,
            type: 'PUT',
            data: {
                _token: "{{csrf_token()}}"
            },
            dataType: "json",
            success: function(resultData) { 
                console.log(resultData) 
                window.location.reload();
            }
        });
    }


    $(document).ready(()=>{
        
        let columns =  [
            { "data": "id" },
            { 
                "data": "name", 
                render: function(data, type, row, meta){
                    return '<a href="/rounds/'+row.id+'">'+row.name+'</a><a href="/rounds/'+row.id+'" class="btn btn-default btn-sm capt-edit-btn">Edit</a>';
                }
            },
            { "data": "address.full_address", name:"address.address_line_1" },
            { "data": "number_of_jobs", searchable: false,  },
            { 
                "data": "status",
                searchable: false, 
                render: function(data, type, row, meta){
                    if (row.is_cancelled){
                        return '<td><span class="label label-danger">'+row.status+'</span></td>';
                    }else if (row.is_paused){
                        return '<td><span class="label label-warning">'+row.status+'</span></td>';
                    }else if (row.is_new){
                        return '<td><span class="label label-primary">'+ row.status+ '</span></td>';
                    }else if  (row.is_active){
                        return '<td><span class="label label-success">'+ row.status+'</span></td>';
                    }
                }
            }
        ];
        @if (Auth::user()->hasRole(['vendor']))
        columns.push({
            "data":"subcontractor.user.first_name",
            render: function(data, type, row, meta){

                return '<span class="label label-'+(row.subcontractor ? 'success' : 'default')+'">'+(row.subcontractor && row.subcontractor.user ? (row.subcontractor.user.first_name +' '+ row.subcontractor.user.last_name + `<i class="fa fa-times-circle" onclick="unassignSubcontractor(${row.id})" style="margin-left:5px; cursor:pointer;" aria-hidden="true"></i>` ) : 'None')+'</span>'
            }
        });
        @endif

        @if (Auth::user()->hasRole(['owner', 'admin', 'manager', 'vendor']))

        let isVendor = @if (Auth::user()->hasRole(['vendor'])) 1 @else 0 @endif;

        function generateActionButtons(row){

            if(row.is_active && !row.is_new){
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#pause-modal" href="/rounds/'+row.id+'/pause">Pause</a></li>'
            }
            else if (row.is_active){
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#deactivate-modal" href="/rounds/'+row.id+'/deactivate">Deactivate</a></li>'
            }
            else{
                return '<li><a class="resource-actions" data-toggle="modal" data-target="#activate-modal" href="/rounds/'+row.id+'/activate">Activate</a></li>'
            }
        }


        function unorderedList(row){
            if (!isVendor){
                return  '<ul class="dropdown-menu">' 
                        + generateActionButtons(row)
                        +'<li role="separator" class="divider"></li>'
                        +'<li><a class="resource-actions" data-target="#delete-modal" data-toggle="modal" href="/rounds/'+row.id+'/delete">Delete</a></li>'
                        +'</ul>';
            }else{
                return '<ul class="dropdown-menu">' +
                            '<li><a class="resource-actions" data-target="#assign-modal" data-toggle="modal" href="/rounds/'+row.id+'/assign">Assign To Subcontractor</a></li>'+
                        '</ul>';
            }
        }

        columns.push({
            "data":"action",
            searchable: false, 
            orderable: false,
            render: function (data, type, row, meta){
                return '<div class="btn-group" id="btn-group-'+row.id+'">'+
                        '<button class="btn btn-default btn-sm dropdown-toggle dt-btn" data-id="'+row.id+'" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+
                            'Actions<span class="caret"></span>'
                        +'</button>'
                        + unorderedList(row)
                    +'</div>'
            }
        });
        @endif

        $('#rounds-table').DataTable({
          'ajax':'/rounds/data',
          'serverSide': true,
          'processing':true,
          "columns": columns
        }).on('xhr', function(e, settings, json ) {
            setTimeout(() => {
                $('.dropdown-toggle').dropdown();
            }, 200);
        });

        //   $(document).on("click", ".dt-btn", function() {
        //     let id = $(this).data("id");
        //     let expanded = $(this).attr("aria-expanded");

        //     if (expanded == "false" || !expanded) {
        //     $("#btn-group-" + id).addClass("open");
        //     $(this).attr("aria-expanded", true);
        //     } else {
        //     $("#btn-group-" + id).removeClass("open");
        //     $(this).attr("aria-expanded", false);
        //     }
        // });

        // that button group broke; this is a hacky way
    })
</script>
@endsection

