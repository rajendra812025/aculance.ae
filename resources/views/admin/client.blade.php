@include('admin/layouts/header')

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Main Sidebar Container -->
  @include('admin/layouts/sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1>All Clients</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('addClient') }}">
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> Client</button>
                </a>
            </div>
        </div>
    </div>
    </section>

    @if (session('success') && !empty(session('success')) )
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if (session('error') && !empty(session('error')) )
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Client List</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead class="text-center">
                        <tr>
                            <th>Sr No.</th>
                            <th>Client Logo</th>
                            <th>Client Name</th>
                            <th>Mobile</th>
                            <th>Email</th>                                                                 
                            <th>Contact Person </th>                                                                                                       
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                    @php
                    $i = 1;
                    @endphp

                        @foreach ($clients as $client)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>
                                    @if($client->logo)
                                        <img src="{{ config('app.url') . '/uploads/logo/' . $client->logo }}" 
                                                class="rounded-circle" alt="logo" width="60" height="60">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $client->name }}</td>
                                <td>{{ $client->mobile }}</td>
                                <td>{{ $client->email }}</td>                                                                             
                                <td>{{ $client->person_name }}</td>                                                                                                                     
                                <td>
                                    @if ($client->status == 1)
                                        <a href="javascript:void(0);" title="Set Inactive" class="badge badge-success changeStatus" data-status="0" data-id="{{ $client->id }}">
                                            Active
                                        </a>
                                    @else
                                        <a href="javascript:void(0);" title="Set Active" class="badge badge-danger changeStatus" data-status="1" data-id="{{ $client->id }}">
                                            Inactive
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('editClient', $client->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>&nbsp
                                    <!-- <a href="#" class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="deleted('{{ $client->id }}')" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a> -->
                                </td>
                            </tr>
                        @endforeach
                    </tbody>                  
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            </div>
            <!-- /.card -->
            </div>       
          
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
  @include('admin/layouts/footer')

  <script>
        $(document).ready(function () {
            $('.changeStatus').on('click', function () {
                var id = $(this).data('id');
                var status = $(this).data('status');

                if (status == 0) {
                    confirmationMessage = 'Do you want to Inactive this?';
                } else if (status == 1) {
                    confirmationMessage = 'Do you want to Active this?';
                } else {
                    confirmationMessage = 'Are you sure?';
                }

                if (confirm(confirmationMessage))
                
                $.ajax({
                    url: 'client-change-status',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', status: status,  id: id },
                    success: function (response) {
                        console.log(response);
                        location.reload(true);
                    },
                    error: function (error) {
                        console.error(error);
                    }
                });
                
            });
        });
    </script>

    <script type="text/javascript">    
        function deleted(id) {
            if (confirm('Are you sure you want to remove this item?')) {            
                $.ajax({
                    url: 'client-delete/' + id,
                    type: 'POST', 
                    data: {_token: '{{ csrf_token() }}'},                
                    success: function(response) {                    
                        console.log(response);
                        location.reload();
                    },
                    error: function(xhr, status, error) {                    
                        console.error(error);
                        alert('An error occurred while deleting the item.'); // Alert on error
                    }
                });
            }
        }
    </script>

    <script type="application/javascript">
        /** After windod Load */
        $(window).bind("load", function() {
        window.setTimeout(function() {
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove();
            });
        }, 3000);
        });
    </script>
