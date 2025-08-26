<div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row">
                <div class="col-sm-8">
                    Missed Jobs
                </div>
                <div class="col-sm-4 text-right">
                
                    <a href="{{ route('admin.v2.vendors.missed_jobs.download_csv', $vendor->id) }}"  class="btn btn-primary">
                        <i class="fa fa-download" aria-hidden="true"></i> Download CSV
                    </a>
                
                </div>
            </div>
        </div>
        <div class="panel-body">
            <div class="col-md-12">
                {{-- <table class="table" id="missed-jobs-table">
                    <thead class="capt-table-head">
                        <tr>
                            <th>Job ID</th>
                            <th>Record ID</th>
                            <th>Job Name</th>
                            <th>Job Type</th>
                            <th>Round Name</th>
                            <th>Expected Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>  --}}

                <missed-job :vendor="{{json_encode($vendor)}}"></missed-job>
            </div>
        </div>
    </div>
</div>
   


{{-- <script>
    $(document).ready(function() {
        let columns = [
            { 
                "data": "job.id"
            },
            { 
                "data": "record.id" 
            },
            { 
                "data": "job.name",
            },
            { 
                "data": "job.type",
            },
            { 
                "data": "job.round.name"
            },
            { 
                "data": "record.due_date"
            },
        ]
        $('#missed-jobs-table').DataTable({
            ajax: "{{ $datatableSource }}",
            serverSide: true,
            processing:true,
            paging: false,
            searching: false, columns: columns
        });
    })
</script> --}}