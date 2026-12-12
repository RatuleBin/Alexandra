import base64

logo = open('/home/user/logo.b64').read().strip()
hero = open('/home/user/hero.b64').read().strip()
fonts = open('/home/user/fonts_embed.css').read()

html = r"""<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gatherings – American Reiki Academy</title>
<style>
""" + fonts + r"""

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: 'DM Sans', sans-serif;
  font-size: 15px;
  line-height: 26px;
  color: #696852;
  background: #FDFBF7;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
img { display: block; max-width: 100%; }
a { color: inherit; text-decoration: none; }

/* Utility */
.container-wide {
  width: 100%;
  margin: 0 auto;
}

/* HEADER */
.site-header {
  background: #FDFBF7;
  border-bottom: 1px solid rgba(149, 114, 176, 0.2);
  padding: 0 72px;
  min-height: 80px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  z-index: 20;
}
.brand {
  display: flex;
  align-items: center;
  text-decoration: none;
  flex: 0 0 auto;
  width: 280px;
}
.brand img {
  width: 112px;
  height: 112px;
  object-fit: contain;
  display: block;
}
.main-nav {
  display: flex;
  align-items: center;
  gap: 22px;
  margin-left: auto;
}
.main-nav a {
  font-family: 'DM Sans', sans-serif;
  font-size: 16px;
  font-weight: 500;
  line-height: 1.2em;
  letter-spacing: -1px;
  color: #493B53;
  padding: 6px 0;
  white-space: nowrap;
  transition: color 0.2s ease;
}
.main-nav a:hover {
  color: #30263D;
}

/* HERO */
.hero {
  display: flex;
  min-height: 680px;
  background: #EEE8F8;
}
.hero-image {
  flex: 0 0 50%;
  width: 50%;
  min-height: 680px;
  position: relative;
  overflow: hidden;
  background-color: #d9d1cf;
}
.hero-image img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center center;
  display: block;
}
.hero-image::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(0deg, rgba(73,59,83,0.20) 0%, rgba(0,0,0,0) 55%);
  pointer-events: none;
}
.hero-content {
  flex: 0 0 50%;
  width: 50%;
  background: #EEE8F8;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 90px 101px;
}
.eyebrow {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
}
.eyebrow-line {
  width: 30px;
  height: 1px;
  background: #696852;
  flex: 0 0 30px;
  display: block;
}
.eyebrow-text {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  color: #696852;
  text-transform: capitalize;
}
.hero-title {
  font-family: 'Newsreader', serif;
  font-size: 75px;
  font-weight: 400;
  line-height: 0.95em;
  letter-spacing: -3.4px;
  color: #493B53;
  max-width: 650px;
  margin: 0;
}
.hero-title em {
  font-style: italic;
  color: #9572B0;
}
.hero-lead {
  font-family: 'DM Sans', sans-serif;
  font-size: 18px;
  font-weight: 400;
  line-height: 1.75em;
  color: #696852;
  max-width: 610px;
  margin-top: 30px;
}
.hero-lead p { margin: 0; }

/* EXPERIENTIAL QUOTE */
.quote-section {
  background: #F5F0FA;
  min-height: 520px;
  padding: 95px 24px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.quote-label {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  text-transform: capitalize;
  color: #493B53;
  margin-bottom: 0;
}
.quote-rule {
  width: 100%;
  max-width: 980px;
  height: 1px;
  background: #E5DDEF;
  margin: 28px auto 0 auto;
  border: 0;
}
.quote-heading {
  font-family: 'Newsreader', serif;
  font-size: 63px;
  font-weight: 400;
  line-height: 65px;
  letter-spacing: -2.2px;
  color: #493B53;
  max-width: 980px;
  margin: 54px auto 0 auto;
  text-align: center;
}

/* WHAT TO EXPECT */
.expect-section {
  background: #FDFBF7;
  padding: 115px 101px 125px 101px;
  display: flex;
  gap: 80px;
  align-items: flex-start;
}
.expect-left {
  flex: 0 0 40%;
  max-width: 40%;
  padding-top: 6px;
}
.section-label {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  text-transform: capitalize;
  color: #6F637B;
  display: block;
  margin-bottom: 28px;
}
.expect-heading {
  font-family: 'Newsreader', serif;
  font-size: 68px;
  font-weight: 400;
  line-height: 1.04em;
  letter-spacing: -2.4px;
  color: #493B53;
  margin: 0 0 28px 0;
}
.expect-sub {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  text-transform: capitalize;
  color: #6F637B;
  max-width: 420px;
}
.expect-right {
  flex: 1 1 0;
  min-width: 0;
}
.practices-title {
  font-family: 'Newsreader', serif;
  font-size: 34px;
  font-weight: 400;
  line-height: 51px;
  color: #493B53;
  margin: 0 0 24px 0;
}
.practice-list {
  list-style: none;
  margin: 0;
  padding: 0;
}
.practice-item {
  display: flex;
  align-items: flex-start;
  gap: 35px;
  padding: 35px 0 42px 0;
  border-bottom: 1px solid #E5DDEF;
}
.practice-item:first-child {
  border-top: 1px solid #E5DDEF;
}
.practice-num {
  font-family: 'Newsreader', serif;
  font-size: 13px;
  font-weight: 400;
  line-height: 1.2em;
  letter-spacing: 0px;
  color: #B9A7D9;
  min-width: 28px;
  padding-top: 10px;
  flex: 0 0 28px;
}
.practice-body {
  flex: 1;
  min-width: 0;
}
.practice-name {
  font-family: 'Newsreader', serif;
  font-size: 27px;
  font-weight: 400;
  line-height: 1.4em;
  letter-spacing: 0px;
  color: #30263D;
  margin: 0 0 10px 0;
}
.practice-desc {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.7em;
  color: #6F637B;
  margin: 0;
  max-width: 760px;
}
.note-box {
  margin-top: 50px;
  background: #F5F0FA;
  border-left: 3px solid #B9A7D9;
  padding: 38px;
}
.note-box p {
  font-family: 'Newsreader', serif;
  font-size: 20px;
  font-weight: 400;
  line-height: 26px;
  color: #30263D;
  margin: 0;
}

/* POWER OF GATHERING */
.gathering-section {
  background: #F5F0FA;
  padding: 115px 101px 125px 101px;
  display: flex;
  gap: 80px;
  align-items: flex-start;
}
.gathering-left {
  flex: 1 1 0;
  min-width: 0;
}
.gathering-right {
  flex: 1 1 0;
  min-width: 0;
  padding-top: 52px;
}
.gathering-label {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  text-transform: capitalize;
  color: #696852;
  display: block;
  margin-bottom: 28px;
}
.gathering-heading {
  font-family: 'Newsreader', serif;
  font-size: 68px;
  font-weight: 400;
  line-height: 1.04em;
  letter-spacing: -2.4px;
  color: #493B53;
  margin: 0 0 32px 0;
}
.gathering-text {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.7em;
  color: #696852;
  margin: 0;
  max-width: 620px;
}
.gathering-text-right {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.7em;
  color: #696852;
  margin: 0;
  max-width: 620px;
}

/* CTA CARDS */
.cta-section {
  background: #FDFBF7;
  padding: 115px 101px 125px 101px;
}
.cta-grid {
  display: flex;
  border-top: 1px solid rgba(149,114,176,0.2);
  border-left: 1px solid rgba(149,114,176,0.2);
}
.cta-card {
  flex: 1 1 50%;
  width: 50%;
  min-height: 470px;
  background: #FFFFFF;
  border-right: 1px solid rgba(149,114,176,0.2);
  border-bottom: 1px solid rgba(149,114,176,0.2);
  padding: 62px 62px 58px 62px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.cta-card-label {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 16px;
  letter-spacing: 2px;
  text-transform: capitalize;
  color: #9572B0;
  display: block;
  margin-bottom: 30px;
}
.cta-card-title {
  font-family: 'Newsreader', serif;
  font-size: 55px;
  font-weight: 400;
  line-height: 60px;
  letter-spacing: 0px;
  color: #493B53;
  margin: 0 0 16px 0;
}
.cta-card-desc {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.75em;
  color: #6F637B;
  margin: 0;
  max-width: 360px;
}
.cta-card-bottom {
  margin-top: 40px;
}
.btn-pill {
  display: inline-flex;
  align-items: center;
  gap: 24px;
  background: #30263D;
  color: #FFFFFF;
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 600;
  line-height: 1.2em;
  padding: 16px 19px 16px 24px;
  border-radius: 999px;
  border: none;
  text-decoration: none;
  cursor: pointer;
  transition: background-color 0.25s ease, transform 0.25s ease;
  white-space: nowrap;
}
.btn-pill:hover {
  background: #4A3A59;
  transform: translateY(-5px);
}
.btn-pill .btn-arrow {
  width: 28px;
  height: 10px;
  flex: 0 0 28px;
  display: block;
}
.btn-pill .btn-arrow svg {
  width: 28px;
  height: 10px;
  display: block;
}

/* FOOTER */
.site-footer {
  background: #EEE8F8;
  padding: 48px 86px 30px 86px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.footer-logo {
  width: 150px;
  height: 150px;
  object-fit: contain;
  margin: 0 auto 18px auto;
  display: block;
}
.whatsapp-link {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: #3A9D5D;
  font-family: 'DM Sans', sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1.4;
  text-decoration: none;
  margin-bottom: 28px;
  transition: opacity 0.2s ease;
}
.whatsapp-link:hover { opacity: 0.85; }
.whatsapp-link svg {
  width: 22px;
  height: 22px;
  flex: 0 0 22px;
  display: block;
}
.footer-org {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 500;
  line-height: 1.5;
  color: #493B53;
  margin: 0 0 4px 0;
}
.footer-location {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.5;
  color: #696852;
  margin: 0 0 22px 0;
}
.footer-links {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 28px;
  margin: 0 0 26px 0;
  flex-wrap: wrap;
}
.footer-links a {
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.4;
  color: #493B53;
  text-decoration: none;
  transition: color 0.2s ease;
}
.footer-links a:hover { color: #9572B0; }
.footer-socials {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 18px;
  margin: 0 0 28px 0;
}
.social-icon {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  border: 1px solid #B9A7D9;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #7A6A8A;
  text-decoration: none;
  transition: all 0.2s ease;
  background: transparent;
}
.social-icon:hover {
  border-color: #9572B0;
  color: #493B53;
}
.social-icon svg {
  width: 18px;
  height: 18px;
  display: block;
  fill: currentColor;
}
.footer-copy {
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 400;
  line-height: 1.6;
  letter-spacing: 0.2px;
  color: #8A8092;
  margin: 0;
}

/* RESPONSIVE */
@media (max-width: 1180px) {
  .site-header { padding: 0 32px; }
  .hero-content { padding: 70px 48px; }
  .expect-section, .gathering-section, .cta-section { padding-left: 40px; padding-right: 40px; }
  .hero-title { font-size: 60px; }
  .quote-heading { font-size: 52px; line-height: 56px; }
  .expect-heading, .gathering-heading { font-size: 52px; }
}
@media (max-width: 980px) {
  .site-header {
    padding: 16px 24px;
    flex-wrap: wrap;
    gap: 16px;
    justify-content: center;
  }
  .brand { width: auto; justify-content: center; }
  .main-nav {
    width: 100%;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px 18px;
    margin-left: 0;
  }
  .hero { flex-direction: column; min-height: auto; }
  .hero-image, .hero-content { flex: none; width: 100%; }
  .hero-image { min-height: 480px; position: relative; }
  .hero-content { padding: 85px 24px 70px 24px; }
  .expect-section, .gathering-section { flex-direction: column; gap: 40px; padding: 85px 24px; }
  .expect-left, .expect-right, .gathering-left, .gathering-right { flex: none; width: 100%; max-width: 100%; padding-top: 0; }
  .cta-section { padding: 85px 24px; }
  .cta-grid { flex-direction: column; }
  .cta-card { width: 100%; min-height: 0; padding: 38px 28px; }
  .site-footer { padding: 48px 24px 30px 24px; }
}
@media (max-width: 767px) {
  .brand img { width: 96px; height: 96px; }
  .main-nav a { font-size: 15px; }
  .hero-title { font-size: 55px; letter-spacing: -2.5px; }
  .quote-heading { font-size: 45px; line-height: 48px; letter-spacing: -1.6px; margin-top: 40px; }
  .quote-section { min-height: 460px; padding: 70px 24px; }
  .expect-heading, .gathering-heading { font-size: 45px; letter-spacing: -1.6px; }
  .cta-card-title { font-size: 40px; line-height: 50px; }
  .practice-item { gap: 18px; }
}
</style>
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <a class="brand" href="#" aria-label="American Reiki Academy home">
      <img src="data:image/png;base64,""" + logo + r"""" alt="American Reiki &amp; Sound Healing Academy logo">
    </a>
    <nav class="main-nav" aria-label="Primary navigation">
      <a href="#">Home</a>
      <a href="#">About</a>
      <a href="#">Private Sessions</a>
      <a href="#">American Reiki Academy</a>
      <a href="#">Vedic Healing Center</a>
      <a href="#">Explore</a>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-image" aria-label="Hands resting on knees holding a singing bowl during meditation">
      <img src="data:image/jpeg;base64,""" + hero + r"""" alt="Person in meditation holding a Tibetan singing bowl">
    </div>
    <div class="hero-content">
      <div class="eyebrow">
        <span class="eyebrow-line" aria-hidden="true"></span>
        <span class="eyebrow-text">Gather in Sacred Practice</span>
      </div>
      <h1 class="hero-title">Meditation, Mantra &amp; <em>Sacred Sound Gatherings</em></h1>
      <div class="hero-lead">
        <p>Join us for meditation, Sanskrit mantra chanting, and sacred sound healing inspired by the Vedic traditions of India. Through these practices, we work with sound, breath, and spiritual energy to cultivate inner peace, restore balance, and connect with the Divine.</p>
      </div>
    </div>
  </section>

  <!-- EXPERIENTIAL GATHERING QUOTE -->
  <section class="quote-section">
    <p class="quote-label">An Experiential Gathering</p>
    <hr class="quote-rule" aria-hidden="true">
    <h2 class="quote-heading">Drawing upon decades of experience, I lead gatherings that are both instructional and experiential, welcoming newcomers as well as those with an established spiritual practice.</h2>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="expect-section">
    <div class="expect-left">
      <span class="section-label">What To Expect</span>
      <h2 class="expect-heading">Each gathering offers a unique experience,</h2>
      <p class="expect-sub">Often Centered Around A Particular Spiritual Theme, Intention, Or Occasion.</p>
    </div>
    <div class="expect-right">
      <p class="practices-title">Practices may include:</p>
      <ul class="practice-list">
        <li class="practice-item">
          <span class="practice-num">01</span>
          <div class="practice-body">
            <h3 class="practice-name">Guided Meditation</h3>
            <p class="practice-desc">Explore meditation techniques for relaxation, mental clarity, inner peace, and spiritual awareness.</p>
          </div>
        </li>
        <li class="practice-item">
          <span class="practice-num">02</span>
          <div class="practice-body">
            <h3 class="practice-name">Sanskrit Mantra Chanting</h3>
            <p class="practice-desc">Experience sacred chants from the Vedic traditions of India, traditionally used to invoke positive energies, remove obstacles, encourage new beginnings, and deepen spiritual connection.</p>
          </div>
        </li>
        <li class="practice-item">
          <span class="practice-num">03</span>
          <div class="practice-body">
            <h3 class="practice-name">The OM Chorus</h3>
            <p class="practice-desc">Our signature sacred sound experience using the sacred syllable OM in a dynamic group process.</p>
          </div>
        </li>
        <li class="practice-item">
          <span class="practice-num">04</span>
          <div class="practice-body">
            <h3 class="practice-name">Sacred Sound Meditation</h3>
            <p class="practice-desc">Experience the vibrations of traditional Indian instruments, bells, crystal singing bowls, and other sacred sounds.</p>
          </div>
        </li>
      </ul>

      <div class="note-box">
        <p>No previous experience with meditation or chanting is necessary. All practices are introduced in a welcoming and accessible manner.</p>
      </div>
    </div>
  </section>

  <!-- THE POWER OF GATHERING TOGETHER -->
  <section class="gathering-section">
    <div class="gathering-left">
      <span class="gathering-label">Special Gatherings &amp; Celebrations</span>
      <h2 class="gathering-heading">The Power of Gathering Together</h2>
      <p class="gathering-text">Throughout the year, special gatherings may be inspired by the full moon, solstices, traditional Vedic celebrations, and other spiritual occasions, with themes such as new beginnings, prosperity, creativity, healing, and gratitude.</p>
    </div>
    <div class="gathering-right">
      <p class="gathering-text-right">There is great value in coming together as a community, chanting mantras, sharing spiritual practices, and experiencing the peace and power generated through the collective energy of the group.</p>
    </div>
  </section>

  <!-- CTA CARDS -->
  <section class="cta-section">
    <div class="cta-grid">
      <div class="cta-card">
        <div class="cta-card-top">
          <span class="cta-card-label">Join The Community</span>
          <h3 class="cta-card-title">Join an Upcoming Gathering</h3>
          <p class="cta-card-desc">Receive announcements for future meditation, mantra, and sacred sound experiences.</p>
        </div>
        <div class="cta-card-bottom">
          <a class="btn-pill" href="mailto:hello@americanreikiacademy.com?subject=Upcoming%20Gatherings">
            <span>Be Notified of Upcoming Gatherings</span>
            <span class="btn-arrow" aria-hidden="true">
              <svg viewBox="0 0 28 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 5H26M26 5L21.5 1M26 5L21.5 9" stroke="white" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </a>
        </div>
      </div>

      <div class="cta-card">
        <div class="cta-card-top">
          <span class="cta-card-label">Create An Experience</span>
          <h3 class="cta-card-title">Book a Private Gathering</h3>
          <p class="cta-card-desc">I am also available to lead meditation, mantra, chanting, and sacred sound gatherings for private groups, retreats, wellness centers, and organizations.</p>
        </div>
        <div class="cta-card-bottom">
          <a class="btn-pill" href="mailto:hello@americanreikiacademy.com?subject=Private%20Gathering%20Inquiry">
            <span>Inquire About a Private Gathering</span>
            <span class="btn-arrow" aria-hidden="true">
              <svg viewBox="0 0 28 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 5H26M26 5L21.5 1M26 5L21.5 9" stroke="white" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="site-footer">
    <img class="footer-logo" src="data:image/png;base64,""" + logo + r"""" alt="American Reiki &amp; Sound Healing Academy logo">

    <a class="whatsapp-link" href="https://whatsapp.com/channel/0029VbC2Lha6xCSXguvJKd1e" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <path fill="#25D366" d="M12.04 2C6.58 2 2.14 6.44 2.13 11.9c0 1.75.46 3.46 1.33 4.97L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21h.01c5.46 0 9.9-4.44 9.9-9.9 0-2.64-1.03-5.13-2.9-7-1.87-1.87-4.36-2.9-7.01-2.93z"/>
        <path fill="#FFFFFF" d="M17.2 14.2c-.28-.14-1.66-.82-1.92-.91-.26-.1-.45-.14-.64.14-.19.28-.73.91-.9 1.1-.16.19-.33.21-.61.07-.28-.14-1.19-.44-2.27-1.4-.84-.75-1.41-1.68-1.57-1.96-.16-.28-.02-.43.12-.57.13-.12.28-.33.42-.49.14-.16.19-.28.28-.47.09-.19.05-.35-.02-.49-.07-.14-.64-1.54-.88-2.11-.23-.55-.47-.48-.64-.49l-.55-.01c-.19 0-.49.07-.75.35-.26.28-.99.97-.99 2.36 0 1.39 1.01 2.74 1.15 2.93.14.19 1.99 3.04 4.82 4.26.67.29 1.2.46 1.61.59.68.22 1.29.19 1.78.11.54-.08 1.66-.68 1.9-1.34.23-.66.23-1.22.16-1.34-.07-.12-.26-.19-.54-.33z"/>
      </svg>
      <span>Join Our WhatsApp Channel</span>
    </a>

    <p class="footer-org">American Reiki Academy - Vedic Healing Center</p>
    <p class="footer-location">Los Angeles, California - Serving students worldwide</p>

    <div class="footer-links">
      <a href="#">Contact</a>
      <a href="#">Privacy Policy</a>
      <a href="#">Terms</a>
    </div>

    <div class="footer-socials" aria-label="Social media">
      <a class="social-icon" href="https://www.instagram.com/americanreikiacademy" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>
      </a>
      <a class="social-icon" href="https://www.facebook.com/AmericanReikiMaster" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
      </a>
      <a class="social-icon" href="https://www.youtube.com/@AlexandraJuliani" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M23.5 6.2a3 3 0 00-2.11-2.13C19.55 3.57 12 3.57 12 3.57s-7.55 0-9.39.5A3 3 0 00.5 6.2 31.2 31.2 0 000 12a31.2 31.2 0 00.61 5.8 3 3 0 002.11 2.13c1.84.5 9.39.5 9.39.5s7.55 0 9.39-.5a3 3 0 002.11-2.13A31.2 31.2 0 0024 12a31.2 31.2 0 00-.5-5.8zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg>
      </a>
    </div>

    <p class="footer-copy">&copy; 2026 All Content and Title Design, Alexandra Juliani. All Rights Reserved.</p>
  </footer>

</body>
</html>
"""

open('/home/user/gatherings.html', 'w').write(html)
print('ok', len(html))
