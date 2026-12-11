<?php get_header(); ?>
<main id="top">
  <section class="lp-hero">
    <div class="lp-wrap lp-hero-grid">
      <div>
        <span class="lp-badge">Conversion-Engineered WordPress Landing Page</span>
        <h1><?php echo esc_html( get_theme_mod( 'pll_hero_heading', 'Launch Creative Digital Products 3x Faster.' ) ); ?></h1>
        <p>Unify design reviews, live 3D embeds, and AI-guided visitor onboarding in one ultra-fast creative studio platform.</p>
        <div class="lp-actions">
          <a href="#cta" class="lp-btn-primary"><?php echo esc_html( get_theme_mod( 'pll_primary_cta', 'Start Free Trial' ) ); ?> &rarr;</a>
          <a href="#features" class="lp-btn-ghost">See How It Works</a>
        </div>
        <div class="lp-proof">
          <div><strong>12,000+</strong><span>Creators</span></div>
          <div><strong>4.9/5</strong><span>User Score</span></div>
          <div><strong>38%</strong><span>Avg. Conversion Lift</span></div>
        </div>
      </div>
      <div class="lp-mockup">
        <div class="mk-top"><span></span><span></span><span></span></div>
        <div class="mk-body">
          <div class="mk-kpi"><span>Live Funnel Conversion</span><strong>+42.8%</strong></div>
          <div class="mk-bars">
            <div style="height:45%"></div><div style="height:68%"></div><div style="height:56%"></div><div style="height:86%"></div><div style="height:95%"></div>
          </div>
          <p class="mk-note">AI Assistant active in bottom-right corner &rarr;</p>
        </div>
      </div>
    </div>
  </section>

  <section id="features" class="lp-sec">
    <div class="lp-wrap">
      <div class="lp-head"><span>Core Value</span><h2>Built for High-Converting Clarity</h2></div>
      <div class="lp-feat-grid">
        <article class="lp-card"><h3>01. Visual Hierarchy</h3><p>Above-the-fold headline, value proof, and high-contrast CTA placement guide attention effortlessly.</p></article>
        <article class="lp-card"><h3>02. Interactive Pricing</h3><p>Transparent monthly vs. annual billing toggle removes friction right before sign-up.</p></article>
        <article class="lp-card"><h3>03. Built-in AI Chatbot</h3><p>Integrated Nayon AI Chatbot answers visitor questions instantly using OpenAI API.</p></article>
      </div>
    </div>
  </section>

  <section id="workflow" class="lp-sec lp-band">
    <div class="lp-wrap">
      <div class="lp-head"><span>3-Step Process</span><h2>From Idea to Live Launch in Minutes</h2></div>
      <div class="lp-steps">
        <div class="lp-step"><span>1</span><h3>Connect Brand</h3><p>Customize colors, typography, and hero CTA inside WordPress Customizer.</p></div>
        <div class="lp-step"><span>2</span><h3>Enable AI Guide</h3><p>Activate Nayon AI Chatbot plugin to engage visitors 24/7.</p></div>
        <div class="lp-step"><span>3</span><h3>Capture Leads</h3><p>Convert traffic with friction-free onboarding and instant feedback.</p></div>
      </div>
    </div>
  </section>

  <section id="pricing" class="lp-sec">
    <div class="lp-wrap">
      <div class="lp-head">
        <span>Simple Plans</span>
        <h2>Predictable Pricing</h2>
        <div class="billing-toggle">
          <button type="button" class="bill-btn active" data-cycle="monthly">Monthly</button>
          <button type="button" class="bill-btn" data-cycle="yearly">Yearly (Save 20%)</button>
        </div>
      </div>
      <div class="lp-price-grid">
        <div class="price-card"><h3>Starter</h3><strong class="price-val" data-m="$0" data-y="$0">$0</strong><p>Great for students &amp; prototypes</p><a href="#cta" class="lp-btn-ghost">Choose Starter</a></div>
        <div class="price-card pop"><span class="pop-tag">Most Popular</span><h3>Pro Studio</h3><strong class="price-val" data-m="$19" data-y="$15">$19</strong><p>Full analytics + OpenAI chatbot</p><a href="#cta" class="lp-btn-primary">Get Pro Studio</a></div>
        <div class="price-card"><h3>Team Scale</h3><strong class="price-val" data-m="$49" data-y="$39">$49</strong><p>Unlimited workspaces &amp; priority SLA</p><a href="#cta" class="lp-btn-ghost">Contact Sales</a></div>
      </div>
    </div>
  </section>

  <section id="cta" class="lp-sec lp-cta-sec">
    <div class="lp-wrap lp-cta-box">
      <div>
        <h2>Ready to Boost Your Conversions?</h2>
        <p>Start your free trial today or ask our AI assistant in the corner for a guided walkthrough.</p>
      </div>
      <form id="lpLeadForm" class="lp-lead-form">
        <input type="email" id="lpEmail" placeholder="Enter your work or student email" required />
        <button type="submit" class="lp-btn-primary">Claim Free Access</button>
        <p id="lpLeadMsg" class="lp-msg"></p>
      </form>
    </div>
  </section>
</main>
<?php get_footer(); ?>
