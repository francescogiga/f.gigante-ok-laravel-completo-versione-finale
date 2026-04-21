<x-layout>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <h2 class="fw-bold mb-4" style="color:var(--text);">Modifica film</h2>
        @if ($errors->any())
          <div class="alert alert-danger mb-4">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="POST" action="{{ route('movie.update', $movie) }}" enctype="multipart/form-data" class="page-form">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text" name="title" class="form-control bg-dark" value="{{ old('title', $movie->title) }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Regista</label>
            <input type="text" name="director" class="form-control bg-dark" value="{{ old('director', $movie->director) }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Anno di uscita</label>
            <input type="number" name="year" class="form-control bg-dark" value="{{ old('year', $movie->year) }}" min="1900" max="{{ date('Y') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Trama</label>
            <textarea name="plot" rows="6" class="form-control bg-dark">{{ old('plot', $movie->plot) }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Poster <span style="color:var(--muted); font-size:0.8rem;">(lascia vuoto per mantenere l'attuale)</span></label>
            @if($movie->img)
              <div class="mb-2">
                <img src="{{ Storage::url($movie->img) }}" alt="Poster attuale" class="rounded" style="height:72px; object-fit:cover;">
              </div>
            @endif
            <input type="file" name="img" class="form-control bg-dark" accept="image/*">
          </div>
          <div class="mb-4">
            <label class="form-label d-block mb-2">Generi</label>
            @php $movieGenres = $movie->genres->pluck('id')->toArray(); @endphp
            <div class="row g-2">
              @foreach($genres as $genre)
                <div class="col-6 col-md-4">
                  <label class="check-label d-flex align-items-center gap-2">
                    <input type="checkbox" class="form-check-input mt-0" name="genres[]"
                      value="{{ $genre->id }}"
                      {{ in_array($genre->id, old('genres', $movieGenres)) ? 'checked' : '' }}>
                    <span class="text-capitalize" style="color:#ccc; font-size:0.875rem;">{{ $genre->name }}</span>
                  </label>
                </div>
              @endforeach
            </div>
          </div>
          <button type="submit" class="btn btn-accent w-100">
            <i class="bi bi-check-circle me-2"></i>Salva modifiche
          </button>
        </form>
      </div>
    </div>
  </div>
</x-layout>
