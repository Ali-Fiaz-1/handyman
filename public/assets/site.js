(function(){
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = matchMedia('(hover:hover) and (pointer:fine)').matches;
  var loader = document.getElementById('loader');
  var ok = window.gsap && window.ScrollTrigger;

  // ---------- glass header ----------
  var hdr=document.getElementById('hdr');
  function hs(){ if(hdr && !hdr.classList.contains('solid')) hdr.classList.toggle('scrolled', (window.scrollY||document.documentElement.scrollTop)>40); }
  addEventListener('scroll',hs,{passive:true}); hs();

  // ---------- list builder (works without animation) ----------
  var field = document.getElementById('tasksField'), out = document.getElementById('picked');
  function sync(){
    var t = Array.from(document.querySelectorAll('.task.on')).map(function(x){return x.dataset.t});
    if (field) field.value = t.join(' | ');
    if (out) out.textContent = t.length ? t.length + ' job' + (t.length>1?'s':'') + ' on your list' : 'Tap the jobs you need done';
  }
  document.querySelectorAll('.task').forEach(function(el){
    function tog(){ el.classList.toggle('on'); el.setAttribute('aria-checked', el.classList.contains('on')); sync();
      if (ok && !reduce) gsap.fromTo(el,{scale:.96},{scale:1,duration:.5,ease:'elastic.out(1,.4)'}); }
    el.addEventListener('click',tog);
    el.addEventListener('keydown',function(ev){ if(ev.key===' '||ev.key==='Enter'){ev.preventDefault();tog();} });
  });

  document.querySelectorAll('[data-add]').forEach(function(a){
    a.addEventListener('click',function(){
      document.querySelectorAll('.task').forEach(function(t){ if(t.dataset.t===a.dataset.add && !t.classList.contains('on')) t.click(); });
    });
  });

  // ---------- mobile menu ----------
  var burger=document.getElementById('burger'), menu=document.getElementById('mobileMenu');
  if(burger&&menu){
    var setMenu=function(open){
      burger.setAttribute('aria-expanded',open); menu.classList.toggle('open',open); document.body.classList.toggle('menu-open',open);
      if(open&&ok&&!reduce) gsap.fromTo(menu.querySelectorAll('a'),{y:30,opacity:0},{y:0,opacity:1,stagger:.06,duration:.5,ease:'power3.out'});
    };
    burger.addEventListener('click',function(){ setMenu(burger.getAttribute('aria-expanded')!=='true'); });
    menu.querySelectorAll('a').forEach(function(a){ a.addEventListener('click',function(){ setMenu(false); }); });
  }

  // ---------- FAQ ----------
  document.querySelectorAll('.faq').forEach(function(f){
    var q=f.querySelector('.faq-q'), a=f.querySelector('.faq-a'), p=f.querySelector('.plus');
    q.addEventListener('click',function(){
      var open=q.getAttribute('aria-expanded')==='true';
      q.setAttribute('aria-expanded',!open);
      if(ok&&!reduce){ gsap.to(a,{height:open?0:'auto',duration:.5,ease:'power3.inOut'}); gsap.to(p,{rotate:open?0:45,duration:.4}); }
      else { a.style.height=open?'0':'auto'; }
    });
  });

  if (!ok || reduce) {
    if (loader) loader.remove();
    document.querySelectorAll('.sw').forEach(function(x){x.style.opacity=1});
    document.querySelectorAll('[data-count]').forEach(function(x){x.textContent=x.dataset.count+(x.dataset.suffix||'')});
    var tp=document.getElementById('tape'); if(tp) tp.style.display='none';
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // ---------- smooth scroll ----------
  var lenis;
  if (window.Lenis) {
    lenis = new Lenis({ lerp: .1 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function(t){ lenis.raf(t*1000); });
    gsap.ticker.lagSmoothing(0);
    document.querySelectorAll('a[href*="#"]').forEach(function(a){
      a.addEventListener('click',function(ev){
        var u=new URL(a.href,location.href);
        if(u.pathname!==location.pathname) return;
        var t=u.hash && document.querySelector(u.hash);
        if(t){ ev.preventDefault(); lenis.scrollTo(t,{offset:-80,duration:1.4}); }
      });
    });
  }

  // ---------- hero intro ----------
  function hero(){
    var tl=gsap.timeline({defaults:{ease:'power4.out'}});
    tl.from('[data-words] .w',{yPercent:115,rotate:6,duration:1,stagger:.045},0)
      .from('.hero-in',{y:30,opacity:0,duration:.9,stagger:.12},.35)
      .from('.hero-img',{y:120,opacity:0,scale:.85,duration:1.2,stagger:.15},.2);
    if (fine) {
      var art=document.getElementById('heroArt');
      if(art) document.getElementById('hero').addEventListener('mousemove',function(ev){
        var x=ev.clientX/innerWidth-.5, y=ev.clientY/innerHeight-.5;
        art.querySelectorAll('[data-depth]').forEach(function(el){ gsap.to(el,{x:x*el.dataset.depth,y:y*el.dataset.depth,duration:.9,ease:'power2.out',overwrite:'auto'}); });
      });
    }
  }
  if (loader) {
    document.body.classList.add('loading'); if(lenis) lenis.stop();
    var n={v:0}, num=document.getElementById('loadNum');
    var done=function(){ document.body.classList.remove('loading'); if(lenis) lenis.start(); loader.remove(); ScrollTrigger.refresh(); };
    gsap.timeline()
      .from('#loadName',{yPercent:110,duration:.7,ease:'power4.out'})
      .to('#loadTape',{scaleX:1,duration:.8,ease:'power2.inOut'},.2)
      .to(n,{v:100,duration:.8,ease:'power2.inOut',onUpdate:function(){num.textContent=Math.round(n.v)+'%'}},.2)
      .to(loader,{yPercent:-100,duration:.9,ease:'power4.inOut',onStart:hero,onComplete:done});
    setTimeout(function(){ if(document.getElementById('loader')) done(); },6000);
  } else hero();

  // ---------- global scroll effects ----------
  if(document.getElementById('heroBg')) gsap.to('#heroBg',{scale:1.12,ease:'none',scrollTrigger:{trigger:'#hero',start:'top top',end:'bottom top',scrub:true}});
  gsap.to('#tape',{scaleX:1,ease:'none',scrollTrigger:{trigger:document.body,start:'top top',end:'bottom bottom',scrub:.3}});

  gsap.utils.toArray('[data-rise]').forEach(function(el){
    gsap.from(el,{y:50,opacity:0,duration:1.2,ease:'power3.out',clearProps:'transform',scrollTrigger:{trigger:el,start:'top 90%'}});
  });
  gsap.utils.toArray('[data-parallax]').forEach(function(el){
    gsap.fromTo(el,{y:0},{y:-(parseFloat(el.dataset.parallax)||40),ease:'none',scrollTrigger:{trigger:el.parentNode,start:'top bottom',end:'bottom top',scrub:true}});
  });
  gsap.utils.toArray('[data-mask]').forEach(function(el){
    gsap.from(el,{clipPath:'inset(100% 0% 0% 0%)',duration:1.5,ease:'power4.inOut',scrollTrigger:{trigger:el,start:'top 80%'}});
  });
  gsap.utils.toArray('[data-zoom]').forEach(function(el){
    gsap.fromTo(el,{scale:1.3},{scale:1,ease:'none',scrollTrigger:{trigger:el,start:'top bottom',end:'bottom top',scrub:true}});
  });
  gsap.matchMedia().add('(min-width:768px)',function(){
    gsap.utils.toArray('[data-col]').forEach(function(c){
      var d=parseFloat(c.dataset.col);
      gsap.fromTo(c,{y:d},{y:-d,ease:'none',scrollTrigger:{trigger:'#gallery',start:'top bottom',end:'bottom top',scrub:.5}});
    });
  });
  if(document.getElementById('ctaMan'))
    gsap.from('#ctaMan',{xPercent:25,opacity:0,duration:1.2,ease:'power4.out',scrollTrigger:{trigger:'#cta',start:'top 65%'}});
  gsap.utils.toArray('.scrub').forEach(function(p){
    gsap.to(p.querySelectorAll('.sw'),{opacity:1,stagger:.05,ease:'none',scrollTrigger:{trigger:p,start:'top 80%',end:'bottom 55%',scrub:true}});
  });
  gsap.utils.toArray('[data-count]').forEach(function(el){
    var o={v:0};
    gsap.to(o,{v:parseFloat(el.dataset.count),duration:1.8,ease:'power2.out',scrollTrigger:{trigger:el,start:'top 90%'},onUpdate:function(){el.textContent=Math.round(o.v)+(el.dataset.suffix||'')}});
  });
  gsap.utils.toArray('.blob').forEach(function(b,i){
    gsap.to(b,{x:i%2?60:-60,y:i%2?-40:50,scale:1.15,duration:7+i*2,repeat:-1,yoyo:true,ease:'sine.inOut'});
  });
  if(document.getElementById('proLine'))
    gsap.fromTo('#proLine',{scaleX:0},{scaleX:1,ease:'none',scrollTrigger:{trigger:'#process',start:'top 60%',end:'center 40%',scrub:.4}});
  if(document.querySelector('.band-text'))
    gsap.fromTo('.band-text',{scale:.6,opacity:.2},{scale:1,opacity:1,ease:'none',scrollTrigger:{trigger:'#band',start:'top 80%',end:'center center',scrub:.5}});

  // ---------- services hover preview ----------
  var pv=document.getElementById('preview');
  if(pv && fine){
    var pimg=pv.querySelector('img'), px=gsap.quickTo(pv,'x',{duration:.6,ease:'power3'}), py=gsap.quickTo(pv,'y',{duration:.6,ease:'power3'});
    document.querySelectorAll('#svcList .row').forEach(function(r){
      r.addEventListener('mouseenter',function(){ pimg.src=r.dataset.img; gsap.to(pv,{opacity:1,scale:1,duration:.4,overwrite:'auto'}); });
      r.addEventListener('mouseleave',function(){ gsap.to(pv,{opacity:0,scale:.92,duration:.3,overwrite:'auto'}); });
      r.addEventListener('mousemove',function(ev){ px(ev.clientX+40); py(ev.clientY-180); });
    });
    gsap.set(pv,{scale:.92});
    addEventListener('scroll',function(){ if(+getComputedStyle(pv).opacity>0) gsap.to(pv,{opacity:0,scale:.92,duration:.3,overwrite:'auto'}); },{passive:true});
  }

  // ---------- pointer effects ----------
  if (fine) {
    var cur=document.getElementById('cursor');
    if(cur){
      var cx=gsap.quickTo(cur,'x',{duration:.35,ease:'power3'}), cy=gsap.quickTo(cur,'y',{duration:.35,ease:'power3'});
      addEventListener('mousemove',function(ev){cx(ev.clientX);cy(ev.clientY)});
      document.querySelectorAll('a,button,.task,.row').forEach(function(a){
        a.addEventListener('mouseenter',function(){gsap.to(cur,{scale:1.8,backgroundColor:'rgba(176,141,87,.25)',duration:.3})});
        a.addEventListener('mouseleave',function(){gsap.to(cur,{scale:1,backgroundColor:'rgba(176,141,87,0)',duration:.3})});
      });
    }
    document.querySelectorAll('[data-magnet]').forEach(function(m){
      m.addEventListener('mousemove',function(ev){ var r=m.getBoundingClientRect(); gsap.to(m,{x:(ev.clientX-r.left-r.width/2)*.3,y:(ev.clientY-r.top-r.height/2)*.4,duration:.3}); });
      m.addEventListener('mouseleave',function(){ gsap.to(m,{x:0,y:0,duration:.7,ease:'elastic.out(1,.4)'}); });
    });
    document.querySelectorAll('[data-tilt]').forEach(function(t){
      t.addEventListener('mousemove',function(ev){ var r=t.getBoundingClientRect(); gsap.to(t,{rotateY:((ev.clientX-r.left)/r.width-.5)*12,rotateX:-((ev.clientY-r.top)/r.height-.5)*12,transformPerspective:900,duration:.4}); });
      t.addEventListener('mouseleave',function(){ gsap.to(t,{rotateX:0,rotateY:0,duration:.7,ease:'power3.out'}); });
    });
  }
  addEventListener('load',function(){ ScrollTrigger.refresh(); });
})();
