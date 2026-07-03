@extends('layouts.master')

@section('content')
<div class="container p-4">

    <h4 class="text-center mb-4">📄 All Templates</h4>

    <div class="row">
        @forelse($layouts as $layout)
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="border rounded shadow-sm bg-white p-4">

                    <!-- Header Section -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: {{ $layout->header->styles['background-color'] ?? '#ffffff' }};">
                        @if($layout->header->logo_position === 'Left')
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/logos/'.$layout->header->logo_name) }}" 
                                     alt="Header Logo" 
                                     class="img-fluid me-3" 
                                     style="max-width: 100px;">
                            </div>
                            <h5 class="fw-bold ms-auto">{{ $layout->header->text_value ?? 'No Header' }}</h5>
                        @else
                            <h5 class="fw-bold me-auto">{{ $layout->header->text_value ?? 'No Header' }}</h5>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/logos/'.$layout->header->logo_name) }}" 
                                     alt="Header Logo" 
                                     class="img-fluid ms-3" 
                                     style="max-width: 100px;">
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar and Body Section -->
                    <div class="row">

                        @if($layout->sidebar->position === 'Left')
                            <!-- Sidebar on the Left -->
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-primary">Sidebar</h5>
                                    @php
                                        $sidebarContent = explode('+++', $layout->sidebar->content ?? '');
                                    @endphp
                                    <ul class="list-group">
                                        @foreach($sidebarContent as $item)
                                            <li class="list-group-item">{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <!-- Body on the Right -->
                            <div class="col-md-8">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-success">Body</h5>
                                    @php
                                        $bodyContent = explode('+++', $layout->body->content ?? '');
                                    @endphp

                                    @if($layout->body->position === 'Grid')
                                        <div class="row">
                                            @foreach($bodyContent as $item)
                                                <div class="col-md-6 mb-3">
                                                    <div class="p-2 border rounded">{{ $item }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <ul class="list-group">
                                            @foreach($bodyContent as $item)
                                                <li class="list-group-item">{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>

                        @else
                            <!-- Body on the Left -->
                            <div class="col-md-8">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-success">Body</h5>
                                    @php
                                        $bodyContent = explode('+++', $layout->body->content ?? '');
                                    @endphp

                                    @if($layout->body->position === 'Grid')
                                        <div class="row">
                                            @foreach($bodyContent as $item)
                                                <div class="col-md-6 mb-3">
                                                    <div class="p-2 border rounded">{{ $item }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <ul class="list-group">
                                            @foreach($bodyContent as $item)
                                                <li class="list-group-item">{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>

                            <!-- Sidebar on the Right -->
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-primary">Sidebar</h5>
                                    @php
                                        $sidebarContent = explode('+++', $layout->sidebar->content ?? '');
                                    @endphp
                                    <ul class="list-group">
                                        @foreach($sidebarContent as $item)
                                            <li class="list-group-item">{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Section -->
                    <div class="border-top pt-3 mt-4 text-center">
                        <h5 class="text-muted">{{ $layout->footer->text ?? 'No Footer' }}</h5>
                    </div>

                    <!-- Modal Trigger -->
                    <div class="d-flex justify-content-center mt-4">
                        <button class="btn btn-primary view-layout-btn"
                                data-bs-toggle="modal" 
                                data-bs-target="#layoutModal"
                                data-header="{{ $layout->header->text_value }}"
                                data-footer="{{ $layout->footer->text }}"
                                data-sidebar="{{ implode(', ', explode('+++', $layout->sidebar->content)) }}"
                                data-body="{{ implode(', ', explode('+++', $layout->body->content)) }}"
                                data-logo="{{ asset('storage/logos/'.$layout->header->logo_name) }}"
                                data-id="{{ $layout->id }}">
                            ➕ Add Template
                        </button>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    No layouts found.
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="layoutModal" tabindex="-1" aria-labelledby="layoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="layoutModalLabel">Template Contents</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" id="templateForm">
                    @csrf

                    <!-- 🟢 Preview Button at the Top -->
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" id="preview-btn">Preview</button>
                    </div>

                    <input type="text" class="form-control layoutId" name="layoutId" value="" id="layoutId">

                    <!-- Ajax save or Web save -->
                    <input type="hidden" class="form-control saveType" name="saveType" value="">

                    <!-- Existing check layout id -->
                    <input type="hidden" class="form-control existingLayoutId" name="existingLayoutId" value="" id="existingLayoutId">

                    <!-- Header Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Header</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="header_text_value" class="form-label">Text Value:</label>
                                <input type="text" id="header_text_value" class="form-control" name="header_text_value" placeholder="Enter text value" required>
                            </div>

                            <div class="col-md-6">
                                <label for="header_logo_file" class="form-label">Logo File:</label>
                                <input type="file" id="header_logo_file" class="form-control" name="header_logo_file" accept="image/*" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Header Background Color:</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="header_background_color" id="header_background_color" value="#ffffff" title="Choose your color" required>
                                    <span class="input-group-text">Pick a color</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Sidebar Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Sidebar</h6>
                        <label for="sidebar-content-container" class="form-label">Sidebar Content:</label>
                        <div id="sidebar-content-container">
                            <div class="d-flex mb-2 align-items-center">
                                <input type="text" class="form-control me-2 sidebar_content" id="sidebar_content" name="sidebar_content[]" placeholder="Enter sidebar content" required>
                                <button type="button" class="btn btn-danger remove-sidebar">X</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary mt-2" id="template-add-sidebar">+ Add Sidebar Content</button>
                    </div>

                    <!-- Body Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Body</h6>
                        <label for="body-content-container" class="form-label">Body Content:</label>
                        <div id="body-content-container">
                            <div class="d-flex mb-2 align-items-center">
                                <input type="text" class="form-control me-2 body_content" name="body_content[]" id="body_content" placeholder="Enter body content" required>
                                <button type="button" class="btn btn-danger remove-body">X</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary mt-2" id="template-add-body">+ Add Body Content</button>
                    </div>

                    <!-- Footer Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Footer</h6>
                        <input type="text" class="form-control" name="footer_text" id="footer_text" placeholder="Enter footer text" required>
                    </div>

                    <!-- Preview Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Editor Preview</h6>
                        <textarea id="editor" name="editor_content" rows="10" class="form-control" style="display: none;"></textarea>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="editor-btn">Editor</button>
                        <button type="button" class="btn btn-secondary" id="save-btn" disabled>Save</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Template Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="preview-content">
                <!-- Dynamic Preview Content -->
            </div>

        </div>
    </div>
</div>




<script>
    $(document).ready(function () {
        // Add Sidebar Content
        $('#template-add-sidebar').on('click', function () {
            $('#sidebar-content-container').append(`
                <div class="d-flex mb-2 align-items-center">
                    <input type="text" class="form-control me-2 sidebar_content" name="sidebar_content[]" placeholder="Enter sidebar content" required>
                    <button type="button" class="btn btn-danger remove-sidebar">X</button>
                </div>
            `);
        });

        // Remove Sidebar Content
        $(document).on('click', '.remove-sidebar', function () {
            $(this).closest('.d-flex').remove();
        });

        // Add Body Content
        $('#template-add-body').on('click', function () {
            $('#body-content-container').append(`
                <div class="d-flex mb-2 align-items-center">
                    <input type="text" class="form-control me-2 body_content" name="body_content[]" placeholder="Enter body content" required>
                    <button type="button" class="btn btn-danger remove-body">X</button>
                </div>
            `);
        });

        // Remove Body Content
        $(document).on('click', '.remove-body', function () {
            $(this).closest('.d-flex').remove();
        });

        //Layout id set
        $(".view-layout-btn").click(function(){
            var layoutId = $(this).attr('data-id');
            $(".layoutId").val(layoutId);
        });

        // Preview button click to diabled remove for save button
        $("#editor-btn").click(function(){
            var header_text_value = $("#header_text_value").val();
            var header_logo_file = $("#header_logo_file").val();
            var sidebar_content = $("#sidebar_content").val();
            var body_content = $("#body_content").val();
            var footer_text = $("#footer_text").val();
            if (header_text_value && header_logo_file && sidebar_content && body_content && footer_text) {
                $("#save-btn").prop("disabled", false);
            }
        });

        // button click to Form submit
        $("#save-btn").click(function(){
            $('.saveType').val('web');        
            $("#templateForm").submit(); // Submit the form
        });

        // Input key press to form submit
        let debounceTimer;  // Timer variable

        $(document).on('keyup change', '#header_text_value, #header_logo_file, #header_background_color, .sidebar_content, .body_content, #footer_text', function(event) {

            clearTimeout(debounceTimer);  // Clear the previous timer

            debounceTimer = setTimeout(function() {  // Set a new timer with delay
                $('.saveType').val('ajax');
                
                var saveType = $('.saveType').val();
                var layoutId = $('.layoutId').val();
                var existingLayoutId = $('#existingLayoutId').val();
                if (existingLayoutId == undefined) {
                    existingLayoutId = '';
                }

                // Get values properly
                var header_text_value = $("#header_text_value").val();
                var header_background_color = $("#header_background_color").val();
                
                // Map sidebar and body contents properly
                var sidebar_content = $("input[name='sidebar_content[]']").map(function() {
                    return $(this).val();
                }).get();

                var body_content = $("input[name='body_content[]']").map(function() {
                    return $(this).val();
                }).get();

                var footer_text = $("input[name='footer_text']").val();
                
                var formData = new FormData();
                formData.append('layoutId', layoutId);
                formData.append('existingLayoutId', existingLayoutId);
                formData.append('header', header_text_value);
                formData.append('header_background_color', header_background_color);
                formData.append('sidebar', JSON.stringify(sidebar_content));  // Send as JSON
                formData.append('body', JSON.stringify(body_content));        // Send as JSON
                formData.append('footer', footer_text);
                formData.append('saveType', saveType);

                // Add CSRF Token
                formData.append('_token', `{{ csrf_token() }}`); 
                
                var header_logo_file = $('#header_logo_file')[0].files[0];
                if (header_logo_file) {
                    formData.append('header_logo_file', header_logo_file);
                }

                // Perform AJAX request
                $.ajax({
                    url: '/templates',
                    method: 'POST',
                    data: formData,
                    processData: false,   // Important for FormData
                    contentType: false,   // Important for FormData
                    dataType: 'json',
                    success: function (data) {
                        $('#existingLayoutId').val(data.existingLayoutId);
                        console.log("Success:", data);
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                    }
                });

            }, 300);  // Debounce delay (300ms)

        });


    });
</script>

<!-- <script>
    // Initialize CKEditor
    CKEDITOR.replace('editor');

    // Handle the preview button click
    document.getElementById('editor-btn').addEventListener('click', function () {
        let previewContent = '';

        // Collect data from the form
        previewContent += `<h4>Header:</h4>`;
        previewContent += `<p>${document.getElementById('header_text_value').value}</p>`;

        // Sidebar content
        let sidebarItems = document.querySelectorAll('[name="sidebar_content[]"]');
        previewContent += `<h4>Sidebar:</h4><ul>`;
        sidebarItems.forEach(item => {
            previewContent += `<li>${item.value}</li>`;
        });
        previewContent += `</ul>`;

        // Body content
        let bodyItems = document.querySelectorAll('[name="body_content[]"]');
        previewContent += `<h4>Body:</h4><ul>`;
        bodyItems.forEach(item => {
            previewContent += `<li>${item.value}</li>`;
        });
        previewContent += `</ul>`;

        // Footer
        previewContent += `<h4>Footer:</h4>`;
        previewContent += `<p>${document.querySelector('[name="footer_text"]').value}</p>`;

        // Add the preview content into CKEditor
        CKEDITOR.instances['editor'].setData(previewContent);

        // Display the CKEditor
        document.getElementById('editor').style.display = 'block';
    });
</script> -->

<script>
    // Initialize CKEditor with iframe mode and Bootstrap CSS
    CKEDITOR.replace('editor', {
        extraAllowedContent: 'div(*)[*]{*}; img[*]{*}; ul[*]{*}; li[*]{*}; h5[*]{*}; h4[*]{*}; p[*]{*}',
        height: 500,
        contentsCss: [
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'  // Include Bootstrap
        ],
        fullPage: true,   // Ensures full HTML rendering
        startupMode: 'wysiwyg',  // Render in visual mode
        allowedContent: true,    // Ensure no filtering of HTML tags
    });

    // Handle button click to generate HTML preview
    document.getElementById('editor-btn').addEventListener('click', function () {
        let headerText = document.getElementById('header_text_value').value || 'No Header';
        let headerBackgroundColor = document.getElementById('header_background_color').value || '#f8f9fa';
        let footerText = document.querySelector('[name="footer_text"]').value || 'No Footer';

        // Sidebar and Body content
        let sidebarItems = Array.from(document.querySelectorAll('[name="sidebar_content[]"]')).map(item => item.value);
        let bodyItems = Array.from(document.querySelectorAll('[name="body_content[]"]')).map(item => item.value);

        // Handle logo file preview
        let logoFile = document.getElementById('header_logo_file').files[0];
        let logoHtml = '';
        if (logoFile) {
            let logoURL = URL.createObjectURL(logoFile);
            logoHtml = `<img src="${logoURL}" alt="Logo" class="img-fluid" style="max-width: 100px;">`;
            alert(logoURL);
        }

        // Generate the HTML preview with Bootstrap styling
        let previewHtml = `
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>HTML Preview</title>
        </head>
        <body>
            <div class="border rounded shadow-sm bg-white p-4" style="font-family: Arial, sans-serif;">

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: ${headerBackgroundColor};">
                    <div>${logoHtml}</div>
                    <h5 class="fw-bold">${headerText}</h5>
                </div>

                <!-- Sidebar and Body Section -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h5 class="text-primary">Sidebar</h5>
                            <ul class="list-group">
                                ${sidebarItems.map(item => `<li class="list-group-item">${item}</li>`).join('')}
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="p-3 border rounded bg-light">
                            <h5 class="text-success">Body</h5>
                            <ul class="list-group">
                                ${bodyItems.map(item => `<li class="list-group-item">${item}</li>`).join('')}
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="border-top pt-3 mt-4 text-center">
                    <h5 class="text-muted">${footerText}</h5>
                </div>
            </div>
        </body>
        </html>`;

        // Set the HTML content in CKEditor
        CKEDITOR.instances['editor'].setData(previewHtml);
    });
</script>

<script>
    $(document).ready(function () {

        // Open Preview Modal on Button Click
        $('#preview-btn').on('click', function () {

            let headerText = $('#header_text_value').val();
            let header_background_color = $('#header_background_color').val();
            let sidebarContent = $('.sidebar_content').map(function () {
                return $(this).val();
            }).get();
            let bodyContent = $('.body_content').map(function () {
                return $(this).val();
            }).get();
            let footerText = $('#footer_text').val();
            let logoFile = $('#header_logo_file')[0].files[0];

            // // Check if all required fields are filled
            // if (!headerText || !footerText || sidebarContent.length === 0 || bodyContent.length === 0) {
            //     alert('Please fill in all fields before previewing.');
            //     return;
            // }

            // Generate the preview HTML content
            let previewHtml = `
            <div class="border rounded shadow-sm bg-white p-4">

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: ${header_background_color};">
                    <div>
                        ${logoFile ? `<img src="${URL.createObjectURL(logoFile)}" alt="Logo" class="img-fluid" style="max-width: 100px;">` : ''}
                    </div>
                    <h5 class="fw-bold">${headerText || 'No Header'}</h5>
                </div>

                <!-- Sidebar and Body Section -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h5 class="text-primary">Sidebar</h5>
                            <ul class="list-group">
                                ${sidebarContent.map(item => `<li class="list-group-item">${item}</li>`).join('')}
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="p-3 border rounded bg-light">
                            <h5 class="text-success">Body</h5>
                            <ul class="list-group">
                                ${bodyContent.map(item => `<li class="list-group-item">${item}</li>`).join('')}
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 mt-4 text-center">
                    <h5 class="text-muted">${footerText || 'No Footer'}</h5>
                </div>
            </div>`;

            // Inject the preview content into the modal
            $('#preview-content').html(previewHtml);

            // Open the preview modal
            $('#previewModal').modal('show');
        });

        // Ensure main modal stays open when closing preview modal
        $('#previewModal').on('hidden.bs.modal', function () {
            $('#layoutModal').modal('show');  // Keep main modal open
        });

    });


</script>


@endsection
