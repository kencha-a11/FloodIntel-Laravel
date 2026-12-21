<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MdrrmoOfficerWebController extends Controller
{
    /**
     * Display all BDRRMO officers.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $officers = User::query()
            ->where('role', 'bdrrmo_officer')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('barangay', 'like', "%{$search}%");
                });
            })
            ->orderBy('barangay')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalOfficers = User::where('role', 'bdrrmo_officer')->count();

        $activeOfficers = User::where('role', 'bdrrmo_officer')
            ->where('is_active', true)
            ->count();

        $inactiveOfficers = $totalOfficers - $activeOfficers;

        return view('mdrrmo.officers.index', compact(
            'officers',
            'search',
            'totalOfficers',
            'activeOfficers',
            'inactiveOfficers'
        ));
    }

    public function show(User $user)
    {
        $officer = $this->findOfficer($user);

        return view('mdrrmo.officers.show', compact('officer'));
    }

    /**
     * Show the officer creation form.
     */
    public function create()
    {
        $barangays = $this->activeBarangays();

        return view('mdrrmo.officers.create', compact('barangays'));
    }

    /**
     * Create a BDRRMO officer account.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'barangay' => [
                'required',
                'string',
                Rule::exists('locations', 'barangay')
                    ->where('municipality', 'Apalit')
                    ->where('province', 'Pampanga')
                    ->where('is_active', true),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'barangay' => $validated['barangay'],
            'password' => $validated['password'],
            'role' => 'bdrrmo_officer',
            'is_active' => true,
        ]);

        return redirect()
            ->route('mdrrmo.officers.index')
            ->with('success', 'BDRRMO officer account created successfully.');
    }

    /**
     * Show the officer edit form.
     */
    public function edit(User $user)
    {
        $officer = $this->findOfficer($user);
        $barangays = $this->activeBarangays();

        return view('mdrrmo.officers.edit', compact(
            'officer',
            'barangays'
        ));
    }

    /**
     * Update BDRRMO officer information.
     */
    public function update(Request $request, User $user)
    {
        $officer = $this->findOfficer($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($officer->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'barangay' => [
                'required',
                'string',
                Rule::exists('locations', 'barangay')
                    ->where('municipality', 'Apalit')
                    ->where('province', 'Pampanga')
                    ->where('is_active', true),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $officer->name = $validated['name'];
        $officer->email = $validated['email'];
        $officer->phone = $validated['phone'] ?? null;
        $officer->barangay = $validated['barangay'];

        if (! empty($validated['password'])) {
            $officer->password = $validated['password'];
        }

        // The role is deliberately not editable here.
        $officer->save();

        return redirect()
            ->route('mdrrmo.officers.index')
            ->with('success', 'BDRRMO officer account updated successfully.');
    }

    /**
     * Activate or deactivate a BDRRMO officer.
     */
    public function updateStatus(Request $request, User $user)
    {
        $officer = $this->findOfficer($user);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $officer->is_active = (bool) $validated['is_active'];
        $officer->save();

        $message = $officer->is_active
            ? 'BDRRMO officer account activated successfully.'
            : 'BDRRMO officer account deactivated successfully.';

        return redirect()
            ->route('mdrrmo.officers.index')
            ->with('success', $message);
    }

    /**
     * Ensure the selected account is a BDRRMO officer.
     */
    private function findOfficer(User $user): User
    {
        abort_unless($user->role === 'bdrrmo_officer', 404);

        return $user;
    }

    /**
     * Retrieve active barangays in Apalit.
     */
    private function activeBarangays()
    {
        return Location::query()
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->where('is_active', true)
            ->orderBy('barangay')
            ->pluck('barangay')
            ->unique()
            ->values();
    }
}
