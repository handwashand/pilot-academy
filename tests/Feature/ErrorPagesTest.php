<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.debug' => false]);
        Route::middleware('web')->get('/_error/{code}', fn (int $code) => abort($code));
    }

    public static function pages(): array
    {
        return [
            '403' => [403, "This page isn't open to you"],
            '404' => [404, "We can't find that page"],
            '419' => [419, 'Your page timed out'],
            '429' => [429, 'Too many tries'],
            '500' => [500, 'Something went wrong on our side'],
            '503' => [503, "We're updating the academy"],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_error_has_its_own_academy_page(int $code, string $heading): void
    {
        $this->get("/_error/{$code}")
            ->assertStatus($code)
            ->assertSee($heading)
            ->assertSee('img/pilot-logo.png', false);
    }

    public function test_the_server_error_page_never_queries_the_database(): void
    {
        $queries = 0;
        DB::listen(function () use (&$queries) {
            $queries++;
        });

        $html = view('errors.500')->render().view('errors.503')->render();

        $this->assertSame(0, $queries);
        $this->assertStringContainsString('Something went wrong on our side', $html);
        $this->assertStringContainsString('Try again', $html);
    }

    public function test_the_server_error_page_follows_the_language(): void
    {
        app()->setLocale('ru');

        $this->assertStringContainsString('Что-то пошло не так на нашей стороне', view('errors.500')->render());
    }

    public function test_laravels_own_pages_still_render(): void
    {
        $this->get('/_error/401')->assertStatus(401)->assertSee('Unauthorized');
    }
}
