<x-layout>
  <div class="container py-5">
    <div class="d-flex align-items-center mb-4 gap-3">
      <a href="{{ route('genre.index') }}" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
      <h2 class="fw-bold mb-0 text-capitalize" style="color:var(--text);">{{ $genre->name }}</h2>
    </div>
    @if($genre->movies->isEmpty())
      <div class="text-center py-5">
        <i class="bi bi-camera-video-off" style="font-size:3rem; color:var(--muted);"></i>
        <p style="color:var(--muted);" class="mt-3">Nessun film in questa categoria.</p>
        @auth
          <a href="{{ route('movie.create') }}" class="btn btn-accent">Aggiungine uno</a>
        @endauth
      </div>
    @else
      <div class="row g-4">
        @foreach ($genre->movies as $movie)
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <x-card :movie="$movie" />
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-layout>
