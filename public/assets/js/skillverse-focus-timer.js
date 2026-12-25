document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('skillverse-focus-timer');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const display = root.querySelector('[data-timer-display]');
    const state = root.querySelector('[data-timer-state]');
    const start = root.querySelector('[data-timer-start]');
    const pause = root.querySelector('[data-timer-pause]');
    const reset = root.querySelector('[data-timer-reset]');
    const total = Math.max(1, Number(root.dataset.focusMinutes || 25)) * 60;
    let remaining = total;
    let interval = null;
    let endAt = null;

    function render() {
        const mins = Math.floor(remaining / 60);
        const secs = remaining % 60;
        display.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }
    function stop() {
        if (interval) window.clearInterval(interval);
        interval = null;
        endAt = null;
        pause.disabled = true;
        start.disabled = false;
    }
    function tick() {
        remaining = Math.max(0, Math.ceil((endAt - Date.now()) / 1000));
        render();
        if (remaining <= 0) {
            stop();
            state.textContent = 'Focus period finished. Please log your completed minutes.';
            if (root.dataset.sound === '1' && 'AudioContext' in window) {
                try {
                    const ctx = new AudioContext();
                    const oscillator = ctx.createOscillator();
                    const gain = ctx.createGain();
                    oscillator.connect(gain); gain.connect(ctx.destination);
                    oscillator.frequency.value = 660;
                    gain.gain.value = 0.08;
                    oscillator.start();
                    oscillator.stop(ctx.currentTime + 0.25);
                } catch (e) { /* Sound is optional and browser-controlled. */ }
            }
        }
    }
    start.addEventListener('click', function () {
        if (interval) return;
        if (remaining <= 0) remaining = total;
        endAt = Date.now() + remaining * 1000;
        interval = window.setInterval(tick, 250);
        start.disabled = true;
        pause.disabled = false;
        state.textContent = 'Stay focused. You can pause whenever needed.';
    });
    pause.addEventListener('click', function () {
        if (!interval) return;
        tick(); stop();
        state.textContent = 'Paused. Resume when you are ready.';
    });
    reset.addEventListener('click', function () {
        stop(); remaining = total; render();
        state.textContent = 'Timer reset. Ready when you are.';
    });
    render();
});
