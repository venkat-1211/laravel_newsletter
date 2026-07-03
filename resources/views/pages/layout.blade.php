@extends('layouts.master')

@section('styles')
<style>
    /* Smooth transition for card hover */
.card {
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

/* Icon Styling */
.bi {
    font-size: 5rem;
    color: #6c757d;
}

/* Badge Styling */
.badge {
    font-size: 0.85rem;
}

/* Action buttons */
.btn-outline-primary:hover {
    background: #0d6efd;
    color: #fff;
}

.btn-outline-warning:hover {
    background: #ffc107;
    color: #000;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: #fff;
}

</style>
@endsection

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">📐 Layout Management</h2>

    <!-- Add Layout Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addLayoutModal">
            + Add New Layout
        </button>
    </div>

    <!-- Layout Cards -->
    <div class="row">
        @foreach($layouts as $layout)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm rounded-3 h-100 border-0 transition">
                
                <!-- Card Header -->
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $layout->name }}</h5>
                    <span class="badge bg-light text-dark">#{{ $layout->id }}</span>
                </div>

                <!-- Card Body -->
                <div class="card-body text-center">
                    <i class="bi bi-grid-3x3-gap-fill text-secondary" style="font-size: 4rem;"></i>
                </div>

                <!-- Card Footer -->
                <div class="card-footer d-flex justify-content-between">
                    <!-- Preview Button with layout ID -->
                    <button 
                        class="btn btn-outline-primary btn-sm preview-btn" 
                        data-id="{{ $layout->id }}" 
                        data-bs-toggle="modal" 
                        data-bs-target="#previewModal">
                        🔎 Preview
                    </button>
                    <!-- Edit Button with data-id -->
                    <button 
                        class="btn btn-outline-warning btn-sm edit-btn" 
                        data-id="{{ $layout->id }}" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editModal">
                        ✏️ Edit
                    </button>
                    
                    <form action="{{ route('layout.destroy', $layout->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Form -->
@include('layouts.modal')
@include('layouts.preview-modal')
@include('layouts.edit-modal')

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {

        // Add Sidebar Input
        $('#add-sidebar').click(function () {
            $('#sidebar-content-container').append(`
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="sidebar_content[]" placeholder="Enter sidebar content" required>
                    <button type="button" class="btn btn-danger remove-sidebar">X</button>
                </div>
            `);
        });

        // Remove Sidebar Input
        $(document).on('click', '.remove-sidebar', function () {
            $(this).closest('.d-flex').remove();
        });

        // Add Body Input
        $('#add-body').click(function () {
            $('#body-content-container').append(`
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="body_content[]" placeholder="Enter body content" required>
                    <button type="button" class="btn btn-danger remove-body">X</button>
                </div>
            `);
        });

        // Remove Body Input
        $(document).on('click', '.remove-body', function () {
            $(this).closest('.d-flex').remove();
        });

        // Handle Preview Button Click
        $('.preview-btn').click(function () {
            let layoutId = $(this).data('id');

            // Fetch Layout Data via AJAX
            $.ajax({
                url: `/layout/preview/${layoutId}`,
                type: 'GET',
                success: function (response) {
                    // Populate the modal with the layout data
                    $('#preview-content').html(response);
                }
            });
        });

        // Handle Edit Button Click
        $('.edit-btn').click(function () {
            let layoutId = $(this).data('id');

            // Fetch Layout Data via AJAX
            $.ajax({
                url: `/layout/edit/${layoutId}`,
                type: 'GET',
                success: function (response) {
                    // Populate the edit modal with the layout data
                    $('#editModal .modal-body').html(response);
                }
            });
        });

        // Handle position click change for add and edit modal
        $('#header_text_position').on('change', function () {
            var selectedValue = $(this).val();
            
            // Select opposite value in the other select box
            if (selectedValue === 'Right') {
                $('#header_logo_position').val('Left');
            } else if (selectedValue === 'Left') {
                $('#header_logo_position').val('Right');
            }
        });

        // Handle position click change for add and edit modal
        $('#header_logo_position').on('change', function () {
            var selectedValue = $(this).val();
            
            // Select opposite value in the other select box
            if (selectedValue === 'Right') {
                $('#header_text_position').val('Left');
            } else if (selectedValue === 'Left') {
                $('#header_text_position').val('Right');
            }
        });

    });
</script>
@endsection
