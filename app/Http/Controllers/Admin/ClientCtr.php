<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;

class ClientCtr extends Controller
{
    public function index()
        {
            if (!session()->has('user_id')) {
                return redirect('/admin/login')->with('error', 'Please log in first.');
            }

            $clients = Client::orderBy('id', 'DESC')->get();        
            return view('admin.client', compact('clients'));
        }   
        
    public function add()
        {
            $client = Client::where('status', 1)->orderBy('id', 'DESC')->get();  
            return view('admin.add_client', compact('client'));
        } 

    public function insert(Request $request)
        {   
            $request->validate([
                'name' => 'required',
                'mobile' => 'required|digits:10|unique:clients,mobile',
                'email' => 'required|email|unique:clients,email',               
            ], [
                'mobile.unique' => 'The mobile number is already registered.',
                'email.unique' => 'The email address is already registered.',                
            ]);   
            
            $client = new Client();         

            $client->name = $request->input('name');
            $client->address = $request->input('address');
            $client->city = $request->input('city');
            $client->state = $request->input('state');
            $client->person_name = $request->input('person_name');
            $client->mobile = $request->input('mobile');
            $client->email = $request->input('email');       
            $client->service_tax = $request->input('service_tax');       
            $client->password = Hash::make($request->input('password'));    
            $client->permissions = json_encode($request->input('permissions'));   
            
            if ($request->hasFile('logo')) {
                $imageFile = $request->file('logo');
                $imageName = time() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/logo'); 
                $imageFile->move($imagePath, $imageName);             
                $client->logo = $imageName;         
            }
            // Handle Incorporation Certificate
            if ($request->hasFile('incorporation_certificate')) {
                $imageFile = $request->file('incorporation_certificate');
                $imageName = 'incorporation_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate'); 
                $imageFile->move($imagePath, $imageName);             
                $client->incorporation_certificate = $imageName;
            }
            // Handle GST Certificate
            if ($request->hasFile('gst_certificate')) {
                $imageFile = $request->file('gst_certificate');
                $imageName = 'gst_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate'); 
                $imageFile->move($imagePath, $imageName);             
                $client->gst_certificate = $imageName;
            }
            // Handle PAN Certificate
            if ($request->hasFile('pan_certificate')) {
                $imageFile = $request->file('pan_certificate');
                $imageName = 'pan_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate'); 
                $imageFile->move($imagePath, $imageName);             
                $client->pan_certificate = $imageName;
            } 

            $client->save(); 
            return response()->json(['status' => 'success','redirect_url' => route('clients') ]);
        }        

    public function edit(Request $request, $id)
        {            
            $client = Client::find($id);    
            $client->permissions = json_decode($client->permissions, true);                  
            return view('admin.edit_client', compact('client'));
        }

    public function update(Request $request, $id)
        {     
            $client = Client::find($id);      
            
            if (!$client) {
                return redirect('/client')->with('error', 'client not found.');
            }

            if ($request->hasFile('logo')) {                
                if (!empty($client->logo)) {
                    $oldImage = public_path('uploads/logo/' . $client->logo);
                    if (file_exists($oldImage) && is_file($oldImage)) {
                        unlink($oldImage);
                    }
                }                
                $image      = $request->file('logo');
                $imageName  = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('uploads/logo'), $imageName);
                $client->logo = $imageName;
            }
            // Handle Incorporation Certificate
            if ($request->hasFile('incorporation_certificate')) {
                $imageFile = $request->file('incorporation_certificate');
                $imageName = 'incorporation_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate');        
                // Remove old file if exists
                if ($client->incorporation_certificate && file_exists($imagePath . '/' . $client->incorporation_certificate)) {
                    unlink($imagePath . '/' . $client->incorporation_certificate);
                }        
                $imageFile->move($imagePath, $imageName);
                $client->incorporation_certificate = $imageName;
            }        
            // Handle GST Certificate
            if ($request->hasFile('gst_certificate')) {
                $imageFile = $request->file('gst_certificate');
                $imageName = 'gst_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate');        
                // Remove old file if exists
                if ($client->gst_certificate && file_exists($imagePath . '/' . $client->gst_certificate)) {
                    unlink($imagePath . '/' . $client->gst_certificate);
                }        
                $imageFile->move($imagePath, $imageName);
                $client->gst_certificate = $imageName;
            }        
            // Handle PAN Certificate
            if ($request->hasFile('pan_certificate')) {
                $imageFile = $request->file('pan_certificate');
                $imageName = 'pan_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imagePath = public_path('uploads/certificate');        
                // Remove old file if exists
                if ($client->pan_certificate && file_exists($imagePath . '/' . $client->pan_certificate)) {
                    unlink($imagePath . '/' . $client->pan_certificate);
                }        
                $imageFile->move($imagePath, $imageName);
                $client->pan_certificate = $imageName;
            }            

            $client->name = $request->input('name');
            $client->address = $request->input('address');
            $client->city = $request->input('city');
            $client->state = $request->input('state');
            $client->person_name = $request->input('person_name');
            $client->mobile = $request->input('mobile');
            $client->email = $request->input('email');
            $client->service_tax = $request->input('service_tax'); 
            $client->permissions = json_encode($request->input('permissions'));       
            if ($request->filled('password')) {
                $client->password = Hash::make($request->input('password'));
            }                      
            $client->save();
            return redirect('/admin/client')->with('success', 'client updated successfully.');
        }

    public function delete(Request $request, $id)
        {
            $client = Client::find($id);       
            
            if (!$client) {
                return response()->json(['error' => 'client not found.'], 404);
            }    
            $client->delete();               
            return response()->json(['success' => 'client deleted successfully.']);
        }

    public function changeStatus(Request $request)
        {
            $id = $request->input('id');
            $status = $request->input('status');
            Client::where('id', $id)->update(['status' => $status]);
            return response()->json(['success' => true, 'message' => 'Status changed successfully']);
        }        
    
}