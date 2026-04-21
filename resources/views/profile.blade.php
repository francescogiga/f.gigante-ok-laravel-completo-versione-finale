<x-layout>
  <div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-5">
      <div class="avatar-circle" style="width:52px;height:52px;">
        <i class="bi bi-person-fill" style="font-size:1.5rem; color:#fff;"></i>
      </div>
      <div>
        <h2 class="fw-bold mb-0" style="color:var(--text);">{{ Auth::user()->name }}</h2>
        <span style="color:var(--muted); font-size:0.875rem;">{{ Auth::user()->email }}</span>
      </div>
    </div>
    <h4 class="fw-semibold mb-4" style="color:var(--text); border-bottom:1px solid var(--surface2); padding-bottom:0.75rem;">I tuoi film</h4>
    @if(Auth::user()->movies->isEmpty())
      <div class="text-center py-5">
        <i class="bi bi-camera-video-off" style="font-size:3rem; color:var(--muted);"></i>
        <p style="color:var(--muted);" class="mt-3">Non hai ancora pubblicato nessun film.</p>
        <a href="{{ route('movie.create') }}" class="btn btn-accent">
          <i class="bi bi-plus-circle me-1"></i>Pubblica il primo
        </a>
      </div>
    @else
      <div class="row g-4">
        @foreach (Auth::user()->movies as $movie)
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <x-card :movie="$movie" />
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-layout>
