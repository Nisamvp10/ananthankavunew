(() => {
 const root=document.querySelector('.workspace');
 const toggle=document.getElementById('nav-toggle');
 if(root && toggle){
   const key='ananthankavu.nav.compact';
   function set(compact){
     root.classList.toggle('compact',compact);
     toggle.setAttribute('aria-expanded',String(!compact));
     toggle.title=compact?'Expand sidebar':'Collapse sidebar';
     toggle.setAttribute('aria-label',toggle.title);
     toggle.firstElementChild.className='fa fa-angle-double-'+(compact?'right':'left');
   }
   let saved=false;
   try { saved=localStorage.getItem(key)==='1'; } catch {}
   set(saved);
   toggle.addEventListener('click',()=>{
     const compact=!root.classList.contains('compact');
     set(compact);
     try { localStorage.setItem(key,compact?'1':'0'); } catch {}
   });
 }
 const alert=document.querySelector('[data-admin-toast]');
 if(alert){
   const close=()=>alert.remove();
   alert.querySelector('button').onclick=close;
   setTimeout(close,3000);
   window.addEventListener('pagehide',close,{once:true});
 }
})();

document.querySelectorAll('.permissions tbody tr').forEach(row=>{
 const [view,...actions]=row.querySelectorAll('input');
 view.addEventListener('change',()=>{if(!view.checked) actions.forEach(box=>box.checked=false)});
 actions.forEach(box=>box.addEventListener('change',()=>{if(box.checked)view.checked=true}));
});

(() => {
  const profile=document.querySelector('#profile-editor');
  if(profile){
    const form=profile.querySelector('form'), preview=form.querySelector('img.portrait');
    const file=form.elements.portrait, photos=[...form.querySelectorAll('[name=photo]')];
    let blob;
    function showPhoto(src){
      if(blob) URL.revokeObjectURL(blob);
      blob=src?.startsWith('blob:')?src:null;
      preview.hidden=!src;
      if(src) preview.src=src; else preview.removeAttribute('src');
      file.required=!photos.some(p=>p.checked);
    }
    for(const button of document.querySelectorAll('[data-profile]')){
      button.onclick=()=>{
        form.reset();
        const person=JSON.parse(button.dataset.profile||'null');
        profile.querySelector('h2').textContent=person?'Edit administrator':'Add administrator';
        if(person){
          for(const key of ['id','name','designation','profile','position']) form.elements[key].value=person[key];
          form.elements.published.checked=Number(person.published)===1;
        }
        photos.forEach(p=>p.checked=p.value===person?.photo);
        showPhoto(photos.find(p=>p.checked)?.nextElementSibling.src);
        profile.showModal();
      };
    }
    profile.querySelector('[data-close]').onclick=()=>profile.close();
    profile.onclose=()=>showPhoto(null);
    photos.forEach(p=>p.onchange=()=>{file.value='';showPhoto(p.nextElementSibling.src)});
    file.onchange=()=>{
      if(file.files.length){
        photos.forEach(p=>p.checked=false);
        showPhoto(URL.createObjectURL(file.files[0]));
      } else showPhoto(photos.find(p=>p.checked)?.nextElementSibling.src);
    };
  }
  function editor(title,content){
    const dialog=document.createElement('dialog');
    dialog.className='editor';
    dialog.innerHTML='<div class="row"><h2 class="grow"></h2><button class="pill" aria-label="Close">×</button></div>';
    dialog.querySelector('h2').textContent=title;
    dialog.querySelector('button').onclick=()=>dialog.close();
    document.body.append(dialog);
    dialog.append(content);
    return dialog;
  }
  for(const details of document.querySelectorAll('.admins details,.features details')){
    if(details.querySelector('[name=id]')?.value!=='0') continue;
    const label=details.querySelector('summary').textContent;
    const button=document.createElement('button');
    button.textContent=label;
    const dialog=editor(label.replace('+ ',''),details.querySelector('form'));
    details.closest('article').replaceWith(button);
    button.onclick=()=>dialog.showModal();
  }
  const newVideo=document.querySelector('form[action$="/videos/save"] [name=id][value="0"]')?.closest('.box-default');
  if(newVideo){
    const button=document.createElement('button');
    button.textContent='+ Add video';
    newVideo.before(button);
    const dialog=editor('Add video',newVideo);
    button.onclick=()=>dialog.showModal();
  }
  const names={poojas_create:'Add pooja',events_create:'Add event',slider_create:'Add slider',scroll_create:'Add notice',bank:'Add bank'};
  for(const link of document.querySelectorAll('.workspace a[href]')){
    const url=new URL(link.href);
    const name=names[url.pathname.split('/').pop()];
    if(!name || !url.pathname.includes('/admin/') || url.origin!==location.origin) continue;
    link.addEventListener('click',async event=>{
      if(event.ctrlKey||event.metaKey||event.shiftKey) return;
      event.preventDefault();
      const content=document.createElement('div');
      content.textContent='Loading…';
      const dialog=editor(name,content);
      dialog.onclose=()=>dialog.remove();
      dialog.showModal();
      try {
        const response=await fetch(url);
        const doc=new DOMParser().parseFromString(await response.text(),'text/html');
        const form=doc.querySelector('.content-wrapper form');
        if(!response.ok || !form) throw Error();
        form.querySelectorAll('.help-block').forEach(p=>p.remove());
        form.querySelector('[type=submit]').textContent=name;
        content.replaceChildren(form);
        form.querySelector('input:not([type=hidden]),textarea')?.focus();
      } catch {content.textContent='Unable to open the form. Refresh the page and check your access.'}
    });
  }
  document.addEventListener('change',event=>{
    const input=event.target;
    if(input.type!=='file'||input.name==='portrait')return;
    input.parentNode.querySelector('.upload-preview')?.remove();
    if(!input.files[0]?.type.startsWith('image/'))return;
    const img=new Image();
    img.className='upload-preview portrait';
    img.onload=img.onerror=()=>URL.revokeObjectURL(img.src);
    img.src=URL.createObjectURL(input.files[0]);
    input.after(img);
  });
})();
