<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    public function index(){
        $user = Auth::user(); 
        $contacts = Contact::where('added_by',$user->id)->where('merge_status',0)->orderBy('id','DESC')->get();
        return view('contacts.index',compact('contacts'));
    }

    public function filterContact(Request $request){
        $user = Auth::user(); 
        $contacts = Contact::where('added_by',$user->id)->where('merge_status',0);
        if ($request->name) {
            $contacts->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->email) {
            $contacts->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->gender) {
            $contacts->where('gender', $request->gender);
        }

         return DataTables::of($contacts)
        ->addIndexColumn()

        ->addColumn('checkbox', function ($row) {
            return '<input type="checkbox" class="checked_contacts" value="'.$row->id.'">';
        })

        ->editColumn('created_at', function ($row) {
            return $row->created_at->format('d-m-Y H:i:s');
        })

        ->addColumn('action', function ($row) {
            return '
                <a href="'.route('contacts.edit',$row->id).'">
                    <i class="fa fa-pencil"></i>
                </a>
                &nbsp;&nbsp;
                <a href="javascript:void(0)" onclick="del_contact('.$row->id.')">
                    <i class="fa fa-trash"></i>
                </a>
            ';
        })

        ->rawColumns(['checkbox','action'])
        ->make(true);
    }
    
    public function create(){
        return view('contacts.create');
    }

    public function store(Request $request){
       //dd($request->all()); die;
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'gender' => 'required', 
        ]);

        $profile_img = $doc_name = '';
        $upload_path = 'assets/images/contacts';
        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0777, true);
        }
        if ($request->hasFile('profile_img')) {
            $file = $request->file('profile_img'); 
            $format = $file->getClientOriginalExtension(); 
            $fileName = time() . rand(1, 999999) . '.' . $format;   //generate file name
            $file->move($upload_path, $fileName);
            $profile_img = $fileName;
        }else if($request->old_profile_img){
            $profile_img = $request->old_profile_img;
        }

        if ($request->hasFile('additional_doc')) {
            $file = $request->file('additional_doc'); 
            $format = $file->getClientOriginalExtension(); 
            $fileName = time() . rand(1, 999999) . '.' . $format;   //generate file name
            $file->move($upload_path, $fileName);
            $doc_name = $fileName;
        } else if($request->old_additional_doc){
            $doc_name = $request->old_additional_doc;
        }

        $custom_value_arr = array();
        $additional_field_name = $request->additional_field_name;
        $additional_field_value = $request->additional_field_value;
        foreach($additional_field_name as $key=>$value){
            $custom_value_arr[$value] = $additional_field_value[$key];
        }  
        $user = Auth::user(); 
        if($request->contact_id){
            $contact = Contact::where('id',$request->contact_id)->update([
                'name'=>$request->name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'gender'=>$request->gender,
                'profile_img'=>$profile_img,
                'additional_doc'=>$doc_name, 
                'additional_field_value'=>json_encode($custom_value_arr),
                'added_by'=>$user->id,
            ]);
        }else{
            $contact = Contact::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'gender'=>$request->gender,
                'profile_img'=>$profile_img,
                'additional_doc'=>$doc_name, 
                'additional_field_value'=>json_encode($custom_value_arr),
                'added_by'=>$user->id,
            ]);
        }
        return response()->json([ 'success' => true,  ]);  
    }
    
    public function edit($id){  
        $contact = Contact::where('id',$id)->first();
        return view('contacts.edit',compact('contact'));
    }

    public function delete(Request $request){   
        $id = $request->id;
        $contact_merge = Contact::where('merge_to',$id)->delete();
        $contact = Contact::where('id',$id)->delete();
        return response()->json([ 'success' => true,  ]); 
    }

    public function mergeContact(Request $request){ #function to merge contacts
        //dd($request->all());
        $master_id = $request->master_id;
        $merge_contact_ids = $request->secondary_ids;
        $master_contact = Contact::where('id',$master_id)->first(); 
        $additional_field_value = json_decode($master_contact->additional_field_value,true);
        $secondary_email_arr = $secondary_phone_arr = array();
        for($i=0;$i<count($merge_contact_ids);$i++){
            $merge_contact = Contact::where('id',$merge_contact_ids[$i])->first();
            if($merge_contact->email != $master_contact->email && !in_array($merge_contact->email,$secondary_email_arr)){
                array_push($secondary_email_arr,$merge_contact->email);
            }
            if($merge_contact->phone != $master_contact->phone && !in_array($merge_contact->phone,$secondary_phone_arr)){
                array_push($secondary_phone_arr,$merge_contact->phone);
            }
 
            $merge_additional_field_value = json_decode($merge_contact->additional_field_value,true);
            foreach($merge_additional_field_value as $key=>$value){
                 // If master does not have this field
                if (!isset($additional_field_value[$key])) {
                    $additional_field_value[$key] = $value;
                }
                // If master has same value → skip
                elseif ($additional_field_value[$key] === $value) {
                    continue;
                }
                // If master has different value
                else {
                    // Convert string to array if needed
                    if (!is_array($additional_field_value[$key])) {
                        $additional_field_value[$key] = [
                            $additional_field_value[$key]
                        ];
                    }

                    // Avoid duplicates
                    if (!in_array($value, $additional_field_value[$key])) {
                        $additional_field_value[$key][] = $value;
                    }
                }
            } 

            Contact::where('id',$merge_contact_ids[$i])->update([   
                'merge_status'=> 1,
                'merge_to'=> $master_id, 
            ]);
        } 
 
        foreach ($additional_field_value as $key => $value) { 
            // If field has multiple values
            if (is_array($value)) {
                $additional_field_value[$key] = array_values(array_unique($value));
            }
        }
        $contact = Contact::where('id',$master_id)->update([   
            'secondary_email'=>json_encode($secondary_email_arr),
            'secondary_phone'=>json_encode($secondary_phone_arr),
            'additional_field_value'=>json_encode($additional_field_value), 
        ]);
        return response()->json([ 'success' => true,  ]); 
    }
}
