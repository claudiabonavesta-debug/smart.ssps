<?php
require_once __DIR__ . '/../includes/bootstrap.php';
include __DIR__ . '/../includes/header.php';
?>
<section class="hero">
    <div class="hero-grid" aria-hidden="true"></div>
    <div class="hero-glow hero-glow-left" aria-hidden="true"></div>
    <div class="hero-glow hero-glow-right" aria-hidden="true"></div>
    <div class="hero-inner">
        <div class="hero-badge animate-fade-up" data-delay="0">
            <span class="hero-badge-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3l7 4v5c0 5-3.2 7.8-7 9-3.8-1.2-7-4-7-9V7l7-4z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M9.5 12.5l2 2 3.5-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            Student Safety Platform
        </div>
        <h1 class="hero-title animate-fade-up" data-delay="100">
            Stay Ahead of <span>Campus Scams</span>
        </h1>
        <p class="hero-subtitle animate-fade-up" data-delay="200">
            Scan messages, detect risky content, and build awareness through real-time alerts and reporting -- keeping your campus community safe.
        </p>
        <div class="hero-actions animate-fade-up" data-delay="300">
            <?php if (!current_user()): ?>
                <a class="btn btn-hero" href="<?= e(base_url('dashboard.php')) ?>">Open Dashboard <span aria-hidden="true">→</span></a>
                <a class="btn btn-hero-outline" href="<?= e(base_url('alerts.php')) ?>">View Alerts</a>
            <?php else: ?>
                <a class="btn btn-hero" href="<?= e(base_url('dashboard.php')) ?>">Open Dashboard <span aria-hidden="true">→</span></a>
                <a class="btn btn-hero-outline" href="<?= e(base_url('alerts.php')) ?>">View Alerts</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-title animate-fade-up" data-delay="0">
        <h2>Core Features</h2>
        <p>Everything you need to stay protected on campus.</p>
    </div>
    <div class="feature-grid">
        <div class="feature-card animate-fade-up" data-delay="0">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="6" fill="none" stroke="currentColor" stroke-width="2"/>
                    <line x1="16" y1="16" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h3>Message Scanning</h3>
            <p>Automatic scanning of incoming messages with AI-powered risk labeling.</p>
        </div>
        <div class="feature-card animate-fade-up" data-delay="100">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.1 0l2.8-2.8a5 5 0 0 0-7.1-7.1L11 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M14 11a5 5 0 0 0-7.1 0L4.1 13.8a5 5 0 0 0 7.1 7.1L13 19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h3>Link Safety Checks</h3>
            <p>Instant previews and safety verification for suspicious links.</p>
        </div>
        <div class="feature-card animate-fade-up" data-delay="200">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3l9 16H3l9-16z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <line x1="12" y1="9" x2="12" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="12" cy="16" r="1" fill="currentColor"/>
                </svg>
            </div>
            <h3>Scam Reporting</h3>
            <p>One-click reporting to your campus support team with full context.</p>
        </div>
        <div class="feature-card animate-fade-up" data-delay="300">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 16v-5a6 6 0 0 0-12 0v5l-2 2h16l-2-2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M9 19a3 3 0 0 0 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h3>Smart Alerts</h3>
            <p>Real-time notifications and safety reminders tailored to your campus.</p>
        </div>
    </div>
</section>

<section class="section quick-start">
    <div class="quick-start-bg" aria-hidden="true"></div>
    <div class="section-title animate-fade-up" data-delay="0">
        <h2>Quick Start</h2>
        <p>Get protected in three simple steps.</p>
    </div>
    <div class="steps">
        <div class="step animate-fade-up" data-delay="0">
            <div class="step-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 20a8 8 0 0 1 16 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="step-label">
                <span>1.</span> Sign up as a student
            </div>
        </div>
        <div class="step animate-fade-up" data-delay="150">
            <div class="step-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 5h16v10H7l-3 3V5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="step-label">
                <span>2.</span> Simulate incoming messages
            </div>
        </div>
        <div class="step animate-fade-up" data-delay="300">
            <div class="step-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <line x1="5" y1="19" x2="5" y2="11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <line x1="11" y1="19" x2="11" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <line x1="17" y1="19" x2="17" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="step-label">
                <span>3.</span> View warnings in dashboard
            </div>
        </div>
    </div>
    <div class="hero-actions animate-fade-up" data-delay="450">
        <a class="btn btn-hero" href="<?= e(base_url('login.php')) ?>">Go to Login <span aria-hidden="true">→</span></a>
    </div>
</section>
<?php
include __DIR__ . '/../includes/footer.php';
?>