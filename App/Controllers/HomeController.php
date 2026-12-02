<?php

namespace App\Controllers;

use App\Models\Album;
use App\Models\Song;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes public actions for the catalogue and song detail pages. It provides a mechanism for
 * authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * Public actions are listed explicitly; write actions require the record owner or an admin.
     *
     * @param string $action The action name to authorize.
     * @return bool Whether the current user can access this action.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'song', 'contact'], true)) {
            return true;
        }

        if (in_array($action, ['create', 'store'], true)) {
            return $this->user->isLoggedIn();
        }

        if (in_array($action, ['edit', 'update', 'delete'], true)) {
            $identity = $this->user->getIdentity();
            if (!$identity instanceof User) {
                return false;
            }
            if ($identity->getRole() === 'admin') {
                return true;
            }

            $song = Song::getOne($request->get('id'));
            return $song !== null && $song->user_id !== null
                && (int)$song->user_id === (int)$identity->id;
        }

        return false;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        $songs = Song::getAll(orderBy: 'created_at DESC');
        return $this->html(compact('songs'));
    }

    public function contact(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Displays the song detail page.
     *
     * @return Response The response object containing the rendered HTML for the song detail page.
     */
    public function song(Request $request): Response
    {
        $id = $request->get('id');
        $song = $id !== null
            ? Song::getOne($id)
            : (Song::getAll(orderBy: 'id ASC', limit: 1)[0] ?? null);
        if ($song === null) {
            return $this->redirect($this->url('home.index'));
        }

        return $this->html(compact('song'));
    }

    public function create(Request $request): Response
    {
        return $this->html([
            'song' => new Song(),
            'albums' => Album::getAll(orderBy: 'title ASC'),
            'formAction' => $this->url('home.store'),
            'formTitle' => 'Pridanie novej skladby',
        ], 'form');
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.create'));
        }

        $song = new Song();
        $song->setFromRequest($request, ['title', 'artist', 'genre']);
        $albumId = $request->post('album_id');
        $releaseYear = $request->post('release_year');
        $song->album_id = is_scalar($albumId) && $albumId !== '' ? (int)$albumId : null;
        $song->release_year = is_scalar($releaseYear) && $releaseYear !== '' ? (int)$releaseYear : null;
        $song->user_id = $this->user->getIdentity()->id;
        $song->save();

        return $this->redirect($this->url('home.index'));
    }

    public function edit(Request $request): Response
    {
        $song = Song::getOne($request->get('id'));
        if ($song === null) {
            return $this->redirect($this->url('home.index'));
        }

        return $this->html([
            'song' => $song,
            'albums' => Album::getAll(orderBy: 'title ASC'),
            'formAction' => $this->url('home.update', ['id' => $song->id]),
            'formTitle' => 'Úprava skladby',
        ], 'form');
    }

    public function update(Request $request): Response
    {
        $song = Song::getOne($request->get('id'));
        if ($song === null) {
            return $this->redirect($this->url('home.index'));
        }

        if (!$request->isPost()) {
            return $this->redirect($this->url('home.edit', ['id' => $song->id]));
        }

        $song->setFromRequest($request, ['title', 'artist', 'genre']);
        $albumId = $request->post('album_id');
        $releaseYear = $request->post('release_year');
        $song->album_id = is_scalar($albumId) && $albumId !== '' ? (int)$albumId : null;
        $song->release_year = is_scalar($releaseYear) && $releaseYear !== '' ? (int)$releaseYear : null;
        $song->save();

        return $this->redirect($this->url('home.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.index'));
        }

        $song = Song::getOne($request->get('id'));
        if ($song !== null) {
            $song->delete();
        }

        return $this->redirect($this->url('home.index'));
    }
}
