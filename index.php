<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ember & Oak | Modern Wood-Fire Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="#home" class="logo">
                <span class="logo-icon">&#9878;</span>
                <span class="logo-text">Ember<span class="amp">&amp;</span>Oak</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span class="hamburger"></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#contact" class="nav-cta">Reserve a Table</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero" id="home">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <p class="hero-tagline">Est. 2024 &mdash; Wood-Fire Kitchen</p>
            <h1 class="hero-title">Where Fire Meets<br><span class="highlight">Flavor</span></h1>
            <p class="hero-desc">Seasonal ingredients, open-flame cooking, and a passion for craft. Every dish tells a story.</p>
            <div class="hero-actions">
                <a href="#menu" class="btn btn-primary">Explore Menu</a>
                <a href="#contact" class="btn btn-outline">Book a Table</a>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container about-grid">
            <div class="about-image">
                <div class="about-image-placeholder">
                    <span class="placeholder-icon">&#127860;</span>
                </div>
            </div>
            <div class="about-content">
                <p class="section-label">Our Story</p>
                <h2 class="section-title">Rooted in Tradition,<br>Crafted with Fire</h2>
                <p class="about-text">
                    Ember & Oak was born from a simple belief: the best food comes from honest ingredients
                    and the primal art of cooking over live fire. Our custom-built wood-burning oven and
                    open-hearth grill are the heart of everything we do.
                </p>
                <p class="about-text">
                    We source locally from farms within 50 miles, rotate our menu with the seasons, and
                    pour our soul into every plate. From slow-smoked meats to charred seasonal vegetables,
                    every bite carries the warmth of real flame.
                </p>
                <div class="about-stats">
                    <div class="stat">
                        <span class="stat-number">12+</span>
                        <span class="stat-label">Local Farms</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">200&deg;</span>
                        <span class="stat-label">Avg. Oven Temp</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">4.9</span>
                        <span class="stat-label">Guest Rating</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu" id="menu">
        <div class="container">
            <p class="section-label center">The Menu</p>
            <h2 class="section-title center">Chef's Selections</h2>
            <p class="section-subtitle center">A taste of what we're serving this season.</p>

            <div class="menu-grid">

                <div class="menu-card">
                    <div class="menu-card-image">
                        <span class="menu-emoji">&#129385;</span>
                    </div>
                    <div class="menu-card-body">
                        <div class="menu-card-header">
                            <h3>Wood-Fired Ribeye</h3>
                            <span class="price">$42</span>
                        </div>
                        <p class="menu-card-desc">
                            16oz bone-in ribeye, oak-smoked for 45 minutes, finished over cherry wood
                            embers. Served with roasted garlic butter and charred broccolini.
                        </p>
                        <span class="menu-tag">Signature</span>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="menu-card-image">
                        <span class="menu-emoji">&#127843;</span>
                    </div>
                    <div class="menu-card-body">
                        <div class="menu-card-header">
                            <h3>Smoked Short Rib Ragu</h3>
                            <span class="price">$28</span>
                        </div>
                        <p class="menu-card-desc">
                            12-hour smoked short rib over house-made pappardelle, San Marzano tomato,
                            pecorino, and fresh basil from our rooftop garden.
                        </p>
                        <span class="menu-tag">Popular</span>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="menu-card-image">
                        <span class="menu-emoji">&#129367;</span>
                    </div>
                    <div class="menu-card-body">
                        <div class="menu-card-header">
                            <h3>Charred Cauliflower Steak</h3>
                            <span class="price">$22</span>
                        </div>
                        <p class="menu-card-desc">
                            Whole roasted cauliflower, tahini-miso glaze, pomegranate seeds,
                            toasted almonds, and herb oil. Fully plant-based.
                        </p>
                        <span class="menu-tag">Vegan</span>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="menu-card-image">
                        <span class="menu-emoji">&#127846;</span>
                    </div>
                    <div class="menu-card-body">
                        <div class="menu-card-header">
                            <h3>Ember-Roasted Pear</h3>
                            <span class="price">$16</span>
                        </div>
                        <p class="menu-card-desc">
                            Bosc pear roasted in dying embers, bourbon caramel, vanilla bean mascarpone,
                            candied pecans, and a pinch of smoked salt.
                        </p>
                        <span class="menu-tag">Dessert</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container contact-grid">
            <div class="contact-info">
                <p class="section-label">Get in Touch</p>
                <h2 class="section-title">We'd Love to<br>Hear From You</h2>
                <p class="contact-text">
                    Whether it's a reservation, a private event, or just to say hello &mdash;
                    drop us a line and we'll get back to you within 24 hours.
                </p>
                <div class="contact-details">
                    <div class="contact-item">
                        <span class="contact-icon">&#128205;</span>
                        <div>
                            <strong>Address</strong>
                            <p>742 Evergreen Ave, Portland, OR 97205</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">&#128222;</span>
                        <div>
                            <strong>Phone</strong>
                            <p>(503) 555-0198</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">&#128337;</span>
                        <div>
                            <strong>Hours</strong>
                            <p>Tue - Sun: 5:00 PM &ndash; 11:00 PM<br>Monday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-form-wrapper">
                <form id="contactForm" class="contact-form" action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required>
                        <span class="error-msg" id="nameError"></span>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" required>
                        <span class="error-msg" id="emailError"></span>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone <span class="optional">(optional)</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="(503) 555-0000">
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us what's on your mind..." required></textarea>
                        <span class="error-msg" id="messageError"></span>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Send Message</button>
                    <div id="formStatus" class="form-status"></div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="#home" class="logo">
                    <span class="logo-icon">&#9878;</span>
                    <span class="logo-text">Ember<span class="amp">&amp;</span>Oak</span>
                </a>
                <p class="footer-tagline">Wood-fire cooking, seasonal ingredients, handcrafted with soul.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">IG</a>
                    <a href="#" class="social-link" aria-label="Facebook">FB</a>
                    <a href="#" class="social-link" aria-label="Twitter">TW</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> Ember & Oak. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
