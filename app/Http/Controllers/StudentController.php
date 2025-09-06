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

        if ($game->classroom_id != $classroomId || $game->status !== 'published') {
            abort(404);
        }

        $existingResult = Result::where('student_id', $studentId)
            ->where('game_id', $game->id)
            ->first();

        if ($existingResult) {
            return redirect()->route('student.results')->with('info', 'Anda sudah mengerjakan game ini sebelumnya.');
        }

        $gameSessionKey = 'game_start_time_' . $game->id;
        if (!Session::has($gameSessionKey)) {
            Session::put($gameSessionKey, time());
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

        if ($game->classroom_id != $classroomId || $game->status !== 'published') {
            abort(404);
        }

        $existingResult = Result::where('student_id', $studentId)
            ->where('game_id', $game->id)
            ->first();

        if ($existingResult) {
            return redirect()->route('student.results')->with('info', 'Anda sudah mengerjakan game ini sebelumnya.');
        }

        $gameSessionKey = 'game_start_time_' . $game->id;
        $isAutoSubmit = $request->input('auto_submit', false);

        if (Session::has($gameSessionKey)) {
            $startTime = Session::get($gameSessionKey);
            $elapsedTime = time() - $startTime;
            $timeLimit = $game->time_limit ?? 30;

            if ($elapsedTime > $timeLimit && !$isAutoSubmit) {
                return redirect()->route('student.games')->with('error', 'Waktu pengerjaan sudah habis!');
            }
        } else {
            return redirect()->route('student.games')->with('error', 'Sesi game tidak valid!');
        }

                $answers = $request->input('answers', []);
        $score = 0;
        $totalQuestions = $game->questions()->count();

        foreach ($game->questions as $question) {
            $studentAnswer = $answers[$question->id] ?? null;
            $correctAnswer = $question->answer;

            if ($game->game_type === 'memory_match') {
                $memoryMatchScore = $request->input('memory_match_score', 0);
                $totalPairs = count($question->options);
                $score = $memoryMatchScore;
                $percentage = ($score / $totalPairs) * 100;

                Result::create([
                    'student_id' => $studentId,
                    'game_id' => $game->id,
                    'score' => $percentage,
                    'time_spent' => $request->input('time_spent', 0),
                    'completed_at' => now(),
                    'answers' => ['memory_match_score' => $memoryMatchScore],
                ]);

                $gameSessionKey = 'game_start_time_' . $game->id;
                Session::forget($gameSessionKey);

                return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions'));
            }

            if ($game->game_type === 'word_scramble') {
                $arrangedWord = $request->input('arranged_word', '');
                $correctWord = $question->answer;

                if (strtolower(trim($arrangedWord)) === strtolower(trim($correctWord))) {
                    $score = 1;
                } else {
                    $score = 0;
                }

                $percentage = $score * 100;

                Result::create([
                    'student_id' => $studentId,
                    'game_id' => $game->id,
                    'score' => $percentage,
                    'time_spent' => $request->input('time_spent', 0),
                    'completed_at' => now(),
                    'answers' => ['arranged_word' => $arrangedWord, 'correct_word' => $correctWord],
                ]);

                $gameSessionKey = 'game_start_time_' . $game->id;
                Session::forget($gameSessionKey);

                return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions'));
            }

            if ($studentAnswer) {
                $cleanStudentAnswer = strtolower(trim($studentAnswer));
                $cleanCorrectAnswer = strtolower(trim($correctAnswer));

                if ($cleanStudentAnswer === $cleanCorrectAnswer) {
                    $score++;
                }
            }
        }

        $percentage = ($totalQuestions > 0) ? ($score / $totalQuestions) * 100 : 0;

        Result::create([
            'student_id' => $studentId,
            'game_id' => $game->id,
            'score' => $percentage,
            'time_spent' => $request->input('time_spent', 0),
            'completed_at' => now(),
            'answers' => $answers,
        ]);

        $gameSessionKey = 'game_start_time_' . $game->id;
        Session::forget($gameSessionKey);

        $message = $isAutoSubmit ? 'Game selesai otomatis karena waktu habis!' : null;

        return view('student.game-result', compact('game', 'score', 'percentage', 'totalQuestions', 'message'));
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

    public function getGameTimer(Game $game)
    {
        if (!Session::has('student_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $studentId = Session::get('student_id');
        $classroomId = Session::get('classroom_id');

        if ($game->classroom_id != $classroomId || $game->status !== 'published') {
            return response()->json(['error' => 'Game not found'], 404);
        }

        $existingResult = Result::where('student_id', $studentId)
            ->where('game_id', $game->id)
            ->first();

        if ($existingResult) {
            return response()->json(['error' => 'Game already completed'], 400);
        }

        $gameSessionKey = 'game_start_time_' . $game->id;
        if (Session::has($gameSessionKey)) {
            $startTime = Session::get($gameSessionKey);
            $currentTime = time();
            $elapsedTime = $currentTime - $startTime;
            $timeLimit = $game->time_limit ?? 30;
            $timeLeft = max(0, $timeLimit - $elapsedTime);

            return response()->json([
                'timeLeft' => $timeLeft,
                'elapsedTime' => $elapsedTime,
                'timeLimit' => $timeLimit,
                'isExpired' => $timeLeft <= 0
            ]);
        } else {
            return response()->json(['error' => 'Game session not found'], 400);
        }
    }
}
