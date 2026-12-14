<style>
  .blog-page {
    position: relative;
    z-index: 6;
    padding: 15vh 5vw 10vh;
    max-width: 1280px;
    margin: 0 auto;
  }

  .blog-hero {
    margin-bottom: 6vh;
    border-bottom: 1px solid rgba(92, 34, 84, .15);
    padding-bottom: 4vh;
  }

  .blog-hero h1 {
    font-size: clamp(34px, 5vw, 68px);
    color: var(--plum-deep);
    margin-top: 10px;
    max-width: 18ch;
  }

  .blog-hero p {
    margin-top: 14px;
    font-size: 17px;
    color: #4F4160;
    font-weight: 300;
    max-width: 58ch;
  }

  /* Blog Index Grid */
  .blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }

  .blog-card {
    background: #fff;
    border: 1px solid rgba(180, 92, 158, .25);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 50px -30px rgba(42, 15, 39, .35);
    transition: transform .35s ease, box-shadow .35s ease;
    text-decoration: none;
  }

  .blog-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 35px 65px -25px rgba(92, 34, 84, .45);
  }

  .blog-card-img {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: linear-gradient(135deg, var(--berry), var(--plum));
    position: relative;
  }

  .blog-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .5s ease;
  }

  .blog-card:hover .blog-card-img img {
    transform: scale(1.05);
  }

  .blog-card-body {
    padding: 24px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .blog-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 11px;
    letter-spacing: .16em;
    text-transform: uppercase;
    color: var(--berry);
    margin-bottom: 12px;
  }

  .blog-card h2 {
    font-size: 22px;
    line-height: 1.25;
    color: var(--plum-deep);
    margin-bottom: 10px;
  }

  .blog-card p {
    font-size: 14px;
    line-height: 1.65;
    color: #5E506E;
    font-weight: 300;
    flex: 1;
  }

  .blog-read-more {
    margin-top: 18px;
    font-size: 12px;
    letter-spacing: .16em;
    text-transform: uppercase;
    color: var(--plum);
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  /* Pagination */
  .blog-pagination {
    margin-top: 6vh;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
  }

  .blog-pagination a,
  .blog-pagination span {
    padding: 10px 16px;
    border-radius: 999px;
    border: 1px solid rgba(92, 34, 84, .25);
    font-size: 13px;
    color: var(--plum);
    text-decoration: none;
    transition: background .25s, color .25s;
  }

  .blog-pagination a:hover,
  .blog-pagination .active span {
    background: var(--plum);
    color: #fff;
    border-color: var(--plum);
  }

  /* Single Post Show */
  .post-header {
    max-width: 820px;
    margin: 0 auto 4vh;
    text-align: center;
  }

  .post-header h1 {
    font-size: clamp(32px, 5vw, 64px);
    color: var(--plum-deep);
    margin: 14px 0;
  }

  .post-featured {
    max-width: 960px;
    margin: 0 auto 5vh;
    border-radius: 24px;
    overflow: hidden;
    border: 4px solid #fff;
    box-shadow: 0 40px 80px -30px rgba(42, 15, 39, .45);
  }

  .post-featured img {
    width: 100%;
    display: block;
    max-height: 520px;
    object-fit: cover;
  }

  .post-content {
    max-width: 780px;
    margin: 0 auto;
    font-size: 17px;
    line-height: 1.85;
    color: #3D304B;
    font-weight: 300;
  }

  .post-content h2,
  .post-content h3 {
    color: var(--plum-deep);
    margin: 2.2em 0 .8em;
    font-weight: 500;
  }

  .post-content p {
    margin-bottom: 1.4em;
  }

  .post-content ul,
  .post-content ol {
    margin: 1.2em 0 1.6em 1.4em;
  }

  .post-content li {
    margin-bottom: .6em;
  }

  .post-content img {
    max-width: 100%;
    border-radius: 14px;
    margin: 1.5em auto;
    display: block;
  }

  .post-content blockquote {
    border-left: 3px solid var(--berry);
    padding: 10px 20px;
    margin: 1.5em 0;
    color: var(--plum);
    font-style: italic;
    background: rgba(247, 182, 210, .18);
    border-radius: 0 10px 10px 0;
  }

  .post-footer-cta {
    max-width: 820px;
    margin: 7vh auto 0;
    padding: 36px 28px;
    border-radius: 20px;
    background: linear-gradient(135deg, var(--plum), var(--berry));
    color: #fff;
    text-align: center;
  }

  .post-footer-cta h3 {
    font-size: clamp(22px, 3vw, 32px);
    margin-bottom: 10px;
  }

  .post-footer-cta p {
    font-size: 15px;
    opacity: .9;
    margin-bottom: 20px;
  }

  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--berry);
    margin-bottom: 20px;
    text-decoration: none;
  }

  @media (max-width: 980px) {
    .blog-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 640px) {
    .blog-page {
      padding: 12vh 5vw 8vh;
    }
    .blog-grid {
      grid-template-columns: 1fr;
    }
    .post-content {
      font-size: 16px;
    }
  }
</style>