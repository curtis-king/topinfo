@if(session('success'))
    <div class="adm-toast" role="status" aria-live="polite" data-adm-toast>
        <span class="adm-toast-ic" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </span>
        <span class="adm-toast-text">
            <strong>C'est fait</strong>
            <span>{{ session('success') }}</span>
        </span>
        <button type="button" class="adm-toast-close" data-adm-toast-close aria-label="Fermer le message">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <span class="adm-toast-bar" aria-hidden="true"></span>
    </div>
@endif
