<?php

class TrekkingCest
{
    public function MustangRegister(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
        $I->see('Treks en haut Mustang');     //Trekking
        $I->click('//*[@id="main-body"]/section[2]/div/div/div/div[1]/a');
        $I->see('TREK EN HAUT MUSTANG');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[2]');
        $I->see('CUSTOMIZE TRIP');
        $I->fillField('name','ajay');
        $I->fillField('country','Nepal');
        $I->fillField('email','Ajay@gmail.com');
        $I->fillField('contact','984347835');
        $I->fillField('message','Hello test');
        $I->click('.btn-common.form-btn');

    }

    // tests
    public function MustangReservation(AcceptanceTester $I)
    {
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
        $I->click('//*[@id="sliders-container"]/div/div[2]/div/div/a[1]');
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

    public function Reservationbutton(AcceptanceTester $I){
        $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
        $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[1]/div[1]/div/div[1]/ul/li[5]/a');
        $I->see('2023-07-21');
        $I->click('.btn-common.px-3.py-2');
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
}
