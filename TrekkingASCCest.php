<?php

class TrekkingASCCest
{
    public function Reservation(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/package/trek-du-camp-de-base-de-l-everest-et-ascension-du-lobuche-est-peak');
        $I->see('APERÇU');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[1]');   //reservation
        $I->see('PAGE DE RÉSERVATION');
        $I->fillField('total_people','1');
        $I->fillField('name','ajay');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','98348734');
        $I->fillField('arrival','04/18/2023');
        $I->fillField('departure','04/20/2023');
        $I->fillField('message','test');
        $I->click('booking');   //button
        $I->comment("confirmation message");
    }

    // tests
    public function ReservationNegativeTest(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/package/trek-du-camp-de-base-de-l-everest-et-ascension-du-lobuche-est-peak');
        $I->see('APERÇU');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[1]');   //reservation
        $I->see('PAGE DE RÉSERVATION');
        $I->fillField('total_people','1');
        $I->fillField('name','ajay');
       // $I->fillField('email','ajay@gmail.com');
       // $I->fillField('phone','98348734');
        $I->fillField('arrival','04/18/2023');
        $I->fillField('departure','04/20/2023');
        $I->fillField('message','test');
        $I->click('booking');   //button
        $I->see('The email field is required.');

    }
    public function Register(AcceptanceTester $I){
        
        $I->amOnUrl('http://13.37.99.40/package/trek-du-camp-de-base-de-l-everest-et-ascension-du-lobuche-est-peak');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');
        $I->see('CUSTOMIZE TRIP');
        $I->fillField('name','hello');
        $I->fillField('country','NEpal');
        $I->fillField('email','example@gmail.com');
        $I->fillField('contact','92839444');
        $I->fillField('message','message');
        $I->click('.btn-common.form-btn');
    }
    
}
