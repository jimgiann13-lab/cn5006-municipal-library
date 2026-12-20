<?php require_once 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="col-lg-8">
            <span class="text-uppercase fw-semibold small" style="letter-spacing: 1.5px; color: #f8d7da;">
                <?= $t['hero_badge'] ?>
            </span>
            <h1 class="display-5 fw-bold mt-2 mb-3"><?= $t['hero_title'] ?></h1>
            <p class="lead mb-4"><?= $t['hero_desc'] ?></p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="d-flex flex-wrap gap-3">
                    <a href="register.php" class="btn btn-bl-primary btn-lg px-4"><?= $t['hero_btn_register'] ?></a>
                    <a href="login.php" class="btn btn-bl-outline btn-lg px-4"><?= $t['hero_btn_login'] ?></a>
                </div>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-bl-primary btn-lg px-4"><?= $t['hero_btn_dashboard'] ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Τι θέλετε να κάνετε σήμερα; -->
<section class="py-5">
    <div class="container">
        <h2 class="h3 section-title mb-4"><?= $t['today_title'] ?></h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card bl-card h-100 p-3">
                    <div class="card-body">
                        <span class="bl-tag"><?= $t['card1_tag'] ?></span>
                        <h5 class="card-title fw-bold"><?= $t['card1_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['card1_desc'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bl-card h-100 p-3">
                    <div class="card-body">
                        <span class="bl-tag"><?= $t['card2_tag'] ?></span>
                        <h5 class="card-title fw-bold"><?= $t['card2_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['card2_desc'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bl-card h-100 p-3">
                    <div class="card-body">
                        <span class="bl-tag"><?= $t['card3_tag'] ?></span>
                        <h5 class="card-title fw-bold"><?= $t['card3_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['card3_desc'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bl-card h-100 p-3">
                    <div class="card-body">
                        <span class="bl-tag"><?= $t['card4_tag'] ?></span>
                        <h5 class="card-title fw-bold"><?= $t['card4_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['card4_desc'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ποιοι είμαστε -->
<section id="about" class="py-5 section-stone">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="bl-tag"><?= $t['about_tag'] ?></span>
                <h2 class="h3 fw-bold mb-3"><?= $t['about_title'] ?></h2>
                <p><?= $t['about_p1'] ?></p>
                <p class="mb-0"><?= $t['about_p2'] ?></p>
            </div>
            <div class="col-lg-5">
                <div class="p-4 bg-white border" style="border-color: var(--bl-border) !important;">
                    <h5 class="fw-bold mb-3"><?= $t['stats_title'] ?></h5>
                    <ul class="list-unstyled mb-0">
                        <li class="py-2 border-bottom d-flex justify-content-between">
                            <span><?= $t['stat1_label'] ?></span><strong>18.500+</strong>
                        </li>
                        <li class="py-2 border-bottom d-flex justify-content-between">
                            <span><?= $t['stat2_label'] ?></span><strong>120</strong>
                        </li>
                        <li class="py-2 d-flex justify-content-between">
                            <span><?= $t['stat3_label'] ?></span><strong><?= $t['stat3_val'] ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Εκδηλώσεις & Δράσεις (What's on) -->
<section id="events" class="whats-on-section py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="display-6 fw-bold mb-2"><?= $t['events_title'] ?></h2>
            <p class="text-light opacity-75"><?= $t['events_sub'] ?></p>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <button type="button" class="category-pill pill-all active" data-category="all"><?= $t['cat_all'] ?></button>
            <button type="button" class="category-pill pill-culture" data-category="culture"><?= $t['cat_culture'] ?></button>
            <button type="button" class="category-pill pill-business" data-category="business"><?= $t['cat_business'] ?></button>
            <button type="button" class="category-pill pill-research" data-category="research"><?= $t['cat_research'] ?></button>
            <button type="button" class="category-pill pill-family" data-category="family"><?= $t['cat_family'] ?></button>
            <button type="button" class="category-pill pill-schools" data-category="schools"><?= $t['cat_schools'] ?></button>
        </div>

        <div class="row g-3 justify-content-center align-items-center mb-3">
            <div class="col-md-3">
                <select id="filter-when" class="form-select whats-on-select">
                    <option value="all"><?= $t['when_all'] ?></option>
                    <option value="this-week"><?= $t['when_week'] ?></option>
                    <option value="this-month"><?= $t['when_month'] ?></option>
                    <option value="permanent"><?= $t['when_perm'] ?></option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filter-type" class="form-select whats-on-select">
                    <option value="all"><?= $t['type_all'] ?></option>
                    <option value="exhibition"><?= $t['type_exh'] ?></option>
                    <option value="workshop"><?= $t['type_work'] ?></option>
                    <option value="talk"><?= $t['type_talk'] ?></option>
                </select>
            </div>
            <div class="col-md-auto">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filter-free">
                    <label class="form-check-label text-white" for="filter-free"><?= $t['filter_free'] ?></label>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 d-flex gap-2">
                <input type="text" id="events-search" class="form-control whats-on-search" placeholder="<?= htmlspecialchars($t['search_placeholder']) ?>">
                <button type="button" id="events-search-btn" class="btn whats-on-btn text-nowrap"><?= $t['search_btn'] ?></button>
            </div>
        </div>

        <h3 class="h4 text-center fw-bold mb-4"><?= $t['featured_title'] ?></h3>

        <div class="row g-4" id="events-list">
            <div class="col-md-6 col-lg-4 event-item" data-category="family" data-when="this-week" data-type="workshop" data-free="true">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-family mb-2"><?= $t['cat_family'] ?></span>
                        <span class="badge bg-success ms-1"><?= $t['free_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev1_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev1_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev1_meta'] ?></small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 event-item" data-category="culture" data-when="permanent" data-type="exhibition" data-free="true">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-culture mb-2"><?= $t['cat_culture'] ?></span>
                        <span class="badge bg-success ms-1"><?= $t['free_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev2_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev2_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev2_meta'] ?></small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 event-item" data-category="research" data-when="this-month" data-type="talk" data-free="true">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-research mb-2"><?= $t['cat_research'] ?></span>
                        <span class="badge bg-success ms-1"><?= $t['free_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev3_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev3_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev3_meta'] ?></small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 event-item" data-category="schools" data-when="this-week" data-type="workshop" data-free="true">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-schools mb-2"><?= $t['cat_schools'] ?></span>
                        <span class="badge bg-success ms-1"><?= $t['free_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev4_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev4_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev4_meta'] ?></small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 event-item" data-category="business" data-when="this-month" data-type="talk" data-free="false">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-business mb-2"><?= $t['cat_business'] ?></span>
                        <span class="badge bg-secondary ms-1"><?= $t['ticket_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev5_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev5_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev5_meta'] ?></small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 event-item" data-category="culture" data-when="this-week" data-type="talk" data-free="true">
                <div class="card event-card h-100 p-3">
                    <div class="card-body">
                        <span class="event-badge pill-culture mb-2"><?= $t['cat_culture'] ?></span>
                        <span class="badge bg-success ms-1"><?= $t['free_badge'] ?></span>
                        <h5 class="card-title fw-bold mt-2"><?= $t['ev6_title'] ?></h5>
                        <p class="card-text text-muted small"><?= $t['ev6_desc'] ?></p>
                        <small class="text-secondary fw-semibold"><?= $t['ev6_meta'] ?></small>
                    </div>
                </div>
            </div>
        </div>

        <p id="no-events-msg" class="text-center text-light mt-4 d-none"><?= $t['no_events'] ?></p>
    </div>
</section>

<!-- Διαδραστικός Χάρτης Άμστερνταμ -->
<section id="visit" class="py-5 section-stone">
    <div class="container">
        <h2 class="h3 section-title mb-2"><?= $t['map_title'] ?></h2>
        <p class="text-muted mb-4"><?= $t['map_sub'] ?></p>
        <div id="library-map"></div>
    </div>
</section>

<!-- Επικοινωνία (στυλ Βιβλιοστάτης) -->
<section id="contact" class="contact-hero-section">
    <div class="container">
        <a href="mailto:info@amsterdamlibrary.nl" class="contact-email-title">info@amsterdamlibrary.nl</a>

        <div class="row g-4">
            <!-- Στήλη 1: Τοποθεσία -->
            <div class="col-md-6 col-lg-3">
                <h5 class="contact-col-title"><?= $t['contact_loc_title'] ?></h5>
                <p class="mb-1"><?= $t['contact_loc_line1'] ?></p>
                <p class="mb-1"><?= $t['contact_loc_line2'] ?></p>
                <p class="text-light opacity-75 mb-3"><?= $t['contact_loc_line3'] ?></p>
                <p class="mb-0"><strong>Tel:</strong> +31 20 555 0194</p>
            </div>

            <!-- Στήλη 2: Ωράριο -->
            <div class="col-md-6 col-lg-3">
                <h5 class="contact-col-title"><?= $t['contact_hours_title'] ?></h5>
                <p class="mb-1"><?= $t['contact_hours_line1'] ?></p>
                <p class="mb-2"><?= $t['contact_hours_line2'] ?></p>
                <p class="text-light opacity-75 mb-0"><?= $t['contact_hours_line3'] ?></p>
            </div>

            <!-- Στήλη 3: Φόρμα Επικοινωνίας -->
            <div class="col-md-6 col-lg-4">
                <form id="contact-form">
                    <div class="mb-3">
                        <input type="text" class="form-control contact-input" placeholder="<?= htmlspecialchars($t['form_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control contact-input" placeholder="<?= htmlspecialchars($t['form_email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="form-control contact-input" placeholder="<?= htmlspecialchars($t['form_phone']) ?>">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control contact-input" rows="3" placeholder="<?= htmlspecialchars($t['form_msg']) ?>" required></textarea>
                    </div>
                    <button type="submit" class="btn contact-submit-btn"><?= $t['form_submit'] ?></button>
                    <div id="contact-feedback" class="alert alert-success mt-3 py-2 px-3 small d-none">
                        <?= $t['form_success'] ?>
                    </div>
                </form>
            </div>

            <!-- Στήλη 4: Follow us -->
            <div class="col-md-6 col-lg-2">
                <h5 class="contact-col-title"><?= $t['follow_us'] ?></h5>
                <div class="d-flex gap-3">
                    <a href="#contact" class="social-circle-btn" aria-label="Facebook">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="#contact" class="social-circle-btn" aria-label="Instagram">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById("contact-form").addEventListener("submit", function (e) {
    e.preventDefault();
    document.getElementById("contact-feedback").classList.remove("d-none");
    this.reset();
});
</script>
<script src="js/map.js"></script>
<script src="js/events.js"></script>
<?php require_once 'includes/footer.php'; ?>