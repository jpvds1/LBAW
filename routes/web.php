<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MailController;
use App\Http\Controllers\PostController;


use App\Http\Controllers\OAuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\DirectMessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StaticPagesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Home
Route::redirect('/', '/login');

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
    Route::get('/forgotpassword', 'showForgotPasswordForm')->name('forgotpassword');
    Route::post('/send', [MailController::class, 'send']);
    Route::get('/resetpassword', 'showResetPasswordForm')->name('resetpassword');
    Route::post('/newpassword', 'resetPassword')->name('newpassword');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});


// Project Creation
Route::controller(ProjectController::class)->group(function(){
    Route::get('/createproject', 'showProjectForm')->name('createproject');
    Route::post('/createproject', 'createProject');

});

// Project Details
Route::controller(ProjectController::class)->group(function(){
    Route::get('/project/{id}', 'show')->name('project');
    Route::get('/project/{idproject}/view', 'showProjectNotMember')->name('viewproject');  
    Route::post('/project/favorite', 'favoriteProject')->name('favorite');
    Route::post('/project/unfavorite', 'unfavoriteProject')->name('unfavorite');
    Route::delete('/project/{id}/delete', 'deleteProject')->name('deleteproject');
    Route::post('/project/{id}/archive', 'archiveProject')->name('archiveproject');
    Route::get('/project/{id}/edit', 'showProjectEditForm')->name('editprojectget');
    Route::post('/project/{id}/edit', 'editProject')->name('editprojectpost');
    Route::get('/project/{id}/logbook', 'showProjectLogbook')->name('logbook');
    Route::get('/project/{id}/forum', 'showProjectForum')->name('forum');
    Route::get('/project/{id}/checklist', 'showProjectChecklist')->name('checklist');
});

// Project Forum
Route::controller(PostController::class)->group(function(){
    Route::post('/project/{idproject}/forum', 'createPost')->name('addpost');
    Route::delete('/project/{idproject}/forum/{idpost}/delete', 'deletePost')->name('deletepost');
});


// Users
Route::controller(UserController::class)->group(function () {
    Route::get('/home', [UserController::class, 'showUserProjects']);
    Route::get('/api/user/{id}', 'getAPIUser');
    Route::get('/user/{id}', 'showUserProfile');
    Route::get('/searchUser', 'searchUser')->name('searchUser');
    Route::get('/searchProject', 'searchProject')->name('searchProject');
    Route::get('/project/{idproject}/searchTask', 'searchTask')->name('searchTask');
    Route::get('/project/{idproject}/searchMember', 'searchMember')->name('searchMember');
    Route::get('/editprofile', 'showUserForm')->name('editprofile');
    Route::post('/editprofile', 'update');
    Route::post('/deleteprofile', 'deleteProfile')->name('deleteprofile');
    Route::post('/user/{id}/block', 'blockUser');
    Route::delete('/user/{id}/unblock', 'unblockUser');
    Route::get('/admin/users', 'showAdminUsers');
    Route::get('/admin/projects', 'showAdminProjects');
    Route::get('/admin/reports', 'showAdminReports');
    Route::get('/admin/appeals', 'showAdminAppeals');
    Route::get('/appealblock', 'showAppealBlockPage')->name('appealblockget');
    Route::post('/appealblock', 'appealBlock')->name('appealblockpost');
    Route::delete('/deleteappeal', 'deleteAppeal')->name('deleteappeal');
});

Route::controller(NotificationController::class)->group(function () {
    Route::get('/user/{iduser}/notifications', 'showUserNotifications')->name('notifications');
    Route::delete('/notification/delete/{idnotification}', 'deleteNotification')->name('deletenotification');
});

Route::controller(FollowController::class)->group(function () {
    Route::get('/user/{id}/followers', 'showFollowers')->name('followers');
    Route::get('/user/{id}/following', 'showFollowing')->name('following');
    Route::post('/user/{id}/follow', 'followUser')->name('follow');
    Route::delete('/user/{id}/unfollow', 'unfollowUser')->name('unfollow');
});


// Project Tasks
Route::controller(ProjectController::class)->group(function () {
    Route::get('/project/{id}/tasks','showProjectTasks');
});


// Project Task
Route::controller(TaskController::class)->group(function () {
    Route::get('/project/{idproject}/task/{idtask}','showTask')->name('projecttask');
    ROute::post('/project/{idproject}/task/{idtask}/comment','createComment')->name('createcomment');
    Route::get('/searchtask/{idproject}', 'searchTask')->name('searchtask');
    Route::post('/task/complete', 'completeTask')->name('completetask');
    Route::post('/task/uncomplete', 'uncompleteTask')->name('uncompletetask');
});

// Task Management
Route::controller(TaskController::class)->group(function(){
    Route::get('/project/{id}/createtask', 'showTaskForm')->name('createtask');
    Route::post('/project/{id}/createtask', 'createTask');
    Route::get('/project/{idproject}/task/{idtask}/edit', 'showTaskEditForm')->name('edittask');
    Route::post('/project/{idproject}/task/{idtask}/edit', 'editTask');
    Route::post('/project/{idproject}/task/{idtask}/assign', 'assignMember')->name('assignmember');
    Route::delete('/project/{idproject}/task/{idtask}/unassign/{iduser}', 'unassignMember')->name('unassignmember');
});

// Project Members
Route::controller(ProjectController::class)->group(function () {
    Route::get('/project/{id}/members','showProjectMembers');
    Route::post('/project/{idproject}/members/{iduser}/promote','promoteMember')->name('promotemember');
    Route::post('/project/{idproject}/members/{iduser}/demote','demoteMember')->name('demotemember');
    Route::delete('/project/{idproject}/members/{iduser}/remove','removeMember')->name('removemember');
    Route::post('/project/{idproject}/members/{iduser}/add','addMember')->name('addmember');
    Route::post('/project/{idproject}/members/{iduser}/invite','inviteMember')->name('invitemember');
    Route::post('/project/{idproject}/members/leave','leaveProject')->name('leaveproject');
});

//Reports
Route::controller(ReportController::class)->group(function () {
    Route::post('/user/{id}/report', 'createUserReport')->name('reportuser');
    Route::post('/project/{id}/report', 'createProjectReport')->name('reportproject');
    Route::post('/reports/{id}/delete', 'deleteReport')->name('deletereport');
});

Route::post('/file/upload', [FileController::class, 'upload']);


// OAuth
Route::controller(OAuthController::class)->group(function () {
    Route::post('auth/oauthregister', 'oAuthRegister')->name('oauthregister');

    // Google
    Route::get('auth/google', 'redirectGoogle')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');

    // Github
    Route::get('auth/github', 'redirectGithub')->name('github-auth');
    Route::get('auth/github/call-back', 'callbackGithub')->name('github-call-back');
});

// Direct Messages
Route::controller(DirectMessageController::class)->group(function(){
    Route::get('/messages', 'showDMs');
    Route::get('/messages/{id}', 'showMessages');
    Route::post('/messages/{id}/createmessage', 'createMessage')->name('createmessage');
    Route::delete('/messages/{id}/deletemessage', 'deleteMessage')->name('deletemessage');
});

// Static Pages
Route::controller(StaticPagesController::class)->group(function () {
    Route::get('/mainfeatures', 'showMainFeatures')->name('main-features');
    Route::get('/contactus', 'showContactUs')->name('contact-us');
    Route::get('/aboutus', 'showAboutUs')->name('about-us');
    Route::get('/faq', 'showFaq')->name('faq');
});