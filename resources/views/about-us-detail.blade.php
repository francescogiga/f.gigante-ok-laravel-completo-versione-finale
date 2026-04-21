<x-layout>
  <div class="container py-5">
    <a href="{{ route('aboutUs') }}" class="btn btn-ghost btn-sm mb-5">
      <i class="bi bi-arrow-left me-1"></i>Torna al team
    </a>
    <div class="row justify-content-center">
      <div class="col-12 col-md-5 col-lg-4">
        <div class="text-center p-5 rounded" style="background:var(--surface); border:1px solid var(--surface2);">
          <div class="avatar-circle mx-auto mb-4" style="width:72px;height:72px;">
            <i class="bi bi-person-fill" style="font-size:2rem; color:#fff;"></i>
          </div>
          <h2 class="fw-bold mb-1" style="color:var(--text);">{{ $user['name'] }} {{ $user['surname'] }}</h2>
          <p style="color:var(--accent); font-size:0.95rem;" class="mb-0">{{ $user['role'] }}</p>
        </div>
      </div>
    </div>
  </div>
</x-layout>
