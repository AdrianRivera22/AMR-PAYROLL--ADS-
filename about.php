<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f7fb">
  <title>About the Developers &middot; AMR Payroll</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="landing.css">
</head>
<body class="landing-screen">
  <?php $landingPage = 'about'; require __DIR__ . '/landing_header.php'; ?>

  <main>
    <section class="landing-hero">
      <div class="landing-container">
        <div class="about-hero-copy">
          <p class="landing-kicker">About the Developers</p>
          <h1>The team behind AMR Payroll.</h1>
          <p class="landing-lead">We built AMR Payroll as a fast, self-hosted payroll and site attendance system using Core PHP, MySQL, and vanilla JavaScript—designed to run reliably without heavy frameworks or external dependencies.</p>
        </div>
      </div>
    </section>

    <section class="landing-section">
      <div class="landing-container">
        <div class="landing-section-head">
          <h2>Development team</h2>
          <p>The engineers and builders behind the AMR Payroll system.</p>
        </div>
        <div class="about-team-grid">
          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">AR</span>
              <div>
                <h3>Adrian Benedict D. Rivera</h3>
                <span class="about-dev-role">Lead Developer &middot; Full-Stack &amp; Database</span>
              </div>
            </div>
            <p>Designed the MySQL database schema, Sunday–Saturday timesheet normalization, and PHP API endpoints.</p>
            <a class="about-dev-link" href="https://ads-portfolio-mu.vercel.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>

          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">JN</span>
              <div>
                <h3>Jose Nolan Iglesia</h3>
                <span class="about-dev-role">Full-Stack &amp; UI Developer</span>
              </div>
            </div>
            <p>Built the single-page payroll workspace, batch site attendance grid, and printable weekly payslip views.</p>
            <a class="about-dev-link" href="https://josenolan-portfolio-ads.vercel.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>

          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">JS</span>
              <div>
                <h3>Joebert Sotrina Sintoy</h3>
                <span class="about-dev-role">Full-Stack &amp; Systems Integration</span>
              </div>
            </div>
            <p>Tested authentication flows, PCA balance calculations, rate snapshots, and local XAMPP deployment.</p>
            <a class="about-dev-link" href="https://adsportfolio-six.vercel.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>

          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">RB</span>
              <div>
                <h3>Rhon James Barcelona</h3>
                <span class="about-dev-role">Backend &amp; API Developer</span>
              </div>
            </div>
            <p>Built the landing and developer pages, modular PHP views, and responsive UI styling.</p>
            <a class="about-dev-link" href="https://portfolio-ads-tawny.vercel.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>

          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">KS</span>
              <div>
                <h3>Kitt Harley Sy</h3>
                <span class="about-dev-role">Software Engineer &amp; Systems Developer</span>
              </div>
            </div>
            <p>Implemented split worker name fields, Sun–Sat payroll quick-fill, and UI readability enhancements.</p>
            <a class="about-dev-link" href="https://ubiquitous-queijadas-083ae0.netlify.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>

          <article class="about-dev-card">
            <div class="about-dev-head">
              <span class="about-dev-avatar">EB</span>
              <div>
                <h3>Datu Emir C. Bahjin III</h3>
                <span class="about-dev-role">QA Analyst &amp; Systems Tester</span>
              </div>
            </div>
            <p>Verified end-to-end payroll workflows, edge-case validation, and system quality assurance.</p>
            <a class="about-dev-link" href="https://emir-qa-portfolio.vercel.app" target="_blank" rel="noopener noreferrer">View portfolio &rarr;</a>
          </article>
        </div>
      </div>
    </section>

    <section class="landing-section landing-section-border">
      <div class="landing-container">
        <div class="landing-cycle-row">
          <div class="landing-cycle-intro">
            <h2>Engineering stack</h2>
            <p>Built for clarity, low overhead, and straightforward maintenance.</p>
          </div>
          <dl class="about-stack-list">
            <div>
              <dt>Backend</dt>
              <dd>Core PHP 8.1+ with PDO MySQL</dd>
            </div>
            <div>
              <dt>Database</dt>
              <dd>MySQL 8.0+ (<code>amr_payroll</code> normalized schema)</dd>
            </div>
            <div>
              <dt>Frontend</dt>
              <dd>HTML5, CSS3 &amp; Vanilla JavaScript</dd>
            </div>
            <div>
              <dt>Security</dt>
              <dd>Password hashing, HTTP-only sessions &amp; CSRF protection</dd>
            </div>
          </dl>
        </div>
      </div>
    </section>
  </main>

  <footer class="landing-footer">
    <div class="landing-container landing-footer-inner">
      <div class="landing-footer-meta">
        <strong>AMR Payroll</strong>
        <span>Built by the development team &middot; Core PHP &amp; MySQL</span>
      </div>
      <a class="btn" href="index.php">Back to home</a>
    </div>
  </footer>
  <script>
    (function () {
      const quickBtn = document.getElementById("landing-quick-login");
      if (!quickBtn) return;
      let csrfToken = "";
      fetch("auth.php", { headers: { "Accept": "application/json" } })
        .then(r => r.json())
        .then(status => {
          csrfToken = status.csrfToken || "";
          if (status.quickLoginAllowed) quickBtn.hidden = false;
        })
        .catch(() => {});
      quickBtn.addEventListener("click", async () => {
        quickBtn.disabled = true;
        quickBtn.textContent = "Signing in…";
        try {
          const res = await fetch("auth.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
            body: JSON.stringify({ action: "quick_login" })
          });
          if (res.ok) {
            window.location.href = "index.php";
            return;
          }
        } catch (e) {}
        quickBtn.disabled = false;
        quickBtn.textContent = "Quick login";
      });
    })();
  </script>
</body>
</html>

