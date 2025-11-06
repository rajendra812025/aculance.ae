@include('admin/layouts/header')

<style>
    .error {
        color: red;
    }
</style>

@php
    $userType = session('user_type');
    $userId = session('user_id');
@endphp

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
            <h1>Create Menu</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active"><a href="{{ route('menus') }}">Menus</a></li>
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
                <h3 class="card-title">Menu Form</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('insertMenu') }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="card-body">
                    <div class="row">                
                        <div class="form-group col-md-4">                        
                            <label>Select Client</label>
                            <select name="client_id" id="client_id" class="form-control" required>
                                @if($userType === 'client' || $userType === 'admin-as-client')
                                    <option value="{{ $userId }}" selected>{{ session('user_name') }}</option>
                                @else
                                    <option value="" disabled selected>Select Client</option>
                                    @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div> 
                        <div class="form-group col-md-4">
                            <label for="theme">Select Theme</label>
                            <select name="theme" id="theme" class="form-control" required>
                                <option value="" disabled selected>Select Theme</option>
                                <option value="dark">Dark</option>
                                <option value="light">Light</option>
                                <option value="colorful">Colorful</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="meal_type">Menu Name</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter Menu Name" required>
                        </div>                      
                    </div> 

                    <div class="row">
                      <div class="form-group col-md-6">
                          <label>Upload Item Images (match names in CSV)</label>
                          <input type="file" name="images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
                      </div>  
                      <div class="form-group col-md-6">
                          <label for="">Add Items in Bulk (CSV) </label>
                          <input type="file" name="csv" class="form-control" id="csv" accept=".csv" required>
                      </div>                      
                    </div>  
                    
                    <div class="form-group col-md-12">
                        <label for="description">Description</label>
                        <textarea name="comment" class="form-control" id="description" rows="3" placeholder="Enter Your Text"></textarea>
                    </div>
                </div>
                <!-- Submit Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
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

  