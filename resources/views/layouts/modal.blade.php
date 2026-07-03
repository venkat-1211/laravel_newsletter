<div class="modal fade" id="addLayoutModal" tabindex="-1" aria-labelledby="addLayoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addLayoutModalLabel">Add New Layout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('layout.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Layout Name -->
                    <div class="mb-3">
                        <label for="layoutName" class="form-label">Layout Name</label>
                        <input type="text" class="form-control" id="layoutName" name="layout_name" placeholder="Enter layout name" required>
                    </div>

                    <!-- Header Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Header</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Text Position:</label>
                                <select name="header_text_position" class="form-select" id="header_text_position" required>
                                    <option value="" disabled selected>Please Select</option>
                                    <option value="Right">Right</option>
                                    <option value="Left">Left</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Text Value:</label>
                                <input type="text" class="form-control" name="header_text_value" placeholder="Enter text value" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Logo Position:</label>
                                <select name="header_logo_position" class="form-select" id="header_logo_position" required>
                                    <option value="" disabled selected>Please Select</option>
                                    <option value="Right">Right</option>
                                    <option value="Left">Left</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Logo File:</label>
                                <input type="file" class="form-control" name="header_logo_file" required>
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

                        <!-- Sidebar Position -->
                        <label for="sidebar_position" class="form-label">Sidebar Position:</label>
                        <select name="sidebar_position" id="sidebar_position" class="form-select" required>
                            <option value="" disabled selected>Please Select</option>
                            <option value="Right">Right</option>
                            <option value="Left">Left</option>
                        </select>

                        <label class="mt-3">Sidebar Content:</label>
                        <div id="sidebar-content-container">
                            <div class="d-flex mb-2">
                                <input type="text" class="form-control me-2" name="sidebar_content[]" placeholder="Enter sidebar content" required>
                                <button type="button" class="btn btn-danger remove-sidebar">X</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary mt-2" id="add-sidebar">+ Add Sidebar Content</button>
                    </div>

                    <!-- Body Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Body</h6>
                        
                        <!-- Body Position Field -->
                        <label for="body_position" class="form-label">Body Position:</label>
                        <select name="body_position" id="body_position" class="form-select" required>
                            <option value="" disabled selected>Please Select</option>
                            <option value="Grid">Grid</option>
                            <option value="List">List</option>
                        </select>

                        <label class="mt-3">Body Content:</label>
                        <div id="body-content-container">
                            <div class="d-flex mb-2">
                                <input type="text" class="form-control me-2" name="body_content[]" placeholder="Enter body content" required>
                                <button type="button" class="btn btn-danger remove-body">X</button>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-primary mt-2" id="add-body">+ Add Body Content</button>
                    </div>

                    <!-- Footer Section -->
                    <div class="mb-4">
                        <h6 class="text-success">Footer</h6>
                        <input type="text" class="form-control" name="footer_text" placeholder="Enter footer text" required>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save Layout</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
