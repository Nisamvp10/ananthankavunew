(() => {
  const audio = document.querySelector('#temple-audio');
  const button = document.querySelector('#sound-toggle');
  if (!audio || !button) return;
  const movie = document.querySelector('.film-player');
  const song = audio.src;
  const key = 'ananthankavu.sound.v1';
  let saved;
  try { saved = JSON.parse(sessionStorage.getItem(key)); } catch {}
  // Only carry playback between internal links, never across a fresh visit.
  const nav = performance.getEntriesByType('navigation')[0];
  let internal = false;
  try {
    const target = JSON.parse(sessionStorage.getItem(key+'.next'));
    sessionStorage.removeItem(key+'.next');
    internal = target?.url === location.href && Date.now()-target.time < 30000;
  } catch {}
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || link.target || event.metaKey || event.ctrlKey || event.shiftKey) return;
    const next = new URL(link.href);
    if (next.origin !== location.origin || next.pathname === location.pathname) return;
    try { sessionStorage.setItem(key+'.next',JSON.stringify({url:next.href,time:Date.now()})); } catch {}
  });
  const gate = document.querySelector('.temple-entry');
  let entering = !saved || nav?.type === 'reload' || (!internal && nav?.type !== 'back_forward');
  if (entering) {
    saved = {intro:true,wanted:true,time:0,volume:saved?.volume || .48,muted:false};
  }
  const dock = button.closest('.sound-dock');
  const slider = dock.querySelector('input');
  const mute = dock.querySelector('.sound-mute');
  let previousVolume = .48;
  function syncVolume() {
    const level = audio.muted ? 0 : Math.round(audio.volume*100);
    if (level) previousVolume = audio.volume;
    slider.value = level;
    slider.setAttribute('aria-valuetext',level+'%');
    slider.title = 'Volume '+level+'%';
    mute.setAttribute('aria-label',level ? 'Mute' : 'Unmute');
    mute.title = level ? 'Mute' : 'Unmute';
    mute.classList.toggle('silent',!level);
  }
  function setVolume(value) {
    audio.volume = value;
    audio.muted = value === 0;
    syncVolume();
    remember();
    if (value && blocked && wanted) start();
  }
  slider.oninput = () => setVolume(Number(slider.value)/100);
  mute.onclick = () => setVolume(audio.muted || !audio.volume ? previousVolume : 0);
  audio.addEventListener('volumechange',syncVolume);
  let intro = saved?.intro !== false;
  let wanted = saved?.wanted !== false;
  let blocked = false;
  let suspended = false;
  let leaving = false;
  let failed = false;
  let attempt = 0;

  function remember() {
    if (entering) return;
    try {
      sessionStorage.setItem(key, JSON.stringify({
        intro, wanted, time: audio.currentTime, volume: audio.volume, muted: audio.muted
      }));
    } catch {}
  }

  function render() {
    const playing = !audio.paused && !audio.ended;
    const label = failed ? 'Retry sound' : playing ? 'Pause' :
      audio.currentTime > 0 ? 'Continue' : intro ? 'Play sound' : 'Play song';
    const track = intro ? 'Shankha' : 'Temple song';
    button.querySelector('span').textContent = label;
    button.setAttribute('aria-label', label + ' · ' + track);
    button.title = track;
    button.querySelector('path').setAttribute('d', playing ?
      'M5 4h5v16H5zM14 4h5v16h-5z' : 'M6 4v16l14-8z');
    audio.setAttribute('aria-label', track);
  }

  async function start() {
    if (entering || movie?.open || leaving) return;
    const id = ++attempt;
    wanted = true;
    blocked = failed = false;
    try {
      await audio.play();
    } catch (error) {
      if (id !== attempt) return;
      blocked = error.name === 'NotAllowedError';
      failed = !blocked && error.name !== 'AbortError';
    }
    if (id === attempt) render();
  }

  function selectTrack(time) {
    ++attempt;
    audio.preload = 'auto';
    audio.autoplay = !entering && wanted && !suspended;
    audio.loop = !intro;
    audio.src = intro ? audio.dataset.intro : song;
    if (time > 0) audio.currentTime = time;
    render();
    if (!entering && wanted && !suspended) start();
  }

  function beginSong() {
    intro = false;
    wanted = true;
    selectTrack(0);
    remember();
  }
  audio.addEventListener('ended', () => { if (intro) beginSong(); });
  audio.addEventListener('error', () => {
    if (intro) beginSong();
    else { failed = true; render(); }
  });
  audio.addEventListener('play', () => {
    wanted = true;
    blocked = failed = false;
    render();
  });
  audio.addEventListener('pause', () => {
    if (!audio.paused || audio.ended || suspended || leaving || audio.error) return;
    wanted = false;
    audio.autoplay = false;
    ++attempt;
    render();
    remember();
  });
  button.addEventListener('click', () => {
    if (failed) { wanted = true; selectTrack(0); }
    else if (audio.paused) start();
    else { wanted = false; audio.autoplay = false; audio.pause(); }
    render();
  });
  // Retry only on a genuine activation, never after an explicit pause or mute.
  function activate(event) {
    if (!event.isTrusted || !wanted || !blocked || suspended || leaving ||
        movie?.open || audio.muted || !audio.volume || !audio.paused) return;
    if (event.target.closest?.('.sound-dock,audio,video,dialog,[data-video]')) return;
    if (event.type === 'keydown' && (event.repeat || event.ctrlKey || event.metaKey ||
        event.altKey || ['Escape','Shift','Control','Alt','Meta'].includes(event.key))) return;
    if (event.type === 'pointerup' && event.button !== 0) return;
    start();
  }
  for (const type of ['pointerup','touchend','click','keydown']) {
    document.addEventListener(type,activate,{capture:true,passive:true});
  }
  if (movie) {
    document.querySelectorAll('.film[data-video]').forEach(card => {
      card.addEventListener('click', () => {
        if (!movie.open) return;
        suspended = true;
        ++attempt;
        audio.pause();
        render();
      });
    });
    movie.addEventListener('close', () => {
      if (!suspended) return;
      suspended = false;
      if (wanted) start();
    });
  }
  window.addEventListener('pagehide', () => {
    leaving = true;
    ++attempt;
    remember();
    audio.pause();
  });
  window.addEventListener('pageshow', event => {
    if (!event.persisted) return;
    leaving = false;
    if (entering) return;
    try { saved = JSON.parse(sessionStorage.getItem(key)); } catch {}
    if (saved) {
      intro = saved.intro;
      wanted = saved.wanted;
      audio.volume = saved.volume;
      audio.muted = saved.muted;
      selectTrack(saved.time);
    } else if (wanted) start();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden && !leaving) remember();
    if (!document.hidden && wanted && blocked && !suspended && audio.paused) start();
  });
  audio.volume = saved?.volume ?? .48;
  audio.muted = saved?.muted ?? false;
  syncVolume();
  dock.hidden = false;
  button.hidden = false;
  if (entering && gate?.showModal) {
    gate.showModal();
    let timer;
    const enter = withSound => {
      if (!entering) return;
      clearTimeout(timer);
      entering = false;
      wanted = withSound;
      // Keep play() in the button gesture, before the visual transition.
      if (withSound) start();
      remember();
      gate.classList.add('departing');
      const finish = () => {
        gate.close();
        document.querySelector('header .brand')?.focus({preventScroll:true});
      };
      if (matchMedia('(prefers-reduced-motion: reduce)').matches) finish();
      else setTimeout(finish,550);
    };
    gate.querySelector('button').addEventListener('click', () => enter(true));
    timer = setTimeout(() => enter(true), 3000);
    gate.addEventListener('cancel', event => {
      event.preventDefault();
      enter(false);
    });
  } else {
    entering = false;
  }
  selectTrack(saved?.time || 0);
})();
