<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Contestant;
use Illuminate\Http\Request;

class ContestantController extends Controller
{
    public function index()
    {
        $contestants = Contestant::orderByDesc('created_at')->get();
        return view('admin.contestants.index', compact('contestants'));
    }

    public function create()
    {
        return view('admin.contestants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'supretendency_code' => 'required|string',
            'country' =>'required|string',
            'picture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('name', 'supretendency_code', 'country');

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('storage/contestant-pictures'), $filename); // updated
            $data['picture'] = $filename;
        }
                

        Contestant::create($data);

        return redirect()->route('admin.contestants.index')->with('success', 'Contestant added.');
    }

    public function edit($id)
    {
        $contestant = Contestant::findOrFail($id);
        return view('admin.contestants.edit', compact('contestant'));
    }

    public function update(Request $request, $id)
    {
        $contestant = Contestant::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'supretendency_code' => 'required|string',
            'country' =>'required|string',
            'picture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('name', 'supretendency_code', 'country');

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('storage/contestant-pictures'), $filename); // updated
            $data['picture'] = $filename;
        }

        

        $contestant->update($data);

        return redirect()->route('admin.contestants.index')->with('success', 'Contestant updated.');
    }

    public function destroy($id)
    {
        $contestant = Contestant::findOrFail($id);
        $contestant->delete();

        return back()->with('success', 'Contestant deleted.');
    }
    
}
