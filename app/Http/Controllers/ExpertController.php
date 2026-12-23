<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreExpertRequest;
use App\Http\Requests\UpdateExpertRequest;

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
      // Use Form Request for validation
      if ($request instanceof StoreExpertRequest) {
          $data = $request->validated();
      } else {
          $data = $this->validateExpert($request);
      }
        // Persist using transaction
        DB::transaction(function () use ($data, $request) {
            // Handle image upload using Storage
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = hash('sha256', time() . $image->getClientOriginalName()) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('expimages', $filename, 'public');
            } else {
                $path = 'expimages/default.jpg';
            }

            $expertData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'years_of_experience' => $data['years_of_experience'],
                'education' => $data['education'],
                'rate' => $data['rate'],
                'about_me' => $request->input('about_me'),
                'specialization' => $data['specialization'],
                'speaks' => $data['speaks'],
                'image' => $path,
            ];

            Expert::create($expertData);
        });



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
        // Use Form Request when possible
        if ($request instanceof UpdateExpertRequest) {
            $data = $request->validated();
        } else {
            $data = $this->validateUpdate($request, $id);
        }

        $expert = Expert::findOrFail($id);

        DB::transaction(function () use ($data, $request, $expert) {
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = hash('sha256', time() . $image->getClientOriginalName()) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('expimages', $filename, 'public');
            } else {
                $path = $expert->getRawOriginal('image');
            }

            $expertPassword = $expert->password;
            if (!empty($data['password'])) {
                $expertPassword = Hash::make($data['password']);
            }

            $expert->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $expertPassword,
                'years_of_experience' => $data['years_of_experience'],
                'education' => $data['education'],
                'rate' => $data['rate'],
                'about_me' => $request->input('about_me'),
                'specialization' => $data['specialization'],
                'speaks' => $data['speaks'],
                'image' => $path,
            ]);
        });

        return redirect()->route('Expert.index')->with('message', 'Expert updated successfully');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(auth()->user()->id == $id){
            abort(401, 'Unauthorized action.');
       }
       $user = Expert::find($id);

       if ($user) {
           // Construct the correct image path
           $imagePath = public_path($user->getRawOriginal('image'));
   
           // Log the image path to debug
           \Log::info('Image path: ' . $imagePath);
   
           // Delete the user
           $userDelete = $user->delete();
   
           // Check if user deletion was successful
           if ($userDelete) {
               // Ensure the image path is not null and the file exists before attempting to delete
               if (!empty($user->getRawOriginal('image')) && file_exists($imagePath)) {
                   unlink($imagePath);
               } else {
                   \Log::warning('File does not exist: ' . $imagePath);
               }
           }
       }
   
       // Redirect back with a success message
       return redirect()->back()->with('message', 'Expert deleted successfully');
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


