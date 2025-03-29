@extends("admin.template.layout")

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

              <!-- Ajax Sourced Server-side -->
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{$mode ?? $page_heading}}</h5>
                    
                  </div>
                <div class="card-body">
                  <div class="card-datatable text-nowrap">
                    <div class="table-responsive">
                    <table class="datatables-ajax table table-condensed" id="tabelist">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Business Name</th>
                              <th>Phone</th>
                              <th>Description</th>
                              <th>Created Date</th>
                            
                          </tr>
                      </thead>
                      <tbody>
                          @foreach ($datamain as $key => $row)
                          <tr>
                              <td>{{ $key + 1 }}</td>
                              <td>{{ $row->name }}</td>
                              <td>{{ $row->email }}</td>
                              <td>{{ $row->business_name }}</td>
                              <td>{{ $row->dial_code }}{{ $row->phone }}</td>
                              <td tyle="word-wrap: break-word; word-break: break-word; white-space: normal; max-width: 300px; overflow-wrap: break-word;">{{ $row->enquiry }}</td>
                              <td>{{ $row->created_at->format('d M Y') }}</td>
                              

                          </tr>
                          @endforeach
                      </tbody>
                  </table>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Ajax Sourced Server-side -->

        </div>
@stop
@section('script')
<script>
  jQuery(document).ready(function(){

      App.initTreeView();

  })
</script>
<script>
        $('#tabelist').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
@stop


