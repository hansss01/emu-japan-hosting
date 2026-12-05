<?php

namespace App\Controllers;

use App\Models\MaterialModel;
use App\Models\QuizModel;
use App\Models\FlashcardModel;
use App\Models\DictionaryModel;
use App\Models\WebsiteSettingModel;
use Core\Controller;

class AboutController extends Controller
{
    private MaterialModel $material;
    private QuizModel $quiz;
    private FlashcardModel $flashcard;
    private DictionaryModel $dictionary;
    private WebsiteSettingModel $setting;

    public function __construct()
    {
        $this->material   = new MaterialModel();
        $this->quiz       = new QuizModel();
        $this->flashcard  = new FlashcardModel();
        $this->dictionary = new DictionaryModel();
        $this->setting    = new WebsiteSettingModel();
    }

   public function index()
{
    $pageTitle = 'Tentang EMU Japan - Media Pembelajaran Bahasa Jepang';

    // 1. Ambil data statistik internal platform
    $internalStats = [
        'total_materials'    => method_exists($this->material, 'total') ? $this->material->total() : (method_exists($this->material, 'count') ? $this->material->count() : 0),
        'total_quizzes'      => method_exists($this->quiz, 'count') ? $this->quiz->count() : 0,
        'total_flashcards'   => method_exists($this->flashcard, 'count') ? $this->flashcard->count() : 0,
        'total_vocabularies' => method_exists($this->dictionary, 'count') ? $this->dictionary->count() : 0,
    ];

    // 2. Ambil data statistik eksternal & sosmed
    $emuStats = $this->setting->getEmuStats();
    $socials  = $this->setting->getSocials();

    // 3. Panggil stylesheet spesifik halaman About
    $this->addStyle('css/pages/about/index.css');

    // 4. Render View ke lokasi path 'about/index' (di app/Views/about/index.php)
    return $this->render('about/index', compact(
        'pageTitle',
        'internalStats',
        'emuStats',
        'socials'
    ));
}
}