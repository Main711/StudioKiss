(() => {
  const menu = document.querySelector('.menu-trigger'), nav = document.querySelector('.site-nav');
  if (menu && nav) {
    const set = open => {menu.setAttribute('aria-expanded', String(open)); nav.classList.toggle('open', open);};
    menu.addEventListener('click', () => set(menu.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
    document.addEventListener('keydown', e => { if(e.key==='Escape' && nav.classList.contains('open')) {set(false);menu.focus();} });
    matchMedia('(min-width:1001px)').addEventListener('change', () => set(false));
  }
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  document.querySelectorAll('[data-carousel]').forEach(root => {
    const track = root.querySelector('.carousel-track');
    if (!track) return;
    let paused = false, timer;
    function move(dir) {
      const first=track.firstElementChild;
      if(!first)return;
      const gap=parseFloat(getComputedStyle(track).columnGap)||0, step=first.getBoundingClientRect().width+gap;
      const max=track.scrollWidth-track.clientWidth;
      if(max<2)return;
      let target=track.scrollLeft+dir*step;
      if(dir>0&&track.scrollLeft>=max-2)target=0;
      else if(dir<0&&track.scrollLeft<=2)target=max;
      track.scrollTo({left:target,behavior:reduced.matches?'auto':'smooth'});
    }
    root.querySelector('[data-prev]')?.addEventListener('click',()=>move(-1));
    root.querySelector('[data-next]')?.addEventListener('click',()=>move(1));
    const pause=root.querySelector('[data-pause]');
    const refresh=()=>{clearInterval(timer);if(!paused&&!reduced.matches&&root.dataset.autoplay==='true')timer=setInterval(()=>{if(!root.matches(':hover')&&!root.contains(document.activeElement)&&!document.hidden)move(1);},4800);};
    pause?.addEventListener('click',()=>{paused=!paused;pause.textContent=paused?'▶':'Ⅱ';pause.setAttribute('aria-label',paused?'Возобновить':'Остановить');refresh();});
    reduced.addEventListener('change',refresh);refresh();
  });
  const box=document.querySelector('#sk-lightbox');
  if (box) {
    let list=[], current=0, trigger;
    const show = () => {const e=list[current];box.querySelector('img').src=e.dataset.full;box.querySelector('img').alt=e.dataset.caption;box.querySelector('[data-caption]').textContent=e.dataset.caption;};
    const step = n => {current=(current+n+list.length)%list.length;show();};
    document.addEventListener('click', e => {const btn=e.target.closest('[data-full]');if(!btn)return;trigger=btn;const scope=btn.closest('[data-gallery]')||document;list=[...scope.querySelectorAll('[data-full]')];current=list.indexOf(btn);show();box.showModal();});
    box.querySelector('[data-close]').addEventListener('click',()=>box.close());
    box.querySelector('[data-light-prev]').addEventListener('click',()=>step(-1));
    box.querySelector('[data-light-next]').addEventListener('click',()=>step(1));
    box.addEventListener('keydown', e=>{if(e.key==='ArrowLeft')step(-1);else if(e.key==='ArrowRight')step(1);});
    box.addEventListener('click',e=>{if(e.target===box)box.close();});
    box.addEventListener('close',()=>trigger?.focus());
  }
})();
