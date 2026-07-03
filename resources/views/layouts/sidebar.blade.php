<div class="col-md-3 sidebar">
    <h5>Sidebar Menu</h5>
    <ul class="list-group">
        <li class="list-group-item">
            <a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a>
        </li>
        @can('isSuperAdmin')
            <li class="list-group-item">
                <a href="{{ route('layout.index') }}" class="text-decoration-none">Layouts</a>
            </li>
        @endcan
        @can('isUser')
            <li class="list-group-item">
                <a href="{{ route('templates.index') }}" class="text-decoration-none">Templates</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('my-templates') }}" class="text-decoration-none">My Templates</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('my-drafts') }}" class="text-decoration-none">My Drafts</a>
            </li>
        @endcan
    </ul>
</div>