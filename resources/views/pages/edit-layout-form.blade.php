<form action="{{ route('layout.update', $layout->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Layout Name -->
    <div class="mb-3">
        <label for="layoutName" class="form-label">Layout Name</label>
        <input type="text" class="form-control" id="layoutName" name="layout_name" value="{{ $layout->name }}" required>
    </div>

    <!-- Header Section -->
    <div class="mb-4">
        <h6 class="text-success">Header</h6>
        <div class="row">
            <div class="col-md-6">
                <label>Text Position:</label>
                <select name="header_text_position" class="form-select" id="edit_header_text_position" required>
                    <option value="Right" {{ $layout->header->text_position == 'Right' ? 'selected' : '' }}>Right</option>
                    <option value="Left" {{ $layout->header->text_position == 'Left' ? 'selected' : '' }}>Left</option>
                </select>
            </div>
            <div class="col-md-6">
                <label>Text Value:</label>
                <input type="text" class="form-control" name="header_text_value" value="{{ $layout->header->text_value }}" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label>Logo Position:</label>
                <select name="header_logo_position" class="form-select" id="edit_header_logo_position" required>
                    <option value="Right" {{ $layout->header->logo_position == 'Right' ? 'selected' : '' }}>Right</option>
                    <option value="Left" {{ $layout->header->logo_position == 'Left' ? 'selected' : '' }}>Left</option>
                </select>
            </div>
            <div class="col-md-6">
                <label>Logo File:</label>
                <input type="file" class="form-control" name="header_logo_file" accept="image/*">

                <!-- Logo Preview -->
                <div class="mt-3">
                    @if($layout->header->logo_name && Storage::exists('public/logos/' . $layout->header->logo_name))
                        <img src="{{ asset('storage/logos/' . $layout->header->logo_name) }}" 
                             alt="Current Logo" 
                             class="img-fluid border rounded" 
                             style="max-width: 120px;">
                    @else
                        <img src="{{ asset('images/default-logo.png') }}" 
                             alt="Default Logo" 
                             class="img-fluid border rounded" 
                             style="max-width: 120px;">
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Header Background Color:</label>
                    <div class="input-group">
                        <input type="color" class="form-control form-control-color" name="header_background_color" id="header_background_color" value="{{ $layout->header->styles['background-color'] }}" title="Choose your color" required>
                        <span class="input-group-text">Pick a color</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Section -->
    <div class="mb-4">
        <h6 class="text-success">Sidebar</h6>

        <!-- Sidebar Position Field -->
        <label for="sidebar_position" class="form-label">Sidebar Position:</label>
        <select name="sidebar_position" id="sidebar_position" class="form-select" required>
            <option value="Right" {{ $layout->sidebar->position == 'Right' ? 'selected' : '' }}>Right</option>
            <option value="Left" {{ $layout->sidebar->position == 'Left' ? 'selected' : '' }}>Left</option>
        </select>

        <label class="mt-3">Sidebar Content:</label>
        <div id="edit-sidebar-content-container">
            @foreach(explode('+++', $layout->sidebar->content) as $content)
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="sidebar_content[]" value="{{ $content }}" required>
                    <button type="button" class="btn btn-danger remove-sidebar">X</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary mt-2" id="add-edit-sidebar">+ Add Sidebar Content</button>
    </div>

    <!-- Body Section -->
    <div class="mb-4">
        <h6 class="text-success">Body</h6>

        <!-- Body Position Field -->
        <label for="body_position" class="form-label">Body Position:</label>
        <select name="body_position" id="body_position" class="form-select" required>
            <option value="Grid" {{ $layout->body->position == 'Grid' ? 'selected' : '' }}>Grid</option>
            <option value="List" {{ $layout->body->position == 'List' ? 'selected' : '' }}>List</option>
        </select>

        <label class="mt-3">Body Content:</label>
        <div id="edit-body-content-container">
            @foreach(explode('+++', $layout->body->content) as $content)
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="body_content[]" value="{{ $content }}" required>
                    <button type="button" class="btn btn-danger remove-body">X</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary mt-2" id="add-edit-body">+ Add Body Content</button>
    </div>

    <!-- Footer Section -->
    <div class="mb-4">
        <h6 class="text-success">Footer</h6>
        <input type="text" class="form-control" name="footer_text" value="{{ $layout->footer->text }}" placeholder="Enter footer text" required>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Changes</button>
    </div>
</form>



<script>
    $(document).ready(function () {
            // Add Sidebar Input
    $('#add-edit-sidebar').click(function () {
        $('#edit-sidebar-content-container').append(`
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
    $('#add-edit-body').click(function () {
        $('#edit-body-content-container').append(`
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

    // Handle position click change for add and edit modal
    $('#edit_header_text_position').on('change', function () {
            var selectedValue = $(this).val();
            
            // Select opposite value in the other select box
            if (selectedValue === 'Right') {
                $('#edit_header_logo_position').val('Left');
            } else if (selectedValue === 'Left') {
                $('#edit_header_logo_position').val('Right');
            }
        });

        // Handle position click change for add and edit modal
        $('#edit_header_logo_position').on('change', function () {
            var selectedValue = $(this).val();
            
            // Select opposite value in the other select box
            if (selectedValue === 'Right') {
                $('#edit_header_text_position').val('Left');
            } else if (selectedValue === 'Left') {
                $('#edit_header_text_position').val('Right');
            }
        });
    });
</script>
