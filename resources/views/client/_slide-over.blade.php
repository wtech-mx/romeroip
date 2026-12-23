<dialog id="new-client-drawer" class="owner-drawer client-drawer" aria-labelledby="new-client-title">
<form class="client-form" id="new-client-form" action="{{ route('store.clients') }}" method="post" data-client-drawer data-lookup-url="{{ route('clients.lookup') }}" data-data-base="{{ url('/clients/data') }}" data-update-base="{{ url('/clients/update') }}">@csrf
<header><h2 id="new-client-title">New Client</h2><button type="button" data-close-client aria-label="Close New Client"><span aria-hidden="true">&times;</span></button></header>
<div class="owner-drawer-body">@include('client._form',['compact'=>true,'prefix'=>'client-drawer','client'=>null,'phones'=>collect(),'addresses'=>collect(),'contacts'=>collect()])</div>
<footer><button type="button" data-close-client>Cancel</button><button type="submit">Save</button></footer>
</form></dialog>