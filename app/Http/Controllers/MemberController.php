<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = Member::query();
        if ($request->filled('q')) {
            $term = trim($request->string('q')->toString());
            $query->where(fn ($q) => $q->where('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%"));
            if (preg_match('/^MEM-(\d+)$/i', $term, $match)) {
                $query->orWhere('member_id', (int) $match[1]);
            }
        }

        $members = $query->orderBy('member_id')->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create(): View
    {
        return view('members.form', ['member' => new Member()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Member::create($this->validated($request));

        return redirect()->route('members.index')->with('success', 'Member added successfully.');
    }

    public function show(Member $member): View
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $member->update($this->validated($request, $member));

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        try {
            $member->delete();
        } catch (QueryException) {
            return redirect()->route('members.index')->with('error', 'This member has borrowing records and cannot be deleted.');
        }

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member?->member_id, 'member_id')],
            'phone' => ['nullable', 'string', 'max:50'],
            'join_date' => ['required', 'date', 'before_or_equal:today'],
        ]);
    }
}
