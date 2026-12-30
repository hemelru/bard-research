jQuery($=>{
 const LS=['de','hu','bn','fr','ar','zh','es'],all={...RCT.theme};for(const k in RCT.own)all[k]=LS.map((_,i)=>RCT.own[k][i]??RCT.theme[k]?.[i]??'');
 const nrm=s=>s.replace(/\s+/g,' ').trim(),tb=$('#rct'),msg=$('#rct-msg');
 const show=L=>{tb.empty();L.slice(0,200).forEach(en=>{const v=all[en]||[],r=$('<tr>').data('en',en).append($('<td class="en">').text(en));
  LS.forEach((l,i)=>r.append($('<td>').append($('<textarea>').attr({lang:l,dir:l=='ar'?'rtl':'ltr','aria-label':l}).val(v[i]||''))));
  r.append($('<td>').append($('<button type="button" class="button">').text(RCT.save)));tb.append(r)});msg.text(L.length+' '+(L.length==1?RCT.one:RCT.many)+(L.length>200?RCT.first:''))};
 const find=()=>{const q=$('#rct-q').val().toLowerCase().trim();show(Object.keys(all).filter(k=>!q||(k+' '+(all[k]||[]).join(' ')).toLowerCase().includes(q)))};
 let t;$('#rct-q').on('input',()=>{clearTimeout(t);t=setTimeout(find,200)});
 tb.on('click','button',function(){const b=$(this),r=b.closest('tr'),v=r.find('textarea').map((_,x)=>nrm(x.value)).get(),en=r.data('en');b.prop('disabled',true);
  $.post(RCT.ajax,{action:'rc_tr',nonce:RCT.nonce,en,de:v[0],hu:v[1],bn:v[2],fr:v[3],ar:v[4],zh:v[5],es:v[6]}).done(x=>{if(x.success){if(v.join(''))all[en]=v;b.text(RCT.saved)}else b.text(RCT.again)}).fail(()=>b.text(RCT.again)).always(()=>b.prop('disabled',false))});
 tb.on('input','textarea',function(){$(this).closest('tr').find('button').text(RCT.save)});
 // Read the public pages and list every text that has no translation
 $('#rct-find').on('click',async()=>{msg.text(RCT.reading);const S=new Set(),skip='script,style,svg,[data-nt],.it h3,.it a,.jn,.rk,.car,.jl,.pb,#ins h3,#ppl button,.pin h2,.jr,.soc,.mail,.logo,address';
  const auto=/^(\d+|(\d{1,2} )?[A-Z][a-z]+ \d{4}|BDT [\d,]+|Batch \d+|Batch \d+ has finished\. Its dates.*|[^A-Za-z]*|© .*|WhatsApp.*|Facebook|LinkedIn|YouTube|ORCID|Google Scholar|Zoom|SPSS|SmartPLS[ \d]*|fsQCA[ .\d]*|Mendeley|Web of Science|[\w.]+@[\w.]+)$/;
  const read=r=>{const w=document.createTreeWalker(r,4);let n;while(n=w.nextNode()){const k=nrm(n.data);if(k&&!n.parentElement?.closest(skip)&&!auto.test(k)&&!(all[k]||[]).join('')&&!(all[k.replace(/Batch \d+/,'Batch 9')]||[]).join(''))S.add(k)}r.querySelectorAll('#ppl template').forEach(x=>{x.content.querySelectorAll('h2').forEach(h=>h.remove());read(x.content)})};
  for(const u of RCT.pages){try{read(new DOMParser().parseFromString(await(await fetch(u,{credentials:'omit'})).text(),'text/html').body)}catch(e){}}
  show([...S])});
 find()
});
