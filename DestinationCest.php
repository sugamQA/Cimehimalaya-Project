<?php

class DestinationCest
{
    public function Destination(AcceptanceTester $I)
    {
     $I->amOnUrl('http://13.37.99.40/');
     $I->see('Destinations');
     $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[1]/ul/li[1]/a');
     $I->see('Inde');
     $I->click('//*[@id="main-header"]/div[3]/div/div/div[2]/ul/li[1]/ul/li[2]/a');
     $I->see('Tibet');

    }

    // tests
    public function subscribe(AcceptanceTester $I)
    {
     $I->amOnUrl('http://13.37.99.40/destinations/inde');
        $I->fillField('subscriber_email','ajay@gmail.com');
        $I->click('.btn-common.big-common.w-100');
       $I->comment('Display Confirmation Message');
     //  $I->see('Subscribed');
     

    }

    public function subscribe2(AcceptanceTester $I){
      $I->amOnUrl('http://13.37.99.40/package/trekking-de-haut-mustang');
      $I->see('DEMANDER DE RENSEIGNEMENTS');
      $I->fillField('name','test');
      $I->fillField('email','test1@gmail.com');
      $I->fillField('message','mess');
      $I->click('//*[@id="main-body"]/section[1]/div/div[2]/div/div[2]/div/div[3]/form/div[4]/button');
    }
}
