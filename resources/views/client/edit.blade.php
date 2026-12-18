@extends('layouts.app')
@section('template_title', 'Edit Client')
@section('content')
<div class="owner-page client-page"><form class="client-form" id="client-full-form" method="post" action="{{ route('update.clients', $client->id) }}">@csrf
@method('PATCH')
<header class="owner-heading"><h1>Edit Client</h1><div><a href="{{ route('index.clients') }}" class="tm-btn">Back</a><button type="submit" class="tm-btn">Save</button></div></header>
@if($errors->any())<div role="alert">{{ $errors->first() }}</div>@endif
@include('client._form',['compact'=>false,'prefix'=>'client-full'])
</form></div>
@endsection
