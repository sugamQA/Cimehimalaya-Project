<?php

class ContactusCest
{
    public function Contactuspage(AcceptanceTester $I)
    { $I->amOnUrl('http://13.37.99.40/contact-us');
        $I->see('NOUS CONTACTER');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('//*[@id="contactForm"]/div[2]/div[2]/input','Demo');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
    }

    // tests
    public function tryToTestNegative(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/contact-us');
        $I->see('NOUS CONTACTER');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
      // $I->fillField('email','example@gmail.com');
        $I->fillField('//*[@id="contactForm"]/div[2]/div[2]/input','Demo');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
        $I->see('The email field is required.');
    }
}
