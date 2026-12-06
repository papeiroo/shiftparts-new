<?php
/**
 * ShiftParts: pole "Wpisz oznaczenie swojej skrzyni" nad kafelkami modeli na kategoriach marek
 * (snippet WPCode, PHP, "Uruchom wszedzie"). Tylko CSS + JS po stronie przegladarki, nic nie zmienia w bazie ani w tresci dla Google.
 * Wpisanie np. "B7TA" podswietla kafelek z ta skrzynia, wygasza reszte i przewija do niego. Wylaczenie snippetu = powrot do stanu poprzedniego.
 */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return;
	}
	$t = get_queried_object();
	if ( ! $t || ! isset( $t->parent ) || 0 !== (int) $t->parent ) {
		return;
	}
	?>
<style id="sp-skrzynia-css">
.sp-sk-box{margin:0 0 18px;padding:18px 22px;border:1px solid #dfe5ec;border-radius:12px;background:#fff;display:flex;flex-wrap:wrap;gap:12px 18px;align-items:center}
.sp-sk-box label{font-weight:700;color:#14335c;font-size:16px;flex:1 1 260px;margin:0}
.sp-sk-box label small{display:block;font-weight:400;color:#5b6776;font-size:13px;margin-top:2px}
.sp-sk-box .sp-sk-in{position:relative;flex:1 1 320px;max-width:460px}
.sp-sk-box input{width:100%;padding:12px 40px 12px 14px;border:2px solid #14335c;border-radius:8px;font-size:16px;text-transform:uppercase;background:#fff;color:#14335c;box-sizing:border-box}
.sp-sk-box input::placeholder{text-transform:none;color:#8a95a3}
.sp-sk-box input:focus{outline:none;border-color:#f58220;box-shadow:0 0 0 3px rgba(245,130,32,.2)}
.sp-sk-box .sp-sk-x{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:0;background:none;font-size:22px;line-height:1;cursor:pointer;color:#6b7684;display:none;padding:4px 8px}
.sp-sk-box .sp-sk-msg{flex:1 1 100%;font-size:14px;color:#4a5563;display:none}
.sp-sk-box .sp-sk-msg.sp-ok{color:#1a7f37;font-weight:600}
.sp-sk-box .sp-sk-msg a{color:#14335c;font-weight:700}
li.product-category.sp-sk-dim{opacity:.3;transition:opacity .2s}
li.product-category.sp-sk-hit{outline:3px solid #f58220;outline-offset:2px;border-radius:12px;position:relative;box-shadow:0 8px 24px rgba(245,130,32,.25)}
li.product-category.sp-sk-hit::before{content:"Twoja skrzynia";position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:#f58220;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:999px;white-space:nowrap;z-index:2}
li.product-category mark.sp-sk-mark{background:#ffe3c4;color:#14335c;padding:0 2px;border-radius:3px}
</style>
<script id="sp-skrzynia-js">
(function(){
  try{
    var ul=null,tiles=document.querySelectorAll('li.product-category');
    if(!tiles.length)return;
    ul=tiles[0].parentNode;
    var box=document.createElement('div');box.className='sp-sk-box';
    box.innerHTML='<label for="sp-sk-input">Wpisz oznaczenie swojej skrzyni<small>np. kod z tabliczki na obudowie skrzyni, zaznaczymy właściwy kafelek</small></label>'+
      '<div class="sp-sk-in"><input id="sp-sk-input" type="search" autocomplete="off" inputmode="text" placeholder="Wpisz kod skrzyni, np. B7TA" aria-describedby="sp-sk-msg"><button type="button" class="sp-sk-x" aria-label="Wyczyść">&times;</button></div>'+
      '<div class="sp-sk-msg" id="sp-sk-msg" role="status" aria-live="polite"></div>';
    ul.parentNode.insertBefore(box,ul);
    var inp=box.querySelector('input'),x=box.querySelector('.sp-sk-x'),msg=box.querySelector('.sp-sk-msg');
    var data=[].map.call(tiles,function(li){
      var h=li.querySelector('.woocommerce-loop-category__title')||li.querySelector('h2')||li.querySelector('h3');
      return {li:li,h:h,orig:h?h.innerHTML:'',tokens:h?h.textContent.toUpperCase().split(/\s+/).filter(Boolean):[]};
    });
    function norm(s){return s.toUpperCase().replace(/[^A-Z0-9]/g,'');}
    function esc(s){return s.replace(/[&<>]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;'}[c];});}
    function reset(){data.forEach(function(d){d.li.classList.remove('sp-sk-dim','sp-sk-hit');if(d.h)d.h.innerHTML=d.orig;});msg.style.display='none';msg.className='sp-sk-msg';}
    function run(){
      var raw=inp.value.trim(),q=norm(raw);
      x.style.display=raw?'block':'none';
      reset();
      if(q.length<2){return;}
      var hits=[];
      data.forEach(function(d){
        var m=d.tokens.filter(function(t){return norm(t).indexOf(q)!==-1;});
        if(m.length){hits.push(d);d.li.classList.add('sp-sk-hit');
          if(d.h){d.h.innerHTML=d.tokens.map(function(t){return norm(t).indexOf(q)!==-1?'<mark class="sp-sk-mark">'+esc(t)+'</mark>':esc(t);}).join(' ');}
        }else{d.li.classList.add('sp-sk-dim');}
      });
      msg.style.display='block';
      if(hits.length){
        msg.className='sp-sk-msg sp-ok';
        msg.textContent=hits.length===1?'Znaleziono: Twoja skrzynia jest w zaznaczonym kafelku poniżej.':'Znaleziono '+hits.length+' pasujące kafelki, zaznaczone poniżej.';
        var r=hits[0].li.getBoundingClientRect();
        if(r.top<80||r.bottom>window.innerHeight-20){hits[0].li.scrollIntoView({behavior:'smooth',block:'center'});}
      }else{
        data.forEach(function(d){d.li.classList.remove('sp-sk-dim');});
        msg.innerHTML='Nie znaleziono oznaczenia „'+esc(raw)+'” w tej marce. Sprawdź pisownię albo zadzwoń: <a href="tel:+48572844966">+48 572 844 966</a>, dobierzemy część po numerze VIN.';
      }
    }
    inp.addEventListener('input',run);
    x.addEventListener('click',function(){inp.value='';run();inp.focus();});
    inp.addEventListener('keydown',function(e){if(e.key==='Escape'){inp.value='';run();}});
  }catch(e){}
})();
</script>
	<?php
}, 30 );
