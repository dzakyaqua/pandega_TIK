@props([
  'brandName' => 'digitalent',
  'brandHref' => '/',
  'brandLogo' => null,

  // desktop search
  'searchPlaceholder' => 'Pencarian Akademi, Pelatihan, Tema...',
  'searchAction' => '#',

  // actions
  'loginHref' => route('login'),
  'registerHref' => route('register'),

  // menu
  'menu' => [
    ['label' => 'Home', 'href' => '/', 'active' => true],
    ['label' => 'TI', 'href' => '#', 'active' => false],
  ],
])

<header class="bg-white border-bottom sticky-top">
  <div class="container py-2 py-lg-3">
    <div class="d-flex align-items-center gap-2">
      {{-- Mobile: hamburger --}}
      <button class="btn btn-light d-lg-none"
              type="button"
              data-bs-toggle="offcanvas"
              data-bs-target="#landingOffcanvas"
              aria-controls="landingOffcanvas"
              aria-label="Open menu"
              style="width:44px;height:44px;">
        <i class="bi bi-list"></i>
      </button>
      {{-- Logo setting --}}
      <a class="d-inline-flex align-items-center gap-2 text-decoration-none"
            href="{{ $brandHref }}">
        @if($brandLogo)
          <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="height: 40px; width:auto;">
        @else
          <div class="rounded-3 d-flex align-items-center justify-content-center">
            <span class="" style="color:#0d6efd;">D</span>
          </div>
        @endif
      </a>

      {{-- Desktop: search bar --}}
      <div class="d-none d-lg-block flex-grow-1 mx-4">
        <form action="{{ $searchAction }}" method="GET">
          <div class="input-group input-group-lg position-relative">
            <input type="search" name="q" class="form-control rounded-pill"
                   placeholder="{{ $searchPlaceholder }}" aria-label="Search"
                   style="padding-right:3.25rem;">
            <button class="btn position-absolute end-0 top-0 h-100 border-0 bg-transparent"
                    type="submit" aria-label="Search"
                    style="z-index:5;width:3.25rem;">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </form>
      </div>

      {{-- (mobile) --}}
      <div class="d-flex align-items-center gap-2 ms-auto">
        <a href="#"
           class="btn btn-light d-lg-none"
           aria-label="Search"
           style="width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;">
          <i class="bi bi-search"></i>
        </a>
        <a href="{{ $loginHref }}"
           class="btn btn-light d-lg-none"
           aria-label="User"
           style="width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;">
          <i class="bi bi-person"></i>
        </a>

        {{-- Desktop: Login & Register --}}
        <div class="d-none d-lg-flex align-items-center gap-2">
          <a href="{{ $loginHref }}" class="btn btn-outline-primary rounded-pill px-4">
            <i class="bi bi-person-circle  me-2"></i>
            Login
          </a>
          <a href="{{ $registerHref }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-person-plus  me-2"></i>
            Daftar
          </a>
        </div>
      </div>

    </div>
  </div>

    <nav class="d-none d-lg-block border-top">
    <div class="container">
      <ul class="nav gap-3 flex-wrap py-2">
        @foreach($menu as $item)
          <li class="nav-item">
            <a class="nav-link px-0 fw-semibold {{ ($item['active'] ?? false) ? 'text-dark' : 'text-secondary' }}"
               href="{{ $item['href'] }}">
              {{ $item['label'] }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </nav>


  <div class="offcanvas offcanvas-start" tabindex="-1" id="landingOffcanvas" aria-labelledby="landingOffcanvasLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="landingOffcanvasLabel">{{ $brandName }}</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
      <form action="{{ $searchAction }}" method="GET" class="mb-3">
        <input type="search" name="q" class="form-control" placeholder="{{ $searchPlaceholder }}">
      </form>

      <ul class="nav flex-column">
        @foreach($menu as $item)
          <li class="nav-item">
            <a class="nav-link fw-semibold {{ ($item['active'] ?? false) ? 'text-dark' : 'text-secondary' }}"
               href="{{ $item['href'] }}">
              {{ $item['label'] }}
            </a>
          </li>
        @endforeach
      </ul>

      <hr class="my-3">

      <div class="d-grid gap-2">
        <a href="{{ $loginHref }}" class="btn btn-outline-primary"> <i class="bi bi-person-circle me-2"></i>Login</a>
        <a href="{{ $registerHref }}" class="btn btn-primary"> <i class="bi bi-person-plus  me-2"></i>Daftar</a>
      </div>
    </div>
  </div>
</header>