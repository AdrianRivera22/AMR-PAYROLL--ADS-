<section id="landing-screen" class="landing-screen" hidden>
  <?php $landingPage = 'home'; require __DIR__ . '/landing_header.php'; ?>

  <main>
    <section class="landing-hero">
      <div class="landing-container landing-hero-grid">
        <div class="landing-hero-copy">
          <p class="landing-kicker">Field &amp; Site Payroll Workspace</p>
          <h1>Weekly attendance, day-unit pay, and payslips in one ledger.</h1>
          <p class="landing-lead">Record daily hours by work site on a Sunday–Saturday cycle, track PCA balances and cash advances, and print verified weekly payslips.</p>
          <div class="landing-hero-actions">
            <button id="landing-hero-cta" class="btn btn-primary landing-cta-lg" type="button">Open payroll workspace</button>
            <a class="landing-text-link" href="#landing-modules">View system modules &rarr;</a>
          </div>
        </div>

        <aside class="landing-spec-card" aria-label="Payroll calculation summary">
          <div class="spec-header">
            <span>Payroll Specification</span>
            <span class="spec-tag">Sun &ndash; Sat</span>
          </div>
          <dl class="spec-list">
            <div>
              <dt>Payable day unit</dt>
              <dd>8.00 hours = 1.00 day</dd>
            </div>
            <div>
              <dt>Gross labor pay</dt>
              <dd>(Total hours &divide; 8) &times; Effective rate</dd>
            </div>
            <div>
              <dt>Net payout</dt>
              <dd>Gross + Allowance &minus; CA &minus; PCA</dd>
            </div>
            <div>
              <dt>Storage &amp; access</dt>
              <dd>MySQL &middot; Single-admin session</dd>
            </div>
          </dl>
          <div class="spec-week-strip" aria-hidden="true">
            <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
          </div>
        </aside>
      </div>
    </section>

    <section id="landing-modules" class="landing-section">
      <div class="landing-container">
        <div class="landing-section-head">
          <h2>Core modules</h2>
          <p>Structured around weekly site operations and historical rate snapshots.</p>
        </div>
        <div class="landing-modules-grid">
          <article class="landing-module">
            <span class="module-index">01</span>
            <h3>Site-first batch attendance</h3>
            <p>Pick a work site and week to enter regular hours across your crew, or log split shifts and special dates per worker.</p>
          </article>
          <article class="landing-module">
            <span class="module-index">02</span>
            <h3>Rates &amp; historical snapshots</h3>
            <p>Uses each worker's override daily rate or position default, saving the effective rate on every weekly timesheet.</p>
          </article>
          <article class="landing-module">
            <span class="module-index">03</span>
            <h3>PCA &amp; cash advances</h3>
            <p>Tracks opening PCA balances, new loans with reasons, weekly deductions, and resulting balances across weeks.</p>
          </article>
          <article class="landing-module">
            <span class="module-index">04</span>
            <h3>Payslips &amp; site totals</h3>
            <p>Lists recorded dates, hours, units, and site per worker, with individual or batch printing and site labor totals.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="landing-cycle" class="landing-section landing-section-border">
      <div class="landing-container">
        <div class="landing-cycle-row">
          <div class="landing-cycle-intro">
            <h2>Weekly run</h2>
            <p>Three stages from crew setup to printed payout.</p>
          </div>
          <ol class="landing-cycle-list">
            <li>
              <strong>Positions, sites &amp; workers</strong>
              <span>Set default daily rates, work sites, and optional worker rate overrides.</span>
            </li>
            <li>
              <strong>Sunday&ndash;Saturday attendance</strong>
              <span>Enter net payable hours after unpaid lunch breaks per site or individual shift.</span>
            </li>
            <li>
              <strong>Adjustments &amp; payslips</strong>
              <span>Apply allowances, cash advances, and PCA deductions, then print records.</span>
            </li>
          </ol>
        </div>
      </div>
    </section>
  </main>

  <footer class="landing-footer">
    <div class="landing-container landing-footer-inner">
      <div class="landing-footer-meta">
        <strong>AMR Payroll</strong>
        <span>Core PHP &amp; MySQL &middot; Administrator-only access</span>
      </div>
      <button id="landing-bottom-cta" class="btn btn-primary" type="button">Sign in to AMR Payroll</button>
    </div>
  </footer>
</section>
