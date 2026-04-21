<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <h2 class="fw-bold mb-4" style="color:var(--text);">Nuova categoria</h2>
        @if ($errors->any())
          <div class="alert alert-danger mb-4">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="post" action="{{ route('genre.submit') }}" class="page-form">
          @csrf
          <div class="mb-4">
            <label class="form-label">Nome categoria</label>
            <input type="text" name="name" class="form-control bg-dark" value="{{ old('name') }}" placeholder="es. Fantascienza">
          </div>
          <button type="submit" class="btn btn-accent w-100">
            <i class="bi bi-check-circle me-2"></i>Crea categoria
          </button>
        </form>
      </div>
    </div>
  </div>
</x-layout>
