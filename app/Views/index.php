<!DOCTYPE html>

<html class="" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Lumina - Illuminate Your Language Journey</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script>tailwind.config = {darkMode: "class", theme: {extend: {colors: {primary: "#39E079", "background-light": "#f6f8f7", "background-dark": "#122017"}, fontFamily: {display: "Plus Jakarta Sans"}, borderRadius: {DEFAULT: "0.5rem", lg: "1rem", xl: "1.5rem", full: "9999px"}}}};</script>
<style>
    body {
      scroll-behavior: smooth;
    }
  </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200">
<div class="relative flex h-auto w-full flex-col group/design-root overflow-x-hidden" id="page-container">
<!-- Navigation Bar -->
<nav class="fixed bottom-0 left-0 right-0 z-10 border-t border-gray-200/80 bg-background-light/80 backdrop-blur-sm dark:border-gray-800/80 dark:bg-background-dark/80">
<div class="mx-auto grid h-16 max-w-md grid-cols-4 px-2">
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="#" onclick="document.getElementById('hero').scrollIntoView({behavior: 'smooth'})">
<span class="material-symbols-outlined mb-1">home</span>
<span class="text-xs">Home</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="#courses" onclick="document.getElementById('courses').scrollIntoView({behavior: 'smooth'})">
<span class="material-symbols-outlined mb-1">school</span>
<span class="text-xs">Courses</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="#contact" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">
<span class="material-symbols-outlined mb-1">contact_support</span>
<span class="text-xs">Contact</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="/help" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">
<span class="material-symbols-outlined mb-1">info</span>
<span class="text-xs">Help</span>
</a>
</div>
</nav>
<main>
<!-- Hero Section -->
<section id="hero" class="relative h-screen flex items-center justify-center text-white overflow-hidden">
    <video autoplay loop muted playsinline class="absolute z-0 w-auto min-w-full min-h-full max-w-none">
        <source src="https://www.pexels.com/download/video/7683478/" type="video/mp4" />
        Your browser does not support the video tag.
    </video>
    <div class="relative z-10 flex flex-col gap-6 text-center items-center">
        <h1 class="text-white text-5xl font-black leading-tight tracking-[-0.033em] md:text-7xl">
            Lumina
        </h1>
        <h2 class="text-gray-300 text-lg font-normal leading-normal md:text-xl">
            Illuminate Your Language Journey
        </h2>
        <button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-12 px-5 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
            <span class="truncate" onclick="document.getElementById('courses').scrollIntoView({behavior: 'smooth'})">Explore        </button>
    </div>
</section>
<!-- Feature/About Section -->
<section id="about">
<div class="flex flex-col gap-10 px-4 py-20 @container">
<div class="flex flex-col gap-4 text-center items-center">
<h2 class="text-gray-900 dark:text-white tracking-tight text-3xl font-bold leading-tight md:text-4xl max-w-2xl">
              What is Lumina?
            </h2>
<p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal max-w-2xl">
              Lumina's goal is to make language learning accessible and engaging through an interactive platform designed for everyone.
            </p>
