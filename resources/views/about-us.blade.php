<x-layout>
  <div class="container py-5">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-12 col-md-6">
        <h2 class="fw-bold mb-3" style="color:var(--text);">Chi siamo</h2>
        <p style="color:var(--muted); line-height:1.85;">MovieMania nasce dalla passione per il cinema. Siamo un team di appassionati che vuole creare uno spazio dove chiunque possa condividere i propri film preferiti, scoprire nuovi titoli e connettersi attraverso la settima arte.</p>
      </div>
      <div class="col-12 col-md-6">
        <img src="/media/team.jpeg" alt="Il nostro team" class="img-fluid rounded shadow" style="max-height:300px; object-fit:cover; width:100%;">
      </div>
    </div>
    <h4 class="fw-semibold mb-4" style="color:var(--text); border-bottom:1px solid var(--surface2); padding-bottom:0.75rem;">Il nostro team</h4>
    <div class="row g-4">
      @foreach ($users as $user)
        <div class="col-12 col-md-4">
          <div class="p-4 rounded h-100 d-flex flex-column" style="background:var(--surface); border:1px solid var(--surface2);">
            <div class="avatar-circle mb-3" style="width:44px;height:44px;">
              <i class="bi bi-person-fill" style="color:#fff; font-size:1.2rem;"></i>
            </div>
            <h5 class="fw-bold mb-1" style="color:var(--text);">{{ $user['name'] }} {{ $user['surname'] }}</h5>
            <p style="color:var(--accent); font-size:0.85rem;" class="mb-3">{{ $user['role'] }}</p>
            <a href="{{ route('aboutUsDetail', ['name' => $user['name']]) }}"
               class="btn btn-ghost btn-sm mt-auto" style="width:fit-content;">Leggi di più</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>
