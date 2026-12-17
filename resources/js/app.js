import Alpine from 'alpinejs';

Alpine.data('copyButton', () => ({
    copied: false,

    copy(text) {
        const markCopied = () => {
            this.copied = true;
            setTimeout(() => {
                this.copied = false;
            }, 2000);
        };

        const fallback = () => {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();

            try {
                document.execCommand('copy');
            } finally {
                textarea.remove();
            }
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(markCopied).catch(() => {
                fallback();
                markCopied();
            });

            return;
        }

        fallback();
        markCopied();
    },
}));

window.Alpine = Alpine;
Alpine.start();

const dismissToasts = () => {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        setTimeout(() => {
            toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    });
};
dismissToasts();
