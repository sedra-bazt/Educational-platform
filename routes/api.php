<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentLessonController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\StudentAnswerController;
use App\Http\Controllers\QuizResultController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;



use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/module', [ModuleController::class, 'index']);
Route::get('/course/{id}/modules', [ModuleController::class, 'getModulesByCourse']);
Route::get('/modules/{moduleId}/lessons', [LessonController::class, 'index']);
Route::get('/lessons', [LessonController::class, 'index']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/test', function () {
    return response()->json(['message' => 'API Works']);
});


Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
Route::get('/categorywithcoures', [CategoryController::class, 'categorywithcoures']);




// Route::get('/courses', [CourseController::class, 'index']);
// Route::post('/courses', [CourseController::class, 'store']);
// Route::get('/courses/{id}', [CourseController::class, 'show']);
// Route::put('/courses/{id}', [CourseController::class, 'update']);
// Route::delete('/courses/{id}', [CourseController::class, 'destroy']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);



Route::group(['middleware' => ['jwt.auth']], function () {
    Route::get('/profile', [UserController::class, 'profile']);
    Route::get('/enrollments', [EnrollmentController::class, 'index']);
    Route::post('/enrollments', [EnrollmentController::class, 'enroll']);
    Route::delete('/enrollments/{id}', [EnrollmentController::class, 'cancel']);
    Route::get('/courses/{courseId}/enrollments', [EnrollmentController::class, 'courseEnrollments']);
    Route::get('/courses/{courseId}/enrollments', [EnrollmentController::class, 'courseEnrollments'])
    ->middleware('role:instructor');
    // courses........
 Route::post('/module', [ModuleController::class, 'store'])->middleware('role:instructor');
Route::put('/module/{id}', [ModuleController::class, 'update'])->middleware('role:instructor');
Route::delete('/module/{id}', [ModuleController::class, 'destroy'])->middleware('role:instructor');
Route::get('/modules/{moduleId}/lessons', [LessonController::class, 'index']);
Route::get('/module', [ModuleController::class, 'index']);
Route::get('/module/{id}', [ModuleController::class, 'show']);
Route::post('/lessons/{lessonId}/view', [StudentLessonController::class, 'markViewed']);
Route::get('/lessons/viewed/me', [StudentLessonController::class, 'myViewedLessons']);
Route::get('/lessons/{id}', [LessonController::class, 'show']);

Route::get('/courses/{course}/assignments', [AssignmentController::class, 'index']);
Route::get('/assignments/{id}', [AssignmentController::class, 'show']);

Route::post('/submissions', [SubmissionController::class, 'store']);
Route::get('/assignments/{id}/submissions', [SubmissionController::class, 'index']);
Route::get('/submissions/{id}', [SubmissionController::class, 'show']);
Route::delete('/submissions/{id}', [SubmissionController::class, 'destroy']);

Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/notifications/unread', [NotificationController::class, 'unread']);
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
Route::get('/quizzes', [QuizController::class, 'index']);
Route::get('/quizzes/{id}', [QuizController::class, 'show']);
Route::get('/quizzes/{id}/bycourse',[QuizController::class,'getQuizbycourse']);

Route::get('/question', [QuestionController::class, 'index']);
Route::get('/getQuestionbyQuiz/{id}', [QuestionController::class, 'getQuestionbyQuiz']);
Route::get('/showquestion/{id}', [QuestionController::class, 'showquestion']);
Route::get('/question/{id}', [QuestionController::class, 'show']);
Route::get('/getQuestionStudents/{quiz_id}', [QuestionController::class, 'getQuestionStudents']);
Route::post('/reviews', [ReviewController::class, 'store']);


Route::post('/submit-answers', [StudentAnswerController::class,'submitAnswers']);
Route::get('/student-answers/{quiz_id}/{student_id}', [StudentAnswerController::class,'getStudentAnswers']);
Route::get('/student-result/{quiz_id}', [QuizResultController::class,'getStudentResult']);

Route::get('/student-result/{quiz_id}', [QuizResultController::class,'getStudentResult']);


});

// role===students
Route::post('/reviews', [ReviewController::class, 'store'])->middleware(['jwt.auth', 'role:student']);
// role===instructor
Route::middleware(['jwt.auth', 'role:instructor'])->group(function () {
    Route::get('/my-courses', [CourseController::class, 'getInstructorCourses']);
    Route::post('/courses', [CourseController::class, 'store'])->middleware('role:instructor');
    Route::put('/courses/{id}', [CourseController::class, 'update'])->middleware('role:instructor');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->middleware('role:instructor');

    Route::post('/module', [ModuleController::class, 'store']);
    Route::delete('/module/{id}', [ModuleController::class, 'destroy']);
    Route::put('/module/{id}', [ModuleController::class, 'update']);

    Route::post('/lessons', [LessonController::class, 'store']);
    Route::post('/lessons/{id}', [LessonController::class, 'update']);

    Route::delete('/lessons/{id}', [LessonController::class, 'destroy']);

    Route::post('/assignments', [AssignmentController::class, 'store']);
    Route::put('/assignments/{id}', [AssignmentController::class, 'update']);
    Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy']);

    Route::put('/submissions/{id}', [SubmissionController::class, 'update']);

    Route::post('/quizzes', [QuizController::class, 'store']);
    Route::put('/quizzes/{id}', [QuizController::class, 'update']);
    Route::delete('/quizzes/{id}', [QuizController::class, 'destroy']);

    Route::post('/question', [QuestionController::class, 'store']);
    Route::put('/question/{id}', [QuestionController::class, 'update']);
    Route::delete('/question/{id}', [QuestionController::class, 'destroy']);

    Route::post('/calculate-result/{quiz_id}', [QuizResultController::class,'calculateResult']);
    Route::get('/quiz-results/{quiz_id}', [QuizResultController::class,'getQuizResults']);

});





