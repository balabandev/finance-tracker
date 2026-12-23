<section class="hero">
    <h1>Control the money <br>not the other way around</h1>
    <p>A simple builder of personal finances: Income, expenses and clear statistics</p>
    <div class="hero__actions">
        <a href="#" class="btn btn--primary">Get Started</a>
        <a href="#" class="btn btn--ghost">Opportunities</a>
    </div>
</section>

<section id="features" class="grid">
    <?php foreach ($features as $f): ?>
        <article class="card">
            <div class="card__icon"><?= e($f['icon']) ?></div>
            <h3><?= e($f['title']) ?></h3>
            <p><?= e($f['text']) ?></p>
        </article>
    <?php endforeach; ?>
</section>