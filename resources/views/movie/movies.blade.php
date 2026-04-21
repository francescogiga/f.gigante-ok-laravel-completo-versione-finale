<x-layout>
  <div class="container py-5">
    <h2 class="text-white fw-bold mb-4"><i class="bi bi-film me-2 text-warning"></i>I nostri film</h2>
    <div class="row g-4">
      @foreach ($movies as $movie)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <x-card :movie="$movie" />
        </div>
      @endforeach
    </div>
  </div>
</x-layout>
