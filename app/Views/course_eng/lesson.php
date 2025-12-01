<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?= isset($lesson) ? esc($lesson['title']) : 'Lesson' ?> - Lumina</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>tailwind.config = {darkMode: "class", theme: {extend: {colors: {primary: "#39E079", "background-light": "#f6f8f7", "background-dark": "#122017"}, fontFamily: {display: "Plus Jakarta Sans"}, borderRadius: {DEFAULT: "0.5rem", lg: "1rem", xl: "1.5rem", full: "9999px"}}}};</script>
<style>
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    font-size: 24px;
}
body {
    min-height: 100vh;
}
</style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200">
<div class="relative flex h-auto min-h-screen w-full flex-col">
<!-- Header -->
<header class="sticky top-0 z-50 flex flex-col bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
<div class="flex items-center p-4 justify-between">
<button onclick="window.location.href='<?= base_url('course_eng/modules/' . (isset($moduleId) ? $moduleId : '')) ?>'" class="flex items-center justify-center size-10 rounded-full text-gray-600 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 transition-colors">
<span class="material-symbols-outlined">arrow_back</span>
</button>
<h2 class="text-lg font-bold leading-tight tracking-tight text-gray-900 dark:text-white flex-1 text-center"><?= isset($lesson) ? esc($lesson['title']) : 'Lesson' ?></h2>
<button class="flex items-center justify-center size-10 rounded-full text-gray-600 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 transition-colors">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>
<!-- Progress Bar -->
<div class="w-full bg-gray-200 dark:bg-white/10">
<div class="h-1 bg-primary" style="width: <?= isset($progress) ? $progress : '0' ?>%;"></div>
</div>
</header>

<!-- Main Content -->
<main class="flex-grow p-4 md:p-6 lg:p-8 pb-24">
<?php if (isset($lesson)): ?>
<div class="max-w-4xl mx-auto">
<!-- Lesson Title -->
<h1 class="text-gray-900 dark:text-white tracking-tight text-[32px] font-bold leading-tight mb-6"><?= esc($lesson['title']) ?></h1>

<!-- Video Section (if available) -->
<?php if (isset($lesson['video_url']) && !empty($lesson['video_url'])): ?>
<div class="bg-white dark:bg-white/5 rounded-xl overflow-hidden mb-6 shadow-sm">
<div class="aspect-video bg-gray-900">
<iframe src="<?= esc($lesson['video_url']) ?>" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>
</div>
<?php endif; ?>

<!-- Lesson Content -->
<div class="bg-white dark:bg-white/5 rounded-xl p-6 mb-6 shadow-sm">
<h3 class="text-gray-900 dark:text-white text-xl font-bold mb-4">Lesson Content</h3>
<div class="text-gray-600 dark:text-gray-300 text-base leading-relaxed prose dark:prose-invert max-w-none">
<?php
if (isset($lesson['content']) && !empty($lesson['content'])) {
    $content = $lesson['content'];
    // Remove PHP code tags if present
    $content = preg_replace('/<\?php.*?\?>/is', '', $content);
    // Remove 404 errors
    $content = preg_replace('/<h1[^>]*>\s*404\s*<\/h1>/is', '', $content);
    $content = preg_replace('/Sorry[^.]*Cannot[^.]*find[^.]*page[^.]*looking[^.]*for[^.]*\./is', '', $content);
    $content = preg_replace('/\b404\b/i', '', $content);
    // Remove comments
    $content = preg_replace('/\/\/[^\n]*/', '', $content);
    $content = trim($content);
    
    if (empty($content) || strlen($content) < 10) {
        echo '<p>This lesson content will be available soon.</p>';
    } else {
        echo $content;
    }
} else {
    echo '<p>This lesson content will be available soon.</p>';
}
?>
</div>
</div>

<!-- Duration Info -->
<?php if (isset($lesson['duration']) && !empty($lesson['duration'])): ?>
<div class="flex items-center gap-2 text-gray-600 dark:text-gray-400 mb-6">
<span class="material-symbols-outlined">schedule</span>
<span><?= esc($lesson['duration']) ?> minutes</span>
</div>
<?php endif; ?>
</div>
<?php else: ?>
<div class="text-center py-12">
<p class="text-gray-500 dark:text-gray-400">Lesson not found.</p>
</div>
<?php endif; ?>
</main>

<!-- Navigation Footer -->
<?php if (isset($lesson)): ?>
<footer class="sticky bottom-0 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm p-4 border-t border-gray-200 dark:border-white/10">
<div class="flex items-center justify-between max-w-4xl mx-auto">
<?php if (isset($previousLesson) && $previousLesson): ?>
<button onclick="window.location.href='<?= base_url('course_eng/lesson/' . $moduleId . '/' . $previousLesson['id']) ?>'" class="flex items-center justify-center h-12 px-6 rounded-full text-primary hover:bg-primary/10 transition-colors">
<span class="material-symbols-outlined mr-2">arrow_back</span>
Previous
</button>
<?php else: ?>
<div></div>
<?php endif; ?>

<?php if (isset($nextLesson) && $nextLesson): ?>
<button onclick="window.location.href='<?= base_url('course_eng/lesson/' . $moduleId . '/' . $nextLesson['id']) ?>'" class="flex items-center justify-center h-12 px-8 rounded-full bg-primary text-white font-bold hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30">
Next Lesson
<span class="material-symbols-outlined ml-2">arrow_forward</span>
</button>
<?php else: ?>
<button onclick="showModal()" class="flex items-center justify-center h-12 px-8 rounded-full bg-primary text-white font-bold hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30">
<span class="material-symbols-outlined mr-2">check_circle</span>
Finish
</button>
<?php endif; ?>
</div>
</footer>
<?php endif; ?>

<!-- Success Modal -->
<div id="successModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/0 backdrop-blur-0 transition-all duration-300">
<div id="modalContent" class="bg-white dark:bg-[#1F2937] rounded-xl p-8 max-w-sm mx-4 text-center shadow-2xl transform scale-75 opacity-0 transition-all duration-300">
<div class="mb-4">
<span class="material-symbols-outlined text-primary text-6xl">check_circle</span>
</div>
<h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">You're Great!</h2>
<p class="text-gray-600 dark:text-gray-300 mb-6">Congratulations on completing this module!</p>
<button onclick="closeModal()" class="w-full h-12 rounded-full bg-primary text-white font-bold hover:bg-primary/90 transition-colors">
Continue
</button>
</div>
</div>

<script>
function showModal() {
    const modal = document.getElementById('successModal');
    const content = document.getElementById('modalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.remove('bg-black/0', 'backdrop-blur-0');
        modal.classList.add('bg-black/50', 'backdrop-blur-sm');
        content.classList.remove('scale-75', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('successModal');
    const content = document.getElementById('modalContent');
    modal.classList.remove('bg-black/50', 'backdrop-blur-sm');
    modal.classList.add('bg-black/0', 'backdrop-blur-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-75', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        window.location.href = '<?= base_url('course_eng/index.php') ?>';
    }, 300);
}
</script>

</div>
</body>
</html>