</div>
<div class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-4 p-0 max-w-5xl mx-auto w-full">
<div class="flex flex-1 gap-4 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5 p-6 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">chat_bubble</span>
<div class="flex flex-col gap-1">
<h3 class="text-gray-900 dark:text-white text-lg font-bold leading-tight">Interactive Learning</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal">Engage with lessons that are fun and effective.</p>
</div>
</div>
<div class="flex flex-1 gap-4 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5 p-6 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">translate</span>
<div class="flex flex-col gap-1">
<h3 class="text-gray-900 dark:text-white text-lg font-bold leading-tight">Multiple Languages</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal">Master English, Indonesian, Tetun, and Portuguese.</p>
</div>
</div>
<div class="flex flex-1 gap-4 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5 p-6 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">devices</span>
<div class="flex flex-col gap-1">
<h3 class="text-gray-900 dark:text-white text-lg font-bold leading-tight">Modern Interface</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal">A clean and intuitive design that keeps you focused.</p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Courses Section -->
<section class="py-20" id="courses">
<h2 class="text-gray-900 dark:text-white text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-8 pt-5 text-center">Discover Our Languages</h2>
<div class="flex flex-col gap-4">
<!-- Card 1: English -->
<div class="p-4 @container max-w-4xl mx-auto w-full">
<div class="flex flex-col items-stretch justify-start rounded-xl @xl:flex-row @xl:items-start shadow-sm bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 hover:border-primary/50 dark:hover:border-primary/50 transition-colors">
<div class="w-full @xl:w-1/3 h-48 @xl:h-auto bg-center bg-no-repeat bg-cover rounded-t-xl @xl:rounded-l-xl @xl:rounded-tr-none" data-alt="Abstract gradient representing the English language flag colors" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAtoEEMwf2nnHIHIaneNA_5Y3Yq-3XjJOM7JIMO-n0_VWv0es75LKLF6Vqe0ESTHlOuojrfpVbrD4fEymlUz0lh0A_yEvLTjzrw8gbcRiOD-oIlzMuH0uT7zcY4XUeqaxTCdDQSAu6_J9yj6UkCNjYyIYzAXCAWP4Ztp6QRh7QIXHY0l7H9sywUbQordnKt6_h1CbACiPcBN4Dt7Yx5BzFvP7xMZ1WBBYqmn_dFGg04ltV-fezbqOL8-Gd1iPG5isP8aWHK1meKNOw");'></div>
<div class="flex w-full grow flex-col items-stretch justify-center gap-2 p-6">
<p class="text-gray-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">English</p>
<div class="flex flex-col sm:flex-row items-start sm:items-end gap-3 justify-between">
<div class="flex flex-col gap-1">
<p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal">Unlock global opportunities by mastering the world's most spoken language.</p>
</div>
<button class="flex min-w-[100px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal shrink-0">
<span class="truncate" onclick="window.location.href='course_eng/index.php'">Learn More</div>
</div>
</div>
</div>
<!-- Card 2: Indonesian -->
<div class="p-4 @container max-w-4xl mx-auto w-full">
<div class="flex flex-col items-stretch justify-start rounded-xl @xl:flex-row @xl:items-start shadow-sm bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 hover:border-primary/50 dark:hover:border-primary/50 transition-colors">
<div class="w-full @xl:w-1/3 h-48 @xl:h-auto bg-center bg-no-repeat bg-cover rounded-t-xl @xl:rounded-l-xl @xl:rounded-tr-none" data-alt="An image of a beautiful temple in Bali, Indonesia" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBv3ii3fZvtFLLjyAGgGgJn4c8hr84V8DL0dqLELkLjBUwHoRVBymR-CVzU-DmnNZTHUry9SFRoEBIZB4Cw433-rNhFSpLrXT3FLZipzipfUPXqvMy-usyFsxA816J-2Q9mVPRJZJPFkI_azH45pNKJnDm3VV6zza8T3-4AnjovGqecwcY7Kz-Z3fs2agUXRdv6rqBUTWt__zeXDaHMCgG-ZI7w2r20t5TgbH5SUTjSaX_pBlgvgicFQKXhv_w5mSXMH-SJs1MFwFo");'></div>
<div class="flex w-full grow flex-col items-stretch justify-center gap-2 p-6">
<p class="text-gray-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Indonesian</p>
<div class="flex flex-col sm:flex-row items-start sm:items-end gap-3 justify-between">
<div class="flex flex-col gap-1">
<p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal">Immerse yourself in the rich culture of Southeast Asia's largest archipelago.</p>
</div>
<button class="flex min-w-[100px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal shrink-0">
<span class="truncate" onclick="window.location.href='course_idn/index.php'">Learn More</span></div>
</div>
</div>
</div>
<!-- Card 3: Tetun -->
<div class="p-4 @container max-w-4xl mx-auto w-full">
<div class="flex flex-col items-stretch justify-start rounded-xl @xl:flex-row @xl:items-start shadow-sm bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 hover:border-primary/50 dark:hover:border-primary/50 transition-colors">
<div class="w-full @xl:w-1/3 h-48 @xl:h-auto bg-center bg-no-repeat bg-cover rounded-t-xl @xl:rounded-l-xl @xl:rounded-tr-none" data-alt="A vibrant coastal scene from Timor-Leste" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB2IXTTqmuPoP3O3rKoEMhcWZ3Pf-QpMtEG_xnbkPc_WZlXVynO6tHPQJDM5qLEmkbASWXvS5FQiDai_lNz8e98Koo6bfq5Tuut5cgDxPRnsmUZzwo80B1jJ2_9TM5FJE1-ZyuYtLklpugrvOB_3x4axYOOP81nHSr5wzDnePkNau6_gHT1gpKST0ub0kE-7-E2LliGFn6QJTRkHpo8rTOSVcmgxiyw9FRgaXNFx3G0SdmaNIzx6zKxdAyKL6V4Iby6BxwCJPDBWk4");'></div>
<div class="flex w-full grow flex-col items-stretch justify-center gap-2 p-6">
<p class="text-gray-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Tetun</p>
<div class="flex flex-col sm:flex-row items-start sm:items-end gap-3 justify-between">
<div class="flex flex-col gap-1">
<p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal">Connect with the heart of Timor-Leste through its national language.</p>
</div>
<button class="flex min-w-[100px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal shrink-0">
<span class="truncate" onclick="window.location.href='course_tetum/index.php'">Learn More</span></div>
</div>
</div>
</div>
<!-- Card 4: Portuguese -->
<div class="p-4 @container max-w-4xl mx-auto w-full">
<div class="flex flex-col items-stretch justify-start rounded-xl @xl:flex-row @xl:items-start shadow-sm bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 hover:border-primary/50 dark:hover:border-primary/50 transition-colors">
<div class="w-full @xl:w-1/3 h-48 @xl:h-auto bg-center bg-no-repeat bg-cover rounded-t-xl @xl:rounded-l-xl @xl:rounded-tr-none" data-alt="A colorful street in Lisbon, Portugal" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAViMcGnbq3YIR5U854gAsV14uK1lY8B3F2aWeAB1FyQ3VcyQqrALIwsi_XUHZIwtGUm_ZEqbOejElZrXm6bxhiQVYSGtaKy7qt_1DgCsvOk0oQXHqktXPQQQ950wlTolquL9QjAf6KJwbLM6dlFjaxO8hT_cMcZRR1LUKuYmVsISe9tKvt1nXm-g5uYTq9rAhhzmUqLjjUaaOGYlDL8Qxq4TNCXgyG-u30KS-04lhJORPOvXVBKnwY963DqRPoyifFOmXxfNOMuUo");'></div>
<div class="flex w-full grow flex-col items-stretch justify-center gap-2 p-6">
<p class="text-gray-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Portuguese</p>
<div class="flex flex-col sm:flex-row items-start sm:items-end gap-3 justify-between">
<div class="flex flex-col gap-1">
<p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal">Explore a language spoken from Brazil to Portugal and beyond.</p>
</div>
<button class="flex min-w-[100px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal shrink-0">
<span class="truncate" onclick="window.location.href='course_pt/index.php'">Learn More</span></div>
</div>
</div>
</div>
</div>
</section>
<!-- Contact Section -->
<section class="bg-white dark:bg-black/20 py-20" id="contact">
<div class="container mx-auto px-4">
<div class="max-w-2xl mx-auto text-center">
<h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Get In Touch</h2>
<p class="mt-4 text-lg leading-8 text-gray-600 dark:text-gray-400">Have questions or want to partner with us? Contact us through:</p>
<div class="mt-8 flex flex-col gap-4">
  <div>
    <p class="text-gray-900 dark:text-white font-semibold">Email:</p>
    <p class="text-gray-600 dark:text-gray-400">padsilva01@gmail.com</p>
  </div>
  <div>
    <p class="text-gray-900 dark:text-white font-semibold">Address:</p>
    <p class="text-gray-600 dark:text-gray-400">Surik-mas, Dili, Timor-Leste</p>
  </div>
</div>
</div>
</div>
</section><div class="mt-16 text-center">
<p class="text-gray-600 dark:text-gray-400">Follow us on our socials</p>
<div class="flex justify-center gap-6 mt-4">
<a class="text-gray-400 hover:text-primary" href="www.facebook.com/paulo.dasilva.121398/">
<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
<path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
</svg>
</a>
<a class="text-gray-400 hover:text-primary" href="https://www.instagram.com/paulofreitas_19/">
<svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewbox="0 0 24 24">
<path clip-rule="evenodd" fill-rule="evenodd" d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
</svg>
</a>
<a class="text-gray-400 hover:text-primary" href="https://www.linkedin.com/in/paulo-da-silva19">
<svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewbox="0 0 24 24">
<path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
</svg>
</a>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-background-light dark:bg-background-dark border-t border-gray-200 dark:border-white/10">
<div class="container mx-auto px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
<p>© 2025 Lumina. All rights reserved.</p>
</div>
</body>
</html>