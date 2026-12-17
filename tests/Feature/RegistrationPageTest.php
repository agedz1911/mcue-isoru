<?php

use App\Models\CategoryReg;
use App\Models\RegInfo;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('registration tabs group active categories by region and show their active registrations', function () {
    $member = CategoryReg::create(['category_registration' => 'Member', 'wilayah_registration' => 'Indonesia', 'is_active' => true]);
    $student = CategoryReg::create(['category_registration' => 'Student', 'wilayah_registration' => 'Indonesia', 'is_active' => true]);
    $international = CategoryReg::create(['category_registration' => 'Member', 'wilayah_registration' => 'International', 'is_active' => true]);
    $hidden = CategoryReg::create(['category_registration' => 'Hidden category', 'wilayah_registration' => 'Hidden region', 'is_active' => false]);

    Registration::create([
        'category_id' => $member->id, 'title' => 'Doctor', 'subtitle' => 'Specialist',
        'early_bird_reg' => 1000000, 'date_early_bird' => '2027-01-15',
        'normal_reg' => 1500000, 'date_normal_reg' => '2027-02-20',
        'onsite_reg' => 2000000, 'date_onsite' => '2027-03-25',
        'url' => 'https://example.com/register', 'is_Active' => true,
    ]);
    Registration::create([
        'category_id' => $member->id, 'title' => 'Nurse', 'early_bird_reg' => 500000,
        'date_early_bird' => '2027-01-30', 'date_normal_reg' => '2027-02-20', 'is_Active' => true,
    ]);
    Registration::create(['category_id' => $student->id, 'title' => 'Student fee', 'early_bird_reg' => 0, 'date_early_bird' => '2027-04-01', 'url' => 'javascript:alert(1)', 'is_Active' => true]);
    Registration::create(['category_id' => $member->id, 'title' => 'Hidden registration', 'date_early_bird' => '2027-05-01', 'is_Active' => false]);
    Registration::create(['category_id' => $hidden->id, 'title' => 'Hidden category registration', 'is_Active' => true]);
    RegInfo::create(['title' => 'Useful information', 'description' => 'Details', 'is_active' => true]);

    $response = $this->get(route('reg&acc'))
        ->assertOk()
        ->assertSee('Useful information')
        ->assertDontSee('Hidden region')
        ->assertDontSee('Hidden registration')
        ->assertDontSee('Hidden category registration')
        ->assertDontSee('javascript:alert(1)');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    expect($xpath->query("//input[@name='registration_regions']")->length)->toBe(2)
        ->and($xpath->query("//input[@name='registration_regions' and @checked]")->length)->toBe(1)
        ->and($xpath->query("//input[@aria-label='Indonesia']/following-sibling::div[1]//h1")->length)->toBe(2)
        ->and($xpath->query("//input[@aria-label='International']/following-sibling::div[1]//h1")->length)->toBe(1)
        ->and($xpath->query("//input[@aria-label='Indonesia']/following-sibling::div[1]//tr[td[contains(., 'Doctor')]]")->item(0)->textContent)
        ->toContain('Specialist', '1,000,000', '1,500,000', '2,000,000')
        ->not->toContain('Jan 15, 2027', 'Feb 20, 2027', 'Mar 25, 2027')
        ->and($xpath->query("//input[@aria-label='Indonesia']/following-sibling::div[1]//tr[td[contains(., 'Student fee')]]")->item(0)->textContent)
        ->toContain('0', '—')
        ->and($xpath->query("//input[@aria-label='Indonesia']/following-sibling::div[1]//tr[td[contains(., 'Nurse')]]")->item(0)->textContent)
        ->toContain('500,000')
        ->not->toContain('Jan 30, 2027')
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[2]")->item(0)->textContent)
        ->toContain('Up to Jan 15, 2027', 'Up to Jan 30, 2027')
        ->not->toContain('Apr 1, 2027', 'May 1, 2027')
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[3]//div")->length)->toBe(2)
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[3]")->item(0)->textContent)
        ->toContain('Jan 16, 2027 - Feb 20, 2027', 'Jan 31, 2027 - Feb 20, 2027')
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[4]")->item(0)->textContent)
        ->toContain('Feb 21, 2027 Onward')
        ->not->toContain('Mar 25, 2027')
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[4]//div")->length)->toBe(1)
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[2]/thead//th[2]")->item(0)->textContent)
        ->toContain('Up to Apr 1, 2027')
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[2]/thead//th[3]")->item(0)->textContent)
        ->toContain('Late/On-site Registration')
        ->and($xpath->query("//a[@href='https://example.com/register']")->length)->toBe(1)
        ->and($xpath->query("(//input[@aria-label='Indonesia']/following-sibling::div[1]//table)[1]/thead//th[@scope='col']")->length)->toBe(5)
        ->and($xpath->query("//input[@aria-label='International']/following-sibling::div[1]")->item(0)->textContent)
        ->toContain('No registrations available.');
});

test('registration periods handle year boundaries and missing dates', function () {
    $category = CategoryReg::create(['category_registration' => 'Member', 'wilayah_registration' => 'Region', 'is_active' => true]);
    Registration::create([
        'category_id' => $category->id, 'title' => 'Complete',
        'date_early_bird' => '2027-12-31', 'date_normal_reg' => '2028-02-29', 'is_Active' => true,
    ]);
    Registration::create([
        'category_id' => $category->id, 'title' => 'No early date',
        'date_normal_reg' => '2028-03-31', 'is_Active' => true,
    ]);
    Registration::create(['category_id' => $category->id, 'title' => 'No dates', 'is_Active' => true]);

    $response = $this->get(route('reg&acc'))->assertOk()
        ->assertSee('Up to Dec 31, 2027')
        ->assertSee('Jan 1, 2028 - Feb 29, 2028')
        ->assertSee('- Mar 31, 2028')
        ->assertSee('Mar 1, 2028 Onward')
        ->assertSee('Apr 1, 2028 Onward');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    expect($xpath->query('//table/thead//th[2]/div')->length)->toBe(1)
        ->and($xpath->query('//table/thead//th[3]/div')->length)->toBe(2)
        ->and($xpath->query('//table/thead//th[4]/div')->length)->toBe(2);
});

