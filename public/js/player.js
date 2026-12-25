const episodeForm = document.querySelector('.js-episode-form');
if (episodeForm) {
  const season = episodeForm.querySelector('.js-season');
  const episode = episodeForm.querySelector('.js-episode');
  const options = [...episode.options].map((option) => option.cloneNode(true));
  const updateEpisodes = () => {
    const current = episode.value;
    episode.replaceChildren(...options.filter((option) => option.classList.contains('season-' + season.value)).map((option) => option.cloneNode(true)));
    if ([...episode.options].some((option) => option.value === current)) episode.value = current;
    else episode.selectedIndex = [...episode.options].findIndex((option) => !option.disabled);
  };
  season.addEventListener('change', updateEpisodes);
  updateEpisodes();
  episodeForm.querySelector('.js-season-field').hidden = false;
}

const player = document.querySelector('.watch-player');
if (player) {
  const root = player.closest('.js-player');
  const config = JSON.parse(document.getElementById('player-config').textContent);
  const ui = root.querySelector('.player-ui');
  const seek = root.querySelector('.js-seek');
  const volume = root.querySelector('.js-volume');
  const mute = root.querySelector('.js-mute');
  const fullscreen = root.querySelector('.js-fullscreen');
  const loading = root.querySelector('.js-loading');
  const message = root.querySelector('.js-player-message');
  const status = document.querySelector('.js-progress-status');
  const token = document.querySelector('meta[name="csrf-token"]').content;
  let lastSaved = -1;
  let saving = false;
  let queued = false;
  let lastAttempt = 0;
  let retryTimer;
  let lastRecordedAt = 0;
  let pendingProgress;
  const clockOffset = (Number(config.serverTime) || Date.now()) - Date.now();
  let idleTimer;
  let seeking = false;
  let restored = false;
  let previousVolume = 1;
  const duration = () => Number.isFinite(player.duration) && player.duration > 0 ? player.duration : 0;
  const formatTime = (seconds) => {
    const value = Math.max(0, Math.floor(Number(seconds) || 0));
    const hours = Math.floor(value / 3600);
    const minutes = Math.floor(value % 3600 / 60);
    return (hours ? `${hours}:${String(minutes).padStart(2, '0')}` : String(minutes)) + `:${String(value % 60).padStart(2, '0')}`;
  };
  const fill = (input, value) => input.style.setProperty('--fill', `${Math.max(0, Math.min(100, value))}%`);
  const showMessage = (text) => { message.textContent = text; message.hidden = !text; };
  const busy = (value) => {
    loading.hidden = !value;
    root.classList.toggle('is-buffering', value);
  };
  const wake = () => {
    root.classList.remove('is-idle');
    clearTimeout(idleTimer);
    if (!player.paused) idleTimer = setTimeout(() => root.classList.add('is-idle'), 3000);
  };
  const updateTime = () => {
    const total = duration();
    if (!seeking) {
      seek.max = String(total);
      seek.value = String(player.currentTime || 0);
      seek.disabled = !total;
      fill(seek, total ? player.currentTime / total * 100 : 0);
      root.querySelector('.js-current-time').textContent = formatTime(player.currentTime);
    }
    root.querySelector('.js-total-time').textContent = formatTime(total);
    let buffered = 0;
    for (let i = 0; i < player.buffered.length; i++) {
      if (player.buffered.start(i) <= player.currentTime) buffered = player.buffered.end(i);
    }
    root.querySelector('.player-timeline').style.setProperty('--buffer', `${total ? buffered / total * 100 : 0}%`);
  };
  const updatePlay = () => {
    root.classList.toggle('is-paused', player.paused || player.ended);
    root.querySelectorAll('.js-play').forEach((button) => button.setAttribute('title', player.paused ? 'Воспроизвести' : 'Пауза'));
    root.querySelector('.js-play-icon').hidden = !player.paused;
    root.querySelector('.js-pause-icon').hidden = player.paused;
    if (player.paused) busy(false);
    wake();
  };
  const togglePlay = async () => {
    if (!player.paused) { player.pause(); return; }
    try {
      showMessage('');
      await player.play();
    } catch (error) {
      busy(false);
      showMessage(error.name === 'NotSupportedError' ? 'Этот формат видео не поддерживается браузером.' : 'Не удалось начать воспроизведение. Нажмите ещё раз или обновите страницу.');
    }
  };
  const jump = (seconds) => {
    if (!duration()) return;
    player.currentTime = Math.max(0, Math.min(duration(), player.currentTime + seconds));
    updateTime();
    wake();
  };
  const updateVolume = () => {
    const silent = player.muted || player.volume === 0;
    volume.value = String(silent ? 0 : player.volume);
    fill(volume, Number(volume.value) * 100);
    mute.setAttribute('title', silent ? 'Включить звук' : 'Выключить звук');
    root.querySelector('.js-volume-icon').hidden = silent;
    root.querySelector('.js-muted-icon').hidden = !silent;
    try { localStorage.setItem('specto-player-volume', String(player.volume)); localStorage.setItem('specto-player-muted', String(player.muted)); } catch { /* Storage can be disabled by the browser. */ }
  };
  const toggleMute = () => {
    if (player.muted || player.volume === 0) {
      player.muted = false;
      if (player.volume === 0) player.volume = previousVolume || 1;
    } else { previousVolume = player.volume; player.muted = true; }
    updateVolume();
  };
  const toggleFullscreen = async () => {
    try {
      if (document.fullscreenElement === root) await document.exitFullscreen();
      else if (root.requestFullscreen) await root.requestFullscreen();
      else if (player.webkitEnterFullscreen) player.webkitEnterFullscreen();
    } catch { showMessage('Полноэкранный режим недоступен в этом браузере.'); }
    wake();
  };
  const restore = () => {
    if (restored || !duration()) return;
    restored = true;
    player.currentTime = Math.max(0, Math.min(Number(config.position) || 0, duration()));
    updateTime();
  };

  root.querySelectorAll('.js-play').forEach((button) => button.addEventListener('click', togglePlay));
  root.querySelector('.js-skip-back').addEventListener('click', () => jump(-10));
  root.querySelector('.js-skip-forward').addEventListener('click', () => jump(10));
  player.addEventListener('click', togglePlay);
  mute.addEventListener('click', toggleMute);
  fullscreen.addEventListener('click', toggleFullscreen);
  if (!root.requestFullscreen && !player.webkitEnterFullscreen) fullscreen.hidden = true;
  document.addEventListener('fullscreenchange', () => {
    const active = document.fullscreenElement === root;
    fullscreen.setAttribute('title', active ? 'Выйти из полноэкранного режима' : 'Полноэкранный режим');
    root.querySelector('.js-enter-fullscreen').hidden = active;
    root.querySelector('.js-exit-fullscreen').hidden = !active;
  });
  volume.addEventListener('input', () => {
    player.volume = Number(volume.value);
    player.muted = false;
    if (player.volume > 0) previousVolume = player.volume;
    updateVolume();
  });
  root.querySelector('.js-speed').addEventListener('change', (event) => { player.playbackRate = Number(event.target.value); });
  seek.addEventListener('input', () => {
    seeking = true;
    fill(seek, duration() ? Number(seek.value) / duration() * 100 : 0);
    root.querySelector('.js-current-time').textContent = formatTime(seek.value);
    wake();
  });
  const commitSeek = () => {
    if (seeking && duration()) player.currentTime = Number(seek.value);
    seeking = false;
    updateTime();
  };
  seek.addEventListener('change', commitSeek);
  seek.addEventListener('blur', commitSeek);
  seek.addEventListener('pointercancel', () => { seeking = false; updateTime(); });
  root.addEventListener('pointermove', wake);
  root.addEventListener('pointerdown', wake);
  root.addEventListener('focusin', wake);
  root.addEventListener('keydown', (event) => {
    if (event.target.closest('input,select,textarea,button,a') || event.altKey || event.ctrlKey || event.metaKey) return;
    const key = event.key.toLowerCase();
    const actions = { ' ': togglePlay, k: togglePlay, m: toggleMute, f: toggleFullscreen, arrowleft: () => jump(-10), arrowright: () => jump(10), arrowup: () => { player.volume = Math.min(1, player.volume + .05); player.muted = false; }, arrowdown: () => { player.volume = Math.max(0, player.volume - .05); } };
    if (actions[key]) { event.preventDefault(); actions[key](); wake(); }
  });
  player.addEventListener('play', updatePlay);
  player.addEventListener('pause', updatePlay);
  player.addEventListener('ended', updatePlay);
  player.addEventListener('volumechange', updateVolume);
  player.addEventListener('loadedmetadata', restore);
  player.addEventListener('durationchange', () => { restore(); updateTime(); });
  player.addEventListener('timeupdate', updateTime);
  player.addEventListener('progress', updateTime);
  player.addEventListener('waiting', () => { if (!player.paused) busy(true); });
  player.addEventListener('seeking', () => { if (!player.paused) busy(true); });
  player.addEventListener('playing', () => { busy(false); showMessage(''); });
  player.addEventListener('seeked', () => { busy(false); updateTime(); });
  player.addEventListener('canplay', () => busy(false));
  player.addEventListener('error', () => {
    busy(false);
    root.classList.add('is-paused');
    showMessage('Не удалось загрузить видео. Обновите страницу или попробуйте позднее.');
    status.textContent = 'Видео недоступно.';
  });

  // Keep the existing authenticated progress endpoint and per-episode resume behavior.
  const position = () => player.ended ? Number(config.duration) : Math.max(0, Math.min(Math.floor(player.currentTime), Number(config.duration)));
  const progressSnapshot = () => {
    const current = position();
    if (!pendingProgress || pendingProgress.position_seconds !== current) {
      lastRecordedAt = Math.max(lastRecordedAt + 1, Date.now() + clockOffset);
      pendingProgress = { position_seconds: current, recorded_at: lastRecordedAt };
    }
    return pendingProgress;
  };
  const save = async () => {
    if (saving) { queued = true; return; }
    if (!Number.isFinite(player.currentTime) || player.readyState < 1) return;
    const progress = progressSnapshot();
    const current = progress.position_seconds;
    if (current === lastSaved) return;
    clearTimeout(retryTimer);
    saving = true;
    lastAttempt = Date.now();
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 15000);
    try {
      const response = await fetch(config.progressUrl, {
        method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify(progress),
        keepalive: true,
        signal: controller.signal,
      });
      if (!response.ok) throw new Error('Progress was not saved');
      lastSaved = current;
      status.textContent = 'Прогресс просмотра сохранён.';
    } catch {
      status.textContent = 'Не удалось сохранить прогресс. Повторим попытку автоматически.';
      retryTimer = setTimeout(save, 10000);
    } finally {
      clearTimeout(timeout);
      saving = false;
      if (queued) { queued = false; save(); }
    }
  };
  player.addEventListener('timeupdate', () => { if (!player.paused && Math.abs(position() - lastSaved) >= 10 && Date.now() - lastAttempt >= 10000) save(); });
  player.addEventListener('pause', save);
  player.addEventListener('ended', save);
  const beacon = () => {
    if (player.readyState < 1 || position() === lastSaved) return;
    const data = new FormData();
    const progress = progressSnapshot();
    data.set('_token', token);
    data.set('position_seconds', String(progress.position_seconds));
    data.set('recorded_at', String(progress.recorded_at));
    navigator.sendBeacon(config.progressUrl, data);
  };
  window.addEventListener('pagehide', beacon);
  document.addEventListener('visibilitychange', () => { if (document.hidden) beacon(); });
  // Switch only after initialization, leaving native controls as a no-JS fallback.
  try {
    const savedVolume = localStorage.getItem('specto-player-volume');
    if (savedVolume !== null && Number.isFinite(Number(savedVolume))) player.volume = Math.max(0, Math.min(1, Number(savedVolume)));
    player.muted = localStorage.getItem('specto-player-muted') === 'true';
  } catch { /* Use browser defaults if local storage is unavailable. */ }
  previousVolume = player.volume || 1;
  updateVolume();
  updateTime();
  updatePlay();
  if (player.readyState >= 1) restore();
  if (episodeForm) {
    root.querySelector('.js-episode-slot').append(episodeForm);
    root.classList.add('has-episodes');
    document.querySelector('.js-episode-fallback').hidden = true;
  }
  ui.hidden = false;
  player.controls = false;
}
