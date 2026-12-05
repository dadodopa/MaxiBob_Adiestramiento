<style>
    .maxnbob-footer {
        margin-top: 3rem;
        border-top: 1px solid currentColor;
        padding: 1.5rem clamp(1rem, 5vw, 3rem);
    }

    .maxnbob-footer__content {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem 2rem;
        max-width: 72rem;
        margin-inline: auto;
    }

    .maxnbob-footer p {
        margin: 0;
    }

    .maxnbob-footer a {
        color: inherit;
        text-underline-offset: 0.2em;
    }
</style>

<footer class="maxnbob-footer">
    <div class="maxnbob-footer__content">
        <p>© <?= date('Y') ?> <strong>MaxNBob</strong></p>
        <a href="#">Volver arriba <span aria-hidden="true">↑</span></a>
    </div>
</footer>
