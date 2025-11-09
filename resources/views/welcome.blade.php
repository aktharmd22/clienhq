<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClientHQ – Organize, Track & Grow Smarter</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #06b6d4;
            --dark: #0b132b;
            --light: #f9fafb;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--light);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            padding: 1.2rem 0;
            background: transparent;
        }
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary);
        }

        .nav-link {
            color: #333;
            margin-right: 20px;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: var(--primary);
        }

        .btn-main {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-main:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 20px;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1px;
        }
        .hero p {
            max-width: 600px;
            margin: 15px auto 30px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Features */
        .features {
            padding: 100px 0;
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 35px 25px;
            text-align: left;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(79,70,229,0.2);
        }
        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 15px;
        }

        /* Pricing */
        .pricing {
            padding: 100px 0;
            background-color: #f4f6fb;
        }
        .price-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s;
        }
        .price-card.active {
            border: 2px solid var(--primary);
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(79,70,229,0.2);
        }
        .price-card h3 {
            font-weight: 700;
        }
        .price-card ul {
            list-style: none;
            padding: 0;
            margin: 25px 0;
            color: #444;
        }
        .price-card ul li {
            padding: 6px 0;
        }

        /* CTA */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .cta h2 {
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: #bbb;
            text-align: center;
            padding: 40px 0;
        }
        footer a {
            color: #fff;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 767px) {
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 1rem; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">ClientHQ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li><a class="nav-link" href="#features">Features</a></li>
        <li><a class="nav-link" href="#pricing">Pricing</a></li>
        <li><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
      <a href="{{ route('login') }}" class="btn btn-outline-primary ms-3">Login</a>
      <a href="{{ route('register') }}" class="btn-main ms-2">Get Started</a>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="container">
    <h1>Manage Clients. Track Results. <br> <span style="color:#FFD700;">Build Trust.</span></h1>
    <p>ClientHQ helps agencies, freelancers, and marketers organize client data, track services, and deliver reports – all in one dashboard.</p>
    <div class="mt-4">
      <a href="{{ route('register') }}" class="btn-main me-2">Start Free Trial</a>
      <a href="#" class="btn btn-light">Watch Demo</a>
    </div>
  </div>
</section>

<!-- Features -->
<section class="features" id="features">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Everything You Need to Manage Clients</h2>
      <p class="text-muted">Organize, track, and report every aspect of your client’s digital marketing work in one simple platform.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div>
          <h5>Client Management</h5>
          <p>Centralize client profiles, retainers, and service details with a clean, structured dashboard.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-graph-up"></i></div>
          <h5>Reports & Results</h5>
          <p>Create monthly performance reports, export PDFs, and keep a record of every result delivered.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
          <h5>Reminders & Tasks</h5>
          <p>Never miss a due date again. Get smart reminders for reports, follow-ups, and renewals.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-chat-dots"></i></div>
          <h5>Client Feedback</h5>
          <p>Collect, store, and analyze feedback to measure client satisfaction and improve retention.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-credit-card"></i></div>
          <h5>Billing & Renewals</h5>
          <p>Track payments, retainer renewals, and billing cycles with simple renewal reminders.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-diagram-3"></i></div>
          <h5>Team Organization</h5>
          <p>Assign clients, monitor progress, and track who’s responsible for each campaign.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Pricing -->
<section class="pricing" id="pricing">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Simple, Transparent Pricing</h2>
      <p class="text-muted">Choose the plan that fits your business — no hidden fees, no surprises.</p>
    </div>

    <div class="row justify-content-center g-4">
      <div class="col-md-4">
        <div class="price-card">
          <h3>Free</h3>
          <p class="text-muted">₹0 / month</p>
          <ul>
            <li>✔ Up to 3 Clients</li>
            <li>✔ Basic Reporting</li>
            <li>✔ Feedback Collection</li>
            <li>✔ Email Support</li>
          </ul>
          <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Get Started</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="price-card active">
          <h3>Pro</h3>
          <p class="text-muted">₹999 / month</p>
          <ul>
            <li>✔ 50 Clients</li>
            <li>✔ Full Features Access</li>
            <li>✔ Reports + Feedback</li>
            <li>✔ Renewal Reminders</li>
          </ul>
          <a href="{{ route('register') }}" class="btn-main w-100">Start Now</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="price-card">
          <h3>Enterprise</h3>
          <p class="text-muted">Custom</p>
          <ul>
            <li>✔ Unlimited Clients</li>
            <li>✔ Team Access</li>
            <li>✔ Custom Branding</li>
            <li>✔ Priority Support</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100">Contact Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta" id="contact">
  <div class="container">
    <h2>Ready to Streamline Your Client Management?</h2>
    <p class="mb-4">Join hundreds of freelancers and agencies already using ClientHQ to manage their clients smarter.</p>
    <a href="{{ route('register') }}" class="btn btn-light fw-bold">Start Free Trial</a>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>© 2025 ClientHQ. All rights reserved. | <a href="#">Privacy Policy</a></p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
