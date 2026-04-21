<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <h2 class="fw-bold mb-4" style="color:var(--text);">Aggiungi un film</h2>
        @if ($errors->any())
          <div class="alert alert-danger mb-4">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="post" action="{{ route('movie.submit') }}" enctype="multipart/form-data" class="page-form">
          @csrf
          <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text" name="title" class="form-control bg-dark" value="{{ old('title') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Regista</label>
            <input type="text" name="director" class="form-control bg-dark" value="{{ old('director') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Anno di uscita</label>
            <input type="number" name="year" class="form-control bg-dark" value="{{ old('year') }}" min="1900" max="{{ date('Y') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Trama</label>
            <textarea name="plot" rows="6" class="form-control bg-dark">{{ old('plot') }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Poster</label>
            <input type="file" name="img" class="form-control bg-dark" accept="image/*">
          </div>
          <div class="mb-4">
            <label class="form-label d-block mb-2">Generi</label>
            <div class="row g-2">
              @foreach ($genres as $genre)
                <div class="col-6 col-md-4">
                  <label class="check-label d-flex align-items-center gap-2">
                    <input type="checkbox" class="form-check-input mt-0" name="genres[]"
                      value="{{ $genre->id }}" {{ in_array($genre->id, old('genres', [])) ? 'checked' : '' }}>
                    <span class="text-capitalize" style="color:#ccc; font-size:0.875rem;">{{ $genre->name }}</span>
                  </label>
                </div>
              @endforeach
            </div>
            <p style="color:var(--muted); font-size:0.8rem;" class="mt-2">
              Non trovi la categoria? <a href="{{ route('genre.create') }}" style="color:var(--accent);">Aggiungila tu</a>
            </p>
          </div>
          <button type="submit" class="btn btn-accent w-100">
            <i class="bi bi-check-circle me-2"></i>Pubblica il film
          </button>
        </form>
      </div>
    </div>
  </div>
</x-layout>
