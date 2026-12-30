/* Bangladesh Academy for Research and Development website. No libraries. */
(()=>{
const $=s=>document.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)],esc=s=>String(s).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
let C={};try{C=JSON.parse($('#rc-config').textContent)}catch(e){}
C={page:'',pages:[],own:{},langs:['en'],lang0:'en',L:{},popular:[],speed:3800,auto:true,...C};
const calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
// Words from Bangladesh Academy for Research and Development settings > Labels, with the English defaults
const DL={dark:'Switch to dark mode',light:'Switch to light mode',language:'Language',popular:'Popular searches',near:'No exact match. These are the closest results.',onsite:'On this website',people:'People',pubs:'Publications',seeall:'See all matching papers',none:'Nothing found for this search.',try:'Try a shorter word, or ask us directly:',results:'results',nomatch:'No papers match. Try a shorter search or choose all subjects.',pause:'Pause rotation',play:'Start rotation',show:'Show',read:'Read',closed:'Closed',none_soon:'No position is open right now. Circulars for the positions below will be published here soon.',none_open:'No position is open right now. New circulars will appear here.',register:'Register for'};
const W=k=>C.L[k]||DL[k];
const pageOf=k=>C.pages.find(p=>p.k==k);

/* ---- Languages. English is the page itself; translations.js holds German, Hungarian, Bangla, French and Arabic,
   and texts translated in the dashboard (Appearance > Translations) come on top of it. ---- */
// A text saved before a language was added keeps the theme's own words for the missing languages
const mrg=T=>{const o={...T};for(const k in C.own)o[k]=[0,1,2,3,4,5,6].map(i=>C.own[k][i]??T[k]?.[i]);return o};
let TR=mrg({}),trLoad;
const loadTR=()=>trLoad||=new Promise(ok=>{const s=document.createElement('script');s.src=C.tr;s.onload=()=>{TR=mrg(window.RC_TR||{});ok()};s.onerror=ok;document.head.append(s)});
const TN={"Home":["Start",0,0,0,0,0,0],"Research & Development":["F&E","K+F","গবেষণা ও উন্নয়ন","R&D","البحث والتطوير","研究与发展","I+D"],"Projects & Collaboration":["Projekte und Kooperation","Projektek és együttműködés","প্রকল্প ও সহযোগিতা","Projets et collaboration","المشاريع والتعاون",0,0],"Events":["Events",0,0,0,0,0,0]},TX=[["^© (\\d{4}) Bangladesh Academy for Research and Development$",["© {0} Bangladesh Academy for Research and Development","© {0} Bangladesh Academy for Research and Development","© {0} বাংলাদেশ একাডেমি ফর রিসার্চ অ্যান্ড ডেভেলপমেন্ট","© {0} Bangladesh Academy for Research and Development","© {0} أكاديمية بنغلاديش للبحث والتطوير","© {0} 孟加拉国研究与发展学院","© {0} Bangladesh Academy for Research and Development"]],["^Batch (\\d+)$",["Batch {0}","{0}. csoport","ব্যাচ {0}","Promotion {0}","الدفعة {0}","第{0}期","Edición {0}"]],["^Batch (\\d+) has finished\\. Its dates",["Batch {0} ist abgeschlossen. Termine, Themen und Fotos werden hier ergänzt.","A(z) {0}. csoport befejeződött. Az időpontok, témák és fotók ide kerülnek majd.","ব্যাচ {0} শেষ হয়েছে। এর তারিখ, বিষয় ও ছবি এখানে যোগ করা হবে।","La promotion {0} est terminée. Ses dates, ses thèmes et ses photos seront ajoutés ici.","انتهت الدفعة {0}. ستُضاف مواعيدها وموضوعاتها وصورها هنا.","第{0}期已结束。日期、主题和照片将在此添加。","La edición {0} ha terminado. Sus fechas, temas y fotos se añadirán aquí."]],["^Published by (.+)$",["Veröffentlicht von {0}","Kiadó: {0}","প্রকাশক: {0}","Publié par {0}","الناشر: {0}","出版社：{0}","Publicado por {0}"]],["^Show (?!more)(.+)$",["{0} anzeigen","{0}: megjelenítés","{0} দেখুন","Afficher : {0}","عرض: {0}","显示：{0}","Mostrar: {0}"]],["^Read (.+)$",["{0} lesen","{0}: elolvasás","{0} পড়ুন","Lire : {0}","قراءة: {0}","阅读：{0}","Leer: {0}"]],["^(.+): the download would start here on the real site\\.$",["{0}: Auf der echten Website würde der Download hier beginnen.","{0}: az éles oldalon itt indulna a letöltés.","{0}: আসল সাইটে এখানে ডাউনলোড শুরু হবে।","{0} : sur le site réel, le téléchargement commencerait ici.","{0}: في الموقع الفعلي سيبدأ التحميل هنا.","{0}：在正式网站上，下载将从此处开始。","{0}: en el sitio real, la descarga empezaría aquí."]]].map(([a,b])=>[new RegExp(a),b]);
const LN=[W('language'),"Sprache","Nyelv","ভাষা","Langue","اللغة","语言","Idioma"],LC={en:'EN',de:'DE',hu:'HU',bn:'বাং',fr:'FR',ar:'عربي',zh:'中文',es:'ES'},LI={en:-1,de:0,hu:1,bn:2,fr:3,ar:4,zh:5,es:6};
const MON='January February March April May June July August September October November December'.split(' '),MR=MON.join('|');
let lang='en';const rtl=()=>lang=='ar',LO=()=>rtl()?'ar-u-nu-latn':lang;
const nrm=s=>s.replace(/\s+/g,' ').trim(),bnd=s=>s.replace(/\d/g,d=>'০১২৩৪৫৬৭৮৯'[d]);
// Texts saved under the earlier name, or with another email address or number, still find their translation
const NAME='Bangladesh Academy for Research and Development',MAIL='info@bardresearch.org',TEL='+880 1722 044253';
const tra=(k0,nv)=>{if(LI[lang]<0||!k0)return;let k=k0.replace(/ResearchCraft( Training (&|and) Development)?/g,NAME);const v0=tra1(k,nv);if(v0||!(C.mail&&k.includes(C.mail)||C.tel&&k.includes(C.tel)))return v0;
 if(C.mail)k=k.replaceAll(C.mail,MAIL);if(C.tel)k=k.replaceAll(C.tel,TEL);const v=tra1(k,nv);return v&&v.replaceAll(MAIL,C.mail||MAIL).replaceAll(TEL,C.tel||TEL)};
const tra1=(k,nv)=>{const i=LI[lang];let v=nv&&TN[k]?.[i]||TR[k]?.[i],m;if(v)return v;
 for(const[a,b]of TX)if(m=k.match(a))return b[i].replace('{0}',TR[m[1]]?.[i]||(lang=='bn'&&/^\d+$/.test(m[1])?bnd(m[1]):m[1]));
 // Another batch number: use the sentence written for Batch 9
 if((m=k.match(/Batch (\d+)/))&&m[1]!='9'){const q=k.replace(m[0],'Batch 9');if(q.match(/9/g).length==1&&(v=TR[q]?.[i]))return v.replace(/[9৯]/,lang=='bn'?bnd(m[1]):m[1])}
 // Dates and fees
 if(m=k.match(new RegExp(`^(?:(\\d{1,2}) )?(${MR}) (\\d{4})$`)))return new Intl.DateTimeFormat(LO(),{year:'numeric',month:'long',...(m[1]?{day:'numeric'}:{})}).format(new Date(m[3],MON.indexOf(m[2]),m[1]||1));
 if((m=k.match(/^(\d{1,2}) ([A-Z][a-z]{2}) (\d{4})$/))&&(v=MON.findIndex(x=>x.startsWith(m[2])))>=0)return new Intl.DateTimeFormat(LO(),{year:'numeric',month:'short',day:'numeric'}).format(new Date(m[3],v,m[1]));
 if(m=k.match(/^BDT ([\d,]+)$/))return[m[1].replace(/,/g,'.')+' BDT',m[1].replace(/,/g,'')+' BDT',bnd(m[1])+' টাকা',m[1].replace(/,/g,'\u00a0')+' BDT',m[1]+' تاكا',m[1]+' 塔卡',(m[1].length>5?m[1].replace(/,/g,'\u00a0'):m[1].replace(/,/g,''))+' BDT'][i];
 if(lang=='bn'&&/^\d+$/.test(k))return bnd(k)};
