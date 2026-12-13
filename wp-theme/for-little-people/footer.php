<?php
/**
 * For Little People â€” Footer & Global Modals Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri  = get_template_directory_uri();
$cart_url   = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$cart_count = function_exists('flp_get_cart_count') ? flp_get_cart_count() : 0;
?>
    <footer style="background-color: var(--text-dark); color: var(--bg-white); padding: 48px 0; text-align: center;">
        <div class="container">
            <h3 style="color: var(--bg-white); margin-bottom: 16px;">For Little People</h3>
            <p style="color: #888; margin-bottom: 24px;">Fostering creativity, kindness, and independence from an early age</p>
            <p style="color: #555; font-size: 0.875rem;">&copy; 2026 For Little People. All rights reserved.</p>
        </div>
    </footer>

    <!-- Story Modal -->
    <div class="story-modal-overlay" id="storyModal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeStoryModal()">&times;</button>
            <div class="story-modal-left">
                <h2>Our story</h2>
                <p class="lead">We're here for the little ones with big dreams - the kids who dance in the aisles at the supermarket, ask a thousand questions before 9am, and light up every room with their magic.</p>
                <p>We are a South African publisher creating books and stories that sound like our homes, look like our children, and celebrate the full, beautiful spectrum of who they are. Because our kids deserve to see themselves as heroes, explorers, kings, queens - and just as they are: enough.</p>
                <p>We started this because we were tired of searching for stories where our children truly belonged. Tired of "diversity" being an afterthought. So we built something bold. Something ours. Something that says:</p>
                
                <blockquote>"You matter. You are powerful. You are made for greatness."</blockquote>
                
                <p>Our mission? To remind our children of colour - every shade, every curl, every accent - that their stories are worth telling. That joy, pride, and softness live here too. That they are not just part of the future - they are the future.</p>
                
                <p style="font-weight: 500; color: #d87659; font-size: 1.1rem; margin-top: 24px;">
                    This is more than publishing. It's purpose.<br>
                    It's love on every page.<br>
                    It's representation with roots.
                </p>
                <p style="margin-top: 16px;">
                    We are loud about it. Proud about it.<br>
                    <strong style="color: #2d2a26;">We are for little people. Always have been. Always will be.</strong>
                </p>
            </div>
            <div class="story-modal-right">
                <div class="story-arch full-img-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Baby.jpg'); ?>" alt="Our story" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>

    <!-- Mission & Vision Modal -->
    <div class="story-modal-overlay" id="missionModal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeMissionModal()">&times;</button>
            <div class="story-modal-left">
                <h2>Our Mission & Vision</h2>
                
                <h3>Our Vision</h3>
                <p>At For Little People, our vision is to create a world where every child feels valued, supported, and inspired to explore their potential.</p>
                <p>We believe that the earliest years of life are the foundation for a lifetime of learning, confidence, and creativity. Our goal is to nurture curious minds and compassionate hearts by providing an environment where children feel safe, encouraged, and excited to discover the world around them.</p>
                <p>Through meaningful experiences, playful exploration, and thoughtful guidance, we aim to help every child grow into a confident, capable individual who is ready to embrace the future.</p>
                
                <h3>Our Mission</h3>
                <p>Our mission is to support the healthy development of young children by creating experiences, resources, and environments that encourage learning, creativity, and emotional growth.</p>
                <p>We are committed to:</p>
                <ul class="mission-list">
                    <li>Nurturing curiosity by encouraging children to explore, ask questions, and learn through play.</li>
                    <li>Supporting holistic development, including social, emotional, cognitive, and physical growth.</li>
                    <li>Creating safe and joyful spaces where children feel respected, included, and valued.</li>
                    <li>Partnering with parents and families to support every child's journey of discovery and development.</li>
                    <li>Building strong foundations for the future, helping children develop confidence, resilience, and a love for learning.</li>
                </ul>
            </div>
            <div class="story-modal-right">
                <div class="story-arch mission-arch" style="background-color: #fdf8e4 !important; border-bottom: 12px solid #abc9d4 !important;">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/final-logo-Trademark-.png'); ?>" alt="Our mission & vision logo" class="skip-lazy" loading="eager" data-no-lazy="1" style="width: 100%; max-width: 220px; height: auto; object-fit: contain; border-radius: 0; box-shadow: none;">
                </div>
            </div>
        </div>
    </div>

    <!-- What Drives Us Modal -->
    <div class="story-modal-overlay" id="drivesModal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeDrivesModal()">&times;</button>
            <div class="story-modal-left">
                <h2>What Drives Us</h2>
                <p class="lead">Everything we do is guided by a simple belief: every child deserves the opportunity to thrive.</p>
                <p>By fostering creativity, kindness, and independence from an early age, we help lay the groundwork for children to become thoughtful individuals and engaged members of their communities.</p>
                
                <p style="font-weight: 500; color: #d87659; font-size: 1.25rem; margin-top: 32px; line-height: 1.6;">
                    At For Little People, we celebrate the magic of childhood and the limitless possibilities that come with it.
                </p>
            </div>
            <div class="story-modal-right">
                <div class="story-arch drives-arch full-img-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Group1.jpeg'); ?>" alt="What drives us" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>

    <!-- Book 1: I Am Beautiful Modal -->
    <div class="story-modal-overlay" id="book1Modal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeBook1Modal()">&times;</button>
            <div class="story-modal-left">
                <h2>I am Beautiful and So Are You!</h2>
                <p class="lead">Meet Layla - a bright, bold little girl who knows exactly who she is.</p>
                <p>She's joyful. She's curious. She's confident.<br>
                And most of all, she's deeply in love with the skin she's in.</p>
                <p>Layla doesn't just celebrate her own beauty - she honours the beauty she sees in every child around her.</p>
                <p>From deep brown to honey gold, coily crowns to soft twists, wide noses to gap-toothed grins - she sees it all, and she sees it as good.</p>
                
                <p style="font-weight: 500; color: #d87659; font-size: 1.25rem; margin-top: 32px; line-height: 1.6;">
                    Because to Layla, different doesn't mean better or worse - it simply means unique.
                </p>
                
                <div class="book-modal-pricing-box">
                    <div class="book-price-tag">R 260.00 <span style="font-size: 0.78rem; font-weight: 600; color: #615a51;">(VAT Included)</span></div>
                    <span class="book-stock-pill">In Stock • Fast SA Delivery</span>
                </div>
                <div class="book-modal-actions">
                    <button class="btn btn-primary btn-buy-now" onclick="buyNow('i-am-beautiful')">Order Now (PayFast) 💳</button>
                    <button class="btn btn-secondary btn-add-to-cart" onclick="addToCart('i-am-beautiful', 1, true)">Add to Cart 🛒</button>
                </div>
            </div>
            <div class="story-modal-right">
                <div class="story-arch book1-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/Iambeautiful_cover.png'); ?>" alt="I Am Beautiful Book Cover" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>

    <!-- Book 2: The Hundred Dresses Modal -->
    <div class="story-modal-overlay" id="book2Modal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeBook2Modal()">&times;</button>
            <div class="story-modal-left">
                <h2>The Story of a Hundred Dresses</h2>
                <p class="lead">Story of a hundred dresses: This vibrant, interactive book follows Layla as she plays with her animal friends.</p>
                <p>Designed to engage young readers, it blends early learning with cultural discovery by using the unique patterns and colours of five traditional tribes to teach teaching counting and visual recognition. As children turn the pages, they don't just learn their 123s; they explore the rich heritage of the South African people through beautiful, cultural illustrations.</p>
                
                <div class="book-modal-pricing-box">
                    <div class="book-price-tag">R 260.00 <span style="font-size: 0.78rem; font-weight: 600; color: #615a51;">(VAT Included)</span></div>
                    <span class="book-stock-pill">In Stock • Fast SA Delivery</span>
                </div>
                <div class="book-modal-actions">
                    <button class="btn btn-primary btn-buy-now" onclick="buyNow('the-hundred-dresses')">Order Now (PayFast) 💳</button>
                    <button class="btn btn-secondary btn-add-to-cart" onclick="addToCart('the-hundred-dresses', 1, true)">Add to Cart 🛒</button>
                </div>
            </div>
            <div class="story-modal-right">
                <div class="story-arch book2-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/HundredDresses_cover.png'); ?>" alt="The Hundred Dresses Book Cover" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>

    <!-- Book 3: BumbleBee Modal -->
    <div class="story-modal-overlay" id="book3Modal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeBook3Modal()">&times;</button>
            <div class="story-modal-left">
                <h2>The Story of Bumble the Bee</h2>
                <p class="lead">This is the tale of Bumble, a little bee who buzzes from friend to friend, searching for fun and laughter.</p>
                <p>But no matter how hard he tries, things do not quite go as planned. Through his adventures, Bumble learns that being alone does not mean being lonely. Sometimes, the sweetest kind of happiness comes from enjoying your own company, and when you do, others are drawn to your joyful buzz!</p>
                <p>Bumble's story is a gentle reminder for little readers that joy, confidence, and friendship often begin with learning to enjoy your own company.</p>
                <p style="font-weight: 500; color: #d87659; font-size: 1.25rem; margin-top: 32px; line-height: 1.6;">
                    "A buzzing tale about finding joy within!"
                </p>
                
                <div class="book-modal-pricing-box">
                    <div class="book-price-tag">R 260.00 <span style="font-size: 0.78rem; font-weight: 600; color: #615a51;">(VAT Included)</span></div>
                    <span class="book-stock-pill">In Stock • Fast SA Delivery</span>
                </div>
                <div class="book-modal-actions">
                    <button class="btn btn-primary btn-buy-now" onclick="buyNow('bumble-the-bee')">Order Now (PayFast) 💳</button>
                    <button class="btn btn-secondary btn-add-to-cart" onclick="addToCart('bumble-the-bee', 1, true)">Add to Cart 🛒</button>
                </div>
            </div>
            <div class="story-modal-right">
                <div class="story-arch book3-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/BumbleBee_cover.png'); ?>" alt="BumbleBee Book Cover" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>

    <!-- Book 4: The Perfect Christmas Modal -->
    <div class="story-modal-overlay" id="book4Modal">
        <div class="story-modal-content">
            <button class="story-modal-close" onclick="closeBook4Modal()">&times;</button>
            <div class="story-modal-left">
                <h2>The Perfect Christmas</h2>
                <p class="lead">A Heartwarming Story of Friendship, Family and Love</p>
                <p>Christmas is just around the corner, and the excitement is in the air! Join Layla, Mulalo and Jabu as they meet at the park for a fun-filled playdate, sharing their favourite Christmas memories, family traditions and special hopes for the festive season.</p>
                <p>As the young friends talk about how their families celebrate Christmas, they discover that no two celebrations are exactly alike. From delicious family feasts and exchanging gifts to singing Christmas songs and enjoying precious moments together, each family has its own beautiful way of making Christmas special.</p>
                <p>Rooted in the warmth and joy of South African family life, this heartwarming story celebrates friendship, diversity and the unique traditions that bring families together. It gently reminds young readers that there is no single way to have the perfect Christmas, because what matters most is being surrounded by the people who love and care for us.</p>
                <p style="font-weight: 500; color: #d87659; font-size: 1.15rem; margin-top: 24px; line-height: 1.6;">
                    A delightful festive story that encourages children to appreciate their own family traditions while embracing the beautiful differences that make every Christmas special.
                </p>
                
                <div class="book-modal-pricing-box">
                    <div class="book-price-tag">R 280.00 <span style="font-size: 0.78rem; font-weight: 600; color: #615a51;">(VAT Included)</span></div>
                    <span class="book-stock-pill">In Stock • Fast SA Delivery</span>
                </div>
                <div class="book-modal-actions">
                    <button class="btn btn-primary btn-buy-now" onclick="buyNow('the-perfect-christmas')">Order Now (PayFast) 💳</button>
                    <button class="btn btn-secondary btn-add-to-cart" onclick="addToCart('the-perfect-christmas', 1, true)">Add to Cart 🛒</button>
                </div>
            </div>
            <div class="story-modal-right">
                <div class="story-arch book4-arch">
                    <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/ThePerfectChristmas_cover.png?v=202611120700'); ?>" alt="The Perfect Christmas Book Cover" loading="eager" decoding="async" data-no-lazy="1">
                </div>
            </div>
        </div>
    </div>
    <!-- Newsletter Modal -->
    <div class="modal" id="newsModal">
        <div class="modal-content">
            <span class="close-modal" onclick="toggleModal()">&times;</span>
            <h2 style="color: var(--text-dark); margin-bottom: 12px;">Join our magic</h2>
            <p style="color: var(--text-gray);">Subscribe to our book club for updates and early childhood tips.</p>
            <form onsubmit="handleSubscribe(event)">
                <input type="email" name="email" placeholder="your@email.com" required>
                <button type="submit" id="subscribeBtn" class="btn btn-primary" style="width: 100%;">Subscribe Now</button>
            </form>
        </div>
    </div>


    <!-- Floating Mobile Quick-Cart Button (Links to WooCommerce Cart) -->
    <a id="floatingCartBtn" class="floating-cart-btn" href="<?php echo esc_url($cart_url); ?>" aria-label="View Shopping Cart" style="text-decoration:none;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span>Cart</span>
        <span class="floating-cart-count" id="floatingCartCount"><?php echo esc_html($cart_count); ?></span>
    </a>
</div><!-- #flp-app-wrapper -->
<?php wp_footer(); ?>
</body>
</html>
