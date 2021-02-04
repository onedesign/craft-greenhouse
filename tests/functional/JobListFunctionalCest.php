<?php

namespace onedesign\greenhousejobstests\acceptance;

use FunctionalTester;

class JobListFunctionalCest
{
    public function testListTemplateVar(FunctionalTester $I)
    {
        $I->amOnPage('/job-list');
        $I->seeResponseCodeIs(200);
        $I->canSeeElement('.job');
    }
}
