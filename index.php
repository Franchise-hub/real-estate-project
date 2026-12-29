<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Prime Haven Properties | Houses, Rentals, Shortlets &amp; Land in Lagos</title>
<meta name="description" content="Prime Haven Properties helps you buy, rent or shortlet verified homes in Lekki, Ajah, Ikeja and Victoria Island, Lagos. Find your dream home in Lagos.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ============ HEADER ============ -->
<header class="site-header" id="top">
  <div class="container header-inner">
    <a href="#top" class="logo" id="logo" aria-label="Prime Haven Properties, home">
      <span class="logo-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/></svg></span>
      Prime Haven
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="nav">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav" id="nav" aria-label="Main">
      <ul class="nav-list">
        <li><a href="#top">Home</a></li>
        <li><a href="#properties">Properties</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#agents">Agents</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a class="btn btn-gold" href="https://wa.me/2349012786222?text=Hello%20Prime%20Haven%2C%20I%27d%20like%20to%20list%20a%20property." data-wa target="_blank" rel="noopener">+ List Property</a></li>
      </ul>
    </nav>
  </div>
</header>

<main>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero-bg" aria-hidden="true">
    <img src="https://images.unsplash.com/photo-1618828665011-0abd973f7bb8?auto=format&fit=crop&w=1800&q=80" alt="" fetchpriority="high">
  </div>
  <svg class="skyline" viewBox="0 0 1200 150" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 150V110h40V80h30v30h25V60h35v50h30V90h20V40h40v70h25V70h35v40h30V95h25V30h45v80h30V75h30v35h40V55h35v55h30V85h25V45h40v65h30V90h35v20h30V65h30v45h40V80h25V35h40v75h30V95h35v15h40V70h30v40h35V100h30v50z"/>
  </svg>
  <div class="container">
    <div class="hero-copy">
      <span class="tag">Lekki &middot; Ajah &middot; Ikeja &middot; Victoria Island</span>
      <h1 id="hero-title">Find Your Dream Home in Lagos</h1>
      <p class="sub">Browse verified houses, rentals, shortlets and land from agents you can call today. Real listings, honest prices, and people who pick up the phone.</p>
    </div>
  </div>
</section>

<!-- Search -->
<div class="search-wrap">
  <div class="container">
    <form class="search-card" id="searchForm" role="search" aria-label="Search properties">
      <div class="s-field">
        <label for="fLoc">Location</label>
        <select id="fLoc">
          <option value="all">All locations</option>
          <option>Lekki</option>
          <option>Ajah</option>
          <option>Ikeja</option>
          <option>Victoria Island</option>
        </select>
      </div>
      <div class="s-field">
        <label for="fType">Property type</label>
        <select id="fType">
          <option value="all">Sale, Rent or Shortlet</option>
          <option value="sale">For Sale</option>
          <option value="rent">For Rent</option>
          <option value="shortlet">Shortlet</option>
        </select>
      </div>
      <div class="s-field">
        <div class="lbl"><span id="budgetLabel">Budget</span><output id="budgetOut" for="fBudget">Choose a type first</output></div>
        <div class="slider-box"><input type="range" id="fBudget" aria-labelledby="budgetLabel" min="0" max="100" step="1" value="100" disabled></div>
      </div>
      <button type="submit" class="btn btn-navy">Search</button>
    </form>
  </div>
</div>

