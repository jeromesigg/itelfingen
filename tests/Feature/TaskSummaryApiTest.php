<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Anzahl offener Aufgaben für die Ulanzi-Uhr (GET /api/tasks/summary, Middleware clock_token).
 * Welche Buchungen als Aufgabe zählen, prüft BookingChecksTest.
 */
class TaskSummaryApiTest extends TestCase
{
    private const URI = '/api/tasks/summary';

    public function test_returns_red_summary_with_urgent_task_and_no_names(): void
    {
        Event::factory()->create(['name' => 'Muster']);
        Contact::factory()->create(['name' => 'Anna Beispiel']);

        $response = $this->withToken('test-clock-token')->getJson(self::URI);

        // Neue Buchung ist dringend, die Anfrage nicht. Namen dürfen die Uhr nicht erreichen.
        $response->assertOk()->assertExactJson(['text' => '2', 'color' => '#FF0000', 'total' => 2, 'urgent' => 1]);
    }

    public function test_returns_orange_summary_with_only_non_urgent_tasks(): void
    {
        Contact::factory()->create();

        $response = $this->withToken('test-clock-token')->getJson(self::URI);

        $response->assertOk()->assertExactJson(['text' => '1', 'color' => '#FFA500', 'total' => 1, 'urgent' => 0]);
    }

    public function test_returns_green_summary_without_tasks(): void
    {
        $response = $this->withToken('test-clock-token')->getJson(self::URI);

        $response->assertOk()->assertExactJson(['text' => '0', 'color' => '#00FF00', 'total' => 0, 'urgent' => 0]);
    }

    /** @return array<string, array{0: array<string, string>}> */
    public static function invalidCredentials(): array
    {
        return [
            'ohne Token' => [[]],
            'falscher Token' => [['Authorization' => 'Bearer geraten']],
            'API-Token von Kalender und Telefonanlage' => [['Authorization' => 'Bearer test-api-token']],
        ];
    }

    /**
     * @param  array<string, string>  $headers
     */
    #[DataProvider('invalidCredentials')]
    public function test_returns_401_with_invalid_token(array $headers): void
    {
        Contact::factory()->create();

        $response = $this->getJson(self::URI, $headers);

        $response->assertUnauthorized();
        $this->assertSame('Token is not valid', $response->json());
    }

    public function test_returns_401_without_configured_token(): void
    {
        config(['app.clock_token' => null]);

        $this->withToken('')->getJson(self::URI)->assertUnauthorized();
    }
}
