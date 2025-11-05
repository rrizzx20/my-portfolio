<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Logo / Nama -->
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <h5 class="mb-0">🌐 MyLaravelSite</h5>
                <small>&copy; {{ date('Y') }} All rights reserved.</small>
            </div>

            <!-- Menu Navigasi -->
            <div class="col-md-4 text-center mb-3 mb-md-0">
                <a href="{{ url('/') }}" class="text-light text-decoration-none mx-2">Home</a>
                <a href="{{ url('/about') }}" class="text-light text-decoration-none mx-2">About</a>
                <a href="{{ url('/contact') }}" class="text-light text-decoration-none mx-2">Contact</a>
            </div>

            <!-- Sosial Media -->
            <div class="col-md-4 text-center text-md-end">
                <a href="https://facebook.com" target="_blank" class="text-light mx-2"><i class="bi bi-facebook"></i></a>
                <a href="https://twitter.com" target="_blank" class="text-light mx-2"><i class="bi bi-twitter"></i></a>
                <a href="https://instagram.com" target="_blank" class="text-light mx-2"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>