<!-- ============ FEATURED PROPERTIES ============ -->
<section class="band" id="properties" aria-labelledby="prop-title">
  <div class="container">
    <div class="section-head">
      <span class="gold-bar"></span>
      <h2 id="prop-title">Featured properties</h2>
      <p>Hand-picked homes across Lagos. Save the ones you like and we'll keep them here for you on this device.</p>
    </div>

    <div class="toolbar">
      <div class="chips" role="group" aria-label="Filter by listing type">
        <button class="chip" type="button" data-type="all" aria-pressed="true">All</button>
        <button class="chip" type="button" data-type="sale" aria-pressed="false">For Sale</button>
        <button class="chip" type="button" data-type="rent" aria-pressed="false">For Rent</button>
        <button class="chip" type="button" data-type="shortlet" aria-pressed="false">Shortlet</button>
        <button class="chip saved" type="button" id="savedChip" aria-pressed="false">Saved<span class="count" id="savedCount">(0)</span></button>
      </div>
      <div class="kw">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <label class="sr-only" for="kw">Search listings</label>
        <input type="search" id="kw" placeholder="Search by area, type or keyword" autocomplete="off">
      </div>
    </div>

    <p class="result-note" id="resultNote" aria-live="polite"></p>
    <div class="prop-grid" id="propGrid"></div>
  </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<section class="band band-gray" id="about" aria-labelledby="why-title">
  <div class="container">
    <div class="section-head center">
      <span class="gold-bar"></span>
      <h2 id="why-title">Why people trust Prime Haven</h2>
      <p>Buying or renting in Lagos should not feel risky. Here is how we protect you.</p>
    </div>
    <div class="why-grid">
      <article class="why-card">
        <div class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg></div>
        <h3>Verified Listings</h3>
        <p>Our team visits every property and checks the documents before it goes live. What you see is what exists.</p>
      </article>
      <article class="why-card">
        <div class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg></div>
        <h3>No Scam</h3>
        <p>You only pay into verified company accounts, with receipts and signed agreements. No fake agents and no surprise fees.</p>
      </article>
      <article class="why-card">
        <div class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg></div>
        <h3>Flexible Payment</h3>
        <p>Spread your payment on selected homes and land with a plan that fits your income, agreed in writing up front.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ PROPERTY TYPES ============ -->
<section class="band" aria-labelledby="types-title">
  <div class="container">
    <div class="section-head center">
      <span class="gold-bar"></span>
      <h2 id="types-title">Browse by property type</h2>
      <p>Pick a category to see matching listings.</p>
    </div>
    <div class="types-grid" id="typesGrid">
      <button type="button" class="type" data-kind="duplex">
        <span class="img"><img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=700&q=80" alt="" loading="lazy"></span>
        <span class="type-text"><strong>Duplex</strong><span data-count></span></span>
      </button>
      <button type="button" class="type" data-kind="bungalow">
        <span class="img"><img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=700&q=80" alt="" loading="lazy"></span>
        <span class="type-text"><strong>Bungalow</strong><span data-count></span></span>
      </button>
      <button type="button" class="type" data-kind="land">
        <span class="img"><img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=700&q=80" alt="" loading="lazy"></span>
        <span class="type-text"><strong>Land</strong><span data-count></span></span>
      </button>
      <button type="button" class="type" data-kind="shortlet">
        <span class="img"><img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=700&q=80" alt="" loading="lazy"></span>
        <span class="type-text"><strong>Shortlet</strong><span data-count></span></span>
      </button>
    </div>
  </div>
</section>

