<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_youtube_ids_are_extracted_from_common_link_formats(): void
    {
        foreach ([
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://youtu.be/dQw4w9WgXcQ?si=abc',
            'https://www.youtube.com/shorts/dQw4w9WgXcQ',
            'https://m.youtube.com/watch?feature=share&v=dQw4w9WgXcQ',
        ] as $url) {
            $this->assertSame('dQw4w9WgXcQ', Video::youtubeId($url), $url);
        }

        $this->assertNull(Video::youtubeId('https://example.com/watch?v=dQw4w9WgXcQ'));
    }

    public function test_a_youtube_video_can_be_added_and_is_shown_on_the_sfec_page(): void
    {
        $this->actingAs($this->userWithRole())
            ->post(route('videos.store'), [
                'title' => 'Démo Factura',
                'source' => 'youtube',
                'url' => 'https://youtu.be/dQw4w9WgXcQ',
                'is_published' => '1',
            ])
            ->assertRedirect(route('videos.index'));

        $this->get(route('sfec'))
            ->assertOk()
            ->assertSee('Démo Factura')
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    }

    public function test_an_invalid_youtube_link_is_rejected(): void
    {
        $this->actingAs($this->userWithRole())
            ->post(route('videos.store'), [
                'title' => 'Mauvais lien',
                'source' => 'youtube',
                'url' => 'https://example.com/video',
            ])
            ->assertSessionHasErrors('url');

        $this->assertDatabaseCount('videos', 0);
    }

    public function test_a_facebook_link_must_come_from_facebook(): void
    {
        $user = $this->userWithRole();

        $this->actingAs($user)
            ->post(route('videos.store'), ['title' => 'FB', 'source' => 'facebook', 'url' => 'https://example.com/v'])
            ->assertSessionHasErrors('url');

        $this->actingAs($user)
            ->post(route('videos.store'), ['title' => 'FB', 'source' => 'facebook', 'url' => 'https://www.facebook.com/topinfo/videos/123'])
            ->assertSessionHasNoErrors();
    }

    public function test_a_video_file_is_stored_and_deleted_with_the_video(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole())
            ->post(route('videos.store'), [
                'title' => 'Terminal en magasin',
                'source' => 'fichier',
                'video_file' => UploadedFile::fake()->create('demo.mp4', 2048, 'video/mp4'),
                'is_published' => '1',
            ])
            ->assertSessionHasNoErrors();

        $video = Video::firstOrFail();
        Storage::disk('public')->assertExists($video->file_path);

        $this->delete(route('videos.destroy', $video->id));

        Storage::disk('public')->assertMissing($video->file_path);
        $this->assertDatabaseCount('videos', 0);
    }

    public function test_unpublished_videos_and_empty_section_are_hidden(): void
    {
        Video::create(['title' => 'Brouillon', 'source' => 'youtube', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'is_published' => false]);

        $this->get(route('sfec'))
            ->assertOk()
            ->assertDontSee('Brouillon')
            ->assertDontSee('Vidéos et démonstrations');
    }

    public function test_guests_cannot_manage_videos(): void
    {
        $this->get(route('videos.index'))->assertRedirect(route('login'));
    }
}
