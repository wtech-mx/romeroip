<?php

namespace App\Http\Controllers;

use App\Models\AddressContact;
use App\Models\Clients;
use App\Models\ContactClient;
use App\Models\PhoneContact;
use Illuminate\Http\Request;
use Session;
use DB;

/**
 * Class ClientController
 * @package App\Http\Controllers
 */
class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        return view('client.index');
    }

    public function advance(Request $request) {
        $clients = DB::table('clients')
            ->when($request->filled('company_name'), function ($query) use ($request) {
                $query->where('company_name', 'LIKE', '%' . trim($request->company_name) . '%');
            })
            ->when($request->filled('email'), function ($query) use ($request) {
                $query->where('email', 'LIKE', '%' . trim($request->email) . '%');
            })
            ->when($request->filled('vat_no'), function ($query) use ($request) {
                $query->where('vat_no', 'LIKE', '%' . trim($request->vat_no) . '%');
            })
            ->when($request->filled('country'), function ($query) use ($request) {
                $query->where('country', 'LIKE', '%' . trim($request->country) . '%');
            })
            ->orderBy('company_name')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('client._results', compact('clients'));
        }

        return view('client.index', compact('clients'));
     }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() { return view('client.create', ['client'=>null,'phones'=>collect(),'addresses'=>collect(),'contacts'=>collect()]); }
    public function lookup(Request $request) {
        $q=$request->validate(['q'=>'required|string|max:255'])['q'];
        return response()->json(Clients::where('company_name','like','%'.$q.'%')->orderBy('company_name')->limit(20)->get(['id','company_name','client_type']));
    }
    public function data($id) {
        return response()->json(['client'=>Clients::findOrFail($id),
            'phones'=>PhoneContact::where('id_clients',$id)->whereNull('removed_at')->orderBy('id')->get(),
            'addresses'=>AddressContact::where('id_clients',$id)->whereNull('removed_at')->orderBy('id')->get(),
            'contacts'=>ContactClient::where('id_client',$id)->whereNull('removed_at')->orderBy('id')->get()]);
    }
    public function edit($id) {
        $data=$this->data($id)->getData(true);
        return view('client.edit',['client'=>Clients::findOrFail($id),'phones'=>collect($data['phones']),'addresses'=>collect($data['addresses']),'contacts'=>collect($data['contacts'])]);
    }
    private function validated(Request $request): array {
        return $request->validate([
            'company_name'=>'required|string|max:255','client_type'=>'required|in:Company,Individual',
            'country'=>'nullable|string|max:255','vat_no'=>'nullable|string|max:255','web_page'=>'nullable|string|max:255','email'=>'nullable|email|max:255',
            'sex'=>'sometimes|nullable|in:Female,Male,Other','date_of_birth'=>'sometimes|nullable|date_format:Y-m-d|before_or_equal:today','place_of_birth'=>'sometimes|nullable|string|max:255','curp'=>'sometimes|nullable|string|max:30',
            'phones'=>'sometimes|array','phones.*.id'=>'nullable|integer|distinct','phones.*.phone'=>'nullable|string|max:60','phones.*.telephone_secondary'=>'nullable|string|max:60','phones.*.mobile'=>'nullable|string|max:60','phones.*.fax'=>'nullable|string|max:60',
            'addresses'=>'sometimes|array','addresses.*.id'=>'nullable|integer|distinct','addresses.*.address'=>'nullable|string','addresses.*.billing_address'=>'nullable|string',
            'contacts'=>'sometimes|array','contacts.*.id'=>'nullable|integer|distinct','contacts.*.name'=>'nullable|string|max:255','contacts.*.short_name'=>'nullable|string|max:255','contacts.*.position'=>'nullable|string|max:255','contacts.*.telephone'=>'nullable|string|max:60','contacts.*.mobile'=>'nullable|string|max:60','contacts.*.fax'=>'nullable|string|max:60','contacts.*.email'=>'nullable|email|max:255',
            'removed_phones'=>'sometimes|array','removed_phones.*'=>'integer|distinct', 'removed_addresses'=>'sometimes|array','removed_addresses.*'=>'integer|distinct','removed_contacts'=>'sometimes|array','removed_contacts.*'=>'integer|distinct',
        ]);
    }
    private function saveRows(Clients $client,array $data): void {
        foreach (['phones'=>[PhoneContact::class,'id_clients'],'addresses'=>[AddressContact::class,'id_clients'],'contacts'=>[ContactClient::class,'id_client']] as $kind=>[$model,$foreign]) {
            if($kind==='contacts'&&$client->client_type==='Individual')continue;
            foreach($data['removed_'.$kind]??[] as $id){
                $row=$model::where($foreign,$client->id)->findOrFail($id);
                $original=$model::where($foreign,$client->id)->orderBy('id')->value('id');
                if($kind==='addresses'&&(int)$id===(int)$original)throw \Illuminate\Validation\ValidationException::withMessages(['addresses'=>'The original address cannot be removed.']);
                if(in_array((int)$id,array_map('intval',array_column($data[$kind]??[],'id')),true))throw \Illuminate\Validation\ValidationException::withMessages([$kind=>'A row cannot be updated and removed together.']);
                $row->removed_at=now();$row->save();
            }
            foreach($data[$kind]??[] as $values){
                $id=$values['id']??null;unset($values['id']);
                if(!$id&&!collect($values)->contains(fn($v)=>$v!==null&&$v!==''))continue;
                $row=$id?$model::where($foreign,$client->id)->whereNull('removed_at')->findOrFail($id):new $model([$foreign=>$client->id]);
                $row->fill($values);$row->save();
            }
        }
    }
    private function persist(Request $request,?int $id=null) {
        $data=$this->validated($request);
        $client=DB::transaction(function()use($id,$data){
            $client=$id?Clients::findOrFail($id):new Clients;
            $client->fill(collect($data)->except(['phones','addresses','contacts','removed_phones','removed_addresses','removed_contacts'])->all());$client->save();$this->saveRows($client,$data);return $client;
        });
        if($request->expectsJson())return $this->data($client->id)->setStatusCode($id?200:201);
        return redirect()->route('index.clients')->with('success',$id?'Client updated successfully.':'Client created successfully.');
    }
    public function store(Request $request){return $this->persist($request);}
    public function update(Request $request,$id){return $this->persist($request,(int)$id);}
    public function destroy($id) {
        $contact_client = ContactClient::findOrFail($id)->delete();
        $phone_client = PhoneContact::findOrFail($id)->delete();
        $address_client = AddressContact::findOrFail($id)->delete();
        $client = Clients::findOrFail($id)->delete();
        Session::flash('delete', 'Client deleted');
        return redirect()->route('index.clients')->with('success', 'Client deleted successfully');
    }
}
