<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Question;
use App\Models\Game;
use App\Models\Result;
use App\Models\Classroom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:guru');
    }

    // Material management
    public function materials()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Auth::user()->materials()->with('classroom')->paginate(10);
        return view('guru.materials.index', compact('materials'));
    }

    public function createMaterial()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        return view('guru.materials.create', compact('classrooms'));
    }

    public function storeMaterial(Request $request)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content_type' => 'required|in:text,video,image,document',
            'content_url' => 'required|string',
            'subject' => 'required|string|max:100',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $validated['user_id'] = Auth::id();
        Material::create($validated);

        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil dibuat!');
    }

    public function editMaterial(Material $material)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($material->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        return view('guru.materials.edit', compact('material', 'classrooms'));
    }

    public function updateMaterial(Request $request, Material $material)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($material->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content_type' => 'required|in:text,video,image,document',
            'content_url' => 'required|string',
            'subject' => 'required|string|max:100',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $material->update($validated);

        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil diupdate!');
    }

    public function deleteMaterial(Material $material)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($material->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $material->delete();

        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil dihapus!');
    }

    // Question management
    public function questions()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $questions = Auth::user()->questions()->with(['material', 'classroom'])->paginate(10);
        return view('guru.questions.index', compact('questions'));
    }

    public function createQuestion()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Auth::user()->materials()->with('classroom')->get();
        $classrooms = Classroom::all();
        return view('guru.questions.create', compact('materials', 'classrooms'));
    }

    public function storeQuestion(Request $request)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_text' => 'required|string',
            'question_type' => 'required|in:PG,benar-salah,isian',
            'difficulty' => 'required|in:easy,medium,hard',
            'options' => 'required_if:question_type,PG|array',
            'answer' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();
        Question::create($validated);

        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil dibuat!');
    }

    public function editQuestion(Question $question)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($question->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Auth::user()->materials()->with('classroom')->get();
        $classrooms = Classroom::all();
        return view('guru.questions.edit', compact('question', 'materials', 'classrooms'));
    }

    public function updateQuestion(Request $request, Question $question)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($question->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_text' => 'required|string',
            'question_type' => 'required|in:PG,benar-salah,isian',
            'difficulty' => 'required|in:easy,medium,hard',
            'options' => 'required_if:question_type,PG|array',
            'answer' => 'required|string',
        ]);

        $question->update($validated);

        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil diupdate!');
    }

    public function deleteQuestion(Question $question)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($question->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $question->delete();

        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil dihapus!');
    }

    // Game management
    public function games()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $games = Auth::user()->games()->with('classroom')->paginate(10);
        return view('guru.games.index', compact('games'));
    }

    public function createGame()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        $questions = Auth::user()->questions()->with('material')->get();
        return view('guru.games.create', compact('classrooms', 'questions'));
    }

    public function storeGame(Request $request)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_type' => 'required|in:flash_card,memory_match,word_scramble,quiz_race',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'draft';

        $game = Game::create($validated);
        $game->questions()->attach($validated['question_ids']);

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dibuat!');
    }

    public function editGame(Game $game)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($game->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        $questions = Auth::user()->questions()->with('material')->get();
        $selectedQuestions = $game->questions()->pluck('questions.id')->toArray();
        return view('guru.games.edit', compact('game', 'classrooms', 'questions', 'selectedQuestions'));
    }

    public function updateGame(Request $request, Game $game)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($game->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_type' => 'required|in:flash_card,memory_match,word_scramble,quiz_race',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
        ]);

        $game->update($validated);
        $game->questions()->sync($validated['question_ids']);

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil diupdate!');
    }

    public function deleteGame(Game $game)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($game->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $game->questions()->detach();
        $game->delete();

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dihapus!');
    }

    public function publishGame(Game $game)
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        if ($game->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $game->update(['status' => 'published']);

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dipublish!');
    }

    // Results
    public function results()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $results = Result::whereHas('game', function ($query) {
            $query->where('user_id', Auth::id());
        })->with(['student', 'game'])->paginate(15);

        return view('guru.results.index', compact('results'));
    }
}
