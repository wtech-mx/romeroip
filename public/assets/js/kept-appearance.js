(() => {
    const config = JSON.parse(document.getElementById('kept-appearance-config').textContent);
    const root = document.documentElement, media = matchMedia('(prefers-color-scheme: dark)');
    let state = {...config}, url;
    function apply() {
        root.dataset.theme = state.theme === 'system' ? (media.matches ? 'dark' : 'light') : state.theme;
        root.style.setProperty('--kept-wallpaper', state.wallpaper ? 'url(' + JSON.stringify(state.wallpaper) + ')' : 'none');
        root.style.setProperty('--kept-wallpaper-opacity', Number(state.intensity) / 100);
        root.style.setProperty('--kept-wallpaper-blur', Number(state.blur) + 'px');
    }
    media.addEventListener('change', apply); apply();
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('[data-appearance-form]');
        if (!form) return;
        const preview = form.querySelector('[data-wallpaper-preview]'), input = form.elements.wallpaper;
        const error = form.querySelector('[data-wallpaper-error]');
        let selection = 0, pending = false;
        function message(text) { error.textContent = text; error.hidden = !text; }
        function update() {
            state.theme = form.elements.theme.value; state.intensity = form.elements.intensity.value; state.blur = form.elements.blur.value;
            form.querySelector('[data-intensity-output]').textContent = state.intensity + '%';
            form.querySelector('[data-blur-output]').textContent = state.blur + ' px';
            apply(); preview.style.setProperty('--kept-wallpaper', state.wallpaper ? 'url(' + JSON.stringify(state.wallpaper) + ')' : 'none');
        }
        form.addEventListener('input', update);
        input.addEventListener('change', () => {
            const version = ++selection, file = input.files[0]; pending = false;
            if (!file) return;
            const invalid = file.size > 20 * 1024 * 1024 ? 'The image exceeds the maximum file size of 20 MB.'
                : !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) ? 'Please select a JPG, PNG or WebP image.' : '';
            message(invalid);
            if (invalid) { input.value = ''; return; }
            const candidate = URL.createObjectURL(file), image = new Image(); pending = true;
            image.onload = () => {
                if (version !== selection) { URL.revokeObjectURL(candidate); return; }
                pending = false;
                if (image.naturalWidth * image.naturalHeight > 40000000) {
                    URL.revokeObjectURL(candidate); input.value = ''; message('Please select an image of up to 40 megapixels.'); return;
                }
                if (url) URL.revokeObjectURL(url);
                url = candidate; state.wallpaper = url; message(''); update();
            };
            image.onerror = () => {
                URL.revokeObjectURL(candidate);
                if (version !== selection) return;
                pending = false; input.value = ''; message('Please select a valid JPG, PNG or WebP image.');
            };
            image.src = candidate;
        });
        form.addEventListener('submit', event => {
            if (pending && !['reset', 'remove'].includes(event.submitter?.value)) {
                event.preventDefault(); message('Please wait while the image is checked.');
            }
        });
        form.querySelector('[for="appearance-wallpaper"]').addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); input.click(); }
        });
        update();
    });
})();
