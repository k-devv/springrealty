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
