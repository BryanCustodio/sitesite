<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fastock Warehousing INC.</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brandOrange: '#f97316',
            brandRed: '#dc2626',
          }
        }
      }
    }
  </script>
  <style>
    html { scroll-behavior: smooth; }
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }
    .reveal.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-white text-gray-800">

  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="#home" class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brandOrange to-brandRed text-white flex items-center justify-center font-extrabold shadow-lg">
          F
        </div>
        <div>
          <h1 class="text-xl md:text-2xl font-extrabold text-orange-600 leading-none">FASTOCK</h1>
          <p class="text-xs text-red-600 font-semibold tracking-wide">Warehousing INC.</p>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
        <a href="#home" class="hover:text-orange-600 transition">Home</a>
        <a href="#about" class="hover:text-orange-600 transition">About</a>
        <a href="#services" class="hover:text-orange-600 transition">Services</a>
        <a href="#gallery" class="hover:text-orange-600 transition">Gallery</a>
        <a href="#partners" class="hover:text-orange-600 transition">Partners</a>
        <a href="#contact" class="hover:text-orange-600 transition">Contact</a>
      </nav>

      <div class="flex items-center gap-3">
        <a href="#contact" class="hidden md:inline-flex bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-red-600 transition shadow">
          Inquire Now
        </a>
        <button id="menuBtn" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition" aria-label="Toggle menu">
          <svg id="menuOpenIcon" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg id="menuCloseIcon" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 bg-white">
      <div class="px-6 py-4 flex flex-col gap-4 text-sm font-semibold">
        <a href="#home" class="mobile-link hover:text-orange-600">Home</a>
        <a href="#about" class="mobile-link hover:text-orange-600">About</a>
        <a href="#services" class="mobile-link hover:text-orange-600">Services</a>
        <a href="#gallery" class="mobile-link hover:text-orange-600">Gallery</a>
        <a href="#partners" class="mobile-link hover:text-orange-600">Partners</a>
        <a href="#contact" class="mobile-link hover:text-orange-600">Contact</a>
        <a href="#contact" class="mobile-link bg-orange-600 text-white px-4 py-3 rounded-xl text-center hover:bg-red-600 transition">Inquire Now</a>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section id="home" class="bg-gradient-to-r from-orange-500 via-orange-500 to-red-600 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-24 grid md:grid-cols-2 gap-12 items-center">
      <div class="reveal show">
        <p class="uppercase tracking-[0.3em] text-sm text-orange-100 font-semibold">Fast • Secure • Reliable</p>
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mt-4">
          Smart Warehousing Solutions for Modern Business
        </h2>
        <p class="mt-5 text-lg text-orange-100 leading-relaxed max-w-2xl">
          Fastock Warehousing INC. delivers organized storage, accurate inventory visibility,
          efficient handling, and dependable logistics support for growing businesses.
        </p>

        <div class="mt-8 flex flex-wrap gap-4">
          <a href="#services" class="bg-white text-orange-600 px-6 py-3 rounded-2xl font-bold hover:bg-gray-100 transition shadow-lg">
            Explore Services
          </a>
          <a href="#contact" class="border border-white px-6 py-3 rounded-2xl font-bold hover:bg-white hover:text-red-600 transition">
            Contact Us
          </a>
        </div>

        <div class="mt-10 grid grid-cols-3 gap-4 max-w-xl">
          <div class="bg-white/10 border border-white/20 rounded-2xl p-4 backdrop-blur">
            <h3 class="text-2xl font-extrabold">24/7</h3>
            <p class="text-sm text-orange-100 mt-1">Monitoring</p>
          </div>
          <div class="bg-white/10 border border-white/20 rounded-2xl p-4 backdrop-blur">
            <h3 class="text-2xl font-extrabold">100%</h3>
            <p class="text-sm text-orange-100 mt-1">Visibility</p>
          </div>
          <div class="bg-white/10 border border-white/20 rounded-2xl p-4 backdrop-blur">
            <h3 class="text-2xl font-extrabold">Fast</h3>
            <p class="text-sm text-orange-100 mt-1">Dispatch</p>
          </div>
        </div>
      </div>

      <div class="reveal">
        <div class="bg-white/10 border border-white/20 rounded-[2rem] p-4 md:p-5 shadow-2xl backdrop-blur-lg">
          <img
            src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80"
            alt="Warehouse operations"
            class="w-full h-[420px] object-cover rounded-[1.5rem]"
          />
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
      <div class="reveal">
        <p class="text-orange-600 font-bold uppercase tracking-widest text-sm">About Us</p>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-3">Your Trusted Partner in Warehousing</h2>
        <p class="mt-5 text-gray-600 leading-relaxed">
          Fastock Warehousing INC. is committed to dependable storage, organized stock handling,
          inventory monitoring, and logistics coordination for businesses that need speed,
          security, and accuracy in daily operations.
        </p>
        <p class="mt-4 text-gray-600 leading-relaxed">
          We support business growth through efficient warehouse systems, better stock visibility,
          and reliable operational service from receiving to dispatch.
        </p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4 reveal">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-200">
          <h3 class="text-lg font-bold text-orange-600">Mission</h3>
          <p class="text-sm text-gray-600 mt-2">To deliver fast, organized, and reliable warehousing solutions.</p>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-200">
          <h3 class="text-lg font-bold text-red-600">Vision</h3>
          <p class="text-sm text-gray-600 mt-2">To lead with speed, safety, and operational excellence.</p>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-200 sm:col-span-2">
          <h3 class="text-lg font-bold text-orange-600">Core Values</h3>
          <p class="text-sm text-gray-600 mt-2">Speed, accountability, accuracy, safety, teamwork, and commitment.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center max-w-2xl mx-auto reveal">
        <p class="text-orange-600 font-bold uppercase tracking-widest text-sm">Our Services</p>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-3">What We Offer</h2>
        <p class="text-gray-600 mt-4">Comprehensive warehousing and logistics services built for efficient operations.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-6 mt-12">
        <div class="reveal bg-white border border-gray-200 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">
          <div class="w-14 h-14 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l9-4 9 4-9 4-9-4zm0 0v10l9 4 9-4V7" /></svg>
          </div>
          <h3 class="text-xl font-bold text-orange-600">Warehouse Storage</h3>
          <p class="text-gray-600 mt-3">Safe and organized storage solutions for business inventory and goods.</p>
        </div>

        <div class="reveal bg-white border border-gray-200 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">
          <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V7m3 10v-4m3 8H6a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2z" /></svg>
          </div>
          <h3 class="text-xl font-bold text-red-600">Inventory Monitoring</h3>
          <p class="text-gray-600 mt-3">Accurate stock tracking and real-time visibility for better control.</p>
        </div>

        <div class="reveal bg-white border border-gray-200 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300">
          <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-700 flex items-center justify-center mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" /></svg>
          </div>
          <h3 class="text-xl font-bold text-orange-600">Logistics Support</h3>
          <p class="text-gray-600 mt-3">Fast handling, dispatch coordination, and warehouse support.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center max-w-2xl mx-auto reveal">
        <p class="text-red-600 font-bold uppercase tracking-widest text-sm">Warehouse Gallery</p>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-3">Operations in Action</h2>
        <p class="text-gray-600 mt-4">You can replace these later with your real warehouse photos.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-6 mt-12">
        <div class="reveal overflow-hidden rounded-3xl shadow-lg border border-gray-200 bg-white">
          <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1000&q=80" alt="Warehouse shelves" class="w-full h-72 object-cover hover:scale-105 transition duration-500" />
        </div>
        <div class="reveal overflow-hidden rounded-3xl shadow-lg border border-gray-200 bg-white">
          <img src="https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1000&q=80" alt="Warehouse workers" class="w-full h-72 object-cover hover:scale-105 transition duration-500" />
        </div>
        <div class="reveal overflow-hidden rounded-3xl shadow-lg border border-gray-200 bg-white">
          <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1000&q=80" alt="Warehouse inventory" class="w-full h-72 object-cover hover:scale-105 transition duration-500" />
        </div>
      </div>
    </div>
  </section>

  <!-- Partners -->
  <section id="partners" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal">
        <p class="text-orange-600 font-bold uppercase tracking-widest text-sm">Trusted Partners</p>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-3">Brands That Can Work With Us</h2>
        <p class="text-gray-600 mt-4">Replace these placeholders with your real partner logos.</p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-12">
        <div class="reveal bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-center h-28 shadow-sm font-extrabold text-gray-400">LOGO 1</div>
        <div class="reveal bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-center h-28 shadow-sm font-extrabold text-gray-400">LOGO 2</div>
        <div class="reveal bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-center h-28 shadow-sm font-extrabold text-gray-400">LOGO 3</div>
        <div class="reveal bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-center h-28 shadow-sm font-extrabold text-gray-400">LOGO 4</div>
        <div class="reveal bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-center h-28 shadow-sm font-extrabold text-gray-400">LOGO 5</div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-start">
      <div class="reveal">
        <p class="text-orange-600 font-bold uppercase tracking-widest text-sm">Contact Us</p>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-3">Let’s Move Your Business Forward</h2>
        <p class="text-gray-600 mt-4">Reach out to Fastock Warehousing INC. for storage, inventory, and logistics inquiries.</p>

        <div class="mt-6 space-y-3 text-gray-700">
          <p><strong>Email:</strong> outbound.fst@gmail.com</p>
          <p><strong>Phone:</strong> +63 9XX XXX XXXX</p>
          <p><strong>Address:</strong> Laguna, Philippines</p>
        </div>
      </div>

      <div class="reveal bg-white rounded-3xl p-8 shadow-lg border border-gray-200">
        <div id="formAlert" class="hidden mb-4 rounded-2xl px-4 py-3 font-medium"></div>

        <form id="contactForm" class="space-y-4">
          <div>
            <label class="block text-sm font-semibold mb-2">Full Name <span class="text-red-600">*</span></label>
            <input type="text" name="full_name" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Enter your full name" required>
          </div>

          <div>
            <label class="block text-sm font-semibold mb-2">Email Address <span class="text-red-600">*</span></label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Enter your email" required>
          </div>

          <div>
            <label class="block text-sm font-semibold mb-2">Company Name</label>
            <input type="text" name="company" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Enter your company name">
          </div>

          <div>
            <label class="block text-sm font-semibold mb-2">Message <span class="text-red-600">*</span></label>
            <textarea name="message" rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Type your inquiry here" required></textarea>
          </div>

          <button type="submit" id="submitBtn" class="w-full bg-orange-600 text-white py-3 rounded-xl font-bold hover:bg-red-600 transition shadow">
            Send Inquiry
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-300 py-8">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
      <p>© 2026 Fastock Warehousing INC. All rights reserved.</p>
      <div class="flex gap-4 text-sm">
        <a href="#home" class="hover:text-white">Home</a>
        <a href="#about" class="hover:text-white">About</a>
        <a href="#services" class="hover:text-white">Services</a>
        <a href="#gallery" class="hover:text-white">Gallery</a>
        <a href="#contact" class="hover:text-white">Contact</a>
      </div>
    </div>
  </footer>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuOpenIcon = document.getElementById('menuOpenIcon');
    const menuCloseIcon = document.getElementById('menuCloseIcon');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      menuOpenIcon.classList.toggle('hidden');
      menuCloseIcon.classList.toggle('hidden');
    });

    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        menuOpenIcon.classList.remove('hidden');
        menuCloseIcon.classList.add('hidden');
      });
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        }
      });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    const form = document.getElementById("contactForm");
    const formAlert = document.getElementById("formAlert");
    const submitBtn = document.getElementById("submitBtn");

    form.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(form);
      submitBtn.disabled = true;
      submitBtn.textContent = "Sending...";

      try {
        const response = await fetch("send_inquiry.php", {
          method: "POST",
          body: formData
        });

        const result = await response.json();

        formAlert.classList.remove("hidden", "bg-red-50", "text-red-700", "border-red-200", "bg-green-50", "text-green-700", "border-green-200");
        formAlert.classList.add("border");

        if (result.status === "success") {
          formAlert.classList.add("bg-green-50", "text-green-700", "border-green-200");
          formAlert.textContent = result.message;
          form.reset();
        } else {
          formAlert.classList.add("bg-red-50", "text-red-700", "border-red-200");
          formAlert.textContent = result.message || "Something went wrong.";
        }
      } catch (error) {
        formAlert.classList.remove("hidden");
        formAlert.classList.add("border", "bg-red-50", "text-red-700", "border-red-200");
        formAlert.textContent = "Unable to send inquiry. Please try again.";
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = "Send Inquiry";
      }
    });
  </script>
</body>
</html>