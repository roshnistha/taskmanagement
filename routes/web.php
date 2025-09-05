<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//
//Route::get('/', function () {
//    return view('frontend.homepage');
//});

Route::get('/', 'HomeController@index')->name('home');

Route::post('/logout', 'Auth\LoginController@logout')->name('logout');
Auth::routes();

Route::group(['middleware' => ['auth']], function () {

    Route::get('/notes', 'dashboard\NotesController@index');
//    Route::get('/notes/{post}','dashboard\PostsController@thisPost');
    Route::get('/dashboard', function () {
        return view('frontend.homepage');
    });

    Route::get('/dashboard/notes', 'dashboard\NotesController@index');                            //R
    Route::get('/dashboard/notes/add', 'dashboard\NotesController@create');                    //C
    Route::get('/dashboard/notes/edit/{id}', 'dashboard\NotesController@edit');                    //U
    Route::get('/dashboard/notes/delete/{id}', 'dashboard\NotesController@delete');                //D
    Route::post('/dashboard/notes/add', 'dashboard\NotesController@noteCreate');                    //D
    Route::post('/dashboard/notes/edit', 'dashboard\NotesController@noteEdit');

    Route::get('/department', 'dashboard\DepartmentController@index');
    Route::get('/department/{post}', 'dashboard\DepartmentController@thisPost');

    Route::get('/dashboard/department', 'dashboard\DepartmentController@index');                            //R
    Route::get('/dashboard/department/add', 'dashboard\DepartmentController@create');                    //C
    Route::get('/dashboard/department/edit/{id}', 'dashboard\DepartmentController@edit');                //U
    Route::get('/dashboard/department/delete/{id}', 'dashboard\DepartmentController@delete');            //D
    Route::post('/dashboard/department/add', 'dashboard\DepartmentController@departmentCreate');            //D
    Route::post('/dashboard/department/edit', 'dashboard\DepartmentController@departmentEdit');

    Route::get('/document', 'dashboard\DocumentController@index');
    Route::get('/document/{post}', 'dashboard\DocumentController@thisPost');

    Route::get('/dashboard/document', 'dashboard\DocumentController@index');                            //R
    Route::get('/dashboard/document/add', 'dashboard\DocumentController@create');                    //C
    Route::get('/dashboard/document/edit/{id}', 'dashboard\DocumentController@edit');                //U
    Route::get('/dashboard/document/delete/{id}', 'dashboard\DocumentController@delete');            //D
    Route::post('/dashboard/document/add', 'dashboard\DocumentController@documentCreate');            //D
    Route::post('/dashboard/document/edit', 'dashboard\DocumentController@documentEdit');


    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@index')->name('dashboard');

    // Route::get('/', 'frontend/FrontEndController@index');

    Route:: get('dashboard/notes', 'dashboard\NotesController@index');
    Route:: get('dashboard/department', 'dashboard\DepartmentController@index');
    Route:: get('dashboard/document', 'dashboard\DocumentController@index');

    Route::get('/dashboard/user', 'dashboard\UserController@userLists')->name('userlist');
    Route::get('/dashboard/useradd', 'dashboard\UserController@createUser')->name('adduser');
    Route::post('/dashboard/user/store', 'dashboard\UserController@storeUser')->name('storeuser');
    Route::get('/dashboard/user/store/{id}', 'dashboard\UserController@editUser')->name('edituser');
    Route::post('/dashboard/user/store/update/{id}', 'dashboard\UserController@storeUser')->name('updateuser');
    Route::get('/dashboard/user/store/destroy/{id}', 'dashboard\UserController@deleteUser')->name('deleteuser');

    Route::get('/dashboard/user/store/assign/{id}', 'dashboard\UserController@listUserTask')->name('listusertask');
    Route::post('/dashboard/user/store/storetask', 'dashboard\UserController@storeUserTask')->name('storeusertask');


    Route::get('/dashboard/task/', 'dashboard\TaskController@listTask')->name('create');
    Route::get('/dashboard/task/create', 'dashboard\TaskController@createTask')->name('createtask');
//    Route::post('/dashboard/task/store', 'dashboard\TaskController@storeTask')->name('storetask');
    Route::get('/dashboard/task/edit/{id}', 'dashboard\TaskController@editTask')->name('edittask');
    Route::get('/dashboard/task/forward/{id}', 'dashboard\TaskController@forwardTask')->name('forwardtask');
    Route::post('/dashboard/task/forward/{id}', 'dashboard\TaskController@forwardTaskStore')->name('forwardtaskstore');
    Route::get('/dashboard/task/changeuser/{id}', 'dashboard\TaskController@changeUserTask')->name('changeuser');
    Route::post('/dashboard/task/update/{id}', 'dashboard\TaskController@storeTask')->name('updatetask');
    Route::post('/dashboard/task/storetaskanddetails', 'dashboard\TaskController@storetaskanddetails')->name('storetaskanddetails');


    Route::get('/dashboard/task/draft', 'dashboard\TaskController@listTask')->name('draft');
    Route::get('/dashboard/task/draft/{id}', 'dashboard\TaskController@createDraft')->name('createdraft');
    Route::post('/dashboard/task/store-draft/{id}', 'dashboard\TaskController@storeDraft')->name('storedraft');

    Route::get('/dashboard/task/review', 'dashboard\TaskController@listReview')->name('review-and-approve');
    Route::get('/dashboard/task/review/{id}', 'dashboard\TaskController@createReview')->name('createreview');
    Route::post('/dashboard/task/store-review/{id}', 'dashboard\TaskController@storeReview')->name('storereview');
    Route::get('/dashboard/task/exportinfo', 'dashboard\TaskController@exportInfo')->name('export');
    Route::get('/dashboard/task/view/{id}', 'dashboard\TaskController@showComments')->name('view-task');
    Route::get('/dashboard/task/store-comment', 'dashboard\TaskController@storeCommentDetails')->name('store-comment');

    //Task type
    Route::get('/dashboard/task-type/', 'dashboard\TaskTypeController@listTaskType')->name('tasktypelist');
    Route::get('/dashboard/task-type/add', 'dashboard\TaskTypeController@createTaskType')->name('addtasktype');
    Route::post('/dashboard/task-type/store', 'dashboard\TaskTypeController@storeTaskType')->name('storetasktype');
    Route::get('/dashboard/task-type/{id}', 'dashboard\TaskTypeController@editTasktype')->name('edittasktype');
    Route::post('/dashboard/task-type/update/{id}', 'dashboard\TaskTypeController@storeTaskType')->name('updatetasktype');
    Route::get('/dashboard/task-type/destroy/{id}', 'dashboard\TaskTypeController@deleteTasktype')->name('deletetasktype');
    //Menu Controller
    Route::get('dashboard/menu', 'dashboard\MenuController@index');
    Route::get('dashboard/menu/add', 'dashboard\MenuController@create');
    Route::post('dashboard/menu/add', 'dashboard\MenuController@postCreate');
    Route::get('dashboard/menu/edit/{menuId}', 'dashboard\MenuController@update');
    Route::post('dashboard/menu/edit', 'dashboard\MenuController@postUpdate');
    Route::get('dashboard/menu/remove/{menuId}', 'dashboard\MenuController@delete');

    //UserType Controller
    Route::get('dashboard/usertype', 'dashboard\UserTypeController@index');
    Route::get('dashboard/usertype/add', 'dashboard\UserTypeController@create');
    Route::post('dashboard/usertype/add', 'dashboard\UserTypeController@postCreate');
    Route::get('dashboard/usertype/edit/{usertypeId}', 'dashboard\UserTypeController@update');
    Route::post('dashboard/usertype/edit', 'dashboard\UserTypeController@postUpdate');
    Route::get('dashboard/usertype/remove/{usertypeId}', 'dashboard\UserTypeController@delete');

    //UserMenuType Controller
    Route::get('dashboard/usertype/policy/{userTypeId}', 'dashboard\UserController@policy');
    Route::post('dashboard/usertype/policy', 'dashboard\UserController@postPolicy');
});
