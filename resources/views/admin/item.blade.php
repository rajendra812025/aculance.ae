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
                    <h1>All Menu Items</h1>
                </div>
                <!-- <div class="col-sm-6 text-right">
                    <a href="{{ route('menus'); }}">
                        <button class="btn btn-primary"><i class="fa fa-arrow-left me-1"></i> Back</button>
                    </a>
                </div> -->
                <div class="col-sm-6 text-right">
                    @if($menuQR->qr_code)
                        <img src="{{ config('app.url') . '/uploads/qr_code/' . $menuQR->qr_code }}" alt="QR Code" width="70" height="60">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                                        
                    <a href="{{ route('menus'); }}">
                        <button class="btn btn-primary"><i class="fa fa-arrow-left me-1"></i> Back</button>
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
                <h3 class="card-title">Menu Item List</h3>
              </div>                
              <!-- /.card-header -->
              <!-- form start -->
              <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead class="text-center">
                        <tr>
                            <!-- <th>Sr No.</th> -->
                            <th>Item Image</th>                           
                            <th>Category</th>                            
                            <th>Item</th>                            
                            <th>Type</th>                            
                            <th>Price</th>                        
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                    @php
                    $i = 1;
                    @endphp

                        @foreach ($menus as $v)
                            <tr>
                                <!-- <td>{{ $i++ }}</td> -->
                                <td>
                                    @if($v->item_image)
                                        <img src="{{ config('app.url') . '/uploads/menu_items/' . $v->item_image }}" 
                                             class="rounded-circle" alt="Item Image" width="60" height="60">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>                               
                                <td>{{ $v->categoryType->name }}</td>                                
                                <td>{{ $v->item_name }}</td>                                
                                <td>{{ $v->type }}</td>                                
                                <td>{{ $v->price }}</td>                          
                                <td>
                                    @if ($v->status == 1)
                                        <a href="javascript:void(0);" title="Set Inactive" class="badge badge-success changeStatus" data-status="0" data-id="{{ $v->id }}">
                                            Active
                                        </a>
                                    @else
                                        <a href="javascript:void(0);" title="Set Active" class="badge badge-danger changeStatus" data-status="1" data-id="{{ $v->id }}">
                                            Inactive
                                        </a>
                                    @endif
                                </td>                                                                                                             
                                <td>
                                    <a href="{{ route('editItem', $v->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>&nbsp
                                    <a href="#" class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="deleted(this)" data-url="{{ route('itemDelete', $v->id) }}" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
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
            $(document).on('click', '.changeStatus', function () {
                var id = $(this).data('id');
                var status = $(this).data('status');

                let confirmationMessage = (status == 0)
                    ? 'Do you want to Inactive this?'
                    : 'Do you want to Active this?';

                if (confirm(confirmationMessage)) {
                    $.ajax({
                        url: '{{ route("itemChangeStatus") }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: status,
                            id: id
                        },
                        success: function (response) {
                            console.log(response);                        
                            location.reload(true);
                        },
                        error: function (error) {
                            console.error(error);
                            alert('Something went wrong!');
                        }
                    });
                }
            });
        });
    </script>   

    <script type="text/javascript">
        function deleted(button) {
            const url = button.getAttribute('data-url');
            if (confirm('Are you sure you want to remove this item?')) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('An error occurred while deleting the item.');
                    }
                });
            }
        }
    </script>

    <script type="application/javascript">        
        $(window).bind("load", function() {
        window.setTimeout(function() {
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove();
            });
        }, 3000);
        });
    </script>
