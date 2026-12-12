document.addEventListener('DOMContentLoaded',()=>{
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  AOS.init({duration:700,easing:'ease-out-cubic',once:true,offset:70,disable:reduce});

  const nav=document.getElementById('nav'),top=document.getElementById('toTop');
  const onScroll=()=>{nav.classList.toggle('solid',scrollY>40);top.classList.toggle('show',scrollY>500)};
  addEventListener('scroll',onScroll,{passive:true});onScroll();
  top.onclick=()=>scrollTo({top:0,behavior:'smooth'});

  const menu=document.getElementById('menu');
  menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{const o=bootstrap.Offcanvas.getInstance(menu);if(o)o.hide()}));

  const here=document.body.dataset.page;
  document.querySelectorAll('#nav .nav-link').forEach(a=>a.classList.toggle('active',a.dataset.page===here));
  document.getElementById('year').textContent=new Date().getFullYear();

  // Booking form (contact page only)
  const form=document.getElementById('bookingForm');if(!form)return;
  const date=document.getElementById('date'),ok=document.getElementById('ok');
  const t=new Date();t.setDate(t.getDate()+1);date.min=t.toISOString().slice(0,10);
  const service=new URLSearchParams(location.search).get('service');
  if(service)document.getElementById('service').value=service;

  date.addEventListener('input',()=>{ // closed on Sundays
    date.setCustomValidity(date.value&&new Date(date.value+'T00:00').getDay()===0?'We are closed on Sundays. Choose another day.':'');
  });
  form.addEventListener('submit',e=>{
    e.preventDefault();
    const slot=form.querySelector('input[name=slot]:checked');
    document.getElementById('slotErr').classList.toggle('d-none',!!slot);
    if(!form.checkValidity()||!slot){form.classList.add('was-validated');(form.querySelector(':invalid')||form).focus();return}
    const v=n=>form.elements[n].value;
    const body=`Name: ${v('name')}\nPhone: ${v('phone')}\nCountry: ${v('country')}\nService: ${v('service')}\nDate: ${v('date')}\nTime: ${slot.value}\nMode: ${form.querySelector('input[name=mode]:checked').value}\n\n${v('message')}`;
    // Replace this mailto with your form service (Formspree, Netlify Forms, your backend) for a hands-free send
    location.href=`mailto:bookings@globalpath.example?subject=${encodeURIComponent('Consultation request – '+v('name'))}&body=${encodeURIComponent(body)}`;
    ok.classList.remove('d-none');ok.scrollIntoView({behavior:'smooth',block:'center'});
  });
});