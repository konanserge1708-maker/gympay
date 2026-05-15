<style id="gp-field-contrast">
    /* Fallback quand Tailwind CDN n’injecte pas les couleurs sur les controls */
    input:not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="file"]),
    textarea,
    select {
        color: #F5F7FA !important;
        background-color: #121821 !important;
        caret-color: #00E676;
    }
    input:not([type="submit"])::placeholder,
    textarea::placeholder {
        color: #AAB2BF !important;
        opacity: 1;
    }
    input:-webkit-autofill,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:hover {
        -webkit-text-fill-color: #F5F7FA !important;
        caret-color: #00E676 !important;
        box-shadow: inset 0 0 0 9999px #121821 !important;
        border-color: #2A3441 !important;
        transition: background-color 9999s ease-out;
    }
    select option {
        background-color: #121821;
        color: #F5F7FA;
    }
</style>
