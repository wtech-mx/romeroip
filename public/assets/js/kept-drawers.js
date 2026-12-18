(() => {
 const state=new WeakMap();
 window.KeptDrawer={
  open(dialog){if(!dialog||dialog.open)return; state.set(dialog,{overflow:document.body.style.overflow,opener:document.activeElement?.closest('.dropdown')?.querySelector('[data-bs-toggle="dropdown"]')||document.activeElement}); document.body.style.overflow='hidden'; dialog.showModal();requestAnimationFrame(()=>dialog.classList.add('is-open'));},
  close(dialog){if(!dialog?.open)return;dialog.classList.remove('is-open');setTimeout(()=>{dialog.close();const s=state.get(dialog);document.body.style.overflow=s?.overflow||'';s?.opener?.focus({preventScroll:true});},matchMedia('(prefers-reduced-motion:reduce)').matches?0:230);}
 };
})();
