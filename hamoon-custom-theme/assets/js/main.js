(function(){
  const toggle=document.querySelector('.menu-toggle');
  const nav=document.querySelector('.primary-nav');
  if(toggle&&nav){
    toggle.addEventListener('click',function(){
      const open=nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded',open?'true':'false');
      document.body.classList.toggle('menu-open',open);
    });
    nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{
      nav.classList.remove('is-open');toggle.setAttribute('aria-expanded','false');document.body.classList.remove('menu-open');
    }));
  }
  const reveal=document.querySelectorAll('.reveal');
  if('IntersectionObserver' in window){
    const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
      if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}
    }),{threshold:.12});
    reveal.forEach(el=>observer.observe(el));
  } else { reveal.forEach(el=>el.classList.add('is-visible')); }
})();