@props([
  'brand' => config('app.name'),
  'homeHref' => '/',
  'links' => [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Page 2', 'href' => '#'],
    ['label' => 'Page 3', 'href' => '#'],
  ],
  'ctaLabel' => 'Login',
  'ctaHref' => route('login'),
])

<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ $homeHref }}">
      {{ $brand }}
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#landingNav"
            aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="landingNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        @foreach($links as $item)
          <li class="nav-item">
            <a class="nav-link" href="{{ $item['href'] }}">{{ $item['label'] }}</a>
          </li>
        @endforeach
      </ul>

      <div class="ms-lg-3">
        <a class="btn btn-outline-primary" href="{{ $ctaHref }}">{{ $ctaLabel }}</a>
      </div>
    </div>
  </div>
</nav>