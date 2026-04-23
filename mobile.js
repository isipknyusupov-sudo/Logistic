// mobile.js
document.addEventListener('DOMContentLoaded', function() {
    
    // Предотвращаем двойное нажатие для zoom на iPhone
    document.addEventListener('touchstart', function(event) {
        if (event.target.nodeName === 'BUTTON' || 
            event.target.classList.contains('track-btn') ||
            event.target.nodeName === 'A') {
            event.preventDefault();
        }
    }, { passive: false });
    
    // Улучшаем скролл на мобильных
    if ('ontouchstart' in window) {
        document.body.style.webkitOverflowScrolling = 'touch';
    }
    
    // Адаптивные таблицы - добавляем горизонтальный скролл если нужно
    const tables = document.querySelectorAll('.orders-table');
    tables.forEach(table => {
        const wrapper = document.createElement('div');
        wrapper.style.overflowX = 'auto';
        wrapper.style.WebkitOverflowScrolling = 'touch';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });
    
    // Улучшаем ввод на мобильных
    const inputs = document.querySelectorAll('input[type="number"]');
    inputs.forEach(input => {
        input.inputMode = 'decimal';
        input.pattern = '[0-9]*';
    });
    
    // Добавляем активные состояния для touch
    const touchElements = document.querySelectorAll('button, .track-btn, nav a');
    touchElements.forEach(el => {
        el.addEventListener('touchstart', function() {
            this.style.opacity = '0.7';
        }, { passive: true });
        
        el.addEventListener('touchend', function() {
            this.style.opacity = '1';
        }, { passive: true });
        
        el.addEventListener('touchcancel', function() {
            this.style.opacity = '1';
        }, { passive: true });
    });
});