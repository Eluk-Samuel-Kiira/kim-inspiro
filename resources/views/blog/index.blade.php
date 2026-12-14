<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog & Insights · Kim Inspirations</title>
  <link rel="shortcut icon" href="{{ asset('favicon.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,700;1,500&family=Space+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --font: "Space Grotesk", system-ui, sans-serif;
      --brand: "Lora", Georgia, serif;
      --plum: #5C2254;
      --plum-deep: #2A0F27;
      --berry: #B45C9E;
      --blush: #F7B6D2;
      --ink: #2D2238;
      --paper: #FBF5F9;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { color: var(--ink); font-family: var(--font); overflow-x: clip; }
    body {
      background: var(--paper)
        radial-gradient(60vw 50vh at 85% 10%, rgba(247, 182, 210, .55), transparent 70%) fixed;
    }
    h1, h2, h3 { font-family: var(--font); font-weight: 500; line-height: 1.1; }
    a { color: inherit; text-decoration: none; }
    .brand { font-family: var(--brand); font-style: italic; font-weight: 700; }
  </style>
  @include('layouts.partials.blog-styles')
</head>
<body>

@include('layouts.partials.site-header')

<main class="blog-page">
  <div class="blog-hero">
    <div class="label" style="font-size:11px;letter-spacing:.3em;text-transform:uppercase;color:var(--berry);">Insights & Articles</div>
    <h1>Mental health thoughts, tools & stories.</h1>
    <p>Practical guidance on workplace wellbeing, stress management, and building healthier minds.</p>
  </div>

  @if($posts->count() > 0)
    <div class="blog-grid">
      @foreach($posts as $post)
        <a href="{{ route('blog.show', $post->slug) }}" class="blog-card">
          <div class="blog-card-img">
            @if($post->featured_image)
              <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}">
            @endif
          </div>
          <div class="blog-card-body">
            <div class="blog-meta">
              <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}</span>
              <span>·</span>
              <span>{{ number_format($post->views) }} views</span>
            </div>
            <h2>{{ $post->title }}</h2>
            <p>{{ \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags($post->content), 120) }}</p>
            <span class="blog-read-more">Read Article →</span>
          </div>
        </a>
      @endforeach
    </div>

    <div class="blog-pagination">
      @if($posts->onFirstPage())
        <span disabled>← Prev</span>
      @else
        <a href="{{ $posts->previousPageUrl() }}">← Prev</a>
      @endif

      <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>

      @if($posts->hasMorePages())
        <a href="{{ $posts->nextPageUrl() }}">Next →</a>
      @else
        <span disabled>Next →</span>
      @endif
    </div>
  @else
    <p style="text-align:center;color:#7A6B85;padding:5vh 0;">No published articles yet. Check back soon!</p>
  @endif
</main>

<footer style="padding:30px 5vw;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;font-size:13px;color:#7A6B85;">
  <div>© {{ date('Y') }} <span class="brand">Kim Inspirations</span>. All rights reserved.</div>
  <div>Because Mental Health Matters.</div>
</footer>

<script>
  // Header dark/scrolled toggle on scroll
  const hdr = document.getElementById('hdr');
  const read = () => {
    hdr.classList.toggle('scrolled', scrollY > 40);
  };
  addEventListener('scroll', read, { passive: true });
  read();
</script>
</body>
</html>