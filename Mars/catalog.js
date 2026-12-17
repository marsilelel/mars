document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.card');
    const counter = document.getElementById('visible-count');
    const btn = document.getElementById('toggle-desc');

    const updateCount = () => {
        const visible = [...cards].filter(c => c.offsetParent !== null).length;
        if (counter) counter.textContent = String(visible);
    };
    updateCount();

    let hidden = false;
    btn?.addEventListener('click', () => {
        hidden = !hidden;
        document.querySelectorAll('.card .desc').forEach(p => { p.hidden = hidden; });
        btn.textContent = hidden ? 'Показать описания' : 'Скрыть описания';
    });
});