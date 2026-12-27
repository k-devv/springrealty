const root = document.documentElement;
const sidebar = document.getElementById('admin-sidebar');
const overlay = document.getElementById('admin-sidebar-overlay');

function closeSidebar() {
    sidebar?.classList.remove('is-open');
    overlay?.classList.add('hidden');
}

document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
        overlay?.classList.toggle('hidden');
    });
});

overlay?.addEventListener('click', closeSidebar);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeSidebar();
});

document.getElementById('admin-theme-toggle')?.addEventListener('click', () => {
    const light = root.classList.toggle('theme-light');
    document.cookie = `admin-theme=${light ? 'light' : 'dark'};path=/;max-age=31536000;samesite=lax`;
});

// Show selected filenames before upload, so the client knows what will be saved.
document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
    input.addEventListener('change', () => {
        const target = document.getElementById(input.dataset.previewTarget);
        if (!target) return;

        target.innerHTML = '';
        Array.from(input.files || []).forEach((file) => {
            const chip = document.createElement('span');
            chip.className = 'adm-file-chip';
            chip.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
            target.appendChild(chip);
        });
    });
});

// Development workspace: filter the left-hand list without leaving the page.
const developmentFilter = document.getElementById('development-filter');
if (developmentFilter) {
    const options = Array.from(document.querySelectorAll('[data-development-option]'));
    const empty = document.getElementById('development-filter-empty');

    developmentFilter.addEventListener('input', () => {
        const query = developmentFilter.value.trim().toLowerCase();
        let visible = 0;

        options.forEach((option) => {
            const match = option.dataset.developmentSearch.includes(query);
            option.classList.toggle('hidden', !match);
            if (match) visible++;
        });

        empty?.classList.toggle('hidden', visible > 0);
    });
}

// Properties filters: dropdowns submit themselves; search applies after a short pause.
document.querySelectorAll('form[data-auto-filter]').forEach((form) => {
    const search = form.querySelector('[data-auto-search]');
    let timer;

    const apply = () => {
        // Keep URLs clean: empty filters are omitted instead of serialized as "&status=".
        clearTimeout(timer);
        form.querySelectorAll('input, select').forEach((field) => {
            if (field.value.trim() === '') field.disabled = true;
        });
        form.requestSubmit();
    };

    form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', apply);
    });

    search?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(apply, 550);
    });
});
