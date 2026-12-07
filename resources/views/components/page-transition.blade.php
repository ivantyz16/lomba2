<style>
    @view-transition {
        navigation: auto;
    }

    @keyframes pageFadeOut {
        to { opacity: 0; }
    }

    @keyframes pageFadeIn {
        from { opacity: 0; }
    }

    ::view-transition-old(root) {
        animation: pageFadeOut 0.35s ease both;
    }

    ::view-transition-new(root) {
        animation: pageFadeIn 0.4s ease both;
    }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
        }
    }
</style>
