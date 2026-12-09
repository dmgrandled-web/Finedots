<section class="fd-comments-section" data-article-slug="<?php echo htmlspecialchars($blogCommentArticleSlug, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="fd-comments-wrap">
        <div class="fd-comments-heading">
            <p class="fd-comments-eyebrow">FineDots Blog</p>
            <h2>Join the Conversation</h2>
            <p class="fd-comments-count" id="fd-comments-count" aria-live="polite">Loading comments…</p>
        </div>

        <form class="fd-comment-form" id="fd-comment-form" novalidate>
            <div class="fd-comment-fields">
                <label class="fd-comment-field">
                    <span>Name <b aria-hidden="true">*</b></span>
                    <input type="text" name="name" maxlength="100" autocomplete="name" placeholder="Enter your name" required>
                </label>
                <label class="fd-comment-field">
                    <span>Email <small>(optional)</small></span>
                    <input type="email" name="email" maxlength="254" autocomplete="email" placeholder="Enter your email (optional)">
                </label>
                <label class="fd-comment-field fd-comment-full">
                    <span>Comment <b aria-hidden="true">*</b></span>
                    <textarea name="comment" rows="5" maxlength="5000" placeholder="Share your thoughts or ask a question..." required></textarea>
                </label>
            </div>
            <div class="fd-comment-honeypot" aria-hidden="true">
                <label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <input type="hidden" name="form_started_at" value="">
            <p class="fd-comment-privacy">Your email address will not be published.</p>
            <div class="fd-comment-form-bottom">
                <p class="fd-comment-message" id="fd-comment-message" role="status" aria-live="polite"></p>
                <button class="fd-comment-submit" type="submit">Post Comment</button>
            </div>
        </form>

        <div class="fd-comments-list" id="fd-comments-list" aria-live="polite"></div>
    </div>
</section>
<script src="/assets/js/blog-comments.js?v=1" defer></script>
