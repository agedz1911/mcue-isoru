<?php

use App\Models\CategoryCommittee;
use App\Models\Committee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('patron and board of advisors categories show names and titles without images', function () {
    $patrons = CategoryCommittee::create(['name' => 'Patron', 'no_urut' => 1, 'is_active' => true]);
    $advisors = CategoryCommittee::create(['name' => 'Board of Advisors', 'no_urut' => 2, 'is_active' => true]);
    $members = CategoryCommittee::create(['name' => 'Members', 'no_urut' => 3, 'is_active' => true]);

    Committee::create([
        'name' => 'Patron Name',
        'title' => 'Patron Title',
        'category_committee_id' => $patrons->id,
        'image' => 'patron.png',
        'no_urut' => 1,
        'is_active' => true,
    ]);
    Committee::create([
        'name' => 'Advisor Name',
        'title' => 'Advisor Title',
        'category_committee_id' => $advisors->id,
        'image' => 'advisor.png',
        'no_urut' => 1,
        'is_active' => true,
    ]);
    Committee::create([
        'name' => 'Member Name',
        'title' => 'Member Title',
        'category_committee_id' => $members->id,
        'image' => 'member.png',
        'no_urut' => 1,
        'is_active' => true,
    ]);

    $html = Livewire::test('pages::committee')
        ->call('loadCommittees')
        ->html();

    expect($html)
        ->toContain('Patron Name', 'Patron Title', 'Advisor Name', 'Advisor Title', 'Member Name', 'Member Title', 'storage/member.png')
        ->not->toContain('storage/patron.png', 'storage/advisor.png');
});
