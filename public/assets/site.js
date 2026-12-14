/* Shared header behaviour: solid after scrolling, dark over [data-dark] sections */
(function(){
  var hdr=document.getElementById('hdr'); if(!hdr) return;
  function update(){
    hdr.classList.toggle('scrolled', window.scrollY>40);
    var mid=hdr.offsetHeight/2, dark=false;
    document.querySelectorAll('[data-dark]').forEach(function(s){
      var r=s.getBoundingClientRect(); if(r.top<mid && r.bottom>mid) dark=true;
    });
    hdr.classList.toggle('dark', dark);
  }
  window.addEventListener('scroll', update, {passive:true});
  update();
})();