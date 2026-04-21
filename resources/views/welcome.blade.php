<x-layout>
  <div class="hero-section">
    @foreach (['emailSent' => 'success', 'emailError' => 'danger', 'successMessage' => 'success', 'errorMessage' => 'danger'] as $key => $type)
      @if(session()->has($key))
        <div class="alert alert-{{ $type }} position-fixed top-0 start-50 translate-middle-x mt-4 z-3 shadow" role="alert" style="min-width:320px;">
          {{ session($key) }}
        </div>
      @endif
    @endforeach
    <div class="hero-content">
      <h1>MOVIEMANIA</h1>
      <p class="mb-4">Scopri, condividi e celebra i tuoi film preferiti</p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="{{ route('movie.index') }}" class="btn btn-accent px-4 py-2">
          <i class="bi bi-film me-2"></i>Esplora i film
        </a>
        <a href="{{ route('genre.index') }}" class="btn btn-ghost px-4 py-2">
          <i class="bi bi-tags me-2"></i>Sfoglia per genere
        </a>
      </div>
    </div>
  </div>
</x-layout>
