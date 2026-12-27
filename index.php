<?php
$delayFile = __DIR__ . '/RESPONSE_DELAY';
$delay = is_file($delayFile) ? (int) trim(file_get_contents($delayFile)) : 0;
$delay = max(0, min(5, $delay));

if ($delay > 0) {
    sleep($delay);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Click2Dine</title>
    <link rel="stylesheet" href="admin_style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <link rel="stylesheet" href="rest.css" />
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="logo">
        <img class="logo-icon" src="x.jpg" alt="logo" />
        <!-- <div class="logo"> <img class="logo-icon" src="Logo.png" alt="logo" /> -->
        <span style="color: #bfa76a; font-weight: 700; margin-left: 8px"
          >Click2</span
        >
        <span style="color: #fff; font-weight: 400; margin-left: 6px"
          >Dine</span
        >
      </div>
      <nav>
        <ul>
          <li><a href="#" class="nav-link active" data-page="home">Home</a></li>
          <li><a href="restaurants.html">Restaurants</a></li>
          <li>
            <a href="aboutus.html" class="nav-link" data-page="aboutus"
              >About Us</a
            >
          </li>
          <li>
            <a href="cart.html" class="nav-link" data-page="cart">Cart</a>
          </li>
        </ul>
      </nav>
      <div class="nav-actions">
        <button class="nav-btn" id="open-signup">Sign Up</button>
        <button class="nav-btn" id="open-login">Login</button>
      </div>
    </nav>
    <!-- Home Page -->
    <section id="home" class="page active">
      <div class="hero">
        <div class="hero-content">
          <div class="hero-title">World's Most Advanced Digital Menu</div>
          <div class="hero-desc">
            Elevate your restaurant experience with a beautiful, interactive,
            and easy-to-manage digital menu system.
          </div>
        </div>
        <div
          style="
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 32px;
          "
        >
          <div
            style="
              position: relative;
              width: 220px;
              height: 440px;
              border-radius: 32px;
              box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
              background: #111;
              overflow: hidden;
              border: 6px solid #222;
            "
          >
            <img
              src="https://template.canva.com/EAFwRADHMsM/1/0/259w-xryLa6F3TTo.jpg"
              alt="Menu Wallpaper"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 26px;
              "
            />
            <div
              style="
                position: absolute;
                top: 10px;
                left: 50%;
                transform: translateX(-50%);
                width: 60px;
                height: 8px;
                background: #333;
                border-radius: 4px;
                z-index: 2;
              "
            ></div>
          </div>
        </div>
      </div>
    </section>
    <!-- Restaurants Page -->
    <section id="restaurants" class="page">
      <h1 style="color: #bfa76a">Explore Our Partner Restaurants</h1>
      <p style="color: #e0e0e0">
        Discover the best dining experiences in town.
      </p>
    </section>
    <!-- My Orders Page -->
    <section id="orders" class="page">
      <h1 style="color: #bfa76a">My Orders</h1>
      <p style="color: #e0e0e0">Track your latest orders and order history.</p>
    </section>
    <!-- About us Page -->
    <section id="aboutus" class="page">
      <h1 style="color: #bfa76a">About Us</h1>
      <p style="color: #e0e0e0">
        We provide menu design, analytics, and digital solutions for
        restaurants.
      </p>
    </section>
    <!-- Sign Up Modal -->
    <div
      id="signup-modal"
      style="
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        align-items: center;
        justify-content: center;
      "
    >
      <div
        style="
          background: #fff;
          color: #232323;
          border-radius: 16px;
          padding: 32px 24px;
          min-width: 320px;
          max-width: 90vw;
          box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
          position: relative;
        "
      >
        <button
          id="close-signup"
          style="
            position: absolute;
            top: 12px;
            right: 16px;
            background: none;
            border: none;
            font-size: 1.5em;
            color: #888;
            cursor: pointer;
          "
        >
          &times;
        </button>
        <h2 style="margin-top: 0; color: #bfa76a; text-align: center">
          Sign Up
        </h2>
        <form
          style="
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 16px;
          "
        >
          <input
            type="text"
            placeholder="Full Name"
            required
            style="
              padding: 10px;
              border-radius: 6px;
              border: 1px solid #ccc;
              font-size: 1em;
            "
          />
          <input
            type="email"
            placeholder="Email"
            required
            style="
              padding: 10px;
              border-radius: 6px;
              border: 1px solid #ccc;
              font-size: 1em;
            "
          />
          <input
            type="password"
            placeholder="Password"
            required
            style="
              padding: 10px;
              border-radius: 6px;
              border: 1px solid #ccc;
              font-size: 1em;
            "
          />
          <button
            type="submit"
            style="
              background: #bfa76a;
              color: #232323;
              border: none;
              border-radius: 6px;
              padding: 10px;
              font-size: 1.1em;
              font-weight: 600;
              cursor: pointer;
            "
          >
            Create Account
          </button>
        </form>
      </div>
    </div>
    <!-- Login Modal -->
    <div
      id="login-modal"
      style="
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        align-items: center;
        justify-content: center;
      "
    >
      <div
        style="
          background: #fff;
          color: #232323;
          border-radius: 16px;
          padding: 32px 24px;
          min-width: 320px;
          max-width: 90vw;
          box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
          position: relative;
        "
      >
        <button
          id="close-login"
          style="
            position: absolute;
            top: 12px;
            right: 16px;
            background: none;
            border: none;
            font-size: 1.5em;
            color: #888;
            cursor: pointer;
          "
        >
          &times;
        </button>
        <h2 style="margin-top: 0; color: #bfa76a; text-align: center">Login</h2>
        <form
          style="
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 16px;
          "
        >
          <input
            type="email"
            placeholder="Email"
            required
            style="
              padding: 10px;
              border-radius: 6px;
              border: 1px solid #ccc;
              font-size: 1em;
            "
          />
          <input
            type="password"
            placeholder="Password"
            required
            style="
              padding: 10px;
              border-radius: 6px;
              border: 1px solid #ccc;
              font-size: 1em;
            "
          />
          <button
            type="submit"
            style="
              background: #bfa76a;
              color: #232323;
              border: none;
              border-radius: 6px;
              padding: 10px;
              font-size: 1.1em;
              font-weight: 600;
              cursor: pointer;
            "
          >
            Login
          </button>
        </form>
      </div>
    </div>

    <!-- ---------------------- NEW RESPONSIVE FEATURES SECTION ---------------------- -->
    <section style="padding: 60px 5vw; text-align: center">
      <h2 style="color: #bfa76a; font-size: 2.2em; margin-bottom: 10px">
        Why Choose Click2Dine?
      </h2>
      <p style="color: #e0e0e0; font-size: 1.1em; margin-bottom: 40px">
        Smart, fast, and beautifully designed digital restaurant solutions.
      </p>

      <div class="features-grid">
        <div class="feature-card fade-up">
          <i class="fa-solid fa-utensils fa-2x" style="color: #bfa76a"></i>
          <h3>Digital Menu</h3>
          <p>Interactive, modern, and mobile-optimized menus.</p>
        </div>

        <div class="feature-card fade-up" style="animation-delay: 0.2s">
          <i class="fa-solid fa-chart-line fa-2x" style="color: #bfa76a"></i>
          <h3>Analytics</h3>
          <p>Track customer behavior and boost your sales.</p>
        </div>

        <div class="feature-card fade-up" style="animation-delay: 0.4s">
          <i class="fa-solid fa-bolt fa-2x" style="color: #bfa76a"></i>
          <h3>Fast & Reliable</h3>
          <p>Smooth experience with no loading delays.</p>
        </div>
      </div>
    </section>

    <!--------------------------------- Sliding Panel: Top 3 Restaurants ------------------------------>
    <section class="top-restaurants-section same-bg">
      <h2 class="trs-heading">Restaurants</h2>

      <div class="restaurant-grid">
      <div class="restaurant-card" onclick="window.location.href='bistro.html'">
        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5" alt="Golden Bistro">
        <h3>Golden Bistro</h3>
        <p>Classic comfort food with a modern twist</p>
      </div>

      <div class="restaurant-card" onclick="window.location.href='italian.html'">
        <img src="https://media.istockphoto.com/id/453203585/photo/outdoor-trattoria-in-a-quiant-village-in-tuscany-italy.jpg?s=612x612&w=0&k=20&c=4Y5_sHnLp0GJFD0WhPlcqbYz7WJxs5khK5EKCw9IN8o=" alt="La Tavola Italiana">
        <h3>La Tavola Italiana</h3>
        <p>Authentic Italian dishes made with love</p>
      </div>

      <div class="restaurant-card" onclick="window.location.href='grill.html'">
        <img src="https://images.squarespace-cdn.com/content/v1/6145c5dd1b07682a1e08e195/40c9e919-d17c-429d-af3e-1ad3abe281aa/bbq-places-in-singapore-tajimaya-yakiniku-buffet-singapore.jpg" alt="Urban Grill House">
        <h3>Urban Grill House</h3>
        <p>Premium BBQ and grilled delicacies</p>
      </div>
    </div>
           
     <div class="explore-more-container">
  <button class="explore-more-btn" onclick="window.location.href='restaurants.html'">
    Explore More Restaurants
  </button>
</div>

     <!-- ------------------------------ NEW FOOTER ------------------------------ -->
    <footer>
      <div class="footer-grid">

        <div>
          <h3>Click2Dine</h3>
          <p>Pakistan’s most advanced digital restaurant menu system.</p>
        </div>

        <div>
          <h3>Quick Links</h3>
          <a href="#">Home</a>
          <a href="restaurants.html">Restaurants</a>
          <a href="aboutus.html">About Us</a>
          <a href="cart.html">Cart</a>
        </div>

        <div>
          <h3>Contact</h3>
          <a>Email: support@click2dine.com</a>
          <a>Phone: +92 300 0000000</a>
          <a>Location: Islamabad, Pakistan</a>
        </div>

      </div>

      <div class="footer-bottom">
        © 2025 Click2Dine — All Rights Reserved.
      </div>
    </footer>

    <script src="js/api-handler.js"></script>
    <script src="js/auth-integration.js"></script>
    <!-- ------------------------------ JS ------------------------------ -->
    <script>
      // Navbar Page Switching: only intercept clicks for in-page sections
      document.querySelectorAll(".nav-link").forEach((link) => {
        link.addEventListener("click", function (e) {
          const targetPage = this.dataset.page;
          const targetEl = targetPage
            ? document.getElementById(targetPage)
            : null;
          // If this link maps to an in-page section that exists, handle it here
          if (targetEl) {
            e.preventDefault();
            document
              .querySelectorAll(".nav-link")
              .forEach((a) => a.classList.remove("active"));
            document
              .querySelectorAll(".page")
              .forEach((p) => p.classList.remove("active"));
            this.classList.add("active");
            targetEl.classList.add("active");
          }
          // Otherwise allow the link to navigate normally (e.g., cart.html, aboutus.html)
        });
      });

      // Modal open/close logic
      document.getElementById("open-signup").onclick = () => {
        document.getElementById("signup-modal").style.display = "flex";
      };
      document.getElementById("close-signup").onclick = () => {
        document.getElementById("signup-modal").style.display = "none";
      };
      document.getElementById("signup-modal").onclick = (e) => {
        if (e.target === e.currentTarget)
          e.currentTarget.style.display = "none";
      };

      document.getElementById("open-login").onclick = () => {
        document.getElementById("login-modal").style.display = "flex";
      };
      document.getElementById("close-login").onclick = () => {
        document.getElementById("login-modal").style.display = "none";
      };
      document.getElementById("login-modal").onclick = (e) => {
        if (e.target === e.currentTarget)
          e.currentTarget.style.display = "none";
      };
    </script>
  </body>
</html>

<!--  -->