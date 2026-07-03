@extends('layouts.master')

@section('content')
<div class="container p-4">

    <h4 class="text-center mb-4">📄 My Templates</h4>

    <div class="row">
        @forelse($layouts as $layout)
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="border rounded shadow-sm bg-white p-4 position-relative">

                    <!-- Header Section -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="background-color: {{ $layout->header->styles['background-color'] ?? '#ffffff' }};">
                        @php
                            $header = $layout->header;
                        @endphp

                        @if($header->logo_position === 'Left')
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/logos/'.$header->logo_name) }}" 
                                     alt="Header Logo" 
                                     class="img-fluid me-3 rounded shadow-sm" 
                                     style="max-width: 100px; height: auto;">
                                <div>{!! $header->text_value !!}</div>
                            </div>
                        @else
                            <div>{!! $header->text_value !!}</div>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/logos/'.$header->logo_name) }}" 
                                     alt="Header Logo" 
                                     class="img-fluid ms-3 rounded shadow-sm" 
                                     style="max-width: 100px; height: auto;">
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar and Body Section -->
                    <div class="row">

                        @php
                            $sidebar = $layout->sidebar;
                            $body = $layout->body;
                        @endphp

                        @if($sidebar->position === 'Left')
                            <!-- Sidebar on the Left -->
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-primary">Sidebar</h5>
                                    <div>{!! $sidebar->content !!}</div>
                                </div>
                            </div>

                            <!-- Body on the Right -->
                            <div class="col-md-8">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-success">Body</h5>
                                    <div>{!! $body->content !!}</div>
                                </div>
                            </div>
                        @else
                            <!-- Body on the Left -->
                            <div class="col-md-8">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-success">Body</h5>
                                    <div>{!! $body->content !!}</div>
                                </div>
                            </div>

                            <!-- Sidebar on the Right -->
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-light">
                                    <h5 class="text-primary">Sidebar</h5>
                                    <div>{!! $sidebar->content !!}</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Section -->
                    <div class="border-top pt-3 mt-4 text-center">
                        <h5 class="text-muted">{!! $layout->footer->text !!}</h5>
                    </div>

                    <!-- Delete and Open Browser Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        
                        <!-- Delete Button -->
                        <form action="{{ route('templates.destroy', $layout->id) }}" method="POST" class="w-50 me-2">
                            @csrf
                            @method('DELETE')

                            <button type="submit" 
                                    class="btn btn-outline-danger w-100 delete-btn" 
                                    onclick="return confirmDelete()">
                                🗑️ Delete Template
                            </button>
                        </form>

                        <!-- Open Browser Button -->
                        <a href="{{ route('templates.show', $layout->id) }}" 
                           target="_blank" 
                           class="btn btn-outline-primary w-50">
                            🌐 Open Browser
                        </a>

                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    No templates found.
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- JavaScript for Confirmation -->
<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this template? This action cannot be undone.');
    }
</script>
@endsection
