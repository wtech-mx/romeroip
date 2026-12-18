@extends('layouts.app')
@section('page_actuality')
{{ __('messages.client') }}
@endsection

@section('content')

@include('client.search')

<div class="container-fluid mt-0">
    <div class="row">
        <div class="col-sm-12">
            <div id="client-results">
                @include('client._results')
            </div>
        </div>
    </div>
</div>
@endsection

@section('js_custom')
<script>
$(function(){const form=document.getElementById('client-search-form'),drawer=document.getElementById('client-filters-drawer'),results=document.getElementById('client-results');let committed=$(form).serializeArray();
 const restore=()=>committed.forEach(({name,value})=>{form.elements[name].value=value;});
 document.querySelector('[data-search-filters]').addEventListener('click',()=>{restore();KeptDrawer.open(drawer);});
 drawer.addEventListener('cancel',e=>{e.preventDefault();restore();KeptDrawer.close(drawer);});
 drawer.querySelector('[data-client-filters-close]').addEventListener('click',()=>{restore();KeptDrawer.close(drawer);});
 drawer.querySelector('[data-client-filters-clear]').addEventListener('click',()=>{form.querySelectorAll('input').forEach(e=>e.value='');});
 function load(url,data,apply=false){$(results).css('opacity','.55');return $.ajax({url,data,headers:{'X-Requested-With':'XMLHttpRequest'}}).done(html=>{$(results).html(html);if(apply){committed=$(form).serializeArray();KeptDrawer.close(drawer);}}).fail(()=>{let error=form.querySelector('[role=alert]');if(!error){error=document.createElement('p');error.setAttribute('role','alert');form.querySelector('.owner-drawer-body').append(error);}error.textContent='Unable to search. Please try again.';}).always(()=>$(results).css('opacity','1'));}
 form.addEventListener('submit',e=>{e.preventDefault();load(form.action,$(form).serialize(),true);});
 $(results).on('click','.pagination a',function(e){e.preventDefault();load(this.href,{});});
 window.addEventListener('client:saved',()=>load(form.action,$.param(committed)));
});
</script>
@endsection
