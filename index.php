<?php get_header(); ?>

<main id="main">

  <!-- ========== HERO ========== -->
  <section class="hero">
    <div class="container">
      <h1>Software for work. Games for the rest of it.</h1>
      <p class="hero-lead">The Mitchell's Industries builds and runs the software that keeps a business in order: customer chat, compliance, inventory, and customer relationships. We also make <a href="<?php echo esc_url( home_url( '/games/' ) ); ?>">games</a> that put you in charge of a salon or a football team.</p>
    </div>
  </section>

  <!-- ========== HUB GRID ========== -->
  <section class="hub" id="companies">
    <div class="container">
      <h2 class="hub-heading">Our companies</h2>
      <p class="hub-intro">Each one runs on its own site. Choose one to visit.</p>

      <div class="card-grid">

        <!-- Card 1: Mivvi Chat -->
        <a class="card" href="https://mivvichat.com">
          <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1200&q=80" alt="" loading="lazy">
          <div class="card-body">
            <span class="card-type">Chat service</span>
            <h3 class="card-name">Mivvi Chat</h3>
            <p class="card-desc">Real-time chat for talking with your customers.</p>
            <span class="card-domain">mivvichat.com</span>
          </div>
        </a>

        <!-- Card 2: Mitchell's QA -->
        <a class="card" href="https://mitchellsqa.com">
          <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=80" alt="" loading="lazy">
          <div class="card-body">
            <span class="card-type">Compliance platform</span>
            <h3 class="card-name">Mitchell's QA</h3>
            <p class="card-desc">Keep documentation, audits, and quality records in order.</p>
            <span class="card-domain">mitchellsqa.com</span>
          </div>
        </a>

        <!-- Card 3: Balancexo -->
        <a class="card" href="https://balancexo.com">
          <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=80" alt="" loading="lazy">
          <div class="card-body">
            <span class="card-type">Inventory system</span>
            <h3 class="card-name">Balancexo</h3>
            <p class="card-desc">Track stock, products, and what's on the shelf.</p>
            <span class="card-domain">balancexo.com</span>
          </div>
        </a>

        <!-- Card 4: Bluepeakxo -->
        <a class="card" href="https://bluepeakxo.com">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80" alt="" loading="lazy">
          <div class="card-body">
            <span class="card-type">CRM</span>
            <h3 class="card-name">Bluepeakxo</h3>
            <p class="card-desc">Keep customer contacts, deals, and follow-ups in one place.</p>
            <span class="card-domain">bluepeakxo.com</span>
          </div>
        </a>

        <!-- Card 5: Randall Mitchell -->
        <a class="card" href="https://randallmitchell.org">
          <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="" loading="lazy">
          <div class="card-body">
            <span class="card-type">Founder</span>
            <h3 class="card-name">Randall Mitchell</h3>
            <p class="card-desc">The founder's corporate portal.</p>
            <span class="card-domain">randallmitchell.org</span>
          </div>
        </a>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
