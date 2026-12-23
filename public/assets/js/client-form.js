(() => {

 const definitions={phones:[['phone','Telephone'],['telephone_secondary','Telephone'],['mobile','Mobile'],['fax','Fax']],addresses:[['address','Address'],['billing_address','Billing Address']],contacts:[['name','Contact Name'],['short_name','Short Name'],['position','Position'],['telephone','Telephone'],['mobile','Mobile'],['fax','Fax'],['email','Email']]};

 document.querySelectorAll('.client-form').forEach(form=>{

  const compact=form.hasAttribute('data-client-drawer'),dialog=compact?form.closest('dialog'):null,initial=JSON.parse(form.querySelector('[data-client-initial]').textContent);let selectedId=null,counter=0,baseline='',busy=false;

  const birth=form.elements.date_of_birth,birthDisplay=form.querySelector('[data-client-birth]');
  const snapshot=()=>JSON.stringify([...new FormData(form)])+birthDisplay.value;
  birth.addEventListener('change',()=>{birthDisplay.value=birth.value?birth.value.split('-').reverse().join('/'):'';birthDisplay.setCustomValidity('');});
  birthDisplay.addEventListener('input',()=>{const m=/^(\d{2})\/(\d{2})\/(\d{4})$/.exec(birthDisplay.value);birth.value=m?`${m[3]}-${m[2]}-${m[1]}`:'';birthDisplay.setCustomValidity(birthDisplay.value&&!birth.value?'Enter a valid date as DD/MM/YYYY.':'');});

  const title=()=>{if(dialog)dialog.querySelector('h2').textContent=form.elements.company_name.value.trim()||'New Client';};

  function type(){const individual=form.elements.client_type.value==='Individual';form.querySelectorAll('[data-client-field].individual').forEach(e=>{e.hidden=!individual;e.querySelectorAll('input,select').forEach(i=>i.disabled=!individual);});const contacts=form.querySelector('[data-client-section="contacts"]');contacts.hidden=individual;contacts.querySelectorAll('input,button').forEach(e=>e.disabled=individual);const n=form.querySelector('[data-client-field="company_name"]');n.querySelector('label').textContent=individual?'Full Name':'Company Name';n.querySelector('input').placeholder=individual?'Full name':'Company name';title();}

  function row(kind,values={}){const root=form.querySelector('[data-client-rows="'+kind+'"]'),node=document.createElement('div');node.className='client-repeat-row';node.dataset.rowId=values.id||'';const index=counter++;const hidden=document.createElement('input');hidden.type='hidden';hidden.name=`${kind}[${index}][id]`;hidden.value=values.id||'';node.append(hidden);

   const fields=document.createElement('div');fields.className='party-fields';definitions[kind].forEach(([key,label])=>{const box=document.createElement('div'),l=document.createElement('label'),input=document.createElement(kind==='addresses'?'textarea':'input');const id=form.id+'-'+kind+'-'+index+'-'+key;l.htmlFor=id;l.textContent=label;input.id=id;input.name=`${kind}[${index}][${key}]`;input.value=values[key]||'';input.placeholder=kind==='addresses'?'Full address':label;if(kind==='addresses'){input.rows=2;box.className='full';}else{input.type=key==='email'?'email':'text';input.maxLength=key==='email'||kind==='contacts'&&['name','short_name','position'].includes(key)?255:60;}box.append(l,input);fields.append(box);});node.append(fields);

   if(kind==='contacts'||root.children.length>0){const remove=document.createElement('button');remove.type='button';remove.className='party-remove';remove.innerHTML='<span aria-hidden="true">&times;</span>';remove.setAttribute('aria-label','Remove '+({phones:'Phone',addresses:'Address',contacts:'Contact'})[kind]);remove.addEventListener('click',()=>{if(values.id&&!confirm('Remove this '+kind.slice(0,-1)+'? Historical linked information will be preserved.'))return;if(values.id){const h=document.createElement('input');h.type='hidden';h.name='removed_'+kind+'[]';h.value=values.id;form.append(h);}node.remove();});node.prepend(remove);node.classList.add('removable');}root.append(node);

  }

  function populate(data){form.reset();selectedId=data.client?.id||null;form.querySelectorAll('[name^="removed_"]').forEach(e=>e.remove());Object.entries(data.client||{}).forEach(([k,v])=>{if(form.elements[k]){const e=form.elements[k];if(e.tagName==='SELECT'&&v&&!Array.from(e.options).some(o=>o.value===String(v)))e.add(new Option(v,v));e.value=v??'';}});['phones','addresses','contacts'].forEach(kind=>{form.querySelector('[data-client-rows="'+kind+'"]').replaceChildren();const rows=data[kind]?.length?data[kind]:[{}];rows.forEach(values=>row(kind,values));(data['removed_'+kind]||[]).forEach(id=>{const h=document.createElement('input');h.type='hidden';h.name='removed_'+kind+'[]';h.value=id;form.append(h);});});birthDisplay.value=birth.value?birth.value.split('-').reverse().join('/'):'';birthDisplay.setCustomValidity('');type();baseline=snapshot();}

  form.querySelectorAll('[name="client_type"]').forEach(r=>r.addEventListener('change',type));form.elements.company_name.addEventListener('input',title);

  form.querySelectorAll('[data-client-add]').forEach(button=>button.addEventListener('click',()=>{row(button.dataset.clientAdd);type();}));

  populate(initial);

  if(!compact)return;

  function close(force=false){if(busy||!force&&snapshot()!==baseline&&!confirm('Discard unsaved Client changes?'))return;window.KeptDrawer.close(dialog);}

  document.addEventListener('click',e=>{const trigger=e.target.closest('[data-new-client]');if(!trigger)return;e.preventDefault();populate({});form.querySelector('[data-party-search]').value='';form.querySelector('[data-party-matches]').hidden=true;window.KeptDrawer.open(dialog);});

  dialog.addEventListener('cancel',e=>{e.preventDefault();close();});form.querySelectorAll('[data-close-client]').forEach(b=>b.addEventListener('click',()=>close()));

  window.KeptPartySearch(form,async id=>{if(snapshot()!==baseline&&!confirm('Discard unsaved Client changes?'))return;const response=await fetch(form.dataset.dataBase+'/'+id,{headers:{Accept:'application/json'}});if(!response.ok)throw Error('Unable to load Client.');populate(await response.json());});

  form.addEventListener('submit',async e=>{e.preventDefault();e.stopPropagation();if(busy||!form.reportValidity())return;busy=true;const save=form.querySelector('[type="submit"]'),error=form.querySelector('[data-client-error]');save.disabled=true;error.hidden=true;try{const payload=new FormData(form);if(selectedId)payload.set('_method','PATCH');const response=await fetch(selectedId?form.dataset.updateBase+'/'+selectedId:form.action,{method:'POST',body:payload,headers:{Accept:'application/json'}});const data=await response.json();if(!response.ok)throw Error(data.errors?Object.values(data.errors).flat().join(' '):'Unable to save Client.');

   const select=document.getElementById('id_client');if(select?.closest('#trademarkForm,#trademarkEditForm')){if(select.tagName==='SELECT')select.add(new Option(data.client.company_name,data.client.id,true,true));else{select.value=data.client.id;const input=document.getElementById('client_search');if(input){input.value=data.client.company_name;input.dispatchEvent(new Event('trademark:selection',{bubbles:true}));}}if(window.jQuery)window.jQuery(select).trigger('change.select2');select.dispatchEvent(new Event('input',{bubbles:true}));

   [['id_address',data.addresses,'address'],['id_contact',data.contacts,'name']].forEach(([id,rows,key])=>{const el=document.getElementById(id);if(!el)return;el.replaceChildren(new Option('Select',''),...rows.map(r=>{const opt=new Option(r[key]||'',r.id);opt.dataset.email=r.email||'';return opt;}));el.value=rows[0]?.id||'';if(window.jQuery)window.jQuery(el).trigger('change');});}

   window.dispatchEvent(new CustomEvent('client:saved',{detail:data}));busy=false;baseline=snapshot();close(true);

  }catch(err){error.textContent=err.message;error.hidden=false;error.scrollIntoView({block:'nearest'});}finally{busy=false;save.disabled=false;}});

  window.addEventListener('beforeunload',e=>{if(dialog.open&&snapshot()!==baseline){e.preventDefault();e.returnValue='';}});

 });

})();

