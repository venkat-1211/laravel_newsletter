<div class="container p-4">

    <!-- Layout Preview Title -->
    <h4 class="text-center mb-4">📄 Layout Preview</h4>

    <!-- Layout Table -->
    <div class="border rounded shadow-sm bg-white p-4">

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: {{ $layout->header->styles['background-color'] ?? '#ffffff' }};">

    <!-- Left-aligned Logo and Right-aligned Text -->
    @if($layout->header->logo_position === 'Left')
        <div class="d-flex align-items-center">
            <img src="{{ asset('storage/logos/'.$layout->header->logo_name) }}" 
                 alt="Header Logo" 
                 class="img-fluid me-3" 
                 style="max-width: 100px;">
        </div>
        <h5 class="fw-bold ms-auto">{{ $layout->header->text_value ?? 'No Header' }}</h5>

    <!-- Left-aligned Text and Right-aligned Logo -->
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

        <!-- Sidebar and Body Section with Dynamic Position -->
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

    </div>

</div>
