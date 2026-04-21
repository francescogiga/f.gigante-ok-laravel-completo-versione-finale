<x-layout>
  <div class="container py-5">
    <a href="{{ route('movie.index') }}" class="btn btn-ghost btn-sm mb-4">
      <i class="bi bi-arrow-left me-1"></i>Tutti i film
    </a>
    <div class="row g-5 align-items-start">
      <div class="col-12 col-md-4">
        <img src="{{ Storage::url($movie->img) }}" alt="Poster di '{{ $movie->title }}'"
             class="img-fluid rounded shadow w-100" style="max-height:500px; object-fit:cover;">
      </div>
      <div class="col-12 col-md-8">
        <h1 class="fw-bold mb-2" style="color:var(--text);">{{ $movie->title }}</h1>
        <p style="color:var(--muted);" class="mb-1"><i class="bi bi-person-video2 me-2"></i>{{ $movie->director }}</p>
        <p style="color:var(--muted);" class="mb-3"><i class="bi bi-calendar3 me-2"></i>{{ $movie->year }}</p>
        <div class="d-flex flex-wrap gap-2 mb-4">
          @forelse ($movie->genres as $genre)
            <a href="{{ route('genre.show', compact('genre')) }}"
               class="genre-badge text-decoration-none text-capitalize">{{ $genre->name }}</a>
          @empty
            <span style="color:var(--muted); font-size:0.85rem;">Nessun genere</span>
          @endforelse
        </div>
        <p style="color:#ccc; line-height:1.85;" class="mb-4">{{ $movie->plot }}</p>
        <p style="color:var(--muted); font-size:0.85rem;">
          <i class="bi bi-person me-1"></i>Aggiunto da <strong style="color:var(--text);">{{ $movie->user->name }}</strong>
        </p>
        @auth
          @if ($movie->user_id == Auth::id())
            <div class="d-flex gap-2 mt-4">
              <a href="{{ route('movie.edit', compact('movie')) }}" class="btn btn-ghost">
                <i class="bi bi-pencil me-1"></i>Modifica
              </a>
              <form action="{{ route('movie.delete', compact('movie')) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm" type="submit"
                  style="color:#e50914; border:1px solid #e50914; background:transparent;"
                  onclick="return confirm('Sei sicuro di voler eliminare questo film?')">
                  <i class="bi bi-trash me-1"></i>Elimina
                </button>
              </form>
            </div>
          @endif
        @endauth
      </div>
    </div>
  </div>
</x-layout>
