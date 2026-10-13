<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Support\ImageStorage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideoController extends Controller
{
    /** Taille maximale d'un fichier vidéo, en Ko (100 Mo). */
    private const MAX_FILE_KB = 102400;

    public function index()
    {
        $videos = Video::orderBy('position')->latest()->get();

        return view('videos.index', compact('videos'));
    }

    public function create()
    {
        return view('videos.create', ['video' => new Video(['source' => 'youtube', 'is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);

        if ($data['source'] === 'fichier') {
            $data['file_path'] = ImageStorage::store($request->file('video_file'), 'videos');
            $data['url'] = null;
        }

        Video::create($data);

        return redirect()->route('videos.index')->with('success', 'Vidéo ajoutée avec succès');
    }

    public function edit(string $id)
    {
        $video = Video::findOrFail($id);

        return view('videos.edit', compact('video'));
    }

    public function update(Request $request, string $id)
    {
        $video = Video::findOrFail($id);
        $data = $this->validated($request, $video);

        if ($data['source'] === 'fichier') {
            if ($request->hasFile('video_file')) {
                ImageStorage::delete($video->file_path);
                $data['file_path'] = ImageStorage::store($request->file('video_file'), 'videos');
            }
            $data['url'] = null;
        } else {
            // Passage d'un fichier à un lien : on supprime l'ancien fichier
            ImageStorage::delete($video->file_path);
            $data['file_path'] = null;
        }

        $video->update($data);

        return redirect()->route('videos.index')->with('success', 'Vidéo mise à jour avec succès');
    }

    public function destroy(string $id)
    {
        $video = Video::findOrFail($id);
        ImageStorage::delete($video->file_path);
        $video->delete();

        return redirect()->route('videos.index')->with('success', 'Vidéo supprimée avec succès');
    }

    private function validated(Request $request, ?Video $video): array
    {
        $source = $request->input('source');
        $needsFile = $source === 'fichier' && ! $video?->file_path;

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'source'      => ['required', Rule::in(array_keys(Video::SOURCES))],
            'url'         => [
                'nullable',
                Rule::requiredIf(in_array($source, ['youtube', 'facebook'], true)),
                'url',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail) use ($source) {
                    if ($source === 'youtube' && ! Video::youtubeId($value)) {
                        $fail('Ce lien YouTube n\'est pas reconnu. Copiez le lien depuis le bouton « Partager » de la vidéo.');
                    }
                    if ($source === 'facebook' && ! Video::isFacebookUrl($value)) {
                        $fail('Ce lien ne provient pas de Facebook.');
                    }
                },
            ],
            'video_file'  => [
                Rule::requiredIf($needsFile),
                'nullable',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'max:'.self::MAX_FILE_KB,
            ],
            'position'    => 'nullable|integer|min:0|max:9999',
        ], [
            'url.required'          => 'Collez le lien de la vidéo.',
            'video_file.required'   => 'Choisissez un fichier vidéo.',
            'video_file.mimetypes'  => 'Formats acceptés : MP4, WEBM ou MOV.',
            'video_file.max'        => 'La vidéo ne doit pas dépasser 100 Mo.',
            'video_file.uploaded'   => 'Le fichier n\'a pas pu être envoyé : il dépasse probablement la limite du serveur.',
        ]);

        $data['position'] = (int) ($data['position'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');
        unset($data['video_file']);

        return $data;
    }
}
