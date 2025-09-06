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
    /**
     * Check if user can access resource (admin can access all, guru only own)
     */
    private function canAccessResource($resource, $userId = null)
    {
        $userId = $userId ?? Auth::id();
        return Auth::user()->hasRole('admin') || $resource->user_id === $userId;
    }

    /**
     * Get materials based on user role
     */
    private function getMaterials($withRelations = ['classroom'])
    {
        if (Auth::user()->hasRole('admin')) {
            return Material::with($withRelations);
        }
        return Auth::user()->materials()->with($withRelations);
    }

    /**
     * Get questions based on user role
     */
    private function getQuestions($withRelations = ['material', 'classroom'])
    {
        if (Auth::user()->hasRole('admin')) {
            return Question::with($withRelations);
        }
        return Auth::user()->questions()->with($withRelations);
    }

    /**
     * Get games based on user role
     */
    private function getGames($withRelations = ['classroom'])
    {
        if (Auth::user()->hasRole('admin')) {
            return Game::with($withRelations);
        }
        return Auth::user()->games()->with($withRelations);
    }

    /**
     * Get results based on user role
     */
    private function getResults($withRelations = ['student', 'game'])
    {
        if (Auth::user()->hasRole('admin')) {
            return Result::with($withRelations);
        }
        return Result::whereHas('game', function ($query) {
            $query->where('user_id', Auth::id());
        })->with($withRelations);
    }

    /**
     * Material validation rules
     */
    private function getMaterialValidationRules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content_type' => 'required|in:text,video,image,document',
            'content_url' => 'required|string',
            'subject' => 'required|string|max:100',
            'classroom_id' => 'required|exists:classrooms,id',
        ];
    }

    /**
     * Question validation rules
     */
    private function getQuestionValidationRules()
    {
        return [
            'material_id' => 'required|exists:materials,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_text' => 'required|string',
            'question_type' => 'required|in:PG,benar-salah,isian',
            'difficulty' => 'required|in:easy,medium,hard',
            'options' => 'required_if:question_type,PG|array',
            'answer' => 'required|string',
        ];
    }

    /**
     * Game validation rules
     */
    private function getGameValidationRules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_type' => 'required|in:flash_card,memory_match,word_scramble,quiz_race',
            'classroom_id' => 'required|exists:classrooms,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
            'time_limit' => 'required|integer|min:10|max:300', // 10 detik - 5 menit
            'max_participants' => 'required|integer|min:1|max:100', // 1-100 peserta
        ];
    }

    // Material management
    public function materials()
    {
        $materials = $this->getMaterials()->paginate(10);
        return view('guru.materials.index', compact('materials'));
    }

    public function createMaterial()
    {

        $classrooms = Classroom::all();
        return view('guru.materials.create', compact('classrooms'));
    }

    public function storeMaterial(Request $request)
    {
        $validated = $request->validate($this->getMaterialValidationRules());
        $validated['user_id'] = Auth::id();
        Material::create($validated);

        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil dibuat!');
    }

    public function editMaterial(Material $material)
    {
        if (!$this->canAccessResource($material)) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        return view('guru.materials.edit', compact('material', 'classrooms'));
    }

    public function updateMaterial(Request $request, Material $material)
    {
        if (!$this->canAccessResource($material)) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate($this->getMaterialValidationRules());
        $material->update($validated);

        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil diupdate!');
    }

    public function deleteMaterial(Material $material)
    {
        if (!$this->canAccessResource($material)) {
            abort(403, 'Unauthorized access.');
        }

        $material->delete();
        return redirect()->route('guru.materials.index')->with('success', 'Materi berhasil dihapus!');
    }

    // Question management
    public function questions()
    {
        $questions = $this->getQuestions()->paginate(10);
        return view('guru.questions.index', compact('questions'));
    }

    public function createQuestion()
    {
        $materials = $this->getMaterials()->get();
        $classrooms = Classroom::all();
        return view('guru.questions.create', compact('materials', 'classrooms'));
    }

    public function storeQuestion(Request $request)
    {
        $validated = $request->validate($this->getQuestionValidationRules());
        $validated['user_id'] = Auth::id();
        Question::create($validated);

        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil dibuat!');
    }

    public function editQuestion(Question $question)
    {
        if (!$this->canAccessResource($question)) {
            abort(403, 'Unauthorized access.');
        }

        $materials = $this->getMaterials()->get();
        $classrooms = Classroom::all();
        return view('guru.questions.edit', compact('question', 'materials', 'classrooms'));
    }

    public function updateQuestion(Request $request, Question $question)
    {
        if (!$this->canAccessResource($question)) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate($this->getQuestionValidationRules());
        $question->update($validated);

        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil diupdate!');
    }

    public function deleteQuestion(Question $question)
    {
        if (!$this->canAccessResource($question)) {
            abort(403, 'Unauthorized access.');
        }

        $question->delete();
        return redirect()->route('guru.questions.index')->with('success', 'Pertanyaan berhasil dihapus!');
    }

    // Game management
    public function games()
    {
        $games = $this->getGames()->paginate(10);
        return view('guru.games.index', compact('games'));
    }

    public function createGame()
    {
        $questions = $this->getQuestions(['material'])->get();
        $classrooms = Classroom::all();
        return view('guru.games.create', compact('classrooms', 'questions'));
    }

    public function gameGuide()
    {

        return view('guru.games.guide');
    }

    public function storeGame(Request $request)
    {
        $validated = $request->validate($this->getGameValidationRules());
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'draft';

        $game = Game::create($validated);
        $game->questions()->attach($validated['question_ids']);

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dibuat!');
    }

    public function editGame(Game $game)
    {
        if (!$this->canAccessResource($game)) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        $questions = $this->getQuestions(['material'])->get();
        $selectedQuestions = $game->questions()->pluck('questions.id')->toArray();
        return view('guru.games.edit', compact('game', 'classrooms', 'questions', 'selectedQuestions'));
    }

    public function updateGame(Request $request, Game $game)
    {
        if (!$this->canAccessResource($game)) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate($this->getGameValidationRules());
        $game->update($validated);
        $game->questions()->sync($validated['question_ids']);

        return redirect()->route('guru.games.index')->with('success', 'Game berhasil diupdate!');
    }

    public function deleteGame(Game $game)
    {
        if (!$this->canAccessResource($game)) {
            abort(403, 'Unauthorized access.');
        }

        $game->questions()->detach();
        $game->delete();
        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dihapus!');
    }

    public function publishGame(Game $game)
    {
        if (!$this->canAccessResource($game)) {
            abort(403, 'Unauthorized access.');
        }

        $game->update(['status' => 'published']);
        return redirect()->route('guru.games.index')->with('success', 'Game berhasil dipublish!');
    }

    // Results
    public function results()
    {
        $results = $this->getResults()->paginate(15);
        return view('guru.results.index', compact('results'));
    }
}
