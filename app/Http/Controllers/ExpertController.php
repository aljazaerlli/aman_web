<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExpertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experts = Expert::get();
        return view('admin.Expert.index', compact('experts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Expert.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // $rules = [
//     'name' => 'required|string|max:255',
//     'email' => 'required|email|unique:experts,email',
//     'password' => 'required|min:6',
//     'years_of_experience' => 'required|integer',
//     'education' => 'required|string',
//     'rate' => 'required|numeric',
//     'specialization' => 'required|string',
//     'speaks' => 'required|string',
//     'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
// ];
    
        // Validate the request
        $this->validateExpert($request);
    
        // Handle file upload
        if ($request->hasFile('image')) {
            // Generate a unique filename
            $originalName = $request->file('image')->getClientOriginalName();
            $extension = $request->file('image')->getClientOriginalExtension();
            $imageName = hash('sha256', time() . $originalName) . '.' . $extension;
        
            // Move the file to the public/expimages directory with the custom filename
            $request->file('image')->move(public_path('expimages'), $imageName);
        
            // Save the image path with the custom filename in the database
            $imagePath = 'expimages/' . $imageName;
        } else {
            // Set a default image path or handle the case where no image is uploaded
            $imagePath = 'expimages/default.jpg';
        }
        // Create a new expert using the Expert model
        $expert = new Expert([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
            'years_of_experience' => $request->input('years_of_experience'),
            'education' => $request->input('education'),
            'rate' => $request->input('rate'),
            'specialization' => explode(',', $request->input('specialization')),
            'speaks' => $request->input('speaks'),
            'image' => $imagePath, // Store the path to the uploaded image
        ]);
    
        // Save the expert to the 'experts' table
        $expert->save();
    
        // Redirect back with a success message
        return redirect()->back()->with('message', 'Expert added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $experts = Expert::find($id);
        return view('admin.Expert.delete', compact('experts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $experts = Expert::find($id);
        return view('admin.Expert.edit', compact('experts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validateUpdate($request, $id);

        // Find the expert by ID
        $expert = Expert::find($id);
    
        // Handle image upload
        $imageName = $this->handleImageUpload($request, $expert->image);
    
        // Handle password update
        $expertPassword = $this->handlePasswordUpdate($request, $expert->password);
    
        // Update the expert data with the new values
        $expert->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $expertPassword,
            'years_of_experience' => $request->input('years_of_experience'),
            'education' => $request->input('education'),
            'rate' => $request->input('rate'),
            'specialization' => explode(',', $request->input('specialization')),
            'speaks' => $request->input('speaks'),
            'image' => $imageName,
        ]);

        return redirect()->route('Expert.index')->with('message', 'Expert updated successfully');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            abort(401);
    }
    private function validateExpert(Request $request)
    {
        return $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:experts|max:255',
            'password' => 'required|string|min:8',
            'specialization' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'speaks' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'years_of_experience' => 'required|integer|min:0',
            
        ]);
    }
    public function validateUpdate($request,$id)
    {
        return $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:60|unique:experts,email,'.$id,
            'specialization' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'speaks' => 'required|string|max:255',
            'image' => 'mimes:jpeg,png,jpg,gif|max:2048',
            'years_of_experience' => 'required|integer|min:0',
            
        ]);
    }

    protected function handleImageUpload(Request $request, $existingImage)
{
    if ($request->hasFile('image')) {
        $originalName = $request->file('image')->getClientOriginalName();
        $extension = $request->file('image')->getClientOriginalExtension();
        $imageName = hash('sha256', time() . $originalName) . '.' . $extension;

        $request->file('image')->move(public_path('expimages'), $imageName);

        return $imageName;
    }

    return $existingImage;
}

protected function handlePasswordUpdate(Request $request, $existingPassword)
{
    $newPassword = $request->input('password');
    
    return $newPassword ? bcrypt($newPassword) : $existingPassword;
}

public function TotalExpert()
    {
        // Get the total number of experts
        $totalExperts = Expert::where('role', 'expert')->count();

        // Pass the total number of experts to your view
        return view('dashboard', compact('totalExperts'));
    }
}


