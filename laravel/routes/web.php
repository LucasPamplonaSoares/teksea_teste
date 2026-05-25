<?php
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ComunicadosController;
use App\Http\Controllers\GaleriasController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\BuscaController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\UsuariosController;
use App\Http\Controllers\Admin\AdmSectorController;
use App\Http\Controllers\Admin\AdmDocumentsController;
use App\Http\Controllers\Admin\AdmRamaisController;
use App\Http\Controllers\Admin\AdmBlogController;
use App\Http\Controllers\Admin\AdmGalleryImagesController;
use App\Http\Controllers\Admin\AdmAvisosController;
use App\Http\Controllers\Admin\AdmEventosController;
use App\Http\Controllers\Manager\ManagerController;
use App\Http\Controllers\Manager\ManagerDocumentsController;
use App\Http\Controllers\Manager\ManagerAvisosController;
use App\Http\Controllers\Manager\ManagerUsuariosController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserDocumentsController;
use App\Http\Controllers\User\UserUsuariosController;
use Illuminate\Support\Facades\Route;


Route::get('/', [SiteController::class, 'index'])->name('index');
Route::get('/comunicados', [ComunicadosController::class, 'comunicados'])->name('comunicados');
Route::get('/comunicados/{slug}', [ComunicadosController::class, 'show'])->name('comunicados.show');
Route::get('/galerias', [GaleriasController::class, 'index'])->name('galerias');
Route::get('/galerias/{gallery}', [GaleriasController::class, 'show'])->name('galerias.show');
Route::get('/noticias', [NewsController::class, 'index'])->name('noticias');
Route::get('/noticias/{slug}', [NewsController::class, 'show'])->name('noticias.show');
Route::get('/ramais', [SiteController::class, 'ramais'])->name('ramais');
Route::get('/buscar', [BuscaController::class, 'index'])->name('busca');

Auth::routes();

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('users', UsuariosController::class);
    Route::resource('sectors', AdmSectorController::class);
    Route::resource('documents', AdmDocumentsController::class);
    Route::resource('extensions', AdmRamaisController::class);
    Route::resource('blog', AdmBlogController::class);
    Route::resource('gallery', AdmGalleryImagesController::class);
    Route::delete('gallery/images/{image}', [AdmGalleryImagesController::class, 'destroyImage'])->name('gallery.images.destroy');
    Route::resource('warnings', AdmAvisosController::class);
    Route::resource('events', AdmEventosController::class);
});

Route::middleware(['auth', 'role:manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'index'])->name('manager.dashboard');
    Route::resource('documentos', ManagerDocumentsController::class);
    Route::resource('avisos', ManagerAvisosController::class);
    Route::resource('usuarios', ManagerUsuariosController::class);
});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/setor/{id}/documentacao', [UserDocumentsController::class, 'index'])->name('setor');
    Route::post('/documentacao/register-view', [UserDocumentsController::class, 'registerView'])
    ->name('documents.register.view');
    Route::get('/documentacao/check-view/{document}', [UserDocumentsController::class, 'checkView'])
    ->name('documents.check.view');


    Route::get('/minha-conta', [UserUsuariosController::class, 'edit'])->name('minha-conta');
    Route::post('minha-conta/salvar', [UserUsuariosController::class, 'update'])
    ->name('MinhaContaSalvar');
});
