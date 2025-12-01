<!DOCTYPE html>

<html class="" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Lumina - Indonesian Module</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script>tailwind.config = {darkMode: "class", theme: {extend: {colors: {primary: "#39E079", "background-light": "#f6f8f7", "background-dark": "#122017"}, fontFamily: {display: "Plus Jakarta Sans"}, borderRadius: {DEFAULT: "0.5rem", lg: "1rem", xl: "1.5rem", full: "9999px"}}}};</script>
<style>
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="relative flex h-auto min-h-screen w-full flex-col">
<!-- Top App Bar -->
<div class="sticky top-0 z-10 flex items-center justify-between bg-background-light/80 p-4 pb-3 backdrop-blur-sm dark:bg-background-dark/80">
<div class="flex size-10 shrink-0 items-center justify-center">
<a href="<?= base_url('index.php') ?>">
  <span class="material-symbols-outlined text-gray-800 dark:text-gray-200">arrow_back</span>
</a>
</div>
<h2 class="flex-1 text-center text-lg font-bold leading-tight tracking-[-0.015em] text-gray-900 dark:text-white">Indonesian Language Modules</h2>
<div class="flex w-10 items-center justify-center">
<button class="flex h-10 w-10 cursor-pointer items-center justify-center overflow-hidden rounded-full bg-transparent text-gray-800 dark:text-gray-200">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>
</div>
<!-- Main Content: Module List -->
<main class="flex-grow px-4 pb-24">
<div class="flex flex-col gap-4">
<!-- Card 1: Beginner -->
<div class="flex flex-col items-stretch justify-start rounded-xl bg-white shadow-sm dark:bg-[#1F2937]">
<div class="flex grow flex-col items-stretch justify-center gap-4 p-5">
<div class="flex items-center justify-between gap-4">
<div class="flex flex-col">
<p class="text-sm font-medium leading-normal text-primary">BEGINNER A1</p>
<p class="text-xl font-bold leading-tight tracking-[-0.015em] text-gray-900 dark:text-white">Greetings & Introductions</p>
</div>
<div class="relative size-12">
  <div class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">1</div>
  <div class="flex size-12 items-center justify-center text-gray-400 dark:text-gray-500">
    <span class="material-symbols-outlined text-3xl">school</span>
  </div>
</div>
</div>
<p class="text-base font-normal leading-normal text-gray-600 dark:text-gray-400">Master basic greetings, introductions, and essential phrases for everyday conversations.</p>
<button onclick="window.location.href='<?= base_url('course_idn/modules/2') ?>'"  class="flex h-10 min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center self-start overflow-hidden rounded-lg bg-primary px-5 text-sm font-medium leading-normal text-white">
<span class="truncate">View Lessons</span>
</button>
</div>
</div>
<!-- Card 2: Intermediate -->
<div class="flex flex-col items-stretch justify-start rounded-xl bg-white shadow-sm opacity-60 dark:bg-[#1F2937]">
<div class="flex grow flex-col items-stretch justify-center gap-4 p-5">
<div class="flex items-center justify-between gap-4">
<div class="flex flex-col">
<p class="text-sm font-medium leading-normal text-primary/70 dark:text-primary/80">INTERMEDIATE B1</p>
<p class="text-xl font-bold leading-tight tracking-[-0.015em] text-gray-900 dark:text-white">Complex Sentences</p>
</div>
<div class="flex size-12 items-center justify-center text-gray-400 dark:text-gray-500">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
</div>
<p class="text-base font-normal leading-normal text-gray-600 dark:text-gray-400">Learn to connect ideas and express more complex thoughts using various sentence structures.</p>
<button class="flex h-10 min-w-[84px] max-w-[480px] cursor-not-allowed items-center justify-center self-start overflow-hidden rounded-lg bg-gray-300 px-5 text-sm font-medium leading-normal text-gray-500 dark:bg-gray-600 dark:text-gray-400" disabled="">
<span class="truncate">Unlock</span>
</button>
</div>
</div>
<!-- Card 3: Advanced -->
<div class="flex flex-col items-stretch justify-start rounded-xl bg-white shadow-sm opacity-60 dark:bg-[#1F2937]">
<div class="flex grow flex-col items-stretch justify-center gap-4 p-5">
<div class="flex items-center justify-between gap-4">
<div class="flex flex-col">
<p class="text-sm font-medium leading-normal text-primary/70 dark:text-primary/80">ADVANCED C1</p>
<p class="text-xl font-bold leading-tight tracking-[-0.015em] text-gray-900 dark:text-white">Advanced Conversations</p>
</div>
<div class="flex size-12 items-center justify-center text-gray-400 dark:text-gray-500">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
</div>
<p class="text-base font-normal leading-normal text-gray-600 dark:text-gray-400">Engage in in-depth discussions, understand idiomatic language, and express opinions fluently.</p>
<button class="flex h-10 min-w-[84px] max-w-[480px] cursor-not-allowed items-center justify-center self-start overflow-hidden rounded-lg bg-gray-300 px-5 text-sm font-medium leading-normal text-gray-500 dark:bg-gray-600 dark:text-gray-400" disabled="">
<span class="truncate">Unlock</span>
</button>
</div>
</div>
<!-- Card 4: Expert (Locked) -->
<div class="flex flex-col items-stretch justify-start rounded-xl bg-white shadow-sm opacity-60 dark:bg-[#1F2937]">
<div class="flex grow flex-col items-stretch justify-center gap-4 p-5">
<div class="flex items-center justify-between gap-4">
<div class="flex flex-col">
<p class="text-sm font-medium leading-normal text-primary/70 dark:text-primary/80">EXPERT C2</p>
<p class="text-xl font-bold leading-tight tracking-[-0.015em] text-gray-900 dark:text-white">Mastery and Fluency</p>
</div>
<div class="flex size-12 items-center justify-center text-gray-400 dark:text-gray-500">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
</div>
<p class="text-base font-normal leading-normal text-gray-600 dark:text-gray-400">Hone your language skills to a native-like level, covering specialized topics.</p>
<button class="flex h-10 min-w-[84px] max-w-[480px] cursor-not-allowed items-center justify-center self-start overflow-hidden rounded-lg bg-gray-300 px-5 text-sm font-medium leading-normal text-gray-500 dark:bg-gray-600 dark:text-gray-400" disabled="">
<span class="truncate">Unlock</span>
</button>
</div>
</div>
</div>
</main>
<!-- Navigation Bar -->
<!-- <nav class="fixed bottom-0 left-0 right-0 z-10 border-t border-gray-200/80 bg-background-light/80 backdrop-blur-sm dark:border-gray-800/80 dark:bg-background-dark/80">
<div class="mx-auto grid h-16 max-w-md grid-cols-4 px-2">
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="index.html" onclick="window.location.href='index.html'">
<span class="material-symbols-outlined mb-1">home</span>
<span class="text-xs">Home</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="courses.html" onclick="window.location.href='courses.html'">
<span class="material-symbols-outlined mb-1">school</span>
<span class="text-xs">Courses</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="profile_page.html" onclick="window.location.href='profile_page.html'">
<span class="material-symbols-outlined mb-1">progress_activity</span>
<span class="text-xs">Progress</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800" href="#contact">
<span class="material-symbols-outlined mb-1">info</span>
<span class="text-xs">Help</span>
</a>
</div>
</nav> -->
</div>
</body></html>