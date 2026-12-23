<dialog class="owner-drawer" id="new-owner-drawer" aria-labelledby="new-owner-title">
<form data-lookup-url="{{ route('holder.lookup') }}" data-data-base="{{ url('/holder/data') }}" data-update-base="{{ url('/holder/update') }}" id="new-owner-form" action="{{ route('store.holder') }}" method="post">
@csrf
<header><h2 id="new-owner-title">New Owner</h2><button type="button" data-close-owner aria-label="Close New Owner"><span aria-hidden="true">&times;</span></button></header>
<div class="owner-drawer-body">
<div class="party-search"><label class="visually-hidden" for="drawer-owner-search">Search owner</label><input type="search" id="drawer-owner-search" placeholder="Search owner" autocomplete="off" data-party-search><div data-party-matches role="list" hidden></div></div><div role="alert" data-owner-error hidden></div>
<fieldset><legend>Owner Type</legend><label><input type="radio" name="owner_type" value="Company" checked> Company</label><label><input type="radio" name="owner_type" value="Individual"> Individual</label></fieldset>
<div class="owner-drawer-grid">
<div class="drawer-field full" data-field="company_name"><label for="drawer-company_name">Company Name</label><input id="drawer-company_name" name="company_name" type="text" placeholder="Company name" maxlength="255" required><small data-error-for="company_name"></small></div>
<div class="drawer-field individual" data-field="sex"><label for="drawer-sex">Sex</label><select id="drawer-sex" name="sex"><option value="">Select</option><option>Female</option><option>Male</option><option>Other</option></select><small data-error-for="sex"></small></div>
<div class="drawer-field " data-field="country"><label for="drawer-country">Country</label><select id="drawer-country" name="country">@include('shared.country-options', ['currentCountry' => '', 'offices' => false])</select><small data-error-for="country"></small></div>
<div class="drawer-field individual" data-field="place_of_birth"><label for="drawer-place_of_birth">Birth Place</label><input id="drawer-place_of_birth" name="place_of_birth" type="text" placeholder="Birth place" maxlength="255"><small data-error-for="place_of_birth"></small></div>
<div class="drawer-field individual" data-field="date_of_birth"><label for="drawer-date_of_birth">Birth Date</label><div class="drawer-birth"><input id="drawer-date_of_birth" placeholder="DD/MM/YYYY" inputmode="numeric" autocomplete="off" aria-label="Birth Date"><input type="date" name="date_of_birth" aria-label="Choose birth date"></div><small data-error-for="date_of_birth"></small></div>
<div class="drawer-field individual" data-field="curp"><label for="drawer-curp">CURP</label><input id="drawer-curp" name="curp" type="text" placeholder="CURP" maxlength="30"><small data-error-for="curp"></small></div>
<div class="drawer-field " data-field="rfc"><label for="drawer-rfc">Tax No.</label><input id="drawer-rfc" name="rfc" type="text" placeholder="Tax number" maxlength="30"><small data-error-for="rfc"></small></div>
<div class="drawer-field company full" data-field="contact_name"><label for="drawer-contact_name">Contact Name</label><input id="drawer-contact_name" name="contact_name" type="text" placeholder="Contact name" maxlength="255"><small data-error-for="contact_name"></small></div>
<div class="drawer-field " data-field="telephone"><label for="drawer-telephone">Telephone</label><input id="drawer-telephone" name="telephone" type="tel" placeholder="Telephone number" maxlength="60"><small data-error-for="telephone"></small></div>
<div class="drawer-field " data-field="telephone_secondary"><label for="drawer-telephone_secondary">Telephone</label><input id="drawer-telephone_secondary" name="telephone_secondary" type="tel" placeholder="Telephone number" maxlength="60"><small data-error-for="telephone_secondary"></small></div>
<div class="drawer-field " data-field="mobile"><label for="drawer-mobile">Mobile</label><input id="drawer-mobile" name="mobile" type="tel" placeholder="Mobile number" maxlength="60"><small data-error-for="mobile"></small></div>
<div class="drawer-field " data-field="email"><label for="drawer-email">Email</label><input id="drawer-email" name="email" type="email" placeholder="Email address" maxlength="255"><small data-error-for="email"></small></div>
</div>
<div data-drawer-addresses></div>
<button type="button" class="drawer-add" data-add-owner-address>+ Address</button>
</div>
<footer><button type="button" data-close-owner>Cancel</button><button type="submit">Save</button></footer>
</form>
</dialog>
<template id="drawer-address-template"><div class="drawer-address"><button type="button" data-remove-owner-address aria-label="Remove Address" title="Remove Address"><span aria-hidden="true">&times;</span></button><label>Address<textarea name="address[]" placeholder="Full address" rows="2"></textarea></label><label>Estab. Address<textarea name="commercial_address[]" placeholder="Full industrial or commercial address" rows="2"></textarea></label><input type="hidden" name="address_ids[]" value=""></div></template>
