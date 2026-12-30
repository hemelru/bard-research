jQuery($=>{
 // Pictures from the media library
 $(document).on('click','.rc-choose,.rc-drop',function(){
  const b=$(this).closest('.rc-pick'),i=b.find('input'),im=b.find('img'),show=u=>im.attr('src',u||'').toggle(!!u);
  if($(this).is('.rc-drop')){i.val('');return show(im.data('default'))}
  const f=wp.media({title:'Choose a picture',library:{type:'image'},multiple:false});
  f.on('select',()=>{const a=f.state().get('selection').first().toJSON();i.val(a.id);show((a.sizes&&a.sizes.medium||a).url)}).open()});
 // Paper details from the DOI
 const m=$('#rc-msg');
 $('#rc-fetch').on('click',function(){
  const b=$(this).prop('disabled',true);m.text('Looking it up…');
  $.post(RC.ajax,{action:'rc_doi',nonce:RC.nonce,doi:$('#rc_doi').val(),id:$('#post_ID').val()}).done(r=>{
   if(!r.success)return m.text(r.data);
   const d=r.data;$('#title').val(d.title).trigger('input');$('#title-prompt-text').addClass('screen-reader-text');$('#rc_journal').val(d.journal);$('#rc_date').val(d.date);$('#rc_publisher').val(d.publisher);
   m.text(d.same?'Filled in. Careful: this paper is already on the website ("'+d.same+'").':'Filled in. Check the details, choose the main subject, then publish.')
  }).fail(()=>m.text('That did not work. Try again, or type the details yourself.')).always(()=>b.prop('disabled',false))})
});
