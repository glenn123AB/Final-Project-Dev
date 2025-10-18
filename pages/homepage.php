<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogCraft - Where Great Writing Happens</title>
    <link rel="stylesheet" href="../css/main.css">
    <meta name="description" content="BlogCraft - A sophisticated blogging platform where writers craft amazing content and readers discover quality stories. Join our community of passionate creators.">
  
  <script type="module" src="https://static.rocket.new/rocket-web.js?_cfg=https%3A%2F%2Fblogcraft9329back.builtwithrocket.new&_be=https%3A%2F%2Fapplication.rocket.new&_v=0.1.9"></script>
  <script type="module" src="https://static.rocket.new/rocket-shot.js?v=0.0.1"></script>
  </head>
<body class="bg-background">
    <header class="bg-white shadow-soft sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="homepage.html" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                        <span class="text-xl font-bold text-primary">BlogCraft</span>
                    </a>
                </div>
                <div class="hidden md:flex flex-1 max-w-lg mx-8">
                    <div class="relative w-full">
                        <input type="search" 
                               placeholder="Search posts, authors, topics..." 
                               class="input-field pl-10 pr-4"
                               aria-label="Search content">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="browse_posts.html" class="text-secondary-600 hover:text-primary transition-smooth">Browse</a>
                    <a href="write_post.html" class="text-secondary-600 hover:text-primary transition-smooth">Write</a>
                    <a href="author_dashboard.html" class="text-secondary-600 hover:text-primary transition-smooth">Dashboard</a>
                    <a href="user_profile.html" class="btn-secondary">Profile</a>
                    <a href="settings.html" class="btn-primary">Get Started</a>
                </div>
                <div class="md:hidden">
                    <button type="button" class="text-secondary-600 hover:text-primary p-2" aria-label="Open menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
    </header>
    <section style="background: linear-gradient(to bottom right, var(--color-primary-50), var(--color-accent-50)); padding: 5rem 0;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold text-text-primary mb-6">
                    Where Great Writing <span class="text-gradient">Happens</span>
                </h1>
                <p class="text-xl text-secondary-600 mb-8 max-w-3xl mx-auto">
                    Transform your ideas into compelling stories. Join a community of passionate writers and engaged readers on the platform that makes publishing beautiful.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="write_post.html" class="btn-primary text-lg px-8 py-4">Start Writing Today</a>
                    <a href="browse_posts.html" class="btn-secondary text-lg px-8 py-4">Explore Stories</a>
                </div>
            </div>
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-white rounded-xl p-6 shadow-soft">
                    <div class="text-3xl font-bold text-primary mb-2">12,847</div>
                    <div class="text-secondary-600">Active Writers</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-soft">
                    <div class="text-3xl font-bold text-primary mb-2">89,234</div>
                    <div class="text-secondary-600">Published Posts</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-soft">
                    <div class="text-3xl font-bold text-primary mb-2">2.4M</div>
                    <div class="text-secondary-600">Monthly Readers</div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-text-primary">Featured Stories</h2>
                <a href="browse_posts.html" class="text-primary hover:text-primary-700 font-semibold transition-smooth">View All →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <article class="card group cursor-pointer">
                    <div class="aspect-video mb-4 overflow-hidden rounded-lg">
                        <img src="https://images.unsplash.com/photo-1647353629593-6ce8870264a7" 
                             alt="Person typing on laptop with coffee cup nearby, representing modern digital writing"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             loading="lazy"
                             onerror="this.src='https://images.pexels.com/photos/7376/startup-photos.jpg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2'; this.onerror=null;">
                    </div>
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 bg-primary-100 text-primary-700 text-sm font-medium rounded-full">Technology</span>
                        <h3 class="text-xl font-semibold text-text-primary group-hover:text-primary transition-smooth">
                            The Future of Remote Work: Lessons from 2025
                        </h3>
                        <p class="text-secondary-600 line-clamp-3">
                            Exploring how remote work has evolved and what it means for the future of professional collaboration...
                        </p>
                        <div class="flex items-center space-x-3">
                            <img src="https://images.unsplash.com/photo-1584213447511-c0666b0d6950" 
                                 alt="Professional headshot of Sarah Chen, technology writer"
                                 class="w-8 h-8 rounded-full object-cover"
                                 loading="lazy"
                                 onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                            <div class="text-sm">
                                <span class="font-medium text-text-primary">Sarah Chen</span>
                                <span class="text-secondary-500"> • 5 min read</span>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Featured Post 2 -->
                <article class="card group cursor-pointer">
                    <div class="aspect-video mb-4 overflow-hidden rounded-lg">
                        <img src="https://images.unsplash.com/photo-1537716069347-b3a81eb09f24" 
                             alt="Creative workspace with art supplies and sketches scattered on desk"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             loading="lazy"
                             onerror="this.src='https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3'; this.onerror=null;">
                    </div>
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 bg-accent-100 text-accent-700 text-sm font-medium rounded-full">Creativity</span>
                        <h3 class="text-xl font-semibold text-text-primary group-hover:text-primary transition-smooth">
                            Unlocking Your Creative Potential: A Writer's Journey
                        </h3>
                        <p class="text-secondary-600 line-clamp-3">
                            Discover the habits and mindsets that successful writers use to maintain consistent creative output...
                        </p>
                        <div class="flex items-center space-x-3">
                            <img src="https://images.unsplash.com/photo-1692897432776-1fab0c5c2f4d" 
                                 alt="Professional headshot of Marcus Rodriguez, creativity coach and writer"
                                 class="w-8 h-8 rounded-full object-cover"
                                 loading="lazy"
                                 onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                            <div class="text-sm">
                                <span class="font-medium text-text-primary">Marcus Rodriguez</span>
                                <span class="text-secondary-500"> • 8 min read</span>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="card group cursor-pointer">
                    <div class="aspect-video mb-4 overflow-hidden rounded-lg">
                        <img src="https://images.unsplash.com/photo-1676277759168-b49f91fdc1e9" 
                             alt="Entrepreneur presenting business ideas to team in modern office setting"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             loading="lazy"
                             onerror="this.src='https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2'; this.onerror=null;">
                    </div>
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 bg-success-100 text-success-700 text-sm font-medium rounded-full">Business</span>
                        <h3 class="text-xl font-semibold text-text-primary group-hover:text-primary transition-smooth">
                            Building a Sustainable Startup in 2025
                        </h3>
                        <p class="text-secondary-600 line-clamp-3">
                            Key insights from successful entrepreneurs on creating businesses that thrive in today's economy...
                        </p>
                        <div class="flex items-center space-x-3">
                            <img src="https://images.unsplash.com/photo-1676245437710-235b3ad836a4" 
                                 alt="Professional headshot of David Kim, startup advisor and business writer"
                                 class="w-8 h-8 rounded-full object-cover"
                                 loading="lazy"
                                 onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                            <div class="text-sm">
                                <span class="font-medium text-text-primary">David Kim</span>
                                <span class="text-secondary-500"> • 12 min read</span>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <section class="py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-text-primary">Trending This Week</h2>
                <a href="browse_posts.html" class="text-primary hover:text-primary-700 font-semibold transition-smooth">See More →</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <article class="bg-white rounded-xl p-6 shadow-soft hover:shadow-elevated transition-shadow duration-300">
                    <div class="flex space-x-4">
                        <div style="flex-shrink: 0;">
                            <img src="https://images.unsplash.com/photo-1547321870-675cf91660d5" 
                                 alt="Close-up of hands typing on modern keyboard with ambient lighting"
                                 class="w-20 h-20 rounded-lg object-cover"
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1515378791036-0648a814c963?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3'; this.onerror=null;">
                        </div>
                        <div class="flex-1">
                            <span class="inline-block px-2 py-1 bg-error-100 text-error-700 text-xs font-medium rounded-full mb-2">Trending</span>
                            <h3 class="text-lg font-semibold text-text-primary mb-2 hover:text-primary transition-smooth cursor-pointer">
                                The Art of Minimalist Writing: Less is More
                            </h3>
                            <div class="flex items-center text-sm text-secondary-500">
                                <span>Emma Watson</span>
                                <span class="mx-2">•</span>
                                <span>2.3k views</span>
                                <span class="mx-2">•</span>
                                <span>6 min read</span>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Trending Post 2 -->
                <article class="bg-white rounded-xl p-6 shadow-soft hover:shadow-elevated transition-shadow duration-300">
                    <div class="flex space-x-4">
                        <div style="flex-shrink: 0;">
                            <img src="https://images.unsplash.com/photo-1595850434866-49af768f27c3" 
                                 alt="Team collaboration session with sticky notes and brainstorming materials"
                                 class="w-20 h-20 rounded-lg object-cover"
                                 loading="lazy"
                                 onerror="this.src='https://images.pixabay.com/photo/2015/07/17/22/43/student-849825_1280.jpg'; this.onerror=null;">
                        </div>
                        <div class="flex-1">
                            <span class="inline-block px-2 py-1 bg-error-100 text-error-700 text-xs font-medium rounded-full mb-2">Trending</span>
                            <h3 class="text-lg font-semibold text-text-primary mb-2 hover:text-primary transition-smooth cursor-pointer">
                                Collaborative Writing: Tools and Techniques
                            </h3>
                            <div class="flex items-center text-sm text-secondary-500">
                                <span>Alex Thompson</span>
                                <span class="mx-2">•</span>
                                <span>1.8k views</span>
                                <span class="mx-2">•</span>
                                <span>4 min read</span>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Author Spotlights -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-text-primary mb-4">Featured Authors</h2>
                <p class="text-lg text-secondary-600">Meet the writers inspiring our community</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Author 1 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1587403655231-b1734312903f" 
                             alt="Professional portrait of Jessica Martinez, award-winning technology journalist"
                             class="w-24 h-24 rounded-full mx-auto object-cover shadow-elevated"
                             loading="lazy"
                             onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                        <div class="absolute" style="bottom: -0.5rem; right: -0.5rem; background-color: var(--color-primary); color: white; border-radius: 50%; padding: 0.5rem;">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-text-primary mb-2">Jessica Martinez</h3>
                    <p class="text-secondary-600 mb-4">Tech Journalist & Innovation Writer</p>
                    <div class="flex justify-center space-x-4 text-sm text-secondary-500 mb-4">
                        <span>127 Posts</span>
                        <span>•</span>
                        <span>45k Followers</span>
                    </div>
                    <a href="user_profile.html" class="btn-secondary text-sm">View Profile</a>
                </div>

                <!-- Author 2 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1676245437710-235b3ad836a4" 
                             alt="Professional portrait of Michael Chen, bestselling business author"
                             class="w-24 h-24 rounded-full mx-auto object-cover shadow-elevated"
                             loading="lazy"
                             onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                        <div class="absolute" style="bottom: -0.5rem; right: -0.5rem; background-color: var(--color-primary); color: white; border-radius: 50%; padding: 0.5rem;">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-text-primary mb-2">Michael Chen</h3>
                    <p class="text-secondary-600 mb-4">Business Strategy & Leadership</p>
                    <div class="flex justify-center space-x-4 text-sm text-secondary-500 mb-4">
                        <span>89 Posts</span>
                        <span>•</span>
                        <span>32k Followers</span>
                    </div>
                    <a href="user_profile.html" class="btn-secondary text-sm">View Profile</a>
                </div>

                <!-- Author 3 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1695137359490-715b20eaed2b" 
                             alt="Professional portrait of Rachel Green, lifestyle and wellness writer"
                             class="w-24 h-24 rounded-full mx-auto object-cover shadow-elevated"
                             loading="lazy"
                             onerror="this.src='https://images.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; this.onerror=null;">
                        <div class="absolute" style="bottom: -0.5rem; right: -0.5rem; background-color: var(--color-primary); color: white; border-radius: 50%; padding: 0.5rem;">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-text-primary mb-2">Rachel Green</h3>
                    <p class="text-secondary-600 mb-4">Lifestyle & Wellness Expert</p>
                    <div class="flex justify-center space-x-4 text-sm text-secondary-500 mb-4">
                        <span>203 Posts</span>
                        <span>•</span>
                        <span>67k Followers</span>
                    </div>
                    <a href="user_profile.html" class="btn-secondary text-sm">View Profile</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Signup -->
    <section style="padding: 4rem 0; background: linear-gradient(to right, var(--color-primary), var(--color-primary-700));">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Stay Inspired</h2>
            <p class="text-xl text-primary-100 mb-8">Get the best stories and writing tips delivered to your inbox weekly</p>
            <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                <input type="email" 
                       placeholder="Enter your email address" 
                       style="flex: 1; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 0; color: var(--color-text-primary);"
                       aria-label="Email address for newsletter subscription">
                <button type="submit" style="background-color: white; color: var(--color-primary); padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; border: none; cursor: pointer; transition: all 250ms ease-out;" 
                        onmouseover="this.style.backgroundColor='var(--color-primary-50)'"
                        onmouseout="this.style.backgroundColor='white'">
                    Subscribe
                </button>
            </div>
            <p class="text-sm text-primary-100 mt-4">No spam, unsubscribe anytime</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div style="grid-column: span 2;">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-8 h-8 text-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                        <span class="text-xl font-bold">BlogCraft</span>
                    </div>
                    <p class="text-secondary-300 mb-4" style="max-width: 28rem;">
                        Empowering writers and readers through a platform that celebrates quality content and meaningful connections.
                    </p>
                    <div class="flex space-x-4">
                        <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth" aria-label="Follow us on Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                            </svg>
                        </a>
                        <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth" aria-label="Follow us on LinkedIn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
                                <circle cx="4" cy="4" r="2"/>
                            </svg>
                        </a>
                        <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth" aria-label="Follow us on Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Platform</h3>
                    <ul class="space-y-2">
                        <li><a href="write_post.html" class="text-secondary-300 hover:text-white transition-smooth">Write</a></li>
                        <li><a href="browse_posts.html" class="text-secondary-300 hover:text-white transition-smooth">Browse</a></li>
                        <li><a href="author_dashboard.html" class="text-secondary-300 hover:text-white transition-smooth">Dashboard</a></li>
                        <li><a href="user_profile.html" class="text-secondary-300 hover:text-white transition-smooth">Profile</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="javascript:void(0)" class="text-secondary-300 hover:text-white transition-smooth">Help Center</a></li>
                        <li><a href="javascript:void(0)" class="text-secondary-300 hover:text-white transition-smooth">Writing Guide</a></li>
                        <li><a href="javascript:void(0)" class="text-secondary-300 hover:text-white transition-smooth">Community</a></li>
                        <li><a href="settings.html" class="text-secondary-300 hover:text-white transition-smooth">Settings</a></li>
                    </ul>
                </div>
            </div>

            <div style="border-top: 1px solid var(--color-secondary-600); margin-top: 2rem; padding-top: 2rem;" class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-secondary-400">© 2025 BlogCraft. All Rights Reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth">Privacy Policy</a>
                    <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth">Terms of Service</a>
                    <a href="javascript:void(0)" class="text-secondary-400 hover:text-white transition-smooth">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 z-40">
        <a href="write_post.html" 
           class="bg-primary hover:bg-primary-700 text-white p-4 rounded-full shadow-elevated hover:shadow-lg transition-all duration-300 group"
           aria-label="Start writing a new post">
            <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </a>
    </div>
<script id="dhws-dataInjector" src="../public/dhws-data-injector.js"></script>
</body>
</html>