@include('admin/layouts/header')

<style>
.menu-title-link {
    color: #000;
    text-decoration: none;
    font-weight: bold;
}

.menu-title-link:hover {
    color: #dc3545; /* red */
    text-decoration: underline;
}
</style>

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
                <h1>All Menus</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('addMenu') }}">
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> Menu</button>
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
                <h3 class="card-title">Menu List</h3>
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
                            <th>Menu Name</th> 
                            <th>Type</th>
                            <th>Client Name</th> 
                            <th>QR Code</th>                                                  
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @php $i = 1; @endphp
                        @foreach ($groupedMenus as $v)
                            <tr>
                                <td>{{ $i++ }}</td>   
                                <td>
                                    <a href="{{ route('menus.items', $v->id) }}" class="menu-title-link" title="View Items">
                                        {{ ucfirst($v->title) }}
                                    </a>
                                </td>  
                                <td>{{ $v->menuType->type ?? 'N/A' }}</td>                            
                                <td>{{ $v->clientType->name ?? '-' }}</td>
                                <td class="position-relative">
                                    @if($v->qr_code)
                                        <div style="position: relative; display: inline-block;">
                                            <img src="{{ config('app.url') . '/uploads/qr_code/' . $v->qr_code }}" alt="QR Code" width="50" height="50" style="border: 1px solid #ccc; border-radius: 4px;">
                                            <a href="{{ config('app.url') . '/uploads/qr_code/' . $v->qr_code }}" download class="download-icon" title="Download QR Code" 
                                            style="position: absolute; bottom: 0px; right: 0px; background: rgba(255, 255, 255, 0.8); padding: 2px 4px; border-radius: 0 4px 0 4px;">
                                                <i class="fas fa-download" style="font-size: 12px; color: #dc3545;"></i> {{-- Blue icon --}}
                                            </a>
                                        </div>
                                    @else
                                        No QR
                                    @endif
                                </td>                                                               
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
                                    <a href="{{ route('editMenu', $v->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>&nbsp;
                                    <a href="javascript:void(0);" onclick="deleted('{{ $v->id }}')" class="btn btn-sm btn-danger" title="Delete">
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
                    url: 'menu-change-status',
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
                    url: 'menu-delete/' + id,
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
        }, 5000);
        });
    </script>
