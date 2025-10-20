<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentModel::with('user', 'students');

        // Search by parent name, email or phone
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
            });
        }

        $parents = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('backend.parents.index', compact('parents'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        return view('backend.parents.create', compact('students'));
    }

   public function store(Request $request)
    {
        // ✅ Validate incoming data
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:6',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
            'gender'       => 'nullable|string',
            'dob'          => 'nullable|date',
            'occupation'   => 'nullable|string|max:255',
            'national_id'  => 'nullable|string|max:50|unique:parents,national_id,',
            'profile_image'=> 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'students'     => 'array',
        ]);

        // ✅ Handle profile image upload
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('parent_images', 'public');
        }

        // ✅ Create user account
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $validated['phone'] ?? null,
            'address'  => $validated['address'] ?? null,
            'gender'   => $validated['gender'] ?? null,
            'dob'      => $validated['dob'] ?? null,
        ]);
        $user->assignRole('parent');

        // ✅ Create parent profile
        $parent = ParentModel::create([
            'user_id'       => $user->id,
            'occupation'    => $validated['occupation'] ?? null,
            'national_id'   => $validated['national_id'] ?? null,
            'profile_image' => $profileImagePath,
        ]);

        // ✅ Attach assigned children (students)
        if ($request->has('students')) {
            $parent->students()->sync($validated['students']);
        }

        // ✅ Redirect with success
        return redirect()->route('parents.index')->with('success', 'Parent added successfully!');
    }



    public function show($id)
    {
        $parent = ParentModel::with('user', 'students.user')->findOrFail($id);
        return view('backend.parents.show', compact('parent'));
    }

    public function edit($id)
    {
        $parent = ParentModel::with('user', 'students')->findOrFail($id);
        $students = Student::with('user')->get();
        return view('backend.parents.edit', compact('parent', 'students'));
    }

    public function update(Request $request, $id)
    {
        $parent = ParentModel::with('user')->findOrFail($id);

        // Validate
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|string',
            'dob' => 'nullable|date',
            'occupation' => 'nullable|string|max:255',
            'national_id' => 'nullable|string|max:50',
            'profile_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'students' => 'array',
        ]);

        // Update user info
        $parent->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'dob' => $validated['dob'] ?? null,
        ]);

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('parent_images', 'public');
            $parent->profile_image = $path;
        }

        // Other info update
        $parent->occupation = $validated['occupation'] ?? null;
        $parent->national_id = $validated['national_id'] ?? null;
        $parent->save();
        
          // ✅ Assign or remove children (students)
        if ($request->has('students')) {
            $parent->students()->sync($request->students);
        } else {
            $parent->students()->detach(); // if none selected
        }

        return redirect()->route('parents.index', $parent->id)
                        ->with('success', 'Parent updated successfully!');
    }


    public function destroy($id)
    {
        $parent = ParentModel::with('user')->findOrFail($id);
        $parent->students()->detach();
        $parent->user->delete();
        $parent->delete();

        return redirect()->route('parents.index')->with('success', 'Parent deleted successfully.');
    }
}