<!-- ============ AGENTS ============ -->
<section class="band band-gray" id="agents" aria-labelledby="agents-title">
  <div class="container">
    <div class="section-head center">
      <span class="gold-bar"></span>
      <h2 id="agents-title">Meet our agents</h2>
      <p>Call or message an agent directly. They know the streets, the prices and the paperwork.</p>
    </div>
    <div class="agents-grid">
      <article class="agent">
        <div class="pic"><span class="img" data-initial="C"><img src="https://images.unsplash.com/photo-1531384441138-2736e62e0919?auto=format&fit=crop&w=700&q=80" alt="Portrait of Chidi Okeke" loading="lazy"></span></div>
        <div class="agent-body">
          <h3>Chidi Okeke</h3>
          <p class="role">Senior Sales Agent, Lekki &amp; Ajah</p>
          <a class="phone" href="tel:+2349012786222">+234 9012 786 222</a>
          <a class="btn btn-ghost" data-wa-agent="Chidi Okeke" href="https://wa.me/2349012786222" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </article>
      <article class="agent">
        <div class="pic"><span class="img" data-initial="A"><img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80" alt="Portrait of Amaka Bello" loading="lazy"></span></div>
        <div class="agent-body">
          <h3>Amaka Bello</h3>
          <p class="role">Rentals &amp; Shortlets, Victoria Island</p>
          <a class="phone" href="tel:+2349012786222">+234 9012 786 222</a>
          <a class="btn btn-ghost" data-wa-agent="Amaka Bello" href="https://wa.me/2349012786222" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </article>
      <article class="agent">
        <div class="pic"><span class="img" data-initial="T"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=700&q=80" alt="Portrait of Tunde Adeyemi" loading="lazy"></span></div>
        <div class="agent-body">
          <h3>Tunde Adeyemi</h3>
          <p class="role">Land &amp; Property Management, Ikeja</p>
          <a class="phone" href="tel:+2349012786222">+234 9012 786 222</a>
          <a class="btn btn-ghost" data-wa-agent="Tunde Adeyemi" href="https://wa.me/2349012786222" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="band" id="testimonials" aria-labelledby="testi-title">
  <div class="container">
    <div class="section-head center">
      <span class="gold-bar"></span>
      <h2 id="testi-title">Clients who found their place</h2>
      <p>Real homes, real keys, real people.</p>
    </div>
    <div class="quotes">
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>I was nervous about buying from abroad. They sent video tours, showed me the documents and I closed on my Lekki duplex without any stress.</blockquote>
        <figcaption><span class="avatar" aria-hidden="true">O</span><span><strong>Olumide F.</strong>Bought a duplex in Lekki</span></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>Three viewings in one afternoon and I signed the next day. No hidden agent fees, and the apartment was exactly as listed.</blockquote>
        <figcaption><span class="avatar" aria-hidden="true">N</span><span><strong>Ngozi E.</strong>Rented in Victoria Island</span></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>I listed my Ikeja flat and had a verified tenant in six days. They handled the screening and the agreement for me.</blockquote>
        <figcaption><span class="avatar" aria-hidden="true">B</span><span><strong>Babatunde S.</strong>Landlord, Ikeja</span></figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="cta" aria-labelledby="cta-title">
  <div class="container cta-inner">
    <div>
      <h2 id="cta-title">List Your Property With Us - Get Tenants in 7 Days</h2>
      <p>We photograph, advertise and screen enquiries, so you meet only serious, verified tenants and buyers.</p>
    </div>
    <div class="cta-actions">
      <a class="btn btn-gold" href="https://wa.me/2349012786222?text=Hello%20Prime%20Haven%2C%20I%27d%20like%20to%20list%20a%20property." data-wa target="_blank" rel="noopener">List your property</a>
      <a class="btn btn-ghost-light" href="tel:+2349012786222">Call us</a>
    </div>
  </div>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="site-footer" id="contact">
  <div class="container footer-grid">
    <div>
      <a href="#top" class="logo"><span class="logo-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/></svg></span>Prime Haven</a>
      <p>Prime Haven Properties. House sales, rentals, shortlet apartments, land sales and property management in Lagos, Nigeria.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <ul class="f-links">
        <li><a href="#properties">Properties</a></li>
        <li><a href="#about">About us</a></li>
        <li><a href="#agents">Agents</a></li>
        <li><a href="#testimonials">Reviews</a></li>
      </ul>
    </div>
    <div>
      <h4>Areas we cover</h4>
      <ul class="f-links">
        <li>Lekki</li>
        <li>Ajah</li>
        <li>Ikeja</li>
        <li>Victoria Island</li>
      </ul>
    </div>
    <div>
      <h4>Contact us</h4>
      <ul class="f-contact">
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Lagos, Nigeria</span></li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><a href="tel:+2349012786222">+234 9012 786 222</a></li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:sejebortegadavid@gmail.com">sejebortegadavid@gmail.com</a></li>
      </ul>
      <a class="f-wa" href="https://wa.me/2349012786222" data-wa target="_blank" rel="noopener">
        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.04 3C8.84 3 3 8.8 3 15.96c0 2.28.6 4.5 1.74 6.46L3 29l6.76-1.7a13.1 13.1 0 0 0 6.28 1.6C23.2 28.9 29 23.1 29 15.96 29 8.8 23.2 3 16.04 3zm0 23.7c-1.96 0-3.88-.52-5.56-1.5l-.4-.24-4.02 1.02 1.06-3.9-.26-.4a10.6 10.6 0 0 1-1.64-5.7c0-5.9 4.82-10.7 10.82-10.7 5.9 0 10.7 4.8 10.7 10.7s-4.8 10.72-10.7 10.72zm5.9-8c-.32-.16-1.9-.94-2.2-1.04-.3-.1-.5-.16-.72.16-.22.32-.84 1.04-1.02 1.26-.2.2-.38.24-.7.08-1.9-.94-3.14-1.7-4.4-3.84-.34-.58.34-.54.96-1.8.1-.2.06-.4-.02-.56-.08-.16-.72-1.74-1-2.38-.26-.62-.52-.54-.72-.54h-.6c-.2 0-.56.08-.84.4-.3.32-1.12 1.1-1.12 2.68s1.14 3.1 1.3 3.32c.16.2 2.26 3.44 5.46 4.84 2.02.88 2.82.96 3.84.8.62-.1 1.9-.78 2.16-1.52.26-.76.26-1.4.18-1.54-.08-.14-.3-.22-.62-.38z"/></svg>
        Chat on WhatsApp
      </a>
    </div>
  </div>
  <div class="footer-bottom">&copy; <span id="year">2026</span> Prime Haven Properties. All rights reserved.</div>
