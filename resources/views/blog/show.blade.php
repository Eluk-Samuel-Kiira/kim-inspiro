<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $post->title }} · Kim Inspirations</title>
  <meta name="description" content="{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}">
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
    h1, h2, h3 { font-family: var(--font); font-weight: 500; line-height: 1.15; }
    a { color: inherit; text-decoration: none; }
    .brand { font-family: var(--brand); font-style: italic; font-weight: 700; }
  </style>
  @include('layouts.partials.blog-styles')
</head>
<body>

@include('layouts.partials.site-header')

<main class="blog-page">
  <div style="max-width:820px;margin:0 auto;">
    <a href="{{ route('blog.index') }}" class="back-link">← All Articles</a>
  </div>

  <header class="post-header">
    <div class="blog-meta" style="justify-content:center;">
      <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}</span>
      <span>·</span>
      <span>{{ $post->author->name ?? 'Kim Inspirations' }}</span>
      <span>·</span>
      <span>{{ number_format($post->views) }} views</span>
    </div>
    <h1>{{ $post->title }}</h1>
    @if($post->excerpt)
      <p style="font-size:18px;color:#5E506E;font-weight:300;">{{ $post->excerpt }}</p>
    @endif
  </header>

  @if($post->featured_image)
    <div class="post-featured">
      <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}">
    </div>
  @endif

  <article class="post-content">
    {!! $post->content !!}
  </article>

  <div class="post-footer-cta">
    <h3>Need support for your team or yourself?</h3>
    <p>Book a confidential consultation with our mental health specialists.</p>
    <a href="{{ url('/#contact') }}" class="btn solid" style="background:#fff;color:var(--plum);padding:13px 26px;border-radius:999px;font-size:12px;letter-spacing:.16em;text-transform:uppercase;font-weight:600;">
      Book a Session
    </a>
  </div>
</main>

<footer style="padding:30px 5vw;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;font-size:13px;color:#7A6B85;">
  <div>© {{ date('Y') }} <span class="brand">Kim Inspirations</span>. All rights reserved.</div>
  <div>Because Mental Health Matters.</div>
</footer>

<script>
  const hdr = document.getElementById('hdr');
  const read = () => {
    hdr.classList.toggle('scrolled', scrollY > 40);
  };
  addEventListener('scroll', read, { passive: true });
  read();
</script>
</body>
</html>