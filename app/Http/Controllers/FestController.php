<?php

namespace App\Http\Controllers;

use App\Models\Fest;
use App\Models\Order;
use App\Models\StylistWork; // 🔥 добавили
use Illuminate\Http\Request;

class FestController extends Controller
{
    public function index()
    {
        $fests = Fest::orderBy('created_at', 'desc')->take(4)->get();
        return view('home', compact('fests'));
    }

    public function catalog(Request $request)
    {
        $categories = Fest::distinct()->pluck('category');
        $query = Fest::query();

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $fests = $query->get();

        return view('catalog', compact('fests', 'categories'));
    }

    public function show(Fest $fest)
    {
        return view('show', compact('fest'));
    }

    public function cartShow(Fest $fest)
    {
        return view('cart', compact('fest'));
    }

    public function adminShow()
    {
        return redirect()->route('admin.festivals.index');
    }

    public function adminIndex()
    {
        $festivals = Fest::all();
        $orders = Order::latest()->get();
        return view('admin.festivals', compact('festivals', 'orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'works.*' => 'nullable|image|max:2048' // 🔥 добавили
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('festivals', 'public');
        }

        $fest = Fest::create($data);

        // 🔥 СОХРАНЕНИЕ РАБОТ
        if ($request->hasFile('works')) {
            foreach ($request->file('works') as $file) {
                $path = $file->store('works', 'public');

                StylistWork::create([
                    'fest_id' => $fest->id,
                    'image' => $path
                ]);
            }
        }

        return redirect()->route('admin.festivals.index')->with('success', 'Добавлено');
    }

    public function update(Request $request, Fest $festival)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'works.*' => 'nullable|image|max:2048' // 🔥 добавили
        ]);

        if ($request->hasFile('image')) {
            if ($festival->image) {
                \Storage::disk('public')->delete($festival->image);
            }

            $data['image'] = $request->file('image')->store('festivals', 'public');
        }

        $festival->update($data);

        // ===== УДАЛЕНИЕ РАБОТ =====
        if ($request->has('delete_works')) {
            $works = \App\Models\StylistWork::whereIn('id', $request->delete_works)->get();

            foreach ($works as $work) {
                \Storage::disk('public')->delete($work->image);
                $work->delete();
            }
        }

        // ===== ДОБАВЛЕНИЕ НОВЫХ РАБОТ =====
        if ($request->hasFile('works')) {
            foreach ($request->file('works') as $file) {
                $path = $file->store('works', 'public');

                \App\Models\StylistWork::create([
                    'fest_id' => $festival->id,
                    'image' => $path
                ]);
            }
        }

        return redirect()->route('admin.festivals.index')->with('success', 'Фестиваль обновлён');
    }

    public function destroy(Fest $festival)
    {
        if ($festival->image) {
            \Storage::disk('public')->delete($festival->image);
        }

        $festival->delete();

        return redirect()->route('admin.festivals.index')->with('success', 'Удалено');
    }
}
