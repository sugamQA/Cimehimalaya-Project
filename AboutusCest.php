<?php

class AboutusCest
{
    public function aboutus1(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/about-us');
        $I->see('CIME HIMALAYA');
    }

    // tests
    public function aboutus2(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/our-team');
        $I->see('NOTRE ÉQUIPE');
        $I->click('//*[@id="main-body"]/section/div/div/div/div/div/div[2]/a');
        $I->see('Dhan Bahadur Tamang');
    }
}
