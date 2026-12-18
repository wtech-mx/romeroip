(() => {
    'use strict';
    const dialog = document.getElementById('new-owner-drawer');
    if (!dialog) return;
    const form = dialog.querySelector('form'), addresses = form.querySelector('[data-drawer-addresses]');
    const birth = form.elements.date_of_birth, displayBirth = document.getElementById('drawer-date_of_birth');
    let editingId = null;
    let baseline = '', opener, closing = false, busy = false, previousOverflow = '';
    const snapshot = () => JSON.stringify([...new FormData(form)]) + displayBirth.value;
    function syncType() {
        const individual = form.elements.owner_type.value === 'Individual';
        form.querySelectorAll('.individual,.company').forEach(field => {
            const hidden = field.classList.contains('individual') ? !individual : individual;
            field.hidden = hidden;
            field.querySelectorAll('input,select').forEach(input => { input.disabled = hidden; });
        });
        const name = form.querySelector('[data-field="company_name"]');
        name.querySelector('label').textContent = individual ? 'Full Name' : 'Company Name';
        name.querySelector('input').placeholder = individual ? 'Full name' : 'Company name';
    }
    function addAddress(data = {}) {
        addresses.append(document.getElementById('drawer-address-template').content.cloneNode(true));
        const row=addresses.lastElementChild; row.querySelector('[name="address[]"]').value=data.address||'';row.querySelector('[name="commercial_address[]"]').value=data.commercial_address||'';row.querySelector('[name="address_ids[]"]').value=data.id||'';
    }
    form.elements.company_name.addEventListener('input',()=>{dialog.querySelector('h2').textContent=form.elements.company_name.value.trim()||'New Owner';});
    window.KeptPartySearch(form, async id => {
        if(snapshot()!==baseline&&!confirm('Discard unsaved Owner changes?')) return;
        const response=await fetch(form.dataset.dataBase+'/'+id,{headers:{Accept:'application/json'}});if(!response.ok) throw new Error('Unable to load Owner.');
        const data=await response.json(); reset();editingId=data.owner.id;
        Object.entries(data.owner).forEach(([key,value])=>{const e=form.elements[key];if(e&&e.type!=='file'){if(e.tagName==='SELECT'&&value&&!Array.from(e.options).some(o=>o.value===String(value)))e.add(new Option(value,value));e.value=value??'';}});
        displayBirth.value=birth.value?birth.value.split('-').reverse().join('/'):''; syncType();
        addresses.replaceChildren();(data.addresses.length?data.addresses:[{}]).forEach(addAddress);
        dialog.querySelector('h2').textContent=data.owner.company_name||'New Owner'; baseline=snapshot();
    });
    function reset() {
        form.reset(); displayBirth.setCustomValidity(''); editingId=null; form.querySelectorAll('[name="removed_address_ids[]"]').forEach(e=>e.remove()); dialog.querySelector('h2').textContent='New Owner'; form.querySelector('[data-party-matches]').hidden=true; addresses.replaceChildren(); addAddress(); syncType();
        form.querySelectorAll('[data-error-for]').forEach(node => { node.textContent = ''; });
        form.querySelector('[data-owner-error]').hidden = true;
        baseline = snapshot();
    }
    function close(force = false) {
        if (busy || closing || (!force && snapshot() !== baseline && !window.confirm('Discard unsaved Owner changes?'))) return;
        closing = true; dialog.classList.remove('is-open');
        setTimeout(() => { dialog.close(); document.body.style.overflow = previousOverflow; closing = false; opener?.focus({ preventScroll: true }); }, matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 230);
    }
    document.addEventListener('click', event => {
        const trigger = event.target.closest('[data-new-owner]');
        if (!trigger) return;
        event.preventDefault(); opener = trigger.closest('.dropdown')?.querySelector('[data-bs-toggle="dropdown"]') || trigger; reset();
        previousOverflow = document.body.style.overflow; document.body.style.overflow = 'hidden';
        dialog.showModal(); requestAnimationFrame(() => dialog.classList.add('is-open'));
        form.querySelector('[name="company_name"]').focus({ preventScroll: true });
    });
    dialog.addEventListener('cancel', event => { event.preventDefault(); close(); });
    form.querySelectorAll('[data-close-owner]').forEach(button => button.addEventListener('click', () => close()));
    form.querySelector('[data-add-owner-address]').addEventListener('click', () => { addAddress(); addresses.lastElementChild.querySelector('textarea').focus(); });
    addresses.addEventListener('click', event => { const button = event.target.closest('[data-remove-owner-address]'); if (button && button.closest('.drawer-address') !== addresses.firstElementChild) {
        const row=button.closest('.drawer-address'),id=row.querySelector('[name="address_ids[]"]').value;
        if(id&&!confirm('Remove this additional address? Historical records will be preserved.'))return;
        if(id){const input=document.createElement('input');input.type='hidden';input.name='removed_address_ids[]';input.value=id;form.append(input);}row.remove();
    } });
    form.querySelectorAll('[name="owner_type"]').forEach(radio => radio.addEventListener('change', syncType));
    birth.addEventListener('change', () => { displayBirth.value = birth.value ? birth.value.split('-').reverse().join('/') : ''; displayBirth.setCustomValidity(''); });
    displayBirth.addEventListener('input', () => {
        displayBirth.setCustomValidity('');
        const match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(displayBirth.value);
        birth.value = match ? `${match[3]}-${match[2]}-${match[1]}` : '';
        if (displayBirth.value && !birth.value) displayBirth.setCustomValidity('Enter a valid date as DD/MM/YYYY.');
    });
    window.addEventListener('beforeunload', event => { if (dialog.open && snapshot() !== baseline) { event.preventDefault(); event.returnValue = ''; } });
    form.addEventListener('submit', async event => {
        event.preventDefault(); event.stopPropagation();
        if (busy || !form.reportValidity()) return;
        busy = true; const save = form.querySelector('[type="submit"]'); save.disabled = true; save.textContent = 'Saving...';
        const error = form.querySelector('[data-owner-error]'); error.hidden = true;
        form.querySelectorAll('[data-error-for]').forEach(node => { node.textContent = ''; });
        try {
            const payload=new FormData(form);if(editingId)payload.set('_method','PATCH');
            const response = await fetch(editingId?form.dataset.updateBase+'/'+editingId:form.action, { method: 'POST', body: payload, headers: { Accept: 'application/json' } });
            const data = await response.json();
            if (!response.ok) {
                Object.entries(data.errors || {}).forEach(([key, messages]) => { const target = form.querySelector(`[data-error-for="${key}"]`); if (target) target.textContent = messages.join(' '); });
                throw new Error(data.errors ? Object.values(data.errors).flat().join(' ') : 'Unable to save Owner. Please try again.');
            }
            const owner = document.getElementById('id_holder');
            if (owner && owner.closest('#trademarkForm, #trademarkEditForm')) {
                if (owner.tagName === 'SELECT') { owner.add(new Option(data.owner.company_name, data.owner.id, true, true)); }
                else { owner.value = data.owner.id; const name = document.getElementById('holder_search'); if (name) { name.value = data.owner.company_name; name.dispatchEvent(new Event('trademark:selection', { bubbles: true })); } }
                if (window.jQuery) window.jQuery(owner).trigger('change.select2');
                owner.dispatchEvent(new Event('input', { bubbles: true }));
                // Populate this new Owner's saved addresses without asynchronous handlers overwriting them.
                ['address_holder', 'industrial_address'].forEach(id => {
                    const select = document.getElementById(id), first = data.addresses[0];
                    if (!select || !first) return;
                    const value = id === 'address_holder' ? String(first.id) : first.commercial_address || '';
                    const options = data.addresses.map(address => new Option(id === 'address_holder' ? address.address || '\u2014' : address.commercial_address || '\u2014', id === 'address_holder' ? String(address.id) : address.commercial_address || ''));
                    select.replaceChildren(new Option('Select', ''), ...options); select.value = value;
                    if (window.jQuery) window.jQuery(select).trigger('change');
                });
            }
            window.dispatchEvent(new CustomEvent('owner:created', { detail: data }));
            const directory = document.querySelector('[data-owner-directory]');
            if (directory && !editingId) {
                const row = document.createElement('tr'); row.className = 'text-center';
                [data.owner.id, data.owner.company_name, data.owner.country || '', data.owner.notas || ''].forEach(value => { const cell = row.insertCell(); cell.textContent = value; });
                const link = document.createElement('a'); link.className = 'dropdown-item'; link.textContent = 'Edit'; link.href = directory.dataset.editBase + '/' + data.owner.id; row.insertCell().append(link);
                if (window.jQuery?.fn.dataTable?.isDataTable(directory)) window.jQuery(directory).DataTable().row.add(row).draw(false); else directory.tBodies[0].append(row);
            }
            busy = false; baseline = snapshot(); close(true);
        } catch (exception) { error.textContent = exception.message; error.hidden = false; error.scrollIntoView({ block: 'nearest' }); }
        finally { busy = false; save.disabled = false; save.textContent = 'Save'; }
    });
    reset();
})();
