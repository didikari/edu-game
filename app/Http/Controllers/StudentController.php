<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Result;
use Illuminate\Support\Facades\Session;

class StudentController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::all();
        return view('student.index', compact('classrooms'));
    }

    public function selectClassroom(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'school_name' => 'required|string|max:255',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        // Create or find student
        $student = Student::firstOrCreate([
            'name' => $validated['name'],
            'school_name' => $validated['school_name'],
            'classroom_id' => $validated['classroom_id'],
        ]);

        // Store student info in session
        Session::put('student_id', $student->id);
        Session::put('student_name', $student->name);
        Session::put('student_school', $student->school_name);
        Session::put('classroom_id', $student->classroom_id);

        return redirect()->route('student.games');
    }

    public function games()
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.index');
        }

        $classroomId = Session::get('classroom_id');
        $games = Game::where('classroom_id', $classroomId)
            ->where('status', 'published')
            ->with(['classroom'])
            ->get();

        return view('student.games', compact('games'));
    }

    public function playGame(Game $game)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.index');
        }

        $studentId = Session::get('student_id');
        $classroomId = Session::get('classroom_id');

        // Check if game belongs to student's classroom
        if ($game->classroom_id != $classroomId || $game->status !== 'published') {
            abort(404);
        }

        $questions = $game->questions;
        return view('student.play-game', compact('game', 'questions'));
    }

    public function submitGame(Request $request, Game $game)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.index');
        }

        $studentId = Session::get('student_id');
        $classroomId = Session::get('classroom_id');

        // Check if game belongs to student's classroom
        if ($game->classroom_id != $classroomId || $game->status !== 'published') {
            abort(404);
        }

                $answers = $request->input('answers', []);
        $score = 0;
        $totalQuestions = $game->questions()->count();

        // Calculate score with improved validation
        foreach ($game->questions as $question) {
            $studentAnswer = $answers[$question->id] ?? null;
            $correctAnswer = $question->answer;

            // For memory match games, use the memory match score
            if ($game->game_type === 'memory_match') {
                $memoryMatchScore = $request->input('memory_match_score', 0);
                $totalPairs = count($question->options);
                $score = $memoryMatchScore;
                $percentage = ($score / $totalPairs) * 100;

                // Create result directly
                Result::create([
                    'student_id' => $studentId,
                    'game_id' => $game->id,
                    'score' => $percentage,
                    'time_spent' => $request->input('time_spent', 0),
                    'completed_at' => now(),
                    'answers' => ['memory_match_score' => $memoryMatchScore],
                ]);

                return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions'));
            }

            // For word scramble games, use the arranged word score
            if ($game->game_type === 'word_scramble') {
                $arrangedWord = $request->input('arranged_word', '');
                $correctWord = $question->answer;

                // Check if arranged word matches correct answer
                if (strtolower(trim($arrangedWord)) === strtolower(trim($correctWord))) {
                    $score = 1; // Full score for correct word
                } else {
                    $score = 0; // No score for incorrect word
                }

                $percentage = $score * 100; // 100% or 0%

                // Create result directly
                Result::create([
                    'student_id' => $studentId,
                    'game_id' => $game->id,
                    'score' => $percentage,
                    'time_spent' => $request->input('time_spent', 0),
                    'completed_at' => now(),
                    'answers' => ['arranged_word' => $arrangedWord, 'correct_word' => $correctWord],
                ]);

                return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions'));
            }

            if ($studentAnswer) {
                // Clean and normalize answers
                $cleanStudentAnswer = strtolower(trim($studentAnswer));
                $cleanCorrectAnswer = strtolower(trim($correctAnswer));

                // Simple exact match for now
                if ($cleanStudentAnswer === $cleanCorrectAnswer) {
                    $score++;
                }
            }
        }

        // Calculate percentage
        $percentage = ($totalQuestions > 0) ? ($score / $totalQuestions) * 100 : 0;

        // Create result
        Result::create([
            'student_id' => $studentId,
            'game_id' => $game->id,
            'score' => $percentage,
            'time_spent' => $request->input('time_spent', 0),
            'completed_at' => now(),
            'answers' => $answers,
        ]);

        return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions'));
    }

    public function results()
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.index');
        }

        $studentId = Session::get('student_id');
        $results = Result::where('student_id', $studentId)
            ->with(['game'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.results', compact('results'));
    }

    public function logout()
    {
        Session::forget(['student_id', 'student_name', 'student_school', 'classroom_id']);
        return redirect()->route('student.index');
    }
}
