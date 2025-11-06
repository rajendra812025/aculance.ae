<style>
  .fixed-img {
    width: 107px;
    height: 60px;
    object-fit: cover; 
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 2px;
    background-color: #f8f9fa;
  }
</style>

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
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Client</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active"><a href="{{ route('clients') }}">Clients</a></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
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
                <h3 class="card-title">Client Form</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('updateClient', ['id' => $client->id] ) }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="card-body">
                    <div class="row">
                      <div class="form-group col-md-6">
                          <label for="name">Client Name</label>
                          <input type="text" name="name" class="form-control" id="name" value="{{ $client->name }}">
                      </div>  
                      <div class="form-group col-md-6">
                          <label for="address">Address</label>
                          <input type="text" name="address" class="form-control" id="address" value="{{ $client->address }}">
                      </div>
                    </div>

                    <div class="row">
                      <div class="form-group col-md-6">
                          <label for="city">City</label>
                          <input type="text" name="city" class="form-control" id="city" value="{{ $client->city }}">
                      </div>
                      <div class="form-group col-md-6">
                          <label for="state">State</label>
                          <input type="text" name="state" class="form-control" id="state" value="{{ $client->state }}">
                      </div>
                    </div>

                    <div class="row">
                      <div class="form-group col-md-6">
                          <label for="person_name">Contact Person Name</label>
                          <input type="text" name="person_name" class="form-control" id="person_name" value="{{ $client->person_name }}">
                      </div>
                      <div class="form-group col-md-6">
                          <label for="email">Email</label>
                          <input type="email" name="email" class="form-control" id="email" value="{{ $client->email }}">
                      </div>
                    </div>

                    <div class="row">
                      <div class="form-group col-md-6">
                          <label for="mobile">Mobile Number</label>
                          <input type="number" name="mobile" class="form-control" id="mobile" value="{{ $client->mobile }}">
                      </div>
                      <div class="form-group col-md-6">
                          <label for="password">Password</label>
                          <input type="password" name="password" class="form-control" id="password" placeholder="Enter new password (optional)">
                      </div>
                    </div>          

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="logo">Client Logo(optional) <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="logo" id="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if (!empty($client->logo))    
                            <a href="{{ config('app.url') . '/uploads/logo/' . $client->logo }}" target="_blank">                                     
                                <img src="{{ config('app.url') . '/uploads/logo/' . $client->logo }}" alt="Incorporation Certificate" class="fixed-img">
                            </a>
                            @else                                        
                                <img src="{{ config('app.url') . '/uploads/dummy.jpg' }}" alt="No Image Available" class="fixed-img">
                            @endif
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pan">PAN Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="pan_certificate" id="pan_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if (!empty($client->pan_certificate))    
                            <a href="{{ config('app.url') . '/uploads/certificate/' . $client->pan_certificate }}" target="_blank">                                     
                                <img src="{{ config('app.url') . '/uploads/certificate/' . $client->pan_certificate }}" alt="Incorporation Certificate" class="fixed-img">
                            </a>
                            @else                                        
                                <img src="{{ config('app.url') . '/uploads/dummy.jpg' }}" alt="No Image Available" class="fixed-img">
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="logo">Incorporation Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="incorporation_certificate" id="incorporation_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if (!empty($client->incorporation_certificate))    
                            <a href="{{ config('app.url') . '/uploads/certificate/' . $client->incorporation_certificate }}" target="_blank">                                     
                                <img src="{{ config('app.url') . '/uploads/certificate/' . $client->incorporation_certificate }}" alt="Incorporation Certificate" class="fixed-img">
                            </a>
                            @else                                        
                                <img src="{{ config('app.url') . '/uploads/dummy.jpg' }}" alt="No Image Available" class="fixed-img">
                            @endif
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pan">GST Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="gst_certificate" id="gst_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if (!empty($client->incorporation_certificate))    
                            <a href="{{ config('app.url') . '/uploads/certificate/' . $client->gst_certificate }}" target="_blank">                                     
                                <img src="{{ config('app.url') . '/uploads/certificate/' . $client->gst_certificate }}" alt="Incorporation Certificate" class="fixed-img">
                            </a>
                            @else                                        
                                <img src="{{ config('app.url') . '/uploads/dummy.jpg' }}" alt="No Image Available" class="fixed-img">
                            @endif
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label for="mobile">Service Tax(%)</label>
                        <input type="number" name="service_tax" class="form-control" id="service_tax" value="{{ $client->service_tax }}" min="0" max="99" oninput="if(this.value.length > 2) this.value = this.value.slice(0, 2);">
                    </div>

                <!-- Role Permissions (Checkboxes with Better Layout) -->
                    <div class="form-group col-md-12">
                        <label class="fw-bold mb-2" for="permissions">Client Permissions</label>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="dashboard"
                                        {{ is_array($client->permissions ?? []) && in_array('dashboard', $client->permissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dashboard">Dashboard</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="category"
                                        {{ is_array($client->permissions ?? []) && in_array('category', $client->permissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="category">Category Creation</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="menu"
                                        {{ is_array($client->permissions ?? []) && in_array('menu', $client->permissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="menu">Menu Creation</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="setting"
                                        {{ is_array($client->permissions ?? []) && in_array('setting', $client->permissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="setting">Settings</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="order-history"
                                    {{ is_array($client->permissions ?? []) && in_array('order-history', $client->permissions) ? 'checked' : '' }}>
                                    <label class="form-check-label">Order History</label>
                                </div>
                            </div>
                        </div>
                    </div>  
                    
                </div>

                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
                </div>

              </form>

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