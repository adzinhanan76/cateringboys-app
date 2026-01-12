<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top" data-aos="fade-down">
    <div class="container">
        <a class="navbar-brand" href="/">Catering Boys</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="/menu">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="/pesan">Pesan</a></li>
                <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="btn btn-primary" href="/login">Login</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item">
                        <form method="POST" action="/logout" class="d-inline">
                            @csrf
                            <button class="btn btn-link nav-link" type="submit">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>