<?php

class ExpeditionCest
{
    public function Expedition(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/activities/mountain-expedition');
        $I->see('Expéditions');
   
    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
