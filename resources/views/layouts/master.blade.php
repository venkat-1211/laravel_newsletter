<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Single Page Layout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">

    <!-- jQuery and Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <!-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>





    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .header {
            background-color: #343a40;
            color: #fff;
            padding: 15px;
        }
        .sidebar {
            background-color: #f1f1f1;
            height: calc(100vh - 60px);
            padding: 20px;
            border-right: 1px solid #ccc;
        }
        .content {
            padding: 30px;
            background-color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: #fff;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .footer {
            background-color: #343a40;
            color: #fff;
            padding: 15px;
            text-align: center;
        }
        .profile-name {
            color: #ffc107;
            font-weight: bold;
            margin-right: 15px;
        }
    </style>
    @yield('styles')
</head>

<body>

@if(Session::has('success'))
    <script>
        $(document).ready(function () {
            toastr.success("{{ Session::get('success') }}");
        });
    </script>
@endif

@if(Session::has('error'))
    <script>
        $(document).ready(function () {
            toastr.error("{{ Session::get('error') }}");
        });
    </script>
@endif

<!-- Header -->
@include('layouts.header')

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
         @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="col-md-9 content">
            @yield('content')
        </div>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    <p>&copy; 2025 Laravel Profile Layout. All rights reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "showDuration": "400",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

// Event delegation for dynamically added inputs
$(document).on('keypress', 'input[type="text"]', function(event) {
        var regex = new RegExp("^[a-zA-Z0-9]*$");
        var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
        
        // Remove existing error message
        $(this).siblings('.text-danger').remove();

        if (!regex.test(key)) {
            event.preventDefault();
            $(this).after('<span class="text-danger">Not allowed for any special characters</span>');
            return false;
        }
    });
</script>
@yield('scripts')
</body>
</html>
