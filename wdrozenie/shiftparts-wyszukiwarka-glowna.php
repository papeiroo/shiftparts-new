add_action( 'wp_footer', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$data = get_transient( 'sp_hs_models' );
	if ( false === $data ) {
		$data = array();
		$tops = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false ) );
		if ( ! is_wp_error( $tops ) ) {
			foreach ( $tops as $t ) {
				if ( 'grupy-produktow' === $t->slug ) {
					continue;
				}
				$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $t->term_id, 'hide_empty' => true ) );
				if ( is_wp_error( $kids ) ) {
					continue;
				}
				foreach ( $kids as $k ) {
					$l = get_term_link( $k );
					if ( is_wp_error( $l ) ) {
						continue;
					}
					$data[] = array( html_entity_decode( $k->name ), html_entity_decode( $t->name ), (int) $k->count, wp_make_link_relative( $l ) );
				}
			}
		}
		set_transient( 'sp_hs_models', $data, 12 * HOUR_IN_SECONDS );
	}
	$js = <<<'JS'
(function(){
var D=__DATA__;
var norm=function(s){return s.toUpperCase().replace(/[^A-Z0-9]/g,'');};
var dec=function(h){return new DOMParser().parseFromString(h,'text/html').documentElement.textContent;};
function mk(inp,host){
 var box=document.createElement('div');box.className='sp-ac';box.hidden=true;box.setAttribute('role','listbox');host.appendChild(box);
 var items=[],act=-1;
 function setAct(i){items.forEach(function(a,k){a.classList.toggle('on',k===i);});act=i;}
 inp.addEventListener('keydown',function(e){
  if(box.hidden)return;
  if(e.key==='ArrowDown'){e.preventDefault();setAct(Math.min(items.length-1,act+1));}
  else if(e.key==='ArrowUp'){e.preventDefault();setAct(Math.max(0,act-1));}
  else if(e.key==='Enter'&&act>-1){e.preventDefault();location.href=items[act].href;}
  else if(e.key==='Escape'){box.hidden=true;act=-1;}});
 document.addEventListener('click',function(e){if(!host.contains(e.target))box.hidden=true;});
 return{hide:function(){box.hidden=true;act=-1;},
  show:function(nodes){box.textContent='';items=[];act=-1;
   nodes.forEach(function(n){box.appendChild(n);if(n.tagName==='A')items.push(n);});
   box.style.top=(inp.offsetTop+inp.offsetHeight+4)+'px';box.style.left=inp.offsetLeft+'px';box.style.width=inp.offsetWidth+'px';
   box.hidden=!nodes.length;}};}
function none(t){var p=document.createElement('div');p.className='sp-ac-none';p.textContent=t;return p;}

/* 0) Zdanie "Wybierz marke..." od drugiej linii */
var lead=document.querySelector('.sp-brands .sp-lead');
if(lead){var lt=lead.textContent,lk=lt.indexOf('Wybierz mark');
 if(lk>0){lead.textContent=lt.slice(0,lk).trim();lead.appendChild(document.createElement('br'));lead.appendChild(document.createTextNode(lt.slice(lk)));}}
/* 1) Skrzynie: pole nad kafelkami */
var grid=document.querySelector('.sp-brands .sp-grid');
if(grid&&D.length){
 var wrap=document.createElement('div');wrap.className='sp-gs';
 var lab=document.createElement('label');lab.setAttribute('for','sp-gs-input');lab.textContent='Wpisz oznaczenie swojej skrzyni, a przeniesiemy Cię do jej części';
 var gi=document.createElement('input');gi.type='search';gi.id='sp-gs-input';gi.autocomplete='off';gi.placeholder='Np. 6HP19, 4L60E, DQ200, 01M, AW55-50';gi.setAttribute('aria-label','Oznaczenie skrzyni');
 wrap.appendChild(lab);wrap.appendChild(gi);grid.parentNode.insertBefore(wrap,grid);
 var R=D.map(function(r){return{n:r[0],b:r[1],c:r[2],u:r[3],t:r[0].split(/\s+/).map(norm).filter(Boolean),f:norm(r[0]),bn:norm(r[1])};});
 var G=mk(gi,wrap);
 var score=function(r,q){
  if(r.t.indexOf(q)>-1)return 0;
  for(var i=0;i<r.t.length;i++)if(r.t[i].indexOf(q)===0)return 1;
  for(var j=0;j<r.t.length;j++)if(r.t[j].indexOf(q)>-1)return 2;
  if(r.f.indexOf(q)>-1)return 3;
  if(q.length>=3&&r.bn.indexOf(q)>-1)return 4;
  return -1;};
 var hi=function(el,name,q){name.split(/(\s+)/).forEach(function(w){
  if(w.trim()&&norm(w).indexOf(q)>-1){var m=document.createElement('mark');m.textContent=w;el.appendChild(m);}
  else el.appendChild(document.createTextNode(w));});};
 var rg=function(){
  var q=norm(gi.value);if(q.length<2){G.hide();return;}
  var res=[];R.forEach(function(r){var s=score(r,q);if(s>-1)res.push([s,r]);});
  res.sort(function(a,b){return a[0]-b[0]||b[1].c-a[1].c;});res=res.slice(0,8);
  if(!res.length){G.show([none('Nie znaleziono skrzyni o takim oznaczeniu. Użyj wyszukiwarki części obok lub zadzwoń: +48 572 844 966.')]);return;}
  G.show(res.map(function(x){var r=x[1];var a=document.createElement('a');a.href=r.u;a.setAttribute('role','option');
   var s=document.createElement('span');hi(s,r.n,q);a.appendChild(s);
   var sm=document.createElement('small');sm.textContent=r.b+' · '+r.c+' części · przejdź do skrzyni →';a.appendChild(sm);return a;}));};
 gi.addEventListener('input',rg);gi.addEventListener('focus',rg);
}

/* 2) Lewe pole: podpowiedzi produktow */
var pi=document.querySelector('.sp-find input[type=search]');
if(pi){
 pi.setAttribute('autocomplete','off');pi.form.style.position='relative';
 var P=mk(pi,pi.form),tm,ac;
 pi.addEventListener('input',function(){
  clearTimeout(tm);var q=pi.value.trim();
  if(q.length<3){P.hide();return;}
  tm=setTimeout(function(){
   if(ac)ac.abort();ac=new AbortController();
   fetch('/wp-json/wc/store/v1/products?per_page=6&search='+encodeURIComponent(q),{signal:ac.signal,credentials:'omit'})
   .then(function(r){return r.json();})
   .then(function(j){
    if(pi.value.trim()!==q)return;
    if(!j.length){P.show([none('Brak produktów dla „'+q+'”. Spróbuj numeru OE lub kodu skrzyni, albo zadzwoń: +48 572 844 966.')]);return;}
    var nodes=j.map(function(p){
     var a=document.createElement('a');a.href=p.permalink;a.className='sp-pr';a.setAttribute('role','option');
     if(p.images&&p.images[0]){var im=document.createElement('img');im.src=p.images[0].thumbnail||p.images[0].src;im.alt='';im.loading='lazy';a.appendChild(im);}
     var d=document.createElement('div');
     var s=document.createElement('span');s.textContent=dec(p.name);d.appendChild(s);
     var sm=document.createElement('small');
     var pc=p.prices||{},mu=Math.pow(10,pc.currency_minor_unit==null?2:pc.currency_minor_unit);
     var fm=function(v){return (parseInt(v,10)/mu).toLocaleString('pl-PL',{minimumFractionDigits:2,maximumFractionDigits:2})+' zł';};
     if(pc.price){
      if(pc.regular_price&&parseInt(pc.regular_price,10)>parseInt(pc.price,10)){var o=document.createElement('s');o.className='sp-old';o.textContent=fm(pc.regular_price);sm.appendChild(o);sm.appendChild(document.createTextNode(' '));}
      var nb=document.createElement('b');nb.textContent=fm(pc.price);sm.appendChild(nb);sm.appendChild(document.createTextNode(' brutto'));}
     d.appendChild(sm);
     a.appendChild(d);return a;});
    var all=document.createElement('a');all.className='sp-all';all.href='/?s='+encodeURIComponent(q)+'&post_type=product';all.textContent='Pokaż wszystkie wyniki dla „'+q+'” →';
    nodes.push(all);P.show(nodes);})
   .catch(function(){});},250);});
}
})();
JS;
	$js = str_replace( '__DATA__', wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), $js );
	echo '<style id="sp-ac-css">.sp-ac{position:absolute;z-index:60;background:#fff;border:1px solid #d9dfe8;border-radius:8px;box-shadow:0 8px 24px rgba(20,33,58,.18);overflow:hidden;text-align:left}.sp-ac[hidden]{display:none}.sp-ac a{display:block;padding:9px 12px;text-decoration:none;color:#14213a;border-bottom:1px solid #eef1f5;font-size:14px;font-weight:700;line-height:1.3;word-break:break-word}.sp-ac a:last-child{border-bottom:0}.sp-ac a.on,.sp-ac a:hover{background:#fff3e6}.sp-ac small{display:block;color:#5b6b85;font-size:12px;font-weight:400;margin-top:2px}.sp-ac mark{background:#ffe3c2;color:inherit;border-radius:2px}.sp-ac-none{padding:10px 12px;font-size:13px;color:#5b6b85;line-height:1.4}.sp-ac a.sp-pr{display:flex;gap:10px;align-items:center}.sp-pr img{width:46px;height:46px;object-fit:contain;flex:none}.sp-ac small b{color:#14213a;font-weight:700}.sp-ac small s.sp-old{color:#8a97ab}.sp-ac a.sp-all{color:#e8710a;text-align:center;font-size:13px}.sp-gs{position:relative;margin:4px 0 18px}.sp-gs label{display:block;font-weight:700;font-size:14px;color:#14213a;margin-bottom:6px}.sp-gs input{width:100%;box-sizing:border-box;padding:13px 14px;font-size:16px;border:2px solid #f5821f;border-radius:8px;background:#fff;color:#14213a}.sp-gs input:focus{outline:0;box-shadow:0 0 0 3px rgba(245,130,31,.25)}</style>';
	echo '<script id="sp-ac-js">' . $js . '</script>';
}, 99 );
