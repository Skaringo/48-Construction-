<?php
/* ------------------------------------------------------------
   48 Construction – Landing page
   Folder layout (same level as this file):
     index.php
     logo.png
     slideshow/   <- put all slideshow images in here
   ------------------------------------------------------------ */

$logoFile       = 'logo.png';
$slideshowDir   = 'slideshow';
$allowedTypes   = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$slideSeconds   = 5;

$slides = [];
if (is_dir(__DIR__ . '/' . $slideshowDir)) {
    $files = scandir(__DIR__ . '/' . $slideshowDir);
    natcasesort($files); // 1, 2, 10 sorts correctly
    foreach ($files as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedTypes)) continue;

        $title = pathinfo($file, PATHINFO_FILENAME);          // drop .png/.jpg
        $title = preg_replace('/^\d+\s*[-_.]\s*/', '', $title); // drop "01-" order prefix
        $title = trim(str_replace(['_', '-'], ' ', $title));  // Kitchen_Renovation -> Kitchen Renovation

        $slides[] = [
            'src'   => $slideshowDir . '/' . rawurlencode($file),
            'title' => $title,
        ];
    }
}
$slides = array_values($slides);
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>48 Construction | Building Trust, One Project at a Time</title>
<meta name="description" content="CIPC registered construction company available nationwide. Building, renovations, plumbing, electrical, roofing, paving and more. Call for a quotation.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --orange: #f26a1b;
    --orange-dark: #c9520c;
    --black: #121212;
    --charcoal: #1e1f21;
    --steel: #2a2c2f;
    --text: #f2f2f2;
    --muted: #b5b5b5;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Inter', sans-serif;
    background: var(--black);
    color: var(--text);
    line-height: 1.6;
  }
  h1, h2, h3, .btn { font-family: 'Oswald', sans-serif; text-transform: uppercase; letter-spacing: .5px; }
  a { color: inherit; }

  /* ---------- Header + logo ---------- */
  header {
    background:
      linear-gradient(135deg, transparent 70%, rgba(242,106,27,.15) 70%),
      var(--charcoal);
    padding: 32px 16px 40px;
    text-align: center;
    border-bottom: 4px solid var(--orange);
  }
  .logo-frame {
    display: inline-block;
    padding: 14px 22px;
    background: linear-gradient(145deg, #ffffff, #e6e6e6);
    border-radius: 18px;
    border: 3px solid var(--orange);
    box-shadow:
      inset 0 2px 0 rgba(255,255,255,.9),     /* top bevel highlight */
      inset 0 -3px 6px rgba(0,0,0,.18),       /* bottom bevel shade  */
      0 0 0 6px var(--charcoal),              /* gap ring            */
      0 0 0 8px rgba(242,106,27,.55),         /* outer orange ring   */
      0 14px 30px rgba(0,0,0,.6);             /* drop shadow         */
  }
  .logo-frame img { display: block; max-width: 260px; width: 60vw; height: auto; }
  .tagline { margin-top: 26px; font-size: clamp(1.6rem, 5vw, 2.8rem); line-height: 1.15; }
  .tagline span { color: var(--orange); }
  .badge {
    display: inline-block; margin-top: 14px; padding: 6px 14px;
    border: 2px solid var(--orange); border-radius: 6px;
    font-size: .85rem; color: var(--muted);
  }
  .badge strong { color: var(--orange); }

  /* ---------- Slideshow ---------- */
  .slideshow {
    position: relative;
    max-width: 1100px;
    margin: 32px auto 0;
    aspect-ratio: 16 / 9;
    border-radius: 14px;
    overflow: hidden;
    background: var(--steel);
    box-shadow: 0 16px 40px rgba(0,0,0,.6);
    border: 3px solid var(--steel);
  }
  .slide {
    position: absolute; inset: 0;
    opacity: 0; transition: opacity .9s ease;
  }
  .slide.active { opacity: 1; z-index: 1; }
  .slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .slide-title {
    position: absolute; left: 0; right: 0; bottom: 0;
    padding: 50px 24px 22px;
    background: linear-gradient(to top, rgba(0,0,0,.85), rgba(0,0,0,0));
    font-family: 'Oswald', sans-serif; text-transform: uppercase;
    font-size: clamp(1rem, 3vw, 1.6rem); letter-spacing: 1px;
  }
  .slide-title::before {
    content: ''; display: block; width: 48px; height: 4px;
    background: var(--orange); margin-bottom: 8px;
  }
  .nav-btn {
    position: absolute; top: 50%; transform: translateY(-50%); z-index: 2;
    width: 46px; height: 46px; border-radius: 50%; border: none; cursor: pointer;
    background: rgba(18,18,18,.65); color: #fff; font-size: 1.4rem;
    transition: background .2s;
  }
  .nav-btn:hover { background: var(--orange); }
  .prev { left: 14px; } .next { right: 14px; }
  .dots {
    position: absolute; bottom: 14px; right: 18px; z-index: 2;
    display: flex; gap: 8px;
  }
  .dot {
    width: 11px; height: 11px; border-radius: 50%; border: none; cursor: pointer;
    background: rgba(255,255,255,.45);
  }
  .dot.active { background: var(--orange); }
  .empty-msg {
    display: grid; place-items: center; height: 100%;
    color: var(--muted); padding: 20px; text-align: center;
  }

  /* ---------- Sections ---------- */
  section { max-width: 1100px; margin: 0 auto; padding: 56px 16px; }
  section h2 { font-size: 2rem; margin-bottom: 8px; }
  section h2::after {
    content: ''; display: block; width: 60px; height: 4px; background: var(--orange); margin-top: 8px;
  }
  .lead { color: var(--muted); max-width: 720px; margin-top: 14px; }
  .cta { margin-top: 26px; }
  .btn {
    display: inline-block; padding: 12px 26px; border-radius: 6px;
    background: var(--orange); color: #fff; text-decoration: none; font-size: 1.1rem;
    transition: background .2s;
  }
  .btn:hover { background: var(--orange-dark); }

  .services {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 12px; margin-top: 28px; list-style: none;
  }
  .services li {
    background: var(--charcoal); border-left: 4px solid var(--orange);
    padding: 14px 16px; border-radius: 6px;
  }
  .banner {
    background: var(--orange); text-align: center; padding: 18px 16px;
    font-family: 'Oswald', sans-serif; font-size: clamp(1.2rem, 4vw, 1.8rem); text-transform: uppercase;
  }
  .why { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 28px; }
  .why div { background: var(--charcoal); padding: 22px; border-radius: 10px; border-top: 4px solid var(--orange); }
  .why h3 { color: var(--orange); margin-bottom: 6px; }

  .contacts { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 28px; }
  .contact-card { background: var(--charcoal); padding: 20px; border-radius: 10px; text-align: center; }
  .contact-card .role { color: var(--muted); font-size: .85rem; }
  .contact-card .phone { display: block; font-family: 'Oswald', sans-serif; font-size: 1.5rem; margin: 6px 0 12px; text-decoration: none; }
  .contact-card .actions { display: flex; gap: 8px; justify-content: center; }
  .contact-card .actions a { font-size: .9rem; padding: 8px 14px; }
  .wa { background: #25d366 !important; }

  footer {
    background: var(--charcoal); border-top: 4px solid var(--orange);
    text-align: center; padding: 28px 16px; color: var(--muted); font-size: .9rem;
  }
  footer strong { display: block; color: var(--text); font-family: 'Oswald', sans-serif; font-size: 1.3rem; text-transform: uppercase; margin-bottom: 6px; }
</style>
</head>
<body>

<header>
  <!-- LOGO: replace logo.png in the same folder as this file -->
  <div class="logo-frame">
    <img src="<?= e($logoFile) ?>" alt="48 Construction logo">
  </div>

  <h1 class="tagline">Building Trust,<br><span>One Project at a Time</span></h1>
  <div class="badge"><strong>CIPC Registered</strong> &middot; Reg No: K2026956174 &middot; Available nationwide</div>

  <!-- SLIDESHOW: every image in the /slideshow folder is shown automatically -->
  <div class="slideshow" id="slideshow">
    <?php if (empty($slides)): ?>
      <div class="empty-msg">Add images to the "<?= e($slideshowDir) ?>" folder to show them here.</div>
    <?php else: ?>
      <?php foreach ($slides as $i => $s): ?>
        <div class="slide<?= $i === 0 ? ' active' : '' ?>">
          <img src="<?= e($s['src']) ?>" alt="<?= e($s['title']) ?>" <?= $i > 0 ? 'loading="lazy"' : '' ?>>
          <div class="slide-title"><?= e($s['title']) ?></div>
        </div>
      <?php endforeach; ?>
      <?php if (count($slides) > 1): ?>
        <button class="nav-btn prev" aria-label="Previous image">&#10094;</button>
        <button class="nav-btn next" aria-label="Next image">&#10095;</button>
        <div class="dots">
          <?php foreach ($slides as $i => $s): ?>
            <button class="dot<?= $i === 0 ? ' active' : '' ?>" aria-label="Go to image <?= $i + 1 ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</header>

<section>
  <h2>Quality You Can Trust</h2>
  <p class="lead">Quality workmanship and honest service are the foundation of every successful project. From small repairs to complete construction projects, we deliver professional service, attention to detail and outstanding results.</p>
  <div class="cta"><a class="btn" href="#contact">Call for a Quotation</a></div>
</section>

<div class="banner">Excellence in Every Detail</div>

<section id="services">
  <h2>Our Services</h2>
  <ul class="services">
    <li>Building and Construction</li>
    <li>Plumbing Services</li>
    <li>Electrical Installations and Repairs</li>
    <li>Plastering and Skimming</li>
    <li>Floor and Wall Tiling</li>
    <li>Roofing and Roof Repairs</li>
    <li>Painting and Waterproofing</li>
    <li>Ceiling Installation and Repairs</li>
    <li>Drywall Partitioning</li>
    <li>Paving and Driveways</li>
    <li>Bricklaying</li>
    <li>Concrete Works</li>
    <li>Retaining Walls</li>
    <li>Kitchen and Bathroom Renovations</li>
    <li>Boundary Walls and Fencing</li>
    <li>Carpentry and Joinery</li>
    <li>General Property Maintenance and Repairs</li>
  </ul>
</section>

<section>
  <h2>Built on Trust</h2>
  <p class="lead">Open communication. Reliable service. Fair pricing. Quality workmanship from start to finish.</p>
  <div class="why">
    <div><h3>CIPC Registered</h3><p>A fully registered business you can rely on.</p></div>
    <div><h3>Reliable Service</h3><p>We show up, communicate clearly and finish the job.</p></div>
    <div><h3>Competitive Pricing</h3><p>Outstanding value without cutting corners.</p></div>
  </div>
  <p class="lead" style="margin-top:28px"><strong style="color:var(--orange)">Our Mission:</strong> To build lasting relationships through integrity, professionalism and exceptional service, ensuring every customer is completely satisfied with the final result.</p>
</section>

<section id="contact">
  <h2>Call for a Quotation</h2>
  <div class="contacts">
    <div class="contact-card">
      <div class="role">AJ (Primary)</div>
      <a class="phone" href="tel:+27693472061">069 347 2061</a>
      <div class="actions"><a class="btn" href="tel:+27693472061">Call</a><a class="btn wa" href="https://wa.me/27693472061">WhatsApp</a></div>
    </div>
    <div class="contact-card">
      <div class="role">Lucky (Secondary)</div>
      <a class="phone" href="tel:+27789482758">078 948 2758</a>
      <div class="actions"><a class="btn" href="tel:+27789482758">Call</a><a class="btn wa" href="https://wa.me/27789482758">WhatsApp</a></div>
    </div>
    <div class="contact-card">
      <div class="role">AMEN (Secondary)</div>
      <a class="phone" href="tel:+27765456327">076 545 6327</a>
      <div class="actions"><a class="btn" href="tel:+27765456327">Call</a><a class="btn wa" href="https://wa.me/27765456327">WhatsApp</a></div>
    </div>
    <div class="contact-card">
      <div class="role">Mabhudi (Third)</div>
      <a class="phone" href="tel:+27843308866">084 330 8866</a>
      <div class="actions"><a class="btn" href="tel:+27843308866">Call</a><a class="btn wa" href="https://wa.me/27843308866">WhatsApp</a></div>
    </div>
  </div>
</section>

<footer>
  <strong>Outstanding value. Quality you can trust.</strong>
  48 Construction &middot; CIPC Reg No: K2026956174 &middot; Available nationwide<br>
  &copy; <?= date('Y') ?> 48 Construction
</footer>

<script>
(function () {
  var root = document.getElementById('slideshow');
  var slides = root.querySelectorAll('.slide');
  if (slides.length < 2) return;
  var dots = root.querySelectorAll('.dot');
  var current = 0, delay = <?= (int)$slideSeconds ?> * 1000, timer;

  function show(n) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (n + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }
  function start() { stop(); timer = setInterval(function () { show(current + 1); }, delay); }
  function stop() { clearInterval(timer); }

  root.querySelector('.next').onclick = function () { show(current + 1); start(); };
  root.querySelector('.prev').onclick = function () { show(current - 1); start(); };
  dots.forEach(function (d, i) { d.onclick = function () { show(i); start(); }; });

  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', start);

  // swipe on phones
  var x0 = null;
  root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  root.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 40) { show(current + (dx < 0 ? 1 : -1)); start(); }
    x0 = null;
  });

  start();
})();
</script>
</body>
</html>
