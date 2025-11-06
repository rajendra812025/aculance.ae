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

@include('admin/layouts/header')
<!-- Main Sidebar Container --> 
@include('admin/layouts/sidebar')

    @php
        $roleType = null;
        $permissions = [];

        if (session('user_type') === 'admin') {
            $roleType = session('user_name'); 
        } elseif (session('user_type') === 'client' || session('user_type') === 'admin-as-client') {
            $roleTypeId = session('user_id');
            $role = DB::table('clients')->where('id', $roleTypeId)->first();

            if ($role && $role->permissions) {
                $permissions = json_decode($role->permissions, true); 
            }
        }      
    @endphp

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          @if(empty($permissions) || in_array('menu', $permissions))
          <div class="col-lg-4 col-6">            
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $totalMenu }}</h3>
                <p>Total Menu Items</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('menus') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          @endif 
          <!-- ./col -->
          
          @if(!empty(session('user_type')) && session('user_type') === 'admin')
          <div class="col-lg-4 col-6">            
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $totalClient }}</h3>
                <p>Client Registrations</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="{{ route('clients') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          @endif 
          <!-- ./col -->

          @if(empty($permissions) || in_array('category', $permissions))
          <div class="col-lg-4 col-6">            
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $totalCategory }}</h3>
                <p>Total Category</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="{{ route('category') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          @endif             
        </div>
        
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Order List Section -->
    <section class="content pt-3">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Recent Orders</h3>
          </div>
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead class="text-center">
                <tr>
                  <th>Customer Name</th>   
                  <th>Customer No.</th>                                                     
                  <th>Subtotal</th>                                                  
                  <th>GST</th>
                  <th>Total</th>
                  <th>Order Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody class="text-center">
                @foreach ($orders as $v)
                  <tr>
                    <td>
                      <a href="{{ route('ordersView', $v->id) }}" class="menu-title-link" title="View Order">
                        {{ ucfirst($v->name) }}
                      </a>                                    
                    </td>
                    <td>{{ ucfirst($v->mobile) }}</td>                                                          
                    <td>{{ $v->subtotal }}</td>                                                                                      
                    <td>{{ $v->tax }}</td>                                                                                      
                    <td>{{ $v->total }}</td>                                                                                      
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
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

  </div>
  <!-- /.content-wrapper -->
  @include('admin/layouts/footer')

  