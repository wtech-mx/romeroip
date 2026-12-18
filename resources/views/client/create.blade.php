@extends('layouts.app')
@section('template_title', 'New Client')
@section('content')
<div class="owner-page client-page"><form class="client-form" id="client-full-form" method="post" action="{{ route('store.clients') }}">@csrf

<header class="owner-heading"><h1>New Client</h1><div><a href="{{ route('index.clients') }}" class="tm-btn">Back</a><button type="submit" class="tm-btn">Save</button></div></header>
@if($errors->any())<div role="alert">{{ $errors->first() }}</div>@endif
@include('client._form',['compact'=>false,'prefix'=>'client-full'])
</form></div>
@endsection
