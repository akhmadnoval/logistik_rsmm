<script>
(function () {
    const SPINNER_ATTR = 'data-btn-spinner';
    const ACTION_KEYWORDS = [
        'save', 'submit', 'import', 'store', 'add', 'update',
        'process', 'handover', 'borrow', 'return', 'confirm',
        'delete', 'clear', 'toggle', 'reset', 'approve', 'complete'
    ];

    let activeButtons = new Set();

    function isSaveOrActionButton(btn) {
        if (!btn || btn.tagName !== 'BUTTON') {
            return false;
        }
        if (btn.type === 'submit' && btn.closest('form[wire\\:submit], form[wire\\:submit\\.prevent]')) {
            return true;
        }
        const wireClick = (btn.getAttribute('wire:click') || '').toLowerCase();
        if (!wireClick) {
            return false;
        }
        return ACTION_KEYWORDS.some((kw) => wireClick.includes(kw));
    }

    function attachSpinner(btn) {
        if (!btn || btn.querySelector('[' + SPINNER_ATTR + ']')) {
            return;
        }
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute(SPINNER_ATTR, '1');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('class', 'w-4 h-4 animate-spin shrink-0 inline-block');
        svg.innerHTML = '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>'
            + '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>';

        btn.prepend(svg);
        btn.classList.add('opacity-80', 'pointer-events-none');
        activeButtons.add(btn);

        // Safety fallback in case a validation or network abort skips commit hooks
        setTimeout(() => clearSpinner(btn), 12000);
    }

    function clearSpinner(btn) {
        if (!btn) {
            return;
        }
        const spinner = btn.querySelector('[' + SPINNER_ATTR + ']');
        if (spinner) {
            spinner.remove();
        }
        btn.classList.remove('opacity-80', 'pointer-events-none');
        activeButtons.delete(btn);
    }

    function clearAllSpinners() {
        activeButtons.forEach((btn) => clearSpinner(btn));
        activeButtons.clear();
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('button');
        if (isSaveOrActionButton(btn)) {
            attachSpinner(btn);
        }
    }, true);

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form && form.matches('form[wire\\:submit], form[wire\\:submit\\.prevent]')) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                attachSpinner(submitBtn);
            }
        }
    }, true);

    document.addEventListener('livewire:init', function () {
        if (window.Livewire && typeof window.Livewire.hook === 'function') {
            window.Livewire.hook('commit', ({ succeed, fail }) => {
                succeed(() => clearAllSpinners());
                fail(() => clearAllSpinners());
            });
        }
    });
})();
</script>
