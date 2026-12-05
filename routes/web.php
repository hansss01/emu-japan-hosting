<?php

use Core\Router;

/*
|--------------------------------------------------------------------------
| 1. HOME & DASHBOARD
|--------------------------------------------------------------------------
*/
Router::get('', 'DashboardController@index');
Router::get('dashboard', 'DashboardController@index');

/*
|--------------------------------------------------------------------------
| 2. INFORMASI PLATFORM (ABOUT & CONTACT)
|--------------------------------------------------------------------------
*/
Router::get('about', 'AboutController@index');
Router::get('contact', 'ContactController@index');
Router::post('contact/send', 'ContactController@send');
Router::get('faq', 'pages/faq/index.php');

/*
|--------------------------------------------------------------------------
| 3. AUTHENTICATION (LOGIN, REGISTER, LOGOUT, GOOGLE OAUTH)
|--------------------------------------------------------------------------
*/
Router::get('login', 'AuthController@index');
Router::post('login', 'AuthController@login');
Router::get('register', 'AuthController@showRegister');
Router::post('register', 'AuthController@register');
Router::get('logout', 'AuthController@logout');

Router::get('auth/google', 'AuthController@redirectToGoogle');
Router::get('google-callback', 'AuthController@handleGoogleCallback');
Router::get('login', 'AuthController@index');
Router::post('login', 'AuthController@login');

Router::get('test-auth', 'AuthController@testAuth');
/*
|--------------------------------------------------------------------------
| 4. PROFILE & ACHIEVEMENTS
|--------------------------------------------------------------------------
*/
Router::get('profile', 'ProfileController@index');
Router::get('profile/edit', 'ProfileController@edit');
Router::post('profile/update', 'ProfileController@update');
Router::post('profile/password', 'ProfileController@updatePassword');
Router::post('profile/delete', 'ProfileController@deleteAccount');
Router::get('achievements', 'AchievementsController@index');

/*
|--------------------------------------------------------------------------
| 5. MATERI PEMBELAJARAN (MATERIALS)
|--------------------------------------------------------------------------
*/
Router::get('materials', 'MaterialController@index');

// Route Kategori / Modul Pembelajaran (Wajib di atas materials/{slug})
Router::get('materials/category/{slug}', 'MaterialController@category');

// Route Aksi & Detail Materi
Router::post('materials/{slug}/complete', 'MaterialController@complete');
Router::get('materials/{slug}', 'MaterialController@show');

/*
|--------------------------------------------------------------------------
| 6. KUIS (QUIZ)
|--------------------------------------------------------------------------
*/
Router::get('quiz', 'QuizController@index');
Router::get('quiz/list', 'QuizController@list');
Router::get('quiz/category/{slug}', 'QuizController@category'); // Navigasi dari Bento Card Kategori

// Sesi Pengerjaan & Submisi
Router::get('quiz/{slug}/start', 'QuizController@start');
Router::get('quiz/start/{slug}', 'QuizController@start'); 
Router::get('quiz/attempt/{attemptId}', 'QuizController@attempt');
Router::post('quiz/{slug}/submit', 'QuizController@submit');
Router::post('quiz/submit/{slug}', 'QuizController@submit');
Router::post('quiz/submit', 'QuizController@submit');

// Hasil Kuis
Router::get('quiz/result/{attemptId}', 'QuizController@result');
Router::get('quiz/{slug}/result/{attemptId}', 'QuizController@result');

// WILDCARD ROUTE (Harus di paling bawah dari grup quiz)
Router::get('quiz/{slug}', 'QuizController@show');

