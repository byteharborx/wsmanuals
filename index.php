<?php
// Car Maintenance Schedule Calculator
// Calculates upcoming service milestones based on current mileage and driving type.

$currentMileage = 0;
$severeDriving = false;
$results = [];
$showResults = false;

$intervals = [
    'Oil and Filter Change'      => ['normal' => 7500,  'severe' => 3000],
    'Tire Rotation'               => ['normal' => 7500,  'severe' => 5000],
    'Cabin Air Filter'            => ['normal' => 20000, 'severe' => 15000],
    'Engine Air Filter'           => ['normal' => 20000, 'severe' => 15000],
    'Brake Fluid Flush'           => ['normal' => 30000, 'severe' => 25000],
    'Brake Pad Inspection'        => ['normal' => 20000, 'severe' => 12000],
    'Transmission Fluid'          => ['normal' => 60000, 'severe' => 45000],
    'Spark Plugs'                 => ['normal' => 90000, 'severe' => 60000],
    'Coolant Flush'               => ['normal' => 50000, 'severe' => 40000],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentMileage = isset($_POST['mileage']) ? max(0, (int) $_POST['mileage']) : 0;
    $severeDriving = isset($_POST['severe']) && $_POST['severe'] === '1';
    $showResults = true;

    foreach ($intervals as $service => $spec) {
        $interval = $severeDriving ? $spec['severe'] : $spec['normal'];
        $milesSinceLikelyService = $currentMileage % $interval;
        $milesUntilNext = $interval - $milesSinceLikelyService;
        $nextMileage = $currentMileage + $milesUntilNext;

        $results[] = [
            'service' => $service,
            'interval' => $interval,
            'due_in' => $milesUntilNext,
            'next_at' => $nextMileage,
            'urgent' => $milesUntilNext <= 1000,
        ];
    }

    usort($results, fn($a, $b) => $a['due_in'] <=> $b['due_in']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Car Maintenance Schedule Calculator | Get Your Service Timeline</title>
<meta name="title" content="Car Maintenance Schedule Calculator | Get Your Service Timeline">
<meta name="description" content="Enter your current mileage to calculate when your next oil change, tire rotation, brake fluid flush, and other key services are due, based on normal or severe driving.">
<meta name="keywords" content="car maintenance schedule calculator, service interval calculator, oil change mileage, when to rotate tires, vehicle maintenance timeline">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
<link rel="canonical" href="https://workshopmanuals.herokuapp.com/">

<meta property="og:type" content="website">
<meta property="og:url" content="https://workshopmanuals.herokuapp.com/">
<meta property="og:title" content="Car Maintenance Schedule Calculator">
<meta property="og:description" content="Enter your mileage and get a full breakdown of when every major service is actually due, adjusted for normal or severe driving.">
<meta property="og:image" content="https://workshopmanuals.us.com/wp-content/uploads/2026/06/Screenshot-2026-06-09-at-12.04.01-AM.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:site_name" content="Service Interval Tool">
<meta property="og:locale" content="en_US">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Car Maintenance Schedule Calculator">
<meta name="twitter:description" content="Enter your mileage and get a full breakdown of when every major service is due.">
<meta name="twitter:image" content="https://workshopmanuals.us.com/wp-content/uploads/2026/06/Screenshot-2026-06-09-at-12.04.01-AM.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Car Maintenance Schedule Calculator",
  "applicationCategory": "UtilityApplication",
  "operatingSystem": "Any",
  "description": "A calculator that estimates upcoming vehicle maintenance milestones based on current mileage and driving conditions.",
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What counts as severe driving?",
      "acceptedAnswer": { "@type": "Answer", "text": "Frequent short trips, towing, heavy idling, dusty or extreme temperature conditions, and stop and go traffic all count as severe driving and shorten most service intervals." }
    },
    {
      "@type": "Question",
      "name": "Are these intervals the same for every vehicle?",
      "acceptedAnswer": { "@type": "Answer", "text": "No. These are general industry intervals used as a starting estimate. Your owner's manual or factory service manual lists the exact intervals your manufacturer specifies for your specific engine and model." }
    },
    {
      "@type": "Question",
      "name": "Should I go by mileage or by time?",
      "acceptedAnswer": { "@type": "Answer", "text": "Both. Fluids and rubber components degrade with age even if the vehicle is driven very little, which is why most manufacturer schedules list a mileage figure and a time figure and recommend whichever comes first." }
    }
  ]
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
  :root {
    --bg: #F4F6F5;
    --panel: #FFFFFF;
    --line: #DDE3E0;
    --ink: #14201C;
    --ink-dim: #5C6B65;
    --lime: #7ED957;
    --lime-dim: #5FB53B;
    --slate: #26332E;
    --amber: #F2A03D;
    --red: #D64545;
    --radius: 12px;
  }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body {
    margin: 0;
    background: var(--bg);
    color: var(--ink);
    font-family: 'Space Grotesk', sans-serif;
    line-height: 1.65;
  }
  h1, h2 { font-weight: 700; margin: 0; line-height: 1.15; }
  .mono { font-family: 'JetBrains Mono', monospace; }
  a { color: var(--lime-dim); }
  .wrap { max-width: 920px; margin: 0 auto; padding: 0 24px; }

  header.site {
    position: sticky; top: 0; z-index: 50;
    background: rgba(244,246,245,0.94);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid var(--line);
  }
  .nav { display: flex; align-items: center; justify-content: space-between; padding: 16px 24px; max-width: 920px; margin: 0 auto; }
  .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 1.05rem; color: var(--ink); text-decoration: none; }
  .brand .mark { width: 10px; height: 10px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 8px var(--lime); }
  .nav-cta { background: var(--slate); color: #fff; padding: 10px 18px; border-radius: 6px; font-weight: 600; font-size: 0.88rem; text-decoration: none; }
  .nav-cta:hover { background: #1a2420; }

  .hero { padding: 56px 0 40px; }
  .eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; color: var(--lime-dim);
    background: rgba(126,217,87,0.12); border: 1px solid rgba(126,217,87,0.35);
    padding: 5px 12px; border-radius: 999px; margin-bottom: 20px;
  }
  .hero h1 { font-size: clamp(2rem, 4.8vw, 3rem); max-width: 18ch; }
  .hero-sub { color: var(--ink-dim); font-size: 1.08rem; max-width: 58ch; margin-top: 16px; }

  .calc-panel {
    background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius);
    padding: 30px; margin-top: 36px;
  }
  .calc-row { display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; }
  .field { flex: 1; min-width: 200px; }
  .field label { display: block; font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink-dim); margin-bottom: 8px; }
  .field input[type="number"] {
    width: 100%; padding: 13px 14px; border: 1px solid var(--line); border-radius: 8px;
    font-family: 'JetBrains Mono', monospace; font-size: 1.1rem; color: var(--ink); background: var(--bg);
  }
  .toggle-group { display: flex; gap: 10px; }
  .toggle-option {
    flex: 1; text-align: center; padding: 13px 10px; border: 1px solid var(--line); border-radius: 8px;
    cursor: pointer; font-size: 0.88rem; font-weight: 600; background: var(--bg); color: var(--ink-dim);
  }
  input[type="radio"] { display: none; }
  input[type="radio"]:checked + .toggle-option { background: var(--slate); color: #fff; border-color: var(--slate); }
  .btn-calc {
    background: var(--lime); color: #0F1A14; border: none; padding: 14px 28px; border-radius: 8px;
    font-weight: 700; font-size: 0.98rem; cursor: pointer; font-family: 'Space Grotesk', sans-serif;
  }
  .btn-calc:hover { background: var(--lime-dim); }

  .results { margin-top: 30px; }
  .result-row {
    display: flex; justify-content: space-between; align-items: center; gap: 16px;
    padding: 16px 18px; border: 1px solid var(--line); border-radius: 10px; margin-bottom: 10px; background: var(--bg);
  }
  .result-row.urgent { border-color: var(--red); background: #FCEEEE; }
  .result-service { font-weight: 600; font-size: 0.98rem; }
  .result-meta { font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; color: var(--ink-dim); }
  .result-badge { font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; font-weight: 700; padding: 6px 12px; border-radius: 999px; background: var(--lime); color: #0F1A14; white-space: nowrap; }
  .result-badge.urgent { background: var(--red); color: #fff; }

  section.content { padding: 48px 0; border-top: 1px solid var(--line); }
  section.content h2 { font-size: 1.7rem; margin-bottom: 18px; }
  section.content p { color: var(--ink-dim); font-size: 1.02rem; margin: 0 0 16px; }
  section.content p strong { color: var(--ink); }

  .interval-table { width: 100%; border-collapse: collapse; margin: 22px 0; background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden; }
  .interval-table th, .interval-table td { text-align: left; padding: 13px 16px; border-bottom: 1px solid var(--line); font-size: 0.92rem; }
  .interval-table th { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink-dim); background: var(--bg); }
  .interval-table tr:last-child td { border-bottom: none; }

  .callout { background: #FFF6E9; border: 1px solid rgba(242,160,61,0.4); border-radius: var(--radius); padding: 22px 26px; margin: 26px 0; }
  .callout p { color: var(--ink); margin: 0; }
  .callout .callout-label { font-family: 'JetBrains Mono', monospace; font-size: 0.73rem; color: var(--amber); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 10px; display: block; font-weight: 700; }

  .faq-item { border-top: 1px solid var(--line); padding: 20px 0; }
  .faq-item:last-child { border-bottom: 1px solid var(--line); }
  .faq-item h3 { font-size: 1.02rem; margin-bottom: 8px; }
  .faq-item p { margin: 0; color: var(--ink-dim); }

  .cta-panel { background: var(--slate); border-radius: 14px; padding: 40px; text-align: center; margin: 12px 0; color: #fff; }
  .cta-panel h2 { font-size: 1.6rem; margin-bottom: 12px; color: #fff; }
  .cta-panel p { color: #C7D2CC; max-width: 48ch; margin: 0 auto 26px; }
  .btn-lime { background: var(--lime); color: #0F1A14; padding: 13px 26px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.95rem; }
  .btn-lime:hover { background: var(--lime-dim); }

  footer.site { background: var(--panel); padding: 40px 0 24px; border-top: 1px solid var(--line); }
  .footer-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 0.85rem; color: var(--ink-dim); }

  @media (max-width: 640px) {
    .calc-row { flex-direction: column; align-items: stretch; }
    .result-row { flex-direction: column; align-items: flex-start; gap: 8px; }
  }
  @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
  :focus-visible { outline: 2px solid var(--lime-dim); outline-offset: 2px; }
</style>
</head>
<body>

<header class="site">
  <nav class="nav">
    <a href="#top" class="brand"><span class="mark"></span>SERVICE TIMELINE</a>
    <a class="nav-cta" href="https://workshopmanuals.us.com/" target="_blank" rel="noopener">Explore Repair Manuals</a>
  </nav>
</header>

<main id="top">
  <section class="hero">
    <div class="wrap">
      <span class="eyebrow">● INTERACTIVE TOOL</span>
      <h1>Car Maintenance Schedule Calculator</h1>
      <p class="hero-sub">Enter your current mileage and driving style, and this tool works out exactly how many miles remain before each major service is due. No account, no app download.</p>

      <div class="calc-panel">
        <form method="POST" action="#top">
          <div class="calc-row">
            <div class="field">
              <label for="mileage">Current Odometer Mileage</label>
              <input type="number" id="mileage" name="mileage" min="0" step="1" placeholder="e.g. 42500" required value="<?php echo $currentMileage > 0 ? htmlspecialchars($currentMileage) : ''; ?>">
            </div>
            <div class="field">
              <label>Driving Type</label>
              <div class="toggle-group">
                <label>
                  <input type="radio" name="severe" value="0" <?php echo !$severeDriving ? 'checked' : ''; ?>>
                  <span class="toggle-option">Normal</span>
                </label>
                <label>
                  <input type="radio" name="severe" value="1" <?php echo $severeDriving ? 'checked' : ''; ?>>
                  <span class="toggle-option">Severe / Towing</span>
                </label>
              </div>
            </div>
          </div>
          <div style="margin-top:20px;">
            <button type="submit" class="btn-calc">Calculate My Schedule</button>
          </div>
        </form>

        <?php if ($showResults): ?>
        <div class="results">
          <?php foreach ($results as $r): ?>
          <div class="result-row <?php echo $r['urgent'] ? 'urgent' : ''; ?>">
            <div>
              <div class="result-service"><?php echo htmlspecialchars($r['service']); ?></div>
              <div class="result-meta">Every <?php echo number_format($r['interval']); ?> mi · next due at <?php echo number_format($r['next_at']); ?> mi</div>
            </div>
            <div class="result-badge <?php echo $r['urgent'] ? 'urgent' : ''; ?>">
              <?php echo $r['due_in'] <= 0 ? 'Due now' : number_format($r['due_in']) . ' mi left'; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="wrap">
      <p><strong>Workshop Manuals</strong> built this calculator around industry-standard service intervals, since most drivers only think about maintenance the moment a warning light comes on rather than tracking it proactively. The numbers above are general benchmarks pulled from widely used industry intervals, and they get you close, but your owner's manual or factory service manual is the final word for your specific engine and trim.</p>
      <p>Two driving profiles change almost every interval on this list. Normal driving assumes mostly highway or steady daily commuting. Severe driving covers frequent short trips, towing, heavy idling in traffic, dusty or extreme temperature conditions, and stop and go city driving, and it shortens nearly every interval shown here, sometimes by half.</p>
    </div>
  </section>

  <section class="content">
    <div class="wrap">
      <h2>The Intervals Behind This Calculator</h2>
      <p>These are the same benchmark figures the calculator uses, shown side by side so you can see how much driving style actually changes the numbers.</p>
      <table class="interval-table">
        <thead><tr><th>Service</th><th>Normal Driving</th><th>Severe Driving</th></tr></thead>
        <tbody>
          <tr><td>Oil and Filter Change</td><td>7,500 mi</td><td>3,000 mi</td></tr>
          <tr><td>Tire Rotation</td><td>7,500 mi</td><td>5,000 mi</td></tr>
          <tr><td>Cabin &amp; Engine Air Filter</td><td>20,000 mi</td><td>15,000 mi</td></tr>
          <tr><td>Brake Fluid Flush</td><td>30,000 mi</td><td>25,000 mi</td></tr>
          <tr><td>Brake Pad Inspection</td><td>20,000 mi</td><td>12,000 mi</td></tr>
          <tr><td>Transmission Fluid</td><td>60,000 mi</td><td>45,000 mi</td></tr>
          <tr><td>Spark Plugs</td><td>90,000 mi</td><td>60,000 mi</td></tr>
          <tr><td>Coolant Flush</td><td>50,000 mi</td><td>40,000 mi</td></tr>
        </tbody>
      </table>

      <div class="callout">
        <span class="callout-label">Time matters too</span>
        <p>Fluids and rubber components degrade with age even on a car that barely leaves the driveway. Brake fluid absorbs moisture over time regardless of mileage, and most manufacturers pair every mileage figure with a time figure, recommending whichever comes first. A car driven 4,000 miles a year still needs a brake fluid flush around the two-year mark.</p>
      </div>

      <p>Independent consumer research groups such as <a href="https://www.consumerreports.org/" target="_blank" rel="noopener">Consumer Reports</a> have long pointed out that sticking to manufacturer-recommended intervals, rather than the more aggressive schedules some shops suggest, is usually the more cost-effective approach for most drivers under normal conditions.</p>
    </div>
  </section>

  <section class="content">
    <div class="wrap">
      <div class="cta-panel">
        <h2>Want the Exact Intervals for Your Vehicle</h2>
        <p>General benchmarks get you close. Your factory manual has the exact intervals your manufacturer engineered for your specific engine, including SUVs and crossovers with their own maintenance quirks.</p>
        <a class="btn-lime" href="https://workshopmanuals.us.com/product-category/suvs" target="_blank" rel="noopener">See SUV Manuals Available</a>
      </div>
    </div>
  </section>

  <section class="content" id="faq" style="border-top: 1px solid var(--line);">
    <div class="wrap">
      <h2>Frequently Asked Questions</h2>
      <div class="faq-item"><h3>What counts as severe driving?</h3><p>Frequent short trips, towing, heavy idling, dusty or extreme temperature conditions, and stop and go traffic all count as severe driving and shorten most service intervals.</p></div>
      <div class="faq-item"><h3>Are these intervals the same for every vehicle?</h3><p>No. These are general industry intervals used as a starting estimate. Your owner's manual or factory service manual lists the exact intervals your manufacturer specifies for your specific engine and model.</p></div>
      <div class="faq-item"><h3>Should I go by mileage or by time?</h3><p>Both. Fluids and rubber components degrade with age even if the vehicle is driven very little, which is why most manufacturer schedules list a mileage figure and a time figure and recommend whichever comes first.</p></div>
    </div>
  </section>
</main>

<footer class="site">
  <div class="wrap">
    <div class="footer-row">
      <span>Estimates only. Always confirm exact intervals against your vehicle's factory documentation.</span>
      <a href="https://workshopmanuals.us.com/" target="_blank" rel="noopener">workshopmanuals.us.com</a>
    </div>
  </div>
</footer>

</body>
</html>
