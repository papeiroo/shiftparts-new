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
var inp=document.querySelector('.sp-find input[type=search]');if(!inp||!D.length)return;
var form=inp.form;inp.setAttribute('autocomplete','off');
var norm=function(s){return s.toUpperCase().replace(/[^A-Z0-9]/g,'');};
var R=D.map(function(r){return{n:r[0],b:r[1],c:r[2],u:r[3],t:r[0].split(/\s+/).map(norm).filter(Boolean),f:norm(r[0]),bn:norm(r[1])};});
var box=document.createElement('div');box.className='sp-ac';box.hidden=true;box.setAttribute('role','listbox');
inp.parentNode.insertBefore(box,inp.nextSibling);
form.style.position='relative';
var items=[],act=-1;
function score(r,q){
 if(r.t.indexOf(q)>-1)return 0;
 for(var i=0;i<r.t.length;i++)if(r.t[i].indexOf(q)===0)return 1;
 for(var j=0;j<r.t.length;j++)if(r.t[j].indexOf(q)>-1)return 2;
 if(r.f.indexOf(q)>-1)return 3;
 if(q.length>=3&&r.bn.indexOf(q)>-1)return 4;
 return -1;}
function hi(el,name,q){
 name.split(/(\s+)/).forEach(function(w){
  if(w.trim()&&norm(w).indexOf(q)>-1){var m=document.createElement('mark');m.textContent=w;el.appendChild(m);}
  else el.appendChild(document.createTextNode(w));});}
function hide(){box.hidden=true;act=-1;}
function setAct(i){items.forEach(function(a,k){a.classList.toggle('on',k===i);});act=i;}
function render(){
 var q=norm(inp.value);box.textContent='';items=[];act=-1;
 if(q.length<2){hide();return;}
 var res=[];R.forEach(function(r){var s=score(r,q);if(s>-1)res.push([s,r]);});
 res.sort(function(a,b){return a[0]-b[0]||b[1].c-a[1].c;});
 res=res.slice(0,8);
 if(!res.length){var p=document.createElement('div');p.className='sp-ac-none';p.textContent='Nie znaleziono skrzyni o takim oznaczeniu. Kliknij „Szukaj części”, aby przeszukać produkty, lub zadzwoń: +48 572 844 966.';box.appendChild(p);}
 res.forEach(function(x){var r=x[1];var a=document.createElement('a');a.href=r.u;a.setAttribute('role','option');
  var s=document.createElement('span');hi(s,r.n,q);a.appendChild(s);
  var sm=document.createElement('small');sm.textContent=r.b+' · '+r.c+' części · przejdź do skrzyni →';a.appendChild(sm);
  box.appendChild(a);items.push(a);});
 box.style.top=(inp.offsetTop+inp.offsetHeight+4)+'px';box.style.left=inp.offsetLeft+'px';box.style.width=inp.offsetWidth+'px';
 box.hidden=false;}
inp.addEventListener('input',render);
inp.addEventListener('focus',render);
inp.addEventListener('keydown',function(e){
 if(box.hidden)return;
 if(e.key==='ArrowDown'){e.preventDefault();setAct(Math.min(items.length-1,act+1));}
 else if(e.key==='ArrowUp'){e.preventDefault();setAct(Math.max(0,act-1));}
 else if(e.key==='Enter'&&act>-1){e.preventDefault();location.href=items[act].href;}
 else if(e.key==='Escape'){hide();}});
document.addEventListener('click',function(e){if(!form.contains(e.target))hide();});
})();
JS;
	$js = str_replace( '__DATA__', wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), $js );
	echo '<style id="sp-ac-css">.sp-ac{position:absolute;z-index:60;background:#fff;border:1px solid #d9dfe8;border-radius:8px;box-shadow:0 8px 24px rgba(20,33,58,.18);overflow:hidden}.sp-ac[hidden]{display:none}.sp-ac a{display:block;padding:9px 12px;text-decoration:none;color:#14213a;border-bottom:1px solid #eef1f5;font-size:14px;font-weight:700;line-height:1.3;word-break:break-word}.sp-ac a:last-child{border-bottom:0}.sp-ac a.on,.sp-ac a:hover{background:#fff3e6}.sp-ac small{display:block;color:#5b6b85;font-size:12px;font-weight:400;margin-top:2px}.sp-ac mark{background:#ffe3c2;color:inherit;border-radius:2px}.sp-ac-none{padding:10px 12px;font-size:13px;color:#5b6b85;line-height:1.4}</style>';
	echo '<script id="sp-ac-js">' . $js . '</script>';
}, 99 );
