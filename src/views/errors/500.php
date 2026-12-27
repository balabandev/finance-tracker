<section class="center-block">
    <div class="big-code">500</div>
    <h1>Something went wrong</h1>
    <p class="muted">We're already figuring it out. Try to refresh the page a little later.</p>
    <?php if (!empty($message)) : ?>
        <pre class="debug"><?= e($message) ?></pre>
    <?php endif; ?>
    <a href="/" class="btn btn--primary">Go to Homepage</a>
</section>