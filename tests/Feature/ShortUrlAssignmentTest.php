<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortUrlAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_member_can_create_short_urls(): void
    {
        $company = Company::factory()->create();
        $admin = User::factory()->admin()->for($company)->create();
        $member = User::factory()->member()->for($company)->create();

        $this->actingAs($admin)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com/admin'])
            ->assertRedirect();

        $this->actingAs($member)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com/member'])
            ->assertRedirect();

        $this->assertDatabaseHas('short_urls', ['original_url' => 'https://example.com/admin']);
        $this->assertDatabaseHas('short_urls', ['original_url' => 'https://example.com/member']);
    }

    public function test_super_admin_cannot_create_short_urls(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    public function test_super_admin_can_see_urls_for_every_company(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $firstUrl = ShortUrl::factory()->create(['original_url' => 'https://first.test']);
        $secondUrl = ShortUrl::factory()->create(['original_url' => 'https://second.test']);

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($firstUrl->original_url)
            ->assertSee($secondUrl->original_url);
    }

    public function test_admin_can_only_see_urls_created_in_their_company(): void
    {
        $company = Company::factory()->create();
        $otherCompany = Company::factory()->create();
        $admin = User::factory()->admin()->for($company)->create();
        $ownCompanyUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => User::factory()->for($company)->create()->id,
            'original_url' => 'https://own-company.test',
        ]);
        $otherCompanyUrl = ShortUrl::factory()->create([
            'company_id' => $otherCompany->id,
            'user_id' => User::factory()->for($otherCompany)->create()->id,
            'original_url' => 'https://other-company.test',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($ownCompanyUrl->original_url)
            ->assertDontSee($otherCompanyUrl->original_url);
    }

    public function test_member_can_only_see_urls_created_by_themself(): void
    {
        $company = Company::factory()->create();
        $member = User::factory()->member()->for($company)->create();
        $otherMember = User::factory()->member()->for($company)->create();
        $ownUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://mine.test',
        ]);
        $otherUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $otherMember->id,
            'original_url' => 'https://not-mine.test',
        ]);

        $this->actingAs($member)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($ownUrl->original_url)
            ->assertDontSee($otherUrl->original_url);
    }

    public function test_dashboard_can_filter_short_urls_by_period(): void
    {
        $company = Company::factory()->create();
        $admin = User::factory()->admin()->for($company)->create();
        $member = User::factory()->member()->for($company)->create();
        $todayUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://today.test',
            'created_at' => now(),
        ]);
        $olderUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://older.test',
            'created_at' => now()->subDays(10),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard', ['period' => 'today']))
            ->assertOk()
            ->assertSee($todayUrl->original_url)
            ->assertDontSee($olderUrl->original_url);
    }

    public function test_download_exports_filtered_short_urls_for_the_signed_in_user(): void
    {
        $company = Company::factory()->create();
        $otherCompany = Company::factory()->create();
        $admin = User::factory()->admin()->for($company)->create();
        $member = User::factory()->member()->for($company)->create();
        $includedUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://included-download.test',
            'created_at' => now(),
        ]);
        $oldUrl = ShortUrl::factory()->create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://old-download.test',
            'created_at' => now()->subMonth(),
        ]);
        $otherCompanyUrl = ShortUrl::factory()->create([
            'company_id' => $otherCompany->id,
            'user_id' => User::factory()->for($otherCompany)->create()->id,
            'original_url' => 'https://other-company-download.test',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->get(route('short-urls.download', ['period' => 'today']))
            ->assertOk()
            ->assertDownload();

        $csv = $response->streamedContent();

        $this->assertStringContainsString($includedUrl->original_url, $csv);
        $this->assertStringNotContainsString($oldUrl->original_url, $csv);
        $this->assertStringNotContainsString($otherCompanyUrl->original_url, $csv);
    }

    public function test_short_urls_are_publicly_resolvable_and_redirect_to_original_url(): void
    {
        $shortUrl = ShortUrl::factory()->create([
            'code' => 'abc1234',
            'original_url' => 'https://example.com/landing',
        ]);

        $this->get(route('short-urls.redirect', $shortUrl->code))
            ->assertRedirect('https://example.com/landing');

        $this->assertSame(1, $shortUrl->fresh()->visits);
    }
}