/*
|--------------------------------------------------------------------------
| 7. FLASHCARD
|--------------------------------------------------------------------------
*/
Router::get('flashcard', 'FlashcardController@index');
Router::get('flashcard/card', 'FlashcardController@card');
Router::post('flashcard/card', 'FlashcardController@card');
Router::get('flashcard/reset', 'FlashcardController@reset');
Router::post('flashcard/reset', 'FlashcardController@reset');
Router::get('flashcard/reset-progress', 'FlashcardController@reset');
Router::post('flashcard/reset-progress', 'FlashcardController@reset');
Router::get('flashcard/toggle-complete/{id}', 'FlashcardController@toggleComplete');
Router::post('flashcard/toggle-complete/{id}', 'FlashcardController@toggleComplete');

/*
|--------------------------------------------------------------------------
| 8. CONVERSATION & HOW-TO
|--------------------------------------------------------------------------
*/
Router::get('conversation', 'ConversationController@index');
Router::get('conversation/{id}', 'ConversationController@show');
Router::post('conversation/{id}/complete', 'ConversationController@complete');

Router::get('how-to', 'HowToController@index');
Router::get('how-to/{slug}', 'HowToController@detail');
Router::post('how-to/{id}/toggle-complete', 'HowToController@toggleComplete');
Router::post('how-to/{slug}/complete', 'HowToController@toggleComplete');

/*
|--------------------------------------------------------------------------
| 9. DICTIONARY & CHARACTERS
|--------------------------------------------------------------------------
*/
Router::get('dictionary', 'DictionaryController@index');
Router::get('dictionary/random', 'DictionaryController@random');
Router::post('dictionary/{id}/toggle-complete', 'DictionaryController@toggleComplete');

Router::get('huruf-hiragana', 'CharacterController@hiragana');
Router::get('huruf-katakana', 'CharacterController@katakana');
Router::post('characters/toggle-learned', 'CharacterController@toggleLearned');
Router::post('characters/toggleLearned', 'CharacterController@toggleLearned');
Router::post('characters/reset', 'CharacterController@resetLearned');

/*
|--------------------------------------------------------------------------
| 10. ARTICLES
|--------------------------------------------------------------------------
*/
Router::get('articles', 'ArticlesController@index');
Router::get('articles/{slug}', 'ArticlesController@show');
Router::post('articles/{id}/toggle-complete', 'ArticlesController@toggleComplete');
Router::get('article', 'ArticlesController@index');
Router::get('article/{slug}', 'ArticlesController@show');

/*
|--------------------------------------------------------------------------
| 11. PANEL ADMIN (NAMESPACE: App\Controllers\Admin)
|--------------------------------------------------------------------------
*/
// Dashboard & Analytics
Router::get('admin', 'Admin\DashboardController@index');
Router::get('admin/dashboard', 'Admin\DashboardController@index');
Router::get('admin/analytics', 'Admin\AnalyticsController@index');
Router::get('admin/settings', 'Admin\SettingsController@index');
Router::post('admin/settings/update', 'Admin\SettingsController@update');

// Users Management
Router::get('admin/users', 'Admin\UsersController@index');
Router::get('admin/users/create', 'Admin\UsersController@create');
Router::post('admin/users/create', 'Admin\UsersController@store');
Router::get('admin/users/{id}/show', 'Admin\UsersController@show');
Router::get('admin/users/{id}/edit', 'Admin\UsersController@edit');
Router::post('admin/users/{id}/edit', 'Admin\UsersController@update');
Router::post('admin/users/{id}/delete', 'Admin\UsersController@delete');

// =========================================================================
// MATERIALS MANAGEMENT
// =========================================================================
Router::get('admin/materials', 'Admin\MaterialsController@index');
Router::get('admin/materials/create', 'Admin\MaterialsController@create');
Router::post('admin/materials/create', 'Admin\MaterialsController@store');

// API Endpoint untuk Drag & Drop Sort Order Preview
Router::get('admin/materials/api/scope-materials', 'Admin\MaterialsController@getScopeMaterialsApi');

Router::get('admin/materials/{id}/show', 'Admin\MaterialsController@show');
Router::get('admin/materials/{id}/edit', 'Admin\MaterialsController@edit');
Router::post('admin/materials/{id}/edit', 'Admin\MaterialsController@update');
Router::post('admin/materials/{id}/delete', 'Admin\MaterialsController@delete');


