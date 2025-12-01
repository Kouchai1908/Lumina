<!DOCTYPE html>
<html class="" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Lumina Lesson Page</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">tailwind.config = {darkMode: "class", theme: {extend: {colors: {primary: "#39E079", "background-light": "#f6f8f7", "background-dark": "#122017"}, fontFamily: {display: "Plus Jakarta Sans"}, borderRadius: {DEFAULT: "0.5rem", lg: "1rem", xl: "1.5rem", full: "9999px"}}}};</script>
<style type="text/tailwindcss">
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            font-size: 24px;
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
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<!-- Sticky Header Bar -->
<header class="sticky top-0 z-50 flex flex-col bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
<div class="flex items-center p-4 justify-between">
<button onclick="window.location.href='<?= base_url('course_eng/index.php') ?>'" class="flex items-center justify-center size-10 rounded-full text-gray-600 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 transition-colors">
<span class="material-symbols-outlined">arrow_back_ios_new</span>
</button>
<h2 class="text-lg font-bold leading-tight tracking-tight text-gray-900 dark:text-white flex-1 text-center">Modules & Lessons</h2>
<button class="flex items-center justify-center size-10 rounded-full text-gray-600 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 transition-colors">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>
<!-- Progress Bar -->
<div class="w-full bg-gray-200 dark:bg-white/10">
<div class="h-1 bg-primary" style="width: 45%;"></div>
</div>
</header>
<!-- Main Content Area -->
<main class="flex-grow p-4 md:p-6 lg:p-8 pb-24">
<h1 class="text-gray-900 dark:text-white tracking-tight text-[32px] font-bold leading-tight text-left pb-6">Available Modules</h1>
<div class="bg-white dark:bg-white/5 rounded-xl p-6 mb-6 shadow-sm">
<h3 class="text-gray-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em] mb-4">Modules & Lessons</h3>
<div class="space-y-4">
<?php if (isset($modules) && !empty($modules)): ?>
    <?php 
    $currentModule = '';
    foreach ($modules as $module): 
        if ($currentModule !== $module['title']):
            $currentModule = $module['title'];
    ?>
    <div class="mb-4">
        <h4 class="text-gray-900 dark:text-white font-bold text-xl mb-2"><?= esc($module['title']) ?></h4>
        <p class="text-gray-600 dark:text-gray-300 text-sm mb-3"><?= esc($module['description']) ?></p>
    </div>
    <?php endif; ?>
    <?php if (isset($module['lesson_id']) && $module['lesson_id']): ?>
    <a href="<?= base_url('lesson/' . $module['id'] . '/' . $module['lesson_id']) ?>" class="block p-4 rounded-lg border border-gray-200 dark:border-white/10 hover:border-primary dark:hover:border-primary transition-colors">
        <div class="flex items-center justify-between">
            <p class="text-gray-900 dark:text-white font-medium"><?= esc($module['lesson_title']) ?></p>
            <span class="material-symbols-outlined text-primary">arrow_forward_ios</span>
        </div>
    </a>
    <?php endif; ?>
<?php endforeach; ?>
<?php else: ?>
    <p class="text-gray-500 dark:text-gray-400">No modules or lessons available.</p>
<?php endif; ?>
</div>
</div>
</main>

</div>
</body>

</html>