</footer>

<!-- Floating WhatsApp -->
<a class="wa-float" href="https://wa.me/2349012786222?text=Hello%20Prime%20Haven%2C%20I%27d%20like%20to%20make%20an%20enquiry." data-wa target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.04 3C8.84 3 3 8.8 3 15.96c0 2.28.6 4.5 1.74 6.46L3 29l6.76-1.7a13.1 13.1 0 0 0 6.28 1.6C23.2 28.9 29 23.1 29 15.96 29 8.8 23.2 3 16.04 3zm0 23.7c-1.96 0-3.88-.52-5.56-1.5l-.4-.24-4.02 1.02 1.06-3.9-.26-.4a10.6 10.6 0 0 1-1.64-5.7c0-5.9 4.82-10.7 10.82-10.7 5.9 0 10.7 4.8 10.7 10.7s-4.8 10.72-10.7 10.72zm5.9-8c-.32-.16-1.9-.94-2.2-1.04-.3-.1-.5-.16-.72.16-.22.32-.84 1.04-1.02 1.26-.2.2-.38.24-.7.08-1.9-.94-3.14-1.7-4.4-3.84-.34-.58.34-.54.96-1.8.1-.2.06-.4-.02-.56-.08-.16-.72-1.74-1-2.38-.26-.62-.52-.54-.72-.54h-.6c-.2 0-.56.08-.84.4-.3.32-1.12 1.1-1.12 2.68s1.14 3.1 1.3 3.32c.16.2 2.26 3.44 5.46 4.84 2.02.88 2.82.96 3.84.8.62-.1 1.9-.78 2.16-1.52.26-.76.26-1.4.18-1.54-.08-.14-.3-.22-.62-.38z"/></svg>
</a>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Property photo viewer">
  <button class="lb-btn lb-close" id="lbClose" type="button" aria-label="Close">&times;</button>
  <button class="lb-btn lb-prev" id="lbPrev" type="button" aria-label="Previous photo">&#8249;</button>
  <figure>
    <img id="lbImg" src="" alt="">
    <figcaption id="lbCap"></figcaption>
  </figure>
  <button class="lb-btn lb-next" id="lbNext" type="button" aria-label="Next photo">&#8250;</button>
</div>

<script>window.PROPERTIES_DATA = <?php require __DIR__ . '/properties-data.php'; ?>;</script>
<script src="script.js" defer></script>
</body>
</html>
