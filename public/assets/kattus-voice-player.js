(() => {
    const formatTime = value => {
        const seconds = Number.isFinite(value) ? Math.max(0, Math.floor(value)) : 0;
        return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
    };
    const initialized = new WeakSet();
    const initialize = () => document.querySelectorAll('[data-voice-player]').forEach(player => {
        if (initialized.has(player)) return;
        initialized.add(player);
        const audio = player.querySelector('audio');
        const play = player.querySelector('[data-voice-play]');
        const symbol = player.querySelector('[data-voice-symbol]');
        const seek = player.querySelector('[data-voice-seek]');
        const time = player.querySelector('[data-voice-time]');
        const speed = player.querySelector('[data-voice-speed]');
        const error = player.querySelector('[data-voice-error]');
        const update = () => {
            const duration = Number.isFinite(audio.duration) && audio.duration > 0 ? audio.duration : 0;
            const playing = !audio.paused && !audio.ended;
            play.setAttribute('aria-label', playing ? 'Pausar áudio' : 'Reproduzir áudio');
            play.setAttribute('aria-pressed', String(playing));
            symbol.setAttribute('d', playing ? 'M6 5h4v14H6z M14 5h4v14h-4z' : 'M8 5v14l11-7z');
            player.classList.toggle('is-playing', playing);
            seek.disabled = !duration;
            seek.value = duration ? String(Math.min(1000, audio.currentTime / duration * 1000)) : '0';
            seek.style.setProperty('--voice-progress', `${Number(seek.value) / 10}%`);
            time.textContent = `${formatTime(audio.currentTime)} / ${formatTime(duration)}`;
            seek.setAttribute('aria-valuetext', `${formatTime(audio.currentTime)} de ${formatTime(duration)}`);
        };
        const showError = () => { error.textContent = 'Áudio indisponível'; error.hidden = false; update(); };
        play.addEventListener('click', async () => {
            if (!audio.paused) { audio.pause(); return; }
            document.querySelectorAll('[data-voice-player] audio').forEach(other => { if (other !== audio) other.pause(); });
            error.hidden = true;
            try { if (audio.error) audio.load(); await audio.play(); } catch (_) { showError(); }
        });
        seek.addEventListener('input', () => {
            if (Number.isFinite(audio.duration) && audio.duration > 0) {
                audio.currentTime = Number(seek.value) / 1000 * audio.duration;
                update();
            }
        });
        speed.addEventListener('click', () => {
            const rates = [1, 1.5, 2];
            audio.playbackRate = rates[(rates.indexOf(audio.playbackRate) + 1) % rates.length];
            speed.textContent = `${audio.playbackRate}×`;
            speed.setAttribute('aria-label', `Velocidade de reprodução: ${audio.playbackRate} vezes`);
        });
        ['loadedmetadata', 'durationchange', 'timeupdate', 'play', 'pause', 'ended', 'ratechange'].forEach(event => audio.addEventListener(event, update));
        audio.addEventListener('error', showError);
        update();
    });
    // Vue mounts the server-rendered inbox on window.load, replacing its nodes.
    // Bind the final nodes and any later inbox updates, without duplicate listeners.
    const start = () => {
        initialize();
        new MutationObserver(initialize).observe(document.body, { childList: true, subtree: true });
    };
    if (document.readyState === 'complete') start();
    else window.addEventListener('load', start, { once: true });
})();
