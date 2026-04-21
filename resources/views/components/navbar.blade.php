<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('homepage') }}">
      <i class="bi bi-camera-reels-fill me-2"></i>MovieMania
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('homepage') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('movie.index') }}">Film</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('genre.index') }}">Generi</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('aboutUs') }}">Chi siamo</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contacts') }}">Contatti</a></li>
      </ul>
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-2">
        @auth
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="bi bi-person me-2"></i>Profilo</a></li>
            <li><a class="dropdown-item" href="{{ route('movie.create') }}"><i class="bi bi-plus-circle me-2"></i>Aggiungi film</a></li>
            <li><a class="dropdown-item" href="{{ route('genre.create') }}"><i class="bi bi-tags me-2"></i>Aggiungi genere</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="{{ route('logout') }}" style="color:#e50914;"
                onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
              </a>
              <form action="{{ route('logout') }}" method="POST" id="form-logout" style="display:none;">@csrf</form>
            </li>
          </ul>
        </li>
        @else
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Accedi</a></li>
        <li class="nav-item"><a class="btn-register" href="{{ route('register') }}">Registrati</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
