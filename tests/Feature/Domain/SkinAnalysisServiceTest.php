<?php

namespace Tests\Feature\Domain;

use App\Models\User;
use App\Models\UserSkinProfile;
use App\Services\Skin\SkinAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Equivalence partitioning + edge cases for skin-type
 * classification (determineSkinType via analyzeAndSaveProfile)
 * and concern keyword mapping, per docs/refactor/04-testing-piramida.md
 * Tingkat 1.
 */
class SkinAnalysisServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function analyze(array $overrides = [])
    {
        return app(SkinAnalysisService::class)->analyzeAndSaveProfile(
            $this->user,
            array_merge(['answers' => []], $overrides)
        );
    }

    public function test_majority_answer_a_classifies_as_dry_skin(): void
    {
        $profile = $this->analyze(['answers' => ['A', 'A', 'B']]);

        $this->assertSame('Dry Skin', $profile->skin_type);
    }

    public function test_majority_answer_b_classifies_as_normal_skin(): void
    {
        $profile = $this->analyze(['answers' => ['B', 'B', 'A']]);

        $this->assertSame('Normal Skin', $profile->skin_type);
    }

    public function test_majority_answer_c_classifies_as_oily_skin(): void
    {
        $profile = $this->analyze(['answers' => ['C', 'C', 'C', 'D']]);

        $this->assertSame('Oily Skin', $profile->skin_type);
    }

    public function test_majority_answer_d_classifies_as_combination_skin(): void
    {
        $profile = $this->analyze(['answers' => ['D', 'D', 'A']]);

        $this->assertSame('Combination Skin', $profile->skin_type);
    }

    public function test_empty_answers_default_to_normal_skin(): void
    {
        $profile = $this->analyze(['answers' => []]);

        $this->assertSame('Normal Skin', $profile->skin_type);
    }

    public function test_unknown_answer_key_defaults_to_normal_skin(): void
    {
        $profile = $this->analyze(['answers' => ['X', 'X', 'Y']]);

        $this->assertSame('Normal Skin', $profile->skin_type);
    }

    public function test_tied_answers_resolve_to_first_max_key(): void
    {
        // array_count_values preserves first-seen order; max() pool
        // picks the first key holding the maximum count.
        $profile = $this->analyze(['answers' => ['C', 'A', 'C', 'A']]);

        $this->assertSame('Oily Skin', $profile->skin_type);
    }

    public function test_concerns_merge_checkbox_and_keyword_mapping_without_duplicates(): void
    {
        $profile = $this->analyze([
            'answers' => ['B'],
            'concerns' => ['Acne'],
            'custom_concern' => 'Kulit berjerawat dan kusam sekali',
        ]);

        $this->assertContains('Acne', $profile->skin_concerns);
        $this->assertCount(
            count($profile->skin_concerns),
            array_unique($profile->skin_concerns),
            'concerns must be deduplicated'
        );
    }

    public function test_reanalysis_updates_existing_profile_instead_of_duplicating(): void
    {
        $this->analyze(['answers' => ['A']]);
        $profile = $this->analyze(['answers' => ['C', 'C']]);

        $this->assertSame('Oily Skin', $profile->fresh()->skin_type);
        $this->assertSame(1, UserSkinProfile::where('user_id', $this->user->id)->count());
    }
}
