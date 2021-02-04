<?php

namespace onedesign\greenhousejobstests\acceptance;

use FunctionalTester;

class JobFunctionalCest
{
    public function testGetJobTemplateVar(FunctionalTester $I)
    {
        $I->amOnPage('/job');
        $I->seeResponseCodeIs(200);
        $I->canSeeElement('.job');
    }
}
