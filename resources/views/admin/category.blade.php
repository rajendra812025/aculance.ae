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
            <h1>All Category</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('addCategory') }}">
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i> Category
            </button>
            </a>
        </div>
        </div>
    </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Category</h3>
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
                            <th>Category Name</th>                                                                                                       
                            <th>GST(%)</th>                                                                                                       
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                    @php
                    $i = 1;
                    @endphp

                        @foreach ($categorys as $category)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $category->name }}</td>                                                                                                                     
                                <td>{{ $category->gst }}</td>                                                                                                                     
                                <td>
                                    @if ($category->status == 1)
                                        <a href="javascript:void(0);" title="Set Inactive" class="badge badge-success changeStatus" data-status="0" data-id="{{ $category->id }}">
                                            Active
                                        </a>
                                    @else
                                        <a href="javascript:void(0);" title="Set Active" class="badge badge-danger changeStatus" data-status="1" data-id="{{ $category->id }}">
                                            Inactive
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('editCategory', $category->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>&nbsp
                                    <a href="#" class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="deleted('{{ $category->id }}')" title="Delete">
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

                if (status == 0) {
                    confirmationMessage = 'Do you want to Inactive this?';
                } else if (status == 1) {
                    confirmationMessage = 'Do you want to Active this?';
                } else {
                    confirmationMessage = 'Are you sure?';
                }

                if (confirm(confirmationMessage))
                
                $.ajax({
                    url: 'category-change-status',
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
                    url: 'category-delete/' + id,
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
