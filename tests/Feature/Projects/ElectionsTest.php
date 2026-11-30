<?php

use App\Projects\Elections\Models\VotingFinal;
use App\Projects\Elections\Models\VotingResult;
use App\Providers\ProjectsServiceProvider;

test('the elections project is registered from its manifest', function () {
    expect(ProjectsServiceProvider::manifests())->toHaveKey('elections');
    expect(VotingResult::make()->getConnectionName())->toBe('elections');
});

test('the turnout page renders', function () {
    $this->get('/prezidentiale2025')
        ->assertOk()
        ->assertSee('Elections')
        ->assertSee('code.highcharts.com', false) // the project's Tablar overrides are in use
        ->assertDontSee('Laravel v'); // and the footer names no framework version
});

test('status.json reports presence and finals', function () {
    VotingResult::forceCreate(['year' => 'prezidentiale18052025', 'key' => '2025-05-18_10-00', 'LT' => 1000]);
    VotingFinal::forceCreate(['candidate' => 'A', 'votes' => 30]);
    VotingFinal::forceCreate(['candidate' => 'B', 'votes' => 10]);

    $this->getJson('/status.json')
        ->assertOk()
        ->assertJsonStructure(['presence', 'finals'])
        ->assertJsonPath('presence.0.day_hour_key', 'Sunday_10-00')
        ->assertJsonPath('presence.0.the_presence_2025_2', 1000)
        ->assertJsonPath('finals.0.candidate', 'A')
        ->assertJsonPath('finals.1.difference', 20);
});

test('the fetch commands are registered', function () {
    $this->artisan('list')->expectsOutputToContain('app:fetch:finals')->assertSuccessful();
});

test('rows written on the elections connection do not leak between tests', function () {
    expect(VotingFinal::count())->toBe(0);
});
