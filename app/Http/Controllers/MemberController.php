<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $members = Member::query()
            ->cari($request->query('q'))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->orderBy($request->query('sort', 'nama'), $request->query('dir', 'asc'))
            ->paginate(10)
            ->withQueryString();

        return view('member.index', compact('members'));
    }

    public function create(): View
    {
        return view('member.create');
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('members', 'public');
        }

        Member::create($data);

        return redirect()
            ->route('member.index')
            ->with('success', 'Member baru berhasil ditambahkan.');
    }

    public function show(Member $member): View
    {
        return view('member.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        return view('member.edit', compact('member'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('members', 'public');
        }

        $member->update($data);

        return redirect()
            ->route('member.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()
            ->route('member.index')
            ->with('success', 'Member berhasil dihapus.');
    }
}
