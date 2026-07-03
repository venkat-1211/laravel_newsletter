<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Page Template View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .shadow-sm {
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1) !important;
        }
        .rounded {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container p-5">

    <div class="border rounded shadow-sm bg-white p-5">

        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: {{ $layout->header->styles['background-color'] ?? '#ffffff' }};">
            <div>
                <img src="{{ asset('storage/logos/'.$layout->header->logo_name) }}" 
                     alt="Header Logo" 
                     class="img-fluid" 
                     style="max-width: 150px; height: auto;">
            </div>
            <h5 class="fw-bold">{!! $layout->header->text_value !!}</h5>
        </div>

        <!-- Sidebar and Body Section -->
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <h5 class="text-primary">Sidebar</h5>
                    <div>{!! $layout->sidebar->content !!}</div>
                </div>
            </div>

            <!-- Body -->
            <div class="col-md-8">
                <div class="p-3 border rounded bg-light">
                    <h5 class="text-success">Body</h5>
                    <div>{!! $layout->body->content !!}</div>
                </div>
            </div>

        </div>

        <!-- Footer Section -->
        <div class="border-top pt-3 mt-4 text-center">
            <h5 class="text-muted">{!! $layout->footer->text !!}</h5>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