const was=new WeakMap();
const keep=(o,a,cur,nv)=>{let m=was.get(o);if(!m)was.set(o,m={});let x=m[a];if(!x||cur!==x.out)x=m[a]={en:cur};const v=tra(nrm(x.en),nv);let r=v?(/^[.,，。]/.test(v)?'':x.en.match(/^\s*/)[0])+v+x.en.match(/\s*$/)[0]:x.en;if(rtl()&&/^\s*\+\d[\d ]+\s*$/.test(r))r='\u2066'+r.trim()+'\u2069';return x.out=r};
const doT=n=>{const p=n.parentElement;if(!p||!n.data.trim()||p.closest('script,style,svg,[data-nt]'))return;const v=keep(n,'t',n.data,p.closest('#nav'));if(v!==n.data)n.data=v;
 // On the Arabic page a text that stays in Latin letters or figures is read from left to right
 if(rtl())p.toggleAttribute('data-ltr',!/[\u0600-\u06ff]/.test(p.textContent)&&/[a-z\d]/i.test(p.textContent))};
const AT=['aria-label','alt','title','placeholder'];
const doA=(e,a)=>{const c=e.getAttribute(a);if(!c||e.closest('[data-nt]'))return;const v=keep(e,a,c);if(v!==c)e.setAttribute(a,v)};
const doE=e=>{for(const a of AT)doA(e,a);if(e.matches('.fld input'))doA(e,'value')};
const walk=r=>{if(r.nodeType==3)return doT(r);if(r.nodeType!=1)return;doE(r);r.querySelectorAll('[aria-label],[alt],[title],[placeholder],.fld input').forEach(doE);const w=document.createTreeWalker(r,4);let n;while(n=w.nextNode())doT(n)};
const loc=k=>tra(k)||k,ENT=document.title,lb=$('#lb'),lm=$('#lm');
const shut=()=>{if(!lm)return;lm.hidden=true;lb.setAttribute('aria-expanded','false')};
const setL=async(l,save)=>{if(l!='en')await loadTR();shutS();if(sq){sq.value='';sx.hidden=true}lang=l;IX=null;document.documentElement.lang=l=='zh'?'zh-Hans':l;document.documentElement.dir=rtl()?'rtl':'ltr';document.title=ENT.split(/( [-–|] )/).map(loc).join('');const o=lm&&lm.querySelector(`[data-l=${l}]`);
 if(o){lm.querySelectorAll('button').forEach(b=>b==o?b.setAttribute('aria-current','true'):b.removeAttribute('aria-current'));
 lb.querySelector('span').replaceChildren(o.querySelector('svg').cloneNode(true));lb.querySelector('b').textContent=LC[l];lb.setAttribute('aria-label',LN[LI[l]+1]+': '+o.textContent)}
 walk(document.body);delete document.documentElement.dataset.wait;if(save)try{localStorage.setItem('rc-lang',l)}catch(e){}};
if(lb){lb.onclick=()=>{close();lm.hidden=!lm.hidden;lb.setAttribute('aria-expanded',!lm.hidden);if(!lm.hidden)lm.querySelector('[aria-current]').focus({preventScroll:true})};
lm.onclick=e=>{const b=e.target.closest('[data-l]');if(b){setL(b.dataset.l,1);shut();lb.focus({preventScroll:true})}};
document.addEventListener('click',e=>{if(!e.target.closest('.lg2'))shut()});
document.addEventListener('keydown',e=>{if(lm.hidden)return;if(e.key=='Escape'){shut();lb.focus()}const B=[...lm.children],i=B.indexOf(document.activeElement),d={ArrowDown:1,ArrowUp:-1}[e.key];if(d&&i>=0){e.preventDefault();B[(i+d+B.length)%B.length].focus()}})}
new MutationObserver(M=>{for(const m of M)m.type=='childList'?m.addedNodes.forEach(walk):doA(m.target,m.attributeName)}).observe(document.body,{childList:true,subtree:true,attributes:true,attributeFilter:AT});

/* ---- Menu ---- */
const nav=$('#nav'),menu=$('#menu'),cur0=nav&&nav.querySelector('[aria-current]');
const shutM=x=>$$('#nav .sn.open').forEach(s=>{if(s!=x){s.classList.remove('open');s.querySelector('.sbt').setAttribute('aria-expanded','false')}});
const close=()=>{if(!nav)return;shutM();nav.classList.remove('open');menu.setAttribute('aria-expanded','false')};
if(nav&&menu){menu.onclick=()=>menu.setAttribute('aria-expanded',nav.classList.toggle('open'));
nav.addEventListener('click',e=>{const t=e.target.closest('.sbt');if(t){const s=t.parentElement;shutM(s);t.setAttribute('aria-expanded',s.classList.toggle('open'))}else if(e.target.closest('a'))close()});
document.addEventListener('click',e=>{if(!e.target.closest('.sn'))shutM()});
nav.addEventListener('focusout',e=>{const s=e.target.closest('.sn');if(s&&e.relatedTarget&&!s.contains(e.relatedTarget))shutM()});
nav.addEventListener('keydown',e=>{const s=e.target.closest('.sn.open');if(e.key=='Escape'&&s){shutM();s.querySelector('.sbt').focus()}})}
const mark=()=>{if(!nav)return;const a=location.hash&&$$('a',nav).find(a=>a.hash&&a.href==location.href)||cur0;for(const b of $$('a',nav))b==a?b.setAttribute('aria-current',a==cur0?'page':'true'):b.removeAttribute('aria-current')};

/* ---- Carousel ---- */
const ic={s:'M9 6v12M15 6v12',g:'M8 5l11 7-11 7z'};
$$('.car').forEach(root=>{
 const st=root.querySelector('.stage'),cs=$$('.cov',root),cp=$$('template',root),cap=root.querySelector('.cap'),[a,b,c]=root.querySelectorAll('.ctl button'),n=cs.length;
 if(!n)return;let cur=0,play=C.auto&&!calm&&n>1,hold=false;
 const draw=()=>{cs.forEach((el,i)=>{const on=i==cur;el.classList.toggle('on',on);const k=(i-cur+n)%n;el.classList.toggle('cvn',k==1);el.classList.toggle('off',k>5&&k<n-2);el.style.order=k;el.classList.toggle('cvp',k==n-1&&n>2);
   el.setAttribute('aria-label',(on?W('read'):W('show'))+' '+el.dataset.t)});
  cap.replaceChildren(cp[cur].content.cloneNode(true))};
 const go=d=>{cur=(cur+d+n)%n;draw()};
 const lab=()=>{b.querySelector('path').setAttribute('d',ic[play?'s':'g']);b.setAttribute('aria-label',play?W('pause'):W('play'));cap.setAttribute('aria-live',play?'off':'polite')};
 a.onclick=()=>go(-1);c.onclick=()=>go(1);b.onclick=()=>{play=!play;hold=false;lab()};
 let sx=null,moved=false;st.onpointerdown=e=>{sx=e.clientX;moved=false};st.onpointerup=e=>{if(sx!=null&&Math.abs(e.clientX-sx)>40){moved=true;go(e.clientX<sx!=rtl()?1:-1)}sx=null};st.onpointercancel=()=>sx=null;
 cs.forEach((el,i)=>el.onclick=()=>{if(moved){moved=false;return}if(i==cur)cap.querySelector('a')?.click();else{cur=i;draw()}});
 root.onkeydown=e=>{const d={ArrowLeft:-1,ArrowRight:1}[e.key];if(d)go(rtl()?-d:d)};
 st.onmouseenter=()=>hold=true;st.onmouseleave=()=>hold=false;root.addEventListener('focusin',e=>{hold=e.target.matches(':focus-visible')});root.addEventListener('focusout',()=>hold=false);
 setInterval(()=>{if(play&&!hold&&!document.hidden)go(1)},C.speed);
 lab();draw()});

