<?php

// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\Idea;

// Index

Route::get('/ideas', function () {
    // $ideas = session()->get('ideas', []);
    // $ideas = DB::table('ideas')->get();
    // $ideas = Idea::all();
    // $ideas = Idea::where('state', 'pending')->get();
    $ideas = Idea::query()
        ->when(request('state'), function ($query, $state) {
            $query->where('state', $state);
        })
        ->get();

    return view('ideas.index', [
        'ideas' => $ideas
    ]);
});

// Show
// Route::get('/ideas/{id}', function ($id) {
Route::get('/ideas/{idea}', function (Idea $idea) {
    // $idea = Idea::findOrFail($id);

    // if (is_null($idea)) {
    //     abort(404);
    // }

    return view('ideas.show', [
        'idea' => $idea
    ]);
});

// Edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('ideas.edit', [
        'idea' => $idea
    ]);
});

// Update
Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('description')
    ]);

    return redirect("/ideas/{$idea->id}");
});

Route::post('/ideas', function () {

    Idea::create([
        'description' => request('description'),
        'state' => 'pending'
    ]);

    // session()->push('ideas', $idea);

    return redirect('/ideas');
});

Route::get('/delete-ideas', function () {
    // session()->forget('ideas');
    Idea::truncate();
    return redirect('/ideas');
});
