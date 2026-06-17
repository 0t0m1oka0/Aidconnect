(function(){
  window.toggleMenu = function(){
    var nav=document.getElementById('navLinks');
    if(nav){nav.classList.toggle('open');}
  };
  window.confirmDelete = function(){
    return confirm('Ești sigur că vrei să ștergi această înregistrare?');
  };
  window.openModal = function(id){
    var modal=document.getElementById(id);
    if(modal){modal.classList.add('open');}
  };
  window.closeModal = function(id){
    var modal=document.getElementById(id);
    if(modal){modal.classList.remove('open');}
  };
  window.validateContact = function(){
    var name=document.getElementById('contact_name').value.trim();
    var email=document.getElementById('contact_email').value.trim();
    var message=document.getElementById('contact_message').value.trim();
    if(name.length<2 || email.length<5 || message.length<10){
      alert('Completează numele, emailul și un mesaj de minimum 10 caractere.');
      return false;
    }
    return true;
  };
  window.validateRegister = function(){
    var pass=document.getElementById('password').value;
    var pass2=document.getElementById('password2').value;
    if(pass.length<6){alert('Parola trebuie să aibă minimum 6 caractere.');return false;}
    if(pass!==pass2){alert('Parolele nu coincid.');return false;}
    return true;
  };
  window.fillToday = function(fieldId){
    var field=document.getElementById(fieldId);
    if(field){field.value=new Date().toISOString().slice(0,10);}
  };

  function initAidConnectMotion(){
    document.body.classList.add('has-motion');

    var header=document.querySelector('.site-header, .admin-header');
    var updateHeader=function(){
      if(!header) return;
      document.body.classList.toggle('nav-scrolled', window.scrollY>16);
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, {passive:true});

    var revealTargets=document.querySelectorAll('.hero, .page-hero, .stats .stat, .card, .section-head, .service-row, .filter-box, .form-box, .filters-sidebar, .table-wrap, .cta-band, .profile-bar, .auth-info, .management-block');
    if('IntersectionObserver' in window){
      revealTargets.forEach(function(el, index){
        el.classList.add('reveal-item');
        el.style.transitionDelay=Math.min(index%8*70, 420)+'ms';
      });
      var observer=new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, {threshold:.12, rootMargin:'0px 0px -40px 0px'});
      revealTargets.forEach(function(el){observer.observe(el);});
    } else {
      revealTargets.forEach(function(el){el.classList.add('is-visible');});
    }

    var heroVisual=document.querySelector('.hero-banner, .hero-collage');
    if(heroVisual){
      heroVisual.addEventListener('mousemove', function(e){
        var rect=heroVisual.getBoundingClientRect();
        var x=(e.clientX-rect.left)/rect.width-.5;
        var y=(e.clientY-rect.top)/rect.height-.5;
        heroVisual.style.transform='perspective(900px) rotateY('+(x*5).toFixed(2)+'deg) rotateX('+(-y*5).toFixed(2)+'deg)';
      });
      heroVisual.addEventListener('mouseleave', function(){
        heroVisual.style.transform='';
      });
    }

    var buttons=document.querySelectorAll('.btn, .button, .nav-links a');
    buttons.forEach(function(btn){
      btn.addEventListener('mousemove', function(e){
        var r=btn.getBoundingClientRect();
        btn.style.setProperty('--x', (e.clientX-r.left)+'px');
        btn.style.setProperty('--y', (e.clientY-r.top)+'px');
      });
    });

    window.addEventListener('pointermove', function(e){
      document.body.style.setProperty('--mx', e.clientX+'px');
      document.body.style.setProperty('--my', e.clientY+'px');
    }, {passive:true});
  }

  if(document.readyState==='loading'){
    document.addEventListener('DOMContentLoaded', initAidConnectMotion);
  } else {
    initAidConnectMotion();
  }
})();