/* ---- Reviews: a row that scrolls sideways, moved one review at a time ---- */
$$('.rv').forEach(root=>{const row=root.querySelector('.rvt'),n=row.children.length,[a,b,c]=root.querySelectorAll('.ctl button');if(!b)return;
 let play=C.auto&&!calm,hold=false,seen=false;
 const at=()=>Math.round(Math.abs(row.scrollLeft)/row.clientWidth),go=d=>{const i=(at()+d+n)%n;row.scrollTo({left:i*row.clientWidth*(rtl()?-1:1),behavior:calm?'auto':'smooth'})};
 const lab=()=>{b.querySelector('path').setAttribute('d',ic[play?'s':'g']);b.setAttribute('aria-label',play?W('pause'):W('play'))};
 a.onclick=()=>go(-1);c.onclick=()=>go(1);b.onclick=()=>{play=!play;lab()};
 row.onkeydown=e=>{const d={ArrowLeft:-1,ArrowRight:1}[e.key];if(d){e.preventDefault();go(rtl()?-d:d)}};
 row.onpointerenter=()=>hold=true;row.onpointerleave=()=>hold=false;root.addEventListener('focusin',e=>{hold=e.target.matches(':focus-visible')});root.addEventListener('focusout',()=>hold=false);
 new IntersectionObserver(e=>seen=e[0].isIntersecting).observe(root);
 // A review is read for longer than a cover: at least 6 seconds
 setInterval(()=>{if(play&&!hold&&seen&&!document.hidden)go(1)},Math.max(6000,C.speed));lab()});

/* ---- Batches, questions, jobs ---- */
const press=(box,b)=>$$('button',box).forEach(x=>x.setAttribute('aria-pressed',x==b));
const bt=$('#bt'),showB=b=>{press(bt,b);$$('.bp').forEach(p=>p.hidden=p.dataset.b!=b.dataset.b)};
if(bt)bt.onclick=e=>{const b=e.target.closest('button');if(b)showB(b)};
const fb=$('#fb'),topic=k=>{$$('[data-fg]').forEach(d=>d.hidden=d.dataset.fg!=k);press(fb,fb.querySelector(`[data-f="${k}"]`))};
if(fb){fb.onclick=e=>{const b=e.target.closest('button');if(b)topic(b.dataset.f)};
 $('.fl').onclick=e=>{if(sq&&e.target.closest('a[href="#sq"]')){e.preventDefault();scrollTo({top:0});sq.focus({preventScroll:true})}}}
const jf=$('#jf');
if(jf){const day=new Date().toLocaleDateString('en-CA',{timeZone:'Asia/Dhaka'}),J=[...$('#jl .jb').children];
 // A saved copy of the page may be older than the deadline
 J.forEach(j=>{if(j.dataset.st=='open'&&j.dataset.due&&j.dataset.due<day){j.dataset.st='shut';const s=j.querySelector('.st');s.textContent=W('closed');s.classList.remove('ok');j.querySelector('.ap .btn')?.remove();j.querySelector('.cl0').hidden=false}});
 const jobs=k=>{const L=J.filter(j=>!(j.hidden=!!k&&j.dataset.k!=k)),n=$('.jn1');$('.jb').hidden=!L.length;n.hidden=L.some(j=>j.dataset.st=='open');n.textContent=L.some(j=>j.dataset.st=='soon')?W('none_soon'):W('none_open')};
 jf.onclick=e=>{const b=e.target.closest('button');if(b){press(jf,b);jobs(b.dataset.j)}};jobs('')}

/* ---- Profiles and the agreement letter ---- */
const prf=$('#prf'),dlg=$('#dlg');
if(prf){$('#ppl').onclick=e=>{const b=e.target.closest('[data-p]');if(!b)return;prf.querySelector('.pin').replaceChildren(b.nextElementSibling.content.cloneNode(true));prf.showModal();prf.scrollTop=0};
 prf.onclick=e=>{if(e.target==prf||e.target.closest('.cls'))prf.close()}}
if(dlg){document.addEventListener('click',e=>{const b=e.target.closest('[data-doc]');if(b){dlg.querySelector('img').src=b.dataset.doc;dlg.showModal()}});
 dlg.onclick=e=>{if(e.target==dlg||e.target.closest('button'))dlg.close()}}

/* ---- Collaboration network ---- */
const net=$('#net');
if(net){const ul=net.querySelector('.nls'),L=[...ul.children],tip=net.querySelector('.tip'),bx=net.querySelector('.nm2'),nw=net.querySelector('.nw'),mr=net.querySelector('.nmr'),K=$$('.nk button',net);let full=0,cur='';const cap=+net.dataset.cap;
 const draw=()=>{L.forEach((l,i)=>l.hidden=cur?l.dataset.c!=cur:!full&&[...ul.children].indexOf(l)>=cap);if(mr)mr.parentElement.hidden=!!cur||!!full;
  K.forEach(b=>b.setAttribute('aria-pressed',b.dataset.c==cur));$$('svg [data-c]',net).forEach(e=>{e.classList.toggle('sel',!!cur&&e.dataset.c==cur);e.classList.toggle('dim',!!cur&&e.dataset.c!=cur)})};
 const pick=c=>{cur=c==cur?'':c;draw()};
 K.forEach(b=>b.onclick=()=>pick(b.dataset.c));
 net.querySelector('svg').addEventListener('click',e=>{const g=e.target.closest('[data-c]');if(g)pick(g.dataset.c)});
 if(mr)mr.onclick=()=>{full=1;draw();L.length>cap&&(ul.children[cap].tabIndex=-1,ul.children[cap].focus({preventScroll:true}))};
 const ns=$('#nsort');if(ns)ns.onchange=e=>{L.sort((a,b)=>e.target.value=='a'?a.querySelector('h3').textContent.localeCompare(b.querySelector('h3').textContent):b.dataset.n-a.dataset.n).forEach(l=>ul.append(l));draw()};
 net.querySelector('svg').addEventListener('pointermove',e=>{const g=e.target.closest('[data-c]'),b=g&&K.find(b=>b.dataset.c==g.dataset.c);if(!b||e.pointerType=='touch'){tip.hidden=true;return}
  if(tip.dataset.c!=b.dataset.c||tip.hidden){tip.dataset.c=b.dataset.c;const n=+b.querySelector('b').textContent;tip.replaceChildren(...[...b.children].filter(x=>x.tagName!='B').map(x=>x.cloneNode(true)));const s=document.createElement('span');s.setAttribute('data-nt','');s.textContent=n+' '+loc(n==1?'institution':'institutions');tip.append(s);tip.hidden=false}
  const r=bx.getBoundingClientRect();tip.style.left=Math.max(80,Math.min(r.width-80,e.clientX-r.left))+'px';tip.style.top=e.clientY-r.top+'px'});
 net.querySelector('svg').addEventListener('pointerleave',()=>tip.hidden=true);
 nw.scrollLeft=(nw.scrollWidth-nw.clientWidth)*.8;draw()}