// =========================================================================
// MATERIAL CATEGORIES MANAGEMENT (Jalur Utama: admin/materials/categories)
// =========================================================================
Router::get('admin/materials/categories', 'Admin\MaterialCategoriesController@index');
Router::get('admin/materials/categories/create', 'Admin\MaterialCategoriesController@create');
Router::post('admin/materials/categories/create', 'Admin\MaterialCategoriesController@store');

// API Endpoint untuk Preview Sort Order Kategori
Router::get('admin/materials/categories/api/scope-categories', 'Admin\MaterialCategoriesController@getScopeCategoriesApi');

Router::get('admin/materials/categories/{id}/edit', 'Admin\MaterialCategoriesController@edit');
Router::post('admin/materials/categories/{id}/edit', 'Admin\MaterialCategoriesController@update');
Router::post('admin/materials/categories/{id}/delete', 'Admin\MaterialCategoriesController@delete');


// =========================================================================
// ALIAS ROUTE (Mencegah 404 Not Found untuk URL: admin/material-categories)
// =========================================================================
Router::get('admin/material-categories', 'Admin\MaterialCategoriesController@index');
Router::get('admin/material-categories/create', 'Admin\MaterialCategoriesController@create');
Router::post('admin/material-categories/create', 'Admin\MaterialCategoriesController@store');
Router::get('admin/material-categories/{id}/edit', 'Admin\MaterialCategoriesController@edit');
Router::post('admin/material-categories/{id}/edit', 'Admin\MaterialCategoriesController@update');
Router::post('admin/material-categories/{id}/delete', 'Admin\MaterialCategoriesController@delete');

// Quizzes & Categories
Router::get('admin/quiz-categories', 'Admin\QuizCategoriesController@index');
Router::get('admin/quiz-categories/create', 'Admin\QuizCategoriesController@create');
Router::post('admin/quiz-categories/create', 'Admin\QuizCategoriesController@store');
Router::get('admin/quiz-categories/api/scope-categories', 'Admin\QuizCategoriesController@getScopeCategoriesApi');
Router::get('admin/quiz-categories/{id}/edit', 'Admin\QuizCategoriesController@edit');
Router::post('admin/quiz-categories/{id}/edit', 'Admin\QuizCategoriesController@update');
Router::post('admin/quiz-categories/{id}/delete', 'Admin\QuizCategoriesController@delete');

Router::get('admin/quizzes', 'Admin\QuizzesController@index');
Router::get('admin/quizzes/create', 'Admin\QuizzesController@create');
Router::post('admin/quizzes/create', 'Admin\QuizzesController@store');
Router::get('admin/quizzes/api/scope-quizzes', 'Admin\QuizzesController@getScopeQuizzesApi');
Router::get('admin/quizzes/{id}/show', 'Admin\QuizzesController@show');
Router::get('admin/quizzes/{id}/edit', 'Admin\QuizzesController@edit');
Router::post('admin/quizzes/{id}/edit', 'Admin\QuizzesController@update');
Router::post('admin/quizzes/{id}/delete', 'Admin\QuizzesController@delete');
// Route Kelola Pertanyaan Kuis (QuizQuestionsController)
Router::post('admin/quizzes/{quiz_id}/questions/create', 'Admin\QuizQuestionsController@store');
Router::get('admin/quizzes/questions/{id}/edit', 'Admin\QuizQuestionsController@edit');
Router::post('admin/quizzes/questions/{id}/edit', 'Admin\QuizQuestionsController@update');
Router::post('admin/quizzes/questions/{id}/delete', 'Admin\QuizQuestionsController@delete');
// Endpoint AJAX Realtime Switch Toggle Setting (Shuffle Questions / Options)
Router::post('admin/quizzes/{id}/toggle-setting', 'Admin\QuizzesController@toggleSetting');

