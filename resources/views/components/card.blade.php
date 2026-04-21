<div class="movie-card h-100">
  <img src="{{ Storage::url($movie->img) }}" class="movie-card-img" alt="Poster di '{{ $movie->title }}'">
  <div class="card-body d-flex flex-column p-3">
    <h5 class="fw-semibold mb-1" style="color:var(--text); font-size:0.95rem;">{{ $movie->title }}</h5>
    <p style="color:var(--muted); font-size:0.82rem;" class="mb-1"><i class="bi bi-person-video2 me-1"></i>{{ $movie->director }}</p>
    <p style="color:var(--muted); font-size:0.82rem;" class="mb-2"><i class="bi bi-calendar3 me-1"></i>{{ $movie->year }}</p>
    <div class="d-flex flex-wrap gap-1 mb-3">
      @forelse ($movie->genres as $genre)
        <a href="{{ route('genre.show', compact('genre')) }}" class="genre-badge text-decoration-none text-capitalize">{{ $genre->name }}</a>
      @empty
        <span class="genre-badge" style="color:var(--muted);">—</span>
      @endforelse
    </div>
    <div class="mt-auto d-flex gap-2">
      <a href="{{ route('movie.show', compact('movie')) }}" class="btn btn-accent btn-sm flex-grow-1">
        <i class="bi bi-eye me-1"></i>Dettagli
      </a>
      @auth
        @if ($movie->user_id == Auth::id())
          <a href="{{ route('movie.edit', compact('movie')) }}" class="btn btn-sm px-2"
             style="background:var(--surface2); color:var(--text); border:1px solid #3a3a3a;">
            <i class="bi bi-pencil"></i>
          </a>
        @endif
      @endauth
    </div>
  </div>
</div>
