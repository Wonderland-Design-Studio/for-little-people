<?php
/**
 * For Little People â€” Front Page Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri = get_template_directory_uri();
get_header();
?>
    <header id="hero" data-active-slide="0">
        <div class="hero-overlay">
            <!-- Radial Gradient Background for Slide 0 -->
            <div class="hero-christmas-video" aria-hidden="true"></div>
            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Rainbow.png'); ?>" alt="Rainbow background" width="1280" height="426" fetchpriority="low" class="hero-rainbow skip-lazy" loading="eager" data-no-lazy="1">
            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/daisy.png'); ?>" alt="Daisy background" width="1536" height="1024" fetchpriority="low" class="hero-daisy skip-lazy" loading="eager" data-no-lazy="1">
        </div>
        
        <!-- Hero Characters -->
        <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/christmas-characters.png'); ?>" alt="Christmas Characters" width="1024" height="830" fetchpriority="high" class="hero-christmas-chars skip-lazy" loading="eager" data-no-lazy="1">
        <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/layla-character.png'); ?>" alt="Layla Character" width="342" height="536" fetchpriority="low" class="hero-layla skip-lazy" loading="eager" data-no-lazy="1">
        <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Bee2.png'); ?>" alt="Bee Character" width="1050" height="1167" fetchpriority="low" class="hero-bee skip-lazy" loading="eager" data-no-lazy="1">
        
        <!-- New Inspirational Floating Decors -->
        <svg class="floating-decor cute-flower" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <path d="M50,0 Q55,40 100,50 Q55,60 50,100 Q45,60 0,50 Q45,40 50,0" fill="#71c3d9"/>
            <circle cx="50" cy="50" r="15" fill="#fbc4d4"/>
        </svg>
        <svg class="floating-decor cute-sun" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <!-- Colorful Rays -->
            <line x1="50" y1="10" x2="50" y2="25" stroke="#fbc4d4" stroke-width="8" stroke-linecap="round"/>
            <line x1="50" y1="90" x2="50" y2="75" stroke="#9bd3e6" stroke-width="8" stroke-linecap="round"/>
            <line x1="10" y1="50" x2="25" y2="50" stroke="#e87171" stroke-width="8" stroke-linecap="round"/>
            <line x1="90" y1="50" x2="75" y2="50" stroke="#f79c2a" stroke-width="8" stroke-linecap="round"/>
            <line x1="22" y1="22" x2="33" y2="33" stroke="#a3d9a5" stroke-width="8" stroke-linecap="round"/>
            <line x1="78" y1="78" x2="67" y2="67" stroke="#eadecd" stroke-width="8" stroke-linecap="round"/>
            <line x1="22" y1="78" x2="33" y2="67" stroke="#ffda6a" stroke-width="8" stroke-linecap="round"/>
            <line x1="78" y1="22" x2="67" y2="33" stroke="#f8c8d8" stroke-width="8" stroke-linecap="round"/>
            <!-- Happy Face -->
            <circle cx="50" cy="50" r="22" fill="#f79c2a"/>
            <circle cx="43" cy="45" r="3" fill="#333"/>
            <circle cx="57" cy="45" r="3" fill="#333"/>
            <path d="M40 54 Q50 64 60 54" stroke="#e84e1b" stroke-width="3" stroke-linecap="round" fill="none"/>
        </svg>
        <svg class="floating-decor cute-star" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" fill="#ffcb05"/>
        </svg>

        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" width="451" height="234" fetchpriority="high" class="hero-text-clouds skip-lazy" loading="eager" data-no-lazy="1">
                    <div class="hero-content-inner">
                        
                        <div class="hero-socials-top" style="display: flex; gap: 16px; margin-bottom: 28px; position: relative; z-index: 2;">
                            <a href="https://www.facebook.com/people/For-Little-People/61577402139390/" target="_blank" class="social-icon" title="Facebook" style="width: 54px; height: 54px;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/></svg>
                            </a>
                            <a href="https://www.instagram.com/for_little_people?igsh=c2t0NjdrOG5rNGho&utm_source=qr" target="_blank" class="social-icon" title="Instagram" style="width: 54px; height: 54px;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="https://www.tiktok.com/@for.little.people?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon" title="TikTok">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 15.68a6.34 6.34 0 0 0 6.27 6.36 6.34 6.34 0 0 0 6.27-6.36v-6.9a8.16 8.16 0 0 0 4.46 1.34v-3.43a4.78 4.78 0 0 1-2.41-.01z"/></svg>
                            </a>
                            <a href="https://www.youtube.com/@for_little_people_sa" target="_blank" class="social-icon" title="YouTube">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                            </a>
                        </div>

                        <div class="hero-text-slider">
                            <!-- Slide 0: Christmas Book (First Slide) -->
                            <div class="hero-text-slide active" id="heroTextSlide0">
                                <div class="christmas-text-only-box">
                                    <div class="christmas-text-gradient" aria-hidden="true"></div>
                                    <h1>The magic of Christmas lives in every little heart.</h1>
                                    <p class="subheadline">Celebrating love, wonder, and the joyful spirit of togetherness with our Christmas storybook</p>
                                </div>
                                
                                <div class="hero-actions">
                                    <button class="btn btn-primary" onclick="openBook4Modal()">The Perfect Christmas</button>
                                    <a href="https://www.youtube.com/@for_little_people_sa?sub_confirmation=1" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                        Watch Animated Stories
                                    </a>
                                </div>
                            </div>

                            <!-- Slide 1: Layla -->
                            <div class="hero-text-slide" id="heroTextSlide1">
                                <div class="layla-text-only-box">
                                    <div class="layla-text-gradient" aria-hidden="true"></div>
                                    <h1>We are here for the little people with big dreams.</h1>
                                    <p class="subheadline">Fostering creativity, kindness, and independence from an early age</p>
                                </div>
                                
                                <div class="hero-actions">
                                    <button class="btn btn-primary" onclick="toggleModal()">Join our book club</button>
                                    <a href="https://www.youtube.com/@for_little_people_sa?sub_confirmation=1" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                        Subscribe to Channel
                                    </a>
                                </div>
                            </div>

                            <!-- Slide 2: Bumble the Bee -->
                            <div class="hero-text-slide" id="heroTextSlide2">
                                <div class="bee-text-only-box">
                                    <div class="bee-text-gradient" aria-hidden="true"></div>
                                    <h1>Every little person has a unique and joyful buzz.</h1>
                                    <p class="subheadline">Celebrating courage, friendship, and discovering the sweet magic of being yourself</p>
                                </div>
                                
                                <div class="hero-actions">
                                    <button class="btn btn-primary" onclick="openBook3Modal()">Meet Bumble the Bee</button>
                                    <a href="https://www.youtube.com/@for_little_people_sa?sub_confirmation=1" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                        Watch Animated Stories
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-video-box">
                    <div class="video-wrapper">
                        <div class="video-container" style="background: #053C37 url('https://i.ytimg.com/vi/239aUeguorw/hqdefault.jpg') center/cover no-repeat;">
                            <iframe 
                                src="https://www.youtube-nocookie.com/embed/239aUeguorw?rel=0&playsinline=1" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="eager">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Hero Carousel Navigation Controls & Visual Dots -->
        <div class="hero-carousel-controls" aria-label="Hero slide navigation">
            <button type="button" class="hero-arrow-btn" id="heroPrevBtn" onclick="prevHeroSlide()" aria-label="Previous slide" title="Previous slide">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>

            <div class="hero-dots-group" role="tablist" aria-label="Hero slides">
                <button type="button" class="hero-dot-btn active" data-slide="0" id="heroDot0" onclick="goToHeroSlide(0)" role="tab" aria-selected="true" aria-label="Jump to Slide 1: Christmas Book" aria-current="true">
                    <span class="hero-dot-pill"></span>
                    <span class="hero-dot-text">Christmas</span>
                </button>
                <button type="button" class="hero-dot-btn" data-slide="1" id="heroDot1" onclick="goToHeroSlide(1)" role="tab" aria-selected="false" aria-label="Jump to Slide 2: Layla">
                    <span class="hero-dot-pill"></span>
                    <span class="hero-dot-text">Layla</span>
                </button>
                <button type="button" class="hero-dot-btn" data-slide="2" id="heroDot2" onclick="goToHeroSlide(2)" role="tab" aria-selected="false" aria-label="Jump to Slide 3: Bumble the Bee">
                    <span class="hero-dot-pill"></span>
                    <span class="hero-dot-text">Bumble</span>
                </button>
            </div>

            <button type="button" class="hero-arrow-btn" id="heroNextBtn" onclick="nextHeroSlide()" aria-label="Next slide" title="Next slide">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>
    </header>

    <main>
        <!-- Our Story Section -->
        <section id="our-story" style="background: linear-gradient(135deg, #e87171 0%, #ffb284 100%); position: relative; padding: 100px 0; z-index: 5;">
            <!-- Floating Decorations -->
            <svg class="floating-decor decor-1" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 0C54.4 18.5 68.5 32.6 87 37C68.5 41.4 54.4 55.5 50 74C45.6 55.5 31.5 41.4 13 37C31.5 32.6 45.6 18.5 50 0Z" fill="#71c3d9"/>
            </svg>
            <svg class="floating-decor decor-2" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="25" fill="#f79c2a"/>
                <path d="M50 10L50 20M50 80L50 90M10 50L20 50M80 50L90 50M22 22L29 29M71 71L78 78M22 78L29 71M71 22L78 29" stroke="#93cddc" stroke-width="6" stroke-linecap="round"/>
                <!-- Cute Face -->
                <circle cx="42" cy="45" r="3" fill="#333"/>
                <circle cx="58" cy="45" r="3" fill="#333"/>
                <path d="M42 55Q50 62 58 55" stroke="#e84e1b" stroke-width="3" stroke-linecap="round" fill="none"/>
            </svg>
            <svg class="floating-decor decor-3" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M25 0L30 15L45 20L30 25L25 40L20 25L5 20L20 15L25 0Z" fill="#ffcb05"/>
            </svg>

            <div class="container">
                <div class="section-header" style="margin-bottom: 64px; position: relative;">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="story-clouds skip-lazy" loading="eager" data-no-lazy="1">
                    <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Our story</h2>
                    <p style="color: var(--text-dark); opacity: 0.8; font-size: 1.1rem; position: relative; z-index: 2;">A little bit of magic, a lot of love.</p>
                </div>
                
                <div class="story-grid">
                    <!-- Card 1 -->
                    <div class="story-card" onclick="openStoryModal()" style="cursor: pointer;" title="Read Our Story">
                        <div class="story-card-img">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Baby.jpg'); ?>" alt="Our story" class="story-photo" loading="eager" decoding="async" data-no-lazy="1">
                        </div>
                        <div class="story-card-content">
                            <h3 class="story-card-title">Our story</h3>
                            <span class="story-card-subtitle">We're here for the little ones with big dreams</span>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div class="story-card" onclick="openMissionModal()" style="cursor: pointer;" title="Read Our Mission & Vision">
                        <div class="story-card-img" style="background-color: #fdf8e4;">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/final-logo-Trademark-.png'); ?>" alt="Our mission & vision logo" class="mission-logo skip-lazy" loading="eager" data-no-lazy="1">
                        </div>
                        <div class="story-card-content">
                            <h3 class="story-card-title">Our mission & vision</h3>
                            <span class="story-card-subtitle">At For Little People, our vision is to create a world where every child feels valued</span>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div class="story-card" onclick="openDrivesModal()" style="cursor: pointer;" title="Read What Drives Us">
                        <div class="story-card-img">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Group1.jpeg'); ?>" alt="What drives us" class="story-photo boy-photo" loading="eager" decoding="async" data-no-lazy="1">
                        </div>
                        <div class="story-card-content">
                            <h3 class="story-card-title">What drives us</h3>
                            <span class="story-card-subtitle">Everything we do is guided by a simple belief: every child deserves the opportunity to thrive.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Four Pillars Section -->
        <section id="core-pillars" style="background: linear-gradient(135deg, #f5effc 0%, #e3d5f2 100%); position: relative; padding: 100px 0; z-index: 4;">
            <div class="container">
                <div class="section-header" style="margin-bottom: 64px; position: relative;">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="heading-clouds-center skip-lazy" style="opacity: 0.6; width: 650px;" loading="eager" data-no-lazy="1">
                    <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Our Four Core Pillars</h2>
                </div>
                
                <div class="pillars-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; z-index: 2;">
                    <!-- Pillar 1 -->
                    <div class="card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div style="width: 56px; height: 56px; background-color: #ffb284; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; color: #1a1a1a;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
                        <h3 style="color: var(--text-dark); margin-bottom: 16px; font-size: 1.35rem;">Family</h3>
                        <p style="color: var(--text-gray); font-size: 0.95rem; line-height: 1.6;">Family is the foundation of a child's emotional and social development. This pillar focuses on stories and content that celebrate love, connection, respect, and healthy relationships within families. Through relatable characters and everyday experiences, children learn the importance of kindness, communication, and supporting one another.</p>
                    </div>
                    <!-- Pillar 2 -->
                    <div class="card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div style="width: 56px; height: 56px; background-color: #abc9d4; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; color: #1a1a1a;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </div>
                        <h3 style="color: var(--text-dark); margin-bottom: 16px; font-size: 1.35rem;">Self-Reliance</h3>
                        <p style="color: var(--text-gray); font-size: 0.95rem; line-height: 1.6;">This pillar encourages children to develop independence, confidence, and problem-solving skills. Through empowering stories and lessons, children are guided to trust their abilities, take initiative, and understand that they are capable of overcoming challenges and making positive choices.</p>
                    </div>
                    <!-- Pillar 3 -->
                    <div class="card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div style="width: 56px; height: 56px; background-color: #ecd599; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; color: #1a1a1a;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
                        </div>
                        <h3 style="color: var(--text-dark); margin-bottom: 16px; font-size: 1.35rem;">Education</h3>
                        <p style="color: var(--text-gray); font-size: 0.95rem; line-height: 1.6;">Education is presented as an exciting journey of discovery and growth. This pillar promotes curiosity, learning, creativity, and critical thinking. The content supports children in developing important academic and life skills while nurturing a love for learning that extends beyond the classroom.</p>
                    </div>
                    <!-- Pillar 4 -->
                    <div class="card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div style="width: 56px; height: 56px; background-color: #f8c8d8; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; color: #1a1a1a;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
                        </div>
                        <h3 style="color: var(--text-dark); margin-bottom: 16px; font-size: 1.35rem;">Positive self image</h3>
                        <p style="color: var(--text-gray); font-size: 0.95rem; line-height: 1.6;">Positive self-image focuses on helping children appreciate and value who they are. Through uplifting stories and affirming messages, this pillar teaches children to embrace their uniqueness, build self-confidence, and develop a strong sense of self-worth.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Books Section -->
        <section id="our-books" style="background: 
            url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E&quot;),
            radial-gradient(ellipse at 100% 40%, rgba(100, 168, 160, 0.4) 0%, transparent 60%),
            linear-gradient(120deg, #dcece3 0%, #c4e0d7 100%);">
            <div class="container">
                <div class="books-layout-flex" style="display: flex; align-items: center; justify-content: space-between; gap: 60px; flex-wrap: wrap;">
                    <div class="books-intro">
                        <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="heading-clouds-left skip-lazy" style="left: -20px;" loading="eager" data-no-lazy="1">
                        <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Our books</h2>
                        <p style="color: var(--text-gray); position: relative; z-index: 2; font-size: 1.1rem; line-height: 1.7;">Read our books and unlock your imagination</p>
                        <div class="books-intro-actions" style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; position: relative; z-index: 2;">
                            <button type="button" onclick="openBook4Modal()" class="btn btn-primary">Order Now</button>
                        </div>
                    </div>
                    <div class="gallery-grid" style="flex: 2.2; min-width: 0; width: 100%; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; position: relative; z-index: 10;">
                        <!-- Book 1: The Perfect Christmas (First on the left) -->
                        <div class="gallery-item" onclick="openBook4Modal()" style="cursor: pointer;" title="Read about The Perfect Christmas">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/ThePerfectChristmas_cover.png?v=202611120700'); ?>" alt="The Perfect Christmas" width="548" height="616" loading="eager" data-no-lazy="1" class="skip-lazy wp-image-visible book-cover-christmas">
                        </div>
                        <!-- Book 2: I Am Beautiful -->
                        <div class="gallery-item" onclick="openBook1Modal()" style="cursor: pointer;" title="Read about I Am Beautiful">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Iambeautiful_cover.png'); ?>" alt="I Am Beautiful" width="548" height="616" loading="eager" data-no-lazy="1" class="skip-lazy wp-image-visible">
                        </div>
                        <!-- Book 3: The Hundred Dresses -->
                        <div class="gallery-item" onclick="openBook2Modal()" style="cursor: pointer;" title="Read about The Hundred Dresses">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/HundredDresses_cover.png'); ?>" alt="The Hundred Dresses" width="548" height="616" loading="eager" data-no-lazy="1" class="skip-lazy wp-image-visible">
                        </div>
                        <!-- Book 4: Bumble the Bee -->
                        <div class="gallery-item" onclick="openBook3Modal()" style="cursor: pointer;" title="Read about BumbleBee">
                            <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/BumbleBee_cover.png'); ?>" alt="BumbleBee" width="548" height="616" loading="eager" data-no-lazy="1" class="skip-lazy wp-image-visible">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Animations Section -->
        <section id="our-animations" style="background-color: #fdf8e4; position: relative;">
            <div class="container">
                <div class="section-header" style="margin-bottom: 48px; position: relative;">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="heading-clouds-center skip-lazy" loading="eager" data-no-lazy="1">
                    <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Our animations</h2>
                    <p style="color: var(--text-gray); position: relative; z-index: 2; font-size: 1.1rem;">Watch our stories come to life!</p>
                </div>
                
                <div style="max-width: 800px; margin: 0 auto; position: relative; z-index: 2;">
                    <div class="video-wrapper">
                        <div class="video-container" style="background: #000 url('https://i.ytimg.com/vi/6ULSAAkcXmI/hqdefault.jpg') center/cover no-repeat;">
                            <iframe 
                                data-src="https://www.youtube-nocookie.com/embed/6ULSAAkcXmI?rel=0&playsinline=1" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>

                <!-- More Animations Gallery -->
                <h3 style="text-align: center; margin-top: 60px; font-size: 1.5rem; color: var(--text-dark); position: relative; z-index: 2;">More from our channel</h3>
                <div class="video-gallery">
                    <div class="video-wrapper">
                        <div class="video-container" style="background: #000 url('https://i.ytimg.com/vi/rKeBjoTQDlc/hqdefault.jpg') center/cover no-repeat;">
                            <iframe data-src="https://www.youtube-nocookie.com/embed/rKeBjoTQDlc?rel=0&playsinline=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="lazy"></iframe>
                        </div>
                    </div>
                    <div class="video-wrapper">
                        <div class="video-container" style="background: #000 url('https://i.ytimg.com/vi/QRfK17Z4u74/hqdefault.jpg') center/cover no-repeat;">
                            <iframe data-src="https://www.youtube-nocookie.com/embed/QRfK17Z4u74?rel=0&playsinline=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="lazy"></iframe>
                        </div>
                    </div>
                    <div class="video-wrapper">
                        <div class="video-container" style="background: #000 url('https://i.ytimg.com/vi/i1XtJr29aLM/hqdefault.jpg') center/cover no-repeat;">
                            <iframe data-src="https://www.youtube-nocookie.com/embed/i1XtJr29aLM?rel=0&playsinline=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 48px; position: relative; z-index: 2;">
                    <a href="https://youtube.com/@for_little_people_sa?si=_BJ7cRcg-U7UcW7y" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; font-size: 1.1rem; padding: 14px 32px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        Visit Our YouTube Channel
                    </a>
                </div>
            </div>
        </section>

        
        <!-- Our News & Media Publications Section -->
        <section id="our-news" style="background: linear-gradient(135deg, #fff7ee 0%, #fef0ea 50%, #f6eefc 100%); position: relative; padding: 100px 0; z-index: 3;">
            <!-- Floating Decorations -->
            <svg class="floating-decor cute-flower" style="top: 8%; left: 4%; width: 70px;" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <path d="M50,0 Q55,40 100,50 Q55,60 50,100 Q45,60 0,50 Q45,40 50,0" fill="#fbc4d4"/>
                <circle cx="50" cy="50" r="15" fill="#ffd166"/>
            </svg>
            <svg class="floating-decor cute-star" style="bottom: 12%; right: 6%; width: 45px;" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 5 L60 40 L95 50 L60 60 L50 95 L40 60 L5 50 L40 40 Z" fill="#71c3d9"/>
            </svg>

            <div class="container">
                <div class="section-header" style="margin-bottom: 56px; position: relative;">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="heading-clouds-center skip-lazy" loading="eager" data-no-lazy="1">
                    <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Our news</h2>
                    <p style="color: var(--text-gray); position: relative; z-index: 2; font-size: 1.1rem;">Stories, press features, and media spotlights on For Little People.</p>
                </div>

                <div class="news-grid">
                    <!-- Article 1: The Star -->
                    <article class="news-card" data-article="1">
                        <div class="news-card-banner">
                            <img src="<?php echo esc_url($theme_uri . '/flp-assets/news/news_5.jpg'); ?>" alt="Thabisile Sambo - For Little People in The Star" class="news-card-img" loading="eager">
                            <span class="news-tag">
                                <span>🌟</span> Launch Spotlight
                            </span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span class="news-outlet">The Star</span>
                                <span>•</span>
                                <span>Books &amp; Publishing</span>
                            </div>
                            <h3 class="news-title">
                                <a href="https://thestar.co.za/entertainment/books/2026-04-23-new-childrens-publisher-launches-with-three-essential-books-on-self-worth/" target="_blank" rel="noopener noreferrer">
                                    New children’s publisher launches with three essential books on self-worth
                                </a>
                            </h3>
                            <p class="news-excerpt">
                                Children's publisher For Little People makes its retail debut at Exclusive Books with three foundational titles: <em>“I Am Beautiful and So Are You!”</em>, <em>“The Story of Bumble the Bee”</em>, and <em>“The Story of a Hundred Dresses”</em>. Founder Thabisile Sambo shares her vision for cultural representation, confidence, and self-worth.
                            </p>
                            <a href="https://thestar.co.za/entertainment/books/2026-04-23-new-childrens-publisher-launches-with-three-essential-books-on-self-worth/" target="_blank" rel="noopener noreferrer" class="news-link">
                                <span>Read on The Star</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            </a>
                        </div>
                    </article>

                    <!-- Article 2: Glamour South Africa -->
                    <article class="news-card" data-article="2">
                        <div class="news-card-banner">
                            <img src="<?php echo esc_url($theme_uri . '/flp-assets/news/glamour_hero.webp'); ?>" alt="Heritage begins with the stories we tell our children - Glamour" class="news-card-img" loading="eager">
                            <span class="news-tag">
                                <span>✨</span> Culture Feature
                            </span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span class="news-outlet">Glamour South Africa</span>
                                <span>•</span>
                                <span>Lifestyle &amp; Heritage</span>
                            </div>
                            <h3 class="news-title">
                                <a href="https://www.glamour.co.za/lifestyle/heritage-begins-with-the-stories-we-tell-our-children-b0e49352-7dc1-4bbf-8270-dc82e4853591" target="_blank" rel="noopener noreferrer">
                                    Heritage begins with the stories we tell our children
                                </a>
                            </h3>
                            <p class="news-excerpt">
                                “When a child recognises their hair, name, family, culture or even something as small as the food they eat in a story, it tells them that they too belong.” Thabisile Sambo discusses why heritage is an everyday collection of memories, and how For Little People puts affirming books into young hands.
                            </p>
                            <a href="https://www.glamour.co.za/lifestyle/heritage-begins-with-the-stories-we-tell-our-children-b0e49352-7dc1-4bbf-8270-dc82e4853591" target="_blank" rel="noopener noreferrer" class="news-link">
                                <span>Read on Glamour</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            </a>
                        </div>
                    </article>

                    <!-- Article 3: Sunday World -->
                    <article class="news-card" data-article="3">
                        <div class="news-card-banner">
                            <img src="<?php echo esc_url($theme_uri . '/flp-assets/news/news_2.jpeg'); ?>" alt="How books can help children learn about heritage - Sunday World" class="news-card-img" loading="eager">
                            <span class="news-tag">
                                <span>📰</span> National Press
                            </span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span class="news-outlet">Sunday World</span>
                                <span>•</span>
                                <span>Culture &amp; Identity</span>
                            </div>
                            <h3 class="news-title">
                                <a href="https://sundayworld.co.za/lifestyle/how-books-can-help-children-learn-about-heritage-culture-and-identity/" target="_blank" rel="noopener noreferrer">
                                    How books can help children learn about heritage, culture and identity
                                </a>
                            </h3>
                            <p class="news-excerpt">
                                Before children can explain complex concepts, they learn from the stories they hear. Sunday World features Thabisile Sambo on how books, family conversations, and bedtime traditions help children understand where they come from and celebrate their cultural roots.
                            </p>
                            <a href="https://sundayworld.co.za/lifestyle/how-books-can-help-children-learn-about-heritage-culture-and-identity/" target="_blank" rel="noopener noreferrer" class="news-link">
                                <span>Read on Sunday World</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            </a>
                        </div>
                    </article>

                    <!-- Article 4: DRUM / News24 -->
                    <article class="news-card" data-article="4">
                        <div class="news-card-banner">
                            <img src="<?php echo esc_url($theme_uri . '/flp-assets/news/news_2.jpeg'); ?>" alt="Thabisile Sambo - DRUM News24 Inspiration" class="news-card-img" loading="eager">
                            <span class="news-tag">
                                <span>🎙️</span> Inspiration Spotlight
                            </span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span class="news-outlet">DRUM / News24</span>
                                <span>•</span>
                                <span>Inspiration &amp; Parenting</span>
                            </div>
                            <h3 class="news-title">
                                <a href="https://www.news24.com/drum/inspiration/childrens-book-author-thabisile-sambo-turns-bedtime-stories-into-a-powerful-bonding-session-20260423-0536" target="_blank" rel="noopener noreferrer">
                                    Children’s book author Thabisile Sambo turns bedtime stories into a powerful bonding session
                                </a>
                            </h3>
                            <p class="news-excerpt">
                                How a mother's search for inclusive books and toys that authentically mirrored her daughter turned into a movement. DRUM highlights how Thabisile Sambo transformed evening bedtime routines into an inspiring publishing house where children of color are heroes on every page.
                            </p>
                            <a href="https://www.news24.com/drum/inspiration/childrens-book-author-thabisile-sambo-turns-bedtime-stories-into-a-powerful-bonding-session-20260423-0536" target="_blank" rel="noopener noreferrer" class="news-link">
                                <span>Read on DRUM / News24</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            </a>
                        </div>
                    </article>

                    <!-- Article 5: The Citizen / Carletonville Herald -->
                    <article class="news-card" data-article="5">
                        <div class="news-card-banner">
                            <img src="<?php echo esc_url($theme_uri . '/flp-assets/news/news_4.jpg'); ?>" alt="Heritage begins with the stories we tell our children - The Citizen" class="news-card-img" loading="eager">
                            <span class="news-tag">
                                <span>📚</span> Regional Feature
                            </span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span class="news-outlet">The Citizen / Carletonville Herald</span>
                                <span>•</span>
                                <span>Education &amp; Community</span>
                            </div>
                            <h3 class="news-title">
                                <a href="https://www.citizen.co.za/carletonville-herald/news/news-news/2026/09/28/heritage-begins-with-the-stories-we-tell-our-children/" target="_blank" rel="noopener noreferrer">
                                    Heritage begins with the stories we tell our children
                                </a>
                            </h3>
                            <p class="news-excerpt">
                                An exploration of how daily storytelling, cultural dress, and representative literature lay the foundation for young minds. Spotlighting For Little People’s interactive titles that teach counting, cultural discovery, and self-confidence across South Africa.
                            </p>
                            <a href="https://www.citizen.co.za/carletonville-herald/news/news-news/2026/09/28/heritage-begins-with-the-stories-we-tell-our-children/" target="_blank" rel="noopener noreferrer" class="news-link">
                                <span>Read on The Citizen</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            </a>
                        </div>
                    </article>
                </div>

                <!-- Media Inquiries Callout -->
                <div class="news-press-banner">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--primary-yellow); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
                            📣
                        </div>
                        <div>
                            <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">Media &amp; Press Inquiries</h4>
                            <p style="color: var(--text-gray); font-size: 0.95rem; margin: 0;">Interested in featuring For Little People, interviewing our team, or reviewing our books?</p>
                        </div>
                    </div>
                    <a href="mailto:admin@forlittlepeople.co.za?subject=Press%20%26%20Media%20Inquiry%20-%20For%20Little%20People" class="btn btn-primary" style="padding: 12px 28px !important; font-size: 0.95rem !important;">
                        Get in Touch
                    </a>
                </div>
            </div>
        </section>

        <!-- Contact Us Section -->
        <section id="contact" class="container" style="padding-top: 120px; padding-bottom: 120px;">
            <div class="section-header" style="margin-bottom: 48px; position: relative;">
                <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Floating_Clouds.png'); ?>" alt="Floating Clouds" class="heading-clouds-center skip-lazy" loading="eager" data-no-lazy="1">
                <h2 style="color: var(--text-dark); font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; margin-bottom: 8px; position: relative; z-index: 2;">Contact us</h2>
                <p style="color: var(--text-gray); position: relative; z-index: 2;">We would love to hear from you!</p>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; text-align: center; max-width: 600px; margin: 0 auto; position: relative;">
                <div class="contact-details" style="margin-bottom: 32px; width: 100%; position: relative; z-index: 2;">
                    <h3 style="margin-bottom: 16px; color: var(--text-dark); font-size: 1.5rem;">Get in touch</h3>
                    <p style="margin-bottom: 12px; display: flex; align-items: center; justify-content: center; gap: 12px; font-size: 1.1rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-yellow-hover);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <a href="mailto:admin@forlittlepeople.co.za">admin@forlittlepeople.co.za</a>
                    </p>
                </div>
                
                <h3 style="margin-bottom: 16px; color: var(--text-dark); font-size: 1.5rem; position: relative; z-index: 2;">Follow us</h3>
                <div class="social-links" style="display: flex; gap: 16px; justify-content: center; position: relative; z-index: 2; margin-bottom: 40px;">
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/people/For-Little-People/61577402139390/" target="_blank" class="social-icon" title="Facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/></svg>
                    </a>
                    <!-- Instagram -->
                    <a href="https://www.instagram.com/for_little_people?igsh=c2t0NjdrOG5rNGho&utm_source=qr" target="_blank" class="social-icon" title="Instagram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <!-- TikTok -->
                    <a href="https://www.tiktok.com/@for.little.people?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon" title="TikTok">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 15.68a6.34 6.34 0 0 0 6.27 6.36 6.34 6.34 0 0 0 6.27-6.36v-6.9a8.16 8.16 0 0 0 4.46 1.34v-3.43a4.78 4.78 0 0 1-2.41-.01z"/></svg>
                    </a>
                    <!-- YouTube -->
                    <a href="https://www.youtube.com/@for_little_people_sa" target="_blank" class="social-icon" title="YouTube">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                </div>
                
                <hr style="width: 60%; border: none; border-top: 2px dashed #fbc4d4; margin: 0 auto; opacity: 0.5;">
            </div>
        </section>
    </main>

    <!-- Footer -->

<?php
get_footer();