// Search words: lower case, no accents, Bangla digits as 0-9, and " word word " so a query matches the start of a word
const nz=t=>(' '+t.replace(/[\u200c\u200d]/g,'').toLowerCase().replace(/[০-৯]/g,d=>'০১২৩৪৫৬৭৮৯'.indexOf(d)).replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d)).replace(/[’']/g,' ').normalize('NFD').replace(/[\u0300-\u036f\u0610-\u061a\u064b-\u065f\u0670]/g,'').replace(/ة/g,'ه').replace(/ى/g,'ي').replace(/(^|[^\u0600-\u06ff])[ولبفك]?ال(?=[\u0600-\u06ff]{3})/g,'$1').replace(/(^|[^a-z])u\.\s?s\.?(?![a-z])/g,'$1us').replace(/[\u3400-\u9fff]/g,' $& ').replace(/[^\p{L}\p{M}\p{N}]+/gu,' ')+' ').replace(/ +/g,' ');
const STOP=new Set(nz('a an the of in on for to is are was what which who how do does can i we you me my your our about show find tell and or with where when want know please summary detail details der die das und oder wie was wer wo ist ein eine für von a az és vagy hogyan mi ki hol mikor কি কী কে কার কোথায় কিভাবে কীভাবে কত কবে কোন আছে আমি আমাকে চাই সম্পর্কে জানতে দেখতে এর এবং ও জন্য el los las una y o que como donde cuando quien para por con del al mi su sus').trim().split(' '));
// Chinese has no spaces between words, so it is searched by pairs of characters
const han=q=>q.replace(/什么|如何|怎么|怎样|哪些|哪里|你们|我们|请问|[的了吗呢是]/g,' '),pair=t=>t.replace(/[\u3400-\u9fff](?: [\u3400-\u9fff])+/g,m=>{const c=m.split(' ');return c.slice(1).map((x,i)=>c[i]+'_'+x).join(' ')});
const toks=q=>{const w=pair((nz(han(q)).trim()||nz(q).trim()).replace(/_/g,' ')).split(' ').filter(Boolean).map(x=>x.replace('_',' ')),k=w.filter(x=>!STOP.has(x));return(k.length?k:w).map(x=>{const y=/[ঀ-৿]/.test(x)?x.replace(/(গুলোর|গুলো|টির|টার|টি|টা|দের|ের|তে|র|ে)$/,''):x.replace(/s$/,'');return y.length>2?y:x})};
/* ---- Visitor counter: counts this visit, then stays up to date while the page is in view ---- */
const vs=$('#visitors');
/* names of the countries in the language of the page */
const lnd=()=>{if(!vs)return;let d;try{d=new Intl.DisplayNames([document.documentElement.lang||'en'],{type:'region'})}catch(e){return}for(const e of $$('[data-cc]',vs))try{const n=d.of(e.dataset.cc);if(e.textContent!=n)e.textContent=n}catch(x){}const u=$('[data-lands] ul');if(u){const k=l=>l.querySelector('[data-cc]').textContent,g=document.documentElement.lang||'en';u.append(...[...u.children].sort((p,q)=>k(p).localeCompare(k(q),g)))}};
if(vs){lnd();new MutationObserver(lnd).observe(document.documentElement,{attributes:true,attributeFilter:['lang']})}
if(vs&&vs.dataset.url){const hit=()=>{if(document.visibilityState!='visible')return;fetch(vs.dataset.url,{method:'POST',credentials:'omit',body:new URLSearchParams(vs.dataset.own?{own:1}:{zone:Intl.DateTimeFormat().resolvedOptions().timeZone||''})}).then(r=>r.ok?r.json():0).then(j=>{if(j)for(const b of $$('[data-v]',vs))if(Number.isFinite(j[b.dataset.v]))b.textContent=j[b.dataset.v].toLocaleString('en-US');const l=$('[data-lands]',vs);if(j&&typeof j.lands=='string'&&l.dataset.k!=j.lands){l.dataset.k=j.lands;l.innerHTML=j.lands;lnd()}}).catch(()=>{})};
 hit();setInterval(hit,6e4);document.addEventListener('visibilitychange',hit)}

/* ---- Live figures from Scopus, when the website has a key ---- */
const sp=$('#scopus[data-key]');
if(sp){const AR={"AGRI":"Agricultural and Biological Sciences","ARTS":"Arts and Humanities","BIOC":"Biochemistry, Genetics and Molecular Biology","BUSI":"Business, Management and Accounting","CENG":"Chemical Engineering","CHEM":"Chemistry","COMP":"Computer Science","DECI":"Decision Sciences","DENT":"Dentistry","EART":"Earth and Planetary Sciences","ECON":"Economics, Econometrics and Finance","ENER":"Energy","ENGI":"Engineering","ENVI":"Environmental Science","HEAL":"Health Professions","IMMU":"Immunology and Microbiology","MATE":"Materials Science","MATH":"Mathematics","MEDI":"Medicine","NEUR":"Neuroscience","NURS":"Nursing","PHAR":"Pharmacology, Toxicology and Pharmaceutics","PHYS":"Physics and Astronomy","PSYC":"Psychology","SOCI":"Social Sciences","VETE":"Veterinary","MULT":"Multidisciplinary"},num=x=>+x||0,q=new URLSearchParams({query:`AF-ID(${sp.dataset.org})`,count:25,sort:'-coverDate',facets:'subjarea(count=30,sort=fd)',httpAccept:'application/json',apiKey:sp.dataset.key}),
 el=(t,x,c)=>{const e=document.createElement(t);if(x!=null)e.textContent=x;if(c)e.className=c;return e},ck='rc-scopus-'+sp.dataset.org,
 show=R=>{const n=num(R['opensearch:totalResults']);if(!n)return; // No answer that makes sense: the typed figures stay.
  const b=sp.querySelector('.scn b');if(b)b.textContent=n;
  const f=[R.facet].flat().find(x=>x&&/subj/i.test(x.name)),S=f?[f.category].flat().filter(Boolean).map(c=>[AR[c.name]||AR[c.value],num(c.hitCount)]).filter(x=>x[0]&&x[1]).sort((a,b)=>b[1]-a[1]):[],u=sp.querySelector('.scs ul');
  if(u&&S.length){const sum=S.reduce((a,x)=>a+x[1],0),T=S.slice(0,10),o=S.slice(10).reduce((a,x)=>a+x[1],0);if(o)T.push(['Other areas',o]);const mx=Math.max(...T.map(x=>x[1]));
   u.replaceChildren(...T.map(([a,c])=>{const l=el('li'),k=el('b',c+' '),i=el('i');k.dataset.nt='';k.append(el('small',(100*c/sum).toFixed(1)+'%'));i.style.width=100*c/mx+'%';l.append(el('span',a),k,i);return l}))}
  const d=sp.querySelector('.scd');if(d){d.dataset.nt='';d.textContent=new Date().toLocaleDateString('en-CA')}
  const H=nz($$('#list .it a[target]').map(a=>a.href+' '+a.textContent).join(' ')),w=sp.querySelector('.scw'),X=[R.entry].flat().filter(e=>e&&e['dc:title']&&!(e['prism:doi']&&H.includes(nz(e['prism:doi'])))&&!H.includes(nz(e['dc:title'])));
  if(w&&X.length){w.querySelector('ul').replaceChildren(...X.map(e=>{const l=el('li'),h=([e.link].flat().find(x=>x&&x['@ref']=='scopus')||{})['@href']||'',a=el('a',e['dc:title']);a.href=/^https:\/\/([\w-]+\.)*scopus\.com\//.test(h)?h:sp.querySelector('.sid').href;a.target='_blank';a.rel='noopener noreferrer';a.dataset.nt='';const s=el('span',[e['prism:publicationName'],(e['prism:coverDate']||'').slice(0,4)].filter(Boolean).join(', '));s.dataset.nt='';l.append(a,s);return l}));w.hidden=false}};
 let R;try{const c=JSON.parse(sessionStorage.getItem(ck));if(Date.now()-c.t<36e5)R=c.r}catch(e){}
 R?show(R):fetch('https://api.elsevier.com/content/search/scopus?'+q,{credentials:'omit',referrerPolicy:'origin'}).then(r=>r.ok?r.json():0).then(j=>{const r=j&&j['search-results'];if(r){show(r);try{sessionStorage.setItem(ck,JSON.stringify({t:Date.now(),r}))}catch(e){}}}).catch(()=>{})}
const has=(h,t,loose)=>h.includes(' '+t+(t.length<3&&!loose?' ':''));
if(prf&&location.hash)$$('#ppl [data-p]').find(b=>'#'+b.dataset.p==location.hash)?.click();
/* ---- Publications: filter and search ---- */
const any=k=>[k,...(TR[k]||[]).filter(Boolean)].join(' ');
// What a paper can be found by: title, journal, publisher, subjects in every language, rankings, year
const ph=(el,doc=document)=>nz([el.querySelector('a,b')?.textContent,el.querySelector('.jn').textContent,el.dataset.p,...el.dataset.s.split(' ').map(s=>any(doc.querySelector(`#chips [data-s="${s}"]`)?.textContent||'')),el.querySelector('.rk')?.textContent.replace('ABS/AJG','ABS AJG').replace('WoS','WoS Web of Science '),...$$('.sdg li',el).map(l=>l.querySelector('b').textContent+' '+any(was.get(l.querySelector(':scope>span').firstChild)?.t?.en??l.querySelector(':scope>span').textContent)),el.dataset.d.slice(0,4),...['a','u'].map(k=>(el.dataset[k]||'').replaceAll('|',' ')),...(el.dataset.c||'').split('|').filter(Boolean).map(k=>any(doc.querySelector(`#chipc [data-k="${k}"]`)?.dataset.n||''))].join(' '));
const q0=$('#q');
if(q0){const chips=$('#chips'),G=$$('#list .grp'),N=$$('#list .it').sort((a,b)=>b.dataset.d.localeCompare(a.dataset.d));let sub='0',H=new Map(),view='s',pick={y:'',g:'',b:'',u:'',a:'',c:''},more={};
 const h=el=>H.get(el)||(H.set(el,ph(el)),H.get(el)),CH={s:chips,y:$('#chipy'),g:$('#chipg'),b:$('#chipb'),u:$('#chipu'),a:$('#chipa'),c:$('#chipc')},vw=$('#pvw');
 // Year groups hold the papers themselves. A paper can belong to several goals, so the goal groups hold copies, made before any text is translated.
 const sect=(v,k,head)=>{const e=document.createElement('section');e.className='grp';e.dataset[v]=k;e.hidden=true;const t=document.createElement('h3');t.append(...head);const c=document.createElement('small');c.setAttribute('data-nt','');t.append(' ',c);const r=document.createElement('div');r.className='gr';e.append(t,r);$('#list').append(e);return e};
 const keys=v=>CH[v]?$$('button',CH[v]).map(b=>b.dataset.k).filter(Boolean):[];
 const Y=keys('y').map(k=>{const s=document.createElement('span');s.setAttribute('data-nt','');s.textContent=k;return sect('y',k,[s])});if(CH.y&&N.some(p=>!p.dataset.d))Y.push(sect('y','0',[W('p_nod')||'No date']));
 const Bp=keys('b').map(k=>{const b=$$('button',CH.b).find(b=>b.dataset.k==k),e=sect('b',k,[...b.childNodes].filter(x=>x.nodeName!='I').map(x=>x.cloneNode(true)));return e});
 const cp=new Map(),D=keys('g').map(k=>{const b=$$('button',CH.g).find(b=>b.dataset.k==k),e=sect('g',k,[...b.childNodes].map(x=>x.cloneNode(true)));N.filter(p=>p.dataset.g.split(' ').includes(k)).forEach(p=>{const c=p.cloneNode(true);cp.set(c,p);e.lastChild.append(c)});return e});
 // Universities, authors and countries: tiles first, then the papers of the chosen one.
 const DV=['u','a','c'].filter(v=>CH[v]),R=document.createElement('section');R.className='grp pdr';R.hidden=true;R.innerHTML='<div class="gr"></div>';$('#list').append(R);const CAP=v=>v=="c"?99:24,of=(p,v)=>(p.dataset[v]||'').split('|');
 const tiles=(q,m)=>{const box=CH[view],k=pick[view],T=$$('.pdg button',box),nm=b=>nz(any(b.dataset.n)),hit=q.length?T.filter(b=>q.every(t=>has(nm(b),t))):T,by=!k&&q.length&&!hit.length;let c=0,big=0;
  T.forEach(b=>{const L=by?m.filter(p=>of(p,view).includes(b.dataset.k)).length:+(b.dataset.t||=b.querySelector('i').textContent),on=k?b.dataset.k==k:by?L>0:hit.includes(b);c+=on;b.hidden=!on||!k&&!q.length&&!more[view]&&c>CAP(view);big+=on;const i=b.querySelector('i'),x=k&&on?m.filter(p=>of(p,view).includes(k)).length:L;i.textContent=x;b.classList.toggle('n1',x==1);b.setAttribute('aria-pressed',b.dataset.k==k&&!!k)});
  box.classList.toggle('pick',!!k);$$('.pdb',box)[0].hidden=!k;$$('.pdh',box)[0].hidden=!!k;$$('.pdm',box)[0].parentElement.hidden=!!k||!!q.length||!!more[view]||big<=CAP(view);
  if(!k)return big;const L=m.filter(p=>of(p,view).includes(k));R.setAttribute('aria-label',k);R.firstChild.replaceChildren(...L);R.hidden=!L.length;return L.length};
 const list=()=>{const q=q0.value.trim()?toks(q0.value):[],m=l=>N.filter(p=>q.every(t=>has(h(p),t,l))),e=m(),base=e.length?e:m(1);let n=0;
  [...G,...Y,...Bp,...D,R].forEach(g=>g.hidden=true);
  // All subjects: each paper once, under its main subject. One subject: every paper that matches it.
  if(view=='s')G.forEach(g=>{const k=g.dataset.s,L=sub=='0'?base.filter(p=>p.dataset.main==k||k=='0'&&!G.some(x=>x.dataset.s==p.dataset.main)):sub==k?base.filter(p=>p.dataset.s.split(' ').includes(k)):[];if(L.length)g.querySelector('.gr').replaceChildren(...L);g.hidden=!L.length;n+=L.length});
  if(view=='y')Y.forEach(g=>{const k=g.dataset.y,L=!pick.y||pick.y==k?base.filter(p=>(p.dataset.d.slice(0,4)||'0')==k):[];if(L.length)g.lastChild.replaceChildren(...L);g.hidden=!L.length;g.querySelector('small').textContent=`(${L.length})`;n+=L.length});
  if(view=='b')Bp.forEach(g=>{const k=g.dataset.b,L=!pick.b||pick.b==k?base.filter(p=>p.dataset.b==k):[];if(L.length)g.lastChild.replaceChildren(...L);g.hidden=!L.length;g.querySelector('small').textContent=`(${L.length})`;n+=L.length});
  if(view=='g')D.forEach(g=>{let c=0;if(!pick.g||pick.g==g.dataset.g)[...g.lastChild.children].forEach(x=>{const y=base.includes(cp.get(x));x.hidden=!y;c+=y});g.hidden=!c;g.querySelector('small').textContent=`(${c})`;n+=c});
  if(DV.includes(view))n=tiles(q,base);
  $('#cnt').textContent=n?'':W('nomatch')};
 const show=(v,k)=>{view=v;if(vw)press(vw,vw.querySelector(`[data-v="${v}"]`));for(const x in CH)if(CH[x])CH[x].hidden=x!=v;if(k!=null&&DV.includes(v))pick[v]=k;else if(k!=null&&v!='s'){pick[v]=k;press(CH[v],$$('button',CH[v]).find(b=>b.dataset.k==k))}list()};
 chips.onclick=e=>{const b=e.target.closest('button');if(b){press(chips,b);sub=b.dataset.s;list()}};
 for(const v of['y','g','b'])if(CH[v])CH[v].onclick=e=>{const b=e.target.closest('button');if(b)show(v,b.dataset.k)};
 for(const v of DV)CH[v].onclick=e=>{const b=e.target.closest('button');if(!b)return;if(b.matches('.pdm')){more[v]=1;const x=$$('.pdg button',CH[v])[CAP(v)];list();return x?.focus({preventScroll:true})}const o=pick[v],k=b.dataset.k==o?'':b.dataset.k;if(!k)more[v]=1;show(v,k);const f=$$('.pdg button',CH[v]).find(x=>x.dataset.k==(k||o));if(k){vw.scrollIntoView({block:'start'});f?.focus({preventScroll:true})}else{f?.scrollIntoView({block:'center'});f?.focus({preventScroll:true})}};
 if(vw)vw.onclick=e=>{const b=e.target.closest('button');if(b)show(b.dataset.v)};
 if($('#pov'))$('#pov').onclick=e=>{const b=e.target.closest('button');if(b){show(b.dataset.v,b.dataset.k);vw.scrollIntoView();vw.querySelector('[aria-pressed=true]').focus({preventScroll:true})}};
 q0.oninput=list;q0.onfocus=()=>loadTR().then(()=>H.clear());
 const f=new URLSearchParams(location.search).get('find');if(f){q0.value=f;loadTR().then(()=>{H.clear();list();$('.tools').scrollIntoView();q0.focus({preventScroll:true})})}}

/* ---- Support the Academy: the form writes an email or a WhatsApp message. It sends nothing itself. ---- */
const gf=$('#gf');
if(gf){const t=e=>e.textContent.trim(),pick=n=>t(gf.querySelector(`[name=${n}]:checked+span`)),lab=e=>t(e.closest('label').firstChild).replace(/ \([^()]*\)$/,'').split(',')[0];
 const write=()=>{const s=t(gf.querySelector('.gsub')),L=[s+'.','',...$$('fieldset',gf).map(f=>t(f.querySelector('legend'))+' '+t(f.querySelector(':checked+span')))];
  for(const e of $$('input[type=text],textarea',gf)){const v=e.value.trim();if(v)L.push(lab(e)+': '+v)}
  $$('a[data-k]',gf).forEach(a=>a.href=a.dataset.k=='m'?`mailto:${gf.dataset.m}?subject=${encodeURIComponent(s+': '+pick('area'))}&body=${encodeURIComponent(L.join('\r\n'))}`:`${gf.dataset.w}?text=${encodeURIComponent(L.join('\n'))}`)};
 gf.addEventListener('input',write);gf.addEventListener('focusin',write);gf.addEventListener('pointerdown',write);gf.onsubmit=e=>e.preventDefault();
 const go=h=>{const r=/^#(give|write)-[\w-]+$/.test(h)&&gf.querySelector(h);if(!r)return 0;r.checked=true;write();gf.closest('section').scrollIntoView();r.focus({preventScroll:true});return 1};
 document.addEventListener('click',e=>{const a=e.target.closest('a[href*="#give-"],a[href*="#write-"]');if(a&&go(new URL(a.href).hash))e.preventDefault()});go(location.hash);write()}

/* ---- Site search. The pages themselves are read when the search box is first used,
   so new text on any page can be found without extra work. ---- */
const sq=$('#sq'),sr=$('#sr'),sf=$('#sf'),sx=$('#sx');
const TAGS='h1,h2,h3,summary,h4,p,li,.fx>div,.tl>div';
const nodes=el=>{const w=document.createTreeWalker(el,4),o=[];let n;while(n=w.nextNode())if(n.data.trim())o.push(nrm(n.data));return o};
const words=el=>nodes(el).map(any).join(' '),say=el=>nrm(nodes(el).map(loc).join(' ')).replace(/ ([,.;:)])/g,'$1'),raw=el=>nodes(el).join(' ');
const PN={faq:'FAQ'};C.pages.forEach(p=>PN[p.k]=p.t);
// Everyday words that do not appear on the page
const KW={'#training h1':'课程 培训 班 证书 curso clase programa certificado formación course class programme batch certificate কোর্স ক্লাস ব্যাচ সার্টিফিকেট kurs tanfolyam cours classe programme certificat دورة حصة برنامج شهادة تدريب','#research h1':'合作 伙伴 socio colaboración partner collaboration সহযোগিতা partenaire شريك تعاون','#projects h1':'项目 资助 经费 基金 proyecto subvención financiación project grant funder funding fund donor প্রজেক্ট প্রকল্প অনুদান ফান্ড তহবিল গ্র্যান্ট projekt förderung pályázat támogatás subvention financement منحة تمويل','#publications h1':'论文 文章 期刊 发表 artículo revista publicación paper article journal পেপার আর্টিকেল জার্নাল প্রকাশনা artikel cikk article revue مقال ورقة مجلة بحث منشورات','#board h1':'伦理 委员会 审查 ética comité irb ireb ethics ethical committee review board এথিকস নৈতিকতা কমিটি ethik kommission etika bizottság éthique comité أخلاقيات لجنة','#partners h2':'大学 合作伙伴 universidad socio university bd পার্টনার বিশ্ববিদ্যালয় université partenaire جامعة شريك','#contact h2':'联系 地址 电话 邮箱 办公室 contacto dirección teléfono oficina correo contact address location office phone mobile number email mail ঠিকানা ফোন মোবাইল নম্বর অফিস ইমেইল যোগাযোগ kontakt adresse telefon kapcsolat cím adresse téléphone bureau عنوان هاتف مكتب بريد اتصال','#support h1':'捐款 捐赠 捐助 赞助 支持 donar donación patrocinio apoyo beca donate donation donor give giving gift sponsor sponsorship fund funding charity scholarship দান অনুদান সহায়তা স্পন্সর spende spenden fördern stipendium adomány adományozás támogatás ösztöndíj don donner parrainage bourse soutien تبرع دعم رعاية منحة','#blog h1':'博客 观点 评论 文章 写作 作者 投稿 opinión crítica artículo escribir autor opinion article articles critique criticism post posts write writer author comment মতামত সমালোচনা লেখা লেখক প্রবন্ধ meinung kritik beitrag vélemény kritika cikk írás avis critique rédiger auteur رأي نقد مقال كتابة كاتب','#career h1':'工作 招聘 职位 实习 求职 简历 申请 empleo trabajo prácticas puesto vacante currículum job jobs career careers internship intern vacancy vacancies circular recruitment hiring work cv resume apply application join চাকরি চাকুরি ক্যারিয়ার ইন্টার্নশিপ নিয়োগ সার্কুলার আবেদন পদ karriere stelle praktikum bewerbung karrier állás gyakornok jelentkezés emploi stage poste carrière candidature وظيفة وظائف تدريب تقديم','#account h1':'登录 登陆 注册 账户 付款 密码 iniciar sesión registro pago contraseña login log in sign register payment password লগইন পেমেন্ট connexion paiement دخول دفع','#events h1':'活动 新闻 evento noticias event news ইভেন্ট événement فعالية أخبار'};
const batchLine=b=>`Starts ${b.start}, online on ${b.platform}. ${b.classes} classes${b.projected=='1'?' (projected)':''}.`;
let docs;
const load=()=>docs||=Promise.all([loadTR(),...C.pages.map(p=>fetch(p.u).then(r=>r.ok?r.text():'').catch(()=>'').then(t=>({...p,d:new DOMParser().parseFromString(t,'text/html')})))]).then(r=>r.slice(1).filter(p=>p.d.querySelector('main')));
function index(D){
 const E=[],skip='.bcd,.cmt,.by,.bsh,.btp,.bse,.net.mini,.it,.car,.demo,.bt,#ppl,#ins,#list,#chips,.tools,#acc,dialog,.vh,script,style,.hint,.jn1,[hidden] .bp1';
 const scan=(root,pg)=>{let g;const at=el=>({u:pg.u,tag:el.tagName,tx:raw(el)});
  const open=(el,t)=>E.push(g={el,at:at(el),t,p:pg.k,pt:pg.t,u:pg.u,h:nz(words(el)),x:[]});
  root.querySelectorAll(TAGS).forEach(el=>{
   if(el.closest(skip)||el.parentElement.closest('summary'))return;
   if(/^(H[1-4]|SUMMARY)$/.test(el.tagName)&&!el.matches('.pt h3,.pt summary')){const t=say(el.closest('.jb')&&el.querySelector('b')||el);if(t)open(el,t)}
   else if(g&&!el.querySelector('p,li,.btn,a b')&&!el.classList.contains('dt')&&!/^(H|S)/.test(el.tagName)){const t=say(el);if(t)g.x.push({at:at(el),t,h:nz(words(el))})}})};
 if(D.some(p=>p.k=='events'))D[0].d.getElementById('events')?.remove();
 D.forEach(p=>scan(p.d.querySelector('main'),p));
 const f=D[0];if(f){const u=location.pathname+location.search;for(const i of['faq','contact']){const r=f.d.getElementById(i);if(r)scan(r,{k:i,t:i=='faq'?'FAQ':'Contact',u:document.getElementById(i)?u:f.u})}}
 for(const[q,k]of Object.entries(KW)){const[,id,tg]=q.match(/^#(\w+) (h\d)/),e=E.find(e=>e.p==id&&e.el.matches(tg)||e.el.closest('#'+id)&&e.el.matches(tg));if(e)e.h+=nz(k+' '+any(PN[e.p]||'Contact'))}
 const b=C.batch,ac=pageOf('account');
 if(b&&C.reg)E.push({go:C.reg,t:loc(W('register')+' '+b.title),p:'account',pt:ac?ac.t:loc('Training'),h:nz(any(W('register')+' '+b.title)+' register registration enrol join admission fee cost price pay payment bkash nagad bank ফি খরচ টাকা ভর্তি রেজিস্ট্রেশন পেমেন্ট বিকাশ নগদ ব্যাংক gebühr kosten anmeldung díj jelentkezés 费用 价格 学费 报名 注册 付款 支付 precio coste costo pago matrícula inscripción'),x:[{t:loc(batchLine(b)),h:' '}]});
 $$('#contact .soc a,#contact .mail').forEach(a=>E.push({out:a.href,t:nrm(a.textContent),p:'',h:nz(a.textContent+' contact social message chat number phone মেসেজ যোগাযোগ নম্বর '+(a.matches('.mail')?'email':'')),x:[{t:a.matches('.mail')?loc('Contact'):a.href.replace(/^https:\/\/(www\.)?|\/$/g,''),h:' '}]}));
 return E}
const people=D=>{const o=[],put=(k,el,n,u,L)=>o.push({[k]:el,u,t:n,h:nz(n+' team member founder instructor people টিম প্রতিষ্ঠাতা প্রশিক্ষক'),x:L.map(x=>({t:loc(x),h:nz(any(x))}))});
 const txt=r=>$$('p,li',r).filter(e=>!e.querySelector('li')&&!e.closest('.rk')).map(e=>nrm((e.querySelector(':scope>span')||e).textContent)).filter(Boolean);
 D.forEach(p=>$$('#ppl [data-p]',p.d).forEach(b=>put('who',b.dataset.p,nrm((b.querySelector('.pft')||b).textContent),p.u,txt(b.nextElementSibling.content))));
 D.forEach(p=>$$('#ins h3',p.d).forEach(h=>{const n=nrm(h.textContent);if(!o.some(x=>x.t==n))put('at',{u:p.u,tag:'H3',tx:raw(h)},n,p.u,txt(h.parentElement))}));return o};
const papers=D=>D.flatMap(p=>$$('#list .it',p.d).map(el=>{const a=el.querySelector('a,b');return{a:{j:el.querySelector('.jn').textContent,d:el.dataset.d},out:a.getAttribute('href')||p.u,t:nrm(a.textContent),h:ph(el,p.d)}}));
const rankE=(L,T,q,need,loose)=>L.map(e=>{let n=0,v=0;const full=e.h+(e.x||[]).map(x=>x.h).join('');
  for(const t of T)if(has(e.h,t,loose)){n++;v+=e.go||e.who||e.p=='publications'?7:6}else if(has(full,t,loose)){n++;v++}
  const tn=nz(e.t);if(e.h.includes(q.trimEnd()))v+=4;if(T.every(t=>has(tn,t,loose)))v+=3;if(tn.includes(' '+T.join(' ')))v+=4;
  let b=null,m=0;for(const x of e.x||[]){const c=T.filter(t=>has(x.h,t,loose)).length;if(c>m){m=c;b=x}}
  return{e,n,v,b:b||e.x?.[0]}}).filter(r=>r.n>=need).sort((a,b)=>b.n-a.n||b.v-a.v);
const zh=x=>x.replace(/([\u3400-\u9fff]) (?=[\u3400-\u9fff])/g,'$1');
const hl=(t,T)=>{const X=T.map(zh).filter(x=>x.length>1),Z=X.filter(x=>/[\u3400-\u9fff]/.test(x)),R=X.filter(x=>!Z.includes(x)).map(x=>x.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')).join('|');if(!X.length)return esc(t);let o='',i=0;for(const m of t.matchAll(new RegExp([R&&`(?<![\\p{L}\\p{M}\\p{N}])(?:${R})[\\p{L}\\p{M}]*`,Z.length&&`(?:${Z.join('|')})+`].filter(Boolean).join('|'),'giu'))){o+=esc(t.slice(i,m.index))+`<mark>${esc(m[0])}</mark>`;i=m.index+m[0].length}return o+esc(t.slice(i))};
const cut=(t,T)=>{T=T.map(zh);if(/[\u3400-\u9fff]{8}/.test(t)){if(t.length<70)return t;const i=Math.max(0,Math.min(...T.map(x=>t.toLowerCase().indexOf(x)).filter(x=>x>=0).concat(1e9))%1e9-20);return(i?'…':'')+t.slice(i,i+62)+'…'}if(t.length<130)return t;const l=t.toLowerCase();let i=Math.min(...T.map(x=>l.indexOf(x)).filter(x=>x>=0).concat(1e9));if(i>1e8||i<70)return t.slice(0,125).replace(/\s\S*$/,'')+'…';i=t.lastIndexOf(' ',i-40)+1;return'…'+t.slice(i,i+120).replace(/\s\S*$/,'')+'…'};
let IX=null,res=[];
const shutS=()=>{if(sr)sr.hidden=true};
function find(){
 const v=sq.value.trim();sx.hidden=!sq.value;res=[];$('#sn').textContent='';
 if(!v){if(!C.batch&&!C.popular.length){sr.hidden=true;return}sr.innerHTML=`<p class="sg">${esc(W('popular'))}</p><div class="tr">${[C.batch?.title,...C.popular].filter(Boolean).map(x=>`<button type="button" data-q="${esc(x)}">${esc(x)}</button>`).join('')}</div>`;sr.hidden=false;return}
 if(!IX){const l=lang;load().then(D=>{if(l!=lang)return;IX={w:index(D),p:people(D),a:papers(D)};if(sq.value.trim()&&document.activeElement==sq)find()});return}
 const T=toks(v),q=nz(v);let near=false,Wr,M,A;
 const run=(need,l)=>{Wr=rankE(IX.w,T,q,need,l);M=rankE(IX.p,T,q,need,l);A=rankE(IX.a,T,q,need,l).sort((a,b)=>b.n-a.n||b.v-a.v||b.e.a.d.localeCompare(a.e.a.d));return Wr.length+M.length+A.length};
 if(!run(T.length)&&!run(T.length,1)&&T.length>1){near=true;run(Math.ceil(T.length/2))}
 const seen=new Set();Wr=Wr.filter(r=>{const k=r.e.t+(r.e.out||'');return!seen.has(k)&&seen.add(k)});
 const row=(r,sm)=>{res.push(r);const o=r.e.out;return`<li><a href="${esc(o||r.e.go||r.e.u)}" data-i="${res.length-1}" ${o&&!o.startsWith('mailto')?'target="_blank" rel="noopener noreferrer"':''} data-nt><b>${hl(r.e.t,T)}</b>${sm?`<span>${sm}</span>`:''}</a></li>`};
 const sec=(h,L)=>L.length?`<p class="sg">${h}</p><ul>${L.join('')}</ul>`:'';
 const n=Wr.length+M.length+A.length;
 const web=Wr.slice(0,A.length||M.length?5:9).map(r=>{const c=r.e.out?'':loc(r.e.pt),t=r.b?.t||'';return row(r,[esc(c==r.e.t?'':c),hl(cut(t==r.e.t?'':t,T),T)].filter(Boolean).join(': '))});
 const men=M.slice(0,3).map(r=>row(r,hl(cut(r.b?.t||'',T),T)));
 const pap=A.slice(0,5).map(r=>row(r,hl(r.e.a.j,T)));
 const G=[[W('onsite'),web,Wr],[W('people'),men,M],[W('pubs'),pap,A]].filter(g=>g[1].length);
 if(T.length)G.sort((a,b)=>(b[2][0].v>=7)-(a[2][0].v>=7));
 sr.innerHTML=n?(near?`<p class="sg">${esc(W('near'))}</p>`:'')+G.map(g=>sec(esc(g[0]),g[1])+(g[2]==A&&A.length>5&&!near&&pageOf('publications')?`<button type="button" class="al" id="sa"><span>${esc(W('seeall'))}</span>&nbsp;(${A.length})</button>`:'')).join(''):`<p class="sg">${esc(W('none'))}</p>${C.wa?`<p class="sp"><span>${esc(W('try'))}</span> <a data-nt href="${esc(C.wa)}" target="_blank" rel="noopener noreferrer">WhatsApp</a></p>`:''}`;
 $('#sn').textContent=n?`${n} `+loc(W('results')):loc(W('none'));
 sr.hidden=false;sr.scrollTop=0}
// Go to the exact place on a page, opening a closed part on the way, and mark it for a moment
const en=el=>{const w=document.createTreeWalker(el,4),o=[];let n;while(n=w.nextNode())if(n.data.trim())o.push(nrm(was.get(n)?.t?.en??n.data));return o.join(' ')};
const spot=s=>{if(s.who){$$('#ppl [data-p]').find(b=>b.dataset.p==s.who)?.click();return}
 const el=$$(s.tag).find(e=>en(e)==s.tx);if(!el)return;
 const bp=el.closest('.bp[hidden]'),fg=el.closest('[data-fg]');if(bp)showB(bt.querySelector(`[data-b="${bp.dataset.b}"]`));if(fg)topic(fg.dataset.fg);if(el.closest('details'))el.closest('details').open=true;
 el.scrollIntoView({block:/^H[12]$/.test(el.tagName)?'start':'center'});if(el.tabIndex<0&&!el.hasAttribute('tabindex'))el.tabIndex=-1;el.focus({preventScroll:true});el.classList.add('hit');setTimeout(()=>el.classList.remove('hit'),2600)};
const goTo=(u,s)=>{const t=new URL(u,location);if(t.pathname==location.pathname&&t.search==location.search)return spot(s);try{sessionStorage.setItem('rc-spot',JSON.stringify(s))}catch(e){}location.href=u};
if(sq){sr.onclick=e=>{const a=e.target.closest('a[data-i]'),t=e.target.closest('[data-q]');
 if(t){sq.value=t.dataset.q;sq.focus();return find()}
 if(e.target.closest('#sa')){const p=pageOf('publications');if(p)location.href=p.u+(p.u.includes('?')?'&':'?')+'find='+encodeURIComponent(sq.value);return}
 if(!a)return;const i=res[a.dataset.i],r=i.e;shutS();if(r.out||r.go)return;e.preventDefault();
 const T=toks(sq.value);goTo(r.u,r.who?{who:r.who}:T.every(t=>has(r.h,t))||!i.b?.at?r.at:i.b.at)};
sq.onfocus=()=>{close();find();load()};let tm;sq.oninput=()=>{clearTimeout(tm);tm=setTimeout(find,90)};
sx.onclick=()=>{sq.value='';sq.focus();find()};
sf.onsubmit=e=>{e.preventDefault();clearTimeout(tm);find();const f=sr.querySelector('a[data-i]');f?f.focus({preventScroll:true}):sq.focus()};
sf.addEventListener('keydown',e=>{if(e.key=='Escape'){if(!sr.hidden){e.preventDefault();sq.focus();shutS()}return}
 const d={ArrowDown:1,ArrowUp:-1}[e.key];if(!d||sr.hidden||e.isComposing)return;const B=[sq,...sr.querySelectorAll('a,button')],i=B.indexOf(document.activeElement);if(i<0)return;e.preventDefault();B[(i+d+B.length)%B.length].focus()});
sf.addEventListener('focusout',e=>{if(e.relatedTarget&&!sf.contains(e.relatedTarget))shutS()});
document.addEventListener('pointerdown',e=>{if(!sf.contains(e.target))shutS()});
document.addEventListener('keydown',e=>{if(e.key=='/'&&!e.ctrlKey&&!e.metaKey&&!e.target.closest('input,textarea,dialog')){e.preventDefault();sq.focus()}})}

/* ---- Dark mode ---- */
const md=$('#md');
const setM=d=>{d?document.documentElement.dataset.mode='dark':delete document.documentElement.dataset.mode;if(!md)return;const t=d?W('light'):W('dark');md.setAttribute('aria-label',t);md.title=t};
if(md)md.onclick=()=>{const d=document.documentElement.dataset.mode!='dark';setM(d);try{localStorage.setItem('rc-mode',d?'dark':'light')}catch(e){}};
setM(document.documentElement.dataset.mode=='dark');

/* ---- Start ---- */
let l0=C.lang0;try{l0=localStorage.getItem('rc-lang')||C.lang0}catch(e){}
const start=()=>{let s;try{s=JSON.parse(sessionStorage.getItem('rc-spot'));sessionStorage.removeItem('rc-spot')}catch(e){}if(s)requestAnimationFrame(()=>spot(s))};
setL(C.langs.includes(l0)?l0:C.lang0).then(start);
const hash=()=>{mark();let t;try{t=location.hash?document.getElementById(decodeURIComponent(location.hash.slice(1))):null}catch(e){}if(t?.matches('.bp')&&bt){showB(bt.querySelector(`[data-b="${t.dataset.b}"]`));t.scrollIntoView()}};
addEventListener('hashchange',hash);hash();
})();
