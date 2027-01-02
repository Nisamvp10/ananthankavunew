const menu = document.querySelector('#menu');
const nav = document.querySelector('nav');
function toggleMenu(open) {
  nav.classList.toggle('open',open);
  menu.setAttribute('aria-expanded', String(open));
  menu.textContent = open ? '×' : '☰';
}
menu.onclick = () => toggleMenu(!nav.classList.contains('open'));
document.addEventListener('click', e => {
  if (!menu.contains(e.target)) toggleMenu(false);
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && nav.classList.contains('open')) {
    toggleMenu(false);
    menu.focus();
  }
});
const links = Array.from(nav.querySelectorAll('a'));
function highlight() {
  const section = ['about','poojas','gallery'].filter(id => document.getElementById(id)?.getBoundingClientRect().top <= 160).pop();
  const page = document.body.classList.contains('home') ? section || 'home' : location.pathname.split('/').pop().replace(/^preview-|\.html$/g,'').replace('contactus','contact');
  links.forEach(a => a.classList.toggle('current',a.textContent.toLowerCase() === page));
}
highlight();
window.addEventListener('scroll',highlight,{passive:true});
const photos = Array.from(document.querySelectorAll('.photos a'));
const viewer = document.querySelector('#gallery dialog');
if (viewer?.showModal) {
  let current;
  function show(index) {
    current = (index + photos.length) % photos.length;
    const image = viewer.querySelector('img');
    image.src = photos[current].href;
    image.alt = photos[current].firstElementChild.alt;
    viewer.querySelector('.caption').textContent = image.alt + '  Â·  ' + (current+1) + ' / ' + photos.length;
  }
  photos.forEach((link,i) => link.onclick = e => {
    e.preventDefault();
    show(i);
    viewer.showModal();
  });
  viewer.querySelector('[data-close]').onclick = () => viewer.close();
  viewer.querySelectorAll('[data-step]').forEach(b => b.onclick = () => show(current + Number(b.dataset.step)));
  viewer.onkeydown = e => {
    if (e.key === 'ArrowLeft') show(current-1);
    if (e.key === 'ArrowRight') show(current+1);
  };
}
const bookingForm = document.querySelector('.booking form');
if (bookingForm) {
  const picker = bookingForm.elements.pooja;
  const custom = bookingForm.elements.custom_pooja;
  const country = bookingForm.elements.country;
  const rate = bookingForm.querySelector('.booking-rate');
  const requested = (picker.dataset.selected || new URLSearchParams(location.search).get('pooja') || '').trim();
  const aliases = {
    'Kala Sarppa Dosha Pariharam': /^kaala?\s*sarppa dosha pariharam$/i,
    '8 Uruli Noorum Paalum': /^8 uruli nurum palum\b/i
  };
  if (requested) {
    const choice = [...picker.options].find(o => o.value === requested ||
      (Object.prototype.hasOwnProperty.call(aliases,requested) && aliases[requested].test(o.value)));
    picker.value = choice ? choice.value : '__custom';
    if (!choice) custom.value = requested;
  }
  if (country.dataset.selected) country.value = country.dataset.selected;
  function updateRate() {
    const manual = picker.value === '__custom';
    custom.parentElement.hidden = !manual;
    custom.disabled = !manual;
    custom.required = manual;
    const amount = picker.selectedOptions[0]?.dataset.rate;
    rate.textContent = amount ? picker.value + ' · ' + amount :
      manual ? 'Please confirm the rate with the temple.' : '';
  }
  picker.addEventListener('change',updateRate);
  updateRate();
  const send = bookingForm.querySelector('[type=submit]');
  if (!send.disabled) {
    bookingForm.addEventListener('submit', event => {
      if (bookingForm.dataset.busy) { event.preventDefault(); return; }
      bookingForm.dataset.busy = '1';
      try { sessionStorage.setItem('ananthankavu.sound.v1.next', JSON.stringify({
        url:location.origin + location.pathname + '#book',time:Date.now()
      })); } catch {}
      send.textContent = 'Submitting…';
    });
    window.addEventListener('pageshow', () => {
      delete bookingForm.dataset.busy;
      send.textContent = 'Submit booking →';
    });
  }
}
document.querySelectorAll('input[placeholder],textarea[placeholder]').forEach(el => el.setAttribute('aria-label',el.placeholder));
document.querySelectorAll('[data-dismiss=alert]').forEach(el => el.onclick = e => {
  e.preventDefault();
  el.closest('.alert').remove();
});
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    entry.target.animate([{opacity:0,transform:'translateY(8px)'},{opacity:1,transform:'none'}],{duration:380,easing:'ease-out'});
    observer.unobserve(entry.target);
  }));
  document.querySelectorAll('main .split img, .photos, .pair, .rite img, .members').forEach(section => observer.observe(section));
}

const filmRail = document.querySelector('.film-rail');
if (filmRail && filmRail.children.length > 1) {
  const controls = filmRail.nextElementSibling;
  const [prev, next] = controls.querySelectorAll('button');
  const cards = Array.from(filmRail.children);
  const pad = n => String(n).padStart(2,'0');
  const step = () => cards[1].offsetLeft - cards[0].offsetLeft;
  function updateFilms() {
    const max = filmRail.scrollWidth - filmRail.clientWidth;
    controls.hidden = max < 2;
    prev.disabled = filmRail.scrollLeft < 2;
    next.disabled = filmRail.scrollLeft >= max - 2;
    const pages = 1 + Math.ceil(max / step());
    const page = next.disabled ? pages : Math.round(filmRail.scrollLeft/step())+1;
    controls.querySelector('output').textContent = pad(page)+' / '+pad(pages);
  }
  function advance(direction) {
    filmRail.scrollBy({left:direction*step(),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'});
  }
  prev.onclick = () => advance(-1);
  next.onclick = () => advance(1);
  filmRail.addEventListener('scroll',updateFilms,{passive:true});
  new ResizeObserver(updateFilms).observe(filmRail);
  updateFilms();
}

const player = document.querySelector('.film-player');
if (player?.showModal) {
  const screen = player.querySelector('.film-screen');
  const close = player.querySelector('.film-close');
  close.onclick = () => player.close();
  player.addEventListener('close', () => screen.replaceChildren());
  document.querySelectorAll('.film[data-video]').forEach(card => {
    card.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      const title = card.querySelector('.film-name span').textContent;
      player.querySelector('h3').textContent = title;
      player.querySelector('a').href = card.href;
      const frame = document.createElement('iframe');
      frame.title = title;
      frame.allowFullscreen = true;
      frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
      frame.src = 'https://www.facebook.com/plugins/video.php?' +
        new URLSearchParams({href:card.href,show_text:'false',width:'800',autoplay:'true'});
      screen.replaceChildren(frame);
      player.showModal();
    });
  });
}
