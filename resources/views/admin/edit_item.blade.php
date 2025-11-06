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
              <form action="{{ route('updateItem', ['id' => $menu->id] ) }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="card-body"> 
                  
                    <div class="form-group col-md-12">                        
                        <label>Select Category</label>                            
                        <select name="category_id" class="form-control">
                            <option value="" disabled selected>Select Category</option>
                            @foreach ($categorys as $category)
                                <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>  
                    
                    <div class="row">
                      <div class="form-group col-md-6">
                          <label for="description">Item Name</label>
                          <input type="text" name="item_name" class="form-control" value="{{ $menu->item_name }}" >
                      </div>
                      <div class="form-group col-md-6">
                          <label for="price">Price</label>
                          <input type="number" name="price" class="form-control" value="{{ $menu->price }}" >
                      </div>                      
                    </div>               
                    
                    <div class="row">
                      <div class="form-group col-md-6">
                        <label for="description">Description</label>
                        <textarea name="description" class="form-control" id="description" rows="3"> {{ $menu->description }}</textarea>
                      </div>

                      <div class="form-group col-md-6">
                          <label for="item_image">Upload Item Image</label>
                          <input type="file" name="item_image" class="form-control" accept=".jpg, .jpeg, .png, .webp">
                          @if($menu->item_image)
                              <img src="{{ config('app.url') . '/uploads/menu_items/' . $menu->item_image }}" alt="Item Image" width="80" height="60">
                          @else
                              <p class="text-muted">No image uploaded.</p>
                          @endif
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