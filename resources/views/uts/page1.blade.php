@extends('layouts.app')

@section('title', 'UTS Page 1 - Portfolio Bootstrap')

@section('content')
<div class="container-fluid" style="padding: 60px 15px;">
    
    <div class="frame mb-1">
        <div class="frame-header">First Frame: Name and address</div>
        <div class="p-3"> 
            <div class="row">
                <div class="col-md-6">
                    <h3>John Doe</h3>
                    <p><i class="fas fa-envelope"></i> john.doe@email.com</p>
                    <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                </div>
                <div class="col-md-6">
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Contoh No. 123</p>
                    <p>Jakarta Pusat, DKI Jakarta</p>
                    <p>Indonesia 10110</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row align-items-stretch"> 
        <div class="col-lg-6 mb-1">
            <div class="frame">
                <div><h1>Second frame<h1></div>
                <div class="p-3">
                    <h5 class="mb-3">Bulleted list of qualifications</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="fas fa-check-circle text-success"></i> Bachelor's Degree in Computer Science</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success"></i> 5+ Years Web Development Experience</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success"></i> Expert in PHP, JavaScript, and MySQL</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success"></i> Bootstrap & Responsive Design Specialist</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success"></i> Project Management Certified</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-1">
            <div class="frame">
                <div>
                    <h1>Third frame> </h1> 
                </div>
                <div class="p-3">
                    <h5 class="mb-3">Links to favourite sites</h5>
                    <div class="list-group">
                        <a href="https://github.com" class="list-group-item list-group-item-action" target="_blank">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                        <a href="https://stackoverflow.com" class="list-group-item list-group-item-action" target="_blank">
                            <i class="fab fa-stack-overflow"></i> Stack Overflow
                        </a>
                        <a href="https://getbootstrap.com" class="list-group-item list-group-item-action" target="_blank">
                            <i class="fab fa-bootstrap"></i> Bootstrap
                        </a>
                        <a href="https://php.net" class="list-group-item list-group-item-action" target="_blank">
                            <i class="fab fa-php"></i> PHP Official
                        </a>
                        <a href="https://laravel.com" class="list-group-item list-group-item-action" target="_blank">
                            <i class="fab fa-laravel"></i> Laravel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row align-items-stretch">
        
        <div class="col-lg-4 mb-4">
            <div class="frame">
                <div class="frame-header">Fourth frame</div>
                <div class="p-3"> 
                    <h5 class="mb-3">Scrolling message</h5>
                    <div class="scrolling-message">
                        <span class="scrolling-text">
                            Selamat datang di website saya! • Welcome to my website! • Terima kasih telah berkunjung • Thank you for visiting
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="frame">
                <div class="frame-header">Fifth frame</div>
                <div class="p-3"> 
                    <h5 class="mb-3">Blinking reminders</h5>
                    <div class="alert alert-warning blinking mb-2"> 
                        <i class="fas fa-exclamation-triangle"></i> Important: Update your profile!
                    </div>
                    <div class="alert alert-info blinking mb-2" style="animation-delay: 0.5s;">
                        <i class="fas fa-bell"></i> New message received!
                    </div>
                    <div class="alert alert-danger blinking" style="animation-delay: 1s;">
                        <i class="fas fa-clock"></i> Deadline approaching!
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="frame">
                <div class="frame-header">Sixth frame</div>
                <div class="p-3 text-center"> 
                    <h5 class="mb-3">Image</h5>
                    <img src="https://via.placeholder.com/400x300/6c757d/ffffff?text=Profile+Image" 
                        alt="Profile" 
                        class="profile-image img-fluid">
                    <p class="mt-3 text-muted">Profile Photo</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('uts.page2') }}" class="btn btn-primary btn-lg">
            Next <i class="fas fa-arrow-right"></i>
        </a>
    </div>

</div>
@endsection