@include('admin/layouts/header')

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
            <h1>Edit Menu</h1>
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
                <h3 class="card-title">Menus Edit Form</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('updateMenu', ['id' => $menu->id] ) }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="card-body">
                    <div class="row">

                        <div class="form-group col-md-4">                        
                            <label>Select Client</label>
                            <select name="client_id" id="client_id" class="form-control" required>                                
                                @if($userType === 'client' || $userType === 'admin-as-client')            
                                    <option value="{{ $userId }}" selected>{{ session('user_name') }}</option>
                                @else
                                    <option value="" disabled>Select Client</option>
                                    @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" {{ $menu->client_id == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="theme">Select Theme Color</label>
                            <select name="theme" id="theme" class="form-control" required>
                                <option value="" disabled>Select Theme</option>
                                <option value="dark" {{ $menu->theme == 'dark' ? 'selected' : '' }}>Dark</option>
                                <option value="light" {{ $menu->theme == 'light' ? 'selected' : '' }}>Light</option>
                                <option value="colorful" {{ $menu->theme == 'colorful' ? 'selected' : '' }}>Colorful</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="title">Menu Name</label>
                            <input type="text" name="title" class="form-control" value="{{ $menu->title }}" >
                        </div>
                    </div> 

                    <div class="form-group col-md-12">
                        <label for="description">Description</label>
                        <textarea name="comment" class="form-control" id="description" rows="3"> {{ $menu->comment }}</textarea>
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