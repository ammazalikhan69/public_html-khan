<?php
require_once __DIR__ . '/includes/db.php';

$faqs = getFaqs();
usort($faqs, function($a, $b) {
    return ($a['sort_order'] ?? 0) - ($b['sort_order'] ?? 0);
});

$pageTitle = 'FAQs';

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="faq-hero">
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about our products, delivery, and services.</p>
        </div>
    </section>

    <section class="faq-content">
        <div class="container">
            <?php if (empty($faqs)): ?>
            <div class="faq-empty">
                <p>No FAQs available at the moment. Please check back later.</p>
            </div>
            <?php else: ?>
            <div class="faq-list">
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span><?php echo htmlspecialchars($faq['question']); ?></span>
                        <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
function toggleFaq(button) {
    const item = button.closest('.faq-item');
    const isOpen = item.classList.contains('active');
    
    document.querySelectorAll('.faq-item.active').forEach(function(openItem) {
        openItem.classList.remove('active');
    });
    
    if (!isOpen) {
        item.classList.add('active');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
