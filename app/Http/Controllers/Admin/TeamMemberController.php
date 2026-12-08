<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $team = TeamMember::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.team.index', compact('team', 'search'));
    }

    public function create()
    {
        return view('admin.team.form', ['member' => new TeamMember()]);
    }

    public function store(TeamMemberRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['photo'] = $this->storeImage($request, 'photo', 'team');

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member created successfully.');
    }

    public function show(TeamMember $teamMember)
    {
        return view('admin.crud.show', [
            'title' => $teamMember->name,
            'resource' => 'team',
            'model' => $teamMember,
            'image' => $teamMember->photo_url,
            'fields' => [
                'Position' => $teamMember->position,
                'Email' => $teamMember->email,
                'Skills' => implode(', ', $teamMember->skills_list),
                'LinkedIn' => $teamMember->linkedin,
                'Status' => $teamMember->status ? 'Active' : 'Inactive',
                'Biography' => $teamMember->biography,
                'Created' => optional($teamMember->created_at)->format('M j, Y H:i'),
                'Updated' => optional($teamMember->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team.form', ['member' => $teamMember]);
    }

    public function update(TeamMemberRequest $request, TeamMember $teamMember)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['photo'] = $this->storeImage($request, 'photo', 'team', $teamMember->photo);

        $teamMember->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $this->deleteImage($teamMember->photo);
        $teamMember->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }
}
