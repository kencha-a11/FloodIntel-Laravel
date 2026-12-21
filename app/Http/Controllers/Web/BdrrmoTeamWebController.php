<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BdrrmoTeamWebController extends Controller
{
    /**
     * Get the authenticated officer's assigned barangay.
     */
    private function officerBarangay(Request $request): string
    {
        $barangay = trim((string) $request->user()->barangay);

        abort_if($barangay === '', 403, 'Your BDRRMO account has no assigned barangay.');

        $validBarangay = Location::query()
            ->where('barangay', $barangay)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->where('is_active', true)
            ->exists();

        abort_unless($validBarangay, 403, 'Your assigned barangay is not an active location.');

        return $barangay;
    }

    /**
     * Only retrieve field reporters belonging to this officer's barangay.
     */
    private function findTeamMember(Request $request, User $user): User
    {
        $barangay = $this->officerBarangay($request);

        return User::query()
            ->where('id', $user->id)
            ->where('role', 'field_reporter')
            ->where('barangay', $barangay)
            ->firstOrFail();
    }

    /**
     * Display the officer's field reporters.
     */
    public function index(Request $request)
    {
        $barangay = $this->officerBarangay($request);

        $search = trim((string) $request->query('search', ''));

        $members = User::query()
            ->where('role', 'field_reporter')
            ->where('barangay', $barangay)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalMembers = User::query()
            ->where('role', 'field_reporter')
            ->where('barangay', $barangay)
            ->count();

        $activeMembers = User::query()
            ->where('role', 'field_reporter')
            ->where('barangay', $barangay)
            ->where('is_active', true)
            ->count();

        $inactiveMembers = $totalMembers - $activeMembers;

        return view('bdrrmo.team.index', compact(
            'barangay',
            'members',
            'search',
            'totalMembers',
            'activeMembers',
            'inactiveMembers'
        ));
    }

    /**
     * Show the create form.
     */
    public function create(Request $request)
    {
        $barangay = $this->officerBarangay($request);

        return view('bdrrmo.team.create', compact('barangay'));
    }

    /**
     * Create a field reporter assigned to the officer's barangay.
     */
    public function store(Request $request)
    {
        $barangay = $this->officerBarangay($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'field_reporter',
            'barangay' => $barangay,
            'is_active' => true,
        ]);

        return redirect()
            ->route('bdrrmo.team.index')
            ->with('success', 'Field reporter account created successfully.');
    }

    /**
     * Show the edit form for a reporter in this officer's barangay.
     */
    public function edit(Request $request, User $user)
    {
        $member = $this->findTeamMember($request, $user);
        $barangay = $this->officerBarangay($request);

        return view('bdrrmo.team.edit', compact('member', 'barangay'));
    }

    /**
     * Update reporter details without allowing barangay reassignment.
     */
    public function update(Request $request, User $user)
    {
        $member = $this->findTeamMember($request, $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($member->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $member->name = $validated['name'];
        $member->email = $validated['email'];
        $member->phone = $validated['phone'] ?? null;

        if (! empty($validated['password'])) {
            $member->password = $validated['password'];
        }

        // Do not accept or change the reporter's barangay from this form.
        $member->save();

        return redirect()
            ->route('bdrrmo.team.index')
            ->with('success', 'Field reporter account updated successfully.');
    }

    /**
     * Activate or deactivate a reporter in this officer's barangay.
     */
    public function updateStatus(Request $request, User $user)
    {
        $member = $this->findTeamMember($request, $user);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $member->is_active = (bool) $validated['is_active'];
        $member->save();

        $message = $member->is_active
            ? 'Field reporter account activated successfully.'
            : 'Field reporter account deactivated successfully.';

        return redirect()
            ->route('bdrrmo.team.index')
            ->with('success', $message);
    }
}
