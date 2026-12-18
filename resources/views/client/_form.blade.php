<div class="party-search" @if(!$compact) hidden @endif><label class="visually-hidden" for="{{ $prefix }}-search">Search client</label><input id="{{ $prefix }}-search" type="search" placeholder="Search client" data-party-search autocomplete="off"><div data-party-matches role="list" hidden></div></div>
<p data-client-error role="alert" hidden></p>
<fieldset class="kept-party-type"><legend>Client Type</legend>@foreach(['Company','Individual'] as $type)<label><input type="radio" name="client_type" value="{{ $type }}" @checked($type==='Company')> {{ $type }}</label>@endforeach</fieldset>
<section class="client-section"><h3>Client</h3><div class="party-fields">
<div class="full" data-client-field="company_name"><label for="{{ $prefix }}-company_name">Company Name</label><input id="{{ $prefix }}-company_name" name="company_name" type="text" placeholder="Company name" required maxlength="255"></div>
<div class="individual" data-client-field="sex"><label for="{{ $prefix }}-sex">Sex</label><select id="{{ $prefix }}-sex" name="sex"><option value="">Select</option>@foreach(['Female','Male','Other'] as $sex)<option>{{ $sex }}</option>@endforeach</select></div>
<div class="" data-client-field="country"><label for="{{ $prefix }}-country">Country</label><select id="{{ $prefix }}-country" name="country">@include('shared.country-options',['currentCountry'=>$client->country ?? '', 'offices'=>false])</select></div>
<div class="individual" data-client-field="place_of_birth"><label for="{{ $prefix }}-place_of_birth">Birth Place</label><input id="{{ $prefix }}-place_of_birth" name="place_of_birth" type="text" placeholder="Birth place"></div>
<div class="individual" data-client-field="date_of_birth"><label for="{{ $prefix }}-date_of_birth">Birth Date</label><div class="party-birth"><input id="{{ $prefix }}-date_of_birth" data-client-birth placeholder="DD/MM/YYYY" inputmode="numeric" autocomplete="off"><input type="date" name="date_of_birth" aria-label="Choose Birth Date" tabindex="-1"></div></div>
<div class="individual" data-client-field="curp"><label for="{{ $prefix }}-curp">CURP</label><input id="{{ $prefix }}-curp" name="curp" type="text" placeholder="CURP"></div>
<div class="" data-client-field="vat_no"><label for="{{ $prefix }}-vat_no">Tax No.</label><input id="{{ $prefix }}-vat_no" name="vat_no" type="text" placeholder="Tax number"></div>
<div class="" data-client-field="web_page"><label for="{{ $prefix }}-web_page">Website</label><input id="{{ $prefix }}-web_page" name="web_page" type="text" placeholder="Website"></div>
<div class="" data-client-field="email"><label for="{{ $prefix }}-email">Email</label><input id="{{ $prefix }}-email" name="email" type="email" placeholder="Email address"></div>
</div></section>
@foreach(['phones'=>'Phone','addresses'=>'Address','contacts'=>'Contact'] as $kind=>$title)
<section class="client-section" data-client-section="{{ $kind }}"><h3>{{ $title }}</h3><div data-client-rows="{{ $kind }}"></div><button type="button" class="drawer-add" data-client-add="{{ $kind }}">+ {{ $title }}</button></section>
@endforeach
@php
 $initialClient = $compact ? [] : ($client ? $client->getAttributes() : []);
 if(!$compact && old()) $initialClient = array_merge($initialClient, collect(old())->except(['_token','_method','phones','addresses','contacts'])->all());
 $clientInitial = ['client'=>$initialClient];
 foreach(['phones','addresses','contacts','removed_phones','removed_addresses','removed_contacts'] as $key) $clientInitial[$key]=$compact ? [] : old($key, ${$key} ?? []);
@endphp
<script type="application/json" data-client-initial>@json($clientInitial)</script>
