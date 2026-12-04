(function(){
  // header shadow on scroll
  const hdr=document.getElementById('hdr');
  addEventListener('scroll',()=>hdr.classList.toggle('scrolled',scrollY>10),{passive:true});

  // mobile drawer
  const dr=document.getElementById('drawer'),bg=document.getElementById('burger');
  const setDr=o=>{dr.classList.toggle('open',o);dr.setAttribute('aria-hidden',!o);bg.setAttribute('aria-expanded',o)};
  bg.onclick=()=>setDr(true);
  document.getElementById('drawerClose').onclick=()=>setDr(false);
  dr.addEventListener('click',e=>{if(e.target===dr||e.target.closest('a'))setDr(false)});
  addEventListener('keydown',e=>{if(e.key==='Escape')setDr(false)});

  // hero photo slider (text stays fixed)
  (function(){
  const frame=document.getElementById('heroFrame');if(!frame)return;
  const pics=[...frame.querySelectorAll('img')],dots=[...document.querySelectorAll('#dots button')];if(pics.length<2)return;
  let cur=0,timer;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  function go(i){
    cur=(i+pics.length)%pics.length;
    pics.forEach((p,k)=>p.classList.toggle('on',k===cur));
    dots.forEach((d,k)=>d.setAttribute('aria-current',k===cur));
    restart();
  }
  function restart(){clearInterval(timer);if(!reduce)timer=setInterval(()=>go(cur+1),5000)}
  document.getElementById('prev').onclick=()=>go(cur-1);
  document.getElementById('next').onclick=()=>go(cur+1);
  dots.forEach((d,k)=>d.onclick=()=>go(k));
  frame.addEventListener('mouseenter',()=>clearInterval(timer));frame.addEventListener('mouseleave',restart);
  let sx=null;frame.addEventListener('pointerdown',e=>{sx=e.clientX});
  frame.addEventListener('pointerup',e=>{if(sx===null)return;const dx=e.clientX-sx;sx=null;if(Math.abs(dx)>40)go(cur+(dx<0?1:-1))});
  restart();
  })();

  // dots for swipe carousels (shown only when the row actually scrolls)
  document.querySelectorAll('[data-dots]').forEach(row=>{
    const bar=document.createElement('div');bar.className='cdots';row.after(bar);
    let btns=[];
    const pad=()=>parseFloat(getComputedStyle(row).paddingLeft)||0;
    const sync=()=>{let best=0,bd=1e9;
      btns.forEach(([b,el],k)=>{const d=Math.abs(el.offsetLeft-row.offsetLeft-pad()-row.scrollLeft);if(d<bd){bd=d;best=k}});
      if(btns.length&&row.scrollLeft+row.clientWidth>=row.scrollWidth-4)best=btns.length-1;
      btns.forEach(([b],k)=>b.setAttribute('aria-current',k===best))};
    const build=()=>{
      const vis=[...row.children].filter(el=>getComputedStyle(el).display!=='none');
      bar.innerHTML='';btns=vis.map((el,k)=>{const b=document.createElement('button');b.type='button';b.setAttribute('aria-label','Show item '+(k+1));
        b.onclick=()=>row.scrollTo({left:el.offsetLeft-row.offsetLeft-pad(),behavior:'smooth'});bar.append(b);return [b,el]});
      bar.classList.toggle('on',row.scrollWidth>row.clientWidth+4);sync();
    };
    row.addEventListener('scroll',()=>requestAnimationFrame(sync),{passive:true});
    addEventListener('resize',build);build();
  });

  // About us dropdown: click/tap toggle, close on outside click or link
  document.querySelectorAll('.dd').forEach(dd=>{const b=dd.querySelector('.dd-btn');
    b.addEventListener('click',e=>{e.stopPropagation();const o=dd.classList.toggle('open');b.setAttribute('aria-expanded',o)});
    dd.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{dd.classList.remove('open');b.setAttribute('aria-expanded',false);a.blur()}));
    document.addEventListener('click',()=>{dd.classList.remove('open');b.setAttribute('aria-expanded',false)});
    dd.addEventListener('keydown',e=>{if(e.key==='Escape'){dd.classList.remove('open');b.setAttribute('aria-expanded',false);b.focus()}});});

  // reviews scroller
  const tr=document.getElementById('rvTrack');
  if(tr&&tr.querySelector('.rv')){
    const step=()=>tr.querySelector('.rv').offsetWidth+22;
    document.getElementById('rvPrev').onclick=()=>tr.scrollBy({left:-step(),behavior:'smooth'});
    document.getElementById('rvNext').onclick=()=>tr.scrollBy({left:step(),behavior:'smooth'});
  }

  // patient videos: coverflow
  (function(){
    const stage=document.getElementById('vflow');if(!stage)return;
    const cards=[...stage.querySelectorAll('.vcard')],n=cards.length,S=0.86;let cur=0,soundOn=false,inView=true;
    cards.forEach(c=>{if(c.dataset.src){const v=document.createElement('video');v.src=c.dataset.src;if(c.dataset.poster)v.poster=c.dataset.poster;v.muted=true;v.loop=true;v.playsInline=true;v.setAttribute('playsinline','');v.preload='none';const ph=c.querySelector('.ph');if(ph)ph.remove();c.prepend(v);c._v=v;const pb=document.createElement('b');pb.className='vprog';c.append(pb);v.addEventListener('timeupdate',()=>{if(v.duration)pb.style.setProperty('--p',v.currentTime/v.duration)})}c._off=null});
    const setIcon=c=>{const on=soundOn&&c._v;c.querySelector('.x').style.display=on?'none':'';c.querySelector('.w').style.display=on?'':'none'};
    function info(){const c=cards[cur];document.getElementById('vName').textContent=c.dataset.name+', '+c.dataset.country;const sub=document.getElementById('vSub');sub.innerHTML='';const chip=document.createElement('span');chip.textContent=c.dataset.cat;sub.append(chip,document.createTextNode(c.dataset.q));document.getElementById('vCount').textContent=String(cur+1).padStart(2,'0')+' / '+String(n).padStart(2,'0')}
    function layout(){
      const W=cards[0].offsetWidth,gap=Math.max(14,W*.07);
      cards.forEach((c,i)=>{
        let off=i-cur;if(off>n/2)off-=n;if(off<=-n/2)off+=n;const a=Math.abs(off);
        const x=a?Math.sign(off)*(W/2+W*S/2+gap+(a-1)*(W*S+gap)):0;
        const jump=c._off!==null&&Math.abs(off-c._off)>2;c.classList.toggle('nojump',jump);
        c.style.transform='translateX('+x+'px) scale('+(a?S:1)+')';c.style.zIndex=10-a;c.style.opacity=a>2?0:1;
        c.classList.toggle('active',a===0);c.classList.toggle('noplay',a===0&&!c._v);c.setAttribute('aria-hidden',a!==0);c.querySelector('.vmute').tabIndex=a===0?0:-1;
        if(jump)requestAnimationFrame(()=>requestAnimationFrame(()=>c.classList.remove('nojump')));c._off=off;
        if(c._v){if(a===0){c._v.muted=!soundOn;if(inView)c._v.play().catch(()=>{})}else{c._v.pause();c._v.muted=true}}
        setIcon(c);
      });info();
    }
    const go=i=>{cur=(i+n)%n;layout()};
    if('IntersectionObserver' in window)new IntersectionObserver(es=>{inView=es[0].isIntersecting;const v=cards[cur]._v;if(v){inView?v.play().catch(()=>{}):v.pause()}},{threshold:.3}).observe(stage);
    document.getElementById('vPrev').onclick=()=>go(cur-1);document.getElementById('vNext').onclick=()=>go(cur+1);
    stage.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'){go(cur-1);e.preventDefault()}if(e.key==='ArrowRight'){go(cur+1);e.preventDefault()}});
    cards.forEach(c=>c.querySelector('.vmute').addEventListener('click',e=>{e.stopPropagation();soundOn=!soundOn;if(c._v)c._v.muted=!soundOn;setIcon(c)}));
    let sx=null,sy=null;
    stage.addEventListener('pointerdown',e=>{sx=e.clientX;sy=e.clientY});
    stage.addEventListener('pointerup',e=>{if(sx===null)return;const dx=e.clientX-sx,dy=e.clientY-sy;sx=null;if(Math.abs(dx)>40&&Math.abs(dx)>Math.abs(dy)){go(cur+(dx<0?1:-1));return}const c=e.target.closest('.vcard');if(c&&!c.classList.contains('active'))go(+c.dataset.i)});
    stage.addEventListener('pointercancel',()=>{sx=null});
    addEventListener('resize',layout);layout();
  })();

})();
