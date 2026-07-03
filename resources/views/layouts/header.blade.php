<div class="header d-flex justify-content-between align-items-center">
    <!-- App Logo -->
    <a href="{{ route('dashboard') }}">
        <img src="{{ asset('images/app-logo.jpg') }}" alt="App Logo" style="height: 50px;">
    </a>

    <div class="d-flex align-items-center">
        <span class="profile-name">{{ Auth::user()->name }}</span>  
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>