test('registration page shows an empty state when no categories are active', function () {
    CategoryReg::create(['category_registration' => 'Inactive', 'wilayah_registration' => 'Region', 'is_active' => false]);

    $this->get(route('reg&acc'))
        ->assertOk()
        ->assertSee('No registration categories available.')
        ->assertDontSee('aria-label="Region"', false);
});

test('each registration fee displays its category currency when available', function () {
    $rupiah = CategoryReg::create(['category_registration' => 'Local', 'wilayah_registration' => 'Region', 'currency' => 'IDR', 'is_active' => true]);
    $dollar = CategoryReg::create(['category_registration' => 'Foreign', 'wilayah_registration' => 'Region', 'currency' => 'USD', 'is_active' => true]);
    $unspecified = CategoryReg::create(['category_registration' => 'Other', 'wilayah_registration' => 'Region', 'is_active' => true]);

    $rupiah->registrations()->create(['title' => 'Local fee', 'early_bird_reg' => 1000000, 'normal_reg' => 0, 'is_Active' => true]);
    $dollar->registrations()->create(['title' => 'Foreign fee', 'early_bird_reg' => 100, 'normal_reg' => 150, 'onsite_reg' => 200, 'is_Active' => true]);
    $unspecified->registrations()->create(['title' => 'Other fee', 'early_bird_reg' => 50, 'is_Active' => true]);

    $document = new DOMDocument;
    $document->loadHTML($this->get(route('reg&acc'))->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    $fees = function (string $title) use ($xpath): array {
        $cells = $xpath->query("//tr[td[normalize-space(.)='{$title}']]/td[position() >= 2 and position() < last()]");

        return array_map(fn ($cell) => trim($cell->textContent), iterator_to_array($cells));
    };

    expect($fees('Local fee'))->toBe(['IDR 1,000,000', 'IDR 0', '—'])
        ->and($fees('Foreign fee'))->toBe(['USD 100', 'USD 150', 'USD 200'])
        ->and($fees('Other fee'))->toBe(['50', '—']);
});

test('regular registration column is shown only when its category has a regular fee or date', function () {
    $withoutRegular = CategoryReg::create(['category_registration' => 'No regular', 'wilayah_registration' => 'Region', 'is_active' => true]);
    $withFee = CategoryReg::create(['category_registration' => 'Fee only', 'wilayah_registration' => 'Region', 'is_active' => true]);
    $withDate = CategoryReg::create(['category_registration' => 'Date only', 'wilayah_registration' => 'Region', 'is_active' => true]);
    CategoryReg::create(['category_registration' => 'Empty', 'wilayah_registration' => 'Region', 'is_active' => true]);

    $withoutRegular->registrations()->create(['title' => 'Early and late', 'early_bird_reg' => 100, 'onsite_reg' => 200, 'is_Active' => true]);
    $withoutRegular->registrations()->create(['title' => 'Inactive regular', 'normal_reg' => 150, 'is_Active' => false]);
    $withFee->registrations()->create(['title' => 'Free regular', 'normal_reg' => 0, 'is_Active' => true]);
    $withFee->registrations()->create(['title' => 'No regular fee', 'early_bird_reg' => 50, 'is_Active' => true]);
    $withDate->registrations()->create(['title' => 'Regular date', 'date_normal_reg' => '2027-02-20', 'is_Active' => true]);

    $document = new DOMDocument;
    $document->loadHTML($this->get(route('reg&acc'))->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    $withoutRegularTable = "//h1[normalize-space(.)='No regular']/following-sibling::div[1]//table";
    $withFeeTable = "//h1[normalize-space(.)='Fee only']/following-sibling::div[1]//table";
    $withDateTable = "//h1[normalize-space(.)='Date only']/following-sibling::div[1]//table";
    $emptyTable = "//h1[normalize-space(.)='Empty']/following-sibling::div[1]//table";

    expect($xpath->query("$withoutRegularTable/thead//th")->length)->toBe(4)
        ->and($xpath->query("$withoutRegularTable/thead//th[contains(., 'Regular Registration')]")->length)->toBe(0)
        ->and($xpath->query("$withoutRegularTable/tbody/tr/td")->length)->toBe(4)
        ->and($xpath->query("$withoutRegularTable/tbody/tr/td[2]")->item(0)->textContent)->toContain('100')
        ->and($xpath->query("$withoutRegularTable/tbody/tr/td[3]")->item(0)->textContent)->toContain('200')
        ->and($xpath->query("$withFeeTable/thead//th[contains(., 'Regular Registration')]")->length)->toBe(1)
        ->and($xpath->query("$withFeeTable/tbody/tr/td[3]")->item(0)->textContent)->toContain('0')
        ->and($xpath->query("$withFeeTable/tbody/tr/td[3]")->item(1)->textContent)->toContain('—')
        ->and($xpath->query("$withDateTable/thead//th[contains(., 'Regular Registration')]")->length)->toBe(1)
        ->and($xpath->query("$emptyTable/tbody/tr/td[@colspan='4']")->length)->toBe(1);
});
