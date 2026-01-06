<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return response()->json(Member::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_code' => 'required|unique:members',
            'name' => 'required'
        ]);

        $member = Member::create($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Tambah anggota'
        ]);

        return response()->json($member, 201);
    }

    public function show($id)
    {
        return response()->json(Member::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $member->update($request->all());

        return response()->json($member);
    }

    public function destroy($id)
    {
        Member::destroy($id);
        return response()->json(['message' => 'Anggota dihapus']);
    }
}
