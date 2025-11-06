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
                <h1>All Orders</h1>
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
                <h3 class="card-title">Order List</h3>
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
                            <th>Customer Name</th>   
                            <th>Customer No.</th>                                                     
                            <th>Subtotal</th>                                                  
                            <th>Tax</th>
                            <th>Total</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @php $i = 1; @endphp
                        @foreach ($orders as $v)
                            <tr>
                                <!--<td>{{ $i++ }}</td>-->
                                <td>
                                    <a href="{{ route('ordersView', $v->id) }}" class="menu-title-link" title="View Order">
                                        {{ ucfirst($v->name) }}
                                    </a>                                    
                                </td>
                                <td>{{ ucfirst($v->mobile) }}</td>                                                          
                                <td>₹{{ $v->subtotal }}</td>                                                                                      
                                <td>₹{{ $v->tax }}</td>                                                                                      
                                <td>₹{{ $v->total }}</td>                                                                                      
                                <td>{{ \Carbon\Carbon::parse($v->created_at)->format('F d, Y') }}</td>                                                                                   
                                <td>
                                    @if ($v->status == 0)
                                        <span class="badge badge-warning" title="Pending">Pending</span>
                                    @elseif ($v->status == 1)
                                        <span class="badge badge-success" title="Accepted">Accepted</span>
                                    @else
                                        <span class="badge badge-danger" title="Rejected">Rejected</span>
                                    @endif
                                </td>                                                                                   
                                <td>
                                    <a href="{{ route('ordersView', $v->id) }}" class="btn btn-sm btn-info" title="View Order">
                                        <i class="fas fa-eye"></i>
                                    </a>&nbsp;
                                    <!-- <a href="javascript:void(0);" onclick="deleted('{{ $v->id }}')" class="btn btn-sm btn-danger" title="Delete">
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
