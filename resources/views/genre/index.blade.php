<x-layout>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0" style="color:var(--text);">Generi</h2>
      @auth
        <a href="{{ route('genre.create') }}" class="btn btn-accent btn-sm">
          <i class="bi bi-plus-circle me-1"></i>Aggiungi
        </a>
      @endauth
    </div>
    @if($genres->isEmpty())
      <div class="text-center py-5">
        <i class="bi bi-tags" style="font-size:3rem; color:var(--muted);"></i>
        <p style="color:var(--muted);" class="mt-3">Nessun genere ancora.</p>
      </div>
    @else
      <div class="row g-3">
        @foreach ($genres as $genre)
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('genre.show', compact('genre')) }}" class="text-decoration-none">
              <div class="genre-card p-4 d-flex align-items-center gap-2">
                <i class="bi bi-collection-play" style="color:var(--accent);"></i>
                <span class="text-capitalize fw-medium" style="color:var(--text);">{{ $genre->name }}</span>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-layout>
