<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-8 col-md-5 col-lg-4">
        <div class="text-center mb-4">
          <i class="bi bi-camera-reels-fill" style="font-size:2.5rem; color:var(--accent);"></i>
          <h2 class="fw-bold mt-2" style="color:var(--text);">Crea account</h2>
          <p style="color:var(--muted);">Unisciti a MovieMania</p>
        </div>
        @if ($errors->any())
          <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="POST" action="{{ route('register') }}" class="page-form">
          @csrf
          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="name" class="form-control bg-dark" value="{{ old('name') }}" autocomplete="name" autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control bg-dark" value="{{ old('email') }}" autocomplete="email">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control bg-dark" autocomplete="new-password">
          </div>
          <div class="mb-4">
            <label class="form-label">Conferma password</label>
            <input type="password" name="password_confirmation" class="form-control bg-dark">
          </div>
          <button type="submit" class="btn btn-accent w-100">
            <i class="bi bi-person-plus me-2"></i>Registrati
          </button>
          <p class="text-center mt-3 mb-0" style="color:var(--muted); font-size:0.875rem;">
            Hai già un account? <a href="{{ route('login') }}" style="color:var(--accent);">Accedi</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</x-layout>
