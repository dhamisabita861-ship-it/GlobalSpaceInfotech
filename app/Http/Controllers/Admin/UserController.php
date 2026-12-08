<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['is_admin'] = $request->boolean('is_admin');
        $data['password'] = Hash::make($data['password']);
        $data['avatar'] = $this->storeImage($request, 'avatar', 'avatars');

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('admin.crud.show', [
            'title' => $user->name,
            'resource' => 'users',
            'model' => $user,
            'image' => $user->avatar_url,
            'fields' => [
                'Email' => $user->email,
                'Role' => $user->is_admin ? 'Administrator' : 'Normal user',
                'Phone' => $user->phone,
                'Bio' => $user->bio,
                'Joined' => optional($user->created_at)->format('M j, Y H:i'),
                'Updated' => optional($user->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['is_admin'] = $user->id === auth()->id() ? true : $request->boolean('is_admin');
        $data['avatar'] = $this->storeImage($request, 'avatar', 'avatars', $user->avatar);

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $this->deleteImage($user->avatar);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
