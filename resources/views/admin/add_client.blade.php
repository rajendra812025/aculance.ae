@include('admin/layouts/header')

<style>
    .error {
        color: #f54747;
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
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Client</h1>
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
              <form id="client-form" action="{{ route('insertClient') }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="name">Client Name</label>
                            <input type="text" name="name" class="form-control" id="name" placeholder="Enter Clients Name">
                        </div>  
                        <div class="form-group col-md-6">
                            <label for="address">Address</label>
                            <input type="text" name="address" class="form-control" id="address" placeholder="Enter Address">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="city">City</label>
                            <input type="text" name="city" class="form-control" id="city" placeholder="Enter City">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="state">State</label>
                            <input type="text" name="state" class="form-control" id="state" placeholder="Enter State">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="person_name">Contact Person Name</label>
                            <input type="text" name="person_name" class="form-control" id="person_name" placeholder="Enter Contact Person Name">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="mobile">Mobile Number</label>
                            <input type="number" name="mobile" class="form-control" id="mobile" placeholder="Enter Mobile Number">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" id="password" placeholder="Enter Password">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="logo">Client Logo(optional) <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="logo" id="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pan">PAN Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="pan_certificate" id="pan_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="logo">Incorporation Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="incorporation_certificate" id="incorporation_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pan">GST Certificate <span class="text-danger">*(Accept: jpg, jpeg, png, webp)</span></label>
                            <input type="file" name="gst_certificate" id="gst_certificate" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label for="mobile">Service Tax(%)</label>
                        <input type="number" name="service_tax" class="form-control" id="service_tax" placeholder="Enter Service Tax(%)" min="0" max="99" oninput="if(this.value.length > 2) this.value = this.value.slice(0, 2);">
                    </div>

                    <!-- Role Permissions (Checkboxes with Better Layout) -->
                    <div class="form-group col-md-12">
                        <label class="fw-bold mb-2" for="permissions">Client Permissions</label>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="dashboard">
                                    <label class="form-check-label">Dashboard</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="category">
                                    <label class="form-check-label">Category Creation</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="menu">
                                    <label class="form-check-label">Menu Creation</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="setting">
                                    <label class="form-check-label">Settings</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="order-history">
                                    <label class="form-check-label">Order History</label>
                                </div>
                            </div>
                        </div>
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

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize jQuery validation
            $("#client-form").validate({
                rules: {
                    name: {
                        required: true,
                    },
                    person_name: {
                        required: true,
                    },
                    address: {
                        required: true,
                    },
                    city: {
                        required: true,
                    },
                    state: {
                        required: true,
                    },
                    mobile: {
                        required: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                    },
                    service_tax: {
                        required: true
                    }, 
                    incorporation_certificate: {
                        required: true                        
                    },
                    gst_certificate: {
                        required: true                       
                    },
                    pan_certificate: {
                        required: true                        
                    },                   
                },
                messages: {
                    name: {
                        required: "Name is required."
                    },
                    person_name: {
                        required: "Contact person name is required."
                    },
                    address: {
                        required: "Address is required."
                    },
                    city: {
                        required: "City is required."
                    },
                    state: {
                        required: "State is required."
                    },
                    mobile: {
                        required: "Mobile number is required.",
                        minlength: "Mobile number must be exactly 10 digits.",
                        maxlength: "Mobile number must be exactly 10 digits."
                    },
                    email: {
                        required: "Email address is required.",
                        email: "Please enter a valid email address."
                    },
                    password: {
                        required: "Password is required."
                    },
                    service_tax: {
                        required: "Service tex is required."
                    },
                    incorporation_certificate: {
                        required: "Incorporation certificate is required."                        
                    },
                    gst_certificate: {
                        required: "GST certificate is required."                        
                    },
                    pan_certificate: {
                        required: "PAN certificate is required."                        
                    },                    
                },
                submitHandler: function (form) {
                    $(".error-message").remove();
                    var formData = new FormData(form);
                    
                    $.ajax({
                        url: $(form).attr('action'),
                        method: 'POST',
                        data: formData,
                        contentType: false, // Important for file upload
                        processData: false,  
                        success: function (response) {                            
                            if (response.status === "success" && response.redirect_url) {
                                window.location.href = response.redirect_url;
                            } else {
                                alert("Client added, but no redirect URL provided.");
                            }
                        },
                        error: function (xhr, status, error) {
                        if (xhr.status === 422) { // Laravel validation error status
                            var errors = xhr.responseJSON.errors;                            
                            if (errors.mobile) {
                                $("#mobile").after('<span class="error-message text-danger">' + errors.mobile[0] + '</span>');
                            }
                            if (errors.email) {
                                $("#email").after('<span class="error-message text-danger">' + errors.email[0] + '</span>');
                            }                                                              
                            } else {
                                alert('An unexpected error occurred. Please try again.');
                            }        
                        }
                    });
                }
            });
        });
    </script>