@extends("vendor.template.layout")

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

              <!-- Ajax Sourced Server-side -->
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{$mode ?? $page_heading}}</h5>
                    
                    <a href="{{route('user_cards.create')}}" class="main-btn primary-btn btn-hover btn-sm"><i class='bx bx-plus'></i> Add Card</a>
                   
                  </div>
                <div class="card-body">
                  <div class="card-datatable text-nowrap">
                    <div class="table-responsive">
                    <table class="datatables-ajax table table-condensed" id="tabelist">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Card Number</th>
                              <th>Created Date</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach ($list as $key => $user_card)
                          <tr>
                              <td>{{ $key + 1 }}</td>
                              <td>{{ $user_card->card_number }}</td>
                             
                              <td>{{ $user_card->created_at->format('d M Y') }}</td>
                              <td>
                                   @if($user_card->is_default!=1)
                                  <form action="{{ route('user_cards.destroy', ['id' => encrypt($user_card->id)]) }}" method="POST" style="display:inline;">
                                      @csrf
                                      @method('GET')
                                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                  </form>
                                   
                                  <form action="{{ route('user_cards.make_default', ['id' => encrypt($user_card->id)]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('GET')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want this card make default?')">Make Default</button>
                                </form>
                                @endif
                              </td>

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