// Flashcards
Router::get('admin/flashcards', 'Admin\FlashcardsController@index');
Router::get('admin/flashcards/create', 'Admin\FlashcardsController@create');
Router::post('admin/flashcards/create', 'Admin\FlashcardsController@store');
Router::get('admin/flashcards/api/scope-cards', 'Admin\FlashcardsController@getScopeCardsApi');
Router::get('admin/flashcards/{id}/edit', 'Admin\FlashcardsController@edit');
Router::post('admin/flashcards/{id}/edit', 'Admin\FlashcardsController@update');
Router::post('admin/flashcards/{id}/delete', 'Admin\FlashcardsController@delete');

// Dictionary & Categories
Router::get('admin/dictionary', 'Admin\DictionaryController@index');
Router::get('admin/dictionary/create', 'Admin\DictionaryController@create');
Router::post('admin/dictionary/create', 'Admin\DictionaryController@store');
Router::get('admin/dictionary/api/scope-words', 'Admin\DictionaryController@getScopeWordsApi');
Router::get('admin/dictionary/{id}/edit', 'Admin\DictionaryController@edit');
Router::post('admin/dictionary/{id}/edit', 'Admin\DictionaryController@update');
Router::post('admin/dictionary/{id}/delete', 'Admin\DictionaryController@delete');

Router::get('admin/dictionary/categories', 'Admin\DictionaryCategoriesController@index');
Router::get('admin/dictionary/categories/create', 'Admin\DictionaryCategoriesController@create');
Router::post('admin/dictionary/categories/create', 'Admin\DictionaryCategoriesController@store');
Router::get('admin/dictionary/categories/api/scope-categories', 'Admin\DictionaryCategoriesController@getScopeCategoriesApi');
Router::get('admin/dictionary/categories/{id}/edit', 'Admin\DictionaryCategoriesController@edit');
Router::post('admin/dictionary/categories/{id}/edit', 'Admin\DictionaryCategoriesController@update');
Router::post('admin/dictionary/categories/{id}/delete', 'Admin\DictionaryCategoriesController@delete');

// How-To, Conversations, Articles
Router::get('admin/howto', 'Admin\HowToController@index');
Router::get('admin/howto/create', 'Admin\HowToController@create');
Router::post('admin/howto/create', 'Admin\HowToController@store');
Router::get('admin/howto/api/scope-items', 'Admin\HowToController@getScopeItemsApi');
Router::get('admin/howto/{id}/edit', 'Admin\HowToController@edit');
Router::post('admin/howto/{id}/edit', 'Admin\HowToController@update');
Router::post('admin/howto/{id}/delete', 'Admin\HowToController@delete');

Router::get('admin/conversations', 'Admin\ConversationsController@index');
Router::get('admin/conversations/create', 'Admin\ConversationsController@create');
Router::post('admin/conversations/create', 'Admin\ConversationsController@store');
Router::get('admin/conversations/api/scope-items', 'Admin\ConversationsController@getScopeItemsApi');
Router::get('admin/conversations/{id}/edit', 'Admin\ConversationsController@edit');
Router::post('admin/conversations/{id}/edit', 'Admin\ConversationsController@update');
Router::post('admin/conversations/{id}/delete', 'Admin\ConversationsController@delete');

Router::get('admin/articles', 'Admin\ArticlesController@index');
Router::get('admin/articles/create', 'Admin\ArticlesController@create');
Router::post('admin/articles/create', 'Admin\ArticlesController@store');
Router::get('admin/articles/api/scope-items', 'Admin\ArticlesController@getScopeItemsApi');
Router::get('admin/articles/{id}/edit', 'Admin\ArticlesController@edit');
Router::post('admin/articles/{id}/edit', 'Admin\ArticlesController@update');
Router::post('admin/articles/{id}/delete', 'Admin\ArticlesController@delete');

Router::get('test-auth', 'AuthController@testAuth');