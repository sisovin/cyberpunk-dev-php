<?php
require_once __DIR__ . '/includes/config.php';

// Fetch projects
$stmt = $pdo->query("SELECT * FROM projects");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($projects as &$project) {
    $project['technologies'] = json_decode($project['technologies'], true);
}

// Fetch skills
$stmt = $pdo->query("SELECT * FROM skills");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sections = ['home', 'about', 'projects', 'skills', 'contact'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyberpunk Developer Portfolio</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="./assets/css/output.css" rel="stylesheet">
    <script src="./assets/js/script.js" defer></script>
</head>

<body class="min-h-screen bg-black text-gray-100 relative overflow-x-hidden">
    <!-- Cyber Grid -->
    <div class="cyber-grid">
        <svg width="100%" height="100%" class="absolute inset-0">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#00ff88" stroke-width="0.5" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <!-- Floating Particles -->
    <div id="floating-particles" class="fixed inset-0 pointer-events-none"></div>

    <!-- Loading Screen -->
    <div id="loading-screen" class="min-h-screen bg-black flex items-center justify-center">
        <div class="text-center">
            <div class="flex items-center justify-center mb-8">
                <svg class="w-16 h-16 text-cyan-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="text-cyan-400 font-mono text-lg mb-4">
                <span id="typing-text" class="typing-text"></span>
                <span class="animate-pulse">|</span>
            </div>
            <div class="w-64 h-2 bg-gray-900 rounded-full mt-8">
                <div class="h-full bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full progress-bar"></div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="hidden">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-sm border-b border-cyan-500/30">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent fade-in">CYBERPUNK DEV</div>
                    <div class="hidden md:flex space-x-8">
                        <?php foreach ($sections as $section): ?>
                            <button class="nav-link capitalize font-mono text-sm transition-colors duration-300 border-b-2 <?php echo $section === 'home' ? 'text-cyan-400 border-cyan-400' : 'text-gray-400 border-transparent hover:text-cyan-300'; ?>" data-section="<?php echo $section; ?>">
                                <?php echo $section; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <button id="menu-toggle" class="md:hidden text-cyan-400 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
                <div id="mobile-menu" class="hidden md:hidden bg-black/95 backdrop-blur-sm border-t border-cyan-500/30">
                    <div class="px-6 py-4 space-y-4">
                        <?php foreach ($sections as $section): ?>
                            <button class="nav-link block w-full text-left capitalize font-mono text-sm transition-colors duration-300 border-l-2 <?php echo $section === 'home' ? 'text-cyan-400 border-cyan-400 pl-4' : 'text-gray-400 border-transparent pl-4 hover:text-cyan-300'; ?>" data-section="<?php echo $section; ?>">
                                <?php echo $section; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="min-h-screen flex items-center justify-center pt-20">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <div class="mb-8 animate-on-scroll" data-animation="fade-in">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">
                        CYBERPUNK<br>DEVELOPER
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-300 mb-8 font-mono">
                        Building the future of digital interfaces
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button class="nav-link bg-gradient-to-r from-cyan-500 to-purple-600 text-black px-8 py-4 rounded-lg font-bold text-lg hover:from-cyan-400 hover:to-purple-500 transition-all duration-300 flex items-center gap-2" data-section="projects">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            View Projects
                        </button>
                        <button class="nav-link border border-cyan-500 text-cyan-400 px-8 py-4 rounded-lg font-bold text-lg hover:bg-cyan-500 hover:text-black transition-all duration-300" data-section="contact">
                            Contact Me
                        </button>
                    </div>
                </div>
                <div class="mt-16 animate-on-scroll" data-animation="scale-in">
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="bg-gray-900/50 p-6 rounded-lg border border-cyan-500/30 backdrop-blur-sm">
                            <svg class="w-12 h-12 text-cyan-400 mb-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2">Full Stack</h3>
                            <p class="text-gray-400">React, Node.js, MySQL, and modern cloud infrastructure</p>
                        </div>
                        <div class="bg-gray-900/50 p-6 rounded-lg border border-purple-500/30 backdrop-blur-sm">
                            <svg class="w-12 h-12 text-purple-400 mb-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2">Database</h3>
                            <p class="text-gray-400">MySQL optimization, NoSQL solutions, and data architecture</p>
                        </div>
                        <div class="bg-gray-900/50 p-6 rounded-lg border border-pink-500/30 backdrop-blur-sm">
                            <svg class="w-12 h-12 text-pink-400 mb-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2">AI/ML</h3>
                            <p class="text-gray-400">Machine learning integration and intelligent systems</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">About Me</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-500 mx-auto"></div>
                </div>
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6 animate-on-scroll" data-animation="slide-in-left">
                        <p class="text-lg text-gray-300 leading-relaxed">
                            I'm a cyberpunk-inspired developer with a passion for creating cutting-edge digital experiences.
                            With over 5 years of experience in full-stack development, I specialize in building high-performance
                            applications using React, Node.js, and MySQL.
                        </p>
                        <p class="text-lg text-gray-300 leading-relaxed">
                            My approach combines modern technology with futuristic design principles, creating interfaces
                            that are both functional and visually stunning. I believe in the power of technology to transform
                            the way we interact with digital systems.
                        </p>
                        <div class="flex flex-wrap gap-4 pt-4">
                            <span class="bg-cyan-500/20 text-cyan-400 px-4 py-2 rounded-full text-sm font-mono border border-cyan-500/30">React 19</span>
                            <span class="bg-purple-500/20 text-purple-400 px-4 py-2 rounded-full text-sm font-mono border border-purple-500/30">Tailwind CSS</span>
                            <span class="bg-pink-500/20 text-pink-400 px-4 py-2 rounded-full text-sm font-mono border border-pink-500/30">GSAP</span>
                            <span class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm font-mono border border-green-500/30">MySQL</span>
                        </div>
                    </div>
                    <div class="relative animate-on-scroll" data-animation="slide-in-right">
                        <div class="bg-gradient-to-br from-cyan-500/20 to-purple-500/20 p-8 rounded-2xl border border-cyan-500/30 backdrop-blur-sm">
                            <div class="grid grid-cols-2 gap-6">
                                <?php
                                $stats = [
                                    ['icon' => '⚡', 'label' => 'Performance', 'value' => '98%'],
                                    ['icon' => '🛡️', 'label' => 'Security', 'value' => '95%'],
                                    ['icon' => '🎨', 'label' => 'Design', 'value' => '92%'],
                                    ['icon' => '🚀', 'label' => 'Innovation', 'value' => '96%']
                                ];
                                foreach ($stats as $stat): ?>
                                    <div class="text-center">
                                        <div class="text-2xl mb-2"><?php echo $stat['icon']; ?></div>
                                        <div class="text-2xl font-bold text-cyan-400"><?php echo $stat['value']; ?></div>
                                        <div class="text-sm text-gray-400"><?php echo $stat['label']; ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">Featured Projects</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-500 mx-auto"></div>
                </div>
                <div class="grid lg:grid-cols-3 gap-8">
                    <?php foreach ($projects as $index => $project): ?>
                        <div class="project-card group bg-gray-900/50 rounded-xl overflow-hidden border border-cyan-500/30 backdrop-blur-sm hover:border-cyan-400 transition-all duration-500 animate-on-scroll" data-animation="fade-in" style="animation-delay: <?php echo $index * 0.2; ?>s">
                            <div class="relative overflow-hidden">
                                <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full h-48 object-cover">
                                <div class="overlay absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-3 text-cyan-400"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="text-gray-300 mb-4 leading-relaxed"><?php echo htmlspecialchars($project['description']); ?></p>
                                <div class="flex flex-wrap gap-2 mb-6">
                                    <?php foreach ($project['technologies'] as $tech): ?>
                                        <span class="bg-cyan-500/20 text-cyan-400 px-3 py-1 rounded-full text-xs font-mono border border-cyan-500/30"><?php echo htmlspecialchars($tech); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <div class="flex gap-4">
                                    <a href="<?php echo htmlspecialchars($project['live_url']); ?>" class="flex items-center gap-2 text-cyan-400 hover:text-cyan-300 transition-colors duration-300 text-sm font-mono">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        Live Demo
                                    </a>
                                    <a href="<?php echo htmlspecialchars($project['github_url']); ?>" class="flex items-center gap-2 text-purple-400 hover:text-purple-300 transition-colors duration-300 text-sm font-mono">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12c0 4.42 2.87 8.17 6.84 9.49.5.09.68-.22.68-.48v-1.7c-2.78.61-3.37-1.34-3.37-1.34-.46-1.16-1.12-1.47-1.12-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03A9.56 9.56 0 0112 6.8c.85 0 1.71.11 2.52.33 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0022 12c0-5.52-4.48-10-10-10z" />
                                        </svg>
                                        Code
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">Technical Skills</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-500 mx-auto"></div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php foreach ($skills as $index => $skill): ?>
                        <div class="bg-gray-900/50 p-6 rounded-xl border border-cyan-500/30 backdrop-blur-sm animate-on-scroll" data-animation="fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl"><?php echo isset($skill['icon']) ? htmlspecialchars($skill['icon']) : ''; ?></span>
                                <span class="text-cyan-400 font-bold"><?php echo $skill['level']; ?>%</span>
                            </div>
                            <h3 class="text-lg font-bold mb-4 text-gray-100"><?php echo htmlspecialchars($skill['name']); ?></h3>
                            <div class="w-full bg-gray-800 rounded-full h-2">
                                <div class="h-2 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full progress-bar" style="width: <?php echo $skill['level']; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-16 bg-gradient-to-r from-cyan-500/10 to-purple-500/10 p-8 rounded-2xl border border-cyan-500/30 backdrop-blur-sm animate-on-scroll" data-animation="fade-in">
                    <div class="grid md:grid-cols-3 gap-8 text-center">
                        <div>
                            <svg class="w-8 h-8 text-cyan-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2 text-cyan-400">Performance</h3>
                            <p class="text-gray-300">Optimized applications with lightning-fast load times and smooth interactions</p>
                        </div>
                        <div>
                            <svg class="w-8 h-8 text-purple-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2 text-purple-400">Scalability</h3>
                            <p class="text-gray-300">Architected systems designed to handle massive scale and growth</p>
                        </div>
                        <div>
                            <svg class="w-8 h-8 text-pink-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2 text-pink-400">Innovation</h3>
                            <p class="text-gray-300">Cutting-edge solutions that push the boundaries of what's possible</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">Get In Touch</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-500 mx-auto"></div>
                    <p class="text-xl text-gray-300 mt-6 max-w-2xl mx-auto">
                        Ready to build the future together? Let's connect and create something extraordinary.
                    </p>
                </div>
                <div class="grid lg:grid-cols-2 gap-12">
                    <div class="space-y-8 animate-on-scroll" data-animation="slide-in-left">
                        <div class="bg-gray-900/50 p-8 rounded-2xl border border-cyan-500/30 backdrop-blur-sm">
                            <h3 class="text-2xl font-bold mb-6 text-cyan-400">Contact Information</h3>
                            <div class="space-y-6">
                                <div class="flex items-center gap-4">
                                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <div>
                                        <p class="font-mono text-cyan-400">Email</p>
                                        <p class="text-gray-300">cyberpunk.dev@matrix.com</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12c0 4.42 2.87 8.17 6.84 9.49.5.09.68-.22.68-.48v-1.7c-2.78.61-3.37-1.34-3.37-1.34-.46-1.16-1.12-1.47-1.12-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03A9.56 9.56 0 0112 6.8c.85 0 1.71.11 2.52.33 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0022 12c0-5.52-4.48-10-10-10z" />
                                    </svg>
                                    <div>
                                        <p class="font-mono text-purple-400">GitHub</p>
                                        <p class="text-gray-300">github.com/cyberpunk-dev</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div>
                                        <p class="font-mono text-blue-400">LinkedIn</p>
                                        <p class="text-gray-300">linkedin.com/in/cyberpunk-dev</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-cyan-500/20 to-purple-500/20 p-6 rounded-xl border border-cyan-500/30 backdrop-blur-sm">
                            <h4 class="font-bold mb-2 text-cyan-400">Response Time</h4>
                            <p class="text-gray-300">Typically within 24 hours</p>
                            <div class="w-16 h-1 bg-gradient-to-r from-cyan-400 to-purple-500 mt-2"></div>
                        </div>
                    </div>
                    <div id="contact-form" class="space-y-6 animate-on-scroll" data-animation="slide-in-right">
                        <div>
                            <label class="block text-sm font-mono text-cyan-400 mb-2">Name</label>
                            <input id="name" type="text" class="w-full bg-gray-900 border border-cyan-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-cyan-400 focus:outline-none transition-colors" placeholder="Enter your name">
                        </div>
                        <div>
                            <label class="block text-sm font-mono text-cyan-400 mb-2">Email</label>
                            <input id="email" type="email" class="w-full bg-gray-900 border border-cyan-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-cyan-400 focus:outline-none transition-colors" placeholder="Enter your email">
                        </div>
                        <div>
                            <label class="block text-sm font-mono text-cyan-400 mb-2">Message</label>
                            <textarea id="message" rows="6" class="w-full bg-gray-900 border border-cyan-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-cyan-400 focus:outline-none transition-colors resize-none" placeholder="Tell me about your project..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-cyan-500 to-purple-600 text-black py-4 rounded-lg font-bold text-lg hover:from-cyan-400 hover:to-purple-500 transition-all duration-300">Send Message</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 border-t border-cyan-500/30">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">CYBERPUNK DEV</span>
                </div>
                <p class="text-gray-400 mb-6">Building the future, one line of code at a time.</p>
                <div class="flex justify-center space-x-6">
                    <a href="https://github.com/sisovin/cyberpunk-dev-php" class="text-cyan-400 hover:text-cyan-300 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12c0 4.42 2.87 8.17 6.84 9.49.5.09.68-.22.68-.48v-1.7c-2.78.61-3.37-1.34-3.37-1.34-.46-1.16-1.12-1.47-1.12-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03A9.56 9.56 0 0112 6.8c.85 0 1.71.11 2.52.33 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0022 12c0-5.52-4.48-10-10-10z" />
                        </svg>
                    </a>
                    <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </a>
                    <a href="#" class="text-purple-400 hover:text-purple-300 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </a>
                </div>
                <div class="mt-8 pt-8 border-t border-cyan-500/30">
                    <p class="text-gray-500 text-sm">© 2024 Cyberpunk Developer Portfolio. All systems operational.</p>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>