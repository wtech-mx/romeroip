window.KeptPartySearch=(form,onSelect)=>{
 const input=form.querySelector('[data-party-search]'),box=form.querySelector('[data-party-matches]');let timer,controller;
 input.addEventListener('input',()=>{clearTimeout(timer);controller?.abort();box.replaceChildren();box.hidden=true;const q=input.value.trim();if(!q)return;
 timer=setTimeout(async()=>{controller=new AbortController();try{const response=await fetch(form.dataset.lookupUrl+'?q='+encodeURIComponent(q),{signal:controller.signal,headers:{Accept:'application/json'}});if(!response.ok)throw Error();const rows=await response.json();if(input.value.trim()!==q)return;box.hidden=false;
 if(!rows.length){box.textContent='No matching records found.';return;}
 rows.forEach(row=>{const button=document.createElement('button');button.type='button';button.textContent=row.company_name;button.addEventListener('click',async()=>{button.disabled=true;try{await onSelect(row.id);box.hidden=true;input.value='';}catch(e){box.textContent=e.message||'Unable to load record.';box.hidden=false;}finally{button.disabled=false;}});box.append(button);});
 }catch(e){if(e.name!=='AbortError'){box.textContent='Unable to search. Please try again.';box.hidden=false;}}},200);});
 input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();box.querySelector('button')?.focus();}if(e.key==='Escape'){box.hidden=true;e.stopPropagation();}});
};
