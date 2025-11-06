<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class CategoryCtr extends Controller
{
    public function index()
        {
            if (!session()->has('user_id')) {
                return redirect('/admin/login')->with('error', 'Please log in first.');
            }
            
            $userType = session('user_type');
            $userId = session('user_id');

            if ($userType === 'client' || $userType === 'admin-as-client') {                
                $categorys = Category::where('client_id', $userId)->orderBy('id', 'DESC')->get();
            } else {                
                $categorys = Category::orderBy('id', 'DESC')->get();
            }            
            return view('admin.category', compact('categorys'));
        }   
        
    public function add()
        {
            return view('admin.add_category');
        } 

    public function insert(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:categories,name',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $category = new Category();
            $category->name = $request->input('name');  
            $category->gst = $request->input('gst');             
            $userType = session('user_type');
            $userId = session('user_id');

            if ($userType === 'client' || $userType === 'admin-as-client') {
                $category->client_id = $userId;
            }
            $category->save();            
            return redirect('/admin/category')->with('success', 'Category added successfully.');
        }        

    public function edit(Request $request, $id)
        {
            $category = Category::find($id);            
            return view('admin.edit_category', compact('category'));
        }

    public function update(Request $request, $id)
        {     
            $category = Category::find($id);      
            
            if (!$category) {
                return redirect('/category')->with('error', 'category not found.');
            }     
            
            $category->name = $request->input('name');
            $category->gst = $request->input('gst');                      
            $category->save();
            return redirect('/admin/category')->with('success', 'category updated successfully.');
        }

    public function delete(Request $request, $id)
        {
            $category = Category::find($id);       
            
            if (!$category) {
                return response()->json(['error' => 'category not found.'], 404);
            }    
            $category->delete();               
            return response()->json(['success' => 'category deleted successfully.']);
        }

    public function changeStatus(Request $request)
        {
            $id = $request->input('id');
            $status = $request->input('status');

            Category::where('id', $id)->update(['status' => $status]);
            return response()->json(['success' => true, 'message' => 'Status changed successfully']);
        }         
    
}