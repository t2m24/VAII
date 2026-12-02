<?php

namespace App\Controllers;

use App\Models\Album;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AlbumController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'show'], true)) {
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

            $album = Album::getOne($request->get('id'));
            return $album !== null && $album->user_id !== null
                && (int)$album->user_id === (int)$identity->id;
        }

        return false;
    }

    public function index(Request $request): Response
    {
        $albums = Album::getAll(orderBy: 'title ASC');
        return $this->html(compact('albums'));
    }

    public function show(Request $request): Response
    {
        $album = Album::getOne($request->get('id'));
        if ($album === null) {
            return $this->redirect($this->url('album.index'));
        }

        $songs = $album->getSongs();
        return $this->html(compact('album', 'songs'));
    }

    public function create(Request $request): Response
    {
        return $this->html([
            'album' => new Album(),
            'formAction' => $this->url('album.store'),
            'formTitle' => 'Pridanie nového albumu',
        ], 'form');
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('album.create'));
        }

        $album = new Album();
        $album->setFromRequest($request, ['title', 'artist']);
        $releaseYear = $request->post('release_year');
        $album->release_year = is_scalar($releaseYear) && $releaseYear !== ''
            ? (int)$releaseYear
            : null;
        $album->user_id = $this->user->getIdentity()->id;
        $album->save();

        return $this->redirect($this->url('album.index'));
    }

    public function edit(Request $request): Response
    {
        $album = Album::getOne($request->get('id'));
        if ($album === null) {
            return $this->redirect($this->url('album.index'));
        }

        return $this->html([
            'album' => $album,
            'formAction' => $this->url('album.update', ['id' => $album->id]),
            'formTitle' => 'Úprava albumu',
        ], 'form');
    }

    public function update(Request $request): Response
    {
        $album = Album::getOne($request->get('id'));
        if ($album === null) {
            return $this->redirect($this->url('album.index'));
        }

        if (!$request->isPost()) {
            return $this->redirect($this->url('album.edit', ['id' => $album->id]));
        }

        $album->setFromRequest($request, ['title', 'artist']);
        $releaseYear = $request->post('release_year');
        $album->release_year = is_scalar($releaseYear) && $releaseYear !== ''
            ? (int)$releaseYear
            : null;
        $album->save();

        return $this->redirect($this->url('album.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('album.index'));
        }

        $album = Album::getOne($request->get('id'));
        if ($album !== null) {
            $album->delete();
        }

        return $this->redirect($this->url('album.index'));
    }
}
