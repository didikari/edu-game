<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Result;
use App\Models\Material;
use App\Models\Question;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function users()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $users = User::with('roles')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,guru',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat!');
    }

    public function editUser(User $user)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,guru',
        ]);

        $user->update($validated);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate!');
    }

    public function deleteUser(User $user)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }

    public function classrooms()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::paginate(10);
        return view('admin.classrooms.index', compact('classrooms'));
    }

    public function createClassroom()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.classrooms.create');
    }

    public function storeClassroom(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:50',
            'school_name' => 'required|string|max:255',
        ]);

        Classroom::create($validated);

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dibuat!');
    }

    public function editClassroom(Classroom $classroom)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.classrooms.edit', compact('classroom'));
    }

    public function updateClassroom(Request $request, Classroom $classroom)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:50',
            'school_name' => 'required|string|max:255',
        ]);

        $classroom->update($validated);

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil diupdate!');
    }

    public function deleteClassroom(Classroom $classroom)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classroom->delete();
        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dihapus!');
    }

    public function results()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        // Admin bisa melihat semua hasil dari semua game dan semua siswa
        $results = Result::with(['student', 'game', 'game.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.results.index', compact('results'));
    }

    // Material management methods
    public function materials()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Material::with('user')->paginate(10);
        return view('guru.materials.index', compact('materials'));
    }

    public function createMaterial()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        return view('guru.materials.create', compact('classrooms'));
    }

    public function storeMaterial(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $validated['user_id'] = Auth::id();
        Material::create($validated);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dibuat!');
    }

    public function editMaterial(Material $material)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        return view('guru.materials.edit', compact('material', 'classrooms'));
    }

    public function updateMaterial(Request $request, Material $material)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $material->update($validated);
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil diupdate!');
    }

    public function deleteMaterial(Material $material)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $material->delete();
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dihapus!');
    }

    // Question management methods
    public function questions()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $questions = Question::with(['material', 'user'])->paginate(10);
        return view('guru.questions.index', compact('questions'));
    }

    public function createQuestion()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Material::all();
        return view('guru.questions.create', compact('materials'));
    }

    public function storeQuestion(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'material_id' => 'required|exists:materials,id',
        ]);

        $validated['user_id'] = Auth::id();
        Question::create($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil dibuat!');
    }

    public function editQuestion(Question $question)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $materials = Material::all();
        return view('guru.questions.edit', compact('question', 'materials'));
    }

    public function updateQuestion(Request $request, Question $question)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'material_id' => 'required|exists:materials,id',
        ]);

        $question->update($validated);
        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil diupdate!');
    }

    public function deleteQuestion(Question $question)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil dihapus!');
    }

    // Game management methods
    public function games()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $games = Game::with(['user', 'classroom'])->paginate(10);
        return view('guru.games.index', compact('games'));
    }

    public function createGame()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        $materials = Material::all();
        return view('guru.games.create', compact('classrooms', 'materials'));
    }

    public function gameGuide()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        return view('guru.games.guide');
    }

    public function storeGame(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_type' => 'required|in:default,flash-card,memory-match,quiz-race,word-scramble',
            'classroom_id' => 'required|exists:classrooms,id',
            'material_id' => 'required|exists:materials,id',
        ]);

        $validated['user_id'] = Auth::id();
        $game = Game::create($validated);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dibuat!');
    }

    public function editGame(Game $game)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $classrooms = Classroom::all();
        $materials = Material::all();
        return view('guru.games.edit', compact('game', 'classrooms', 'materials'));
    }

    public function updateGame(Request $request, Game $game)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_type' => 'required|in:default,flash-card,memory-match,quiz-race,word-scramble',
            'classroom_id' => 'required|exists:classrooms,id',
            'material_id' => 'required|exists:materials,id',
        ]);

        $game->update($validated);
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diupdate!');
    }

    public function deleteGame(Game $game)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $game->delete();
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
    }

    public function publishGame(Game $game)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $game->update(['is_published' => true]);
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dipublish!');
    }
}
