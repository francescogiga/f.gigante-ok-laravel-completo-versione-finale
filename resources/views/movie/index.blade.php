<x-layout>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0" style="color:var(--text);">Film</h2>
      @auth
        <a href="{{ route('movie.create') }}" class="btn btn-accent btn-sm">
          <i class="bi bi-plus-circle me-1"></i>Aggiungi
        </a>
      @endauth
    </div>
    @if($movies->isEmpty())
      <div class="text-center py-5">
        <i class="bi bi-camera-video-off" style="font-size:3rem; color:var(--muted);"></i>
        <p style="color:var(--muted);" class="mt-3">Nessun film presente ancora.</p>
        @auth
          <a href="{{ route('movie.create') }}" class="btn btn-accent">Aggiungi il primo</a>
        @endauth
      </div>
    @else
      <div class="row g-4">
        @foreach($movies as $movie)
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <x-card :movie="$movie" />
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-layout>
